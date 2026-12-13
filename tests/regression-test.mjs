// =====================================================================
// ACRMS end-to-end regression test (black-box, through HTTP)
//
// Drives the running application exactly as a browser does: GET and POST
// requests, session cookies, CSRF tokens and redirects. It creates a new
// customer, request, documents and a test contract, so run it only
// against a TEST database. The demonstration accounts seeded by the
// installer must exist with their default passwords.
//
//   node tests/regression-test.mjs [base-url]
//   default base-url: http://localhost/AC%20Repairing%20System/
//
// Requires Node.js 20 or later (built-in fetch, FormData and Blob).
// =====================================================================
import { openAsBlob } from 'node:fs';
import { writeFileSync, mkdtempSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';

const BASE = (process.argv[2] || 'http://localhost/AC%20Repairing%20System/').replace(/\/?$/, '/');
const results = [];
let current = 'General';

function area(name) { current = name; }
function check(id, description, ok, actual) {
    results.push({ id, area: current, description, ok: !!ok, actual: String(actual ?? '') });
    console.log(`${ok ? 'PASS' : 'FAIL'}  ${id.padEnd(6)} ${description}${ok ? '' : '  ->  ' + actual}`);
}

/** A browser-like client with its own cookie jar. */
function client() {
    const jar = new Map();
    async function request(path, { method = 'GET', body, follow = true } = {}) {
        let url = path.startsWith('http') ? path : BASE + path;
        for (let hop = 0; hop < 6; hop++) {
            const headers = { cookie: [...jar].map(([k, v]) => `${k}=${v}`).join('; ') };
            const res = await fetch(url, { method, body, headers, redirect: 'manual' });
            for (const c of res.headers.getSetCookie?.() ?? []) {
                const [pair] = c.split(';');
                const [k, ...v] = pair.split('=');
                const value = v.join('=');
                if (/expires=Thu, 01 Jan 1970|=deleted/i.test(c) || value === '') { jar.delete(k.trim()); } else { jar.set(k.trim(), value); }
            }
            const location = res.headers.get('location');
            if (follow && location && res.status >= 300 && res.status < 400) {
                url = new URL(location, url).href; method = 'GET'; body = undefined;
                continue;
            }
            const text = await res.text();
            return { status: res.status, url, text, location, type: res.headers.get('content-type') || '' };
        }
        throw new Error('Too many redirects');
    }
    async function token(path) {
        const page = await request(path);
        const m = page.text.match(/name="csrf_token" value="([a-f0-9]+)"/);
        return m ? m[1] : '';
    }
    async function post(path, fields, files = {}) {
        const fd = new FormData();
        fd.append('csrf_token', await token(path));
        for (const [k, v] of Object.entries(fields)) { fd.append(k, String(v)); }
        for (const [k, list] of Object.entries(files)) {
            for (const f of [].concat(list)) { fd.append(k, await openAsBlob(f.path, { type: f.type || '' }), f.name); }
        }
        return request(path, { method: 'POST', body: fd });
    }
    async function login(role, email, password) {
        return post('auth/login.php?role=' + role, { role, email, password });
    }
    return { request, post, token, login };
}

const flash = (page) => (page.text.match(/role="alert">([^<]+)/) || [, ''])[1].trim();
const stamp = Date.now().toString().slice(-7);

// Test files
const dir = mkdtempSync(join(tmpdir(), 'acrms-test-'));
const pdf = join(dir, 'warranty.pdf');
writeFileSync(pdf, '%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF\n');
const png = join(dir, 'photo.png');
writeFileSync(png, Buffer.from('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==', 'base64'));
const disguised = join(dir, 'invoice.pdf');
writeFileSync(disguised, '<?php echo "x"; ?>');
const script = join(dir, 'shell.php');
writeFileSync(script, '<?php echo "x"; ?>');

(async () => {
    const guest = client();

    area('Public pages');
    for (const [id, path, needle] of [
        ['TC-01', 'index.php', 'welcome-video'], ['TC-02', 'about.php', 'About'], ['TC-03', 'contact.php', 'Send an enquiry'],
        ['TC-04', 'track.php', 'Track a Service Request'], ['TC-05', 'contracts.php', 'Past Contracts'],
    ]) {
        const r = await guest.request(path);
        check(id, `Public page ${path} renders`, r.status === 200 && r.text.includes(needle), `HTTP ${r.status}`);
    }
    const home = await guest.request('index.php');
    check('TC-06', 'Home page carries the welcome video, AOS and the hero slideshow',
          /<video[^>]+data-welcome/.test(home.text) && home.text.includes('aos.js') && home.text.includes('hero-slide'), 'markers missing');
    const vid = await guest.request('assets/media/welcome.webm');
    check('TC-07', 'Default welcome video is served as video/webm', vid.status === 200 && vid.type.includes('video/webm'), `${vid.status} ${vid.type}`);

    area('Authentication pages and access guards');
    for (const [id, path] of [['TC-08', 'auth/login.php'], ['TC-09', 'auth/register.php'], ['TC-10', 'auth/forgot-password.php']]) {
        const r = await guest.request(path);
        check(id, `${path} renders`, r.status === 200 && r.text.includes('csrf_token'), `HTTP ${r.status}`);
    }
    for (const [id, path] of [['TC-11', 'admin/index.php'], ['TC-12', 'technician/index.php'], ['TC-13', 'customer/index.php'], ['TC-14', 'admin/documents.php']]) {
        const r = await guest.request(path, { follow: false });
        check(id, `Unauthenticated ${path} redirects to sign-in`, r.status === 302 && /auth\/login\.php/.test(r.location), `${r.status} ${r.location}`);
    }

    area('Registration and sign-in');
    const cust = client();
    const email = `regression.${stamp}@example.com`;
    let r = await cust.post('auth/register.php', {
        fullname: 'Regression Customer', email, mobile: '+231770' + stamp.slice(0, 6), city: 'Monrovia',
        address: 'Test Street, Sinkor', password: 'Test1234', confirmpassword: 'Test1234', securityans: 'monrovia',
    });
    check('TC-15', 'Register a new customer account', /account has been created/.test(r.text), flash(r));
    r = await cust.login('customer', email, 'wrong-pass1');
    check('TC-16', 'Wrong password rejected with a non-specific message', /e-mail address or password you entered is incorrect/.test(r.text), flash(r));
    r = await cust.login('customer', email, 'Test1234');
    check('TC-17', 'Sign in as the new customer', /customer\/index\.php/.test(r.url), r.url);
    r = await cust.request('customer/index.php');
    check('TC-18', 'Customer dashboard shows the welcome banner and document upload action',
          r.text.includes('welcome-banner') && r.text.includes('customer/documents.php#upload'), 'banner missing');

    area('CSRF protection');
    const forged = new FormData();
    forged.append('csrf_token', 'deadbeef'); forged.append('fullname', 'x');
    r = await cust.request('customer/profile.php', { method: 'POST', body: forged });
    check('TC-19', 'Forged CSRF token rejected', r.status === 403 && /Security check failed/.test(r.text), `HTTP ${r.status}`);

    area('Service request workflow');
    r = await cust.request('customer/new-request.php');
    const brandId = (r.text.match(/name="brandid"[\s\S]*?<option value="(\d+)"/) || [])[1];
    const typeId  = (r.text.match(/name="servicetypeid"[\s\S]*?<option value="(\d+)"/) || [])[1];
    check('TC-20', 'Request form lists brands and service types', brandId && typeId, `${brandId}/${typeId}`);
    const tomorrow = new Date(Date.now() + 86400000).toISOString().slice(0, 10);
    const requestFields = {
        servicetypeid: typeId, brandid: brandId, acmodel: '1.5 HP split', contactperson: 'Regression Customer',
        contactnumber: '+231770000999', servicelocation: 'Test Street, Sinkor', city: 'Monrovia',
        problem: 'Regression test: unit runs but does not cool the room at all.', preferreddate: tomorrow, preferredtime: 'Morning (08:00 – 12:00)',
    };
    r = await cust.post('customer/new-request.php', requestFields);
    const serviceNo = (r.text.match(/TB-\d{4}-\d{6}/) || [])[0];
    const requestId = (r.url.match(/id=(\d+)/) || [])[1];
    check('TC-21', 'Submit a valid service request; unique service number issued', serviceNo && requestId, flash(r));
    r = await cust.post('customer/new-request.php', { servicetypeid: typeId, brandid: brandId, contactperson: 'X', contactnumber: '+231770000999',
        servicelocation: 'Somewhere', problem: 'Too short', preferreddate: '2001-01-01' });
    check('TC-22', 'Request with a past date and short description refused', !/has been submitted/.test(r.text), flash(r));
    r = await guest.request('track.php?servicenumber=' + serviceNo);
    check('TC-23', 'Public tracking shows progress for the service number', r.text.includes(serviceNo) && r.text.includes('progress-steps'), 'not found');
    check('TC-24', 'Public tracking does not disclose the customer e-mail address', !r.text.includes(email), 'e-mail leaked');

    const admin = client();
    r = await admin.login('admin', 'admin', 'Admin@123');
    check('TC-25', 'Sign in as administrator', /admin\/index\.php/.test(r.url), r.url);
    r = await admin.request('admin/requests.php?status=0');
    check('TC-26', 'New request appears in the pending list', r.text.includes(serviceNo), 'absent');
    r = await admin.request('admin/request-view.php?id=' + requestId);
    const techId = (r.text.match(/<option value="(\d+)"[^>]*>\s*James Kollie/) || [])[1];
    check('TC-27', 'Request detail shows the assignment panel with technicians', !!techId, 'no technicians');
    r = await admin.post('admin/request-view.php?id=' + requestId, { action: 'status', status: 3, adminremark: '' });
    check('TC-28', 'Completion refused before a repair record exists', /cannot be marked completed/.test(r.text), flash(r));
    r = await admin.post('admin/request-view.php?id=' + requestId, { action: 'assign', technicianid: techId, assignremark: 'Regression assignment' });
    check('TC-29', 'Assign the request to a technician', /has been (assigned|reassigned)/.test(r.text), flash(r));

    const tech = client();
    const techMail = 'j.kollie@acrms.lr';
    r = await tech.login('technician', techMail, 'Tech@123');
    check('TC-30', 'Sign in as the assigned technician', /technician\/index\.php/.test(r.url), r.url);
    r = await tech.request('technician/assigned.php');
    const sees = r.text.includes(serviceNo);
    check('TC-31', 'Assigned job appears in the technician’s list', sees, 'absent (technician mismatch?)');
    r = await tech.post('technician/service-update.php?id=' + requestId, { action: 'start' });
    check('TC-32', 'Technician marks the job as started', /in progress/i.test(flash(r)), flash(r));
    r = await tech.post('technician/service-update.php?id=' + requestId, { action: 'save', workdone: 'Cleaned coils and replaced the run capacitor.', partsused: 'Run capacitor 35uF', servicecharge: '3500', techremark: 'Service again in 3 months.' });
    check('TC-33', 'Save a repair record without completing', /saved/i.test(flash(r)), flash(r));
    r = await tech.post('technician/service-update.php?id=' + requestId, { action: 'complete', workdone: 'Cleaned coils and replaced the run capacitor.', partsused: 'Run capacitor 35uF', servicecharge: '3500', techremark: 'Service again in 3 months.' });
    check('TC-34', 'Complete the service', /completed/i.test(flash(r)), flash(r));
    r = await tech.post('technician/service-update.php?id=' + requestId, { action: 'save', workdone: 'Changing a closed job', servicecharge: '1' });
    check('TC-35', 'A completed record can no longer be edited', /can no longer be edited/.test(r.text), flash(r));
    r = await cust.request('customer/request-view.php?id=' + requestId);
    check('TC-36', 'Customer sees the work performed, parts and charge', r.text.includes('Run capacitor') && /3,500\.00/.test(r.text), 'record not visible');

    area('Cross-role authorisation');
    for (const [id, c, path, home] of [['TC-37', tech, 'admin/index.php', 'technician/'], ['TC-38', cust, 'admin/index.php', 'customer/'], ['TC-39', cust, 'technician/index.php', 'customer/']]) {
        r = await c.request(path, { follow: false });
        check(id, `${home.slice(0, -1)} refused ${path}`, r.status === 302 && r.location.includes(home), `${r.status} ${r.location}`);
    }
    const other = client();
    await other.login('customer', 'customer@example.com', 'User@123');
    r = await other.request('customer/request-view.php?id=' + requestId);
    check('TC-40', 'Another customer cannot open this request', !r.text.includes('Run capacitor'), 'record leaked');

    area('AJAX endpoints');
    r = await admin.request('ajax/dashboard-stats.php');
    check('TC-41', 'Dashboard statistics returned as JSON for the administrator', /"ok":true/.test(r.text), r.text.slice(0, 60));
    r = await cust.request('ajax/dashboard-stats.php');
    check('TC-42', 'Statistics are scoped to the customer', /"role":"customer"/.test(r.text), r.text.slice(0, 60));
    r = await admin.request('ajax/search-requests.php?scope=admin&term=' + serviceNo);
    check('TC-43', 'Live search finds the request by service number', r.text.includes(serviceNo), 'not found');
    r = await guest.request('ajax/search-requests.php?term=TB');
    check('TC-44', 'Live search refuses unauthenticated callers', r.status === 401, `HTTP ${r.status}`);
    r = await guest.request('ajax/check-email.php?scope=customer&email=' + encodeURIComponent(email));
    check('TC-45', 'E-mail availability reports a registered address as taken', /"available":false/.test(r.text), r.text.slice(0, 60));

    area('Reports and administrator screens');
    for (const [i, type] of ['requests', 'completed', 'technician', 'charges'].entries()) {
        r = await admin.request(`admin/reports.php?type=${type}`);
        // The selected option proves that this report was shown and not the default one.
        const shown = new RegExp(`<option value="${type}"[^>]*selected`).test(r.text);
        check(`TC-${46 + i}`, `Report "${type}" renders`, r.status === 200 && shown && !/Fatal error|Warning:/.test(r.text), `HTTP ${r.status}, shown: ${shown}`);
    }
    const adminPages = ['requests', 'completed', 'technicians', 'customers', 'brands', 'service-types', 'search', 'pages', 'partners', 'enquiries', 'profile', 'change-password', 'documents', 'media', 'contracts'];
    let okPages = 0;
    for (const p of adminPages) { const x = await admin.request(`admin/${p}.php`); if (x.status === 200 && !/Fatal error|Warning:|Notice:/.test(x.text)) okPages++; else console.log('   bad page', p); }
    check('TC-50', `All ${adminPages.length} other administrator screens render without error`, okPages === adminPages.length, `${okPages}/${adminPages.length}`);
    const techPages = ['assigned', 'completed', 'search', 'reports', 'profile', 'change-password', 'documents'];
    okPages = 0;
    for (const p of techPages) { const x = await tech.request(`technician/${p}.php`); if (x.status === 200 && !/Fatal error|Warning:|Notice:/.test(x.text)) okPages++; }
    check('TC-51', `All ${techPages.length} other technician screens render without error`, okPages === techPages.length, `${okPages}/${techPages.length}`);
    const custPages = ['new-request', 'requests', 'profile', 'change-password', 'documents'];
    okPages = 0;
    for (const p of custPages) { const x = await cust.request(`customer/${p}.php`); if (x.status === 200 && !/Fatal error|Warning:|Notice:/.test(x.text)) okPages++; }
    check('TC-52', `All ${custPages.length} other customer screens render without error`, okPages === custPages.length, `${okPages}/${custPages.length}`);

    // A second job for the same technician, saved with a charge but NOT completed. It must not
    // be reported as completed, nor cause the first job's charge to be counted twice.
    area('Report accuracy');
    r = await cust.post('customer/new-request.php', requestFields);
    const openNo = (r.text.match(/TB-\d{4}-\d{6}/) || [])[0], openId = (r.url.match(/id=(\d+)/) || [])[1];
    await admin.post('admin/request-view.php?id=' + openId, { action: 'assign', technicianid: techId, assignremark: 'Second regression job' });
    await tech.post('technician/service-update.php?id=' + openId, { action: 'save', workdone: 'Awaiting a replacement part.', partsused: '', servicecharge: '1200', techremark: '' });
    const money = (t) => Number((t || '').replace(/[^\d.]/g, ''));
    const report = async (type) => (await admin.request(`admin/reports.php?type=${type}&from=2000-01-01&to=2099-12-31`)).text;
    const completedReport = await report('completed'), techReport = await report('technician'), chargesReport = await report('charges');
    const register = (await admin.request('admin/completed.php')).text;
    const total = money((register.match(/LRD\s*([\d,.]+)/) || [])[1]);
    const cardTotal = (t) => money((t.match(/Total charges<\/div>\s*<div[^>]*>\s*LRD\s*([\d,.]+)/) || [])[1]);
    const techTotal = [...techReport.matchAll(/<td class="fw-semibold">LRD\s*([\d,.]+)<\/td>/g)].reduce((a, m) => a + money(m[1]), 0);
    check('TC-94', 'Completed services report leaves out a job that is saved but unfinished',
          !!openNo && completedReport.includes(serviceNo) && !completedReport.includes(openNo) && cardTotal(completedReport) === total, `report ${cardTotal(completedReport)}, register ${total}`);
    check('TC-95', 'Technician activity report counts each completed charge exactly once', total > 0 && techTotal === total, `report ${techTotal}, register ${total}`);
    check('TC-96', 'Service charges report agrees with the completed services register', total > 0 && cardTotal(chargesReport) === total, `report ${cardTotal(chargesReport)}, register ${total}`);
    const openTrack = (await guest.request('track.php?servicenumber=' + openNo)).text, openView = (await cust.request('customer/request-view.php?id=' + openId)).text,
          openAdmin = (await admin.request('admin/request-view.php?id=' + openId)).text;
    const completedOn = /Completed on<\/dt>\s*<dd[^>]*>\s*Not yet completed/;
    check('TC-97', 'No completion date is shown for a job still in progress', /Service completed<\/strong>\s*<div[^>]*>\s*Not yet completed/.test(openTrack) && /Service completed<\/strong>\s*<div[^>]*>\s*Not yet completed/.test(openView)
          && completedOn.test(openView) && completedOn.test(openAdmin), 'completion date shown');

    area('Document uploads');
    r = await cust.post('customer/documents.php', { action: 'upload', return: 'customer/documents.php', title: 'Warranty card', category: 'Warranty card', requestid: '' }, { document: { path: pdf, name: 'warranty.pdf', type: 'application/pdf' } });
    check('TC-53', 'Customer uploads a PDF to their documents', /has been uploaded/.test(flash(r)), flash(r));
    r = await cust.post('customer/documents.php', { action: 'upload', return: 'customer/documents.php', title: 'Photo of fault', category: 'Photo of unit or fault', requestid: requestId }, { document: { path: png, name: 'photo.png', type: 'image/png' } });
    check('TC-54', 'Customer attaches a photo to their own request', /has been uploaded/.test(flash(r)), flash(r));
    r = await cust.post('customer/documents.php', { action: 'upload', return: 'customer/documents.php', title: 'x', category: 'Other' }, { document: { path: disguised, name: 'invoice.pdf' } });
    check('TC-55', 'Script disguised with a .pdf extension is rejected', /does not match/.test(flash(r)), flash(r));
    r = await cust.post('customer/documents.php', { action: 'upload', return: 'customer/documents.php', title: 'x', category: 'Other' }, { document: { path: script, name: 'shell.php' } });
    check('TC-56', 'A .php file is rejected', /not accepted/.test(flash(r)), flash(r));
    const otherRequest = (await other.request('customer/requests.php')).text.match(/request-view\.php\?id=(\d+)/);
    r = await cust.post('customer/documents.php', { action: 'upload', return: 'customer/documents.php', title: 'x', category: 'Other', requestid: otherRequest ? otherRequest[1] : '999999' }, { document: { path: pdf, name: 'warranty.pdf' } });
    check('TC-57', 'Attaching a file to another customer’s request is refused', /cannot attach/.test(flash(r)), flash(r));
    r = await tech.post('technician/documents.php', { action: 'upload', return: 'technician/documents.php', title: 'Internal notes', category: 'Inspection checklist', requestid: requestId, internal: '1' }, { document: { path: pdf, name: 'notes.pdf' } });
    check('TC-58', 'Technician uploads a staff-only file on their job', /has been uploaded/.test(flash(r)), flash(r));
    r = await tech.post('technician/documents.php', { action: 'upload', return: 'technician/documents.php', title: 'Service report', category: 'Service report', requestid: requestId }, { document: { path: pdf, name: 'report.pdf' } });
    check('TC-59', 'Technician uploads a service report visible to the customer', /has been uploaded/.test(flash(r)), flash(r));
    const reqPage = await cust.request('customer/request-view.php?id=' + requestId);
    check('TC-60', 'Customer sees the service report on the request', reqPage.text.includes('Service report'), 'absent');
    check('TC-61', 'Customer does not see the staff-only file', !reqPage.text.includes('Internal notes'), 'staff-only file visible');
    const adminDocs = await admin.request('admin/documents.php?q=' + serviceNo);
    const ids = [...adminDocs.text.matchAll(/download\.php\?id=(\d+)/g)].map(m => m[1]);
    const uniq = [...new Set(ids)];
    check('TC-62', 'Administrator sees all three files on the request, including staff-only', uniq.length === 3, `${uniq.length} files`);
    const internalId = adminDocs.text.match(/download\.php\?id=(\d+)[^>]*>\s*Internal notes/) || [];
    r = await cust.request('documents/download.php?id=' + internalId[1], { follow: false });
    check('TC-63', 'Customer download of the staff-only file is refused', r.status === 302 || r.status === 404, `HTTP ${r.status}`);
    r = await other.request('documents/download.php?id=' + uniq[0], { follow: false });
    check('TC-64', 'A different customer cannot download these files', r.status === 302 || r.status === 404, `HTTP ${r.status}`);
    r = await admin.request('documents/download.php?id=' + uniq[0], { follow: false });
    check('TC-65', 'Administrator download succeeds', r.status === 200, `HTTP ${r.status}`);
    r = await guest.request('uploads/documents/.htaccess', { follow: false });
    check('TC-66', 'The private document folder cannot be read directly', r.status === 403, `HTTP ${r.status}`);

    area('Home page media and past contracts');
    r = await admin.post('admin/media.php?tab=gallery', { action: 'upload', kind: 'gallery', title: 'Regression gallery image', caption: 'Regression gallery caption' }, { media: { path: png, name: 'gallery.png', type: 'image/png' } });
    check('TC-67', 'Administrator uploads a gallery image', /uploaded and published/.test(flash(r)), flash(r));
    const homeAfter = await guest.request('index.php');
    check('TC-68', 'Uploaded image appears in the home page gallery', homeAfter.text.includes('Regression gallery caption'), 'absent');
    const mediaId = (r.text.match(/name="id" value="(\d+)"/) || [])[1];
    r = await admin.post('admin/media.php?tab=gallery', { action: 'delete', id: mediaId });
    check('TC-69', 'Administrator deletes the gallery image', /has been deleted/.test(flash(r)), flash(r));
    r = await admin.post('admin/contracts.php', { action: 'save', id: 0, title: 'Regression contract', client: 'Test', sector: 'Commercial', location: 'Monrovia', completiondate: '2026-09-01', description: 'Regression test entry.', status: 1 },
                         { 'images[]': [{ path: png, name: 'a.png', type: 'image/png' }, { path: png, name: 'b.png', type: 'image/png' }] });
    check('TC-70', 'Administrator records a past contract with two photos', /saved with 2 new photos/.test(r.text), flash(r));
    const contractId = (r.url.match(/edit=(\d+)/) || [])[1];
    const pub = await guest.request('contracts.php');
    check('TC-71', 'Contract and its photos appear on the public Past Contracts page', pub.text.includes('Regression contract') && /2 photos/.test(pub.text), 'absent');
    r = await admin.post('admin/contracts.php', { action: 'delete', id: contractId });
    check('TC-72', 'Deleting the contract removes it from the public page', !(await guest.request('contracts.php')).text.includes('Regression contract'), flash(r));

    area('Administrator profile picture');
    r = await admin.post('admin/profile.php', { action: 'avatar' }, { profilepic: { path: png, name: 'me.png', type: 'image/png' } });
    check('TC-78', 'Administrator uploads a profile picture', /profile picture has been updated/.test(flash(r)), flash(r));
    const avatarSrc = (r.text.match(/<img class="avatar" src="([^"]+uploads\/avatars\/[a-f0-9]{32}\.png)"/) || [])[1];
    check('TC-79', 'The picture replaces the initials in the sidebar and top bar', !!avatarSrc, 'no avatar image in header');
    const pic = avatarSrc ? await guest.request(avatarSrc.replace(/^.*?uploads\//, 'uploads/')) : { status: 0, type: '' };
    check('TC-80', 'The stored picture is served as an image', pic.status === 200 && pic.type.startsWith('image/'), `${pic.status} ${pic.type}`);
    r = await admin.post('admin/profile.php', { action: 'avatar' }, { profilepic: { path: disguised, name: 'me.png', type: 'image/png' } });
    check('TC-81', 'A script disguised as a .png picture is rejected', /does not match|not accepted/.test(flash(r)), flash(r));
    r = await tech.post('technician/profile.php', { action: 'avatar' }, { profilepic: { path: png, name: 'tech.png', type: 'image/png' } });
    const techHasPic = /<img class="avatar" src="[^"]+uploads\/avatars\//.test(r.text);
    await tech.post('technician/profile.php', { action: 'removeavatar' });
    check('TC-82', 'Technician uploads and removes a profile picture', /profile picture has been updated/.test(flash(r)) && techHasPic, flash(r));
    r = await admin.post('admin/profile.php', { action: 'removeavatar' });
    const gone = avatarSrc ? await guest.request(avatarSrc.replace(/^.*?uploads\//, 'uploads/'), { follow: false }) : { status: 404 };
    check('TC-83', 'Removing the picture restores the initials and deletes the file',
          /has been removed/.test(flash(r)) && !/<img class="avatar"/.test(r.text) && gone.status === 404, `${flash(r)} / file ${gone.status}`);

    r = await cust.post('customer/profile.php', { action: 'avatar' }, { profilepic: { path: png, name: 'me.png', type: 'image/png' } });
    check('TC-84', 'Customer uploads a profile picture shown in the panel', /profile picture has been updated/.test(flash(r)) && /<img class="avatar" src="[^"]+uploads\/avatars\//.test(r.text), flash(r));
    await cust.post('customer/profile.php', { action: 'removeavatar' });

    area('Site settings');
    r = await tech.request('admin/settings.php', { follow: false });
    check('TC-85', 'Site Settings is refused to a technician', r.status === 302 && !r.location.includes('admin/'), `${r.status} ${r.location}`);
    const settingsPage = await admin.request('admin/settings.php');
    const original = {};
    for (const k of ['site_name', 'site_tagline', 'brand_color', 'hero_title', 'hero_highlight', 'hero_lead', 'footer_about', 'social_facebook', 'social_whatsapp', 'social_instagram']) {
        const m = settingsPage.text.match(new RegExp(`name="${k}"[^>]*value="([^"]*)"`)) || settingsPage.text.match(new RegExp(`name="${k}"[^>]*>([^<]*)</textarea>`));
        original[k] = m ? m[1].replace(/&amp;/g, '&').replace(/&quot;/g, '"').replace(/&#039;/g, "'").replace(/&lt;/g, '<').replace(/&gt;/g, '>') : '';
    }
    check('TC-86', 'Site Settings shows the current values', original.site_name.length >= 2 && /^#[0-9a-f]{6}$/.test(original.brand_color), JSON.stringify(original).slice(0, 80));
    r = await admin.post('admin/settings.php', { ...original, action: 'save', brand_color: 'red', social_facebook: 'javascript:alert(1)' });
    check('TC-87', 'An invalid colour and an unsafe link are rejected', /valid brand colour/.test(r.text) && /must be a full address/.test(r.text), 'not rejected');
    r = await admin.post('admin/settings.php', { ...original, action: 'save', site_name: 'Regression Name', site_tagline: 'Regression Tagline',
        brand_color: '#7c3aed', hero_title: 'Regression headline for the home page', hero_highlight: 'headline', social_facebook: 'https://facebook.com/example' });
    check('TC-88', 'Administrator saves new site settings', /Site settings saved/.test(flash(r)), flash(r));
    const themed = await guest.request('index.php');
    check('TC-89', 'Home page uses the new name, headline, colour and social link',
          themed.text.includes('Regression Name') && /Regression <span class="grad">headline<\/span>/.test(themed.text)
          && themed.text.includes('--ac-primary:#7c3aed') && themed.text.includes('https://facebook.com/example'), 'settings not applied');
    r = await admin.post('admin/settings.php', { action: 'logo' }, { image: { path: png, name: 'logo.png', type: 'image/png' } });
    check('TC-90', 'Administrator uploads a site logo', /new logo is now shown/.test(flash(r)), flash(r));
    const withLogo = await guest.request('about.php');
    check('TC-91', 'The logo replaces the standard mark on public pages', /<img class="brand-logo" src="[^"]+uploads\/media\/[a-f0-9]{32}\.png"/.test(withLogo.text), 'logo absent');
    r = await admin.post('admin/settings.php', { action: 'logo' }, { image: { path: disguised, name: 'logo.png', type: 'image/png' } });
    check('TC-92', 'A script disguised as a logo is rejected', /does not match|not accepted/.test(flash(r)), flash(r));
    r = await admin.post('admin/settings.php', { action: 'removelogo' });
    await admin.post('admin/settings.php', { ...original, action: 'save' });
    const restored = await guest.request('index.php');
    check('TC-93', 'Removing the logo and restoring the settings returns the site to its original look',
          /logo has been removed/.test(flash(r)) && !restored.text.includes('brand-logo') && !restored.text.includes('Regression Name'), flash(r));

    area('Password management and sign-out');
    r = await cust.post('customer/change-password.php', { currentpassword: 'Test1234', newpassword: 'Newpass123', confirmpassword: 'Newpass123' });
    check('TC-73', 'Change password with the correct current password', /password has been changed/.test(r.text), flash(r));
    r = await guest.post('auth/forgot-password.php', { role: 'customer', email, securityans: 'Monrovia', newpassword: 'Reset1234', confirmpassword: 'Reset1234' });
    check('TC-74', 'Recover the password with the security answer', /password has been reset/.test(r.text), flash(r));
    const fresh = client();
    r = await fresh.login('customer', email, 'Reset1234');
    check('TC-75', 'Sign in with the recovered password', /customer\/index\.php/.test(r.url), r.url);
    r = await fresh.request('auth/logout.php');
    check('TC-76', 'Sign out returns to the sign-in page', /auth\/login\.php|index\.php/.test(r.url), r.url);
    r = await fresh.request('customer/index.php', { follow: false });
    check('TC-77', 'Protected page refused after sign-out', r.status === 302 && /auth\/login\.php/.test(r.location), `${r.status}`);

    const passed = results.filter(x => x.ok).length;
    console.log(`\n${results.length} checks executed, ${passed} passed, ${results.length - passed} failed.`);
    writeFileSync(join(process.cwd(), 'tests', 'last-run.json'), JSON.stringify({ base: BASE, date: new Date().toISOString(), passed, total: results.length, results }, null, 2));
    process.exit(passed === results.length ? 0 : 1);
})().catch(e => { console.error(e); process.exit(2); });

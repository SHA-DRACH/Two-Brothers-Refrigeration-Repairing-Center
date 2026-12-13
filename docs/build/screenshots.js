// Capture the interface screenshots used in Chapter Five.
//
// Run ONLY against a test copy loaded with database/sample-test-data.sql: the
// script uploads sample documents, a sample contract and a sample profile picture.
//   npm install puppeteer-core
//   node screenshots.js <base-url> <output-folder> [phpMyAdmin structure URL]
const path = require('path');
const fs = require('fs');
const os = require('os');
const puppeteer = require('puppeteer-core');
const BASE = process.argv[2].replace(/\/?$/, '/');
const OUT = process.argv[3];
const PMA = process.argv[4];
const CHROME = process.env.CHROME || 'C:/Program Files/Google/Chrome/Application/chrome.exe';
fs.mkdirSync(OUT, { recursive: true });
const TMP = fs.mkdtempSync(path.join(os.tmpdir(), 'acrms-shots-'));
const wait = ms => new Promise(r => setTimeout(r, ms));
const SETTLE = `[data-aos]{opacity:1!important;transform:none!important;transition:none!important}.hero-slide{transition:none!important}`;

async function go(page, url, { width = 1280, height = 800, mobile = false } = {}) {
  await page.setViewport({ width, height, deviceScaleFactor: mobile ? 2 : 1.5, isMobile: mobile, hasTouch: mobile });
  const res = await page.goto(/^http/.test(url) ? url : BASE + url, { waitUntil: 'networkidle2', timeout: 60000 });
  if (res.status() !== 200) throw new Error(url + ' -> ' + res.status());
  await page.addStyleTag({ content: SETTLE });
  await page.evaluate(() => document.fonts.ready);
  await wait(500);
}
// Viewport shot; `max` lets the shot grow to the page's real height up to that limit.
async function shot(page, name, { el, max } = {}) {
  const file = path.join(OUT, name + '.png');
  if (el) {
    const h = await page.$(el);
    if (!h) throw new Error(name + ': no ' + el);
    await h.scrollIntoView(); await wait(300); await h.screenshot({ path: file });
  } else {
    if (max) {
      const vp = page.viewport();
      const need = await page.evaluate(() => {
        const m = document.querySelector('main') || document.body;
        return Math.ceil(m.getBoundingClientRect().bottom + window.scrollY);
      });
      await page.setViewport({ ...vp, height: Math.max(620, Math.min(need + 10, max)) });
      await wait(400);
    }
    await page.screenshot({ path: file });
  }
  console.log('saved', name);
}
async function login(page, role, email, password) {
  await go(page, 'auth/login.php?role=' + role);
  await page.type('#email', email); await page.type('#password', password);
  await Promise.all([page.waitForNavigation({ waitUntil: 'networkidle2' }), page.click('form.needs-validation button[type=submit]')]);
  if (!page.url().includes('/' + role + '/')) throw new Error('sign-in failed for ' + role);
}
async function post(page, url, fields, files = []) {           // same multipart POST a browser form sends
  await go(page, url);
  const payload = files.map(f => ({ field: f.field, name: f.name, type: f.type, b64: fs.readFileSync(f.path).toString('base64') }));
  const status = await page.evaluate(async (fields, files) => {
    const fd = new FormData();
    fd.append('csrf_token', document.querySelector('[name=csrf_token]').value);
    for (const [k, v] of Object.entries(fields)) fd.append(k, v);
    for (const f of files) fd.append(f.field, new Blob([Uint8Array.from(atob(f.b64), c => c.charCodeAt(0))], { type: f.type }), f.name);
    const r = await fetch(location.href, { method: 'POST', body: fd });
    const t = await r.text();
    return r.status + ' ' + (t.match(/role="alert">([^<]+)/) || [, ''])[1].trim();
  }, fields, payload);
  console.log('post', url, '->', status);
}
const reqId = (page, sn) => page.evaluate(async (b, sn) =>
  ((await (await fetch(b + 'admin/requests.php?q=' + sn)).text()).match(/request-view\.php\?id=(\d+)/) || [])[1], BASE, sn);

(async () => {
  const browser = await puppeteer.launch({ executablePath: CHROME, headless: 'new' });
  const fresh = async () => { const ctx = await browser.createBrowserContext(); return { ctx, page: await ctx.newPage() }; };

  // ---- sample files: plainly marked as samples ----
  const p0 = await browser.newPage();
  const pdf = async (name, title, lines) => { await p0.setContent(`<body style="font:14px Arial;padding:40px"><h2>${title}</h2><p><b>SAMPLE – demonstration file</b></p>${lines.map(l => `<p>${l}</p>`).join('')}</body>`);
    const f = path.join(TMP, name); await p0.pdf({ path: f, format: 'A4' }); return f; };
  const report = await pdf('service-report.pdf', 'Service report – drain fix', ['Request TB-2026-100103', 'Condensate tray cleaned; drain pipe re-sloped.']);
  const notes = await pdf('inspection-notes.pdf', 'Drain inspection notes', ['Internal checklist for request TB-2026-100103.']);
  const warranty = await pdf('warranty-card.pdf', 'Warranty card', ['Demonstration unit, LG 1.5 HP split inverter.']);
  const pic = async (name, w, h, body) => { await p0.setViewport({ width: w, height: h }); await p0.setContent(`<body style="margin:0">${body}</body>`); await wait(300);
    const f = path.join(TMP, name); await p0.screenshot({ path: f }); return f; };
  const unit = (bg, label) => `<div style="width:1200px;height:800px;background:linear-gradient(#e8f1fb,${bg});position:relative;font:600 30px Arial;color:#0f1d33"><div style="position:absolute;left:250px;top:180px;width:700px;height:210px;border-radius:26px;background:#fff;box-shadow:0 18px 40px #0f1d3340"><div style="position:absolute;left:30px;right:30px;bottom:26px;height:34px;border-radius:8px;background:#cfdbe8"></div><div style="position:absolute;right:40px;top:34px;width:16px;height:16px;border-radius:50%;background:#22c55e"></div></div><div style="position:absolute;bottom:60px;width:100%;text-align:center">${label}</div></div>`;
  const photoA = await pic('contract-a.png', 1200, 800, unit('#bcd3ee', 'Sample illustration – split unit installation'));
  const photoB = await pic('contract-b.png', 1200, 800, unit('#c5e6df', 'Sample illustration – commissioning'));
  const avatar = await pic('avatar.png', 400, 400, '<svg width="400" height="400" viewBox="0 0 400 400"><rect width="400" height="400" fill="#60a5fa"/><circle cx="200" cy="160" r="78" fill="#fde7d4"/><path d="M60 400c8-92 66-150 140-150s132 58 140 150z" fill="#0f766e"/></svg>');
  await p0.close();

  // ---- prepare sample content through the application's own forms ----
  let { ctx, page } = await fresh();
  await go(page, 'contact.php');
  const contactFields = await page.evaluate(() => [...document.querySelectorAll('form input,form textarea')].map(i => i.name));
  console.log('contact fields', contactFields.join(','));
  await post(page, 'contact.php', { name: 'Test Visitor', email: 'visitor@example.com', mobile: '+231770000199', message: 'Do you service cassette units in Paynesville? This is a sample enquiry.' });
  await ctx.close();
  ({ ctx, page } = await fresh());
  await login(page, 'admin', 'admin@acrms.lr', 'Admin@123');
  const r103 = await reqId(page, 'TB-2026-100103'), r101 = await reqId(page, 'TB-2026-100101'), r105 = await reqId(page, 'TB-2026-100105');
  await post(page, 'admin/contracts.php', { action: 'save', id: 0, title: 'Sample contract: installation of split units', client: 'Demonstration client', sector: 'Commercial', location: 'Monrovia', completiondate: '2026-09-18', description: 'Demonstration entry showing how a completed contract is presented. It does not describe a real client.', status: 1 },
    [{ field: 'images[]', name: 'a.png', type: 'image/png', path: photoA }, { field: 'images[]', name: 'b.png', type: 'image/png', path: photoB }]);
  await ctx.close();
  ({ ctx, page } = await fresh());
  await login(page, 'technician', 'j.kollie@acrms.lr', 'Tech@123');
  const up = (role, f) => ({ action: 'upload', return: role + '/documents.php', ...f });
  await post(page, 'technician/documents.php', up('technician', { title: 'Drain inspection notes', category: 'Inspection checklist', requestid: r103, internal: '1' }), [{ field: 'document', name: 'inspection-notes.pdf', type: 'application/pdf', path: notes }]);
  await post(page, 'technician/documents.php', up('technician', { title: 'Service report – drain fix', category: 'Service report', requestid: r103 }), [{ field: 'document', name: 'service-report.pdf', type: 'application/pdf', path: report }]);
  await ctx.close();
  ({ ctx, page } = await fresh());
  await login(page, 'customer', 'customer@example.com', 'User@123');
  await post(page, 'customer/documents.php', up('customer', { title: 'Warranty card – LG split unit', category: 'Warranty card', requestid: '' }), [{ field: 'document', name: 'warranty-card.pdf', type: 'application/pdf', path: warranty }]);
  await post(page, 'customer/documents.php', up('customer', { title: 'Photo of the indoor unit', category: 'Photo of unit or fault', requestid: r101 }), [{ field: 'document', name: 'indoor-unit.png', type: 'image/png', path: photoA }]);

  // ---- Customer ----
  await go(page, 'customer/index.php', { width: 1440 }); await shot(page, 'ui-customer-dashboard', { max: 1250 });
  await go(page, 'customer/new-request.php'); await shot(page, 'ui-new-request', { max: 1320 });
  await go(page, 'customer/requests.php'); await shot(page, 'ui-customer-requests', { max: 900 });
  await go(page, 'customer/request-view.php?id=' + r105); await shot(page, 'ui-customer-request', { max: 1150 });
  await go(page, 'customer/documents.php'); await shot(page, 'ui-customer-documents', { max: 950 });
  await go(page, 'customer/profile.php');
  await (await page.$('#profilepic')).uploadFile(avatar);
  await Promise.all([page.waitForNavigation({ waitUntil: 'networkidle2' }), page.click('#profile-picture button[type=submit]')]);
  await go(page, 'customer/profile.php'); await shot(page, 'ui-profile', { max: 900 });
  await ctx.close();

  // ---- Technician ----
  ({ ctx, page } = await fresh());
  await login(page, 'technician', 's.toe@acrms.lr', 'Tech@123');
  await go(page, 'technician/index.php'); await shot(page, 'ui-tech-dashboard', { max: 950 });
  await go(page, 'technician/assigned.php'); await shot(page, 'ui-tech-assigned', { max: 850 });
  const job = await page.evaluate(() => (document.querySelector('a[href*="service-update.php?id="]') || {}).href);
  await go(page, job); await shot(page, 'ui-tech-update', { max: 1150 });
  await go(page, 'technician/reports.php'); await shot(page, 'ui-tech-report', { max: 1000 });
  await ctx.close();

  // ---- Administrator ----
  ({ ctx, page } = await fresh());
  await login(page, 'admin', 'admin@acrms.lr', 'Admin@123');
  await go(page, 'admin/index.php', { width: 1440 }); await shot(page, 'ui-admin-dashboard', { max: 1250 });
  await go(page, 'admin/requests.php', { width: 1440 }); await shot(page, 'ui-admin-requests', { max: 1150 });
  await go(page, 'admin/request-view.php?id=' + r101); await shot(page, 'ui-admin-request', { max: 1150 });
  await go(page, 'admin/request-view.php?id=' + r103); await shot(page, 'ui-request-documents', { el: '#documents' });
  for (const [u, n, m] of [['completed.php', 'ui-admin-completed', 1050], ['technicians.php', 'ui-admin-technicians', 1000], ['customers.php', 'ui-admin-customers', 850],
    ['brands.php', 'ui-admin-brands', 950], ['service-types.php', 'ui-admin-service-types', 950], ['documents.php', 'ui-admin-documents', 1000], ['media.php?tab=video', 'ui-admin-media', 900],
    ['contracts.php', 'ui-admin-contracts', 1000], ['pages.php', 'ui-admin-pages', 950], ['enquiries.php', 'ui-admin-enquiries', 800], ['settings.php', 'ui-admin-settings', 1100]]) {
    await go(page, 'admin/' + u, { width: /completed|technicians/.test(u) ? 1440 : 1280 }); await shot(page, n, { max: m });
  }
  await go(page, 'admin/search.php'); await page.type('#liveSearch', 'Sinkor'); await wait(1800); await shot(page, 'ui-admin-search', { max: 850 });
  const iso = d => d.toISOString().slice(0, 10), today = new Date(), from = new Date(today - 45 * 864e5);
  for (const t of ['requests', 'completed', 'technician', 'charges']) {
    await go(page, `admin/reports.php?type=${t}&from=${iso(from)}&to=${iso(today)}`, { width: 1440 }); await shot(page, 'ui-report-' + t, { max: 1150 });
  }
  await go(page, 'admin/index.php', { width: 390, height: 844, mobile: true });
  await page.click('[data-sidebar-toggle]'); await wait(700); await shot(page, 'ui-panel-mobile');
  await ctx.close();

  // ---- Public ----
  ({ ctx, page } = await fresh());
  const section = async (sel, name, h = 800) => { await go(page, 'index.php', { height: h }); await page.evaluate(s => window.scrollTo({ top: document.querySelector(s).offsetTop - 66, behavior: 'instant' }), sel); await wait(900); await shot(page, name); };
  await go(page, 'index.php', { height: 760 }); await wait(1500); await shot(page, 'ui-home-hero');
  await section('#welcome-video', 'ui-home-video');
  await section('#services', 'ui-home-services');
  await go(page, 'contracts.php'); await shot(page, 'ui-contracts-public', { max: 1000 });
  await go(page, 'contact.php'); await shot(page, 'ui-contact', { max: 1000 });
  await go(page, 'track.php?servicenumber=TB-2026-100104'); await shot(page, 'ui-track', { max: 1100 });
  await go(page, 'auth/login.php?role=admin'); await shot(page, 'ui-login');
  await go(page, 'auth/register.php'); await shot(page, 'ui-register', { max: 1000 });
  await go(page, 'auth/forgot-password.php'); await shot(page, 'ui-forgot', { max: 900 });
  await go(page, 'index.php', { width: 390, height: 844, mobile: true }); await shot(page, 'ui-home-mobile');
  if (PMA) {                                                    // only the table list, not the server's other databases
    await go(page, PMA, { width: 1500, height: 1100 }); await wait(2500);
    await shot(page, 'ui-database', { el: '#tablesForm table' });
  }
  await ctx.close();
  await browser.close();
})().catch(e => { console.error(e); process.exit(1); });

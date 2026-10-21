// Capture interface screenshots for Chapter Four.
const path = require('path');
const fs = require('fs');
const puppeteer = require('puppeteer-core');
const BASE = 'http://localhost/AC%20Repairing%20System/';
const OUT = process.argv[2];
fs.mkdirSync(OUT, { recursive: true });

const SETTLE = `[data-aos]{opacity:1!important;transform:none!important;transition:none!important}
  .hero-slide{transition:none!important}`;

async function newContext(browser) {
  const ctx = await browser.createBrowserContext();
  const page = await ctx.newPage();
  return { ctx, page };
}
async function go(page, url, { width = 1440, height = 900, mobile = false } = {}) {
  await page.setViewport({ width, height, deviceScaleFactor: mobile ? 2 : 1.5, isMobile: mobile, hasTouch: mobile });
  await page.goto(BASE + url, { waitUntil: 'networkidle0' });
  await page.addStyleTag({ content: SETTLE });
  await page.evaluate(() => document.fonts.ready);
  await new Promise(r => setTimeout(r, 400));
}
async function login(page, role, email, password) {
  await go(page, 'auth/login.php?role=' + role);
  await page.type('#email', email);
  await page.type('#password', password);
  await Promise.all([page.waitForNavigation({ waitUntil: 'networkidle0' }), page.click('form.needs-validation button[type=submit]')]);
}
async function shot(page, name, clip) {
  const file = path.join(OUT, name + '.png');
  if (typeof clip === 'string') {
    const el = await page.$(clip);
    await el.scrollIntoView();
    await new Promise(r => setTimeout(r, 300));
    await el.screenshot({ path: file });
  } else {
    await page.screenshot({ path: file, fullPage: false });
  }
  console.log('saved', name);
}

(async () => {
  const browser = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: 'new' });
  const AVATAR = path.join(OUT, 'sample-avatar.png');
  { const p = await browser.newPage(); await p.setViewport({ width: 400, height: 400 });
    await p.setContent('<body style="margin:0"><svg width="400" height="400" viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#7dd3fc"/><stop offset="1" stop-color="#2563eb"/></linearGradient></defs><rect width="400" height="400" fill="url(#g)"/><circle cx="200" cy="160" r="78" fill="#fde7d4"/><path d="M200 70c-52 0-84 34-84 78 0 6 1 12 2 17 10-30 40-46 82-46s72 16 82 46c1-5 2-11 2-17 0-44-32-78-84-78z" fill="#1f2937"/><path d="M60 400c8-92 66-150 140-150s132 58 140 150z" fill="#0f766e"/><path d="M168 252l32 40 32-40" fill="#fde7d4"/></svg></body>');
    await p.screenshot({ path: AVATAR }); await p.close(); }

  // ---- Public ----
  let { ctx, page } = await newContext(browser);
  await go(page, 'index.php');
  await shot(page, 'ui-home-hero');
  await go(page, 'index.php');
  await page.evaluate(() => { const v = document.querySelector('#welcome-video'); window.scrollTo(0, v.offsetTop - 70); });
  await new Promise(r => setTimeout(r, 500));
  await shot(page, 'ui-home-video');
  await go(page, 'index.php');
  await page.evaluate(() => { const v = document.querySelector('#services'); window.scrollTo(0, v.offsetTop - 66); });
  await new Promise(r => setTimeout(r, 500));
  await shot(page, 'ui-home-services');
  await go(page, 'index.php', { width: 390, height: 844, mobile: true });
  await shot(page, 'ui-home-mobile');
  await go(page, 'track.php?servicenumber=TB-2026-100104');
  await page.evaluate(() => window.scrollTo(0, 230));
  await new Promise(r => setTimeout(r, 300));
  await shot(page, 'ui-track');
  await go(page, 'contracts.php');
  await shot(page, 'ui-contracts-public');
  await go(page, 'auth/login.php?role=admin');
  await shot(page, 'ui-login');
  await ctx.close();

  // ---- Administrator ----
  ({ ctx, page } = await newContext(browser));
  await login(page, 'admin', 'admin', 'Admin@123');
  await go(page, 'admin/index.php', { height: 1000 });
  await shot(page, 'ui-admin-dashboard');
  await go(page, 'admin/documents.php', { height: 950 });
  await shot(page, 'ui-admin-documents');
  const rid = await page.evaluate(async (b) => {
    const t = await (await fetch(b + 'admin/requests.php?q=TB-2026-100103')).text();
    return (t.match(/request-view\.php\?id=(\d+)/) || [])[1];
  }, BASE);
  await go(page, 'admin/request-view.php?id=' + rid, { height: 1000 });
  await shot(page, 'ui-admin-request');
  await shot(page, 'ui-request-documents', '#documents');
  await go(page, 'admin/media.php?tab=video', { height: 950 });
  await shot(page, 'ui-admin-media');
  await go(page, 'admin/contracts.php', { height: 950 });
  await shot(page, 'ui-admin-contracts');
  await go(page, 'admin/settings.php', { height: 1000 });
  await shot(page, 'ui-admin-settings');
  await go(page, 'admin/index.php', { width: 390, height: 844, mobile: true });
  await page.click('[data-sidebar-toggle]');
  await new Promise(r => setTimeout(r, 600));
  await shot(page, 'ui-panel-mobile');
  await ctx.close();

  // ---- Technician ----
  ({ ctx, page } = await newContext(browser));
  await login(page, 'technician', 'j.kollie@acrms.lr', 'Tech@123');
  await go(page, 'technician/index.php', { height: 950 });
  await shot(page, 'ui-tech-dashboard');
  await ctx.close();

  // ---- Customer ----
  ({ ctx, page } = await newContext(browser));
  await login(page, 'customer', 'customer@example.com', 'User@123');
  await go(page, 'customer/index.php', { height: 950 });
  await shot(page, 'ui-customer-dashboard');
  await go(page, 'customer/documents.php', { height: 950 });
  await shot(page, 'ui-customer-documents');
  await go(page, 'customer/new-request.php', { height: 950 });
  await shot(page, 'ui-new-request');
  await go(page, 'customer/profile.php', { height: 900 });
  const input = await page.$('#profilepic');
  await input.uploadFile(AVATAR);
  await Promise.all([page.waitForNavigation({ waitUntil: 'networkidle0' }), page.click('#profile-picture button[type=submit]')]);
  await go(page, 'customer/profile.php', { height: 900 });
  await shot(page, 'ui-profile');
  await page.evaluate(() => { window.confirm = () => true; });
  await Promise.all([page.waitForNavigation({ waitUntil: 'networkidle0' }), page.click('form input[value=removeavatar] ~ button')]);
  await ctx.close();

  await browser.close();
})().catch(e => { console.error(e); process.exit(1); });

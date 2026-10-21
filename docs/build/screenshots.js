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
  await ctx.close();

  await browser.close();
})().catch(e => { console.error(e); process.exit(1); });

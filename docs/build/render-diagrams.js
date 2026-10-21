// Render every fenced diagram in the thesis chapters to a PNG named after its figure number.
const fs = require('fs');
const path = require('path');
const puppeteer = require('puppeteer-core');

const DOCS = 'C:/xampp/htdocs/AC Repairing System/docs';
const OUT = process.argv[2];
fs.mkdirSync(OUT, { recursive: true });

const figures = [];
for (const file of fs.readdirSync(DOCS).filter(f => /^Chapter-.*\.md$/.test(f))) {
  const lines = fs.readFileSync(path.join(DOCS, file), 'utf8').split(/\r?\n/);
  let caption = null;
  for (let i = 0; i < lines.length; i++) {
    const m = lines[i].match(/^\*\*(Figure \d+\.\d+):/);
    if (m) caption = m[1];
    if (lines[i].startsWith('```')) {
      const body = [];
      i++;
      while (i < lines.length && !lines[i].startsWith('```')) body.push(lines[i++]);
      if (caption) { figures.push({ id: caption, text: body.join('\n') }); caption = null; }
    }
  }
}

(async () => {
  const browser = await puppeteer.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: 'new' });
  const page = await browser.newPage();
  for (const fig of figures) {
    const esc = fig.text.replace(/&/g, '&amp;').replace(/</g, '&lt;');
    await page.setViewport({ width: 1600, height: 800, deviceScaleFactor: 2 });
    await page.setContent(`<!doctype html><html><body style="margin:0;background:#fff">
      <div id="f" style="display:inline-block;padding:22px 26px;background:#fff">
      <pre style="margin:0;font:15px/1.0 Consolas,'Cascadia Mono','Courier New',monospace;color:#0f1d33">${esc}</pre></div></body></html>`);
    const el = await page.$('#f');
    const file = path.join(OUT, fig.id.replace(/\s|\./g, '-').toLowerCase() + '.png');
    await el.screenshot({ path: file });
    const box = await el.boundingBox();
    console.log(fig.id, Math.round(box.width), 'x', Math.round(box.height), '->', path.basename(file));
  }
  await browser.close();
})();

// Build the final thesis .docx from the Markdown chapters in docs/.
// Usage: node build-thesis.js <output.docx> [folder]
//   folder 'short' builds the 86-page version from docs/short; without it the full version is built.
const fs = require('fs');
const path = require('path');
const {
  Document, Packer, Paragraph, TextRun, HeadingLevel, AlignmentType, Table, TableRow, TableCell,
  WidthType, ShadingType, BorderStyle, ImageRun, PageBreak, Footer, PageNumber, NumberFormat,
  TableOfContents, StyleLevel, LevelFormat, ExternalHyperlink, TabStopType, VerticalAlign,
} = require('docx');

const DOCS = path.resolve(__dirname, '..');
const LOGO = path.join(DOCS, 'figures', 'university-logo.jpg');
const OUT = process.argv[2];
const SHORT = process.argv[3] === 'short';            // same type size, line spacing and margins; smaller pictures
const SRC = SHORT ? path.join(DOCS, 'short') : DOCS;

const FONT = 'Times New Roman';
const PAGE_W = 11906, PAGE_H = 16838;                  // A4
const M_LEFT = 1800, M_RIGHT = 1440, M_TOP = 1440, M_BOTTOM = 1440;   // 1.25" binding margin
const CONTENT_W = PAGE_W - M_LEFT - M_RIGHT;          // 8666 DXA
const CONTENT_IN = CONTENT_W / 1440;

// ------------------------------------------------------------------ inline
function inline(text, base = {}) {
  const runs = [];
  // tokens: **bold**, *italic*, `code`, [text](url)
  const re = /(\*\*([^*]+?)\*\*|\*([^*\s][^*]*?)\*|`([^`]+)`|\[([^\]]+)\]\(([^)]+)\))/g;
  let last = 0, m;
  const push = (t, o = {}) => { if (t) runs.push(new TextRun({ text: t, font: FONT, ...base, ...o })); };
  while ((m = re.exec(text))) {
    push(text.slice(last, m.index));
    if (m[2] !== undefined) {
      // bold may contain *italic*
      const inner = m[2];
      const parts = inner.split(/\*([^*]+)\*/);
      parts.forEach((p, i) => push(p, { bold: true, italics: i % 2 === 1 || base.italics }));
    } else if (m[3] !== undefined) push(m[3], { italics: true });
    else if (m[4] !== undefined) push(m[4], { font: 'Consolas', size: base.size ? base.size - 2 : 20 });
    else if (m[5] !== undefined) push(m[5]);
    last = m.index + m[0].length;
  }
  push(text.slice(last));
  return runs;
}

function para(text, opts = {}) {
  return new Paragraph({ children: inline(text, opts.run || {}), ...opts.p });
}

// ------------------------------------------------------------------ images
function pngSize(buf) {
  if (buf.readUInt32BE(0) === 0x89504e47) return { w: buf.readUInt32BE(16), h: buf.readUInt32BE(20) };
  // JPEG: scan for SOF
  let i = 2;
  while (i < buf.length) {
    if (buf[i] !== 0xff) { i++; continue; }
    const marker = buf[i + 1];
    const len = buf.readUInt16BE(i + 2);
    if (marker >= 0xc0 && marker <= 0xc3) return { h: buf.readUInt16BE(i + 5), w: buf.readUInt16BE(i + 7) };
    i += 2 + len;
  }
  return { w: 800, h: 600 };
}
// Height limits in inches for the diagrams of the short version.
const DIAGRAM_H = { '3-1': 3.6, '4-1': 3.2, '4-2': 2.7, '4-3': 3.5, '4-4': 4.6, '4-5': 7.0, '4-6': 4.9, '4-7': 4.2, '4-8': 6.4, '4-9': 5.6 };
function image(file, maxWIn = CONTENT_IN, maxHIn = 8.2) {
  const buf = fs.readFileSync(file);
  const { w, h } = pngSize(buf);
  let wIn = maxWIn, hIn = wIn * h / w;
  if (hIn > maxHIn) { hIn = maxHIn; wIn = hIn * w / h; }
  return new Paragraph({
    alignment: AlignmentType.CENTER, keepNext: true, spacing: { before: 120, after: 60 },
    children: [new ImageRun({ type: file.endsWith('.jpg') ? 'jpg' : 'png', data: buf,
      transformation: { width: Math.round(wIn * 96), height: Math.round(hIn * 96) },
      altText: { title: path.basename(file), description: path.basename(file), name: path.basename(file) } })],
  });
}
const figFile = (id) => path.join(DOCS, 'figures', id.replace(/\s|\./g, '-').toLowerCase() + '.png');

// ------------------------------------------------------------------ tables
function cellsOf(line) {
  return line.trim().replace(/^\|/, '').replace(/\|$/, '').split(/(?<!\\)\|/).map(c => c.trim().replace(/\\\|/g, '|'));
}
function table(lines) {
  const rows = lines.filter((l, i) => !(i === 1 && /^\|?\s*:?-{2,}/.test(l.trim()))).map(cellsOf);
  const n = Math.max(...rows.map(r => r.length));
  // column widths from content length (sqrt-damped), min 900
  const weight = Array.from({ length: n }, (_, c) => Math.max(...rows.map(r => Math.sqrt((r[c] || '').length + 4))));
  const total = weight.reduce((a, b) => a + b, 0);
  let widths = weight.map(w => Math.max(800, Math.round(CONTENT_W * w / total)));
  const diff = CONTENT_W - widths.reduce((a, b) => a + b, 0);
  widths[widths.indexOf(Math.max(...widths))] += diff;
  const border = { style: BorderStyle.SINGLE, size: 4, color: '8A97AB' };
  const borders = { top: border, bottom: border, left: border, right: border };
  return new Table({
    width: { size: CONTENT_W, type: WidthType.DXA }, columnWidths: widths,
    rows: rows.map((r, ri) => new TableRow({
      tableHeader: ri === 0, cantSplit: true,
      children: Array.from({ length: n }, (_, c) => new TableCell({
        width: { size: widths[c], type: WidthType.DXA }, borders,
        shading: ri === 0 ? { type: ShadingType.CLEAR, color: 'auto', fill: 'DCE6F2' } : undefined,
        margins: { top: SHORT ? 25 : 50, bottom: SHORT ? 25 : 50, left: 90, right: 90 }, verticalAlign: VerticalAlign.TOP,
        children: [new Paragraph({ spacing: { before: 0, after: 0, line: 240 }, alignment: AlignmentType.LEFT,
          children: inline(r[c] || '', { size: 19, bold: ri === 0 || undefined }) })],
      })),
    })),
  });
}

// ------------------------------------------------------------------ markdown → blocks
function chapterBlocks(md, { references = false } = {}) {
  const out = [];
  const lines = md.split(/\r?\n/);
  let i = 0, pendingFigure = null, chapterTitle = [];
  const flushChapter = () => {
    if (!chapterTitle.length) return;
    out.push(new Paragraph({ heading: HeadingLevel.HEADING_1, pageBreakBefore: true, alignment: AlignmentType.CENTER,
      spacing: { before: 0, after: 360 },
      children: chapterTitle.flatMap((t, k) => [new TextRun({ text: t, break: k ? 1 : 0 })]) }));
    chapterTitle = [];
  };
  while (i < lines.length) {
    const line = lines[i];
    if (/^# /.test(line)) { chapterTitle.push(line.slice(2).trim()); i++; continue; }
    if (chapterTitle.length && line.trim() === '') { i++; continue; }   // the title line follows the chapter number
    flushChapter();
    if (line.trim() === '' || /^---+\s*$/.test(line.trim())) { i++; continue; }
    if (/^\*The references cited/.test(line) || /^\*Formatted in accordance/.test(line)) { i++; continue; }
    if (references && /^## Note on the sources used/.test(line)) break;
    const h = line.match(/^(#{2,4}) (.*)$/);
    if (h) {
      const lvl = h[1].length;
      out.push(new Paragraph({ heading: lvl === 2 ? HeadingLevel.HEADING_2 : lvl === 3 ? HeadingLevel.HEADING_3 : HeadingLevel.HEADING_4,
        keepNext: true, children: inline(h[2]) }));
      i++; continue;
    }
    // figure / table captions
    const fig = line.match(/^\*\*(Figure \d+\.\d+):\s*(.*?)\*\*\s*$/);
    if (fig) { pendingFigure = { id: fig[1], title: fig[2] }; i++; continue; }
    const tcap = line.match(/^\*\*(Table [\dA-Za-z.]+):\s*(.*?)\*\*\s*$/) || line.match(/^\*\*(`tbl\w+`[^*]*)\*\*\s*$/);
    if (tcap) {
      const text = tcap[2] !== undefined ? `${tcap[1]}: ${tcap[2]}` : tcap[1];
      out.push(new Paragraph({ style: tcap[2] !== undefined ? 'TableCaption' : undefined, keepNext: true,
        spacing: { before: 240, after: 100 }, children: inline(text.replace(/`/g, ''), { bold: true }) }));
      i++; continue;
    }
    if (line.startsWith('```')) {
      const body = []; i++;
      while (i < lines.length && !lines[i].startsWith('```')) body.push(lines[i++]);
      i++;
      if (pendingFigure && fs.existsSync(figFile(pendingFigure.id))) {
        out.push(image(figFile(pendingFigure.id), CONTENT_IN, SHORT ? DIAGRAM_H[pendingFigure.id.match(/\d\.\d+/)[0].replace('.', '-')] : 8.2));
        out.push(figCaption(pendingFigure)); pendingFigure = null;
      } else {
        body.forEach(b => out.push(new Paragraph({ spacing: { before: 0, after: 0, line: 240 },
          children: [new TextRun({ text: b || ' ', font: 'Consolas', size: 16 })] })));
      }
      continue;
    }
    if (line.trim() === '<!-- pair -->') {                    // two captioned screenshots side by side
      const pair = []; i++;
      while (pair.length < 2) {
        const c = lines[i].match(/^\*\*(Figure \d+\.\d+):\s*(.*?)\*\*\s*$/), p = lines[i].match(/^!\[[^\]]*\]\(([^)]+)\)/);
        if (c) pendingFigure = { id: c[1], title: c[2] };
        if (p) { pair.push({ ...pendingFigure, file: path.join(DOCS, p[1]) }); pendingFigure = null; }
        i++;
      }
      out.push(figurePair(pair)); if (!/^(\*\*Figure|<!-- pair)/.test(lines.slice(i).find(l => l.trim()) || '')) out.push(new Paragraph({ spacing: { before: 0, after: 0, line: 160, lineRule: 'exact' }, children: [] })); continue;
    }
    const img = line.match(/^!\[[^\]]*\]\(([^)]+)\)/);
    if (img) {
      out.push(image(path.join(DOCS, img[1]), CONTENT_IN, SHORT ? (/database/.test(img[1]) ? 2.6 : 2.45) : 5.6));
      if (pendingFigure) { out.push(figCaption(pendingFigure)); pendingFigure = null; }
      i++; continue;
    }
    if (line.trim().startsWith('|')) {
      const tl = [];
      while (i < lines.length && lines[i].trim().startsWith('|')) tl.push(lines[i++]);
      out.push(table(tl));
      out.push(new Paragraph({ spacing: SHORT ? { before: 0, after: 0, line: 200, lineRule: 'exact' } : { before: 0, after: 120 }, children: [] }));
      continue;
    }
    const li = line.match(/^(\s*)([-*]|\d+\.)\s+(.*)$/);
    if (li && !/^\*\*/.test(line.trim())) {
      const numbered = /\d+\./.test(li[2]);
      out.push(new Paragraph({ numbering: { reference: numbered ? 'numbers' : 'bullets', level: li[1].length >= 2 ? 1 : 0, instance: numbered ? listInstance : 0 },
        alignment: AlignmentType.JUSTIFIED, spacing: { after: 60 }, children: inline(li[3]) }));
      i++;
      if (!(lines[i] || '').match(/^\s*(\d+\.)\s/)) listInstance++;
      continue;
    }
    if (line.startsWith('>')) {
      out.push(new Paragraph({ indent: { left: 567, right: 567 }, children: inline(line.replace(/^>\s?/, ''), { italics: true }) }));
      i++; continue;
    }
    // ordinary paragraph: join following non-blank lines
    const buf = [line.trim()]; i++;
    while (i < lines.length && lines[i].trim() !== '' && !/^(#|\||```|!\[|>|\s*[-*]\s|\s*\d+\.\s|---)/.test(lines[i]) && !/^\*\*(Figure|Table) /.test(lines[i])) buf.push(lines[i++].trim());
    const text = buf.join(' ');
    if (references) {
      out.push(new Paragraph({ indent: { left: 720, hanging: 720 }, alignment: AlignmentType.LEFT, spacing: SHORT ? { after: 100, line: 276 } : { after: 160 }, children: inline(text) }));
    } else {
      out.push(new Paragraph({ alignment: AlignmentType.JUSTIFIED, children: inline(text) }));
    }
  }
  flushChapter();
  return out;
}
let listInstance = 1;
function figurePair(pair) {
  const none = { style: BorderStyle.NONE, size: 0, color: 'FFFFFF' }, half = CONTENT_W / 2;
  return new Table({ width: { size: CONTENT_W, type: WidthType.DXA }, columnWidths: [half, half],
    borders: { top: none, bottom: none, left: none, right: none, insideHorizontal: none, insideVertical: none },
    rows: [new TableRow({ cantSplit: true, children: pair.map(f => new TableCell({ width: { size: half, type: WidthType.DXA },
      borders: { top: none, bottom: none, left: none, right: none }, margins: { left: 60, right: 60 }, verticalAlign: VerticalAlign.BOTTOM,
      children: [image(f.file, half / 1440 - 0.1, 2.25),
        new Paragraph({ style: 'FigureCaption', alignment: AlignmentType.CENTER, spacing: { before: 40, after: 120, line: 252 },
          children: [new TextRun({ text: `${f.id}: `, bold: true, font: FONT }), new TextRun({ text: f.title.replace(/\*/g, ''), font: FONT })] })] })) })] });
}
function figCaption(f) {
  return new Paragraph({ style: 'FigureCaption', alignment: AlignmentType.CENTER, spacing: { before: 60, after: 280 },
    children: [new TextRun({ text: `${f.id}: `, bold: true, font: FONT }), new TextRun({ text: f.title.replace(/\*/g, ''), font: FONT })] });
}

// ------------------------------------------------------------------ front matter
const read = (f) => fs.readFileSync(path.join(SRC, f), 'utf8');
const front = read('00-Front-Matter.md');
function section(md, heading) {
  const start = md.indexOf('## ' + heading);
  const rest = md.slice(start + heading.length + 3);
  const end = rest.search(/\n## |\n---/);
  return rest.slice(0, end < 0 ? undefined : end).trim();
}
function frontPage(title, md, { centerBody = false, samePage = false } = {}) {
  const items = [new Paragraph({ heading: HeadingLevel.HEADING_1, pageBreakBefore: !samePage, alignment: AlignmentType.CENTER,
    spacing: { before: samePage ? 720 : 0, after: 360 }, children: [new TextRun(title)] })];
  for (const block of md.split(/\n\s*\n/)) {
    const t = block.trim(); if (!t) continue;
    if (t.startsWith('|')) { items.push(table(t.split('\n'))); continue; }
    items.push(new Paragraph({ alignment: centerBody ? AlignmentType.CENTER : AlignmentType.JUSTIFIED,
      children: inline(t.replace(/\n/g, ' ')), spacing: { after: 200 } }));
  }
  return items;
}
function sigBlock(md) {
  // Declaration / certification: signature lines as separate left-aligned paragraphs.
  return md.split(/\n\s*\n/).map(b => b.trim()).filter(Boolean).map(b => new Paragraph({
    alignment: /^_{3,}|^Signature/.test(b) || b.length < 90 ? AlignmentType.LEFT : AlignmentType.JUSTIFIED,
    spacing: { before: /^_{3,}|^Signature/.test(b) ? 480 : 0, after: 120 },
    tabStops: [{ type: TabStopType.LEFT, position: 5200 }],
    children: inline(b.replace(/\s{4,}Date:/, '\tDate:').replace(/\n/g, ' ')),
  }));
}

const titlePage = [
  new Paragraph({ alignment: AlignmentType.CENTER, spacing: { after: 120, line: 276 }, children: [new TextRun({ text: 'APEX UNIVERSITY OF LIBERIA (AUL)', bold: true, size: 32, font: FONT })] }),
  image(LOGO, 1.6, 1.6),
  new Paragraph({ alignment: AlignmentType.CENTER, spacing: { after: 0, line: 276 }, children: [new TextRun({ text: 'College of Engineering and Technology', size: 26, font: FONT })] }),
  new Paragraph({ alignment: AlignmentType.CENTER, spacing: { after: 600, line: 276 }, children: [new TextRun({ text: 'Department of Computer Science', size: 26, font: FONT })] }),
  new Paragraph({ alignment: AlignmentType.CENTER, spacing: { after: 480, line: 300 }, children: [new TextRun({ text: 'IMPLEMENTATION OF AN AIR CONDITIONER REPAIR AND MAINTENANCE MANAGEMENT SYSTEM: A CASE STUDY OF TWO BROTHERS REFRIGERATION REPAIRING CENTER, LIBERIA', bold: true, size: 30, font: FONT })] }),
  new Paragraph({ alignment: AlignmentType.CENTER, spacing: { after: 480, line: 300 }, children: [new TextRun({ text: 'A project submitted to the Department of Computer Science, College of Engineering and Technology, Apex University of Liberia, in partial fulfilment of the requirements for the award of the degree of Bachelor of Science (B.Sc.) in Computer Science', size: 24, font: FONT })] }),
  new Paragraph({ alignment: AlignmentType.CENTER, spacing: { after: 120 }, children: [new TextRun({ text: 'BY', bold: true, size: 24, font: FONT })] }),
  new Paragraph({ alignment: AlignmentType.CENTER, spacing: { after: 0 }, children: [new TextRun({ text: 'PAUL Y. YEAWOLEE', bold: true, size: 28, font: FONT })] }),
  new Paragraph({ alignment: AlignmentType.CENTER, spacing: { after: 480 }, children: [new TextRun({ text: 'ID No.: 2110294', size: 24, font: FONT })] }),
  new Paragraph({ alignment: AlignmentType.CENTER, spacing: { after: 0 }, children: [new TextRun({ text: 'Supervisor: ', size: 24, font: FONT }), new TextRun({ text: 'Hon. Jerry K. Yogboh, Sr', bold: true, size: 24, font: FONT })] }),
  new Paragraph({ alignment: AlignmentType.CENTER, spacing: { before: 480 }, children: [new TextRun({ text: 'October 2026', bold: true, size: 24, font: FONT })] }),
];

const frontMatter = [
  new Paragraph({ heading: HeadingLevel.HEADING_1, alignment: AlignmentType.CENTER, spacing: { after: 360 }, children: [new TextRun('DECLARATION')] }),
  ...sigBlock(section(front, 'DECLARATION')),
  new Paragraph({ heading: HeadingLevel.HEADING_1, pageBreakBefore: true, alignment: AlignmentType.CENTER, spacing: { after: 360 }, children: [new TextRun('CERTIFICATION')] }),
  ...sigBlock(section(front, 'CERTIFICATION')),
  ...frontPage('DEDICATION', section(front, 'DEDICATION'), { centerBody: true }),
  ...frontPage('ACKNOWLEDGEMENTS', section(front, 'ACKNOWLEDGEMENTS'), { samePage: SHORT }),
  ...frontPage('ABSTRACT', section(front, 'ABSTRACT')),
  new Paragraph({ heading: HeadingLevel.HEADING_1, pageBreakBefore: true, alignment: AlignmentType.CENTER, spacing: { after: 240 }, children: [new TextRun('TABLE OF CONTENTS')] }),
  new TableOfContents('Table of Contents', { hyperlink: true, headingStyleRange: '1-3' }),
  new Paragraph({ heading: HeadingLevel.HEADING_1, pageBreakBefore: true, alignment: AlignmentType.CENTER, spacing: { after: 240 }, children: [new TextRun('LIST OF TABLES')] }),
  new TableOfContents('List of Tables', { hyperlink: true, stylesWithLevels: [new StyleLevel('TableCaption', 1)] }),
  new Paragraph({ heading: HeadingLevel.HEADING_1, pageBreakBefore: !SHORT, alignment: AlignmentType.CENTER, spacing: { before: SHORT ? 360 : 0, after: 240 }, children: [new TextRun('LIST OF FIGURES')] }),
  new TableOfContents('List of Figures', { hyperlink: true, stylesWithLevels: [new StyleLevel('FigureCaption', 1)] }),
  ...frontPage('LIST OF ABBREVIATIONS', section(front, 'LIST OF ABBREVIATIONS'), { samePage: SHORT }),
];

// ------------------------------------------------------------------ body
const files = ['Chapter-One-Introduction.md', 'Chapter-Two-Literature-Review.md', 'Chapter-Three-Existing-System-Analysis.md',
  'Chapter-Four-System-Analysis-and-Design.md', 'Chapter-Five-Implementation-Testing-and-Results.md',
  'Chapter-Six-Summary-Conclusion-and-Recommendations.md'];
const body = files.flatMap(f => chapterBlocks(read(f)));
const refs = chapterBlocks(read('References.md'), { references: true });

const pageFooter = new Footer({ children: [new Paragraph({ alignment: AlignmentType.CENTER, children: [new TextRun({ children: [PageNumber.CURRENT], font: FONT, size: 22 })] })] });
const pageProps = (fmt, start) => ({
  page: { size: { width: PAGE_W, height: PAGE_H }, margin: { top: M_TOP, bottom: M_BOTTOM, left: M_LEFT, right: M_RIGHT, footer: 708 },
          pageNumbers: start ? { start, formatType: fmt } : undefined },
});

const doc = new Document({
  creator: 'Paul Y. Yeawolee',
  title: 'Implementation of an Air Conditioner Repair and Maintenance Management System',
  description: 'B.Sc. Computer Science project, Apex University of Liberia',
  features: { updateFields: true },
  styles: {
    default: { document: { run: { font: FONT, size: 24 }, paragraph: { spacing: { line: 360, after: SHORT ? 120 : 160 } } } },
    paragraphStyles: [
      { id: 'Heading1', name: 'Heading 1', basedOn: 'Normal', next: 'Normal', quickFormat: true,
        run: { font: FONT, size: 28, bold: true, allCaps: true, color: '000000' }, paragraph: { spacing: { before: 0, after: 360, line: 300 }, outlineLevel: 0 } },
      { id: 'Heading2', name: 'Heading 2', basedOn: 'Normal', next: 'Normal', quickFormat: true,
        run: { font: FONT, size: 26, bold: true, color: '000000' }, paragraph: { spacing: { before: SHORT ? 280 : 360, after: SHORT ? 120 : 160 }, outlineLevel: 1 } },
      { id: 'Heading3', name: 'Heading 3', basedOn: 'Normal', next: 'Normal', quickFormat: true,
        run: { font: FONT, size: 24, bold: true, italics: true, color: '000000' }, paragraph: { spacing: { before: 240, after: 120 }, outlineLevel: 2 } },
      { id: 'Heading4', name: 'Heading 4', basedOn: 'Normal', next: 'Normal', quickFormat: true,
        run: { font: FONT, size: 24, bold: true, color: '000000' }, paragraph: { spacing: { before: 200, after: 100 }, outlineLevel: 3 } },
      ...[1, 2, 3].map(n => ({ id: 'TOC' + n, name: 'toc ' + n, basedOn: 'Normal', next: 'Normal',
        run: { font: FONT, size: SHORT ? 22 : 23 }, paragraph: { spacing: { before: 0, after: SHORT ? 0 : 50, line: SHORT ? 240 : 290 }, indent: { left: (n - 1) * 240 } } })),
      { id: 'TableCaption', name: 'TableCaption', basedOn: 'Normal', next: 'Normal', run: { font: FONT, size: 22, bold: true } },
      { id: 'FigureCaption', name: 'FigureCaption', basedOn: 'Normal', next: 'Normal', run: { font: FONT, size: 22 } },
    ],
  },
  numbering: {
    config: [
      { reference: 'bullets', levels: [
        { level: 0, format: LevelFormat.BULLET, text: '\u2022', alignment: AlignmentType.LEFT, style: { paragraph: { indent: { left: 720, hanging: 360 } } } },
        { level: 1, format: LevelFormat.BULLET, text: '\u25E6', alignment: AlignmentType.LEFT, style: { paragraph: { indent: { left: 1440, hanging: 360 } } } } ] },
      { reference: 'numbers', levels: [
        { level: 0, format: LevelFormat.DECIMAL, text: '%1.', alignment: AlignmentType.LEFT, style: { paragraph: { indent: { left: 720, hanging: 360 } } } },
        { level: 1, format: LevelFormat.LOWER_LETTER, text: '%2)', alignment: AlignmentType.LEFT, style: { paragraph: { indent: { left: 1440, hanging: 360 } } } } ] },
    ],
  },
  sections: [
    { properties: pageProps(), children: titlePage },
    { properties: pageProps(NumberFormat.LOWER_ROMAN, 2), footers: { default: pageFooter }, children: frontMatter },
    { properties: pageProps(NumberFormat.DECIMAL, 1), footers: { default: pageFooter }, children: [...body, ...refs] },
  ],
});

// The first chapter must not start with an extra blank page: its pageBreakBefore is at the top of a new section.
Packer.toBuffer(doc).then(buf => { fs.writeFileSync(OUT, buf); console.log('written', OUT, (buf.length / 1048576).toFixed(1) + ' MB'); });

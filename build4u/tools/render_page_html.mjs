/**
 * Regenerates the <main> markup of the Build4U page templates from the page's
 * own React build, so the prerendered HTML and the hydrated app stay identical.
 *
 * The theme hydrates #root (see js/chunks/client.js), so the static markup in
 * page-templates/<key>.php has to match what React renders. This script renders
 * each page in jsdom (createRoot, no prerendered markup), takes the <main
 * id="main"> element and writes it into the template between the ob_start()
 * marker and the build4u_compact() call.
 *
 * Usage (development only):
 *   npm install jsdom
 *   node tools/render_page_html.mjs            # all pages
 *   node tools/render_page_html.mjs home         # one page
 *
 * Pass --check to only report pages whose template markup is out of date.
 * Pass --preview to also write a static preview of every page to .preview/
 * (serve it with: python3 -m http.server --bind 0.0.0.0 8000 -d .preview).
 */
import { JSDOM, VirtualConsole } from 'jsdom';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const THEME = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const JS = path.join(THEME, 'js');
const PAGE_DATA = JSON.parse(fs.readFileSync(path.join(THEME, 'data/pages.json'), 'utf8'));

const pages = Object.entries(PAGE_DATA)
  .filter(([key]) => key !== '_fallback')
  .map(([key, data]) => ({
    key,
    path: data.path,
    // The 404 page is not a page template: it is 404.php in the theme root.
    template: data.template || (key === '404' ? '404.php' : null),
  }))
  .filter((page) => page.template);

const only = process.argv[2] && !process.argv[2].startsWith('--') ? process.argv[2] : null;
const checkOnly = process.argv.includes('--check');
const preview = process.argv.includes('--preview');

function copyDir(from, to) {
  fs.mkdirSync(to, { recursive: true });
  for (const f of fs.readdirSync(from, { withFileTypes: true })) {
    const a = path.join(from, f.name);
    const b = path.join(to, f.name);
    if (f.isDirectory()) copyDir(a, b);
    else fs.copyFileSync(a, b);
  }
}

// Node needs the theme's ES modules in a folder marked as "type": "module".
const WORK = fs.mkdtempSync(path.join(os.tmpdir(), 'build4u-render-'));
copyDir(JS, path.join(WORK, 'js'));
fs.writeFileSync(path.join(WORK, 'package.json'), '{"type":"module"}');

function makeDom(url) {
  const vc = new VirtualConsole();
  vc.on('error', () => {});
  vc.on('jsdomError', () => {});
  const dom = new JSDOM('<!doctype html><html data-theme="light"><head></head><body><div id="root"></div></body></html>', {
    url,
    pretendToBeVisual: true,
    virtualConsole: vc,
  });
  const { window } = dom;
  globalThis.window = window;
  globalThis.document = window.document;
  Object.defineProperty(globalThis, 'navigator', { value: window.navigator, configurable: true });
  for (const key of Object.getOwnPropertyNames(window)) {
    if (key in globalThis) continue;
    try { globalThis[key] = window[key]; } catch { /* ignore */ }
  }
  globalThis.Window = window.Window;
  globalThis.MutationObserver = window.MutationObserver;
  globalThis.getComputedStyle = window.getComputedStyle.bind(window);
  globalThis.requestAnimationFrame = (cb) => setTimeout(() => cb(Date.now()), 16);
  globalThis.cancelAnimationFrame = (id) => clearTimeout(id);
  class IO {
    constructor(cb) { this.cb = cb; }
    observe(el) { this.cb([{ isIntersecting: true, target: el, intersectionRatio: 1 }], this); }
    unobserve() {}
    disconnect() {}
  }
  class RO { observe() {} unobserve() {} disconnect() {} }
  window.IntersectionObserver = IO;
  globalThis.IntersectionObserver = IO;
  window.ResizeObserver = RO;
  globalThis.ResizeObserver = RO;
  if (!window.matchMedia) {
    window.matchMedia = () => ({ matches: false, addEventListener() {}, removeEventListener() {}, addListener() {}, removeListener() {} });
  }
  window.scrollTo = () => {};
  window.HTMLElement.prototype.scrollTo = () => {};
  window.Element.prototype.getBoundingClientRect = function () {
    return { top: 0, left: 0, bottom: 100, right: 100, width: 100, height: 100, x: 0, y: 0, toJSON() {} };
  };
  return dom;
}

/** Break the compact markup at tag boundaries only, so no text node is split. */
function pretty(html) {
  let depth = 0;
  let out = '';
  let i = 0;
  const tokens = html.match(/<!--[\s\S]*?-->|<[^>]+>|[^<]+/g) || [];
  for (const token of tokens) {
    const isClose = /^<\//.test(token);
    const isTag = token.startsWith('<');
    const isVoid = /^<(area|base|br|col|embed|hr|img|input|link|meta|source|track|wbr)\b/i.test(token);
    if (isClose) depth = Math.max(0, depth - 1);
    if (isTag && !isClose) {
      // Keep the tag on the same line when the text before it ends with a space:
      // build4u_compact() strips indentation, so that space would be lost.
      if (!out.endsWith('\n') && !out.endsWith(' ')) out += '\n' + '  '.repeat(depth);
      out += token;
      if (!isVoid && !token.endsWith('/>')) depth += 1;
      continue;
    }
    if (!isTag) {
      out += token; // text stays on the same line as its tags
      continue;
    }
    out += token;
  }
  return out.replace(/\n{2,}/g, '\n').trim();
}

const results = [];
for (const page of pages) {
  if (only && page.key !== only) continue;
  const dom = makeDom('https://build4u.in' + page.path);
  await import(path.join(WORK, 'js', page.key + '.js'));
  await new Promise((r) => setTimeout(r, 250));
  const main = dom.window.document.querySelector('#root main#main');
  if (!main) {
    console.error('no <main> rendered for', page.key);
    process.exitCode = 1;
    continue;
  }
  const prettyMain = pretty(main.outerHTML);
  const root = dom.window.document.getElementById('root');
  results.push({ ...page, html: prettyMain, root: root ? root.innerHTML : '', data: PAGE_DATA[page.key] });
  dom.window.close();
}

for (const r of results) {
  const file = path.join(THEME, r.template);
  const src = fs.readFileSync(file, 'utf8');
  const startMarker = 'ob_start();\n?>\n';
  const endMarker = '\n<?php\necho build4u_compact( ob_get_clean() );';
  const start = src.indexOf(startMarker);
  const end = src.indexOf(endMarker);
  if (start < 0 || end < 0) {
    console.error('markers not found in', r.template);
    process.exitCode = 1;
    continue;
  }
  const current = src.slice(start + startMarker.length, end);
  const next = r.html + '\n';
  if (current === next) {
    console.log('unchanged', r.key);
    continue;
  }
  if (checkOnly) {
    console.log('OUT OF DATE', r.key);
    process.exitCode = 1;
    continue;
  }
  fs.writeFileSync(file, src.slice(0, start + startMarker.length) + next + src.slice(end));
  console.log('updated', r.key, `(${next.length} chars)`);
}

if (preview) {
  const out = path.join(THEME, '.preview');
  fs.rmSync(out, { recursive: true, force: true });
  for (const r of results) {
    const urlPath = r.path || '/' + r.key + '/';
    const dir = path.join(out, urlPath === '/' ? '' : urlPath.replace(/^\/|\/$/g, ''));
    fs.mkdirSync(dir, { recursive: true });
    // Cache-bust with the file mtime so a browser never renders fresh markup against
    // a stylesheet it cached before the last edit.
    const stamp = (rel) => {
      try { return '?v=' + Math.round(fs.statSync(path.join(THEME, rel)).mtimeMs); }
      catch { return ''; }
    };
    const css = ['common', 'header', 'footer'].map((n) => `<link rel="stylesheet" href="/css/${n}.css${stamp('css/' + n + '.css')}">`).join('');
    const pageCss = `<link rel="stylesheet" href="/css/pages/${r.key}.css${stamp('css/pages/' + r.key + '.css')}">`;
    // Extra assets declared in data/pages.json head_assets (currently the appended
    // interactive blocks), rewritten from {{THEME}} URLs to the preview paths.
    const extraAssets = (r.data.head_assets || [])
      .filter((tag) => tag.indexOf('eco-blocks') !== -1)
      .map((tag) => {
        const m = tag.match(/(?:href|src)="\{\{THEME\}\}\/([^"?]+)"/);
        if (!m) return '';
        const url = '/' + m[1];
        return tag.indexOf('<link') === 0
          ? `<link rel="stylesheet" href="${url}${stamp(m[1])}">`
          : `<script type="module" src="${url}${stamp(m[1])}"></script>`;
      })
      .join('');
    const html = `<!doctype html>
<html lang="en-IN" class="rd" data-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<title>${r.data.title}</title>
<meta name="description" content="${r.data.description}">
${r.data.head_extra || ''}
${css}${pageCss}${extraAssets}
</head>
<body>
<div id="root">${r.root}</div>
<script type="module" src="/js/${r.key}.js${stamp('js/' + r.key + '.js')}"></script>
</body>
</html>
`;
    fs.writeFileSync(path.join(dir, 'index.html'), html);
  }
  for (const asset of ['js', 'css']) {
    const link = path.join(out, asset);
    if (!fs.existsSync(link)) fs.symlinkSync(path.join(THEME, asset), link, 'dir');
  }
  console.log('preview written to .preview/ (' + results.length + ' pages)');
}

fs.rmSync(WORK, { recursive: true, force: true });

// jsdom keeps timers alive; exit explicitly so the command finishes.
process.exit(process.exitCode || 0);

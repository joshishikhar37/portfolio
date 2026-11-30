#!/usr/bin/env node
// Static checks for the deployable site in site/. No dependencies.
// Fails (exit 1) on anything that would ship broken: missing files, bad links,
// missing SEO basics, broken sitemap, misconfigured Netlify form, leftover placeholders.
import { readFileSync, readdirSync, statSync, existsSync } from 'node:fs';
import { join, dirname, resolve, relative, extname } from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = resolve(process.argv[2] || 'site');
const SITE_URL = 'https://joshishikhar.com.np/';
const errors = [];
const fail = (file, msg) => errors.push(`${relative(process.cwd(), file)}: ${msg}`);

const walk = (dir) => readdirSync(dir).flatMap((n) => {
  const p = join(dir, n);
  return statSync(p).isDirectory() ? walk(p) : [p];
});
const files = walk(ROOT);
const htmlFiles = files.filter((f) => f.endsWith('.html'));
const cssFiles = files.filter((f) => f.endsWith('.css') && !f.includes(`${join('assets', 'vendor')}`));

// Resolve a local reference from a file to an absolute path on disk (or null if external)
function target(fromFile, ref) {
  if (!ref) return null;
  if (/^(https?:|mailto:|tel:|data:|javascript:|#)/i.test(ref) || ref.startsWith('//')) return null;
  const clean = decodeURIComponent(ref.split('#')[0].split('?')[0]);
  if (!clean) return null;
  let p = clean.startsWith('/') ? join(ROOT, clean) : join(dirname(fromFile), clean);
  if (clean.endsWith('/')) p = join(p, 'index.html');
  return p;
}

for (const file of htmlFiles) {
  const html = readFileSync(file, 'utf8');
  const isUtility = /404\.html$|thanks\.html$/.test(file);

  // basics
  if (!/^<!DOCTYPE html>/i.test(html.trimStart())) fail(file, 'missing <!DOCTYPE html>');
  if (!/<html[^>]*\slang="[a-z-]+"/i.test(html)) fail(file, 'missing <html lang>');
  if (!/<title>[^<]{5,}<\/title>/.test(html)) fail(file, 'missing or empty <title>');
  const desc = html.match(/<meta name="description" content="([^"]*)"/);
  if (!desc) fail(file, 'missing meta description');
  else if (desc[1].length > 160) fail(file, `meta description is ${desc[1].length} chars (max 160)`);
  const h1s = (html.match(/<h1[\s>]/g) || []).length;
  if (h1s !== 1) fail(file, `expected exactly one <h1>, found ${h1s}`);
  if (!isUtility && !/<link rel="canonical" href="https:\/\/joshishikhar\.com\.np\//.test(html)) fail(file, 'missing canonical URL');

  // images need alt + dimensions
  for (const [tag] of html.matchAll(/<img\b[^>]*>/g)) {
    if (!/\salt="[^"]+"/.test(tag)) fail(file, `image without alt text: ${tag.slice(0, 80)}`);
    if (!/\swidth="\d+"/.test(tag) || !/\sheight="\d+"/.test(tag)) fail(file, `image without width/height: ${tag.slice(0, 80)}`);
  }

  // every local href/src must exist
  for (const [, attr, ref] of html.matchAll(/\s(href|src)="([^"]*)"/g)) {
    const p = target(file, ref);
    if (p && !existsSync(p)) fail(file, `broken ${attr}: ${ref}`);
  }

  // same-page anchors must exist
  for (const [, id] of html.matchAll(/\shref="#([^"]+)"/g)) {
    if (!new RegExp(`\\sid="${id}"`).test(html)) fail(file, `anchor #${id} has no matching id`);
  }

  // JSON-LD must parse
  for (const [, json] of html.matchAll(/<script type="application\/ld\+json">([\s\S]*?)<\/script>/g)) {
    try { JSON.parse(json); } catch (e) { fail(file, `invalid JSON-LD: ${e.message}`); }
  }

  // leftovers
  if (/YOUR_[A-Z_]+|lorem ipsum|EasyFolio Bootstrap Template/i.test(html)) fail(file, 'placeholder or template text left in page');
}

// Netlify form wiring on the home page
{
  const file = join(ROOT, 'index.html');
  const html = readFileSync(file, 'utf8');
  const form = html.match(/<form\b[^>]*>/);
  if (!form) fail(file, 'contact form missing');
  else {
    if (!/\sname="contact"/.test(form[0])) fail(file, 'contact form needs name="contact"');
    if (!/\sdata-netlify="true"/.test(form[0])) fail(file, 'contact form needs data-netlify="true"');
    if (!/<input type="hidden" name="form-name" value="contact">/.test(html)) fail(file, 'contact form needs hidden form-name input');
    for (const f of ['name', 'email', 'message']) {
      if (!new RegExp(`name="${f}"[^>]*required|required[^>]*name="${f}"`).test(html)) fail(file, `contact field "${f}" missing or not required`);
    }
  }
}

// CSS url() references
for (const file of cssFiles) {
  const css = readFileSync(file, 'utf8');
  for (const [, ref] of css.matchAll(/url\(\s*["']?([^"')]+)["']?\s*\)/g)) {
    const p = target(file, ref);
    if (p && !existsSync(p)) fail(file, `broken url(): ${ref}`);
  }
}

// sitemap: valid, every URL maps to a file, every indexable page is listed
{
  const file = join(ROOT, 'sitemap.xml');
  if (!existsSync(file)) fail(file, 'missing sitemap.xml');
  else {
    const xml = readFileSync(file, 'utf8');
    if (!xml.startsWith('<?xml') || !xml.includes('<urlset')) fail(file, 'not a valid sitemap');
    const locs = [...xml.matchAll(/<loc>([^<]+)<\/loc>/g)].map((m) => m[1]);
    for (const loc of locs) {
      if (!loc.startsWith(SITE_URL)) { fail(file, `URL outside site: ${loc}`); continue; }
      let rel = loc.slice(SITE_URL.length) || 'index.html';
      if (!existsSync(join(ROOT, rel))) fail(file, `sitemap URL has no file: ${loc}`);
    }
    for (const page of htmlFiles) {
      const html = readFileSync(page, 'utf8');
      if (/<meta name="robots" content="noindex"/.test(html)) continue;
      const rel = relative(ROOT, page).split('\\').join('/');
      const url = SITE_URL + (rel === 'index.html' ? '' : rel);
      if (!locs.includes(url)) fail(file, `page not in sitemap: ${rel}`);
    }
  }
}

// facts checklist: published facts must stay on the home page, retired claims must not come back
{
  const factsFile = join(dirname(fileURLToPath(import.meta.url)), 'facts.json');
  if (existsSync(factsFile)) {
    const facts = JSON.parse(readFileSync(factsFile, 'utf8'));
    const home = join(ROOT, 'index.html');
    const html = readFileSync(home, 'utf8');
    if (facts.experienceSince) {
      const [y, m] = facts.experienceSince.split('-').map(Number);
      const now = new Date();
      const expected = now.getFullYear() - y - (now.getMonth() + 1 < m ? 1 : 0);
      const spans = [...html.matchAll(/<span class="years" data-since="([^"]+)">(\d+)<\/span>\+ years/g)];
      if (!spans.length) fail(home, 'experience years should use <span class="years" data-since="…">N</span>+ years');
      for (const [, since, n] of spans) {
        if (since !== facts.experienceSince) fail(home, `years data-since is ${since}, facts.json says ${facts.experienceSince}`);
        if (+n !== expected && +n !== expected - 1) fail(home, `experience fallback is ${n}+, calculation from ${facts.experienceSince} gives ${expected}+`);
      }
      for (const [, n] of html.matchAll(/content="[^"]*?(\d+)\+ years/g)) {
        if (+n !== expected && +n !== expected - 1) fail(home, `meta tag says ${n}+ years, calculation gives ${expected}+`);
      }
    }
    for (const fact of facts.home || []) if (!html.includes(fact)) fail(home, `missing published fact: "${fact}"`);
    for (const page of htmlFiles) {
      const h = readFileSync(page, 'utf8');
      for (const bad of facts.forbidden || []) if (h.includes(bad)) fail(page, `retired claim present: "${bad}"`);
    }
  } else {
    fail(factsFile, 'missing tools/facts.json');
  }
}

if (!existsSync(join(ROOT, 'robots.txt'))) fail(join(ROOT, 'robots.txt'), 'missing robots.txt');

// large images
for (const f of files.filter((f) => ['.jpg', '.jpeg', '.png', '.webp', '.gif'].includes(extname(f).toLowerCase()))) {
  const kb = statSync(f).size / 1024;
  if (kb > 400) fail(f, `image is ${Math.round(kb)} KB (max 400)`);
}

if (errors.length) {
  console.error(`✗ ${errors.length} problem(s) found:\n` + errors.map((e) => '  - ' + e).join('\n'));
  process.exit(1);
}
console.log(`✓ ${htmlFiles.length} pages, ${files.length} files checked: no problems.`);

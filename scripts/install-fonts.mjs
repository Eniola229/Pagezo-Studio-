// Copies the self-hosted fonts into public/assets/fonts (no third-party font requests, strict CSP).
import { copyFileSync, mkdirSync, existsSync } from 'node:fs';
const out = 'public/assets/fonts';
mkdirSync(out, { recursive: true });
const files = [
  ['@fontsource-variable/inter', 'inter-latin-wght-normal.woff2'],
  ['@fontsource-variable/inter', 'inter-latin-ext-wght-normal.woff2'],
  ['@fontsource-variable/plus-jakarta-sans', 'plus-jakarta-sans-latin-wght-normal.woff2'],
  ['@fontsource-variable/plus-jakarta-sans', 'plus-jakarta-sans-latin-ext-wght-normal.woff2'],
];
for (const [pkg, f] of files) {
  const src = `node_modules/${pkg}/files/${f}`;
  if (existsSync(src)) copyFileSync(src, `${out}/${f}`);
  else console.warn(`Missing ${src}. Run npm install first.`);
}
console.log('Fonts copied to', out);

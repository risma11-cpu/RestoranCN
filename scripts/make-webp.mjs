// Buat versi WebP di samping setiap PNG di public/assets (PNG tetap ada sebagai cadangan).
// Memakai file asli dari storage/app/assets-backup bila ada, supaya kualitasnya terbaik.
import sharp from 'sharp';
import fs from 'node:fs/promises';
import path from 'node:path';

const root = path.resolve('public/assets');
const backup = path.resolve('storage/app/assets-backup');
const MAX_WIDTH = 1600;

async function* walk(dir) {
    for (const entry of await fs.readdir(dir, { withFileTypes: true })) {
        const full = path.join(dir, entry.name);
        if (entry.isDirectory()) yield* walk(full);
        else if (/\.png$/i.test(entry.name)) yield full;
    }
}

const exists = (p) => fs.access(p).then(() => true, () => false);

let before = 0;
let after = 0;

for await (const file of walk(root)) {
    const rel = path.relative(root, file);
    const source = (await exists(path.join(backup, rel))) ? path.join(backup, rel) : file;
    const out = file.replace(/\.png$/i, '.webp');

    const input = await fs.readFile(source);
    const meta = await sharp(input).metadata();

    let img = sharp(input);
    if (meta.width && meta.width > MAX_WIDTH) img = img.resize({ width: MAX_WIDTH });

    const webp = await img.webp({ quality: 80, alphaQuality: 90, effort: 5 }).toBuffer();
    await fs.writeFile(out, webp);

    const pngSize = (await fs.stat(file)).size;
    before += pngSize;
    after += webp.length;
    console.log(`✓ ${rel}: ${(pngSize / 1024) | 0} KB → ${(webp.length / 1024) | 0} KB (webp)`);
}

console.log(`\nTotal: ${(before / 1048576).toFixed(1)} MB → ${(after / 1048576).toFixed(1)} MB`);
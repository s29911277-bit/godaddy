const fs = require('fs');
const path = require('path');
const crypto = require('crypto');

const folders = ['1', '2', '3', '4'];
const root = __dirname;

/**
 * 列出指定文件夹中的所有图片文件
 * @param {string} folder - 要搜索的文件夹名称
 * @returns {Array} 返回图片文件路径数组，如果文件夹不存在则返回空数组
 */
function listImages(folder) {
  // 拼接完整的文件夹路径
  const dir = path.join(root, folder);
  // 检查文件夹是否存在，不存在则返回空数组
  if (!fs.existsSync(dir)) return [];
  return fs.readdirSync(dir).filter((f) => /\.(jpe?g|png|gif)$/i.test(f)).map((f) => `${folder}/${f}`);
}

function getDims(file) {
  try {
    const buf = fs.readFileSync(path.join(root, file));
    if (buf[0] === 0xff && buf[1] === 0xd8) {
      let i = 2;
      while (i < buf.length) {
        if (buf[i] !== 0xff) { i++; continue; }
        const marker = buf[i + 1];
        if (marker === 0xd8 || marker === 0xd9 || (marker >= 0xd0 && marker <= 0xd7)) { i += 2; continue; }
        const len = (buf[i + 2] << 8) | buf[i + 3];
        if (marker >= 0xc0 && marker <= 0xcf && marker !== 0xc4 && marker !== 0xc8 && marker !== 0xcc) {
          const height = (buf[i + 5] << 8) | buf[i + 6];
          const width = (buf[i + 7] << 8) | buf[i + 8];
          return { width, height };
        }
        i += 2 + len;
      }
      return null;
    } else if (buf[0] === 0x89 && buf[1] === 0x50) {
      return { width: buf.readUInt32BE(16), height: buf.readUInt32BE(20) };
    }
    return null;
  } catch { return null; }
}

function fileHash(file) {
  try {
    const buf = fs.readFileSync(path.join(root, file));
    return crypto.createHash('md5').update(buf).digest('hex');
  } catch { return null; }
}

async function main() {
  // Collect all images grouped by folder
  const byFolder = {};
  for (const f of folders) {
    byFolder[f] = listImages(f).map((img) => ({ img, dims: getDims(img) }));
  }
  const total = folders.reduce((s, f) => s + byFolder[f].length, 0);
  console.log('Total images:', total);

  // Remove obvious copy files globally
  const clean = {};
  let dedupCount = 0;
  for (const f of folders) {
    clean[f] = byFolder[f].filter((x) => !/copy/i.test(x.img));
  }

  // Remove exact duplicates across all folders (keep first occurrence)
  const seen = new Map();
  const uniquePerFolder = {};
  for (const f of folders) {
    uniquePerFolder[f] = [];
    for (const item of clean[f]) {
      const h = fileHash(item.img);
      if (h && seen.has(h)) { dedupCount++; continue; }
      if (h) seen.set(h, item.img);
      uniquePerFolder[f].push(item);
    }
  }
  console.log('Duplicates removed (incl. copies):', dedupCount);

  // Sort each folder's images: landscape first, then by resolution
  for (const f of folders) {
    uniquePerFolder[f].sort((a, b) => {
      const aOk = a.dims && a.dims.width;
      const bOk = b.dims && b.dims.width;
      if (aOk !== bOk) return bOk - aOk;
      if (!aOk) return 0;
      const aLand = a.dims.width >= a.dims.height ? 1 : 0;
      const bLand = b.dims.width >= b.dims.height ? 1 : 0;
      if (aLand !== bLand) return bLand - aLand;
      return (b.dims.width * b.dims.height) - (a.dims.width * a.dims.height);
    });
  }

  // Allocate 100 slots proportional to folder sizes (round-robin across folders)
  const TARGET = 100;
  const counts = {};
  for (const f of folders) {
    counts[f] = Math.round((uniquePerFolder[f].length / total) * TARGET) || 1;
  }
  // Adjust to sum exactly to 100
  let diff = TARGET - Object.values(counts).reduce((a, b) => a + b, 0);
  for (const f of folders) {
    if (diff > 0 && counts[f] < uniquePerFolder[f].length) { counts[f]++; diff--; }
  }
  while (diff < 0) {
    const maxF = folders.reduce((a, b) => (counts[a] > counts[b] ? a : b));
    counts[maxF]--;
    diff++;
  }
  console.log('Allocated per folder:', counts);

  // Round-robin pick: take images from each folder evenly to create a nice mix
  const pointers = {};
  for (const f of folders) pointers[f] = 0;
  const final = [];
  let placed = 0;
  while (placed < TARGET) {
    let advanced = false;
    for (const f of folders) {
      if (final.length >= TARGET) break;
      if (pointers[f] < counts[f] && pointers[f] < uniquePerFolder[f].length) {
        final.push(uniquePerFolder[f][pointers[f]].img);
        pointers[f]++;
        placed++;
        advanced = true;
      }
    }
    if (!advanced) break;
  }

  console.log('Final selected:', final.length);
  const fb = {};
  for (const img of final) { const f = img.split('/')[0]; fb[f] = (fb[f] || 0) + 1; }
  console.log('Final by folder:', fb);

  fs.writeFileSync(path.join(root, 'selected_images.json'), JSON.stringify(final, null, 2));
  console.log('Saved to selected_images.json');
}

main();

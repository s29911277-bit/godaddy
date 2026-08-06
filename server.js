const express = require('express');
const path = require('path');
const cors = require('cors');

const app = express();
app.use(cors());
app.use(express.json());
const fs = require('fs');

// Serve all static files (CSS, JS, images, HTML pages)
app.use(express.static(path.join(__dirname)));

// Serve index.html for root route
app.get('/', (req, res) => {
  res.sendFile(path.join(__dirname, 'index.html'));
});

app.get('/health', (req, res) => {
  res.json({ ok: true });
});

// Serve curated indoor competition gallery (100 best images from selected_images.json)
app.get('/api/indoor-images', (req, res) => {
  try {
    const selPath = path.join(__dirname, 'selected_images.json');
    if (!fs.existsSync(selPath)) return res.status(404).json({ error: 'Selection not found' });
    const selected = JSON.parse(fs.readFileSync(selPath, 'utf8'));
    res.json(selected);
  } catch (err) {
    res.status(500).json({ error: String(err) });
  }
});

// List image files in allowed folders (1,2,3,4,Imp)
app.get('/api/images/:folder', (req, res) => {
  try {
    const folder = req.params.folder;
    const allowed = new Set(['1', '2', '3', '4', 'Imp']);
    if (!allowed.has(folder)) return res.status(400).json({ error: 'Invalid folder' });
    const dir = path.join(__dirname, folder);
    if (!fs.existsSync(dir)) return res.status(404).json({ error: 'Folder not found' });
    const items = fs.readdirSync(dir).filter((f) => /\.(jpe?g|png|gif)$/i.test(f));
    const paths = items.map((f) => `${folder}/${f}`);
    res.json(paths);
  } catch (err) {
    res.status(500).json({ error: String(err) });
  }
});

const port = process.env.PORT || 3000;

app.listen(port, () => {
  console.log(`Server listening at http://localhost:${port}`);
});

// Export for Vercel serverless
module.exports = app;

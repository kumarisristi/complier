<!doctype html>
<html lang="hi">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>CSS Live Compiler — Auto Preview</title>
<style>
  :root{--bg:#0f1724;--panel:#0b1220;--muted:#cdd8e5}
  html,body{height:100%;margin:0;background:var(--bg);font-family:ui-monospace,Menlo,monospace;color:var(--muted)}
  .topbar{display:flex;align-items:center;justify-content:space-between;padding:10px 16px;background:#111827;border-bottom:1px solid #0f1724}
  .left-title{display:flex;gap:12px;align-items:center}
  .file-tab{background:#0b1220;color:#7dd3fc;padding:6px 10px;border-radius:6px;font-weight:600}
  .controls{display:flex;gap:8px;align-items:center}
  button, select, label {background:transparent;border:1px solid #1f2d45;color:var(--muted);padding:6px 10px;border-radius:6px;cursor:pointer;font-size:13px}
  button:hover, select:hover, label:hover{background:#142336}
  .container{display:flex;height:calc(100% - 52px)} /* topbar ~52px */
  .editor{width:50%;display:flex;flex-direction:column;border-right:1px solid #0f1724;box-sizing:border-box}
  textarea#cssCode{flex:1; width:100%; background:#0b1220; color:#e6eef8; border:none; padding:16px; box-sizing:border-box; font-size:14px; resize:none; outline:none; line-height:1.5}
  .editor .hint{padding:8px 12px;font-size:12px;color:#9fb0c8;border-top:1px solid #0f1724}
  .preview{width:50%;display:flex;flex-direction:column}
  .preview iframe{flex:1;border:0; background:transparent}
  .preview .outputHeader{padding:8px 12px;background:#071022;border-bottom:1px solid #0f1724;color:#9fb0c8;font-size:13px;display:flex;justify-content:space-between;align-items:center}
  .small{font-size:12px;color:#9fb0c8}
</style>
</head>
<body>

<div class="topbar">
  <div class="left-title">
    <div class="file-tab">style.css</div>
    <div class="small">CSS Live Preview — typing पर auto update</div>
  </div>

  <div class="controls">
    <label title="Auto run while typing">
      <input id="autoToggle" type="checkbox" checked style="margin-right:8px"> Auto Run
    </label>
    <button id="runBtn">RUN ▶</button>
    <button id="saveBtn">Save</button>
    <button id="loadBtn">Load</button>
    <button id="downloadBtn">Download .css</button>
  </div>
</div>

<div class="container">
  <div class="editor">
    <textarea id="cssCode" spellcheck="false">/* style.css — यहाँ अपना CSS लिखिए */

:root{
  --accent: #06b6d4;
  --bg: #0b1220;
  --card: #0f1724;
  --text: #e6eef8;
}

body{
  background: linear-gradient(180deg,var(--bg),#071022);
  color:var(--text);
  font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
  padding: 24px;
}

.card{
  background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
  border: 1px solid rgba(255,255,255,0.04);
  padding: 18px;
  border-radius: 12px;
  width: 320px;
  box-shadow: 0 6px 20px rgba(2,6,23,0.6);
  margin: 12px 0;
}

h1{ color: var(--accent); margin: 0 0 8px 0; font-size:20px; }
p{ margin:0 0 12px 0; line-height:1.4; color: #cfe9f4; }
.btn{ display:inline-block; padding:8px 12px; background:var(--accent); color:#042027; border-radius:8px; font-weight:600; text-decoration:none; }
</textarea>
    <div class="hint">Auto Run enabled — लिखते ही preview लगेगा। Auto Run बंद करने के लिये checkbox untick करें।</div>
  </div>

  <div class="preview">
    <div class="outputHeader">
      <div>Preview</div>
      <div class="small" id="status">Ready</div>
    </div>
    <iframe id="previewFrame" sandbox="allow-same-origin"></iframe>
  </div>
</div>

<script>
const cssEl = document.getElementById('cssCode');
const runBtn = document.getElementById('runBtn');
const preview = document.getElementById('previewFrame');
const saveBtn = document.getElementById('saveBtn');
const loadBtn = document.getElementById('loadBtn');
const downloadBtn = document.getElementById('downloadBtn');
const autoToggle = document.getElementById('autoToggle');
const statusEl = document.getElementById('status');
const STORAGE_KEY = 'cssLiveCode_v2';

let autoTimer = null;
const DEBOUNCE_MS = 500; // adjust debounce time for typing

function buildPreview(cssText){
  return `<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Preview</title>
<style>
*{box-sizing:border-box}
html,body{height:100%;margin:0;padding:18px;background:transparent}
${cssText}
</style>
</head>
<body>
  <div style="display:flex;gap:18px;flex-wrap:wrap;align-items:flex-start">
    <div class="card">
      <h1>Welcome</h1>
      <p>This is a sample card. Your <code>style.css</code> is applied here.</p>
      <a class="btn" href="#">Primary</a>
    </div>

    <div class="card">
      <h1>Another</h1>
      <p>Try changing colors, spacing, border-radius and see live result.</p>
      <a class="btn" href="#">Action</a>
    </div>
  </div>

  <div style="margin-top:18px">
    <h2 style="margin:0 0 8px 0">Form</h2>
    <div class="card" style="max-width:520px">
      <label style="display:block;margin-bottom:8px">Name<input style="width:100%;padding:8px;margin-top:6px;border-radius:6px;border:1px solid rgba(255,255,255,0.06)"></label>
      <label style="display:block;margin-bottom:8px">Message<textarea style="width:100%;padding:8px;margin-top:6px;border-radius:6px;border:1px solid rgba(255,255,255,0.06)"></textarea></label>
      <button class="btn">Send</button>
    </div>
  </div>
</body>
</html>`;
}

function runPreview(){
  const css = cssEl.value || '';
  statusEl.textContent = 'Updating...';
  try {
    preview.srcdoc = buildPreview(css);
    // small delay to show status clearly
    setTimeout(()=> statusEl.textContent = 'Updated', 180);
  } catch(e){
    const blob = new Blob([buildPreview(css)], {type:'text/html'});
    preview.src = URL.createObjectURL(blob);
    setTimeout(()=> statusEl.textContent = 'Updated', 180);
  }
}

// Auto-run while typing if toggle is on
cssEl.addEventListener('input', () => {
  if (!autoToggle.checked) return;
  clearTimeout(autoTimer);
  autoTimer = setTimeout(runPreview, DEBOUNCE_MS);
});

// Run button (manual)
runBtn.addEventListener('click', runPreview);

// Save / Load / Download
saveBtn.addEventListener('click', () => {
  localStorage.setItem(STORAGE_KEY, cssEl.value);
  alert('✅ CSS saved locally');
});

loadBtn.addEventListener('click', () => {
  const s = localStorage.getItem(STORAGE_KEY);
  if(s !== null){
    cssEl.value = s;
    runPreview();
    alert('Loaded saved CSS');
  } else {
    alert('⚠ No saved CSS found');
  }
});

downloadBtn.addEventListener('click', () => {
  const blob = new Blob([cssEl.value], {type:'text/css'});
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = 'style.css';
  document.body.appendChild(a);
  a.click();
  a.remove();
  URL.revokeObjectURL(url);
});

// Initialize: load saved if exists, then run once
(function init(){
  const s = localStorage.getItem(STORAGE_KEY);
  if (s !== null) cssEl.value = s;
  runPreview();
})();
</script>

</body>
</html>

<!doctype html>
<html lang="hi">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Open Compiler — HTML / CSS / JS</title>
  <link rel="preconnect" href="https://cdnjs.cloudflare.com">
  <style>
  :root{--bg:#0f1724;--panel:#0b1220;--muted:#9aa4b2;--accent:#60a5fa}
  *{box-sizing:border-box;font-family:Inter,Segoe UI,Arial}
  body{margin:0;height:100vh;display:flex;flex-direction:column;background:linear-gradient(180deg,#071023 0%, #071428 100%);color:#e6eef6}
  header{display:flex;gap:12px;align-items:center;padding:10px 14px;background:rgba(255,255,255,0.02);border-bottom:1px solid rgba(255,255,255,0.03)}
  header h1{font-size:16px;margin:0}
  .controls{margin-left:auto;display:flex;gap:8px;align-items:center}
  button,select,input{background:transparent;border:1px solid rgba(255,255,255,0.06);color:var(--muted);padding:6px 10px;border-radius:8px;cursor:pointer}
  button:hover,select:hover,input:hover{border-color:var(--accent);color:#fff}

  /* Layout: left column = stacked editors, right column = preview + console */
  .main{flex:1;display:grid;grid-template-columns:420px 1fr;gap:12px;padding:8px;align-items:stretch}
  .editors{display:grid;grid-template-rows:repeat(3, 1fr);gap:8px;height:100%}
  .editor-card{background:var(--panel);border-radius:8px;overflow:hidden;border:1px solid rgba(255,255,255,0.02);display:flex;flex-direction:column;min-height:120px}
  .editor-header{display:flex;align-items:center;gap:8px;padding:8px;border-bottom:1px solid rgba(255,255,255,0.02)}
  .editor-header strong{font-size:13px}
  .editor{height:100%;min-height:120px}
  iframe#preview{width:100%;height:100%;border-radius:8px;border:1px solid rgba(0,0,0,0.2);background:#fff}
  .bottom{display:flex;gap:8px;padding:8px}
  .console{height:140px;overflow:auto;background:#071022;border-radius:8px;padding:8px;font-family:monospace;border:1px solid rgba(255,255,255,0.02)}
  .left-controls{display:flex;gap:8px;align-items:center}
  .small{font-size:12px;padding:4px 8px}
  .split-vertical{display:flex;flex-direction:column;gap:8px}
  @media (max-width:1100px){
    /* On narrower screens, put editors on top and preview below (full width) */
    .main{grid-template-columns:1fr;grid-auto-rows:auto;align-items:stretch}
    .editors{grid-template-rows:repeat(3, minmax(120px, auto))}
    .split-vertical{order:2}
  }
  @media (max-width:600px){
    .editors{grid-template-rows:repeat(3, minmax(100px, auto))}
  }
</style>

</head>
<body>
  <header>
    <h1>Open Compiler — HTML · CSS · JS</h1>
    <div class="controls">
      <div class="left-controls">
        <button id="runBtn">Run ▶</button>
        <button id="saveBtn" class="small">Save</button>
        <button id="loadBtn" class="small">Load</button>
        <button id="downloadBtn" class="small">Download .html</button>
        <button id="clearBtn" class="small">Clear Console</button>
      </div>
      <select id="themeSel" title="Editor theme">
        <option value="ace/theme/chrome">Light</option>
        <option value="ace/theme/monokai" selected>Monokai</option>
        <option value="ace/theme/github">Github</option>
        <option value="ace/theme/solarized_dark">Solarized Dark</option>
      </select>
      <select id="modeSel" title="Auto-run">
        <option value="manual" selected>Manual Run</option>
        <option value="live">Live (on change)</option>
      </select>
    </div>
  </header>

  <div class="main">
    <div class="editors">
      <div class="editor-card" style="flex:1">
        <div class="editor-header"><strong>index.html</strong><span style="margin-left:8px;color:var(--muted);font-size:12px">(HTML)</span></div>
        <div id="htmlEditor" class="editor"></div>
      </div>

      <div class="editor-card" style="flex:1">
        <div class="editor-header"><strong>styles.css</strong><span style="margin-left:8px;color:var(--muted);font-size:12px">(CSS)</span></div>
        <div id="cssEditor" class="editor"></div>
      </div>

      <div class="editor-card" style="flex:1">
        <div class="editor-header"><strong>script.js</strong><span style="margin-left:8px;color:var(--muted);font-size:12px">(JavaScript)</span></div>
        <div id="jsEditor" class="editor"></div>
      </div>
    </div>

    <div class="split-vertical">
      <div class="editor-card" style="flex:1;display:flex;flex-direction:column">
        <div class="editor-header"><strong>Preview</strong></div>
        <iframe id="preview" sandbox="allow-scripts allow-forms"></iframe>
      </div>

      <div class="editor-card" style="margin-top:8px">
        <div class="editor-header"><strong>Console</strong></div>
        <div id="console" class="console"></div>
      </div>
    </div>
  </div>

  <div style="padding:8px;text-align:center;color:var(--muted);font-size:13px">Tip: console.log messages from your JS will appear in the Console. Use Save to save in browser, Download to get a .html file.</div>

  <!-- Ace Editor CDN -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/ace/1.18.0/ace.js" integrity="" crossorigin="anonymous"></script>
  <script>
    // Initial starter templates
    const initialHTML = `<!doctype html>
<html>
  <head>
    <meta charset="utf-8" />
    <title>Demo</title>
  </head>
  <body>
    <h1 style="text-align:center">Hello from Open Compiler</h1>
    <div id="app">Edit HTML, CSS, JS and press Run</div>
  </body>
</html>`;
    const initialCSS = `body { font-family: system-ui, -apple-system, 'Segoe UI', Roboto, 'Noto Sans'; background: #f4f7fb; color:#0b1220 }
h1 { color: #0b6efd }
#app {text-align:center;padding:12px}`;
    const initialJS = `console.log('Welcome!');
const el = document.getElementById('app');
if(el) el.innerHTML += '<p>Current time: ' + new Date().toLocaleTimeString() + '</p>'`;

    // Create editors
    const htmlEditor = ace.edit("htmlEditor");
    htmlEditor.session.setMode("ace/mode/html");
    htmlEditor.setValue(localStorage.getItem('oc_html') || initialHTML, -1);
    htmlEditor.setOptions({fontSize:14,wrap:true});

    const cssEditor = ace.edit("cssEditor");
    cssEditor.session.setMode("ace/mode/css");
    cssEditor.setValue(localStorage.getItem('oc_css') || initialCSS, -1);
    cssEditor.setOptions({fontSize:14,wrap:true});

    const jsEditor = ace.edit("jsEditor");
    jsEditor.session.setMode("ace/mode/javascript");
    jsEditor.setValue(localStorage.getItem('oc_js') || initialJS, -1);
    jsEditor.setOptions({fontSize:14,wrap:true});

    // theme selector
    const themeSel = document.getElementById('themeSel');
    themeSel.addEventListener('change', e => {
      htmlEditor.setTheme(e.target.value);
      cssEditor.setTheme(e.target.value);
      jsEditor.setTheme(e.target.value);
    });
    // apply default
    htmlEditor.setTheme(themeSel.value);
    cssEditor.setTheme(themeSel.value);
    jsEditor.setTheme(themeSel.value);

    const preview = document.getElementById('preview');
    const consoleEl = document.getElementById('console');

    function appendConsole(type, msg){
      const at = document.createElement('div');
      at.textContent = (type? type+': ' : '') + msg;
      consoleEl.appendChild(at);
      consoleEl.scrollTop = consoleEl.scrollHeight;
    }

    // Listen to messages from iframe
    window.addEventListener('message', (ev)=>{
      try{
        const d = ev.data;
        if(d && d.__oc_console){
          appendConsole(d.level, d.msg);
        }
      }catch(e){console.warn(e)}
    });

    function buildSrcDoc(){
      const html = htmlEditor.getValue();
      const css = cssEditor.getValue();
      const js = jsEditor.getValue();

      // Inject script that posts console messages to parent
      const bridge = `\n<script>\n(function(){\n  function send(level,msg){\n    try{parent.postMessage({__oc_console:true,level:level,msg:String(msg)}, '*');}catch(e){}\n  }\n  const old = console.log; console.log = function(){ old.apply(console,arguments); send('log', Array.from(arguments).map(a=>typeof a==='object'?JSON.stringify(a):a).join(' ')); }\n  const olderr = console.error; console.error = function(){ olderr.apply(console,arguments); send('error', Array.from(arguments).map(a=>typeof a==='object'?JSON.stringify(a):a).join(' ')); }\n  window.addEventListener('error', function(ev){ send('error', ev.message + ' at ' + ev.filename + ':' + ev.lineno); });\n})();\n<\/script>\n`;

      return `<!doctype html>\n<html>\n<head>\n<meta charset=\"utf-8\">\n<meta name=\"viewport\" content=\"width=device-width,initial-scale=1\">\n<style>\n${css}\n</style>\n</head>\n<body>\n${html}\n${bridge}\n<script>\ntry{\n${js}\n}catch(e){console.error(e)}\n<\/script>\n</body>\n</html>`;
    }

    function run(){
      consoleEl.innerHTML = '';
      const doc = buildSrcDoc();
      // set srcdoc for modern preview
      preview.srcdoc = doc;
    }

    document.getElementById('runBtn').addEventListener('click', run);
    document.getElementById('clearBtn').addEventListener('click', ()=>{ consoleEl.innerHTML = ''; });

    // Save / Load to localStorage
    document.getElementById('saveBtn').addEventListener('click', ()=>{
      localStorage.setItem('oc_html', htmlEditor.getValue());
      localStorage.setItem('oc_css', cssEditor.getValue());
      localStorage.setItem('oc_js', jsEditor.getValue());
      alert('Saved to browser localStorage');
    });
    document.getElementById('loadBtn').addEventListener('click', ()=>{
      const h = localStorage.getItem('oc_html');
      if(h){ htmlEditor.setValue(h, -1); cssEditor.setValue(localStorage.getItem('oc_css')||'', -1); jsEditor.setValue(localStorage.getItem('oc_js')||'', -1); alert('Loaded from browser storage'); }
      else alert('No saved project found in browser storage');
    });

    // Download HTML
    document.getElementById('downloadBtn').addEventListener('click', ()=>{
      const a = document.createElement('a');
      const blob = new Blob([buildSrcDoc()], {type:'text/html'});
      a.href = URL.createObjectURL(blob);
      a.download = 'project.html';
      a.click();
      URL.revokeObjectURL(a.href);
    });

    // Auto-run option
    const modeSel = document.getElementById('modeSel');
    function setupLiveRun(){
      let timeout;
      function trigger(){ if(modeSel.value==='live'){ clearTimeout(timeout); timeout = setTimeout(run, 500); } }
      htmlEditor.session.on('change', trigger);
      cssEditor.session.on('change', trigger);
      jsEditor.session.on('change', trigger);
    }
    setupLiveRun();

    // quick load default when empty
    if(!localStorage.getItem('oc_html')){
      htmlEditor.setValue(initialHTML, -1);
      cssEditor.setValue(initialCSS, -1);
      jsEditor.setValue(initialJS, -1);
    }

    // Keyboard shortcut: Ctrl+Enter to run
    window.addEventListener('keydown', (e)=>{ if((e.ctrlKey||e.metaKey) && e.key==='Enter'){ e.preventDefault(); run(); } });

    // provide a sample run on first open
    // run(); // do not auto-run to allow user to edit first

  </script>
</body>
</html>

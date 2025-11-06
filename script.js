const languages = {
  popular: [
    { name: "HTML", icon: "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg" },
    { name: "Python", icon: "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg" },
    { name: "JavaScript", icon: "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg" },
    { name: "Java", icon: "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/java/java-original.svg" },
    { name: "PHP", icon: "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg" },
    { name: "C++", icon: "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/cplusplus/cplusplus-original.svg" }
  ],
  programming: [
    { name: "C", icon: "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/c/c-original.svg" },
    { name: "C#", icon: "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/csharp/csharp-original.svg" },
    { name: "Kotlin", icon: "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/kotlin/kotlin-original.svg" },
    { name: "Swift", icon: "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/swift/swift-original.svg" },
    { name: "Rust", icon: "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/rust/rust-original.svg" },
    { name: "Go", icon: "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/go/go-original.svg" },
    { name: "Ruby", icon: "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/ruby/ruby-original.svg" },
    { name: "Perl", icon: "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/perl/perl-original.svg" },
    { name: "Haskell", icon: "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/haskell/haskell-original.svg" }
  ],
  web: [
    { name: "React", icon: "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/react/react-original.svg" },
    { name: "NodeJS", icon: "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/nodejs/nodejs-original.svg" },
    { name: "Angular", icon: "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/angularjs/angularjs-original.svg" },
    { name: "VueJS", icon: "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/vuejs/vuejs-original.svg" },
    { name: "NextJS", icon: "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/nextjs/nextjs-original.svg" },
    { name: "Bootstrap", icon: "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/bootstrap/bootstrap-original.svg" },
    { name: "Tailwind", icon: "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/tailwindcss/tailwindcss-original.svg" }
  ],
  databases: [
    { name: "MySQL", icon: "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg" },
    { name: "MongoDB", icon: "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mongodb/mongodb-original.svg" },
    { name: "PostgreSQL", icon: "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/postgresql/postgresql-original.svg" },
    { name: "SQLite", icon: "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/sqlite/sqlite-original.svg" },
    { name: "Firebase", icon: "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/firebase/firebase-plain.svg" },
    { name: "Redis", icon: "https://cdn.jsdelivr.net/gh/devicons/devicon/icons/redis/redis-original.svg" }
  ]
};

const container = document.getElementById('language-container');
const buttons = document.querySelectorAll('.tab-btn');

function renderTab(tab) {
  container.innerHTML = languages[tab]
    .map(lang => `
      <div class="card">
        <img src="${lang.icon}" alt="${lang.name}">
        <h3>${lang.name}</h3>
      </div>
    `).join('');
}

buttons.forEach(btn => {
  btn.addEventListener('click', () => {
    buttons.forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    renderTab(btn.dataset.tab);
  });
});

renderTab('popular');



// Elements
const htmlEditor = document.getElementById('htmlEditor');
const cssEditor  = document.getElementById('cssEditor');
const jsEditor   = document.getElementById('jsEditor');
const tabs = document.querySelectorAll('.tab');
const runBtn = document.getElementById('runBtn');
const preview = document.getElementById('preview');
const consoleBody = document.getElementById('consoleBody');
const saveBtn = document.getElementById('saveBtn');
const loadBtn = document.getElementById('loadBtn');
const downloadBtn = document.getElementById('downloadBtn');
const liveToggle = document.getElementById('liveToggle');
const openNew = document.getElementById('openNew');
const clearConsole = document.getElementById('clearConsole');

const STORAGE_KEYS = {
  html: 'lightcode_html',
  css: 'lightcode_css',
  js: 'lightcode_js'
};

// Starter content
const defaultHTML = `<!doctype html>
<html>
  <head>
    <meta charset="utf-8" />
    <title>LightCode Demo</title>
  </head>
  <body>
    <h1 style="text-align:center">Hello — LightCode</h1>
    <div id="root">Edit code and click Run</div>
  </body>
</html>`;
const defaultCSS = `body{font-family:system-ui,Segoe UI,Roboto,Arial;margin:20px;background:linear-gradient(180deg,#ffffff,#f6f9ff);color:#0b1220}
h1{color:#2563eb}`;
const defaultJS = `console.log('Welcome to LightCode!');\nconst el = document.getElementById('root'); if(el) el.innerHTML += '<p>Time: '+new Date().toLocaleTimeString()+'</p>';`;

// Load editors from storage or defaults
htmlEditor.value = localStorage.getItem(STORAGE_KEYS.html) || defaultHTML;
cssEditor.value  = localStorage.getItem(STORAGE_KEYS.css)  || defaultCSS;
jsEditor.value   = localStorage.getItem(STORAGE_KEYS.js)   || defaultJS;

// Tab switching
tabs.forEach(tb => {
  tb.addEventListener('click', () => {
    document.querySelector('.tab.active').classList.remove('active');
    tb.classList.add('active');

    const target = tb.dataset.tab;
    document.querySelectorAll('.editor').forEach(ed => ed.classList.add('hidden'));
    if (target === 'html') htmlEditor.classList.remove('hidden');
    if (target === 'css')  cssEditor.classList.remove('hidden');
    if (target === 'js')   jsEditor.classList.remove('hidden');
  });
});

// Build the combined HTML for preview
function buildDocument(){
  const html = htmlEditor.value;
  const css = `<style>\n${cssEditor.value}\n</style>`;
  const js  = `<script>\ntry{\n${jsEditor.value}\n}catch(e){console.error(e)}\n</script>`;

  // Bridge to send console messages to parent
  const bridge = `<script>
(function(){
  function send(level,msg){
    try{ parent.postMessage({__lc_console:true,level:level,msg:String(msg)}, '*'); }catch(e){}
  }
  const origLog = console.log;
  console.log = function(){ origLog.apply(console,arguments); send('log', Array.from(arguments).map(a=>typeof a==='object'?JSON.stringify(a):a).join(' ')); };
  const origErr = console.error;
  console.error = function(){ origErr.apply(console,arguments); send('error', Array.from(arguments).map(a=>typeof a==='object'?JSON.stringify(a):a).join(' ')); };
  window.addEventListener('error', function(ev){ send('error', ev.message + ' at ' + ev.filename + ':' + ev.lineno); });
})();
<\/script>`;

  return `<!doctype html><html><head><meta charset="utf-8">${css}</head><body>${html}\n${bridge}\n${js}</body></html>`;
}

// Run / render
function run(){
  consoleBody.innerHTML = '';
  const doc = buildDocument();
  preview.srcdoc = doc;
}

// Listen to console messages from iframe
window.addEventListener('message', ev => {
  try{
    const d = ev.data;
    if(d && d.__lc_console){
      const el = document.createElement('div');
      el.className = 'log';
      if(d.level === 'error') el.className = 'log err';
      el.textContent = (d.level ? d.level.toUpperCase() + ': ' : '') + d.msg;
      consoleBody.appendChild(el);
      consoleBody.scrollTop = consoleBody.scrollHeight;
    }
  }catch(e){}
});

// Save / Load
saveBtn.addEventListener('click', () => {
  localStorage.setItem(STORAGE_KEYS.html, htmlEditor.value);
  localStorage.setItem(STORAGE_KEYS.css, cssEditor.value);
  localStorage.setItem(STORAGE_KEYS.js, jsEditor.value);
  alert('Saved locally');
});
loadBtn.addEventListener('click', () => {
  const h = localStorage.getItem(STORAGE_KEYS.html);
  if(!h){ alert('No saved project found'); return; }
  htmlEditor.value = h;
  cssEditor.value  = localStorage.getItem(STORAGE_KEYS.css) || '';
  jsEditor.value   = localStorage.getItem(STORAGE_KEYS.js) || '';
  alert('Loaded from local storage');
  if (liveToggle.checked) run();
});

// Download single HTML file
downloadBtn.addEventListener('click', () => {
  const blob = new Blob([buildDocument()], {type: 'text/html'});
  const a = document.createElement('a');
  a.href = URL.createObjectURL(blob);
  a.download = 'lightcode_project.html';
  a.click();
  URL.revokeObjectURL(a.href);
});

// Live run toggle
let liveTimer = null;
[htmlEditor, cssEditor, jsEditor].forEach(el => {
  el.addEventListener('input', () => {
    // auto save small debounce
    localStorage.setItem(STORAGE_KEYS[el.dataset.lang], el.value);
    if(liveToggle.checked){
      clearTimeout(liveTimer);
      liveTimer = setTimeout(run, 500);
    }
  });
});

// Keyboard shortcut Ctrl/Cmd + Enter to run
window.addEventListener('keydown', (e) => {
  if((e.ctrlKey || e.metaKey) && e.key === 'Enter'){
    e.preventDefault();
    run();
  }
});

// open preview in new tab (as data URL)
openNew.addEventListener('click', () => {
  const doc = buildDocument();
  const blob = new Blob([doc], {type: 'text/html'});
  const url = URL.createObjectURL(blob);
  window.open(url, '_blank');
  setTimeout(()=> URL.revokeObjectURL(url), 2000);
});

// Clear console
clearConsole.addEventListener('click', () => consoleBody.innerHTML = '');

// Initial render
run();

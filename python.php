<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Python Live Auto Compiler</title>

<style>
  body {
    margin: 0;
    background: #0b1220;
    display: flex;
    flex-direction: column;
    height: 100vh;
    font-family: monospace;
  }

  /* Top Header */
  .topbar {
    width: 100%;
    background: #091223;
    padding: 10px 20px;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid #0e1b30;
    box-sizing: border-box;
  }

  .title {
    font-weight: 600;
    font-size: 16px;
  }

  .controls {
    display: flex;
    gap: 10px;
  }

  .controls button,
  .controls select {
    background: transparent;
    border: 1px solid #1f2d45;
    color: #cdd8e5;
    padding: 5px 12px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 14px;
  }

  .controls button:hover,
  .controls select:hover {
    background: #1c2a45;
  }

  /* Editor and Output Section */
  .container {
    display: flex;
    height: 100%;
  }

  textarea {
    width: 50%;
    background: #1e1e1e;
    color: #f8f8f2;
    border: none;
    padding: 15px;
    font-size: 16px;
    outline: none;
    resize: none;
  }

  #output {
    width: 50%;
    background: #000;
    color: #00ff00;
    padding: 15px;
    overflow-y: auto;
    white-space: pre-wrap;
  }

</style>
</head>

<body>

<div class="topbar">
  <div class="title">Open Compiler — Python</div>

  <div class="controls">
    <button id="runBtn">Run ▶</button>
    <button id="saveBtn">Save</button>
    <button id="loadBtn">Load</button>
    <button id="downloadBtn">Download .py</button>
    <button id="clearBtn">Clear Console</button>

    <select id="modeSelect">
      <option value="auto">Auto Run</option>
      <option value="manual" selected>Manual Run</option>
    </select>
  </div>
</div>

<div class="container">
  <textarea id="code">print("Hello, Python Live!")</textarea>
  <div id="output">Running...</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/skulpt@1.2.0/dist/skulpt.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/skulpt@1.2.0/dist/skulpt-stdlib.js"></script>

<script>
const codeEl = document.getElementById("code");
const outputEl = document.getElementById("output");
const modeSelect = document.getElementById("modeSelect");

let timer;

function builtinRead(x) {
  if (!Sk.builtinFiles || !Sk.builtinFiles["files"][x])
    throw `File not found: '${x}'`;
  return Sk.builtinFiles["files"][x];
}

function runCode() {
  const code = codeEl.value;
  outputEl.innerHTML = "Running...\n";

  Sk.configure({
    output: (text) => (outputEl.innerHTML += text),
    read: builtinRead,
    __future__: Sk.python3
  });

  Sk.misceval
    .asyncToPromise(() => Sk.importMainWithBody("<stdin>", false, code, true))
    .catch((err) => (outputEl.innerHTML = "Error:\n" + err.toString()));
}

codeEl.addEventListener("input", () => {
  if (modeSelect.value === "manual") return;
  clearTimeout(timer);
  timer = setTimeout(runCode, 600);
});

document.getElementById("runBtn").addEventListener("click", runCode);

document.getElementById("clearBtn").addEventListener("click", () => {
  outputEl.innerHTML = "";
});

document.getElementById("saveBtn").addEventListener("click", () => {
  localStorage.setItem("pyLiveCode", codeEl.value);
  alert("✅ Code Saved Successfully");
});

document.getElementById("loadBtn").addEventListener("click", () => {
  const saved = localStorage.getItem("pyLiveCode");
  if (saved) {
    codeEl.value = saved;
    runCode();
  } else {
    alert("⚠ No Saved Code Found!");
  }
});

document.getElementById("downloadBtn").addEventListener("click", () => {
  const blob = new Blob([codeEl.value], { type: "text/plain" });
  const url = URL.createObjectURL(blob);
  const a = document.createElement("a");
  a.href = url;
  a.download = "script.py";
  a.click();
});

runCode();
</script>

</body>
</html>

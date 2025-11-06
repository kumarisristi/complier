<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>JavaScript Online Compiler</title>

<style>
  body {
    margin: 0;
    background: #1e1e1e;
    font-family: 'Consolas', monospace;
    height: 100vh;
    display: flex;
    flex-direction: column;
    color: #fff;
  }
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


  .header {
    background: #2d2d2d;
    padding: 10px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .file-tab {
    background: #1f1f1f;
    color: #61dfff;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 14px;
  }

  .run-btn {
    background: #ff006a;
    border: none;
    color: #fff;
    padding: 6px 16px;
    cursor: pointer;
    font-size: 14px;
    border-radius: 4px;
  }

  .container {
    display: flex;
    flex: 1;
    height: 100%;
  }

  #code {
    width: 50%;
    background: #1e1e1e;
    color: #f8f8f2;
    border: none;
    padding: 15px;
    font-size: 16px;
    resize: none;
    outline: none;
  }

  #output {
    width: 50%;
    background: #111;
    padding: 15px;
    white-space: pre-wrap;
    color: #00ff00;
    font-size: 14px;
    overflow-y: auto;
  }
</style>
</head>

<body>


<div class="topbar">
  <div class="title">Open Compiler — JavaScript</div>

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
<div class="header">
  <div class="file-tab">index.js</div>
</div>

<div class="container">
  <textarea id="code">console.log("Hello, World!");</textarea>
  <div id="output">Output...</div>
</div>

<script>
const outputEl = document.getElementById("output");

function runJS() {
  outputEl.textContent = "";
  
  const iframe = document.createElement("iframe");
  iframe.style.display = "none";
  document.body.appendChild(iframe);

  const script = iframe.contentWindow.document.createElement("script");
  script.textContent = document.getElementById("code").value;

  iframe.contentWindow.console.log = function(msg) {
    outputEl.textContent += msg + "\\n";
  };

  iframe.contentWindow.onerror = function(err) {
    outputEl.textContent += "Error: " + err + "\\n";
  };

  iframe.contentWindow.document.body.appendChild(script);

  setTimeout(() => iframe.remove(), 500); // auto cleanup
}

document.getElementById("runBtn").addEventListener("click", runJS);
</script>

</body>
</html>

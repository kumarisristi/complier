<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Kotlin Live Compiler</title>
<style>
  body {
    margin: 0;
    font-family: monospace;
    display: flex;
    flex-direction: column;
    height: 100vh;
    background: #0b1220;
    color: #fff;
  }
  .topbar {
    background: #091223;
    padding: 10px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #0e1b30;
  }
  .topbar button {
    background: transparent;
    border: 1px solid #1f2d45;
    color: #cdd8e5;
    padding: 5px 12px;
    border-radius: 5px;
    cursor: pointer;
  }
  .topbar button:hover {
    background: #1c2a45;
  }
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
    resize: none;
    outline: none;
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
  <div>Kotlin Live Compiler</div>
  <button id="runBtn">Run ▶</button>
</div>

<div class="container">
  <textarea id="code">fun main() { println("Hello Kotlin via Piston!") }</textarea>
  <div id="output">Output will appear here...</div>
</div>

<script>
const codeEl = document.getElementById("code");
const outputEl = document.getElementById("output");
const runBtn = document.getElementById("runBtn");

async function runCode() {
  const code = codeEl.value;
  outputEl.innerHTML = "Running...\n";

  try {
    const res = await fetch("http://localhost:8000/piston.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        language: "kotlin",
        code
      })
    });

    const data = await res.json();

    if (data.run) {
      outputEl.innerHTML = data.run.stdout || data.run.stderr || "⚠ No output";
    } else if (data.error) {
      outputEl.innerHTML = "Error: " + data.error;
    } else {
      outputEl.innerHTML = JSON.stringify(data, null, 2);
    }
  } catch (err) {
    outputEl.innerHTML = "Fetch Error: " + err.message;
  }
}

runBtn.addEventListener("click", runCode);
</script>

</body>
</html>

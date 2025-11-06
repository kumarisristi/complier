<?php
// index.php
// Single-file C++ "live" compiler (manual-run).
// WARNING: This executes user code on the server. Use only on a trusted, sandboxed server.

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'run') {
    // Return JSON result
    header('Content-Type: application/json; charset=utf-8');

    $code = $_POST['code'] ?? '';
    $timeout = 5; // seconds max runtime

    // basic safety: limit code size
    if (strlen($code) > 20000) {
        echo json_encode(['ok' => false, 'error' => 'Code too large (max 20KB).']);
        exit;
    }

    // create temp filenames
    $tmpDir = sys_get_temp_dir();
    $uniq = bin2hex(random_bytes(8));
    $cppFile = $tmpDir . DIRECTORY_SEPARATOR . "code_{$uniq}.cpp";
    $exeFile = $tmpDir . DIRECTORY_SEPARATOR . "code_{$uniq}.out";
    $compileStderr = $tmpDir . DIRECTORY_SEPARATOR . "code_{$uniq}_compile.txt";
    $runOutput = $tmpDir . DIRECTORY_SEPARATOR . "code_{$uniq}_run.txt";

    // write code to file
    file_put_contents($cppFile, $code);

    // compile command (adjust std as you like)
    $compileCmd = "g++ -std=c++17 " . escapeshellarg($cppFile) . " -O2 -o " . escapeshellarg($exeFile) . " 2>" . escapeshellarg($compileStderr);
    // run compile
    exec($compileCmd, $c_out, $c_ret);

    $compileErr = @file_get_contents($compileStderr);

    if ($c_ret !== 0 || trim($compileErr) !== '') {
        // compilation failed
        // cleanup source + compile stderr, keep for debugging
        @unlink($cppFile);
        @unlink($exeFile);
        @unlink($runOutput);
        @unlink($compileStderr);
        echo json_encode(['ok' => false, 'compile_error' => $compileErr ?: "Compilation failed (exit $c_ret)."]);
        exit;
    }

    // If compiled ok -> run with timeout using proc_open for better control
    $descriptorspec = [
        0 => ["pipe", "r"], // stdin
        1 => ["pipe", "w"], // stdout
        2 => ["pipe", "w"]  // stderr
    ];

    $cmd = escapeshellarg($exeFile);
    // start process
    $proc = @proc_open($cmd, $descriptorspec, $pipes, null, null);

    if (!is_resource($proc)) {
        @unlink($cppFile);
        @unlink($exeFile);
        @unlink($compileStderr);
        echo json_encode(['ok' => false, 'error' => 'Failed to start process (proc_open disabled).']);
        exit;
    }

    // set non-blocking
    stream_set_blocking($pipes[1], false);
    stream_set_blocking($pipes[2], false);

    // close stdin (no interactive input support in this simple demo)
    fclose($pipes[0]);

    $start = microtime(true);
    $stdout = '';
    $stderr = '';

    // read loop with timeout
    while (true) {
        $stdout .= stream_get_contents($pipes[1]);
        $stderr .= stream_get_contents($pipes[2]);

        $status = proc_get_status($proc);
        if (!$status['running']) break;

        if ((microtime(true) - $start) > $timeout) {
            // kill process
            proc_terminate($proc, 9);
            $stdout .= "\n\n[Process killed after {$timeout}s timeout]\n";
            break;
        }
        usleep(100000); // 100ms
    }

    // read any remaining
    $stdout .= stream_get_contents($pipes[1]);
    $stderr .= stream_get_contents($pipes[2]);

    fclose($pipes[1]);
    fclose($pipes[2]);

    $exit = proc_close($proc);

    // cleanup files
    @unlink($cppFile);
    @unlink($exeFile);
    @unlink($compileStderr);
    @unlink($runOutput);

    echo json_encode([
        'ok' => true,
        'exit_code' => $exit,
        'stdout' => $stdout,
        'stderr' => $stderr
    ]);
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Live C++ Compiler</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
  :root{--bg:#0b1220;--card:#0b1220;--muted:#9aa7bd;--accent:#0b84ff}
  body{margin:0;font-family:monospace;background:var(--bg);color:#e6eef9;display:flex;flex-direction:column;height:100vh}
  .topbar{display:flex;justify-content:space-between;align-items:center;padding:10px 14px;background:#091223;border-bottom:1px solid #0e1b30}
  .title{font-weight:600}
  .controls{display:flex;gap:8px;align-items:center}
  .controls button, .controls select{background:transparent;border:1px solid #1f2d45;color:#cdd8e5;padding:6px 10px;border-radius:6px;cursor:pointer}
  .main{display:flex;flex:1;min-height:0}
  textarea#code{width:50%;padding:14px;border:none;background:#1e1e1e;color:#f8f8f2;font-size:15px;outline:none;resize:none;min-height:0}
  #output{width:50%;background:#000;color:#8cff7f;padding:14px;overflow:auto;white-space:pre-wrap}
  .small{font-size:12px;color:#9aa7bd}
  .footer{padding:8px 12px;font-size:12px;color:#9aa7bd;background:#061026;border-top:1px solid #0e1b30}
  @media(max-width:900px){.main{flex-direction:column} textarea#code,#output{width:100%;height:50vh}}
</style>
</head>
<body>

<div class="topbar">
  <div class="title">Open Compiler — C++</div>
  <div class="controls">
    <button id="runBtn">Run ▶</button>
    <button id="saveBtn">Save</button>
    <button id="loadBtn">Load</button>
    <button id="downloadBtn">Download .cpp</button>
    <button id="clearBtn">Clear Console</button>
    <span class="small">Timeout:</span>
    <select id="timeoutSelect">
      <option value="2">2s</option>
      <option value="5" selected>5s</option>
      <option value="10">10s</option>
    </select>
  </div>
</div>

<div class="main">
  <textarea id="code" spellcheck="false">// Example C++ code
#include <bits/stdc++.h>
using namespace std;
int main(){
    cout << "Hello from C++!" << endl;
    return 0;
}
  </textarea>

  <div id="output">Output will appear here after you click Run.</div>
</div>

<div class="footer">
  <strong>Warning:</strong> This runs user C++ code on the server (requires g++ &amp; proc_open/exec). Use only on a secure, sandboxed server. If this doesn't work on your host, use Judge0 API or local Docker.
</div>

<script>
const runBtn = document.getElementById('runBtn');
const saveBtn = document.getElementById('saveBtn');
const loadBtn = document.getElementById('loadBtn');
const downloadBtn = document.getElementById('downloadBtn');
const clearBtn = document.getElementById('clearBtn');
const codeEl = document.getElementById('code');
const outputEl = document.getElementById('output');
const timeoutSelect = document.getElementById('timeoutSelect');

function setOutput(t){ outputEl.textContent = t; }

runBtn.addEventListener('click', async ()=>{
  setOutput('Compiling & running...\n');
  const form = new FormData();
  form.append('action','run');
  form.append('code', codeEl.value);
  // include timeout selection for server (optional)
  form.append('timeout', timeoutSelect.value);

  try {
    const res = await fetch(location.href, { method: 'POST', body: form });
    const json = await res.json();
    if (!json.ok) {
      if (json.compile_error) {
        setOutput('Compilation error:\n\n' + json.compile_error);
      } else {
        setOutput('Error:\n' + (json.error || 'Unknown error'));
      }
      return;
    }
    let out = '';
    if (json.stdout && json.stdout.trim() !== '') out += '--- stdout ---\n' + json.stdout + '\n';
    if (json.stderr && json.stderr.trim() !== '') out += '--- stderr ---\n' + json.stderr + '\n';
    out += `\n[Process exited with code ${json.exit_code}]\n`;
    setOutput(out);
  } catch (err) {
    setOutput('Request failed: ' + err.toString());
  }
});

clearBtn.addEventListener('click', ()=> setOutput(''));

saveBtn.addEventListener('click', ()=>{
  localStorage.setItem('cpp_live_code', codeEl.value);
  alert('Code saved to localStorage.');
});

loadBtn.addEventListener('click', ()=>{
  const v = localStorage.getItem('cpp_live_code');
  if (v) {
    codeEl.value = v;
  } else alert('No saved code found.');
});

downloadBtn.addEventListener('click', ()=>{
  const blob = new Blob([codeEl.value], {type: 'text/plain'});
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = 'code.cpp';
  a.click();
  URL.revokeObjectURL(url);
});
</script>
</body>
</html>

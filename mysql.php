<?php
error_reporting(0);
header('Access-Control-Allow-Origin: *');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    // 🧩 Database credentials (edit yours)
    $host = "srv875.hstgr.io";
    $user = "u742581323_sristi";
    $pass = "Suryanshsristi@123";
    $db   = "u742581323_codecomplier";

    $query = trim($_POST['query'] ?? '');

    if (!$query) {
        echo json_encode(["error" => "⚠️ Please enter an SQL query."]);
        exit;
    }

    // ❌ Prevent destructive queries for safety
    $blocked = ['drop', 'truncate', 'alter', 'delete', 'grant', 'revoke'];
    foreach ($blocked as $word) {
        if (stripos($query, $word) !== false) {
            echo json_encode(["error" => "🚫 Dangerous command '$word' not allowed."]);
            exit;
        }
    }

    // 🧠 Connect
    $conn = @new mysqli($host, $user, $pass, $db);
    if ($conn->connect_error) {
        echo json_encode(["error" => "❌ Connection failed: " . $conn->connect_error]);
        exit;
    }

    // 🧮 Run query
    $result = @$conn->query($query);

    if ($result === true) {
        echo json_encode(["success" => "✅ Query executed successfully."]);
    } elseif ($result && $result->num_rows > 0) {
        $rows = [];
        while ($row = $result->fetch_assoc()) $rows[] = $row;
        echo json_encode(["rows" => $rows]);
    } else {
        echo json_encode(["error" => $conn->error ?: "⚠️ No results found."]);
    }

    $conn->close();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Open Compiler — MySQL</title>
<style>
  body {
    margin: 0;
    background: #0b1220;
    color: #00ffc8;
    font-family: monospace;
    display: flex;
    flex-direction: column;
    height: 100vh;
  }
  .topbar {
    background: rgba(15, 25, 40, 0.95);
    padding: 10px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #1f2d45;
  }
  .title { font-size: 16px; font-weight: bold; color: #00fff0; }
  .controls button {
    background: rgba(0,255,200,0.1);
    border: 1px solid #00ffc8;
    border-radius: 5px;
    color: #00fff0;
    padding: 6px 12px;
    cursor: pointer;
    margin-left: 8px;
  }
  .controls button:hover {
    background: #00ffc8;
    color: #000;
  }
  .container {
    flex: 1;
    display: flex;
    height: 100%;
  }
  .editor {
    width: 50%;
    background: #1a1a1a;
    padding: 15px;
    display: flex;
    flex-direction: column;
  }
  textarea {
    flex: 1;
    width: 100%;
    background: #111;
    color: #00ffcc;
    border: 1px solid #2a3f55;
    border-radius: 5px;
    font-size: 15px;
    padding: 10px;
    resize: none;
  }
  .console {
    width: 50%;
    background: #000;
    color: #00ff00;
    padding: 15px;
    border-left: 2px solid #00ffcc;
    overflow-y: auto;
    white-space: pre-wrap;
  }
  table {
    border-collapse: collapse;
    width: 100%;
    color: #00ff00;
  }
  th, td {
    border: 1px solid #00ffcc;
    padding: 5px;
    text-align: left;
  }
  th { background: rgba(0,255,200,0.15); }
</style>
</head>

<body>
  <div class="topbar">
    <div class="title">Open Compiler — MySQL</div>
    <div class="controls">
      <button id="runBtn">Run ▶</button>
      <button id="clearBtn">Clear Console</button>
    </div>
  </div>

  <div class="container">
    <div class="editor">
      <textarea id="query" placeholder="Write your SQL query here...">SELECT NOW();</textarea>
    </div>
    <div class="console" id="output">Console output will appear here...</div>
  </div>

<script>
const queryEl = document.getElementById("query");
const outputEl = document.getElementById("output");

document.getElementById("runBtn").addEventListener("click", async () => {
  const query = queryEl.value.trim();
  if (!query) return outputEl.textContent = "⚠️ Please enter an SQL query.";

  outputEl.textContent = "⏳ Running query...";

  try {
    const res = await fetch("", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: new URLSearchParams({ query })
    });
    const text = await res.text();

    let data;
    try {
      data = JSON.parse(text);
    } catch (err) {
      outputEl.textContent = "❌ Backend did not return valid JSON:\n" + text;
      return;
    }

    if (data.error) {
      outputEl.textContent = "❌ " + data.error;
    } else if (data.success) {
      outputEl.textContent = data.success;
    } else if (data.rows) {
      let html = "<table><thead><tr>";
      const keys = Object.keys(data.rows[0]);
      keys.forEach(k => html += `<th>${k}</th>`);
      html += "</tr></thead><tbody>";
      data.rows.forEach(row => {
        html += "<tr>";
        keys.forEach(k => html += `<td>${row[k]}</td>`);
        html += "</tr>";
      });
      html += "</tbody></table>";
      outputEl.innerHTML = html;
    } else {
      outputEl.textContent = "⚠️ No results returned.";
    }
  } catch (err) {
    outputEl.textContent = "❌ Request failed: " + err.message;
  }
});

document.getElementById("clearBtn").addEventListener("click", () => {
  outputEl.textContent = "";
});
</script>
</body>
</html>

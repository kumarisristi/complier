<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>C Online Compiler</title>

<style>
  body {
    margin: 0;
    font-family: monospace;
    background: #0b1220;
    display: flex;
    flex-direction: column;
    height: 100vh;
  }
  .topbar {
    background: #091223;
    padding: 10px 20px;
    color: #fff;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  .runBtn {
    background: #ff0066;
    border: none;
    color: #fff;
    padding: 6px 16px;
    cursor: pointer;
    border-radius: 4px;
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
  <div style="color:#61dafb;">C Online Compiler — main.c</div>
  <button class="runBtn" id="runBtn">RUN ▶</button>
</div>

<div class="container">
<textarea id="code">
#include <stdio.h>
int main() {
    printf("Hello C Compiler!\\n");
    return 0;
}
</textarea>

<div id="output">Output...</div>
</div>

<script>
const runBtn = document.getElementById("runBtn");
const output = document.getElementById("output");

runBtn.addEventListener("click", async () => {
  output.textContent = "Compiling...\n";

  const code = document.getElementById("code").value;

  const formData = {
    source_code: code,
    language_id: 50, // C language
  };

  try {
    const response = await fetch(
      "https://judge0-ce.p.rapidapi.com/submissions?base64_encoded=false&wait=true",
      {
        method: "POST",
        headers: {
          "content-type": "application/json",
          "X-RapidAPI-Key": "ENTER-YOUR-API-KEY",
          "X-RapidAPI-Host": "judge0-ce.p.rapidapi.com"
        },
        body: JSON.stringify(formData)
      }
    );

    const result = await response.json();
    output.textContent = "";

    if (result.stdout)
      output.textContent += result.stdout;
    if (result.stderr)
      output.textContent += "Error:\n" + result.stderr;
    if (result.compile_output)
      output.textContent += "Compile Error:\n" + result.compile_output;

  } catch (error) {
    output.textContent = "Failed: " + error;
  }
});
</script>

</body>
</html>

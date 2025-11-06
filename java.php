<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Java Online Compiler</title>

<style>
  body {
    margin: 0;
    font-family: monospace;
    background: #0b1220;
    height: 100vh;
    display: flex;
    flex-direction: column;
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
  <div style="color:#61dafb;">Java Online Compiler — Main.java</div>
  <button class="runBtn" id="runBtn">RUN ▶</button>
</div>

<div class="container">
<textarea id="code">
public class Main {
  public static void main(String[] args) {
    System.out.println("Hello Java!");
  }
}
</textarea>

<div id="output">Output...</div>
</div>

<!-- Java In Browser Engine -->
<script src="https://cjrtnc.leaningtech.com/2.3/loader.js"></script>

<script>
document.getElementById("runBtn").addEventListener("click", async () => {
  const code = document.getElementById("code").value;
  const output = document.getElementById("output");
  output.textContent = "Compiling...\n";

  try {
    await cheerpjInit();

    const fileName = "/app/Main.java";
    cheerpjCreateFile(fileName, code);

    await cheerpjRunJava(["javac", fileName]);

    output.textContent = "Running...\n";

    cheerpjRunJava(["java", "-cp", "/app", "Main"], {
      stdout: (text) => output.textContent += text,
      stderr: (err) => output.textContent += "\nError: " + err
    });

  } catch (err) {
    output.textContent += "\nError: " + err;
  }
});
</script>

</body>
</html>

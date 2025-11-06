<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $code = $_POST["code"];

    $payload = [
        "language_id" => 54, // 54 = C++
        "source_code" => base64_encode($code)
    ];

    $ch = curl_init("https://judge0-ce.p.rapidapi.com/submissions?base64_encoded=true&wait=true");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "content-type: application/json",
        "X-RapidAPI-Host: judge0-ce.p.rapidapi.com",
        "X-RapidAPI-Key: YOUR_RAPIDAPI_KEY" // अपनी RapidAPI key यहां डालें
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

    $response = curl_exec($ch);
    curl_close($ch);

    $result = json_decode($response, true);

    echo "<pre>";
    if (isset($result["stdout"])) {
        echo "Output:\n" . base64_decode($result["stdout"]);
    } elseif (isset($result["compile_output"])) {
        echo "Compilation Error:\n" . base64_decode($result["compile_output"]);
    } else {
        echo "Error:\n" . json_encode($result);
    }
    echo "</pre>";
} else {
?>
<form method="post">
  <textarea name="code" rows="10" cols="70" placeholder="Write your C++ code here...">#include <iostream>
using namespace std;
int main() {
    cout << "Hello World!";
    return 0;
}</textarea><br><br>
  <button type="submit">Run Code</button>
</form>
<?php } ?>

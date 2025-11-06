<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<pre>";

// Step 1: C++ code
$code = '
#include <iostream>
using namespace std;
int main() {
    cout << "Hello from C++!\\n";
    return 0;
}
';

// Step 2: Save code to file
$file = "program.cpp";
file_put_contents($file, $code);

// Step 3: Compile command
$compile = "g++ program.cpp -o program.out 2>&1";

// Step 4: Run compiler
$output = shell_exec($compile);

// Step 5: Check result
if (file_exists("program.out")) {
    echo "✅ Compilation Successful!\n";
    echo "Running program...\n\n";
    $runOutput = shell_exec("./program.out 2>&1");
    echo "Output:\n" . $runOutput;
} else {
    echo "❌ Compilation Failed:\n";
    echo $output ?: "⚠️ No error message (possible permission issue)";
}

echo "</pre>";
?>

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<pre>";
$cmd = "g++ --version";
$des = [
    0 => ["pipe","r"],
    1 => ["pipe","w"],
    2 => ["pipe","w"]
];

$p = @proc_open($cmd, $des, $pipes);
if (!is_resource($p)) {
    echo "❌ proc_open failed or disabled\n";
} else {
    $output = stream_get_contents($pipes[1]);
    $error = stream_get_contents($pipes[2]);
    foreach ($pipes as $pipe) fclose($pipe);
    proc_close($p);

    if (trim($output) !== "") {
        echo "✅ g++ is installed!\n\n";
        echo htmlspecialchars($output);
    } else {
        echo "❌ g++ compiler not found on this hosting.\n";
        echo "Error: " . htmlspecialchars($error);
    }
}
echo "</pre>";

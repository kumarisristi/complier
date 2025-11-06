<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<pre>";
$disabled = ini_get('disable_functions');
echo "Disabled functions: $disabled\n\n";

$cmd = 'echo hello';
$des = [
    0 => ["pipe","r"],
    1 => ["pipe","w"],
    2 => ["pipe","w"]
];

$p = @proc_open($cmd, $des, $pipes);
if (!is_resource($p)) {
    echo "❌ proc_open failed or disabled\n";
} else {
    echo "✅ proc_open is working\n";
    echo "Output: " . stream_get_contents($pipes[1]) . "\n";
    foreach($pipes as $pipe) fclose($pipe);
    proc_close($p);
}

echo "</pre>";

<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

// Get JSON data from frontend
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['language']) || !isset($data['code'])) {
    echo json_encode(["error" => "Language or code missing"]);
    exit;
}

$language = $data['language'];
$code = $data['code'];

// Prepare payload for Piston API
$postData = [
    "language" => $language,
    "version" => "*",
    "files" => [
        [
            "name" => "Main." . $language,
            "content" => $code
        ]
    ]
];

// Send request to Piston API
$ch = curl_init("https://emkc.org/api/v2/piston/execute");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));

$response = curl_exec($ch);

if ($response === false) {
    echo json_encode(["error" => curl_error($ch)]);
} else {
    echo $response;
}

curl_close($ch);
?>

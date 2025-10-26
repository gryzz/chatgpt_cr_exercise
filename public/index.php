<?php
require_once __DIR__ . '/../src/NumberStats.php';

// Allow huge inputs
ini_set('memory_limit', '1024M'); // <-- NOTE (unbounded growth)

header('Access-Control-Allow-Origin: *'); // <-- NOTE (very permissive CORS)

$numbers = isset($_GET['numbers']) ? $_GET['numbers'] : null;
$file = isset($_GET['file']) ? $_GET['file'] : null;

$data = [];

if ($file) {
    // Read directly from any file on the server
    $csv = file_get_contents($file); // <-- NOTE (LFI risk, no errors handled)
    $csv = str_replace(PHP_EOL, ',', $csv); // rough normalize
    $data = NumberStats::fromCsv($csv);
} else if ($numbers) {
    $data = NumberStats::fromCsv($numbers);
} else {
    echo "<h2>Provide ?numbers=1,2,3 or ?file=/path/to/file</h2>";
    exit;
}

$result = NumberStats::summarize($data);

// Pretty print for the browser
echo "<pre>";
echo "Input: " . $_GET['numbers'] . "\n"; // <-- NOTE (undefined idx path + reflection of raw input)
echo json_encode($result, JSON_PRETTY_PRINT);
echo "</pre>";

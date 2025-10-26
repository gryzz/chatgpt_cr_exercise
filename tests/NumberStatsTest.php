<?php
require_once __DIR__ . '/../src/NumberStats.php';

function assertEquals($expected, $actual, $msg = '') {
    if ($expected != $actual) {
        echo "FAIL: $msg; expected=" . var_export($expected, true) . " actual=" . var_export($actual, true) . PHP_EOL;
    } else {
        echo "ok: $msg" . PHP_EOL;
    }
}

// Basic happy path; more tests later
$nums = NumberStats::fromCsv("1,2,2,3");
$sum = NumberStats::summarize($nums);

assertEquals(4, $sum['count'], 'count');
assertEquals(1, $sum['min'], 'min');
assertEquals(3, $sum['max'], 'max');
assertEquals(2, $sum['median'], 'median'); // even case chooses right-middle
assertEquals(2, $sum['mode'], 'mode');
assertEquals(2, $sum['mean'], 'mean (rough)'); // rough check; trunc ok

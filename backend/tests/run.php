<?php
/**
 * Simple test runner — executes all *Test.php files in this directory.
 * Usage:  php tests/run.php
 */

$dir   = __DIR__;
$files = glob($dir . '/*Test.php');
$pass  = 0;
$fail  = 0;

foreach ($files as $file) {
    ob_start();
    require $file;
    $output = ob_get_clean();

    // Count results
    $pass += substr_count($output, '  ✓');
    $fail += substr_count($output, '  ✗');

    echo $output;
}

echo str_repeat('─', 40) . "\n";
echo "  Passed: $pass\n";
echo "  Failed: $fail\n";
echo str_repeat('─', 40) . "\n\n";

exit($fail > 0 ? 1 : 0);

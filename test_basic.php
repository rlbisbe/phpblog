#!/usr/bin/env php
<?php
/**
 * Basic Functionality Test
 * Tests the core components without requiring a database connection
 */

require_once __DIR__ . '/vendor/autoload.php';

echo "PHP Blog Modernization - Basic Tests\n";
echo "====================================\n\n";

$passed = 0;
$failed = 0;

// Test 1: Autoloader
echo "Test 1: Autoloader... ";
try {
    $config = PhpBlog\Config::getInstance();
    echo "✓ PASS\n";
    $passed++;
} catch (Exception $e) {
    echo "✗ FAIL: " . $e->getMessage() . "\n";
    $failed++;
}

// Test 2: Config loading
echo "Test 2: Config loading... ";
try {
    $dbConfig = $config->getDbConfig();
    if (is_array($dbConfig) && isset($dbConfig['host'])) {
        echo "✓ PASS\n";
        $passed++;
    } else {
        echo "✗ FAIL: Invalid config structure\n";
        $failed++;
    }
} catch (Exception $e) {
    echo "✗ FAIL: " . $e->getMessage() . "\n";
    $failed++;
}

// Test 3: Environment variables
echo "Test 3: Environment variables... ";
$dbHost = $config->get('DB_HOST', 'localhost');
if (!empty($dbHost)) {
    echo "✓ PASS (DB_HOST: $dbHost)\n";
    $passed++;
} else {
    echo "✗ FAIL: Could not load env var\n";
    $failed++;
}

// Test 4: Password hashing
echo "Test 4: Password hashing... ";
$testPassword = 'testpass123';
$hash = password_hash($testPassword, PASSWORD_DEFAULT);
if (password_verify($testPassword, $hash)) {
    echo "✓ PASS\n";
    $passed++;
} else {
    echo "✗ FAIL: Password verification failed\n";
    $failed++;
}

// Test 5: Input sanitization
echo "Test 5: Input sanitization... ";
$malicious = '<script>alert("xss")</script>';
$sanitized = htmlspecialchars($malicious, ENT_QUOTES, 'UTF-8');
if (strpos($sanitized, '<script>') === false) {
    echo "✓ PASS\n";
    $passed++;
} else {
    echo "✗ FAIL: XSS not prevented\n";
    $failed++;
}

// Test 6: Check if PDO is available
echo "Test 6: PDO extension... ";
if (extension_loaded('pdo') && extension_loaded('pdo_mysql')) {
    echo "✓ PASS\n";
    $passed++;
} else {
    echo "✗ FAIL: PDO or PDO_MySQL extension not loaded\n";
    $failed++;
}

// Test 7: PHP version
echo "Test 7: PHP version (>= 7.4)... ";
if (version_compare(PHP_VERSION, '7.4.0', '>=')) {
    echo "✓ PASS (" . PHP_VERSION . ")\n";
    $passed++;
} else {
    echo "✗ FAIL: PHP " . PHP_VERSION . " < 7.4\n";
    $failed++;
}

// Summary
echo "\n";
echo "====================================\n";
echo "Summary: $passed passed, $failed failed\n";

if ($failed > 0) {
    echo "\nSome tests failed. Please review the errors above.\n";
    exit(1);
} else {
    echo "\nAll basic tests passed! ✓\n";
    echo "\nNote: Database connectivity not tested. Ensure MySQL is configured.\n";
    exit(0);
}

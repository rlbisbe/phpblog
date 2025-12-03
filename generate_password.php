#!/usr/bin/env php
<?php
/**
 * Password Hash Generator
 * 
 * Usage: php generate_password.php [password]
 * If no password is provided, you'll be prompted to enter one.
 */

if (php_sapi_name() !== 'cli') {
    die("This script must be run from the command line.\n");
}

function getPassword() {
    if (isset($GLOBALS['argv'][1])) {
        return $GLOBALS['argv'][1];
    }
    
    echo "Enter password to hash: ";
    
    // Disable echo for password input on Unix-like systems
    if (strtoupper(substr(PHP_OS, 0, 3)) !== 'WIN') {
        system('stty -echo');
        $password = trim(fgets(STDIN));
        system('stty echo');
        echo "\n";
    } else {
        $password = trim(fgets(STDIN));
    }
    
    return $password;
}

$password = getPassword();

if (empty($password)) {
    die("Error: Password cannot be empty.\n");
}

$hash = password_hash($password, PASSWORD_DEFAULT);

echo "\n";
echo "Password Hash Generated:\n";
echo "------------------------\n";
echo $hash . "\n";
echo "\n";
echo "Add this to your .env file as:\n";
echo "ADMIN_PASSWORD_HASH=" . $hash . "\n";
echo "\n";

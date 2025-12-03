<?php

namespace PhpBlog;

class Config
{
    private static $instance = null;
    private $env = [];

    private function __construct()
    {
        $this->loadEnv(__DIR__ . '/../.env');
    }

    private function loadEnv($path)
    {
        if (!file_exists($path)) {
            return;
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            
            // Skip comments
            if (strpos($line, '#') === 0) {
                continue;
            }

            // Parse key=value pairs
            if (strpos($line, '=') !== false) {
                list($key, $value) = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value);
                
                // Remove quotes if present
                if (preg_match('/^(["\'])(.*)\1$/', $value, $matches)) {
                    $value = $matches[2];
                }
                
                $this->env[$key] = $value;
                
                // Also set in $_ENV for compatibility
                if (!isset($_ENV[$key])) {
                    $_ENV[$key] = $value;
                }
            }
        }
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function get($key, $default = null)
    {
        return $this->env[$key] ?? $_ENV[$key] ?? $default;
    }

    public function getDbConfig()
    {
        return [
            'host' => $this->get('DB_HOST', 'localhost'),
            'dbname' => $this->get('DB_NAME', 'blog'),
            'user' => $this->get('DB_USER', 'root'),
            'password' => $this->get('DB_PASSWORD', ''),
            'charset' => $this->get('DB_CHARSET', 'utf8mb4')
        ];
    }
}

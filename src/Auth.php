<?php

namespace PhpBlog;

class Auth
{
    private $config;

    public function __construct()
    {
        $this->config = Config::getInstance();
        $this->initSession();
    }

    private function initSession()
    {
        if (session_status() === PHP_SESSION_NONE) {
            $cookieParams = [
                'lifetime' => 0,
                'path' => '/',
                'domain' => '',
                'secure' => filter_var(
                    $this->config->get('SESSION_COOKIE_SECURE', false),
                    FILTER_VALIDATE_BOOLEAN
                ),
                'httponly' => filter_var(
                    $this->config->get('SESSION_COOKIE_HTTPONLY', true),
                    FILTER_VALIDATE_BOOLEAN
                ),
                'samesite' => $this->config->get('SESSION_COOKIE_SAMESITE', 'Strict')
            ];
            session_set_cookie_params($cookieParams);
            session_start();
        }
    }

    public function login($username, $password)
    {
        $username = $this->sanitizeInput($username);
        
        if (empty($username) || empty($password)) {
            return false;
        }

        $adminUsername = $this->config->get('ADMIN_USERNAME', 'roberto');
        $adminPasswordHash = $this->config->get('ADMIN_PASSWORD_HASH', '');

        if ($username === $adminUsername && password_verify($password, $adminPasswordHash)) {
            $_SESSION['username'] = $username;
            $_SESSION['logged_in'] = true;
            
            // Set backward-compatible cookie for existing code
            setcookie(
                'username',
                $username,
                [
                    'expires' => 0,
                    'path' => '/',
                    'secure' => filter_var(
                        $this->config->get('SESSION_COOKIE_SECURE', false),
                        FILTER_VALIDATE_BOOLEAN
                    ),
                    'httponly' => filter_var(
                        $this->config->get('SESSION_COOKIE_HTTPONLY', true),
                        FILTER_VALIDATE_BOOLEAN
                    ),
                    'samesite' => $this->config->get('SESSION_COOKIE_SAMESITE', 'Strict')
                ]
            );
            
            return true;
        }

        return false;
    }

    public function logout()
    {
        session_unset();
        session_destroy();
        
        // Clear backward-compatible cookie
        setcookie('username', '', [
            'expires' => time() - 3600,
            'path' => '/'
        ]);
    }

    public function isLoggedIn()
    {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    public function getUsername()
    {
        return $_SESSION['username'] ?? null;
    }

    private function sanitizeInput($input)
    {
        return trim(htmlspecialchars($input, ENT_QUOTES, 'UTF-8'));
    }
}

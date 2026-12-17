<?php

namespace App\Utils;

class Session
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
        public static function set(string $key, int $value)
    {
        session::start();
        $_SESSION[$key] = $value;
    }
     public static function get(string $key, $default = null)
    {
        session::start();
        return $_SESSION[$key] ?? $default;
    }
    public static function destroy()
    {
        session::start();
        $_SESSION = [];
        session_unset();
        session_destroy();
    }

    public static function setCategories(string $key, array $value)
    {
        session::start();
        $_SESSION[$key] = $value;
    }
    public static function setProduits(string $key, array $value)
    {
        session::start();
        $_SESSION[$key] = $value;
    }
   
    public static function remove(string $key)
    {
        session::start();
        unset($_SESSION[$key]);
    }
    public static function has(string $key): bool
    {
        session::start();
        return isset($_SESSION[$key]);
    }
    public static function regenerateId()
    {
        session::start();
        session_regenerate_id(true);
    }
    public static function flash(string $type, string $message)
    {
        session::start();
        $_SESSION['flash'][$type] = $message;
    }
    public static function getflash(string $type): ?string
    {
        self::start();
        if (isset($_SESSION['flash'][$type])) {
            $message = $_SESSION['flash'][$type];
            unset($_SESSION['flash'][$type]);
            return $message;
        }
        return null;
    }
}

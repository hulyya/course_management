<?php
namespace src\app\core;

use Symfony\Component\HttpFoundation\Session\Session;

class FlashMessage
{
    private static ?Session $session = null;

    public static function setSession(Session $session): void{
        self::$session = $session;
    }

    public static function success(string $message): void{
        self::$session->getFlashBag()->add('success', $message);
    }

    public static function error(string $message): void{
        self::$session->getFlashBag()->add('error', $message);
    }

    public static function get(): array{
        return self::$session->getFlashBag()->all();
    }
}
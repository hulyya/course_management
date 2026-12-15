<?php
namespace src\app\core;

class FlashMessage
{
    public static function success(string $message): void{
        $_SESSION['flash'][] = ['type' => 'success', 'message' => $message];
    }

    public static function error(string $message): void{
        $_SESSION['flash'][] = ['type' => 'error', 'message' => $message];
    }

    public static function get(): array{
        $messages = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);

        return $messages;
    }
}
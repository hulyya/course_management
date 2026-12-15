<?php
namespace src\app\view;

use src\app\core\FlashMessage;
use Symfony\Component\HttpFoundation\Session\Session;

class DataProvider{
    private static ?Session $session = null;

    public static function setSession(Session $session){
        self::$session = $session;
    }

    public function getGlobalData():array{
        return[
            'user_role' => self::$session?->get('role'),
            'flash'     => FlashMessage::get()
        ];
    }
}
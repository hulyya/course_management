<?php
namespace src\app\view;

use Symfony\Component\HttpFoundation\Session\Session;
use src\app\core\FlashMessage;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Twig\TwigFunction;


class Template{
    private static ?Template $instance = null;
    private static ?Session $session = null;
    protected Environment $twig;
    private const TEMPLATE_PATH = __DIR__ . '/../../templates';

    public static function setSession(Session $session): void {
        self::$session = $session;
    }

    function __construct(){
        $loader = new FilesystemLoader(self::TEMPLATE_PATH);
        $this->twig = new Environment($loader);

        $role = self::$session?->get('role');
        $this->twig->addGlobal('user_role', $role);
    }

    public function render(string $template, array $context = []): String{
        return $this->twig->render($template, $context);
    }

    public static function getInstance():Template{
        if(!self::$instance){
            self::$instance =new Template();
        }
        return self::$instance;
    }
}
?>
<?php
namespace src\app\view;

use Symfony\Component\HttpFoundation\Session\Session;
use src\app\core\FlashMessage;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Twig\TwigFunction;

/**
 * Class Template
 * @package src\app\view
 * 
 * Diese Klasse ist für das Rendern von Twig-Templates verantwortlich. Sie implementiert das Singleton-Muster,
 * um sicherzustellen, dass nur eine Instanz der Template-Klasse existiert. 
 */
class Template{
    
    private static ?Template $instance = null;
    private static ?Session $session = null;
    protected Environment $twig;
    private const TEMPLATE_PATH = __DIR__ . '/../../templates';

    /**
     * Setzt die Session-Instanz für die Template-Klasse.
     *
     * @param Session $session Die Session-Instanz, die gesetzt werden soll.
     */
    public static function setSession(Session $session): void {
        self::$session = $session;
    }

    /**
     * Konstruktor der Template-Klasse.
     * Initialisiert die Twig-Umgebung und fügt die Benutzerrolle als globale Variable hinzu.
     */
    function __construct(){
        $loader = new FilesystemLoader(self::TEMPLATE_PATH);
        $this->twig = new Environment($loader);

        $role = self::$session?->get('role');
        $this->twig->addGlobal('user_role', $role);
    }

    /**
     * Rendert ein Twig-Template mit dem gegebenen Kontext.
     *
     * @param string $template Der Name des Templates, das gerendert werden soll.
     * @param array $context Ein assoziatives Array von Variablen, die an das Template übergeben werden sollen.
     * @return string Das gerenderte Template als String.
     */
    public function render(string $template, array $context = []): String{
        return $this->twig->render($template, $context);
    }

    /**
     * Gibt die Singleton-Instanz der Template-Klasse zurück.
     * Wenn keine Instanz existiert, wird eine neue erstellt.
     *
     * @return Template Die Singleton-Instanz der Template-Klasse.
     */
    public static function getInstance():Template{
        if(!self::$instance){
            self::$instance =new Template();
        }
        return self::$instance;
    }
}
?>
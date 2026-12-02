<?php
namespace src\app\view;

/**
 * Class Page
 * @package src\app\view
 * 
 * Diese abstrakte Klasse dient als Basis für alle Seiten der Anwendung. Sie enthält eine Instanz der Template-Klasse,
 * die für das Rendern von Twig-Templates verantwortlich ist, sowie ein Array von Daten, die an das Template übergeben werden sollen.
 */
abstract class Page{
    protected Template $template;
    protected array $data = [];
    public function __construct(){
        $this->template = Template::getInstance();
    }
    /**
     * Setzt die Daten, die an das Template übergeben werden sollen.
     * @param array $data Ein assoziatives Array von Variablen, die an das Template übergeben werden sollen.
     */
    public function setData(array $data):void {
        $this->data = $data;
    }
    abstract public function render():string;
}
?>
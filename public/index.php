<?php
require __DIR__ . '/../src/vendor/autoload.php';

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use src\app\core\Routing;
use src\app\view\Template;

$request = Request::createFromGlobals();

$session = new Session();
$session->start();
$request->setSession($session);

Template::setSession($session);

$routing = new Routing();
$response = $routing->start($request);

$response->send();

<?php
require __DIR__ . '/../src/vendor/autoload.php';

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use src\app\core\Dispatcher;
use src\app\view\DataProvider;


$request = Request::createFromGlobals();

$session = new Session();
$session->start();
$request->setSession($session);

DataProvider::setSession($session);

$dispatcher = new Dispatcher();
$response   = $dispatcher->handle($request);

$response->send();

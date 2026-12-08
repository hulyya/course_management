<?php
namespace src\app\core;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Exception\ResourceNotFoundException;
use Symfony\Component\Routing\Exception\MethodNotAllowedException;

class Dispatcher {

    private Routing $routing;

    public function __construct() {
        $this->routing = new Routing();
    }

    public function handle(Request $request): Response {
        try {
            $result = $this->routing->resolve($request);

            if ($result instanceof Response) {
                return $result;
            }

            return $this->callController($request, $result);

        } catch (ResourceNotFoundException) {
            return new Response('404 - Seite nicht gefunden', Response::HTTP_NOT_FOUND);
        } catch (MethodNotAllowedException) {
            return new Response('405 - HTTP-Methode nicht erlaubt', Response::HTTP_METHOD_NOT_ALLOWED);
        } catch (\Exception $e) {
            return new Response('500 - Fehler: ' . $e->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    private function callController(Request $request, array $parameters): Response {
        [$controllerClass, $methodName] = explode('::', $parameters['_controller']);
        unset($parameters['_controller'], $parameters['_route'], $parameters['_roles']);

        $response = (new $controllerClass())->$methodName($request, ...$parameters);

        if (!$response instanceof Response) {
            return new Response((string) $response);
        }

        return $response;
    }
}

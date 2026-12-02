<?php
namespace src\app\core;

use Symfony\Component\Config\FileLocator;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Loader\YamlFileLoader;
use Symfony\Component\Routing\RequestContext;
use Symfony\Component\Routing\Matcher\UrlMatcher;
use Symfony\Component\Routing\Exception\ResourceNotFoundException;
use Symfony\Component\Routing\Exception\MethodNotAllowedException;

class Routing {
    public function start(Request $request): Response {
        $fileLocator = new FileLocator([__DIR__ . '/../../../config']);
        $loader = new YamlFileLoader($fileLocator);
        $routes = $loader->load('routes.yaml');


        $context = new RequestContext();
        $context->fromRequest($request);
        $matcher = new UrlMatcher($routes, $context);

        try {
            $parameters = $matcher->match($request->getPathInfo());

            if (isset($parameters['_roles'])) {
                $redirect = Auth::requireRole($request, $parameters['_roles']);
                if ($redirect !== null) {
                    return $redirect;
                }
            }

            [$controllerClass, $methodName] = explode('::', $parameters['_controller']);
            unset($parameters['_controller'], $parameters['_route'], $parameters['_roles']);

            $response = (new $controllerClass())->$methodName($request, ...$parameters);

            if (!$response instanceof Response) {
                return new Response((string) $response);
            }
            return $response;

        } catch (ResourceNotFoundException $e) {
            return new Response('404 - Seite nicht gefunden', Response::HTTP_NOT_FOUND);
        } catch (MethodNotAllowedException $e) {
            return new Response('405 - HTTP-Methode nicht erlaubt', Response::HTTP_METHOD_NOT_ALLOWED);
        } catch (\Exception $e) {
            return new Response('500 - Fehler: ' . $e->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

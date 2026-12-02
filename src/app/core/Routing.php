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

/**
 * Class Routing
 * @package src\app\core
 * 
 * Diese Klasse ist für das Routing der Anwendung verantwortlich. Sie lädt die Routen aus der routes.yaml Datei,
 * erstellt einen RequestContext basierend auf der aktuellen Anfrage und versucht die Route zu matchen und den entsprechenden Controller aufzurufen.
 */
class Routing {
    public function start(Request $request): Response {
        // ladet die Routen aus der routes.yaml Datei
        $fileLocator = new FileLocator([__DIR__ . '/../../../config']);
        $loader = new YamlFileLoader($fileLocator);
        $routes = $loader->load('routes.yaml');

        // erstellt einen RequestContext basierend auf der aktuellen Anfrage
        $context = new RequestContext();
        $context->fromRequest($request);
        $matcher = new UrlMatcher($routes, $context);

        // versucht die Route zu matchen und den entsprechenden Controller aufzurufen
        try {
            // matcht die Route und ruft den entsprechenden Controller auf
            $parameters = $matcher->match($request->getPathInfo());
            // prüft ob die Route Rollen erfordert und ob der Benutzer diese Rollen hat
            if (isset($parameters['_roles'])) {
                $redirect = Auth::requireRole($request, $parameters['_roles']);
                if ($redirect !== null) {
                    return $redirect;
                }
            }
            // ruft den Controller auf und gibt die Response zurück; wie in den Routen klasse:Methode
            [$controllerClass, $methodName] = explode('::', $parameters['_controller']);
            unset($parameters['_controller'], $parameters['_route'], $parameters['_roles']);
            // ruft die Methode des Controllers auf und übergibt die Request und die Parameter
            $response = (new $controllerClass())->$methodName($request, ...$parameters);

            // prüft ob die Response ein Response Objekt ist, wenn nicht, wird eine neue Response erstellt
            if (!$response instanceof Response) {
                return new Response((string) $response);
            }
            return $response;

        // fängt die Exceptions ab und gibt eine entsprechende Response zurück
        } catch (ResourceNotFoundException $e) {
            return new Response('404 - Seite nicht gefunden', Response::HTTP_NOT_FOUND);
        } catch (MethodNotAllowedException $e) {
            return new Response('405 - HTTP-Methode nicht erlaubt', Response::HTTP_METHOD_NOT_ALLOWED);
        } catch (\Exception $e) {
            return new Response('500 - Fehler: ' . $e->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

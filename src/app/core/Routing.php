<?php
namespace src\app\core;

use Symfony\Component\Config\FileLocator;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Loader\YamlFileLoader;
use Symfony\Component\Routing\RequestContext;
use Symfony\Component\Routing\Matcher\UrlMatcher;
use Symfony\Component\Routing\RouteCollection;

class Routing {

    public function resolve(Request $request): array|Response {
        $routes     = $this->loadRoutes();
        $matcher    = $this->createMatcher($routes, $request);
        $parameters = $matcher->match($request->getPathInfo());

        if (isset($parameters['_roles'])) {
            $redirect = Auth::requireRole($request, $parameters['_roles']);
            if ($redirect !== null) {
                return $redirect;
            }
        }

        return $parameters;
    }

    private function loadRoutes(): RouteCollection {
        $fileLocator = new FileLocator([__DIR__ . '/../../../config']);
        $loader      = new YamlFileLoader($fileLocator);
        return $loader->load('routes.yaml');
    }

    private function createMatcher(RouteCollection $routes, Request $request): UrlMatcher {
        $context = new RequestContext();
        $context->fromRequest($request);
        return new UrlMatcher($routes, $context);
    }
}

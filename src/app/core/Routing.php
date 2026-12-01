<?php
namespace src\app\core;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouteCollection;
use Symfony\Component\Routing\RequestContext;
use Symfony\Component\Routing\Matcher\UrlMatcher;
use Symfony\Component\Routing\Exception\ResourceNotFoundException;
use Symfony\Component\Routing\Exception\MethodNotAllowedException;
use src\app\controller\CourseController;
use src\app\controller\UserController;
use src\app\controller\CompanyController;
use src\app\controller\LocationController;

class Routing{
    public function start(Request $request):Response{
        
        $routes = new RouteCollection();

        $routes->add('login', new Route('/login', [
            '_controller' => [Auth::class, 'login']
        ], methods: ['GET', 'POST']));

        // in routes.php werfen
        //COURSE AND SESSION
        $routes->add('admin/course', new Route('/admin/course', [
            '_controller' => [CourseController::class, 'adminListCourseSite']
        ], methods: ['GET', 'POST']));

        $routes->add('admin/course/create', new Route('/admin/course/create', [
            '_controller' => [CourseController::class, 'adminCreateCourseSite']
        ], methods: ['GET']));

        $routes->add('admin/course/create/save', new Route('/admin/course/create/save', [
            '_controller' => [CourseController::class, 'createCourse']
        ], methods: ['POST']));
        
        $routes->add('admin/course/delete', new Route('/admin/course/delete', [
            '_controller' => [CourseController::class, 'deleteCourse']
        ], methods: ['POST']));
        
        $routes->add('admin/course/edit', new Route('/admin/course/edit/{id}', [
            '_controller' => [CourseController::class, 'adminEditCourseSite']
        ], methods: ['GET']));

        $routes->add('admin/course/edit/save', new Route('/admin/course/edit/save/{id}', [
        '_controller' => [CourseController::class, 'editCourse']
        ], methods: ['POST']));


        //USER
        $routes->add('admin/user', new Route('/admin/user', [
        '_controller' => [UserController::class, 'adminUserSite']
        ], methods: ['GET', 'POST']));
        
        $routes->add('/admin/user/create', new Route('/admin/user/create', [
            '_controller' => [UserController::class, 'adminCreateUserSite']
        ], methods: ['GET']));

        $routes->add('/admin/user/create/save', new Route('/admin/user/create/save', [
            '_controller' => [UserController::class, 'createUser']
        ], methods: ['POST']));

        $routes->add('admin/user/delete', new Route('/admin/user/delete', [
        '_controller' => [UserController::class, 'deleteUser']
        ], methods: ['POST']));


        $routes->add('admin/user/edit', new Route('/admin/user/edit/{id}', [
        '_controller' => [UserController::class, 'adminEditUserSite']
        ], methods: ['GET']));

        $routes->add('admin/user/edit/save', new Route('/admin/user/edit/save/{id}', [
        '_controller' => [UserController::class, 'editUser']
        ], methods: ['POST']));


        //COMPANY
        $routes->add('admin/company', new Route('/admin/company', [
        '_controller' => [CompanyController::class, 'adminCompanySite']
        ], methods: ['GET', 'POST']));
        
        $routes->add('/admin/company/create', new Route('/admin/company/create', [
            '_controller' => [CompanyController::class, 'adminCreateCompanySite']
        ], methods: ['GET']));

        $routes->add('/admin/company/create/save', new Route('/admin/company/create/save', [
            '_controller' => [CompanyController::class, 'createCompany']
        ], methods: ['POST']));

        $routes->add('admin/company/delete', new Route('/admin/company/delete', [
        '_controller' => [CompanyController::class, 'deleteCompany']
        ], methods: ['POST']));


        $routes->add('admin/company/edit', new Route('/admin/company/edit/{id}', [
        '_controller' => [CompanyController::class, 'adminEditCompanySite']
        ], methods: ['GET']));

        $routes->add('admin/company/edit/save', new Route('/admin/company/edit/save/{id}', [
        '_controller' => [CompanyController::class, 'editCompany']
        ], methods: ['POST']));


        //LOCATION
        $routes->add('admin/location', new Route('/admin/location', [
        '_controller' => [LocationController::class, 'adminLocationSite']
        ], methods: ['GET', 'POST']));
        
        $routes->add('/admin/location/create', new Route('/admin/location/create', [
            '_controller' => [LocationController::class, 'adminCreateLocationSite']
        ], methods: ['GET']));

        $routes->add('/admin/location/create/save', new Route('/admin/location/create/save', [
            '_controller' => [LocationController::class, 'createLocation']
        ], methods: ['POST']));

        $routes->add('admin/location/delete', new Route('/admin/location/delete', [
        '_controller' => [LocationController::class, 'deleteLocation']
        ], methods: ['POST']));


        $routes->add('admin/location/edit', new Route('/admin/location/edit/{id}', [
        '_controller' => [LocationController::class, 'adminEditLocationSite']
        ], methods: ['GET']));

        $routes->add('admin/location/edit/save', new Route('/admin/location/edit/save/{id}', [
        '_controller' => [LocationController::class, 'editLocation']
        ], methods: ['POST']));
        

        $context = new RequestContext();
        $context->fromRequest($request);
        $matcher = new UrlMatcher($routes, $context);

        try {
            $parameters = $matcher->match($request->getPathInfo());

            [$controllerClass, $methodName] = $parameters['_controller'];
            unset($parameters['_controller'], $parameters['_route']);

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
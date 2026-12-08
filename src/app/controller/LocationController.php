<?php
namespace src\app\controller;

use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use src\app\model\Location;
use src\app\repository\LocationRepository;
use src\app\view\admin\AdminLocation;
use src\app\view\admin\AdminLocationCreate;     
use src\app\view\admin\AdminLocationEdit;
use Symfony\Component\HttpFoundation\Response;

class LocationController{
    private LocationRepository $locationRepository;

    public function __construct(){
        $this->locationRepository = new LocationRepository();
    }

    public function adminLocationSite(){
        $locationList = $this->listAllLocations();
        $view = new AdminLocation();
        $view->setData($locationList);
        return new Response($view->render());
    }
    public function adminCreateLocationSite():Response{
        $view = new AdminLocationCreate();
        return new Response($view->render());
    }
    public function adminEditLocationSite(Request $request, $id){
        $location = $this->showLocation($id);
        $view = new AdminLocationEdit();
        $view->setData([
            'location' => $location
        ]);
        return new Response($view->render());
    }


    public function createLocation(Request $request){
            $name       =   trim($request->request->get('name'));
            $street     =   trim($request->request->get('street'));
            $city       =   trim($request->request->get('city'));
            $room       =   trim($request->request->get('room'));
            $capacity   =   trim($request->request->get('capacity'));

            $location = new Location(true, $name, $street, $city, $room, $capacity);
            $this->locationRepository->save($location);
            return new RedirectResponse('/course_management/public/index.php/admin/location');
    }

    public function editLocation(Request $request, $id){
            $name       =   trim($request->request->get('name'));
            $street     =   trim($request->request->get('street'));
            $city       =   trim($request->request->get('city'));
            $room       =   trim($request->request->get('room'));
            $capacity   =   trim($request->request->get('capacity'));
            $state          = $request->request->has('status');

            $location = new Location($state, $name, $street, $city, $room, $capacity, (int) $id);
            $this->locationRepository->update($location);
            return new RedirectResponse('/course_management/public/index.php/admin/location/edit/' . $id);
    }

    public function deleteLocation(Request $request):Response{
            $this->locationRepository->delete((int) ($request->request->get('delete_id')));
            return new RedirectResponse('/course_management/public/index.php/admin/location');
    }

    public function changeLocationState(){

    }

    private function listAllLocations(){
        return $this->locationRepository->load();
    }

    private function showLocation(int $id){
        return $this->locationRepository->getLocationById($id);
    }
}
?>
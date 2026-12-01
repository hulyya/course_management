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

    /**
     * Summary of adminLocatonSite
     * @return Response
     */
    public function adminLocationSite(){
        $locationList = $this->listAllLocations();
        $view = new AdminLocation();
        $view->setData($locationList);
        return new Response($view->render());
    }

    /**
     * Summary of adminCreateLocationSite
     * @return Response
     */
    public function adminCreateLocationSite():Response{
        $view = new AdminLocationCreate();
        return new Response($view->render());
    }

    /**
     * Summary of adminEditLocationSite
     * @param Request $request
     * @param mixed $id
     * @return Response
     */
    public function adminEditLocationSite(Request $request, $id){
        $location = $this->showLocation($id);
        $view = new AdminLocationEdit();
        $view->setData([
            'location' => $location
        ]);
        return new Response($view->render());
    }

    /**
     * Summary of createLocation
     * @param Request $request
     * @return RedirectResponse
     */
    public function createLocation(Request $request){
            $name       =   trim($request->request->get('name'));
            $street     =   trim($request->request->get('street'));
            $city       =   trim($request->request->get('city'));
            $room       =   trim($request->request->get('room'));
            $capacity   =   trim($request->request->get('capacity'));

            $location = new Location(0, true, $name, $street, $city, $room, $capacity);
            (new LocationRepository())->save($location);
            return new RedirectResponse('/course_management/public/index.php/admin/location');
    }

    /**
     * Summary of editLocation
     * @param Request $request
     * @param mixed $id
     * @return RedirectResponse
     */
    public function editLocation(Request $request, $id){
            $id         =   (int) $id;
            $name       =   trim($request->request->get('name'));
            $street     =   trim($request->request->get('street'));
            $city       =   trim($request->request->get('city'));
            $room       =   trim($request->request->get('room'));
            $capacity   =   trim($request->request->get('capacity'));
            $state          = $request->request->has('status');

            $location = new Location($id, $state, $name, $street, $city, $room, $capacity);
            (new LocationRepository())->update($location);
            return new RedirectResponse('/course_management/public/index.php/admin/location/edit/' . $id);
    }

    /**
     * Summary of deleteLocation
     * @param Request $request
     * @return RedirectResponse
     */
    public function deleteLocation(Request $request):Response{
            (new LocationRepository())->delete((int) ($request->request->get('delete_id')));
            return new RedirectResponse('/course_management/public/index.php/admin/location');
    }

    /**
     * Summary of changeLocationState
     */
    public function changeLocationState(){

    }

    /**
     * Summary of listAllLocations
     * @return array
     */
    private function listAllLocations(){
        return (new LocationRepository())->load();
    }

    /**
     * Summary of showLocation
     * @param int $id
     * @return Location|null
     */
    private function showLocation(int $id){
        return (new LocationRepository())->getLocationById($id);
    }
}
?>
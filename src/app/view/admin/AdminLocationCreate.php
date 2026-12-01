<?php
namespace src\app\view\admin;

use src\app\view\Page;

class AdminLocationCreate extends Page{
    public function render():string{
        return $this->template->render('admin/location_create.html.twig',['data' => $this->data]);
    }
}
?>
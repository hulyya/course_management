<?php
namespace src\app\view\admin;

use src\app\view\Page;

class AdminLocation extends Page{
    public function render():string{
        return $this->template->render('admin/location.html.twig',['data' => $this->data]);
    }
}
?>
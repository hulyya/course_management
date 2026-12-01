<?php
namespace src\app\view\admin;

use src\app\view\Page;

class AdminLocationEdit extends Page{
    public function render():string{
        return $this->template->render('admin/location_edit.html.twig',['data' => $this->data]);
    }
}
?>
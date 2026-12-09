<?php
namespace src\app\view\admin;

use src\app\view\Page;

class AdminRegistration extends Page{
    public function render():string{
        return $this->template->render('admin/registrations.html.twig',['data' => $this->data]);
    }
}
?>
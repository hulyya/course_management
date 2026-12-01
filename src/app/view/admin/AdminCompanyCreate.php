<?php
namespace src\app\view\admin;

use src\app\view\Page;

class AdminCompanyCreate extends Page{
    public function render():string{
        return $this->template->render('admin/company_create.html.twig',['data' => $this->data]);
    }
}
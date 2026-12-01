<?php
namespace src\app\view\admin;

use src\app\view\Page;

class AdminCompany extends Page{
    public function render():string{
        return $this->template->render('admin/company.html.twig',['data' => $this->data]);
    }
}
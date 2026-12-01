<?php
namespace src\app\view\admin;

use src\app\view\Page;

class AdminCompanyEdit extends Page{
    public function render():string{
        return $this->template->render('admin/company_edit.html.twig',['data' => $this->data]);
    }
}
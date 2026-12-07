<?php
namespace src\app\view\employee;

use src\app\view\Page;

class EmployeeRegistration extends Page{
    public function render():string{
        return $this->template->render('employee/registrations.html.twig',['data' => $this->data]);
    }
}
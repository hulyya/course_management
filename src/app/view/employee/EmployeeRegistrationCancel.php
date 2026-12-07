<?php
namespace src\app\view\employee;

use src\app\view\Page;

class EmployeeRegistrationCancel extends Page{
    public function render():string{
        return $this->template->render('employee/cancellationForm.html.twig',['data' => $this->data]);
    }
}
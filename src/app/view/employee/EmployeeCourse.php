<?php
namespace src\app\view\employee;

use src\app\view\Page;

class EmployeeCourse extends Page{
    public function render():string{
        return $this->template->render('employee/course.html.twig',['data' => $this->data]);
    }
}
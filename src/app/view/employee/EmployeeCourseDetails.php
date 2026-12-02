<?php
namespace src\app\view\employee;

use src\app\view\Page;

class EmployeeCourseDetails extends Page{
    public function render():string{
        return $this->template->render('employee/course_details.html.twig',['data' => $this->data]);
    }
}
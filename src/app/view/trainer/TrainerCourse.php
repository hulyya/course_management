<?php
namespace src\app\view\trainer;

use src\app\view\Page;

class TrainerCourse extends Page{
    public function render():string{
        return $this->template->render('trainer/course.html.twig',['data' => $this->data]);
    }
}
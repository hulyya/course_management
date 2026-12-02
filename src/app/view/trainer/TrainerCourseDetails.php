<?php
namespace src\app\view\trainer;

use src\app\view\Page;

class TrainerCourseDetails extends Page{
    public function render():string{
        return $this->template->render('trainer/course_details.html.twig',['data' => $this->data]);
    }
}
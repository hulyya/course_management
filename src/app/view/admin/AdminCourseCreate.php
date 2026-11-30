<?php
namespace src\app\view\admin;
use src\app\view\Page;

class AdminCourseCreate extends Page{
    public function render():string{
        return $this->template->render('admin/course_create.html.twig',['data' => $this->data]);
    }
}
?>
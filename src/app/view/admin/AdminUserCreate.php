<?php
namespace src\app\view\admin;

use src\app\view\Page;

class AdminUserCreate extends Page{
    public function render():string{
        return $this->template->render('admin/user_create.html.twig',['data' => $this->data]);
    }
}
?>
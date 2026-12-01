<?php
namespace src\app\view\admin;

use src\app\view\Page;

class AdminUserEdit extends Page{
    public function render():string{
        return $this->template->render('admin/user_edit.html.twig',['data' => $this->data]);
    }
}
?>
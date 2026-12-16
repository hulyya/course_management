<?php
namespace src\app\view\email;

use src\app\view\Page;

class ResetPassword extends Page{
    public function render():string{
        return $this->template->render('email/reset_password.html.twig',['data' => $this->data]);
    }
}
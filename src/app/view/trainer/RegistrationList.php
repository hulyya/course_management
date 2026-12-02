<?php
namespace src\app\view\trainer;

use src\app\view\Page;

class RegistrationList extends Page{
    public function render():string{
        return $this->template->render('trainer/registrations.html.twig',['data' => $this->data]);
    }
}
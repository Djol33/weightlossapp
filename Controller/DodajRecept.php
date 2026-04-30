<?php

namespace Controller;
use View\ViewAddRecpt;

class DodajRecept extends Controller
{
    public static function Exec()
    {
        $view = new ViewAddRecpt();
        $view->Show();
    }
}
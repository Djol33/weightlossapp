<?php

namespace Controller;
use View\ViewCreatDiet;
class AddDiet extends Controller
{
    public static function Exec()
    {
        $view = new ViewCreatDiet();
          $view->Show();
    }
}
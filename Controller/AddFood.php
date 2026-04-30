<?php

namespace Controller;
use View\ViewAddFood;
class AddFood extends Controller
{

    public static function Exec()
    {
        $view = new ViewAddFood();
        echo $view->Show();
    }
}
<?php

namespace Controller;
use View\ViewAllRecipe;
class AllRecipePage extends Controller
{
    public static function Exec()
    {
        $view = new ViewAllRecipe();
        echo $view->Show();
    }
}
<?php

namespace Controller;
use View\ViewHome;
use Controller\HomeCarousel;
use Controller\LastRecipes;
class Home extends Controller
{
    public static function Exec()
    {

        $view = new ViewHome(HomeCarousel::Exec(), LastRecipes::Exec());
        echo $view->Show();
    }

}
<?php

namespace Controller;
use View\ViewAdminMainCarouselGET;

use Controller\HomeCarousel;
class AdminMainCarouselGET extends Controller
{
    public static function Exec()
    {

        $view = new ViewAdminMainCarouselGET(HomeCarousel::Exec());
        echo $view->Show();
    }

}
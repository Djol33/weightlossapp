<?php

namespace Controller;
use Model\Manager;
use Model\ModelGetCarousel;
class HomeCarousel extends Controller
{
    public static function Exec()
    {
        $man = Manager::Instance();
        return $man->ExecuteOP(new ModelGetCarousel());
    }

}
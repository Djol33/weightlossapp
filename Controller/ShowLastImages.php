<?php

namespace Controller;
use Model\Manager;
use Model\ModelShowImages;
class ShowLastImages extends Controller
{

    public static function Exec()
    {
        $man = Manager::Instance();
        return $man->ExecuteOP(new ModelShowImages($_SESSION["id"]));


    }
}
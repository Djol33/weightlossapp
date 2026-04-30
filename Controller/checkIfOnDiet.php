<?php

namespace Controller;
use Model\Manager;
use Model\ModelCheckIfOnDiet;
class checkIfOnDiet extends Controller
{

    public static function Exec()
    {
        if(isset($_SESSION["id"])){
            $man = Manager::Instance();
            return $man->ExecuteOP(new ModelCheckIfOnDiet($_SESSION['id']));
        }

    }

}
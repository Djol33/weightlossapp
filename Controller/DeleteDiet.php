<?php

namespace Controller;
use Model\Manager;
use Model\ModelDeleteDiet;
class DeleteDiet extends Controller
{
    public static function Exec()
    {
        if(isset($_POST["id"])){
            $id = htmlspecialchars($_POST["id"]);

            $man = Manager::Instance();
            $man->ExecuteOP(new ModelDeleteDiet($id));
            header("Location: /");
        }

    }
}
<?php

namespace Controller;
use Model\Manager;
use Model\ModelDeleteDietField;
class DeleteDietField extends Controller
{
    public static function Exec()
    {
        if(isset($_POST["field_id"]) && isset($_POST["type"]) && isset($_POST["diet_id"])){
            extract($_POST);
            $field_id = htmlspecialchars($field_id);
            $type = htmlspecialchars($type);
            $diet_id = htmlspecialchars($diet_id);
            $type = " diet_".$type;
            echo $type;

            $man = Manager::Instance();
            if($man->ExecuteOP(new ModelDeleteDietField($diet_id, $field_id, $type))){

                header("Location: ".$_SERVER["HTTP_REFERER"]);
            }else{
                header("Location: last");
            }

        }
    }

}
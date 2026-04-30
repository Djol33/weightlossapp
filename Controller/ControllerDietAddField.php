<?php

namespace Controller;
use Model\ModelDietAddField;
use Model\Manager;
class ControllerDietAddField extends Controller
{
    public static function Exec()
    {
        if(checkIfSetPost('id_dijeta', 'type','text')){
            extract($_POST);
            $id_dijeta = htmlspecialchars($id_dijeta);
            $type=htmlspecialchars($type);
            $text = htmlspecialchars($text);
            $man = Manager::Instance();
            if($man->ExecuteOP(new ModelDietAddField($id_dijeta,$type,$text))){
                header("Location: ".$_SERVER["HTTP_REFERER"]);
            }
            else{
                header("Location: /");
            }

        }
    }
}
<?php

namespace Controller;

require_once 'GeneralFunctions\checkIsSet.php';
use Model\Manager;
use Model\ModelStartDiet;
class StartDiet extends Controller
{
    public static function Exec()
    {
        if(checkIfSetPost('id_dijeta')){
            $man = Manager::Instance();
            if($man->ExecuteOP(new ModelStartDiet($_POST['id_dijeta'], $_SESSION['id']))){
                header("Location: ".$_SERVER["HTTP_REFERER"]);
            }
            else{

            }
        }
    }

}
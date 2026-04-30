<?php

namespace Controller;
use Model\Manager;
use Model\ModelAdminMainCarouselAdd;

require_once "GeneralFunctions\\checkIsSet.php";
class AdminMainCarouselPOST extends Controller
{
    private static $alowedTypeOfFiles = ["image/png", "image/jpeg", "image/jpg"];
    public static function Exec()
    {

        if(checkIfSetPost("href") && isset($_FILES["slika"])){
            extract($_POST);
            $man = Manager::Instance();

            $loc = "View/public/images/index/".time(). $_FILES["slika"]["name"];
            if($man->ExecuteOP(new ModelAdminMainCarouselAdd($loc, $href, NULL))){
                move_uploaded_file($_FILES["slika"]["tmp_name"],  $loc);
                header("Location: ".$_SERVER["HTTP_REFERER"]);
            }


        }

    }

}
<?php

namespace Controller;
use Model\Manager;
use Model\ModelCheckRecepieOwnership;
use Model\ModelUpdateImage;
class UpdateRecipieImage extends Controller
{
    public static function Exec()
    {
        if(checkIfSetPost("id_recept")){
            $id_recept = htmlspecialchars($_POST["id_recept"]);
            $man = Manager::Instance();
            if(isset($_SESSION["id"]) && ($_SESSION["rolename"]==2 || $man->ExecuteOP(new ModelCheckRecepieOwnership()))){

                if(isset($_FILES["banner"])){
                    $oldname = str_split($_FILES["banner"]['name']);
                    $name="";
                    foreach($oldname as $letter){
                        $notallowed=["/", "\\",  " ", "<", ">", "~"];
                        if(in_array($letter, $notallowed)) continue;
                        $name.=$letter;
                    }


                    $loc = "View/public/images/large_image/".time().$name;
                    if(!move_uploaded_file($_FILES["banner"]["tmp_name"], $loc)){
                        $loc=NULL;
                    }
                    if($man->ExecuteOP(new ModelUpdateImage($id_recept, $loc ))){
                        header("Location: ".$_SERVER["HTTP_REFERER"]);
                    }else{
                        header("Location: ".$_SERVER["HTTP_REFERER"]);
                    }


                }else{
                    if($man->ExecuteOP(new ModelUpdateImage($id_recept ))){
                        header("Location: ".$_SERVER["HTTP_REFERER"]);
                    }
                }
            }

        }
   }
}
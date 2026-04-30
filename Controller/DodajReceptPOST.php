<?php

namespace Controller;
use Model\Manager;
use Model\ModelAddRecepie;
use Model\ModelRecepieFoodAdd;
use Model\ModelInsertRecepieImage;
require_once 'GeneralFunctions\checkIsSet.php';

class DodajReceptPOST extends Controller
{
    public static function Exec()
    {
        if(checkIfSetPost("recipe_name","recipe_description")){
            extract($_POST);
            $man = Manager::Instance();
            $loc = NULL;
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

            }
            $recipe_name = htmlspecialchars($_POST["recipe_name"]);
            $recipe_description = htmlspecialchars($_POST["recipe_description"]);

            $obj = new ModelAddRecepie($recipe_name, $_SESSION["id"], $recipe_description, $loc);

            if($res = $man->ExecuteOP($obj)){

                for($i = 0; $i<count($ingredients); $i++){

                    if(!$man->ExecuteOP(

    new ModelRecepieFoodAdd($ingredients[$i],$quantities[$i],$res))) throw new \PDOException();
                }
            }else{
                header("Location: /");
            }

        }
    }

}
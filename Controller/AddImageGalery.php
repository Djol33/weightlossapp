<?php

namespace Controller;
use Model\Manager;
use Model\ModelAddImage;

class AddImageGalery extends Controller
{

    private static $alowedTypeOfFiles = ["image/png", "image/jpeg", "image/jpg"];

    public static function Exec()
    {
        $newName = "";
        echo "<pre>";
        var_dump($_FILES);
        echo "</pre>";
        for ($i = 0; $i < count($_FILES["images"]["name"]); $i++) {

            $count = count($_FILES["images"]["name"]);
            for ($i = 0; $i < $count; $i++) {
                if ($_FILES["images"]["error"][$i] === 0 && in_array($_FILES["images"]["type"][$i], AddImageGalery::$alowedTypeOfFiles)) {


                    for ($x = 0; $x < strlen($_FILES["images"]["name"][$i]); $x++) {
                        $character = substr($_FILES["images"]["name"][$i], $x, 1);
                        if ($character !== "\n" && $character !== "\t" && $character !== " " && $character !== "(" && $character !== ")" && $character !== ".") {
                            $newName .= $character;
                        } else {
                            continue;
                        }
                    }
                    $man = Manager::Instance();
                    $loc ="View/public/images/galery/". uniqid().$newName.$_FILES["images"]["name"][$i];
                    if($man->ExecuteOP(new ModelAddImage($_SESSION["id"], $loc))){
                        move_uploaded_file($_FILES["images"]["tmp_name"][$i], $loc);
                    }
                    else throw new \Exception();


                }

            }
        }

    header("Location: ".$_SERVER["HTTP_REFERER"]);

    }
}
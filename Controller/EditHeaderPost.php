<?php

namespace Controller;
use Model\Manager;
use Model\ModelAdminUpdateHeader;
class EditHeaderPost extends Controller
{
    public static function Exec()
    {
        if(checkIfSetPost("title","href_link", "parend_id",
            "logged","role","survey_id")) {

            extract($_POST);
            $man = Manager::Instance();
            if($man->ExecuteOP(new ModelAdminUpdateHeader($title, $href_link, $parend_id, $logged, $role,$survey_id))){
                header("Location: ".$_SERVER["HTTP_REFERER"]);
            }
        }
    }
}
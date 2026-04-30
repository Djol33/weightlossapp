<?php

namespace Controller;
use Model\Manager;
use Model\ModelAdminAddHeader;
class AdminInsertRowHeader extends Controller
{
    public static function Exec()
    {
        if(checkIfSetPost("title","href_link", "parent_id",
        "logged","role")){
            extract($_POST);
            $man = Manager::Instance()
            ;
            $man->ExecuteOP(new ModelAdminAddHeader($title, $href_link, $parent_id, $logged, $role));
            header("Location: ".$_SERVER['HTTP_REFERER']);
        }
    }

}
<?php

namespace Controller;
use Model\Manager;
use Model\ModelAdminDietList;
use View\ViewAdminDietList;
class AdminDietList extends Controller
{
    public static function Exec()
    {
        $man = Manager::Instance();
        if($res = $man->ExecuteOP(new ModelAdminDietList())){
            $view=new ViewAdminDietList($res);
            echo $view->Show();
        }
    }
}
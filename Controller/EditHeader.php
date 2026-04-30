<?php

namespace Controller;
use View\ViewEditRowHeader;
use Model\Manager;
use Model\ModelSingleRowHeader;
use Model\ModelHeaderParent;
class EditHeader extends Controller
{

    public static function Exec()
    {
        if(isset($_GET["id"])){
            $id = intval($_GET["id"]);
            $man = Manager::Instance();
            if(
                ($res1 = $man->ExecuteOP(new ModelSingleRowHeader($id))) &&
                ($res2 = $man->ExecuteOP(new ModelHeaderParent()))
            )
            {
                $view = new ViewEditRowHeader($res1, $res2);
                echo $view->Show();
            }


        }

    }
}
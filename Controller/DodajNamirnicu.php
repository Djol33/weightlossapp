<?php

namespace Controller;
use Model\Manager;
use Model\ModelDodajNamirnicu;
class DodajNamirnicu extends Controller
{
    public static function Exec()
    {
        // TODO: Implement Exec() method.
        if(checkIfSetPost('naziv', 'proteini', 'ugljeni_hidrati','masti')){
            $man = Manager::Instance();
            extract($_POST);
            if($man->ExecuteOP(new ModelDodajNamirnicu($naziv, $proteini, $ugljeni_hidrati, $masti))){
                header("Location: ".$_SERVER["HTTP_REFERER"]);
            }
        }
    }
}
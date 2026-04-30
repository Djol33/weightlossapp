<?php

namespace Model;

class ModelHeader extends Operation
{

    public function __construct()
    {
        parent::__construct();
    }
    public function Execute()
    {
        $sql = 'SELECT * FROM header';


        $stmt = $this->db->prepare($sql);
        if($stmt->execute()){
            $array = [];
            $rows = $stmt->fetchAll();

            foreach ($rows as $row) {

                if($row["parent_id"]===NULL){
                    if($row["logged"] == NULL){

                    }else if( !isset($_SESSION["id"]) && $row["logged"] == 1){
                        continue;
                    }else if(isset ($_SESSION["id"]) && $row["logged"]==2){
                        continue;
                    }
                    if($row["role"] == NULL){

                    }else if(isset($_SESSION["rolename"]) &&  $row["role"] <= $_SESSION["rolename"]){

                    }
                    else {
                        continue;
                    }
                    $array[$row["id"]][] = ["title" => $row["title"], "href" => $row["href_link"]];

                    /*  if(isset($_SESSION["id"])){
                          continue;
                      }
                      else {

                      }*/
                }
                else{
                    if($row["logged"] == NULL){

                    }else if( !isset($_SESSION["id"]) && $row["logged"] == 1){
                        continue;
                    }else if(isset ($_SESSION["id"]) && $row["logged"]==2){
                        continue;
                    }
                    if($row["role"] == NULL){

                    }else if(isset($_SESSION["rolename"]) &&  $row["role"] <= $_SESSION["rolename"]){

                    }
                    else {
                        continue;
                    }
                    $array['child'.$row["parent_id"]][] =   ["title" =>$row["title"], "href"=>$row["href_link"]];
                }

            }

            return $array;

        }
        else{
            echo "error";
        }
        return 0;
    }
}
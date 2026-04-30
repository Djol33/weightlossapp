<?php

namespace Model;

class ModelAdminRemoveHeader extends Operation
{

    private $header_ids;
    public function __construct($header_ids){
        parent::__construct();
        $this->header_ids=$header_ids;
    }


    public function Execute()
    {

            foreach($this->header_ids  as $row){

                $sql = "DELETE FROM header WHERE id = ?";

                    if($stmt=$this->db->prepare($sql)){
                        $stmt->bindParam(1, $row);
                        if($stmt->execute()){
                            continue;
                        }
                        return false;

                    }
            }

            return true;

    }
}
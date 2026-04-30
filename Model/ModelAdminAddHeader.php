<?php

namespace Model;

class ModelAdminAddHeader extends Operation
{
    private $title;
    private $href_link;
    private $parent_id;
    private $logged;
    private $role;

    public function __construct($title, $href_link, $parent_id, $logged, $role) {
        parent::__construct();
        $this->title=$title;
        $this->href_link = $href_link;
        if($parent_id != 0){
            $this->parent_id=  $parent_id;
        }else{
            $this->parent_id=NULL;
        }

        if(strlen($logged) && $logged!="0"){
            $this->logged=$logged;}
        else{
            $this->logged=NULL;
        }
        if(strlen($role) && $role!="0"){
            $this->role=$role;
        }
        else{
            $this->role=NULL;
        }
    }
    public function Execute()
    {
        $sql = "INSERT INTO header (title, href_link, parent_id, logged, role) VALUES (?, ?, ?, ?, ?)";
        if($stmt= $this->db->prepare($sql)){
            $stmt->bindParam(1, $this->title );
            $stmt->bindParam(2, $this->href_link );
            $stmt->bindParam(3, $this->parent_id );
            $stmt->bindParam(4, $this->logged );
            $stmt->bindParam(5, $this->role );
            return $stmt->execute();
        }
        return false;
    }
}
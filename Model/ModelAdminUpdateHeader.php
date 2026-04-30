<?php

namespace Model;

class ModelAdminUpdateHeader extends Operation
{
    private $title;
    private $href_link;
    private $parent_id;
    private $logged;
    private $role;
    private $survey_id;

    public function __construct($title, $href_link, $parent_id, $logged, $role, $survey_id) {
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
        $this->survey_id=$survey_id;
    }
    public function Execute()
    {
        $sql = "UPDATE header SET title=?, href_link=?, parent_id=?, logged=?, role=? WHERE id = ?";
        if($stmt= $this->db->prepare($sql)){
            $stmt->bindParam(1, $this->title );
            $stmt->bindParam(2, $this->href_link );
            $stmt->bindParam(3, $this->parent_id );
            $stmt->bindParam(4, $this->logged );
            $stmt->bindParam(5, $this->role );
            $stmt->bindParam(6, $this->survey_id );
            return $stmt->execute();
        }
        return false;
    }

}
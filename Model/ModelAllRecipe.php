<?php

namespace Model;

class ModelAllRecipe extends Operation
{
    private $order_by;
    private $keyword;
    private $page;

    public function __construct($keyword,$order_by ,$page )
    {
        parent::__construct();

        $this->keyword = '%' . $keyword . '%';
        if($order_by==1){
            $this->order_by="created_at DESC";
        }else if($order_by==2){
            $this->order_by="created_at ASC";
        }
        else if(($order_by==3)){
            $this->order_by="name ASC";
        }
        else if($order_by == 4){
            $this->order_by="name DESC";
        }else{
            $this->order_by = NULL;
        }
    $this->page=$page;
    }
    public function Execute()
    {

        $sql = "SELECT * FROM recept WHERE (name LIKE ? OR description  LIKE ? ) AND is_active=1 ";
        if ($this->order_by) {
            $sql .= " ORDER BY " . $this->order_by;
        }
        $sql.= " LIMIT 20 OFFSET ". (($this->page-1) * 20 ?  ($this->page - 1 ) * 20 :0 );
        if($stmt = $this->db->prepare($sql)){
            $stmt->bindParam(1, $this->keyword);
            $stmt->bindParam(2, $this->keyword);
            $rows = NULL;
            if($stmt->execute()){
                $res = $stmt->fetchAll();
                $sql = "SELECT * FROM recept WHERE (name LIKE ? OR description  LIKE ?)  AND is_active=1";
                 
                if($stmt = $this->db->prepare($sql)){
                    $stmt->bindParam(1, $this->keyword);
                    $stmt->bindParam(2, $this->keyword);
                    if($stmt->execute()){
                        $rows = $stmt->rowCount();
                    }
                }
                //$res = array_reverse($res);
                return [ 'rec'=>$res, "rows"=> ceil($rows/20) ];
            }
        }
        return false;
    }

}
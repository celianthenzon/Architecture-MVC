<?php

require_once 'Model.php';

class Billet extends Model {
    
   
      @return 
    public function getBillets() {
       
        $stmt = $this->db->query("SELECT * FROM mydb_billet ORDER BY BL_DATE DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

        @param int 
        @return array|false 
     
    public function getBillet($id) {
        $stmt = $this->db->prepare("SELECT * FROM mydb_billet WHERE BL_ID = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
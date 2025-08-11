<?php

class AssetoModel extends CI_Model{



    public function checkLogin($username,$password){

        $this->db->where('username',$username);
        $this->db->where('password',$password);
        $query = $this->db->get('assetlogin_vtu')->row();

        if($query){

            return $query;
        }
        else{
            return false;
        }

    }

}

?>
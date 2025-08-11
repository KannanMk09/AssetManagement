<?php


class StarterModel extends CI_Model{

    public function checkOldAsset($data){

        $this->db->where('oldAsset',$data['oldAsset']);
        $query = $this->db->get('stock_multitech')->row();

        if($query){
            return $query;
        }
        else{
            return false;
        }

    }

    public function checkTotalAsset(){

        $this->db->select('*');
        $this->db->from('stock_multitech');
        $this->db->order_by('totalAsset','desc');
        $this->db->limit(1);
        $query = $this->db->get()->row();

        if($query){
            return $query;
        }
        else{
            return false;
        }

    }

    public function checkCatRef($data){

        $this->db->select('*');
        $this->db->from('stock_multitech');
        $this->db->where('catPrefix',$data['catPrefix']);
        $this->db->order_by('catRef','desc');
        $this->db->limit(1);
        $query = $this->db->get()->row();

        if($query){
            return $query;
        }
        else{
            return false;
        }

    }

    public function checkProRef($data){

        $this->db->select('*');
        $this->db->from('stock_multitech');
        $this->db->where('productName',$data['productName']);
        $this->db->order_by('proRef','desc');
        $this->db->limit(1);
        $query = $this->db->get()->row();

        if($query){
            return $query;
        }
        else{
            return false;
        }

    }

    public function checkFindRef(){

        $this->db->select('*');
        $this->db->from('stock_multitech');
        $this->db->order_by('assetFinderid','desc');
        $this->db->limit(1);
        $query = $this->db->get()->row();

        if($query){
            return $query;
        }
        else{
            return false;
        }

    }

    public function insertData($data,$defaultId){

        if($data['catPrefix'] == 'ASOT'){

            $array = array(
                'product_id' => $data['catPrefix'],
                'product' => $data['productName'],
                'productUnits' => 'NULL',
                'subcategory_id' => $defaultId
            );

            $this->db->insert('product_vtu',$array);

        }

        // $this->db->where('AssetNo',$data['oldAsset']);
        // $getStatus = $this->db->get('old_stock_multitech')->row();

        // $this->db->where('AssetId',$data['oldAsset']);
        // $getresult = $this->db->get('current_stock_multitech')->row();


        // $this->db->where('AssetNo',$data['oldAsset']);
        // $getitemlist = $this->db->get('itemlist_vtu')->row();

        // $queryText = 'SELECT * FROM `itemlist_vtu` WHERE `AssetNo` LIKE "'.trim($data['oldAsset']).'%"';

        // $query = $this->db->query($queryText)->result_array();


        // Old Asset Fully Loaded Asset
        // OldAssetByAdmin
        // if($getStatus){

        //     $data['id'] = $getStatus->id;
        //     $data['ItemCode'] = $getStatus->ItemCode;
        //     $data['ItemName'] = $getStatus->ItemName;
        //     $data['ItemType'] = $getStatus->ItemType;
        //     $data['AssetNo'] = $getStatus->AssetNo;
        //     $data['OldRoom'] = $getStatus->RoomNo;
        //     $data['OldBlock'] = $getStatus->BlockNo;
        //     $data['assetMatchStatus'] = 'Identified Asset';

        //     $data['assetMatchTable'] = 'OldAssetByAdmin';

        //     $array = array(
        //         'assetMatchStatus' => 'Asset Matched'
        //     );

        //     $this->db->where('AssetNo',$data['oldAsset']);
        //     $result = $this->db->update('old_stock_multitech',$array);

        //     $this->db->insert('stock_multitech',$data);
        //     return $this->db->insert_id();

        // }
        //Current Asset 
        //OldAssetByCurrent
        // else if($getresult){

        //     $data['id'] = $getresult->id;
        //     $data['ItemCode'] = $getresult->itemCode;
        //     $data['ItemName'] = $getresult->productName;
        //     $data['AssetNo'] = $getresult->Asset_No;
        //     $data['OldRoom'] = $getresult->room;
        //     $data['OldBlock'] = $getresult->location;
        //     $data['assetMatchStatus'] = 'Identified Asset';

        //     $data['assetMatchTable'] = 'OldAssetByCurrent';

        //     $array = array(
        //         'assetMatchStatus' => 'Asset Matched'
        //     );

        //     $this->db->where('AssetId',$data['oldAsset']);
        //     $result = $this->db->update('current_stock_multitech',$array);

        //     $this->db->insert('stock_multitech',$data);
        //     return $this->db->insert_id();

        // }
        //OldAssetByMaster
        // else if($query){

        //   if(count($query) > 1){

        //     $getId = array();

        //     for($i=0;$i<count($query);$i++){
        //         array_push($getId,$query[$i]['id']);
        //     }


        //     $data['id'] = implode(",",$getId);

        //     $data['assetMatchStatus'] = 'Identified Asset';

        //     $data['assetMatchTable'] = 'OldAssetByMaster';

        //     $array = array(
        //         'matchedId' => $data['assetFinder'],
        //         'assetMatchStatus' => 'Partially Matched'
        //     );

        //     $this->db->where('AssetNo',$data['oldAsset']);
        //     $result = $this->db->update('itemlist_vtu',$array);

        //     $this->db->insert('stock_multitech',$data);
        //     return $this->db->insert_id();
            
            

        //   }
        //   else{

        //     $data['id'] = $getitemlist->id;
        //     $data['ItemCode'] = $getitemlist->ItemCode;
        //     $data['ItemName'] = $getitemlist->ItemName;
        //     $data['ItemType'] = $getitemlist->ItemType;
        //     $data['AssetNo'] = $getitemlist->AssetNo;
        //     $data['assetMatchStatus'] = 'Identified Asset';

        //     $data['assetMatchTable'] = 'OldAssetByMaster';

        //     $array = array(
        //         'matchedId' => $data['assetFinder'],
        //         'assetMatchStatus' => 'Asset Matched'
        //     );

        //     $this->db->where('AssetNo',$data['oldAsset']);
        //     $result = $this->db->update('itemlist_vtu',$array);

        //     $this->db->insert('stock_multitech',$data);
        //     return $this->db->insert_id();

        //   }

        // }
        // else{

            $data['id'] = 'Nil';
            $data['assetMatchStatus'] = 'UnIdentified Asset';

            $this->db->insert('stock_multitech',$data);
            return $this->db->insert_id();

        // }

        

    }


    public function get_Total(){


        $query = $this->db->select('COUNT(*) as total')->get('stock_multitech');


        $result = $query->row();


        if($result){

            return $result->total;

        }


        return 0;

    }


    public function get_records($start,$length,$order_by,$sort){


        if($order_by != null){

            $this->db->order_by($order_by,$sort);

        }

        $this->db->where('department','CSE');
      

        return $this->db->limit($length,$start)->get('stock_multitech')->result();


    }


}



?>
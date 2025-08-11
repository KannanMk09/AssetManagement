<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

use Dompdf\Dompdf;

use Dompdf\Options;

class Starters extends CI_Controller{

    public function __construct(){

        parent::__construct();
        
        $this->load->helper('url');

        $this->load->library('session');

        $this->load->database();

        $this->load->model('StarterModel');

        $this->load->library('form_validation');
    }

    public function index(){

        if($this->session->has_userdata('username') && $this->session->has_userdata('password')){

            $this->load->view('starters/dashboard');

        }
        else{

            redirect('http://localhost/asseto/');

        }

        
    }

    public function Stock(){

         if($this->session->has_userdata('username') && $this->session->has_userdata('password')){
            
            $this->load->view('starters/assetEntry');

        }
        else{

            redirect('http://localhost/asseto/');

        }
       
    }


    // Department Entry
    public function departmentEntry(){

        $data['category'] = empty($this->input->post('category')) ? 'Other' : $this->input->post('category'); //Possible to come Empty

        $data['subcategory'] = empty($this->input->post('subcategory')) ? 'Other Sub' : $this->input->post('subcategory'); //Possible to come Empty

        $data['catPrefix'] = empty($this->input->post('productdescid')) ? 'ASOT' : $this->input->post('productdescid'); //Possible to come Empty

        $data['productName'] = $this->input->post('productName');

        $data['assetType'] = $this->input->post('productType');

        $data['oldAsset'] = strtoupper($this->input->post('oldAsset'));

        $data['brandName'] = $this->input->post('brandName');

        $data['unit'] = $this->input->post('units');

        $data['size'] = $this->input->post('size');

        $data['assetDescription'] = $this->input->post('assetDesc');

        $data['currentStatus'] = $this->input->post('assetStatus');

        $data['dop'] = $this->input->post('poDate');

        $data['comments'] = $this->input->post('comments');

        $data['block'] = $this->input->post('block');

        $data['room'] = $this->input->post('room');

        $data['department'] = $this->input->post('department');

        $data['gCode'] = $this->input->post('itemCode');

        //Default Values

        $data['allocatedStatus'] = "Allocated";

        $data['allocatorName']  = $this->session->userdata('username');

        date_default_timezone_set('Asia/Kolkata');

        $regon = date("F j, Y, g:i a"); 

        $data['allocatedTime'] = $regon;

        $defaultId = 56;

        // Check the Old Asset Id If already Exits it will return else part
        if($check = $this->StarterModel->checkOldAsset($data)){

            $this->output

            ->set_content_type('application/json')

            ->set_output(json_encode(['status' => 'Already']));
        }
        else{ //Old Asset Part
            
            //check total asset value if start from 1000 or enything else
            if($user = $this->StarterModel->checkTotalAsset()){

                $data['totalAsset'] = intval($user->totalAsset) + 1;

                //check category reference value start from 100 or anything else
                if($cat = $this->StarterModel->checkCatRef($data)){

                    $data['catRef'] = intval($cat->catRef) + 1;

                    $data['catId'] = $data['catPrefix'] .'-'. $data['catRef'];

                }
                else{

                    $data['catRef'] = 100;

                    $data['catId'] = $data['catPrefix'] .'-'. $data['catRef'];

                }

                //check product reference value start from 100 or anything else
                if($pro = $this->StarterModel->checkProRef($data)){

                    $data['proRef'] = intval($pro->proRef) + 1;

                    $data['proId'] = $data['productName'] .'-'.$data['proRef'];

                }
                else{

                    $data['proRef'] = 100;

                    $data['proId'] = $data['productName'] .'-'.$data['proRef'];

                }

                //check assetFinder ID value start from 100 or anything else
                $finder = $this->StarterModel->checkFindRef();

                $data['assetFinderid'] = intval($finder->assetFinderid) + 1;

                $data['assetSuffix'] = strtoupper('VTU'.'/'.$data['block'].'/'.$data['room'].'/'.$data['dop'].'/'.'Nil'.'/'.$data['department']);

                $data['assetFinder'] = $data['assetSuffix'] .'-'. $data['assetFinderid'];


                if($insert = $this->StarterModel->insertData($data,$defaultId)){

                    $this->output

                    ->set_content_type('application/json')

                    ->set_output(json_encode(['status' =>'success']));


                }
                else{

                    $this->output

                    ->set_content_type('application/json')

                    ->set_output(json_encode(['status' =>'error']));

                }

               

            }
            else{

                $data['totalAsset'] = 1000;

                $data['catRef'] = 100;

                $data['catId'] = $data['catPrefix'] .'-'. $data['catRef'];

                $data['proRef'] = 100;

                $data['proId'] = $data['productName'] .'-'.$data['proRef'];

                $data['assetFinderid'] = 100;

                $data['assetSuffix'] = strtoupper('VTU'.'/'.$data['block'].'/'.$data['room'].'/'.$data['dop'].'/'.'Nil'.'/'.$data['department']);

                $data['assetFinder'] = $data['assetSuffix'] .'-'. $data['assetFinderid'];


                if($insert = $this->StarterModel->insertData($data,$defaultId)){

                    $this->output

                    ->set_content_type('application/json')

                    ->set_output(json_encode(['status' =>'success']));

                }
                else{

                    $this->output

                    ->set_content_type('application/json')

                    ->set_output(json_encode(['status' =>'error']));

                }

            }



        }

        
    }


    // Retreive the Data from Vendor tables
    public function record_data(){

            $draw = $this->input->get('draw');

    
            $start = $this->input->get('start');


            $length = $this->input->get('length');



            $order = $this->input->get('order');



            $col = 0;

    
            $sort = null;



            if(!empty($order)){

    

                foreach($order as $o){

    

                    $col = $o['column'];

    

                    $sort = $o['dir'];

    

                }

    

            }

    
            $order_by = null;

    
            $column_valid = [


                "stock",

                "assetFinder",

                "productName",

                "brandName",

                "assetType",

                "unit",

                "size",

                "gCode",

                "dop",

                "block",

                "room",

                "department",

                "oldAsset",

                "ItemCode",

                "ItemName",

                "ItemType",

                "OldRoom",

                "OldBlock",

                "allocatedTime"
    

            ];

    
            if(isset($column_valid[$col])){

                $order_by = $column_valid[$col];


            }

    

            $total_records = $this->StarterModel->get_Total();

    
            $records = $this->StarterModel->get_records($start,$length,$order_by,$sort);

    


            $data = array();

    

            foreach($records as $record){


                $data[] = array(

                    $record->stock,

                    $record->assetFinder,

                    $record->productName,

                    $record->brandName,

                    $record->assetType,

                    $record->unit,

                    $record->size,

                    $record->gCode,

                    $record->dop,

                    $record->block,

                    $record->room,

                    $record->department,

                    empty($record->oldAsset) ? 'NULL' : $record->oldAsset,

                    empty($record->ItemCode) ? 'NULL' : $record->ItemCode,

                    empty($record->ItemName) ? 'NULL' : $record->ItemName,

                    empty($record->ItemType) ? 'NULL' : $record->ItemType,

                    empty($record->OldRoom) ? 'NULL' : $record->OldRoom,

                    empty($record->OldBlock) ? 'NULL' : $record->OldBlock,

                    $record->allocatedTime

    

                );

    

            }

    


            $output = array(

    

                "draw"=>$draw,

    

                "recordsTable"=>$total_records,

    

                "recordsFiltered"=>$total_records,

    

                "data"=>$data

    

            );

    

        echo json_encode($output);

    
        exit();

    }

    
    public function throughpurchase(){
        $this->load->view('starters/thPurchase');
    }

  
    
}


?>
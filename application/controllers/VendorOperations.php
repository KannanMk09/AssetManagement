
<?php

use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

use Dompdf\Dompdf;

use Dompdf\Options;

// Vendor Operations For Dragers


class VendorOperations extends CI_Controller {


    public function __construct(){
        
        parent::__construct();

        $this->load->helper('url');

        $this->load->library('session');

        $this->load->database();

        $this->load->model('VendorModel');

        $this->load->library('form_validation');

    }


    // Add vendor Details in the Database
    public function addVendor(){

        // Get all the Inputs From the User

        $data['name'] = strtolower($this->input->post('vendorName'));

        $data['company'] = strtolower($this->input->post('vendorCompany'));

        $data['mobile'] = $this->input->post('vendorMobile');

        $data['email'] = $this->input->post('vendorEmail');

        $data['state'] = $this->input->post('vendorState');

        $data['city'] = $this->input->post('vendorCity');

        $data['address'] = $this->input->post('vendorAddress');

        // $data['dateOfPurchase'] = $this->input->post('dateOfPurchase');

        $data['gstIn'] = $this->input->post('gstValue');

        $this->form_validation->set_rules('vendorName','Vendor Name','required');

        $this->form_validation->set_rules('vendorCompany','Company Name','required');

        $this->form_validation->set_rules('vendorMobile','Mobile','required');

        $this->form_validation->set_rules('vendorEmail','Email','required');

        $this->form_validation->set_rules('vendorState','State','required');

        $this->form_validation->set_rules('vendorCity','City','required');

        $this->form_validation->set_rules('vendorAddress','Address','required');

        // $this->form_validation->set_rules('dateOfPurchase','Date of Agreement','required');

        $this->form_validation->set_rules('gstValue','GST IN','required');

        if($this->form_validation->run() == FALSE){

            $error = array(

                'vendorName' => form_error('vendorName'),

                'vendorCompany' => form_error('vendorCompany'),

                'vendorMobile' => form_error('vendorMobile'),

                'vendorEmail' => form_error('vendorEmail'),

                'vendorState' => form_error('vendorState'),

                'vendorCity' => form_error('vendorCity'),

                'vendorAddress' => form_error('vendorAddress'),

                // 'dateOfPurchase' => form_error('dateOfPurchase'),

                'gstIn' => form_error('gstValue')
            );

            $this->output

                ->set_content_type('application/json')

                ->set_output(json_encode(['status'=>'error','error'=>$error]));
        }
        else{

            if($user = $this->VendorModel->checkVendor($data)){

                $this->output

                ->set_content_type('application/json')

                ->set_output(json_encode(['status'=>'manual']));

            }
            else{

                if($user = $this->VendorModel->accessVendor($data)){

                    $getId = intval($user->vendor_id) + 1;

                    $data['vendor_id'] = $getId;

                    $data['vendor_ref'] = 'VEN' . $getId;

                    $insert = $this->VendorModel->insertVendor($data);

                    $this->output

                    ->set_content_type('application/json')
        
                    ->set_output(json_encode(['status'=>'success']));
                }
                else{

                    $assetid = 'VEN';

                    $data['vendor_id'] = '101';

                    $data['vendor_ref'] = $assetid . '101';

                    $insert = $this->VendorModel->insertVendor($data);

                    $this->output

                    ->set_content_type('application/json')
        
                    ->set_output(json_encode(['status'=>'success']));
                }
  

            }
            
        }


    }

    // Add city dropdown procedure
    public function dropCity(){

        $AndraPradesh = array("Anantapur","Chittoor","East Godavari","Guntur","Kadapa","Krishna","Kurnool","Prakasam","Nellore","Srikakulam","Visakhapatnam","Vizianagaram","West Godavari");
        $ArunachalPradesh = array("Anjaw","Changlang","Dibang Valley","East Kameng","East Siang","Kra Daadi","Kurung Kumey","Lohit","Longding","Lower Dibang Valley","Lower Subansiri","Namsai","Papum Pare","Siang","Tawang","Tirap","Upper Siang","Upper Subansiri","West Kameng","West Siang","Itanagar");
        $Assam = array("Baksa","Barpeta","Biswanath","Bongaigaon","Cachar","Charaideo","Chirang","Darrang","Dhemaji","Dhubri","Dibrugarh","Goalpara","Golaghat","Hailakandi","Hojai","Jorhat","Kamrup Metropolitan","Kamrup (Rural)","Karbi Anglong","Karimganj","Kokrajhar","Lakhimpur","Majuli","Morigaon","Nagaon","Nalbari","Dima Hasao","Sivasagar","Sonitpur","South Salmara Mankachar","Tinsukia","Udalguri","West Karbi Anglong");
        $Bihar = array("Araria","Arwal","Aurangabad","Banka","Begusarai","Bhagalpur","Bhojpur","Buxar","Darbhanga","East Champaran","Gaya","Gopalganj","Jamui","Jehanabad","Kaimur","Katihar","Khagaria","Kishanganj","Lakhisarai","Madhepura","Madhubani","Munger","Muzaffarpur","Nalanda","Nawada","Patna","Purnia","Rohtas","Saharsa","Samastipur","Saran","Sheikhpura","Sheohar","Sitamarhi","Siwan","Supaul","Vaishali","West Champaran");
        $Chhattisgarh = array("Balod","Baloda Bazar","Balrampur","Bastar","Bemetara","Bijapur","Bilaspur","Dantewada","Dhamtari","Durg","Gariaband","Janjgir Champa","Jashpur","Kabirdham","Kanker","Kondagaon","Korba","Koriya","Mahasamund","Mungeli","Narayanpur","Raigarh","Raipur","Rajnandgaon","Sukma","Surajpur","Surguja");
        $Goa = array("North Goa","South Goa");
        $Gujarat = array("Ahmedabad","Amreli","Anand","Aravalli","Banaskantha","Bharuch","Bhavnagar","Botad","Chhota Udaipur","Dahod","Dang","Devbhoomi Dwarka","Gandhinagar","Gir Somnath","Jamnagar","Junagadh","Kheda","Kutch","Mahisagar","Mehsana","Morbi","Narmada","Navsari","Panchmahal","Patan","Porbandar","Rajkot","Sabarkantha","Surat","Surendranagar","Tapi","Vadodara","Valsad");
        $Haryana = array("Ambala","Bhiwani","Charkhi Dadri","Faridabad","Fatehabad","Gurugram","Hisar","Jhajjar","Jind","Kaithal","Karnal","Kurukshetra","Mahendragarh","Mewat","Palwal","Panchkula","Panipat","Rewari","Rohtak","Sirsa","Sonipat","Yamunanagar");
        $HimachalPradesh = array("Bilaspur","Chamba","Hamirpur","Kangra","Kinnaur","Kullu","Lahaul Spiti","Mandi","Shimla","Sirmaur","Solan","Una");
        $JammuKashmir = array("Anantnag","Bandipora","Baramulla","Budgam","Doda","Ganderbal","Jammu","Kargil","Kathua","Kishtwar","Kulgam","Kupwara","Leh","Poonch","Pulwama","Rajouri","Ramban","Reasi","Samba","Shopian","Srinagar","Udhampur");
        $Jharkhand = array("Bokaro","Chatra","Deoghar","Dhanbad","Dumka","East Singhbhum","Garhwa","Giridih","Godda","Gumla","Hazaribagh","Jamtara","Khunti","Koderma","Latehar","Lohardaga","Pakur","Palamu","Ramgarh","Ranchi","Sahebganj","Seraikela Kharsawan","Simdega","West Singhbhum");
        $Karnataka = array("Bagalkot","Bangalore Rural","Bangalore Urban","Belgaum","Bellary","Bidar","Vijayapura","Chamarajanagar","Chikkaballapur","Chikkamagaluru","Chitradurga","Dakshina Kannada","Davanagere","Dharwad","Gadag","Gulbarga","Hassan","Haveri","Kodagu","Kolar","Koppal","Mandya","Mysore","Raichur","Ramanagara","Shimoga","Tumkur","Udupi","Uttara Kannada","Yadgir");
        $Kerala = array("Alappuzha","Ernakulam","Idukki","Kannur","Kasaragod","Kollam","Kottayam","Kozhikode","Malappuram","Palakkad","Pathanamthitta","Thiruvananthapuram","Thrissur","Wayanad");
        $MadhyaPradesh = array("Agar Malwa","Alirajpur","Anuppur","Ashoknagar","Balaghat","Barwani","Betul","Bhind","Bhopal","Burhanpur","Chhatarpur","Chhindwara","Damoh","Datia","Dewas","Dhar","Dindori","Guna","Gwalior","Harda","Hoshangabad","Indore","Jabalpur","Jhabua","Katni","Khandwa","Khargone","Mandla","Mandsaur","Morena","Narsinghpur","Neemuch","Panna","Raisen","Rajgarh","Ratlam","Rewa","Sagar","Satna",
        "Sehore","Seoni","Shahdol","Shajapur","Sheopur","Shivpuri","Sidhi","Singrauli","Tikamgarh","Ujjain","Umaria","Vidisha");
        $Maharashtra = array("Ahmednagar","Akola","Amravati","Aurangabad","Beed","Bhandara","Buldhana","Chandrapur","Dhule","Gadchiroli","Gondia","Hingoli","Jalgaon","Jalna","Kolhapur","Latur","Mumbai City","Mumbai Suburban","Nagpur","Nanded","Nandurbar","Nashik","Osmanabad","Palghar","Parbhani","Pune","Raigad","Ratnagiri","Sangli","Satara","Sindhudurg","Solapur","Thane","Wardha","Washim","Yavatmal");
        $Manipur = array("Bishnupur","Chandel","Churachandpur","Imphal East","Imphal West","Jiribam","Kakching","Kamjong","Kangpokpi","Noney","Pherzawl","Senapati","Tamenglong","Tengnoupal","Thoubal","Ukhrul");
        $Meghalaya = array("East Garo Hills","East Jaintia Hills","East Khasi Hills","North Garo Hills","Ri Bhoi","South Garo Hills","South West Garo Hills","South West Khasi Hills","West Garo Hills","West Jaintia Hills","West Khasi Hills");
        $Mizoram = array("Aizawl","Champhai","Kolasib","Lawngtlai","Lunglei","Mamit","Saiha","Serchhip","Aizawl","Champhai","Kolasib","Lawngtlai","Lunglei","Mamit","Saiha","Serchhip");
        $Nagaland = array("Dimapur","Kiphire","Kohima","Longleng","Mokokchung","Mon","Peren","Phek","Tuensang","Wokha","Zunheboto");
        $Odisha = array("Angul","Balangir","Balasore","Bargarh","Bhadrak","Boudh","Cuttack","Debagarh","Dhenkanal","Gajapati","Ganjam","Jagatsinghpur","Jajpur","Jharsuguda","Kalahandi","Kandhamal","Kendrapara","Kendujhar","Khordha","Koraput","Malkangiri","Mayurbhanj","Nabarangpur","Nayagarh","Nuapada","Puri","Rayagada","Sambalpur","Subarnapur","Sundergarh");
        $Punjab = array("Amritsar","Barnala","Bathinda","Faridkot","Fatehgarh Sahib","Fazilka","Firozpur","Gurdaspur","Hoshiarpur","Jalandhar","Kapurthala","Ludhiana","Mansa","Moga","Mohali","Muktsar","Pathankot","Patiala","Rupnagar","Sangrur","Shaheed Bhagat Singh Nagar","Tarn Taran");
        $Rajasthan = array("Ajmer","Alwar","Banswara","Baran","Barmer","Bharatpur","Bhilwara","Bikaner","Bundi","Chittorgarh","Churu","Dausa","Dholpur","Dungarpur","Ganganagar","Hanumangarh","Jaipur","Jaisalmer","Jalore","Jhalawar","Jhunjhunu","Jodhpur","Karauli","Kota","Nagaur","Pali","Pratapgarh","Rajsamand","Sawai Madhopur","Sikar","Sirohi","Tonk","Udaipur");
        $Sikkim = array("East Sikkim","North Sikkim","South Sikkim","West Sikkim");
        $TamilNadu = array("Ariyalur","Chennai","Coimbatore","Cuddalore","Dharmapuri","Dindigul","Erode","Kanchipuram","Kanyakumari","Karur","Krishnagiri","Madurai","Nagapattinam","Namakkal","Nilgiris","Perambalur","Pudukkottai","Ramanathapuram","Salem","Sivaganga","Thanjavur","Theni","Thoothukudi","Tiruchirappalli","Tirunelveli","Tiruppur","Tiruvallur","Tiruvannamalai","Tiruvarur","Vellore","Viluppuram","Virudhunagar");
        $Telangana = array("Adilabad","Bhadradri Kothagudem","Hyderabad","Jagtial","Jangaon","Jayashankar","Jogulamba","Kamareddy","Karimnagar","Khammam","Komaram Bheem","Mahabubabad","Mahbubnagar","Mancherial","Medak","Medchal","Nagarkurnool","Nalgonda","Nirmal","Nizamabad","Peddapalli","Rajanna Sircilla","Ranga Reddy","Sangareddy","Siddipet","Suryapet","Vikarabad","Wanaparthy","Warangal Rural","Warangal Urban","Yadadri Bhuvanagiri");
        $Tripura = array("Dhalai","Gomati","Khowai","North Tripura","Sepahijala","South Tripura","Unakoti","West Tripura");
        $UttarPradesh = array("Agra","Aligarh","Allahabad","Ambedkar Nagar","Amethi","Amroha","Auraiya","Azamgarh","Baghpat","Bahraich","Ballia","Balrampur","Banda","Barabanki","Bareilly","Basti","Bhadohi","Bijnor","Budaun","Bulandshahr","Chandauli","Chitrakoot","Deoria","Etah","Etawah","Faizabad","Farrukhabad","Fatehpur","Firozabad","Gautam Buddha Nagar","Ghaziabad","Ghazipur","Gonda","Gorakhpur","Hamirpur","Hapur","Hardoi","Hathras","Jalaun","Jaunpur","Jhansi","Kannauj","Kanpur Dehat","Kanpur Nagar","Kasganj","Kaushambi","Kheri","Kushinagar","Lalitpur","Lucknow","Maharajganj","Mahoba","Mainpuri","Mathura","Mau","Meerut","Mirzapur","Moradabad","Muzaffarnagar","Pilibhit","Pratapgarh","Raebareli","Rampur","Saharanpur","Sambhal","Sant Kabir Nagar","Shahjahanpur","Shamli","Shravasti","Siddharthnagar","Sitapur","Sonbhadra","Sultanpur","Unnao","Varanasi");
        $Uttarakhand  = array("Almora","Bageshwar","Chamoli","Champawat","Dehradun","Haridwar","Nainital","Pauri","Pithoragarh","Rudraprayag","Tehri","Udham Singh Nagar","Uttarkashi");
        $WestBengal = array("Alipurduar","Bankura","Birbhum","Cooch Behar","Dakshin Dinajpur","Darjeeling","Hooghly","Howrah","Jalpaiguri","Jhargram","Kalimpong","Kolkata","Malda","Murshidabad","Nadia","North 24 Parganas","Paschim Bardhaman","Paschim Medinipur","Purba Bardhaman","Purba Medinipur","Purulia","South 24 Parganas","Uttar Dinajpur");
        $AndamanNicobar = array("Nicobar","North Middle Andaman","South Andaman");
        $Chandigarh = array("Chandigarh");
        $DadraHaveli = array("Dadra Nagar Haveli");
        $DamanDiu = array("Daman","Diu");
        $Delhi = array("Central Delhi","East Delhi","New Delhi","North Delhi","North East Delhi","North West Delhi","Shahdara","South Delhi","South East Delhi","South West Delhi","West Delhi");
        $Lakshadweep = array("Lakshadweep");
        $Puducherry = array("Karaikal","Mahe","Puducherry","Yanam");


        $cityValue = $this->input->get('id');

        $city = array(
            'Puducherry' => $Puducherry,
            'Lakshadweep' => $Lakshadweep,
            'Delhi' => $Delhi,
            'DamanDiu' => $DamanDiu,
            'DadraHaveli' => $DadraHaveli,
            'Chandigarh' => $Chandigarh,
            'AndamanNicobar' => $AndamanNicobar,
            'WestBengal' => $WestBengal,
            'Uttarakhand' => $Uttarakhand,
            'UttarPradesh' => $UttarPradesh,
            'Tripura' => $Tripura,
            'Telangana' => $Telangana,
            'TamilNadu' => $TamilNadu,
            'Sikkim' => $Sikkim,
            'Rajasthan' => $Rajasthan,
            'Punjab' => $Punjab,
            'Odisha' => $Odisha,
            'Nagaland' => $Nagaland,
            'Mizoram' => $Mizoram,
            'Meghalaya' => $Meghalaya,
            'Manipur' => $Manipur,
            'Maharashtra' => $Maharashtra,
            'MadhyaPradesh' => $MadhyaPradesh,
            'Kerala' => $Kerala,
            'Karnataka' => $Karnataka,
            'Jharkhand' => $Jharkhand,
            'JammuKashmir' => $JammuKashmir,
            'HimachalPradesh' => $HimachalPradesh,
            'Haryana' => $Haryana,
            'Gujarat' => $Gujarat,
            'Goa' => $Goa,
            'Bihar' => $Bihar,
            'Assam' => $Assam,
            'ArunachalPradesh' => $ArunachalPradesh,
            'AndraPradesh' => $AndraPradesh,
            'Chhattisgarh' => $Chhattisgarh
        );

        $getCity = array();

        $html = '<option value="">---Select---</option>';
        foreach ($city as $key => $value) {
            if($key == $cityValue){
                foreach ($value as $city) {
                   $html .= '<option value="'.$city.'">'.$city.'</option>'; 
                }
            }
        }

        echo $html;
        

    }

    // Get the Departments value
    public function getDepartments(){

        $depart = $this->VendorModel->getDepartValues();

        // print_r($depart);

        $html = '<option selected value="" disabled>Choose Department</option>';
        foreach($depart as $key => $value){
            $html .= '<option value="'.$value['department_name'].'">'.$value['department_name'].'</option>';
        }

        echo $html;

    }

    // Get the Units Measured
    public function getUnits(){

        $getId = $this->input->get('id');

        $getUnit = $this->VendorModel->getUnitsMeasured($getId);

        echo json_encode($getUnit);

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

            "id",

            "vendor_ref",

            "name",

            "company",

            "mobile",

            "email",

            "state",

            "city",

            "address",

            "gstIn",

            "timestamp"

        ];



        if(isset($column_valid[$col])){

            $order_by = $column_valid[$col];

        }



        $total_records = $this->VendorModel->get_Total();



        $records = $this->VendorModel->get_records($start,$length,$order_by,$sort);



        $data = array();



        foreach($records as $record){

            $data[] = array(

            
                $record->id,

                '<a class="btn" data-bs-whatever="'.$record->vendor_ref.'" data-bs-toggle="modal" data-bs-target="#ViewForm"><i class="bi bi-eye"></i></a>',

                $record->vendor_ref,

                $record->name,

                $record->company,

                $record->mobile,

                $record->email,

                $record->state,

                $record->city,

                $record->address,

                $record->gstIn,

                $record->timestamp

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

    // Storing data in Excel Bulk adding Data
    public function addVendorExcel(){


        $config['upload_path'] = './uploads/';

        $config['allowed_types'] = 'xlsx|xls';

        $config['remove_spaces'] = TRUE;

        $this->load->library('upload',$config);

        $files = $error = null;

        if($this->upload->do_upload('file')){

            $files = $this->upload->data();

            $error = null;

        }
        else{

            $error = $this->upload->display_errors();

            $files = null;


        }

        if(empty($error)){

            $data['vendorFile'] = $files['file_name'];

        }
        else{

            $data['vendorFile'] = null;

        }


        if($data['vendorFile'] != null){

            $file_name = $data['vendorFile'];

            $file_path = $config['upload_path'].$data['vendorFile'];
            
            $reader = new Xlsx();
    
            $spreadsheet = $reader->load($file_path);
    
            $sheet = $spreadsheet->getActiveSheet()->toArray();
    
            $row_count = count($sheet) - 1;
    
            $excel_data = [];
    
            if($row_count > 0){
                
                $user = $this->VendorModel->vendorCondition();

                if($user){

                    $getId = intval($user->vendor_id) + 1;
                }
                else{

                    $getId = 101;
                }
    

                for($i=1;$i<=$row_count;$i++){
    
                    $id = $getId;

                    $vendorRef = 'VEN' . $id;

                    // if(($sheet[$i][1] != " ") || ($sheet[$i][2] != " ") || ($sheet[$i][8] != " ") || ($sheet[$i][9] != " ") ){
                        $excel_data[] = ['vendor_id'=>$id,'vendor_ref'=>$vendorRef,'name'=>(!empty($sheet[$i][1])) ? $sheet[$i][1] : 'NULL','company'=>(!empty($sheet[$i][2])) ? $sheet[$i][2] : 'NULL','mobile'=>(!empty($sheet[$i][3])) ? $sheet[$i][3] : 'NULL','email'=>(!empty($sheet[$i][4])) ? $sheet[$i][4] : 'NULL','state'=>(!empty($sheet[$i][5])) ? $sheet[$i][5] : 'NULL','city'=>(!empty($sheet[$i][6])) ? $sheet[$i][6] : 'NULL','address'=>(!empty($sheet[$i][7])) ? $sheet[$i][7] : 'NULL','gstIn'=>(!empty($sheet[$i][8])) ? $sheet[$i][8] : 'NULL']; 
                    // }
                    
                    $getId = $getId + 1;
                }

                $added = $this->VendorModel->bulkData($excel_data);

                $this->output
    
                ->set_content_type('application/json')
    
                ->set_output(json_encode(['status'=>'success','msg'=>'Added']));
    
    
            }
            else{
    
                $this->output
    
                ->set_content_type('application/json')
    
                ->set_output(json_encode(['status'=>'nodata','msg'=>'No Data']));
    
            }
    
        }
        else{

            $this->output

            ->set_content_type('application/json')

            ->set_output(json_encode(['status'=>'error','error'=>$error]));
        }
       

    }

    // Delete Single Records in Vendor Table 
    public function deleteVendor(){

        $id = $this->input->post('deleteValue');

        $query = $this->VendorModel->deleteRecord($id);

        if($query){

            $this->output
    
                ->set_content_type('application/json')
    
                ->set_output(json_encode(['status'=>'success']));

        }
        else{

            $this->output
    
                ->set_content_type('application/json')
    
                ->set_output(json_encode(['status'=>'error']));

        }
        
    }

    // Delete all the Records in Vendor
    Public function deleteAllRecords(){

        $query = $this->VendorModel->deleteAllRec();

        if($query){

            $this->output
    
                ->set_content_type('application/json')
    
                ->set_output(json_encode(['status'=>'success']));

        }
        else{

            $this->output
    
                ->set_content_type('application/json')
    
                ->set_output(json_encode(['status'=>'error']));

        }
    }

    // Get the details of vendors
    public function updateShowing(){

        $id = $this->input->post('id');

        $user = $this->VendorModel->getUpdateRecords($id);

        if($user){

            $this->output
    
                ->set_content_type('application/json')
    
                ->set_output(json_encode(['status'=>'success','user'=>$user]));

        }
        else{

            $this->output
    
                ->set_content_type('application/json')
    
                ->set_output(json_encode(['status'=>'error']));

        }

    }

    // Update the vendor details in the table
    public function updateVendor(){

        $updateId = $this->input->post('hiddenValue');

        $data['name'] = strtolower($this->input->post('vendorNameUpdate'));

        $data['company'] = strtolower($this->input->post('vendorCompanyUpdate'));

        $data['mobile'] = $this->input->post('vendorMobileUpdate');

        $data['email'] = $this->input->post('vendorEmailUpdate');

        $data['state'] = $this->input->post('vendorStateUpdate');

        $data['city'] = $this->input->post('vendorCityUpdate');

        $data['address'] = $this->input->post('vendorAddressUpdate');

        // $data['dateOfPurchase'] = $this->input->post('dateOfPurchaseUpdate');

        $data['gstIn'] = $this->input->post('gstValueUpdate');

        $this->form_validation->set_rules('vendorNameUpdate','Vendor Name','required');

        $this->form_validation->set_rules('vendorCompanyUpdate','Company Name','required');

        $this->form_validation->set_rules('vendorMobileUpdate','Mobile','required');

        $this->form_validation->set_rules('vendorEmailUpdate','Email','required');

        $this->form_validation->set_rules('vendorStateUpdate','State','required');

        $this->form_validation->set_rules('vendorCityUpdate','City','required');

        $this->form_validation->set_rules('vendorAddressUpdate','Address','required');

        // $this->form_validation->set_rules('dateOfPurchaseUpdate','Date of Agreement','required');

        $this->form_validation->set_rules('gstValueUpdate','GST IN','required');

        if($this->form_validation->run() == FALSE){

            $error = array(

                'vendorNameUpdate' => form_error('vendorNameUpdate'),

                'vendorCompanyUpdate' => form_error('vendorCompanyUpdate'),

                'vendorMobileUpdate' => form_error('vendorMobileUpdate'),

                'vendorEmailUpdate' => form_error('vendorEmailUpdate'),

                'vendorStateUpdate' => form_error('vendorStateUpdate'),

                'vendorCityUpdate' => form_error('vendorCityUpdate'),

                'vendorAddressUpdate' => form_error('vendorAddressUpdate'),

                // 'dateOfPurchaseUpdate' => form_error('dateOfPurchaseUpdate'),

                'gstValueUpdate' => form_error('gstValueUpdate')
            );

            $this->output

                ->set_content_type('application/json')

                ->set_output(json_encode(['status'=>'error','error'=>$error]));
        }
        else
        {


            if($check = $this->VendorModel->checkVendorDetails($data,$updateId)){

                $this->output
    
                    ->set_content_type('application/json')
    
                    ->set_output(json_encode(['status'=>'update']));
              
            }
            else{

                $user = $this->VendorModel->updateVendors($data,$updateId);

                if($user){
    
                    $this->output
    
                    ->set_content_type('application/json')
    
                    ->set_output(json_encode(['status'=>'success']));
    
                }
                else{
    
                    $this->output
    
                    ->set_content_type('application/json')
    
                    ->set_output(json_encode(['status'=>'manual']));
                }
            }
           

        }

    }

    // Retreive the Data from Category tables
    public function category_record_data(){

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

            "category_id",

            "category"

        ];



        if(isset($column_valid[$col])){

            $order_by = $column_valid[$col];

        }



        $total_records = $this->VendorModel->category_get_Total();



        $records = $this->VendorModel->category_get_records($start,$length,$order_by,$sort);



        $data = array();



        foreach($records as $record){

            $data[] = array(

            
                $record->category_id,

                $record->category,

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

    // Retreive the Data from Sub Category tables
    public function subcategory_record_data(){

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

            "subcategory_id",

            "subcategory_name"

        ];



        if(isset($column_valid[$col])){

            $order_by = $column_valid[$col];

        }



        $total_records = $this->VendorModel->subcategory_get_Total();



        $records = $this->VendorModel->subcategory_get_records($start,$length,$order_by,$sort);



        $data = array();



        foreach($records as $record){

            $data[] = array(

            
                $record->subcategory_id,

                $record->subcategory_name,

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

    // Retreive the Data from Product tables
    public function product_record_data(){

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

            "p_id",

            "product"

        ];



        if(isset($column_valid[$col])){

            $order_by = $column_valid[$col];

        }



        $total_records = $this->VendorModel->product_get_Total();



        $records = $this->VendorModel->product_get_records($start,$length,$order_by,$sort);



        $data = array();



        foreach($records as $record){

            $data[] = array(

            
                $record->p_id,

                $record->product,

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

    // Retreive the Data from department tables
    public function department_record_data(){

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

            "department_id",

            "department_name"

        ];



        if(isset($column_valid[$col])){

            $order_by = $column_valid[$col];

        }



        $total_records = $this->VendorModel->department_get_Total();



        $records = $this->VendorModel->department_get_records($start,$length,$order_by,$sort);



        $data = array();



        foreach($records as $record){

            $data[] = array(

            
                $record->department_id,

                $record->department_name,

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

    // Get gstin status in vendor table
    public function checkGSTIN(){

        $gstin_value = $this->input->get('id');

        $checkStatus = $this->VendorModel->checkGST($gstin_value);

        if($checkStatus){

            $this->output

            ->set_content_type('application/json')

            ->set_output(json_encode(['status'=>'success','data'=>$checkStatus]));

        }
        else{

            $this->output

            ->set_content_type('application/json')

            ->set_output(json_encode(['status'=>'error','data'=>$checkStatus]));

        }

    }

    // Get Products in Product Table
    public function getProducts(){

        $products = $this->VendorModel->getProduct();

        $this->output

        ->set_content_type('application/json')

        ->set_output(json_encode(['status'=>$products]));

    }

    // Add Category in the Table
    public function categoryAdd(){

        $categoryName = $this->input->post('categoryName');

        $changeUpper = strtoupper($categoryName);

        $getSlicestr = 'AS' . substr($changeUpper,0,2);

        $this->form_validation->set_rules('categoryName','Category Name','required');

        if($this->form_validation->run() == FALSE){

            $error = array(
                'categoryName'=>form_error('categoryName')
            );

            $this->output

                ->set_content_type('application/json')

                ->set_output(json_encode(['status'=>'error','error'=>$error]));

        }
        else{

            if($user = $this->VendorModel->checkCategory($categoryName)){

                $this->output

                ->set_content_type('application/json')

                ->set_output(json_encode(['status'=>'notaccess']));
            }
            else{

                if($getData = $this->VendorModel->insertCategory($categoryName,$getSlicestr)){

                    $this->output

                    ->set_content_type('application/json')

                    ->set_output(json_encode(['status'=>'success']));
                }
                else {
                    $this->output

                    ->set_content_type('application/json')

                    ->set_output(json_encode(['status'=>'wrong']));

                }

            }

        }
    }

    // Get the Category Lists in the Table
    public function getCategoryList(){

        $out = $this->VendorModel->getCategoryLists();

        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode(['status'=>$out]));

    }

    // Add the SubCategory in the table
    public function addSubCategory(){

        $category = $this->input->post('category');

        $subcategory = $this->input->post('subCategory');

        $this->form_validation->set_rules('category','Category Name','required');

        $this->form_validation->set_rules('subCategory','SubCategory Name','required');

        if($this->form_validation->run() == FALSE){

            $error = array(
                'category'=>form_error('category'),
                'subcategory'=>form_error('subCategory')
            );

            $this->output

            ->set_content_type('application/json')

            ->set_output(json_encode(['status'=>'error','error'=>$error]));

        }
        else {
            
            $getCat = $this->VendorModel->getCategoryItem($category);

            $getCatId = $getCat->category_id;

            $getCat_short = $getCat->cat_short;

            $sub = explode(" ",$subcategory);

            $subCatshort = $sub[0];

            if($checkSub = $this->VendorModel->checkSubCategory($subcategory)){

                $this->output

                ->set_content_type('application/json')

                ->set_output(json_encode(['status'=>'notaccess']));

            }
            else{

                $data = array(
                    'subcategory_name'=>$subcategory,
                    'category_id'=>$getCatId,
                    'Catshort'=>$getCat_short,
                    'Subshort'=>$subCatshort,
                    'subcategory_units'=>'Null'
                );

                if($insertSubCat = $this->VendorModel->insertSubCategory($data)){

                    $this->output

                    ->set_content_type('application/json')

                    ->set_output(json_encode(['status'=>'success']));

                }
                else{

                    $this->output

                    ->set_content_type('application/json')

                    ->set_output(json_encode(['status'=>'wrong']));

                }


            }

           


        }


    }

    //add the SubCategory in dropdown Field
    public function accessSubCategory(){ 

        $category = $this->input->get('id');

        $getCategoryItems = $this->VendorModel->getSubCategoryItems($category);

        $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode(['status'=>$getCategoryItems]));

    }

    // Insert the Products in the Table
    public function insertProducts(){

        $category = $this->input->post('category');

        $subcategory = $this->input->post('subcategory');

        $product = $this->input->post('product');

        $this->form_validation->set_rules('category','Category Name','required');

        $this->form_validation->set_rules('subcategory','SubCategory Name','required');

        $this->form_validation->set_rules('product','Product Name','required');

        if($this->form_validation->run() == FALSE){

            $error = array(
                'category'=>form_error('category'),
                'subcategory'=>form_error('subcategory'),
                'product'=>form_error('product')
            );

            $this->output

            ->set_content_type('application/json')

            ->set_output(json_encode(['status'=>'error','error'=>$error]));


        }
        else {

            if($checkPro = $this->VendorModel->checkProducts($product)){

                $this->output

                ->set_content_type('application/json')

                ->set_output(json_encode(['status'=>'notaccess']));

            }
            else{

                $getItems = $this->VendorModel->getSubCate($subcategory);

                $data = array(
                    'product_id'=>$getItems->Subshort,
                    'product'=>$product,
                    'subcategory_id'=>$getItems->subcategory_id
                );

                if($prod = $this->VendorModel->addProducts($data)){

                    $this->output

                    ->set_content_type('application/json')

                    ->set_output(json_encode(['status'=>'success']));

                }
                else{

                    $this->output

                    ->set_content_type('application/json')

                    ->set_output(json_encode(['status'=>'wrong']));

                }

            }

            
        }
    }

    // Insert the departments in the table
    public function departmentAdd(){

        $department = $this->input->post('department');

        $this->form_validation->set_rules('department','Department Name','required');

        if($this->form_validation->run() == FALSE){

            $error = array(
                'department'=>form_error('department')
            );

            $this->output

            ->set_content_type('application/json')

            ->set_output(json_encode(['status'=>'error','error'=>$error]));

        }
        else {

            if($add = $this->VendorModel->departmentCheck($department)){

                $this->output
    
                    ->set_content_type('application/json')
        
                    ->set_output(json_encode(['status'=>'notaccess']));
            }
            else{

                if($addD = $this->VendorModel->departmentAdded($department)){

                    $this->output
    
                    ->set_content_type('application/json')
        
                    ->set_output(json_encode(['status'=>'success']));
                }
                else{
                    $this->output
    
                    ->set_content_type('application/json')
        
                    ->set_output(json_encode(['status'=>'wrong']));
                }
    
            }

          
        }

    }

    // Get the Category in the Table
    public function getCato(){

        $getCat = $this->VendorModel->getCato();
        // print_r($getCat);
        echo json_encode($getCat);
                                        
    }

    // Get the Products form the Table
    public function getProductsData(){

        $getId = $this->input->get('id');

        $product = $this->VendorModel->gatherProducts($getId);

        echo json_encode($product);

    }

    // Sample for autocomplete college List
    public function getCollegeList(){

        $getId = $this->input->get('id');

        $product = $this->VendorModel->gatherColleges($getId);

        echo json_encode($product);

    }

    // Purchase Order Submit
    public function addPurchaseOrder(){
        echo "Purchase Order";

    }

    public function getproductDiscription(){

        $id = $this->input->get('id');

        $getProductDesc = $this->VendorModel->getProductDesc($id);

        $exp_value = explode(",",$getProductDesc->subcategory_units);

        echo json_encode($exp_value);

    }

    public function getCategoryandSubCategory(){

        $id = $this->input->get('id');

        $getData = $this->VendorModel->getCatSub($id);

        echo json_encode($getData);


    }
   



    
}

?>
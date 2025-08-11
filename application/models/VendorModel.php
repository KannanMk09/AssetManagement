
<?php

class VendorModel extends CI_Model{


    public function checkVendor($data){

        // $this->db->where('name',$data['name']);
        // $this->db->where('company',$data['company']);
        // $this->db->where('email',$data['email']);
        $this->db->where('gstIn',$data['gstIn']);
        $query = $this->db->get('vendor_vtu')->row();

        if(empty($query)){

            return false;
        }
        else {

            return true;

        }

    }

    public function insertVendor($data){

        $this->db->insert('vendor_vtu',$data);

    }

    public function accessVendor($data){
        
        $this->db->select('*');
        $this->db->from('vendor_vtu');
        $this->db->order_by('vendor_id','desc');
        $this->db->limit(1);
        $query = $this->db->get()->row();

        if(empty($query)){

            return $query;
        }
        else {

            return $query;

        }
    }

    public function vendorCondition(){
        $this->db->select('*');
        $this->db->from('vendor_vtu');
        $this->db->order_by('vendor_id','desc');
        $this->db->limit(1);
        $query = $this->db->get()->row();

        if(empty($query)){

            return $query;
        }
        else {

            return $query;

        }
    }

    public function bulkData($excel_data){

        $this->db->insert_batch('vendor_vtu',$excel_data);

        return $this->db->insert_id();
    }

    public function get_Total(){

        $query = $this->db->select('COUNT(*) as total')->get('vendor_vtu');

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

        return $this->db->limit($length,$start)->get('vendor_vtu')->result();

    }

    public function deleteRecord($id){

        $this->db->where('vendor_ref',$id);
        $query = $this->db->delete('vendor_vtu');

        if($query){
            return true;
        }
        else{
            return false;
        }

    }

    public function deleteAllRec(){

        $query = $this->db->truncate('vendor_vtu');

        if($query){
            return true;
        }
        else{
            return false;
        }

    }

    public function getUpdateRecords($id){

        $this->db->where('vendor_ref',$id);
        $query = $this->db->get('vendor_vtu')->row();

        if(empty($query)){

            return false;
        }
        else {

            return $query;

        }
    }

    public function updateVendors($data,$updateId){

        $this->db->where('vendor_ref',$updateId);
        $query = $this->db->update('vendor_vtu',$data);

        return $query;

    }

    public function checkVendorDetails($data,$updateId){

        // $this->db->where('name',$data['name']);
        // $this->db->where('company',$data['company']);
        // $this->db->where('email',$data['email']);
        $this->db->where('gstIn',$data['gstIn']);
        $this->db->where('vendor_ref !=',$updateId);
        $query = $this->db->get('vendor_vtu')->row();

        if(empty($query)){

            return false;
        }
        else {

            return true;

        }
    }

    public function category_get_Total(){

        $query = $this->db->select('COUNT(*) as total')->get('category_vtu');

        $result = $query->row();

        if($result){

            return $result->total;

        }



        return 0;

    }

    public function category_get_records($start,$length,$order_by,$sort){

        if($order_by != null){

            $this->db->order_by($order_by,$sort);

        }

        return $this->db->limit($length,$start)->get('category_vtu')->result();

    }

    public function subcategory_get_Total(){

        $query = $this->db->select('COUNT(*) as total')->get('subcategory_vtu');

        $result = $query->row();

        if($result){

            return $result->total;

        }



        return 0;

    }

    public function subcategory_get_records($start,$length,$order_by,$sort){

        if($order_by != null){

            $this->db->order_by($order_by,$sort);

        }

        return $this->db->limit($length,$start)->get('subcategory_vtu')->result();

    }
    
    public function product_get_Total(){

        $query = $this->db->select('COUNT(*) as total')->get('product_vtu');

        $result = $query->row();

        if($result){

            return $result->total;

        }



        return 0;

    }

    public function product_get_records($start,$length,$order_by,$sort){

        if($order_by != null){

            $this->db->order_by($order_by,$sort);

        }

        return $this->db->limit($length,$start)->get('product_vtu')->result();

    }

    public function department_get_Total(){

        $query = $this->db->select('COUNT(*) as total')->get('department_vtu');

        $result = $query->row();

        if($result){

            return $result->total;

        }



        return 0;

    }

    public function department_get_records($start,$length,$order_by,$sort){

        if($order_by != null){

            $this->db->order_by($order_by,$sort);

        }

        return $this->db->limit($length,$start)->get('department_vtu')->result();

    }

    public function checkGST($gstin_value){

        $this->db->where('gstIn',$gstin_value);
        $query = $this->db->get('vendor_vtu')->row();

        if(empty($query)){

            return false;
            
        }
        else{

            return $query;

        }

    }

    public function getProduct(){

        $this->db->select('product_id');
        $this->db->select('product'); 
        $this->db->from('product_vtu');   
        return $this->db->get()->result();
    }

    public function checkCategory($categoryName){

        $this->db->where('category',$categoryName);
        $query = $this->db->get('category_vtu')->row();

        return $query;
    }

    public function insertCategory($categoryName,$getSlicestr){

        $data = array(
            'category'=>$categoryName,
            'cat_short'=>$getSlicestr
        );

        return $this->db->insert('category_vtu',$data);

    }

    public function getCategoryLists(){
        
        return $this->db->get('category_vtu')->result_array();
    }

    public function getCategoryItem($category){

        $this->db->where('category',$category);
        $query = $this->db->get('category_vtu')->row();

        return $query;

    }

    public function checkSubCategory($subcategory){

        $this->db->where('subcategory_name',$subcategory);
        $query = $this->db->get('subcategory_vtu')->row();

        return $query;
    }

    public function insertSubCategory($data){
        
        return $this->db->insert('subcategory_vtu',$data);
    }

    public function getSubCategoryItems($category){

        $this->db->where('category',$category);
        $query = $this->db->get('category_vtu')->row();

        $this->db->where('category_id',$query->category_id);
        $this->db->where('Catshort',$query->cat_short);
        $data = $this->db->get('subcategory_vtu')->result_array();

        return $data;

    }

    public function checkProducts($product){

        $this->db->where('product',$product);
        $query = $this->db->get('product_vtu')->row();

        return $query;
    }

    public function getSubCate($subcategory){

        $this->db->where('subcategory_name',$subcategory);
        $query = $this->db->get('subcategory_vtu')->row();

        return $query;

    }

    public function addProducts($data){

        return $this->db->insert('product_vtu',$data);

    }

    public function departmentCheck($department){
        
        $this->db->where('department_name',$department);
        $query = $this->db->get('department_vtu')->row();

        return $query;

    }

    public function departmentAdded($department){

        $data = array(
            'department_name'=>$department
        );

        return $this->db->insert('department_vtu',$data);
    }

    public function getDepartValues(){
        
        $this->db->select('department_name');
        return $this->db->get('department_vtu')->result_array();

    }

    public function getUnitsMeasured($getId){

        // return $this->db->like('mesaurementName',$getId)->get('units')->result_array();

        $queryText = 'SELECT mesaurementName FROM `units_vtu` WHERE `mesaurementName` LIKE "'.trim($getId).'%"';

        $query = $this->db->query($queryText)->result_array();

        return $query;
    }

    public function getCato(){

        $this->db->select('subcategory_units');
        return $this->db->get('subcategory_vtu')->result_array();
        
    }

    public function gatherProducts($getId){

        // return $this->db->like('product',$getId)->get('product')->result_array();

        $queryText = 'SELECT product_id,product,productUnits,subcategory_id FROM `product_vtu` WHERE `product` LIKE "'.trim($getId).'%"';

        $query = $this->db->query($queryText)->result_array();

        return $query;

    }

    public function gatherColleges($getId){

        $queryText = 'SELECT * FROM `college_list` WHERE `collegeName` LIKE "'.trim($getId).'%"';

        $query = $this->db->query($queryText)->result_array();

      

        // $data =  $this->db->like('collegeName',$getId,'before')->get('college_list')->result_array();
        // echo $this->db->last_query();
        return $query;
    }

    public function getProductDesc($id){

        $this->db->select('subcategory_units');
        $this->db->where('subcategory_id',$id);
        $query = $this->db->get('subcategory_vtu')->row();

        return $query;

    }

    public function getCatSub($id){

        $this->db->where('subcategory_id',$id);
        $query = $this->db->get('subcategory_vtu')->row();

         $this->db->where('category_id',$query->category_id);
        $result = $this->db->get('category_vtu')->row();

        $array = array(
            'subCategoryName' => $query->subcategory_name,
            'category' => $result->category
        );

        return $array;

    }

}

?>
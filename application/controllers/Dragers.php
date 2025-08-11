<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

use Dompdf\Dompdf;

use Dompdf\Options;

class Dragers extends CI_Controller{

    public function __construct(){

        parent::__construct();
        
        $this->load->helper('url');

        $this->load->library('session');

        $this->load->database();

        $this->load->model('VendorModel');

        $this->load->library('form_validation');
    }

    public function index(){
        $this->load->view('dragers/dashboard');
    }

    public function Vendor(){
        $this->load->view('dragers/vendor');
    }

    public function Stock(){
        $this->load->view('dragers/stock');
    }

    public function Category(){
        $this->load->view('dragers/category');
    }

    public function Product(){
        $this->load->view('dragers/product');
    }

    public function Subcategory(){
        $this->load->view('dragers/subcategory');
    }

    public function Department(){
        $this->load->view('dragers/department');
    }

    public function Allocation(){
        $this->load->view('dragers/allocated');
    }

    public function Scraped(){
        $this->load->view('dragers/scraped');
    }

    public function Repair(){
        $this->load->view('dragers/repaired');
    }

    public function History(){
        $this->load->view('dragers/history');
    }

    public function Report(){
        $this->load->view('dragers/report');
    }

    public function throughpurchase(){
        $this->load->view('dragers/thPurchase');
    }

    public function throughonline(){
        $this->load->view('dragers/thOnline');
    }

    // Create the Dompdf for purchase order
    public function purchaseOrder(){

        $image = base_url('assets/VelTechLogoFinal.png');

		$image1 = base_url('assets/logo.jpg');

		$html = $this->load->view('dragers/receipt',array('data'=>'Hi','img'=>$image,'logo'=>$image1),TRUE);

		$options = new Options();

		$options->set('isRemoteEnabled', true);

		$dompdf = new Dompdf($options);

		$dompdf->loadHtml($html);

		$dompdf->render();

		$dompdf->stream('Purchase Order');

    }

}


?>
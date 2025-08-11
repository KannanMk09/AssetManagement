<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Asseto extends CI_Controller {

	public function __construct(){
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('session');
		$this->load->database();

        $this->load->model('AssetoModel');

        $this->load->library('form_validation');
    }

	public function index()
	{
		$this->load->view('index');
	}

	public function SubmitData(){

        $username = $this->input->post('username');

        $password = $this->input->post('password');

        $this->form_validation->set_rules('username','Username','required');

        $this->form_validation->set_rules('password','Password','required');

        if($this->form_validation->run()  == FALSE){

            $error = array(
                'username'=>form_error('username'),
                'password'=>form_error('password')
            );

            $this->output

            ->set_content_type('application/json')

            ->set_output(json_encode(['status'=>'error','error'=>$error]));

        }
        else{


			if($check = $this->AssetoModel->checkLogin($username,$password)){

				$this->session->set_userdata('username',$check->username);

				$this->session->set_userdata('password',$check->password);

				$this->session->set_userdata('name',$check->name);

				$this->session->set_userdata('department', $check->department);

				$this->output

				->set_content_type('application/json')

				->set_output(json_encode(['status'=>'success']));

			}
			else{

				$this->output

				->set_content_type('application/json')

				->set_output(json_encode(['status'=>'invalid']));

			}


			
            

        }


    }

	public function Logout(){

		$this->session->sess_destroy();

		redirect('http://localhost/asseto/');

	}

	
}

?>
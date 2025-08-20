<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class ma_currency extends CI_Controller {
	
	public function __construct() {
		
		parent::__construct();
		
		$this->load->library("pagination");
		$this->load->helper('pdf_helper');
		$this->load->helper(array('form','url'));
		$this->load->library('form_validation');
		$this->load->model('admin_model');
		$this->load->model('booking_model');
		$this->load->model('currency_model');
		$this->clear_cache();	
	}
	
	function index() {
		
		if(!$this->session->userdata('mazaya_in')) {
            redirect('madmin/index', 'refresh');
        }
		
		$data['adm'] = $this->session->userdata('mazaya_in');
		$data['mod'] = $this->currency_model->select('m_currency');
		$data['title']='Currency';
        $this->load->view('layout/header_view', $data);
        $this->load->view('layout/sidebar_view', $data);
        $this->load->view('currency/index', $data);
        $this->load->view('layout/footer_view');
	}
	
    function drop($row) {
		
		if(!$this->session->userdata('mazaya_in')) {
            redirect('madmin/index', 'refresh');
        }
		
		if($row) {
			$data = array( 'active' => 0, 'deleted' => 0 );
			$result = $this->currency_model->alter('m_currency', $data, $row);
			if( $result ) {
				$this->session->set_flashdata('success_msg', 'Currency deleted successfully.');
				redirect('ma_currency');
			} else {
				$this->session->set_flashdata('warning_msg', 'Something went wrong.');
				redirect('ma_currency');
			}
		} else {
			$this->session->set_flashdata('warning_msg', 'Something went wrong.');
			redirect('ma_currency');
		}
	}
	
    function status($row, $val) {
		
		if(!$this->session->userdata('mazaya_in')) {
            redirect('madmin/index', 'refresh');
        }
		
		if( $row && $val != '' ) {
			
			$data = array( 'active' => $val );
			$status = 'deactivated';
			if($val) { $status = 'activated'; }
			
			$result = $this->currency_model->alter('m_currency', $data, $row);
			if( $result ) {
				$this->session->set_flashdata('success_msg', 'Currency '.$status.' successfully.');
				redirect('ma_currency');
			} else {
				$this->session->set_flashdata('warning_msg', 'Something went wrong.');
				redirect('ma_currency');
			}
		} else {
			$this->session->set_flashdata('warning_msg', 'Something went wrong.');
			redirect('ma_currency');
		}
	}
	
	function view_add_currency() 
	{
		if(!$this->session->userdata('mazaya_in'))
			{
			redirect('madmin/index','refresh'); 
			}
		
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
		$datas['cou']=$cou=$this->booking_model->select('m_country');
		$this->load->view('layout/header_view', $datas);
        $this->load->view('layout/sidebar_view', $datas);
        $this->load->view('currency/add_currency', $datas);
        $this->load->view('layout/footer_view');
        
	}
	function add_currency() 
	{
		if(!$this->session->userdata('mazaya_in'))
			{
			redirect('madmin/index','refresh'); 
			}
		
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
		$this->form_validation->set_rules('code', 'code','trim|xss_clean');
		if($this->form_validation->run() == FALSE)
        {
            $code=$this->uri->segment(3);
                if($code=="")
                {
                    $code=$this->input->post("code");
                }
			$id=$this->uri->segment("3");
			$con="(id='$id')";
			$datas['cou']=$this->booking_model->select('m_country');
			$datas['cur'] = $this->booking_model->select1('m_currency',$con);
			$this->load->view('layout/header_view', $datas);
			$this->load->view('layout/sidebar_view', $datas);
			$this->load->view('currency/add_currency', $datas);
			$this->load->view('layout/footer_view');
		}
		else
		{
			$iso=$this->input->post("is");
			$country=$this->input->post("ct");
			$currency=$this->input->post("cr");
			$code=$this->input->post("cod");
			$location=$this->input->post("loc");
			if (!empty($_FILES['userfile']['name']))
        	{
		    	$ext=pathinfo($_FILES['userfile']['name'], PATHINFO_EXTENSION);
				$imgname = current(explode(".",$_FILES['userfile']['name']));
				$extarray = array("jpg","JPG","JPEG","jpeg","gif","GIF","png","PNG","pdf","PDF","xls","XLS","svg");
				if(in_array($ext,$extarray))
				{
					$this->load->helper("url");
					$path="../uploads/flag/";	
					if (file_exists($path)) {								
	             		$result=unlink($path); 
	        		}
	            	$basepath =  "./uploads/flag/"; 			       
					$randomnumber = rand(123456,654321);				
					$newfilename = $randomnumber . "." . $ext ; 
					$target_path = $basepath . $newfilename ;
                    
					$data=array('iso'=>$iso,'flag'=>$target_path,'country'=>$country,'currency'=>$currency,'code'=>$code,'location'=>$location);
					if (move_uploaded_file($_FILES['userfile']['tmp_name'],$target_path))
					{
						$cu=$this->booking_model->insert('m_currency',$data);
					}
				}
			}
			/*$response ="";
			$response1 = "";
			if ($cu>0) {
				$post_data=array('id'=>$cu,'iso'=>$iso,'flag'=>$target_path,'country'=>$country,'currency'=>$currency,'code'=>$code,'location'=>$location);
				$data_json=json_encode($post_data);
				$url = "http://sysitco.in/swingi/backoffice/index.php/backoffice_api/add_currency";
				$header = array(
					"Content-Type: application/json",
					"Authorization: Bearer test",
					"Accept: /",
				);
				
				$ch=curl_init($url);
				curl_setopt($ch, CURLOPT_POSTFIELDS, $data_json);//Attach encoded JSON string to the POST fields.

				curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));//Set the content type to application/json

				curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

				$response = curl_exec($ch);//Execute the request
				$httpcode=curl_getinfo($ch, CURLINFO_HTTP_CODE);
				$sizeupload=curl_getinfo($ch, CURLINFO_SIZE_UPLOAD);
				if ($httpcode==200 && $sizeupload>2) 
				{
					$response1="Success";
				} 
				else
				{
					$response1="Failed";
				}
				curl_close($ch);
			}
			
			if ($response1=="Success") 
			{
				$this->session->set_flashdata('success_msg', 'Updated successfully');
			}else{
				$this->session->set_flashdata('error_msg', 'Network updation error');
			}*/
			$this->session->set_flashdata('success_msg', 'Updated successfully');
			redirect('ma_currency/add_currency');
			
		}
        
	}
	function view_edit_currency() 
	{
		if(!$this->session->userdata('mazaya_in'))
			{
			redirect('madmin/index','refresh'); 
			}
		
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
		$datas['title']='Currency';
		$id=$this->uri->segment("3");
		$con="(id='$id')";
		$datas['cou']=$cou=$this->booking_model->select('m_country');
		$datas['cur'] =$cur= $this->booking_model->select1('m_currency',$con);
		$this->load->view('layout/header_view', $datas);
        $this->load->view('layout/sidebar_view', $datas);
        $this->load->view('currency/edit_currency', $datas);
        $this->load->view('layout/footer_view');
        
	}
	function edit_currency() 
	{
		if(!$this->session->userdata('mazaya_in'))
			{
			redirect('madmin/index','refresh'); 
			}
			$datas['title']='Currency';
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
		$this->form_validation->set_rules('cod', 'cod','trim|xss_clean');
		$this->form_validation->set_rules('is', 'is','trim|xss_clean');
		if($this->form_validation->run() == FALSE)
        {
            $code=$this->uri->segment(3);
                if($code=="")
                {
                    $code=$this->input->post("code");
                }
			$id=$this->uri->segment("3");
			$con="(id='$id')";
			$datas['cou']=$this->booking_model->select('m_country');
			$datas['cur'] = $this->booking_model->select1('m_currency',$con);
			$this->load->view('layout/header_view', $datas);
			$this->load->view('layout/sidebar_view', $datas);
			$this->load->view('currency/edit_currency', $datas);
			$this->load->view('layout/footer_view');
		}
		else
		{
			$id=$this->uri->segment("3");
			$iso=$this->input->post("is");
			$country=$this->input->post("ct");
			$currency=$this->input->post("cry");
			$code=$this->input->post("cod");
			$location=$this->input->post("loc");
			$flag=$this->input->post("image");
			$cond="(id='$id')";
            $datas=array("iso"=>$iso,"country"=>$country,"currency"=>$currency,"code"=>$code,"location"=>$location);
			$cu=$this->booking_model->updatedata('m_currency',$datas,$cond);
			if (!empty($_FILES['userfile']['name']))
       		{
		    	$ext=pathinfo($_FILES['userfile']['name'], PATHINFO_EXTENSION);
				$imgname = current(explode(".",$_FILES['userfile']['name']));
				$extarray = array("jpg","JPG","JPEG","jpeg","gif","GIF","png","PNG","svg");
				if(in_array($ext,$extarray))
				{
					$this->load->helper("url");
					
					$path="../uploads/flag/".$flag;
                    //var_dump($path);
					if (file_exists($path)) {								
		             $result=unlink($path); }
		             $basepath =  "./uploads/flag/"; 			       
					$randomnumber = rand(123456,654321);				
					$newfilename = $randomnumber . "." . $ext ; 
					$target_path = $basepath . $newfilename ;
					if (move_uploaded_file($_FILES['userfile']['tmp_name'],$target_path))
					{
						$dat=array('flag'=>$target_path);
						$this->booking_model->updatedata('m_currency',$dat,$cond);
					}
				}
			}
			/*$response ="";
			$response1 = "";
			if ($cu>0) {
				$post_data=array('id'=>$id,'iso'=>$iso,'country'=>$country,'currency'=>$currency,'code'=>$code,'location'=>$location);
				//$post_data=array();
				$data_json=json_encode($post_data);
				
				$url = "http://sysitco.in/swingi/backoffice/index.php/backoffice_api/updt_currency";
				$header = array(
					"Content-Type: application/json",
					"Authorization: Bearer test",
					"Accept: /",
				);
				
				$ch=curl_init($url);
				curl_setopt($ch, CURLOPT_POSTFIELDS, $data_json);//Attach encoded JSON string to the POST fields.

				curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));//Set the content type to application/json

				curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

				$response = curl_exec($ch);//Execute the request
				$httpcode=curl_getinfo($ch, CURLINFO_HTTP_CODE);
				$sizeupload=curl_getinfo($ch, CURLINFO_SIZE_UPLOAD);
				if ($httpcode==200 && $sizeupload>2) 
				{
					$response1="Success";
				} 
				else
				{
					$response1="Failed";
				}
				curl_close($ch);
			}
			
			if ($response1=="Success") 
			{
				$this->session->set_flashdata('success_msg', 'Updated successfully');
			}else{
				$this->session->set_flashdata('error_msg', 'Network updation error');
			}*/
			$this->session->set_flashdata('success_msg', 'Updated successfully');
			redirect('ma_currency/edit_currency'."/".$id);
			
		}
        
	}
	function iso_select()
	{
		$id=$this->uri->segment(3);
		$con=array('id'=>$id);
		$data['iso']=$iso=$this->booking_model->select1('m_country',$con);
		$this->load->view('currency/iso_select',$data);
	}
	function currency_code()
	{
		$id=$this->uri->segment(3);
		$con=array('currency_id'=>$id);
		$data['co']=$co=$this->booking_model->select1('currency',$con);
		$this->load->view('currency/currency_code',$data);
	}
	
	
    function clear_cache() {
        $this->output->set_header("Cache-Control: no-store, no-cache, must-revalidate, no-transform, max-age=0, post-check=0, pre-check=0");
        $this->output->set_header("Pragma: no-cache");
    }
}
<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class ma_default extends CI_Controller //Anoopa
{
	public function __construct()
	{
		parent::__construct();
		
		$this->load->library('form_validation');
		$this->load->model('admin_model');
		$this->load->library("pagination");
		$this->clear_cache();	
	}

	// Default Settings page load function
	function index()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('default_settings/default');
		$this->load->view('layout/footer_view');
	}

	//sales group view
	public function sales_group()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$datas['val']=$this->admin_model->fetch1_db('m_sales_group');
		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('default_settings/sales_group',$datas);
		$this->load->view('layout/footer_view');
	}

	// Sales Group Add
	public function add_group()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('default_settings/group_add');
		$this->load->view('layout/footer_view');	
	}

	// vat management view
	public function vat()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
        $datas['title']='Administration';
		$cond="(delete_status!=0)";
		$datas['val']=$this->admin_model->fetch2_db('m_vat_management_1',$cond);
		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('default_settings/vat',$datas);
		$this->load->view('layout/footer_view');
	}

	// Add new vat
	public function add_vat()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
         $datas['title']='Administration';
		$this->form_validation->set_rules('vat_title', 'Title','trim|xss_clean');
		if ($this->form_validation->run() == FALSE)
		{
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('default_settings/vat_add');
			$this->load->view('layout/footer_view');
		}
		else
		{
			$vat_title=$this->input->post('vat_title');
			$vat_code=$this->input->post('vat_code');
			$product_type=$this->input->post('product_type');
			$sales=$this->input->post('sales');
			$vat_type=$this->input->post('vat_type');
			$market_type=$this->input->post('market_type');
			$location=implode(',', $this->input->post('location'));
			$vat_pdct=$this->input->post('vat_pdct');
			$cdate=date("Y-m-d");
			$ip = $admin['ip_addrs'];
			$updated=$admin['admin_name'];
			
			$postdata=array('vat_title'=>$vat_title, 'vat_code'=>$vat_code, 'vat_type'=>$vat_type, 'product_name'=>$product_type, 'sales_channel'=>$sales, 'vat_amount'=>$vat_pdct, 'market_type'=>$market_type, 'customer_location'=>$location, 'updated_by'=>$updated, 'created_date	'=>$cdate, 'ip_address'=>$ip);
			$q=$this->admin_model->insert('m_vat_management_1',$postdata);
			
			/*$response = "";
			$response1 = "";
			if ($q>0) {
				$postdata1=array('vat_id'=>$q,'vat_title'=>$vat_title, 'vat_code'=>$vat_code, 'vat_type'=>$vat_type, 'product_name'=>$product_type, 'sales_channel'=>$sales, 'vat_amount'=>$vat_pdct, 'market_type'=>$market_type, 'customer_location'=>$location, 'updated_by'=>$updated, 'created_date	'=>$cdate, 'ip_address'=>$ip);

				$data_json=json_encode($postdata1);
				$url = "http://sysitco.in/swingi/backoffice/index.php/backoffice_api/add_vat";
				//var_dump($url);die;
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
				$this->session->set_flashdata('success_msg', 'Inserted successfully');
			}else{
				$this->session->set_flashdata('error_msg', 'Network updation error');
			}*/
			$this->session->set_flashdata('success_msg', 'Inserted successfully');
			redirect('ma_default/add_vat');
		}
	}

	// list country
	public function list_country()
	{
		$id = $this->uri->segment(3);
		if ($id=="Flight")
		{
			$data['sta']=$this->admin_model->fetch1_db("m_country");
			$this->load->view('default_settings/country_flist',$data);
		}
		if ($id=="Hotel")
		{
			$data['sta']=$this->admin_model->fetch_group("m_hotel_country");
			$this->load->view('default_settings/country_hlist',$data);
		}
	}


	// Edit new vat
	public function edit_vat()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
         $datas['title']='Administration';
		$id = $this->uri->segment(3);
		if($id=="")
		{
			redirect('madmin/dashboard');
		}
		$con = array('vat_id'=>$id);

		$this->form_validation->set_rules('vat_title', 'Title','trim|xss_clean');
		if ($this->form_validation->run() == FALSE)
		{
			$datas['val'] = $this->admin_model->fetch2_db('m_vat_management_1',$con);
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('default_settings/vat_edit',$datas);
			$this->load->view('layout/footer_view');
		}
		else
		{
			$updated=$admin['admin_name'];
			$vat_title=$this->input->post('vat_title');
			$vat_code=$this->input->post('vat_code');
			$product_type=$this->input->post('product_type');
			$sales=$this->input->post('sales');
			$vat_type=$this->input->post('vat_type');
			$market_type=$this->input->post('market_type');
			$location=implode(',', $this->input->post('location'));
			$vat_pdct=$this->input->post('vat_pdct');
			$ip = $admin['ip_addrs'];
			
			$postdata=array('vat_title'=>$vat_title, 'vat_code'=>$vat_code, 'vat_type'=>$vat_type, 'product_name'=>$product_type, 'sales_channel'=>$sales, 'vat_amount'=>$vat_pdct, 'market_type'=>$market_type, 'customer_location'=>$location, 'updated_by'=>$updated, 'ip_address'=>$ip);
			$p=$this->admin_model->updatedata('m_vat_management_1',$postdata,$con);
			
			/*$response ="";
			$response1 = "";
			if ($p>0) {
				$postdata1=array('vat_id'=>$id,'vat_title'=>$vat_title, 'vat_code'=>$vat_code, 'vat_type'=>$vat_type, 'product_name'=>$product_type, 'sales_channel'=>$sales, 'vat_amount'=>$vat_pdct, 'market_type'=>$market_type, 'customer_location'=>$location, 'updated_by'=>$updated, 'ip_address'=>$ip);
				$data_json=json_encode($postdata1);
				$url = "http://sysitco.in/swingi/backoffice/index.php/backoffice_api/updt_vat";
				//var_dump($url);die;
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
			redirect('ma_default/edit_vat'."/".$id);
		}
	}

	// remove VAT
	public function delete_vat()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$id=$this->uri->segment(3);
		$cond=array("vat_id"=>$id);
		//$this->admin_model->delete_r("m_vat_management",$cond);
		$status=0;
	    $updated=$admin['admin_name'];
	    $ip = $admin['ip_addrs'];

	    $postdata=array('delete_status'=>$status,'updated_by'=>$updated, 'ip_address'=>$ip);
		$xz=$this->admin_model->updatedata('m_vat_management_1',$postdata,$cond);

		/*$response ="";
		$response1 = "";
		if ($xz>0) {
			$post_data=array('vat_id'=>$id,'delete_status'=>$status,'updated_by'=>$updated, 'ip_address'=>$ip);
			$data_json=json_encode($post_data);
			$url = "http://sysitco.in/swingi/backoffice/index.php/backoffice_api/updt_vat";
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
			$this->session->set_flashdata('success_msg', 'Deleted successfully');
		}else{
			$this->session->set_flashdata('error_msg', 'Network updation error');
		}*/
		$this->session->set_flashdata('success_msg', 'Deleted successfully');
		redirect('ma_default/vat');
	}

	// View Service Charges
	public function service_charge()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
	     $datas['title']='Administration';
		$cond="(delete_status!=0)";
		$datas['val']=$this->admin_model->fetch2_db('m_service_charges',$cond);
		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('default_settings/service',$datas);
		$this->load->view('layout/footer_view');
	}

	// Add Service Charges
	public function add_service()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
        $datas['title']='Administration';
		$this->form_validation->set_rules('title', 'Title','required|xss_clean');
		if ($this->form_validation->run() == FALSE)
		{
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('default_settings/service_add');
			$this->load->view('layout/footer_view');
		}
		else
		{
			$title=$this->input->post('title');
			$sales=$this->input->post('sales');
			$product_type=$this->input->post('product_type');
			$amt_type=$this->input->post('amt_type');
			$chrg=$this->input->post('chrg');
			$location=implode(',', $this->input->post('location'));
			$cdate=date("Y-m-d");

			$postdata=array('service_title'=>$title, 'product'=>$product_type, 'sales_channel'=>$sales, 'charge_type'=>$amt_type, 'charge'=>$chrg, 'country'=>$location, 'created_date'=>$cdate);
			$g=$this->admin_model->insert('m_service_charges',$postdata);
			
			/*$response ="";
			$response1 = "";
			if ($g>0) {
				$postdata1=array('id'=>$g,'service_title'=>$title, 'product'=>$product_type, 'sales_channel'=>$sales, 'charge_type'=>$amt_type, 'charge'=>$chrg, 'country'=>$location, 'created_date'=>$cdate, 'ip_address'=>$ip, 'updated_by'=>$updt_by);
				$data_json=json_encode($postdata1);
				$url = "http://sysitco.in/swingi/backoffice/index.php/backoffice_api/add_srvc";
				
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
				$this->session->set_flashdata('success_msg', 'Inserted successfully');
			}else{
				$this->session->set_flashdata('error_msg', 'Network updation error');
			}*/
			$this->session->set_flashdata('success_msg', 'Inserted successfully');
			redirect('ma_default/add_service');
		}
	}

	// list country
	public function list_srv_country()
	{
		$id = $this->uri->segment(3);
		if ($id=="Flight" || $id=="VISA")
		{
			$data['sta']=$this->admin_model->fetch1_db("m_country");
			$this->load->view('default_settings/srv_country_list',$data);
		}
		if ($id=="Hotel")
		{
			$data['sta']=$this->admin_model->fetch_group("m_hotel_country");
			$this->load->view('default_settings/srv_country_hlist',$data);
		}
	}

	// Edit Service Charges
	public function edit_service()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
        $datas['title']='Administration';
		$id = $this->uri->segment(3);
		if($id=="")
		{
			redirect('madmin/dashboard');
		}
		$con = array('id'=>$id);
        
		$this->form_validation->set_rules('title', 'Title','required|xss_clean');
		if ($this->form_validation->run() == FALSE)
		{
			$datas['val'] = $this->admin_model->fetch2_db('m_service_charges',$con);
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('default_settings/service_edit',$datas);
			$this->load->view('layout/footer_view');
		}
		else
		{
			$updated=$admin['admin_name'];
			$title=$this->input->post('title');
			$sales=$this->input->post('sales');
			$product_type=$this->input->post('product_type');
			$amt_type=$this->input->post('amt_type');
			$chrg=$this->input->post('chrg');
			$location=implode(',', $this->input->post('location'));

			$postdata=array('service_title'=>$title, 'product'=>$product_type, 'sales_channel'=>$sales, 'charge_type'=>$amt_type, 'charge'=>$chrg, 'country'=>$location, 'updated_by'=>$updated);
			$g=$this->admin_model->updatedata('m_service_charges',$postdata,$con);
			
			/*$response ="";
			$response1 = "";
			if ($g>0) {
				$postdata1=array('id'=>$id,'service_title'=>$title, 'product'=>$product_type, 'sales_channel'=>$sales, 'charge_type'=>$amt_type, 'charge'=>$chrg, 'country'=>$location, 'ip_address'=>$ip, 'updated_by'=>$updated);
				$data_json=json_encode($postdata1);
				$url = "http://sysitco.in/swingi/backoffice/index.php/backoffice_api/updt_srvc";
				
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
			redirect('ma_default/edit_service'."/".$id);
		}
	}

	// remove Service Charge
	public function delete_service()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$id=$this->uri->segment(3);
		$cond=array("id"=>$id);
		//$this->admin_model->delete_r("m_service_charges",$cond);
		$status=0;
	    $updated=$admin['admin_name'];
	    $ip = $admin['ip_addrs'];
	    
	    $postdata=array('delete_status'=>$status,'updated_by'=>$updated, 'ip_address'=>$ip);
		$qw=$this->admin_model->updatedata('m_service_charges',$postdata,$cond);

		/*$response ="";
		$response1 = "";
		if ($qw>0) {
			$postdata1=array('id'=>$id,'delete_status'=>$status,'ip_address'=>$ip, 'updated_by'=>$updated);
			$data_json=json_encode($postdata1);
			$url = "http://sysitco.in/swingi/backoffice/index.php/backoffice_api/updt_srvc";
			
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
			$this->session->set_flashdata('success_msg', 'Deleted successfully');
		}else{
			$this->session->set_flashdata('error_msg', 'Network updation error');
		}*/
		$this->session->set_flashdata('success_msg', 'Deleted successfully');
		redirect('ma_default/service_charge');
	}

	// Bank management view
	public function bank_list()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
        $datas['title']='Administration';
		$cond="(delete_status!=0)";
		$datas['val']=$this->admin_model->fetch2_db('m_bank_list',$cond);
		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('default_settings/bank_list',$datas);
		$this->load->view('layout/footer_view');
	}

	// Add new bank
	public function add_bank()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
          $datas['title']='Administration';
		$this->form_validation->set_rules('bank_name', 'Name','trim|xss_clean');
		if ($this->form_validation->run() == FALSE)
		{
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('default_settings/bank_add');
			$this->load->view('layout/footer_view');
		}
		else
		{
			$bank_name=$this->input->post('bank_name');
			$cdate=date("Y-m-d");
			$ip = $admin['ip_addrs'];
			$updt_by = $admin['admin_name'];

			$postdata=array('bank_name'=>$bank_name, 'created_date'=>$cdate, 'ip_address'=>$ip, 'updated_by'=>$updt_by);
			$this->admin_model->insert('m_bank_list',$postdata);
			$this->session->set_flashdata('success_msg', 'Bank Name Inserted successfully');
			redirect('ma_default/add_bank');
		}
	}

	// Edit bank details
	public function edit_bank()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
        $datas['title']='Administration';
		$id = $this->uri->segment(3);
		if($id=="")
		{
			redirect('madmin/dashboard');
		}
		$con = array('id'=>$id);

		$this->form_validation->set_rules('bank_name', 'Name','trim|xss_clean');
		if ($this->form_validation->run() == FALSE)
		{
			$datas['val'] = $this->admin_model->fetch2_db('m_bank_list',$con);
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('default_settings/bank_edit',$datas);
			$this->load->view('layout/footer_view');
		}
		else
		{
			$updated=$admin['admin_name'];
			$ip = $admin['ip_addrs'];
			$bank_name=$this->input->post('bank_name');

			$postdata=array('bank_name'=>$bank_name,'updated_by'=>$updated, 'ip_address'=>$ip);
			$this->admin_model->updatedata('m_bank_list',$postdata,$con);
			$this->session->set_flashdata('success_msg', 'Bank Name Updated successfully');
			redirect('ma_default/edit_bank'."/".$id);
		}
	}

	// remove bank
	public function delete_bank()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$id=$this->uri->segment(3);
		$cond=array("id"=>$id);
		//$this->admin_model->delete_r("m_bank_list",$cond);
		$status=0;
	    $updated=$admin['admin_name'];
	    $ip = $admin['ip_addrs'];
	    $postdata=array('delete_status'=>$status,'status'=>$status,'updated_by'=>$updated, 'ip_address'=>$ip);
		$this->admin_model->updatedata('m_bank_list',$postdata,$cond);

		$this->session->set_flashdata('success_msg', 'Bank Name Deleted successfully');

		redirect('ma_default/bank_list');
	}

	// bank active deactive
	public function bank_active()
	{
		if(!$this->session->userdata('mazaya_in'))
	    {
	        redirect('madmin/index','refresh');
	    }
	    $admin=$this->session->userdata('mazaya_in');
	    $datas['adm']=$admin;

	    $id=$this->uri->segment(3);
	    $status=$this->uri->segment(4);
	    $updated=$admin['admin_name'];
	    $ip = $admin['ip_addrs'];
	    $cond=array("id"=>$id);
		$postdata=array('status'=>$status,'updated_by'=>$updated, 'ip_address'=>$ip);
		$check=$this->admin_model->updatedata('m_bank_list',$postdata,$cond);
		if($check==1)
		{
			$this->session->set_flashdata('success_msg', 'Status changed successfully');
		    redirect('ma_default/bank_list');	
		}
		else
		{
			$this->session->set_flashdata('error_msg', 'System error please try again');
			redirect('ma_default/bank_list');
		}
	}
     
	  public function notificationEmail()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
		  $datas['title']='Administration';
        $this->form_validation->set_rules('gEmail', 'Post','trim');
		 $this->form_validation->set_rules('aEmail', 'Post','trim');
		 $this->form_validation->set_rules('bEmail', 'Post','trim');
		 $this->form_validation->set_rules('cEmail', 'Post','trim'); 
		if($this->form_validation->run() == FALSE) {
		$datas['emailDetail']=$this->admin_model->select3('bv_notification_email');
		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('default_settings/notificationEmail',$datas);
		$this->load->view('layout/footer_view');
		}else{
			$gEmail=$this->input->post("gEmail");
			$aEmail=$this->input->post("aEmail");
			$bEmail=$this->input->post("bEmail");
			$cEmail=$this->input->post("cEmail");
			$resultEmail[]=array("general"=>$gEmail,"appointment"=>$aEmail,"booking"=>$bEmail,"career"=>$cEmail);
			$data=array(
			      "email"=>json_encode($resultEmail)
			      );
			$con="(ne_id=1)";
		$this->admin_model->updatedata("bv_notification_email",$data,$con);
		$this->session->set_flashdata('success_msg', 'Updated Successfully');
		redirect("ma_default/notificationEmail");
		
		}
	}

	function error()
	{
		$this->load->view('layout/header_view');
		$this->load->view('layout/sidebar_view');
		$this->load->view('error');
		$this->load->view('layout/footer_view');
	}
	//clear session and array if it casched in browser 
	function clear_cache()
    {
        $this->output->set_header("Cache-Control: no-store, no-cache, must-revalidate, no-transform, max-age=0, post-check=0, pre-check=0");
        $this->output->set_header("Pragma: no-cache");
    }
}
?>
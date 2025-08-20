<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Country extends CI_Controller {
	
	private $data = [];
	private $category = 1;
	private $currency = 'NGN';
	private $language = 'english';
	var $per_page=10;

	public function __construct() {
		parent::__construct();
		
		$this->load->library('form_validation');
		$this->load->helper('pagination_helper');
		$this->load->helper('url');
		
		$this->load->model('common_model','model');
		$this->load->model('admin_model');
		//$this->load->model('country_model');
		$this->data['title']='Country';
		$language = $this->session->userdata('site_lang') ?? 'english';
        $this->lang->load('sidemenu', $language);
        $this->lang->load('activity', $language);
        $this->lang->load('common', $language);
		//$this->setup_session();
		$this->clear_cache();
	}
	
	function index($type) {
		$page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;
		
		switch($type){
			case 'country':
				$this->data['title']='Country';
				$condi = array('delete_status'=>'0');
				$select=array('co_id','name','nicename','status');
				$list =$this->model->get_all("m_country",$select, $condi);
				
				$count=count($list); 
				$this->data['links']=get_pagination(base_url(). "country/ajax_list/country", $count, $this->per_page, 4);
				$this->data['table_rows'] = $this->model->pagination_get_all('m_country',$select, $condi, $this->per_page, $page,'co_id','ASC');
				$this->load->view('layout/header_view', $this->data);
				$this->load->view('layout/sidebar_view');
				$this->load->view('country/index');
				$this->load->view('layout/footer_view');
				break;
			case 'state':
				$co_condi = array('delete_status'=>'0');
				$this->data['country']=$this->model->get_all_by_order('m_country',array('co_id','name'),$co_condi,'co_id','ASC');
				$condi = array('delete'=>'0');
				$select=array('id','name','country_id','status','created_at');
				$this->data['title']='State';
				$list  = $this->model->get_all('m_state',array('id'), $condi);
				$count=count($list);
				$this->data['links']=get_pagination(base_url(). "country/ajax_list/state", $count, $this->per_page, 4);
				$this->data['table_rows']=$this->model->pagination_get_all('m_state',$select, $condi, $this->per_page, $page,'id','ASC');
				$this->load->view('layout/header_view', $this->data);
				$this->load->view('layout/sidebar_view');
				$this->load->view('state/index');
				$this->load->view('layout/footer_view');
				break;
				case 'city':
					$country_condi=array('delete_status'=>'0');
					$this->data['country']=$this->model->get_all_by_order('m_country',array('co_id','name'),$country_condi,'co_id','ASC');
					
					$state_condi=array('delete'=>'0');
					$this->data['state']=$this->model->get_all_by_order('m_state',array('id','name'),$state_condi,'id','ASC');
					
					$condi = array('delete'=>'0');
					$select=array('ci_id','name','state_id','country_id','status','created_at');
					 $list = $this->model->get_all('m_city',array('ci_id'), $condi,'ci_id','ASC');
					$count=count($list);
					$this->data['links']=get_pagination(base_url(). "country/ajax_list/city", $count, $this->per_page, 4);
					$this->data['table_rows']=$this->model->pagination_get_all('m_city',$select, $condi, $this->per_page, $page,'ci_id','ASC');
					$this->data['title']='City';
					$this->load->view('layout/header_view', $this->data);
					$this->load->view('layout/sidebar_view');
					$this->load->view('city/index',$this->data);
					$this->load->view('layout/footer_view');
					break;

		}
	
	}


	function ajax_list($type) {
		$page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;
		
		switch($type){
			case 'country':
				$this->data['title']='Country';
				$condi = array('delete_status'=>'0');
				$select=array('co_id','name','nicename','status');
				$list =$this->model->get_all("m_country",$select, $condi);
				
				$count=count($list);
				$this->data['links']=get_pagination(base_url(). "country/ajax_list/country", $count, $this->per_page, 4);
				$this->data['table_rows'] = $result = $this->model->pagination_get_all('m_country',$select, $condi,$this->per_page, $page,'co_id','ASC');
				$this->load->view('country/ajax_list', $this->data);
				break;
			case 'state':
				$condi = array('delete'=>'0');
				$select=array('id','name','country_id','status','created_at');
				$list  = $this->model->get_all('m_state',array('id'), $condi);
				$count=count($list);
				$this->data['links']=get_pagination(base_url(). "country/ajax_list/state", $count, $this->per_page, 4);
				$this->data['table_rows']=$this->model->pagination_get_all('m_state',$select, $condi, $this->per_page, $page,'id','ASC');
				$this->load->view('state/ajax_list', $this->data);
				break;
				case 'city':
					$condi = array('delete'=>'0');
					$select=array('ci_id','name','state_id','country_id','status','created_at');
					$list = $this->model->get_all('m_city',array('ci_id'), $condi,'ci_id','ASC');
					$count=count($list);
					$this->data['links']=get_pagination(base_url(). "country/ajax_list/city", $count, $this->per_page, 4);
					$this->data['table_rows']=$this->model->pagination_get_all('m_city',$select, $condi, $this->per_page, $page,'ci_id','ASC');
					$this->load->view('city/ajax_list',$this->data);
					break;

		}
	
	}

	function create($type){
		
		switch($type){
			case 'country':
				
				$this->load->view('layout/header_view', $data);
				$this->load->view('layout/sidebar_view');
				$this->load->view('country/create');
				$this->load->view('layout/footer_view');
				break;
			case 'state':
				$condi=array('delete_status'=>'0');
				$select=array('co_id','name');
				$data['country']=$this->model->get_all_by_order('m_country', $select, $condi,'co_id','ASC');
				
				$this->load->view('layout/header_view', $data);
				$this->load->view('layout/sidebar_view');
				$this->load->view('state/create');
				$this->load->view('layout/footer_view');
				break;
			case 'city':
				$condi=array('delete_status'=>'0');
				$select=array('co_id','name');
				$data['country']=$this->model->get_all_by_order('m_country', $select, $condi,'co_id','ASC');
				$condi2=array('delete'=>'0','status'=>'1');
				$select2=array('id','name','country_id');
				$data['state']=$this->model->get_all_by_order('m_state', $select2, $condi2,'id','ASC');
				$this->load->view('layout/header_view', $data);
				$this->load->view('layout/sidebar_view');
				$this->load->view('city/create');
				$this->load->view('layout/footer_view');
				break;

		}
		
		
	}
	
	function add() {
		$type=$_POST['type'];
		
		switch($type){
			case 'country':
			
				$this->form_validation->set_rules('country_name', 'Name','required|trim|xss_clean');
				$this->form_validation->set_rules('country_nicename', 'Name','required|trim|xss_clean');
				if( $this->form_validation->run() == FALSE ) { 
					echo json_encode(['status' => 'error', 'errors' => validation_errors()]);
				} else {
					$country_name=$this->input->post('country_name');
						$fields=array(
						'name'=>$country_name,
						'nicename'=>$this->input->post('country_nicename')
					);
						$check_condi = array('name' => $country_name);
						$check_name_exists = $this->model->get_all('m_country', array('co_id'), $check_condi);
						if (count($check_name_exists) > 0) { 
							echo json_encode(['status' => 'error', 'message' => 'This name already exists!']);
						} else {
							$this->model->insert_data('m_country', $fields);
							echo json_encode(['status' => 'success', 'message' => 'New Country added successfully!']);
						}
					
				
				}
				break;
				case 'state':
					$this->form_validation->set_rules('name', 'Name','required|trim|xss_clean');
					$this->form_validation->set_rules('country_id', 'Country','required|trim|xss_clean');
						if( $this->form_validation->run() == FALSE ) {
							echo json_encode(['status' => 'error', 'errors' => validation_errors()]);
						} else {
							$name = trim($this->input->post('name'));
							$country_id = $this->input->post('country_id');

							

							$fields = array(
								'name' => $name,
								'country_id' => $country_id
							);

								$check_condi = array('name' => $name);
								$check_name_exists = $this->model->get_all('m_state', array('id'), $check_condi);
							
								if (count($check_name_exists) > 0) { 
									echo json_encode(['status' => 'error', 'message' => 'This name already exists!']);
								} else {
									$this->model->insert_data('m_state', $fields);
									echo json_encode(['status' => 'success', 'message' => 'New State added successfully!']);
								}
									
						}
					break;
				case 'city':

					$this->form_validation->set_rules('name', 'Name','required|trim|xss_clean');
					$this->form_validation->set_rules('sstate', 'State','required|trim|xss_clean');
					$this->form_validation->set_rules('country_id', 'Country','required|trim|xss_clean');
						if( $this->form_validation->run() == FALSE ) {
							echo json_encode(['status' => 'error', 'errors' => validation_errors()]);
						} else {
						     if (!empty($_FILES['userfile']['name']) ) { 
                                $allowed_types='jpg|JPG|JPEG|jpeg|gif|GIF|png|PNG';
                                $ext=pathinfo($_FILES['userfile']['name'], PATHINFO_EXTENSION);
                                $randomnumber = rand(123456,654321);
                                $newfilename = $randomnumber . "." . $ext ;
                                $foractual=$newfilename;
                                $upload_result= handle_file_upload('userfile','../b2c/dev/uploads/city/', $allowed_types,'',$newfilename);
                                if(empty($upload_result['upload_data']['error'])){
                                    
                                }
                                else{ 
                                         $newfilename = $upload_result['upload_data']['file_name'];
                                     }
                            
                            }
                            else{
                                $newfilename = "default.jpg";
                            }
							$name=$this->input->post('name');
								$fields=array(
								'name'=>$name,
								'country_id'=>$this->input->post('country_id'),
								'state_id'=>$this->input->post('sstate'),
								'images'=>$newfilename
							);
						
							$check_condi = array('name' => $name);
							$check_name_exists = $this->model->get_all('m_city', array('ci_id'), $check_condi);
				    if(!empty($check_name_exists)){
					
							echo json_encode(['status' => 'error', 'message' => 'This name already exists!']);
						
						}else {
							$this->model->insert_data('m_city', $fields);
							echo json_encode(['status' => 'success', 'message' => 'New City added successfully!']);
						}
						
						}
					break;
		}
		
	
	}
	
	function edit($id, $type) {
	
		
			switch($type){
				case 'country':
					$condi=array('co_id'=>$id);
					$data['row']=$this->model->get_row_by_id('m_country',array('co_id','name','nicename'), $condi);
					$this->load->view('layout/header_view', $data);
					$this->load->view('layout/sidebar_view');
					$this->load->view('country/edit');
					$this->load->view('layout/footer_view');
					break;
				case 'state':
					$condi=array('delete_status'=>'0');
					$select=array('co_id','name');
					$data['country']=$this->model->get_all_by_order('m_country', $select, $condi,'co_id','ASC');
					
					$condi2=array('id'=>$id);
					$data['row']=$this->model->get_row_by_id('m_state',array('id','name','country_id'), $condi2);
					
					$data['selected_country']=$data['row']->country_id;
					$this->load->view('layout/header_view', $data);
					$this->load->view('layout/sidebar_view');
					$this->load->view('state/edit');
					$this->load->view('layout/footer_view');
					break;
				case 'city':
					$condi=array('delete_status'=>'0');
					$select=array('co_id','name');
					$data['country']=$this->model->get_all_by_order('m_country', $select, $condi,'co_id','ASC');
					$condi2=array('delete'=>'0');
					$select2=array('id','name','country_id');
					$data['state']=$this->model->get_all_by_order('m_state', $select2, $condi2,'id','ASC');
					$condi3=array('ci_id'=>$id);
					$data['row']=$this->model->get_row_by_id('m_city',array('ci_id','name','country_id','state_id','images'), $condi3);
					$data['selected_country']=$data['row']->country_id;
					$data['selected_state']=$data['row']->state_id;
					$this->load->view('layout/header_view', $data);
					$this->load->view('layout/sidebar_view');
					$this->load->view('city/edit');
					$this->load->view('layout/footer_view');
					break;
	
			}
			
			
		}
			
		function update() {
			$type=$_POST['type'];
			$id=$_POST['id'];
			
			switch($type){
				case 'country':
				
					$this->form_validation->set_rules('country_name', 'Name','required|trim|xss_clean');
					$this->form_validation->set_rules('country_nicename', 'Name','required|trim|xss_clean');
					if( $this->form_validation->run() == FALSE ) { 
						echo json_encode(['status' => 'error', 'errors' => validation_errors()]);
					} else {
						$name=trim($this->input->post('country_name'));
						$check_condi = array(
							'name' => $name,
							'co_id !='=>$id
						);
						$check_name_exists = $this->model->get_all('m_country', array('co_id'), $check_condi);
						if (count($check_name_exists) > 0) { 
							echo json_encode(['status' => 'error', 'message' => 'This name already exists!']);
						} else {
							$fields=array(
							'name'=>$name,
							'nicename'=>$this->input->post('country_nicename')
							);
							$cn=array('co_id'=>$id);
							$this->model->alter('m_country',$cn, $fields);
							echo json_encode(['status' => 'success', 'message' => 'Country Updated successfully!']);
						}
					
					}
					break;
					case 'state':
						$condi=array('id'=>$id);
						$this->form_validation->set_rules('name', 'Name','required|trim|xss_clean');
						$this->form_validation->set_rules('country_id', 'Country','required|trim|xss_clean');
							if( $this->form_validation->run() == FALSE ) {
								echo json_encode(['status' => 'error', 'errors' => validation_errors()]);
							} else {
								$name = trim($this->input->post('name'));
								$country_id = $this->input->post('country_id');
	
								
	
								$fields = array(
									'name' => $name,
									'country_id' => $country_id
								);
	
									$check_condi = array(
										'name' => $name,
										'id !='=>$id
									);
									$check_name_exists = $this->model->get_all('m_state', array('id'), $check_condi);
								
									if (count($check_name_exists) > 0) { 
										echo json_encode(['status' => 'error', 'message' => 'This name already exists!']);
									} else {
								
										$this->model->alter('m_state', $condi, $fields);
										echo json_encode(['status' => 'success', 'message' => 'New State Updated successfully!']);
									}
							}
						break;
					case 'city':
						
						$this->form_validation->set_rules('name', 'Name','required|trim|xss_clean');
						$this->form_validation->set_rules('sstate', 'State','required|trim|xss_clean');
						$this->form_validation->set_rules('country_id', 'Country','required|trim|xss_clean');
							if( $this->form_validation->run() == FALSE ) {
								echo json_encode(['status' => 'error', 'errors' => validation_errors()]);
							} else {
							     $old_image=$this->input->post('image');
                                    if (!empty($_FILES['userfile']['name']) ) { 
                                        $allowed_types='jpg|JPG|JPEG|jpeg|gif|GIF|png|PNG';
                                        $ext=pathinfo($_FILES['userfile']['name'], PATHINFO_EXTENSION);
                                        $randomnumber = rand(123456,654321);
                                        $newfilename = $randomnumber . "." . $ext ;
                                        $foractual=$newfilename;
                                        $upload_result= handle_file_upload('userfile','../b2c/dev/uploads/city/', $allowed_types,'',$newfilename);
                                        if(empty($upload_result['upload_data']['error'])){
                                            
                                        }
                                        else{ 
                                                $newfilename = $old_image;
                                            }
                                    
                                    }
                                    else{
                                           $newfilename=$old_image;
                                        }

								$name=trim($this->input->post('name'));
								$id=$this->input->post('id');
								
									$fields=array(
									'name'=>$name,
									'country_id'=>$this->input->post('country_id'),
									'state_id'=>$this->input->post('sstate'),
									'images'=>$newfilename
								);
								
							$check_condi = array(
                                'name' => $name,
                                'ci_id !=' => $id
                            );
                            
                           // $check_name_exists = $this->model->check_exists('m_city', $check_condi);
								
								// if (count($check_name_exists) > 0) { 
								// 	echo json_encode(['status' => 'error', 'message' => 'This name already exists!']);
								// } else {
								$cn=array('ci_id'=>$id);
								$this->model->alter('m_city', $cn, $fields);
								echo json_encode(['status' => 'success', 'message' => 'New City Updated successfully!']);
							//	}
							
							}
						break;
			}
			
		
		}

		function search_result(){
			if($type ==""){	
					
				$type=$this->input->post('type');
			} 
			switch($type){
				case 'country':
					if($_POST)
						{ 
							$country_id=$this->input->post('country');
						}else{
							$country_id="";
						}
						if($country_id=="" )
						{
							
							$country_id=$this->session->userdata("country_id");
						}
						else
						{
							
							$this->session->set_userdata("country_id",$country_id);
						   
						}
						if($country_id !=""){
							$condi=array('delete_status'=>0,
							'co_id'=>$country_id);
						}
						else{
							$condi=array('delete_status'=>0
							);
						}
						$list = $this->model->get_all('m_country', array('co_id'), $condi);
						$count=count($list);
						$this->data['links']=get_pagination(base_url(). "country/search_result/country", $count, $this->per_page, 4);
    					$select=array('co_id','name','status');
    					$this->data['table_rows'] =  $this->model->pagination_get_all('m_country',$select, $condi,$this->per_page, $page,'co_id','ASC');
    					$this->load->view('country/ajax_list', $this->data);
    					break;

					case 'state':
						if($_POST)
						{ 
							$country_id=$this->input->post('country');
							$state_id=$this->input->post('state');
						}else{
							$country_id="";
							$state_id="";
						}
						if($country_id==""  && $state_id=="")
						{
							
							$country_id=$this->session->userdata("country_id");
							$state_id=$this->session->userdata("state_id");
						}
						else
						{
							
							$this->session->set_userdata("state_id",$state_id);
							$this->session->set_userdata("country_id",$country_id);
						   
						}
						if($country_id !="" && $state_id !==""){
							$condi=array(
								'delete'=>0,
								'id'=>$state_id
							);
						}
						else if($country_id =="" && $state_id ==""){
							$condi=array(
								'delete'=>0
							);
						}
						else if($country_id !="" && $state_id =="")
						{
							$condi=array(
								'delete'=>0,
								'country_id'=>$country_id
							);
						}
						$list = $this->model->get_all('m_state', array('id'), $condi);
						$count=count($list);
						$this->data['links']=get_pagination(base_url(). "country/search_result/state", $count, $this->per_page, 4);
						$select=array('id','name','country_id','status','created_at');
						$this->data['table_rows'] =  $this->model->pagination_get_all('m_state',$select, $condi,$this->per_page, $page,'id','ASC');
						$this->load->view('state/ajax_list', $this->data);
						break;

						case 'city':
							
						if($_POST)
						{
							
							$country_id=$this->input->post('country');
							$state_id=$this->input->post('state');
							$city_id=$this->input->post('city');
						}else{
							$country_id="";
							$state_id="";
							$city_id="";
						}
						if($country_id==""  && $state_id=="" && $city_id=="")
						{
							
							$country_id=$this->session->userdata("country_id");
						
							$state_id=$this->session->userdata("state_id");
							$city_id=$this->session->userdata("city_id");
						}
						else
						{
							
							$this->session->set_userdata("city_id",$city_id);
						
							$this->session->set_userdata("state_id",$state_id);
							$this->session->set_userdata("country_id",$country_id);
						   
						}
						
							break;
				}
		}
	// ---------------------------------search----------------------------
		function search_list() { 	

			$type=$this->input->post('type');

			$page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;
			switch($type){
				case 'country':
					$condi = array('delete_status'=>'0');
					$this->data['title']='Country';
					$select=array('co_id','name','nicename','status');
					$this->data['table_rows'] = $result = $this->model->get_all_by_order('m_country',$select, $condi,'co_id','ASC');
					$this->load->view('layout/header_view', $this->data);
					$this->load->view('layout/sidebar_view');
					$this->load->view('country/index');
					$this->load->view('layout/footer_view');
					break;
				case 'state':
					
					if($_POST)
						{ 
							$country_id=$this->input->post('country');
							$state_id=$this->input->post('state');
						}else{
							$country_id="";
							$state_id="";
						}
						if($country_id==""  && $state_id=="")
						{
							
							$country_id=$this->session->userdata("country_id");
							$state_id=$this->session->userdata("state_id");
						}
						else
						{
							
							$this->session->set_userdata("state_id",$state_id);
							$this->session->set_userdata("country_id",$country_id);
						   
						}
						if($country_id !="" && $state_id !=""){
							$condi = array(
								'delete'=>'0',
								'id'=>$state_id
							);
						}
						else if($country_id == ""){
							$condi = array(
								'delete'=>'0'
							);
						}
						else if($country_id != "" && $state_id ==""){
							$condi = array(
								'delete'=>'0',
								'country_id'=>$country_id
							);
						}
						
						$list = $this->model->get_all('m_state', array('id'), $condi);
						$count=count($list);
						
					$datas['links']=get_pagination(base_url(). "country/search_list/state", $count, $this->per_page, 4);
					$select=array('id','name','country_id','status','created_at');
					$this->data['table_rows'] =  $this->model->pagination_get_all('m_state',$select, $condi,$this->per_page, $page,'id','ASC');
					$this->load->view('state/ajax_list', $this->data);
					break;
					case 'city':
					   
						if($_POST)
						{
							
							$country_id=$this->input->post('country');
							$state_id=$this->input->post('state');
							$city_id=$this->input->post('city');
							
						}else{
							$country_id="";
							$state_id="";
							$city_id="";
						}
						if($country_id==""  && $state_id=="" && $city_id=="")
						{
							
							$country_id=$this->session->userdata("country_id");
						
							$state_id=$this->session->userdata("state_id");
							$city_id=$this->session->userdata("city_id");
						}
						else
						{
							
							$this->session->set_userdata("city_id",$city_id);
						
							$this->session->set_userdata("state_id",$state_id);
							$this->session->set_userdata("country_id",$country_id);
						   
						}
						if($country_id !="" && $state_id !="" && $city_id !=""){
							$condi = array(
								'delete'=>'0',
								
								'ci_id'=>$city_id
							);
						}
						else if($country_id =="" && $state_id !="" && $city_id !=""){
							$condi = array(
								'delete'=>'0',
								'ci_id'=>$city_id
							);
						}
						else if($country_id =="" && $state_id =="" && $city_id !=""){
							$condi = array(
								'delete'=>'0',
								'ci_id'=>$city_id
							);
						}
						else if($country_id !="" && $state_id !="" && $city_id ==""){
							$condi = array(
								'delete'=>'0',
								'state_id'=>$state_id,
								'country_id'=>$country_id
								
							);
						}
						else if($country_id !="" && $state_id =="" && $city_id ==""){
							$condi = array(
								'delete'=>'0',
								'country_id'=>$country_id,
								
							);
						}
				
						$list = $this->model->get_all('m_city', array('ci_id'), $condi);
						$count=count($list);
					
						$datas['links']=get_pagination(base_url(). "country/search_list/state", $count, $this->per_page, 4);
							$select=array('ci_id','name','state_id','country_id','status','created_at');
							$this->data['table_rows'] =  $this->model->pagination_get_all('m_city',$select, $condi, $this->per_page, $page,'ci_id','ASC');
							
							$this->load->view('city/ajax_list',$this->data);
							
						break;
	
			}
		
		}

		function status($id, $status, $type){
			if($type=='country'){
				$condi=array('co_id'=>$id);
				$table='m_country';
				$redirect='country/index/country';
			}
			if($type=='state'){
				$condi=array('id'=>$id);
				$table='m_state';
				$redirect='country/index/state';
			}
			if($type=='city'){
				$condi=array('ci_id'=>$id);
				$table='m_city';
				$redirect='country/index/city';
			}
			if($status=='0'){
				$field=array('status'=>1);	
			}
			else{
				$field=array('status'=>0);		
			   
			}
			$this->model->alter($table ,$condi ,$field);		
			redirect($redirect);
			
		}

	function drop($type, $id){
	 
	    switch($type){
	        case 'country':
	            $condi=array('co_id'=>$id);
			    $fields=array('delete_status'=>'1');
			    	$this->model->alter('m_country', $condi, $fields);
            		$this->session->set_flashdata('success_msg', 'Deleted successfully.');
            		redirect('country/index/country');
			
	            break;
	       case 'state':
	           	$condi=array('id'=>$id);
			    $fields=array('delete'=>'1');
			    $this->model->alter('m_state', $condi, $fields);
            		$this->session->set_flashdata('success_msg', 'Deleted successfully.');
            		redirect('country/index/state');
	           break;
	       case 'city':
	           	$condi=array('ci_id'=>$id);
			    $fields=array('delete'=>'1');
			    $this->model->alter('m_city', $condi, $fields);
            		$this->session->set_flashdata('success_msg', 'Deleted successfully.');
            		redirect('country/index/city');
	           break;
	    }

	}
	
	function selection(){
        $id=$this->input->post('by_id');
        $mod=$this->input->post('mod');
       
        if($mod=='stateselection'){
            $con=array('country_id'=>$id);
            $data['sta']=$this->model->get_all_by_order('m_state', array('id','name'), $con,'id','ASC');
            $this->load->view('country/stateselection',$data);
        }
        if($mod=='cityselection'){
            $con=array('state_id'=>$id);
            $data['cit']=$this->model->get_all_by_order('m_city',array('ci_id','name'),$con,'ci_id','ASC');
            $this->load->view('country/cityselection',$data);
        }
	}
	

	
	function clear_cache() {
		$this->output->set_header("Cache-Control: no-store, no-cache, must-revalidate, no-transform, max-age=0, post-check=0, pre-check=0");
        $this->output->set_header("Pragma: no-cache");
    }
} ?>
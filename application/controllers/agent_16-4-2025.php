<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Agent extends CI_Controller 
{
    var $per_page=5;
    var $title;

    public function __construct()
    {
        parent::__construct();
        
        $this->load->library('form_validation');
        $this->load->model('admin_model');
        $this->load->model('agent_model', 'model');
        $this->load->helper('array');
        $this->load->helper('file_helper');
        $this->load->helper('pagination');
        $language = $this->session->userdata('site_lang') ?? 'english';
        $this->lang->load('sidemenu', $language);
        $this->lang->load('common', $language);
        $this->lang->load('activity', $language);
        $datas['title'] = $this->title;
        $this->clear_cache(); 
    }

    function index(){
        $datas['title']='Login';  
	    $this->load->view('login/agent_login',$datas);
    }

    function login(){
		
			$this->form_validation->set_rules('name', 'Name', 'trim|required|xss_clean');
			$this->form_validation->set_rules('password', 'Password','trim|required|xss_clean|callback_check_database');		
			
			if($this->form_validation->run() == FALSE)
			{	
				// $datas['val']="";
				// $datas['value']=0;
				$admin=$this->session->userdata('mazaya_in');					
				$datas['adm']=$admin;	
				$this->load->view('login/agent_login',$datas);
			}
			else
			{ 
                $sess_array = array();
				$name =$this->input->post("name");
				$password =md5($this->input->post("password"));
				
				$con=array(
					'agent_username'=>$name,
					'agent_password'=>$password,
					'agent_status'=>'1'
				);
		
				$row = $this->model->login('m_agent', $con);
               
				if(!empty($row)){
                    $dt=date("Y-m-d");
                    $time=date("H:i");
                    if (isset($_SERVER['HTTP_CLIENT_IP']))
                    {
                        $ip = $_SERVER['HTTP_CLIENT_IP'];
                    }
                    else if(isset($_SERVER['HTTP_X_FORWARDED_FOR']))
                    {
                        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
                    }
                    else if(isset($_SERVER['HTTP_X_FORWARDED']))
                    {
                        $ip = $_SERVER['HTTP_X_FORWARDED'];
                    }
                    else if(isset($_SERVER['HTTP_FORWARDED_FOR']))
                    {
                        $ip = $_SERVER['HTTP_FORWARDED_FOR'];
                    }
                    else if(isset($_SERVER['HTTP_FORWARDED']))
                    {
                        $ip = $_SERVER['HTTP_FORWARDED'];
                    }
                    else if(isset($_SERVER['REMOTE_ADDR']))
                    {
                        $ip = $_SERVER['REMOTE_ADDR'];
                    }
                    else
                    {
                        $ip = "0.0.0.0";
                    }
			
					$sess_array = array(
						'admin_id' => $row->agent_id,
						'admin_name' => $row->agent_name,
						'admin_type'=>$row->agent_type,//now agent
						'admin_email' => $row->agent_email , 
						'ip_addrs' => $ip);
								
                        $this->session->set_userdata('mazaya_in', $sess_array);
                        $admin=$this->session->userdata('mazaya_in');
					
					    $datas['adm']=$admin;
					    $postdata=array(
						'admin_login_name'=>$row->agent_name,
						'admin_type'=>$row->agent_type,
						'admin_name'=>$row->agent_name,
						'login_date'=>$dt,
						'login_time'=>$time, 
						'ip_address'=>$ip);
						$this->admin_model->insert("m_staff_login_history",$postdata);
								//$this->setup_session();	
							
                            $this->session->set_flashdata('success_msg', 'Successfully logged in');
							redirect('agent/dashboard');
					}
                    else{
                        $this->session->set_flashdata('error_msg', 'Invalid User Details.');
                        redirect('agent');
                    }//not empty
                }// validation
				
	}

    function dashboard(){
        if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
        $condi=array('agent_id'=>$admin['admin_id']);
        $select=array('agent_access');
		$get_row=$this->model->get_row_by_id('m_agent', $select, $condi);
        $datas['get_row']=$get_row;
		$datas['login_name']=$admin['admin_id'];
		$datas['title']="Dashboard";
		$datas['admin_type']=$admin['admin_type'];
		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view', $datas);
		$this->load->view('dashboard/dashboard',$datas);
		//$this->load->view('dashboard/footer_dashboard',$data);
		$this->load->view('layout/footer_view');
    }

    function list()
    {
        $admin = $this->session->userdata('mazaya_in'); 
        $datas['adm'] = $admin;
        $datas['title'] = $this->title;
    $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $condi = array('deleted_status'=>'0');  

        $select = array(
            'agent_id',
            'agent_name', 
            'agent_email',
            'agent_phone',
            'agent_created_at',
            'agent_access',
            'agent_status');
        $rows= $this->model->get_all_by_order('m_agent', $select, $condi, 'agent_id', 'DESC');
       
        $count=count($rows); 
        $datas['links']=get_pagination(base_url(). "agent/ajax_list/", $count, $this->per_page, 3);
        $get_pagination_result=$this->model->pagination_get_all('m_agent', $select, $condi, $this->per_page, $page,'agent_id','DESC');
  
        $datas['table_rows']=$get_pagination_result; 
        $this->load->view('layout/header_view', $datas);
        $this->load->view('layout/sidebar_view', $datas);
        $this->load->view('agent/index', $datas);
        $this->load->view('layout/footer_view');
    }
    
      function ajax_list()
    {
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;

        $condi = array('deleted_status'=>'0');  

        $select = array('agent_id','agent_name', 'agent_email', 'agent_phone', 'agent_created_at','agent_access','agent_status');
        $rows= $this->model->get_all_by_order('m_agent', $select, $condi, 'agent_id', 'DESC');
       
        $count=count($rows); 
        $datas['links']=get_pagination(base_url(). "agent/ajax_list/", $count, $this->per_page, 3);
        $get_pagination_result=$this->model->pagination_get_all('m_agent', $select, $condi, $this->per_page, $page,'agent_id','DESC');
  
        $datas['table_rows']=$get_pagination_result; 
       
        $this->load->view('agent/ajax_list', $datas);
      
    }

	function add()
	{
		if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh'); 
        }
         $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
        $datas['title'] = $this->title;
        $datas['modules_listing']=modules_listing(); 
     
       
        $this->load->view('layout/header_view', $datas);
        $this->load->view('layout/sidebar_view', $datas);
        $this->load->view('agent/create',$datas);
        $this->load->view('layout/footer_view');
    }

    function insert(){
    
       	if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh'); 
        }
         $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
        $datas['title'] = $this->title;
        $datas['modules_listing']=modules_listing();
        $this->form_validation->set_rules('agent_name', 'Agent Name','trim|required|xss_clean');
		  $this->form_validation->set_rules('agent_email', 'Email', 'trim|required|valid_email|is_unique[m_agent.agent_email]');
		  
		 $this->form_validation->set_rules('agent_phone', 'Phone','trim|required|numeric|xss_clean');
         $this->form_validation->set_rules('agent_address', 'Address','trim|required|xss_clean');
          $this->form_validation->set_rules('agent_username', 'Username', 'trim|required|is_unique[m_agent.agent_username]');

         if($this->form_validation->run() == FALSE) { 
			$data['errors']=validation_errors();
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
			$this->load->view('agent/create',$datas);
			$this->load->view('layout/footer_view');
		}
		else { 
		    $agent_username=trim($this->input->post('agent_username'));
		     $agent_email= trim($this->input->post('agent_email'));
		    $agent_password=md5('sys123');
		    /*---------------check username exists -------------------*/
		        $check_condi=array('agent_username'=>$agent_username);
		        $checked_result=$this->model->check_row_exists('m_agent',$check_condi);
    		    if($checked_result > 0){
    		    		$data['error_msg']='Username already exists!';
            			$this->load->view('layout/header_view',$datas);
            			$this->load->view('layout/sidebar_view',$datas);
            			$this->load->view('agent/create',$datas);
            			$this->load->view('layout/footer_view');
    		    }
		    /*----------------------check email exists------------------------*/
		    $checkemail_condi=array('agent_email'=>$agent_email);
		        $checkedemail_result=$this->model->check_row_exists('m_agent',$checkemail_condi);
    		    if($checkedemail_result > 0){
    		    		$data['error_msg']='Email already exists!';
            			$this->load->view('layout/header_view',$datas);
            			$this->load->view('layout/sidebar_view',$datas);
            			$this->load->view('agent/create',$datas);
            			$this->load->view('layout/footer_view');
    		    }
                $agent_access_arr=$this->input->post('agent_access');
                $agent_access_json=json_encode($agent_access_arr);
                $fields=array(
                    'agent_name'=>trim($this->input->post('agent_name')),
                    'agent_email'=>$agent_email,
                    'agent_phone'=>trim($this->input->post('agent_phone')),
                    'agent_address'=>trim($this->input->post('agent_address')),
                    'agent_type'=>'agent',
                    'agent_password'=>$agent_password,
                    'agent_username'=>$agent_username,
                    'agent_access'=>$agent_access_json,
                    'agent_created_at'=>date('Y-m-d h:i:s')
                );
               $id= $this->model->insert_data('m_agent', $fields);
                if( $id ) {;
    				$this->session->set_flashdata('success_msg', 'Entries created successfully.');
    				redirect('agent/edit'."/".$id);
    			} else {
    				$this->session->set_flashdata('warning_msg', 'Something went wrong.');
    				redirect('agent/add');
    			}
		    
        }
    }

    function edit($id){
       
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
       
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
        $datas['modules_listing']=modules_listing();  
        $datas['title'] = $this->title;
        $condi=array('agent_id'=>$id);
        $select=array('agent_id','agent_name', 'agent_email', 'agent_username','agent_phone','agent_address','agent_access');
        $row=$this->model->get_row_by_id('m_agent',$select, $condi);
       
        $datas['row']=$row;
		$this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('agent/edit',$datas);
        $this->load->view('layout/footer_view');

    }

    function update(){
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
       
        $admin=$this->session->userdata('mazaya_in'); 
        $datas['adm']=$admin;
        $datas['title'] = $this->title;
        $id=$this->input->post('pri_id');
        $datas['modules_listing']=modules_listing(); 
        $condi=array('agent_id'=>$id);
        $select=array('agent_id','agent_name', 'agent_email', 'agent_username','agent_phone','agent_address','agent_access');
        $row=$this->model->get_row_by_id('m_agent',$select, $condi);
        $datas['row']=$row;
       $this->form_validation->set_rules('agent_name', 'Agent Name','trim|required|xss_clean');
		$this->form_validation->set_rules('agent_email', 'Email', 'trim|required|valid_email');
		 $this->form_validation->set_rules('agent_phone', 'Phone','trim|required|xss_clean');
         $this->form_validation->set_rules('agent_address', 'Address','trim|required|xss_clean');
         $this->form_validation->set_rules('agent_username', 'Username', 'trim|required|');

         if($this->form_validation->run() == FALSE) { 
			$data['errors']=validation_errors();
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
		 $this->load->view('agent/edit',$datas);
			$this->load->view('layout/footer_view');
		}
		else { 
    		    $agent_username=trim($this->input->post('agent_username'));
    		    $agent_email= trim($this->input->post('agent_email'));
    		   // $agent_password=md5('sys123');
    		   
    		    /*----------------------check email exists------------------------*/
    		    $checkemail_condi=array(
    		        'agent_email'=>$agent_email,
    		        'agent_id !='=>$id
    		        );
    		        $checkedemail_result=$this->model->check_row_exists('m_agent',$checkemail_condi);
    		     
        		    if($checkedemail_result > 0){ 
        		    		$datas['error_msg']='Email already exists!';
                			$this->load->view('layout/header_view',$datas);
                			$this->load->view('layout/sidebar_view',$datas);
                		 $this->load->view('agent/edit',$datas);
                			$this->load->view('layout/footer_view');
        		    }
        		    else{
        		         /*---------------check username exists -------------------*/
    		            $check_condi=array(
    		            'agent_username'=>$agent_username,
    		             'agent_id !='=>$id
    		            );
    		            $checked_result=$this->model->check_row_exists('m_agent',$check_condi);
        		    if($checked_result > 0){
        		    		$datas['error_msg']='Username already exists!';
                			$this->load->view('layout/header_view',$datas);
                			$this->load->view('layout/sidebar_view',$datas);
                		 $this->load->view('agent/edit',$datas);
                			$this->load->view('layout/footer_view');
        		    }
        		    else{
        		    
                            $agent_access_arr=$this->input->post('agent_access');
                            $agent_access_json=json_encode($agent_access_arr);
                            $fields=array(
                                'agent_name'=>trim($this->input->post('agent_name')),
                                'agent_email'=>$agent_email,
                                'agent_phone'=>trim($this->input->post('agent_phone')),
                                'agent_address'=>trim($this->input->post('agent_address')),
                                'agent_type'=>'agent',
                               
                                'agent_username'=>$agent_username,
                                'agent_access'=>$agent_access_json,
                                'agent_updated_at'=>date('Y-m-d h:i:s')
                            );
                       
                       $result=$this->model->alter('m_agent', $condi, $fields);
                        if( $result ) {
            				$this->session->set_flashdata('success_msg', 'Entries updated successfully.');
            				redirect('agent/edit'."/".$id);
            			} else {
            				$this->session->set_flashdata('warning_msg', 'Something went wrong.');
            				redirect('agent/edit'."/".$id);
            			}
            	    }//check username 
            		    
    		        
    		    }//check email

        }


    }
    
    function search_list(){ 
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
           if ($this->input->post()) {
                $name = trim($this->input->post('name', true)); 
                $fdate = $this->input->post('from', true);
                $tdate = $this->input->post('to', true);
            
                $fdate = !empty($fdate) ? $fdate : "";
                $tdate = !empty($tdate) ? $tdate : "";
            
                $this->session->set_userdata(compact('name', 'fdate', 'tdate'));
            } else {
                $name = $this->session->userdata('name') ?? "";
                $fdate = $this->session->userdata('fdate') ?? "";
                $tdate = $this->session->userdata('tdate') ?? "";
            }
        		
        if($name!=""  && $fdate=="" && $tdate=="")
        {
            $con=array(
             'agent_name LIKE' => '%' . $name . '%',
              'deleted_status'=>'0'
            );
        }


        else if($name==""   && $fdate=="" && $tdate=="" )
        {
            $con=array(
             'deleted_status'=>'0'
            );
        }
	
      
        else if($name==""  && $fdate!="" && $tdate!="")
        {
            $con=array(
                'agent_created_at  >='=>$fdate,
                'agent_created_at  <='=>$tdate,
                 'deleted_status'=>'0'
            );
        }
        else if($name!=""   && $fdate!="" && $tdate!="")
        {
            $con=array(
               'agent_name LIKE' => '%' . $name . '%',
                'agent_created_at  >='=>$fdate,
                'agent_created_at  <='=>$tdate,
                 'deleted_status'=>'0'
            );
        }
      
        $select_id=array('agent_id');
        $list =$this->model->get_all("m_agent",$select_id, $con);
        $count=count($list);
      
        $datas['links']=get_pagination(base_url(). "agent/search_list/", $count, $this->per_page, 3);
       
        $select = array(
            'agent_id',
            'agent_name', 
            'agent_email',
            'agent_phone',
            'agent_created_at',
            'agent_access',
            'agent_status');
       
        $get_pagination_result=$this->model->pagination_get_all('m_agent', $select , $con, $this->per_page, $page,'agent_id','DESC');
        $datas['table_rows']=$get_pagination_result;
        $datas['title'] = $this->title;
        $this->load->view('agent/ajax_list', $datas);
    }
    
    
    function status($id, $status){
        $condi=array('agent_id'=>$id);
        if($status=='0'){
            $field=array('agent_status'=>1);	
        }
        else{
            $field=array('agent_status'=>0);		
           
        }
        $this->model->alter('m_agent',$condi ,$field);		
        redirect('agent/list');
        
    }

    function drop($id='')
    {
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
		
		$fields=array('deleted_status'=>1);	
		$condi=array('agent_id'=>$id);
	
		$result=$this->model->alter('m_agent',$condi,$fields);
		if($result) {
			$this->session->set_flashdata('success_msg', 'Deleted Successfully');
			redirect('agent/list');
		}else {
			$this->session->set_flashdata('warning_msg', 'Something went wrong.');
			redirect('agent/list');
		}
	}


    function clear_cache()
    {
    $this->output->set_header("Cache-Control: no-store, no-cache, must-revalidate, no-transform, max-age=0, post-check=0, pre-check=0");
    $this->output->set_header("Pragma: no-cache");
    }

}
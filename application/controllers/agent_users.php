<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class agent_users extends CI_Controller 
{
    var $per_page=5;
    var $title;
    var $profile_img;
    var $allowed_types;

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
        $this->profile_img='../b2c/dev/uploads/profile/agent/';
         $this->allowed_types = 'jpg|JPG|JPEG|jpeg|gif|GIF|png|PNG';
        $this->clear_cache(); 
    }

function list()
    {
        $admin = $this->session->userdata('mazaya_in'); 
        $datas['adm'] = $admin;
      
        $datas['title'] = $this->title;
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $agent_id=get_main_agent_id();
       
        if($admin['admin_type']=='admin'){
            $condi = array(
               
                'deleted_status'=>'0'
            );
            $datas['user_type']='Vendor/Company';  
        }
        else{
            
               if($admin['admin_type']=='1'){
                    $condi = array(
                        'agent_parent_id'=>$agent_id,
                        'deleted_status'=>'0'
                    ); 
               }
            if($admin['admin_type']=='2'){
                $condi = array(
                'agent_parent_id'=>$agent_id,
                'agent_type !='=>'2',
                'deleted_status'=>'0'
                 ); 
               
            }
            $datas['user_type']='users'; 
        }
        

        $select = array(
            'agent_id',
            'agent_name', 
            'agent_username',
            'agent_lastname',
            'agent_access',
            'agent_status','agent_type');
        $rows= $this->model->get_all_by_order('m_agent', $select, $condi, 'agent_id', 'DESC');
        
        $datas['agent_type_array']=agent_type();
        $count=count($rows); 
        $datas['links']=get_pagination(base_url(). "agent_users/ajax_list/", $count, $this->per_page, 3);
        $get_pagination_result=$this->model->pagination_get_all('m_agent', $select, $condi, $this->per_page, $page,'agent_id','DESC');
  
        $datas['table_rows']=$get_pagination_result; 
        $this->load->view('layout/header_view', $datas);
        //$this->load->view('layout/sidebar_view', $datas);
        $this->load->view('agent/index', $datas);
        $this->load->view('layout/footer_view');
    }
    
      function ajax_list()
    {
        $admin = $this->session->userdata('mazaya_in'); 
        $datas['adm'] = $admin;
        $datas['agent_type_array']=agent_type();
        $datas['title'] = $this->title;
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
       $agent_id=get_main_agent_id();

        if($admin['admin_type']=='admin'){
            $condi = array(
               
                'deleted_status'=>'0'
            );
            $datas['user_type']='Vendor/Company';  
        }
        else{
            $condi = array(
                'agent_parent_id'=>$agent_id,
                'deleted_status'=>'0'
            ); 
            $datas['user_type']='users'; 
        }  

        $select = array(
            'agent_id',
            'agent_name', 
            'agent_username',
            'agent_lastname', 
            'agent_access',
            'agent_status','agent_type');
        $rows= $this->model->get_all_by_order('m_agent', $select, $condi, 'agent_id', 'DESC');
       
        $count=count($rows); 
        $datas['links']=get_pagination(base_url(). "agent_users/ajax_list/", $count, $this->per_page, 3);
        $get_pagination_result=$this->model->pagination_get_all('m_agent', $select, $condi, $this->per_page, $page,'agent_id','DESC');
  
        $datas['table_rows']=$get_pagination_result; 
       
        $this->load->view('agent/ajax_list', $datas);
      
    }
    function profile(){
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('agent/index','refresh'); 
        }
         $admin=$this->session->userdata('mazaya_in');
        
        $datas['adm']=$admin;
        $select=array(
            'agent_id', 'agent_name','agent_lastname','agent_username','agent_profile_img'
            );
        $condi=array('agent_id'=>$admin['admin_id']);
        $get_agent_row=$this->model->get_row_by_id('m_agent', $select, $condi);
        $datas['row']=$get_agent_row;
       $datas['profile_image_path']=base_url().$this->profile_img;
       $datas['allowed_types']=$this->allowed_types;
         $this->load->view('layout/header_view', $datas);
        $this->load->view('agent/profile',$datas);
        $this->load->view('layout/footer_view');
    }
    
    function updateProfile(){ 
          if(!$this->session->userdata('mazaya_in'))
        {
            redirect('agent/index','refresh'); 
        }
         $admin=$this->session->userdata('mazaya_in');
        
        $datas['adm']=$admin;
         $pri_id=$this->input->post('pri_id');
         $select=array(
            'agent_id', 'agent_name','agent_lastname','agent_username','agent_profile_img','agent_password'
            );
        $condi=array('agent_id'=>$pri_id);
        $get_agent_row=$this->model->get_row_by_id('m_agent', $select, $condi);
        $datas['row']=$get_agent_row;
        $old_image=$get_agent_row->agent_profile_img;
           $this->form_validation->set_rules('agent_name', 'Agent First Name','trim|required|xss_clean');
        $this->form_validation->set_rules('agent_name2', 'Agent Last Name','trim|required|xss_clean');
          $this->form_validation->set_rules('agent_username', 'Username', 'trim|required');
        $datas['profile_image_path']=$this->profile_img;
         $datas['allowed_types']=$this->allowed_types;
         $old_password=$get_agent_row->agent_password;
         if($this->form_validation->run() == FALSE) { 
			$data['errors']=validation_errors(); print_r(validation_errors());exit;
			$this->load->view('layout/header_view',$datas);
			$this->load->view('agent/profile',$datas);
			$this->load->view('layout/footer_view');
		}
		else { 
		    if (!empty($_FILES['userfile_logo']['name']) ) {    

                    $path = $this->profile_img;
                    $newfilename = rand(1000, 9999) . "_" . str_replace(' ', '_', trim($_FILES['userfile_logo']['name']));

                    $upload_result = handle_file_upload('userfile_logo', $path, $this->allowed_types, '', $newfilename);

             
                    if(empty($upload_result['upload_data']['error'])){
                       if (!empty($old_image) && strtolower($old_image) !== 'NULL') {
                            $delete_result = delete_file($path.$old_image);
                           
                            $profile=$newfilename;
                           
                        }
                    }

                    else{ 
                            $profile = $old_image;
                    }
                }

                else{
                       $profile=$old_image;
                }

          $agent_password=trim($this->input->post('agent_password'));
          $agent_confirm_password=trim($this->input->post('agent_confirm_password'));
         if($agent_password !=" "){
              if($agent_password != $agent_confirm_password){
                  $this->session->set_flashdata('error_msg', 'Confirm Password must be same as Password!.');
                     redirect('agent_users/profile');
              }
              }
         if (!empty($agent_password) && md5($agent_password) != $old_password) {
            if (empty($agent_confirm_password)) {
                $this->session->set_flashdata('error_msg', 'Please enter confirm password.');
                redirect('agent_users/profile');
            }
        
            if ($agent_password != $agent_confirm_password) {
                $this->session->set_flashdata('error_msg', 'Confirm Password must be same as Password!');
                redirect('agent_users/profile');
            }
        }
         
       
		   $agent_username=trim($this->input->post('agent_username'));
          $check_condi=array(
	            'agent_username'=>$agent_username,
	             'agent_id !='=>$pri_id
	            );
	            $checked_result=$this->model->check_row_exists('m_agent',$check_condi);
	          
                if ($checked_result) {
                    $this->session->set_flashdata('error_msg', 'Username already exists.');
                    redirect('agent/profile');
                }
		    else{
             $condi=array('agent_id'=>$pri_id);
             $fields=array(
                        'agent_name'=>trim($this->input->post('agent_name')),
                         'agent_lastname'=>trim($this->input->post('agent_name2')),
                        'agent_username'=>$agent_username,
                        'agent_profile_img'=>$profile,
                        'agent_updated_at'=>date('Y-m-d h:i:s')
                    );
                   
                     if (!empty($agent_password)) {
                          $agent_password=md5($agent_password);
                                $fields['agent_password'] = $agent_password;
                            }
                          
                           
              $result=$this->model->alter('m_agent', $condi, $fields);
                if( $result ) {;
    				$this->session->set_flashdata('success_msg', 'profile updated successfully.');
    				redirect('agent_users/profile');
    			} else {
    				$this->session->set_flashdata('warning_msg', 'Something went wrong.');
    				redirect('agent_users/profile');
    			}
		    }//username check
 
		}//vaidation
    }

    
	function add()
	{
		if(!$this->session->userdata('mazaya_in'))
        {
            redirect('agent/index','refresh'); 
        }
         $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
        $datas['utype']=$admin['admin_type'];
        $agent_type_array=agent_type();
        
        if($admin['admin_type']=='admin'){
            $datas['user_type']='agent';
        }
        else{
            switch($admin['admin_type']){
                case '1':
                    $filtered_usertype_array = array_values(array_filter($agent_type_array, function($item) {
                        return $item['id'] != 1;
                    }));
                break;
                case '2':
                    $filtered_usertype_array = array_values(array_filter($agent_type_array, function($item) {
                        return $item['id'] != 1 && $item['id'] != 2;
                    }));
                    break;


            }
            foreach($agent_type_array as $type){
                $datas['user_type']='users';
            }
        }
        
    
       $datas['agent_type_array']=$filtered_usertype_array;
        $datas['title'] = $this->title;
        $datas['modules_listing']=modules_listing();
        $this->load->view('layout/header_view', $datas);
        //$this->load->view('layout/sidebar_view', $datas);
        $this->load->view('agent/create',$datas);
        $this->load->view('layout/footer_view');
    }

    function insert(){
    
       	if(!$this->session->userdata('mazaya_in'))
        {
            redirect('agent/index','refresh'); 
        }
         $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
        $agent_type_array=agent_type();
        if($admin['admin_type']=='admin'){
            $datas['user_type']='agent';
        }
        else{
            switch($admin['admin_type']){
                case '1':
                    $filtered_usertype_array = array_values(array_filter($agent_type_array, function($item) {
                        return $item['id'] != 1;
                    }));
                break;
                case '2':
                    $filtered_usertype_array = array_values(array_filter($agent_type_array, function($item) {
                        return $item['id'] != 1 && $item['id'] != 2;
                    }));
                    break;


            }
            foreach($agent_type_array as $type){
                $datas['user_type']='users';
            }
        }
    
       $datas['agent_type_array']=$filtered_usertype_array;
        $datas['title'] = $this->title;
        $datas['modules_listing']=modules_listing();
        $this->form_validation->set_rules('agent_name', 'Agent First Name','trim|required|xss_clean');
        $this->form_validation->set_rules('agent_name2', 'Agent Last Name','trim|required|xss_clean');
		  $this->form_validation->set_rules('agent_password', 'Password', 'trim|required');
		  $this->form_validation->set_rules('usertype', 'User Type','trim|required|xss_clean');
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
		   
		    // $agent_email= trim($this->input->post('agent_email'));
		  // $agent_password=md5('sys123');
		  $agent_password=trim($this->input->post('agent_password'));
		   $agent_password=md5($agent_password);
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
		   
               // $agent_access_arr=$this->input->post('agent_access');
             
               $get_agent_row=$this->model->get_row_by_id('m_agent',array('agent_access'), array('agent_id'=>$admin['admin_id']));
               $agent_access_json=$get_agent_row->agent_access;
                 $agent_id=get_main_agent_id();
                $fields=array(
                    'agent_name'=>trim($this->input->post('agent_name')),
                    'agent_type'=>$this->input->post('usertype'),
                    'agent_lastname'=>trim($this->input->post('agent_name2')),
                    'agent_parent_Id'=>$agent_id,
                    'agent_password'=>$agent_password,
                    'agent_username'=>$agent_username,
                    'agent_access'=>$agent_access_json,
                    'agent_created_at'=>date('Y-m-d h:i:s')
                );
              
               $id= $this->model->insert_data('m_agent', $fields);
                if( $id ) {;
    				$this->session->set_flashdata('success_msg', 'Entries created successfully.');
    				redirect('agent_users/list');
    			} else {
    				$this->session->set_flashdata('warning_msg', 'Something went wrong.');
    				redirect('agent_users/add');
    			}
		    
        }
    }

    function edit($id){
       
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('agent/index','refresh');
        }
       
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
        $datas['admin_type']=$admin['admin_type'];
        $agent_type_array=agent_type();
        if($admin['admin_type']=='admin'){
            $datas['user_type']='agent';
            
        }
        else{
            foreach($agent_type_array as $type){
                $datas['user_type']='users';
            }
        }
        $datas['modules_listing']=modules_listing(); 
      
        if($admin['admin_type']=='admin'){
            $datas['user_type']='agent';
        }
        else{
            switch($admin['admin_type']){
                case '1':
                    $filtered_usertype_array = array_values(array_filter($agent_type_array, function($item) {
                        return $item['id'] != 1;
                    }));
                break;
                case '2':
                    $filtered_usertype_array = array_values(array_filter($agent_type_array, function($item) {
                        return $item['id'] != 1 && $item['id'] != 2;
                    }));
                    break;


            }
            foreach($agent_type_array as $type){
                $datas['user_type']='users';
            }
        } 
        $datas['title'] = $this->title;
        $condi=array('agent_id'=>$id);
        $select=array(
            'agent_id',
        'agent_name', 
        'agent_lastname',
       // 'agent_email', 
        'agent_username',
       // 'agent_phone',
       // 'agent_address',
        'agent_access',
    'agent_type');
        $row=$this->model->get_row_by_id('m_agent',$select, $condi);
        $agent_type_array=agent_type();
        if($admin['admin_type']=='admin'){
            $datas['user_type']='agent';
        }
        else{
            foreach($agent_type_array as $type){
                $datas['user_type']='users';
            }
        }
        $filtered_usertype_array = array_values(array_filter($agent_type_array, function($item) {
            return $item['id'] != 1;
        }));
    
       $datas['agent_type_array']=$filtered_usertype_array;
        $datas['row']=$row;
		$this->load->view('layout/header_view',$datas);
        // $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('agent/edit',$datas);
        $this->load->view('layout/footer_view');

    }

    function update(){
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('agent/index','refresh');
        }
       
        $admin=$this->session->userdata('mazaya_in'); 
        $datas['adm']=$admin;
        $agent_type_array=agent_type();
        if($admin['admin_type']=='admin'){
            $datas['user_type']='agent';
        }
        else{
            switch($admin['admin_type']){
                case '1':
                    $filtered_usertype_array = array_values(array_filter($agent_type_array, function($item) {
                        return $item['id'] != 1;
                    }));
                break;
                case '2':
                    $filtered_usertype_array = array_values(array_filter($agent_type_array, function($item) {
                        return $item['id'] != 1 && $item['id'] != 2;
                    }));
                    break;


            }
            foreach($agent_type_array as $type){
                $datas['user_type']='users';
            }
        }
    
       $datas['agent_type_array']=$filtered_usertype_array;
        $datas['title'] = $this->title;
        $id=$this->input->post('pri_id');
        $datas['modules_listing']=modules_listing(); 
        $condi=array('agent_id'=>$id);
        $select=array(
            'agent_id',
          'agent_name', 
        'agent_lastname',
        'agent_username',
        'agent_access',
        'agent_type');
        $row=$this->model->get_row_by_id('m_agent',$select, $condi);
        $datas['row']=$row;
       $this->form_validation->set_rules('agent_name', 'Agent First Name','trim|required|xss_clean');
        $this->form_validation->set_rules('agent_name2', 'Agent Last Name','trim|required|xss_clean');
       $this->form_validation->set_rules('usertype', 'User Type','trim|required|xss_clean');
         $this->form_validation->set_rules('agent_username', 'Username', 'trim|required|');

         if($this->form_validation->run() == FALSE) { 
			$data['errors']=validation_errors();
			$this->load->view('layout/header_view',$datas);
		
		 $this->load->view('agent/edit',$datas);
			$this->load->view('layout/footer_view');
		}
		else { 
    		    $agent_username=trim($this->input->post('agent_username'));
    		   // $agent_email= trim($this->input->post('agent_email'));
    		   // $agent_password=md5('sys123');
    		    $agent_password=trim($this->input->post('agent_password'));
    		    

    		            $check_condi=array(
    		            'agent_username'=>$agent_username,
    		             'agent_id !='=>$id
    		            );
    		            $checked_result=$this->model->check_row_exists('m_agent',$check_condi);
                        if ($checked_result) {
                            $this->session->set_flashdata('error_msg', 'Username already exists.');
                            redirect('agent/edit/'.$id);
                        }
        		    else{
        		    
                          
                        $get_agent_row=$this->model->get_row_by_id('m_agent',array('agent_access'), array('agent_id'=>$admin['admin_id']));
                        $agent_id=get_main_agent_id();
                        $agent_access_json=$get_agent_row->agent_access;
                           $fields = array(
                                'agent_name'       => trim($this->input->post('agent_name')),
                                'agent_lastname'   => trim($this->input->post('agent_name2')),
                                'agent_type'       => $this->input->post('usertype'),
                                'agent_parent_Id'  => $agent_id,
                                'agent_username'   => $agent_username,
                                'agent_access'     => $agent_access_json,
                                'agent_updated_at' => date('Y-m-d h:i:s')
                            );
                            
                            if (!empty($agent_password)) {
                                $agent_password=md5($agent_password);
                                $fields['agent_password'] = $agent_password;
                            }
                       $result=$this->model->alter('m_agent', $condi, $fields);
                        if( $result ) {
            				$this->session->set_flashdata('success_msg', 'Entries updated successfully.');
            				redirect('agent_users/list');
            			} else {
            				$this->session->set_flashdata('warning_msg', 'Something went wrong.');
            				redirect('agent_users/list');
            			}
            	    }//check username 
            		    
    		    

        }


    }//functions
    function status($id, $status){
        $condi=array('agent_id'=>$id);
        if($status=='0'){
            $field=array('agent_status'=>1);	
        }
        else{
            $field=array('agent_status'=>0);		
           
        }
        $this->model->alter('m_agent',$condi ,$field);		
        redirect('agent_users/list');
        
    }

    function drop($id='')
    {
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('agent/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
		
		$fields=array('deleted_status'=>1);	
		$condi=array('agent_id'=>$id);
	
		$result=$this->model->alter('m_agent',$condi,$fields);
		if($result) {
			$this->session->set_flashdata('success_msg', 'Deleted Successfully');
			redirect('agent_users/list');
		}else {
			$this->session->set_flashdata('warning_msg', 'Something went wrong.');
			redirect('agent_users/list');
		}
	}
	function password_generator(){
	    $data['password']=generateStrongPassword();
	    header('Content-Type: application/json');
        echo json_encode($data);
	    
	}

    function clear_cache()
    {
    $this->output->set_header("Cache-Control: no-store, no-cache, must-revalidate, no-transform, max-age=0, post-check=0, pre-check=0");
    $this->output->set_header("Pragma: no-cache");
    }
}?>
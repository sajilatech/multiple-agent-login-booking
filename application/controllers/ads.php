<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Ads extends CI_Controller 
{
    var $per_page=10;
    var $title; 
    var $extarray;
    public $image_path;
    public function __construct()
    {
        parent::__construct();
        
        $this->load->library('form_validation');
        $this->load->model('common_model', 'model');
        $this->load->helper('array');
        $this->load->helper('file_helper');
        $this->load->helper('pagination');
        
        $language = $this->session->userdata('site_lang') ?? 'english';
        $this->lang->load('sidemenu', $language);
        $this->lang->load('common', $language);
        $this->lang->load('activity', $language);
        $this->title='Ads';
        $this->image_path = '../b2c/dev/uploads/ads/';
        $this->extarray = 'jpg|JPG|JPEG|jpeg|gif|GIF|png|PNG';
        
        if (!$this->session->userdata('mazaya_in')) {
            redirect('madmin/index', 'refresh');
        }

        $this->clear_cache(); 
    }

    function index()
    {
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $admin = $this->session->userdata('mazaya_in'); 
        $datas['adm'] = $admin;
        $datas['module_array']=module_array(); 
        $datas['title'] = $this->title;
       
        $condi = array('ad_deleted'=>'0');  
        $datas['module_array']=module_array();
        
        $select = array(
            'ad_id',
            'ad_title',
            'ad_module', 
            'ad_link',
            'ad_image',
            'ad_priority',
            'ad_status');
        $rows= $this->model->get_all_by_order('ads', $select, $condi, 'ad_id', 'DESC');
        $count=count($rows); 
        $datas['links']=get_pagination(base_url(). "ads/ajax_list/", $count, $this->per_page, 3);
        $get_pagination_result=$this->model->pagination_get_all('ads', $select, $condi, $this->per_page, $page,'ad_id','DESC');
        $datas['image_path'] =$this->image_path;
       
        $datas['table_rows']=$get_pagination_result; 
        $this->load->view('layout/header_view', $datas);
        $this->load->view('layout/sidebar_view', $datas);
        $this->load->view('ads/index', $datas);
        $this->load->view('layout/footer_view');
    }

    function add()
	{
		if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh'); 
        }
        $datas['module_array']=module_array();
    
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
         $datas['title']=$this->title;
        $this->load->view('layout/header_view', $datas);
        $this->load->view('layout/sidebar_view', $datas);
        $this->load->view('ads/create',$datas);
        $this->load->view('layout/footer_view');
    }
    
    function insert(){
        $this->form_validation->set_rules('ad_title', 'ADS Name','trim|required|xss_clean');
		$this->form_validation->set_rules('ad_link', 'ADS Link','trim|required|xss_clean');
		 $this->form_validation->set_rules('ad_priority', 'ADS Priority','trim|required|xss_clean');
         $datas['module_array']=module_array();
        $datas['title']=$this->title;
         if($this->form_validation->run() == FALSE) { print_r(validation_errors());exit;
			$data['errors']=validation_errors();
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
			$this->load->view('ads/create',$data);
			$this->load->view('layout/footer_view');
		}
		else { 
          
            if (!empty($_FILES['userfile']['name']) ) { 
                $allowed_types= $this->extarray;
                $ext=pathinfo($_FILES['userfile']['name'], PATHINFO_EXTENSION);
                $randomnumber = rand(123456,654321);
                $newfilename = $randomnumber . "." . $ext ;
                $upload_result= handle_file_upload('userfile',$this->image_path, $allowed_types,'',$newfilename);
                if(empty($upload_result['upload_data']['error'])){
                    
                }
                else{ 
                         $newfilename = "default.jpg";
                     }
            
            }
            else{
               $newfilename = "default.jpg";
            }
           
		   
                $fields=array(
                'ad_title'=>trim($this->input->post('ad_title')),
                'ad_link'=>trim($this->input->post('ad_link')),
                'ad_module'=>trim($this->input->post('ad_module')),
                'ad_image'=> $newfilename,
                'ad_priority'=>trim($this->input->post('ad_priority')),
                'ad_created'=>date('Y-m-d h:i:s')
                );
               
               $id= $this->model->insert_data('ads', $fields);
               
                if( $id ) {;
    				$this->session->set_flashdata('success_msg', 'Entries created successfully.');
    				redirect('ads/edit'."/".$id);
    			} else {
    				$this->session->set_flashdata('warning_msg', 'Something went wrong.');
    				redirect('ads/add');
    			}
		    
        }
    }

    function edit($id){
       
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
       
        $admin=$this->session->userdata('mazaya_in');
       
        $condi=array('ad_id'=>$id);
        $select=array(
            'ad_id',
            'ad_title',
             'ad_image', 
             'ad_link',
             'ad_module','ad_priority','ad_status');
        $row=$this->model->get_row_by_id('ads',$select, $condi);
        $datas['module_array']=module_array();
        $datas['image_path'] =$this->image_path;
        $datas['adm']=$admin;
        $datas['modules_listing']=modules_listing();  
        $datas['title']=$this->title;
        $datas['allowed_types']= $this->extarray;
        $datas['row']=$row;
		$this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('ads/edit',$datas);
        $this->load->view('layout/footer_view');

    }

    function update(){
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
       
        $admin=$this->session->userdata('mazaya_in'); 
        $datas['adm']=$admin;
        $datas['title']=$this->title;
        $datas['allowed_types']= $this->extarray;
        $datas['module_array']=module_array();
        $datas['image_path'] =$this->image_path;
        $id=$this->input->post('pri_id');
        $condi=array('ad_id'=>$id);
        $select=array(
            'ad_id',
            'ad_title',
             'ad_image', 
             'ad_link',
             'ad_module','ad_priority','ad_status');
        $row=$this->model->get_row_by_id('ads',$select, $condi);
        $datas['row']=$row;
        $this->form_validation->set_rules('ad_title', 'ADS Name','trim|required|xss_clean');
		$this->form_validation->set_rules('ad_link', 'ADS Link','trim|required|xss_clean');
		 $this->form_validation->set_rules('ad_priority', 'ADS Priority','trim|required|xss_clean');

         if($this->form_validation->run() == FALSE) { print_r(validation_errors());
			$datas['errors']=validation_errors();
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
			$this->load->view('ads/edit',$datas);
			$this->load->view('layout/footer_view');
		}
		else { 
            if(!empty($row->ad_image)){
                $old_image=$row->ad_image;
            }
            else{
                $old_image='NULL';
            }
           
            if (!empty($_FILES['userfile']['name']) ) { 
                $allowed_types= $this->extarray;
                $ext=pathinfo($_FILES['userfile']['name'], PATHINFO_EXTENSION);
                $randomnumber = rand(123456,654321);
                $newfilename = $randomnumber . "." . $ext ;
                $upload_result= handle_file_upload('userfile',$this->image_path, $allowed_types,'',$newfilename);
                if(empty($upload_result['upload_data']['error'])){
                    
                }
                else{ 
                         $newfilename = $old_image;
                     }
            
            }
            else{
                $newfilename = $old_image;
            }
          
            $fields=array(
                'ad_title'=>trim($this->input->post('ad_title')),
                'ad_link'=>trim($this->input->post('ad_link')),
                'ad_module'=>trim($this->input->post('ad_module')),
                'ad_image'=>$newfilename,
                'ad_priority'=>trim($this->input->post('ad_priority')),
               
                'ad_updated'=>date('Y-m-d h:i:s')
            );
          
           $result=$this->model->alter('ads', $condi, $fields);
            if( $result ) {
				$this->session->set_flashdata('success_msg', 'Entries updated successfully.');
				redirect('ads/edit'."/".$id);
			} else {
				$this->session->set_flashdata('warning_msg', 'Something went wrong.');
				redirect('ads/edit'."/".$id);
			}

        }


    }
    
    function search_list(){ 
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        if($_POST)
        {
            $name=$this->input->post('name');
            $mname=$this->input->post('module_name');
         
			$date1=$this->input->post('from');
			 $date2=$this->input->post('to');
            $time=date("h:i:s");
            if ($date1!='')
            {
                $fdate=$date1;
            }
            else
            {
                $fdate="";
            }
           
            if ($date2!='')
            {
                $tdate=$date2;
            }
            else
            {
                $tdate="";
            }
           
        }
        else
        {
            $name="";
		
            $fdate="";
            $tdate="";
        }
        if($name==""  && $fdate=="" && $tdate=="" &&  $mname =="")
        {
            
            $name=$this->session->userdata("name");
            $mname=$this->session->userdata("mname");
            $fdate=$this->session->userdata("fdate");
            $tdate=$this->session->userdata("tdate");
        }
        else
        {
            
            $this->session->set_userdata("name",$name);
            $this->session->set_userdata("mname",$mname);
            $this->session->set_userdata("fdate",$fdate);
            $this->session->set_userdata("tdate",$tdate);
           
        }
		
		
        if($name!=""  && $fdate=="" && $tdate=="" && $mname=="")
        {
            $con=array(
             'ad_title LIKE' => '%' . trim($name) . '%',
              'ad_deleted'=>'0'
            );
        }
        else if($name==""   && $fdate=="" && $tdate=="" && $mname !="" )
        {
            $con=array(
                'ad_module'=>$mname,
             'ad_deleted'=>'0'
            );
        }

        else if($name==""   && $fdate=="" && $tdate=="" && $mname )
        {
            $con=array(
             'ad_deleted'=>'0'
            );
        }
	
        else if($name!=""  && $fdate=="" && $tdate=="" && $mname!="")
        {
            $con=array(
                'ad_module'=>$mname,
                'ad_title LIKE' => '%' . trim($name) . '%',
                 'ad_deleted'=>'0'
            );
        }
        else if($name==""  && $fdate!="" && $tdate!="" && $mname=="")
        {
            $con=array(
                'ad_created  >='=>$fdate,
                'ad_created  <='=>$tdate,
                 'ad_deleted'=>'0'
            );
        }
        else if($name==""  && $fdate="" && $tdate="" && $mname !="")
        {
            $con=array(
                'ad_created  >='=>$fdate,
                'ad_created  <='=>$tdate,
                'ad_module'=>$mname,
                 'ad_deleted'=>'0'
            );
        }
        else if($name!=""   && $fdate!="" && $tdate!="" && $mname !="" )
        {
            $con=array(
               'ad_title LIKE' => '%' . trim($name) . '%',
               'ad_created  >='=>$fdate,
               'ad_created  <='=>$tdate,
                 'ad_deleted'=>'0'
            );
        }
      
      
        $select_id=array('ad_id');
        $list =$this->model->get_all("ads",$select_id, $con);
       
        $count=count($list);
      
        $datas['links']=get_pagination(base_url(). "ads/search_list/", $count, $this->per_page, 3);
       
        $select = array(
            'ad_id',
            'ad_title',
            'ad_module', 
            'ad_link',
            'ad_image',
            'ad_priority',
            'ad_status');
       
        $get_pagination_result=$this->model->pagination_get_all('ads', $select , $con, $this->per_page, $page,'ad_id','DESC');
        $datas['image_path'] =$this->image_path;
        $datas['table_rows']=$get_pagination_result;
        $this->load->view('ads/ajax_list', $datas);
    }

    public function check_priority() {
        $priority_value = $this->input->post('priority_value');
        $module_name = $this->input->post('module_name');
        $primary_key = $this->input->post('primary_key');
    
       
        if($primary_key !=0){
            $condi = [
                'ad_module' => $module_name,
                'ad_priority' => $priority_value
            ];
        
            $row = $this->model->get_row_by_id('ads', ['ad_id'], $condi);
            if (empty($row) && !empty($priority_value)) {
                $conditions = ['ad_id' => $primary_key];
                $res = $this->model->alter('ads', $conditions, ['ad_priority' => $priority_value]);
        
                if ($res) {
                    $response = [
                        "status" => 'success',
                        "message" => "Successfully Changed the Priority"
                    ];
                } else {
                    $response = [
                        "status" => 'error',
                        "message" => "Failed to update the priority. Please try again."
                    ];
                }
            } else {
                $response = [
                    "status" => 'error',
                    "message" => "Already have the given priority"
                ];
            }
        }
        else{
            $condi = [
                'ad_module' => $module_name,
                'ad_priority' => $priority_value
            ];
        
            $row = $this->model->get_row_by_id('ads', ['ad_id'], $condi);
            if(!empty($row)){
                $response = [
                    "status" => 'error',
                    "message" => "Already have the given priority"
                ];
            }
            else{ $response = [
                "status" => 'success',
                "message" => "The given priority is Available"
            ];}
           
        }
    
        echo json_encode($response);
        exit;
    }
    function ajax_priority_input(){
        $id=$this->input->post('by_id');
        $data['module']=$id;
        $this->load->view('ads/ajax_priority_input',$data);
    }
    
    function status($id, $status){
        $condi=array('ad_id'=>$id);
        if($status=='0'){
            $field=array('ad_status'=>1);	
        }
        else{
            $field=array('ad_status'=>0);		
           
        }
        $this->model->alter('ads',$condi ,$field);		
        redirect('ads');
        
    }

    function drop($id='')
    {
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
		
		$fields=array('ad_deleted'=>1);	
		$condi=array('ad_id'=>$id);
	
		$result=$this->model->alter('ads',$condi,$fields);
		if($result) {
			$this->session->set_flashdata('success_msg', 'Deleted Successfully');
			redirect('ads');
		}else {
			$this->session->set_flashdata('warning_msg', 'Something went wrong.');
			redirect('ads');
		}
	}


    function clear_cache()
    {
    $this->output->set_header("Cache-Control: no-store, no-cache, must-revalidate, no-transform, max-age=0, post-check=0, pre-check=0");
    $this->output->set_header("Pragma: no-cache");
    }

      
    }
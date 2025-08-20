<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Restaurant extends CI_Controller 
{
		public $from;
		public $head;
		public $mailConfig;
        var $per_page=10;
        var $title;
        var $image_path;
        var $multiple_image_path;
        var $allowed_types;

	public function __construct()
	{
		parent::__construct();
       
        $this->load->model('common_model','model');
        $this->load->library('form_validation');
		$this->load->model('admin_model');
        $this->load->helper('file_helper');
        $this->load->helper('array');
        $this->load->helper('pagination_helper');
		$this->load->helper('url');
        $language = $this->session->userdata('site_lang') ?? 'english';
        $this->lang->load('sidemenu', $language);
        $this->lang->load('common', $language);
        $this->lang->load('activity', $language);
        $this->title='Restaurant';
        $this->image_path = "../b2c/dev/uploads/restaurant/featured/";
        $this->multiple_image_path = "../b2c/dev/uploads/restaurant/multiple/";
        $this->allowed_types='jpg|JPG|JPEG|jpeg|gif|GIF|png|PNG';
    }
    function index(){ 
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
        $datas['title']=$this->title;
         if($admin['admin_type']=='admin'){
                $done_by=0;
               
            }
            else{
               $done_by=$admin['admin_id'];
            }
        $condi=array(
            
             'done_by'=>$done_by,
            'res_delete'=>'0'); 
        $select = array(
            'res_id',
            'res_name', 
            'res_featured_image',
            'res_cuisine_id',
            'res_type_id',	 
           'res_status'
        ); 
        
        $row=$this->model->get_all_by_order('restaurants',$select, $condi,'res_type_id','DESC');
      
        $count=count($row);
        $datas['links']=get_pagination(base_url(). "restaurant/ajax_list/", $count, $this->per_page, 3);
        $get_pagination_result=$this->model->pagination_get_all('restaurants', $select, $condi, $this->per_page, $page,'res_id','DESC');
        $datas['image_path']=$this->image_path;
        $datas['table_rows']=$get_pagination_result;
        $this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('restaurant/index',$datas);
        $this->load->view('layout/footer_view');
    }
    
     function ajax_list(){ 
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
        $datas['image_path']=$this->image_path;
        $datas['title']=$this->title;
         if($admin['admin_type']=='admin'){
                $done_by=0;
               
            }
            else{
               $done_by=$admin['admin_id'];
            }
        $condi=array(
            
             'done_by'=>$done_by,
            'res_delete'=>'0'); 
        $select = array(
            'res_id',
            'res_name', 
            'res_featured_image',
            'res_cuisine_id',
            'res_type_id',	 
           'res_status'
        ); 
        
        $row=$this->model->get_all_by_order('restaurants',$select, $condi,'res_id','DESC');
        $count=count($row);
        $datas['links']=get_pagination(base_url(). "restaurant/ajax_list/", $count, $this->per_page, 3);
        $get_pagination_result=$this->model->pagination_get_all('restaurants', $select, $condi, $this->per_page, $page,'res_type_id','DESC');

        $datas['table_rows']=$get_pagination_result;
       
        $this->load->view('restaurant/ajax_list',$datas);
    }

        function create(){
            if(!$this->session->userdata('mazaya_in')){
    
                redirect('madmin/index','refresh');
            }
          
            $admin=$this->session->userdata('mazaya_in');
            $datas['adm']=$admin;
              $datas['days_array']=days_array();
            $datas['page']='main';
            $datas['title']=$this->title;
            $condi=array('res_type_delete'=>0); 
            $select = array(
                'res_type_id', 
                'res_type_name'
            ); 
   
            $datas['restaurants_types']=$this->model->get_all_by_order('res_types',$select, $condi,'res_type_id','ASC');
            $condi2=array('cuisine_delete'=>0); 
            $select2 = array(
                'cuisine_id ', 
                'cuisine_name'
            ); 
   
            $datas['cuisines']=$this->model->get_all_by_order('res_cuisines',$select2, $condi2,'cuisine_id','ASC');
            $condi2=array('res_pref_delete'=>0); 
            $select2 = array(
                'res_pref_id ', 
                'res_pref_name'
            ); 
   
            $datas['preferences']=$this->model->get_all_by_order('res_preferences',$select2, $condi2,'res_pref_id','ASC');
            $this->load->view('layout/header_view',$datas);
            $this->load->view('layout/sidebar_view',$datas);
            $this->load->view('restaurant/add',$datas);
            $this->load->view('layout/footer_view');

        }
        function insert(){
            if(!$this->session->userdata('mazaya_in')){
    
                redirect('madmin/index','refresh');
            }
          
            $admin=$this->session->userdata('mazaya_in');
            $datas['adm']=$admin;
            $this->form_validation->set_rules('name_eng', 'Title in English','trim|required|xss_clean');
            $this->form_validation->set_rules('name_arab', 'Title in Arabic','trim|required|xss_clean');
            $this->form_validation->set_rules('res_type', 'Restaurant Type','trim|required|xss_clean');
            $this->form_validation->set_rules('preference', 'Preference','trim|required|xss_clean');
            $this->form_validation->set_rules('cuisine', 'Cuisine','trim|required|xss_clean');
            $this->form_validation->set_rules('price', 'Price per Seat','trim|required|xss_clean');
            $this->form_validation->set_rules('daily', 'Open Daily or not','trim|required|xss_clean');
            $this->form_validation->set_rules('stime', 'Start Time','trim|required|xss_clean');
            $this->form_validation->set_rules('etime', 'End Time','trim|required|xss_clean');
            $this->form_validation->set_rules('description_eng', 'Description English','trim|required|xss_clean');
            $this->form_validation->set_rules('description_arab', 'Description Arabic','trim|required|xss_clean');
            
            $datas['page']='main';
            $condi=array('res_type_delete'=>0); 
            $select = array(
                'res_type_id', 
                'res_type_name'
            ); 
   
            $datas['restaurants_types']=$this->model->get_all_by_order('res_types',$select, $condi,'res_type_id','ASC');
            $condi2=array('cuisine_delete'=>0); 
            $select2 = array(
                'cuisine_id ', 
                'cuisine_name'
            ); 
            $datas['title']=$this->title;
            $datas['cuisines']=$this->model->get_all_by_order('res_cuisines',$select2, $condi2,'cuisine_id','ASC');
            $condi2=array('res_pref_delete'=>0); 
            $select2 = array(
                'res_pref_id ', 
                'res_pref_name'
            ); 
   
            $datas['preferences']=$this->model->get_all_by_order('res_preferences',$select2, $condi2,'res_pref_id','ASC');
            if($this->form_validation->run() == FALSE) { 
               
                $datas['errors']=validation_errors();
                $this->load->view('layout/header_view',$datas);
                $this->load->view('layout/sidebar_view',$datas);
                $this->load->view('restaurant/add',$datas);
                $this->load->view('layout/footer_view');
            }
            else { 
               
                $days_working_arr=$this->input->post('days_checked');
                if (is_array($days_working_arr)) {
                    $days_working_string = implode(", ", $days_working_arr);
                } else {
                    $days_working_string = ""; 
                }
                if (!empty($_FILES['userfile']['name']) ) { 
                  
                    $ext=pathinfo($_FILES['userfile']['name'], PATHINFO_EXTENSION);
                    $randomnumber = rand(123456,654321);
                    $newfilename = $randomnumber . "." . $ext ;
                    $foractual=$newfilename;
                    $upload_result= handle_file_upload('userfile',$this->image_path, $this->allowed_types,'2048',$newfilename);
                    if(empty($upload_result['upload_data']['error'])){
                        
                    }
                    else{ 
                            $newfilename = NULL;
                        }
                
                }
                else{
                       $newfilename=NULL;
                    }
                   
                 
        
       //--------------------------------multiple images-------------------------
       if (!empty($_FILES['userfile1']['name']))
       {
           $images=$this->input->post('userfile1');
           $file_count=sizeof($_FILES['userfile1']['name']);	
           for($i=0;$i<$file_count;$i++)
           {

               $_FILES['file']['name']     = $_FILES['userfile1']['name'][$i]; 
               $_FILES['file']['type']     = $_FILES['userfile1']['type'][$i]; 
               $_FILES['file']['tmp_name'] = $_FILES['userfile1']['tmp_name'][$i]; 
               $_FILES['file']['error']     = $_FILES['userfile1']['error'][$i]; 
               $_FILES['file']['size']     = $_FILES['userfile1']['size'][$i]; 
               $ext=pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
               $randomnumber = rand(123456,654321);
               $newName = $randomnumber . "." . $ext ;
               $uploadPath = $this->multiple_image_path; 
               $data= handle_file_upload('file',$uploadPath, $this->allowed_types,'0',$newName);
              
               $image_arr[] = array(
                   'id' => $i +1,
                   'image' => $data['upload_data']['file_name'],
                  
               );
               
           }
           $json_images = json_encode($image_arr);
           
       }
       else
       {
           $json_images=NULL;
       }
           /*-------------------DEscription----------------------*/ 
           $name_arr= array(
            'english' => $this->input->post('name_eng'),
            'arabic' => $this->input->post('name_arab')
            );
            $json_name=json_encode($name_arr);   
           $desc_arr= array(
            'english' => $this->input->post('description_eng'),
            'arabic' => $this->input->post('description_arab')
            );
            $json_description=json_encode($desc_arr);
             if($admin['admin_type']=='admin'){
                $done_by=0;
               
            }
            else{
               $done_by=$admin['admin_id'];
            }
       
                $fields=array(
                        'res_name'=> $json_name,
                        'res_desc'=>$json_description,
                        'res_price'=>$this->input->post('price'),
                        'res_daily_not'=>$this->input->post('daily'),
                        'res_days_working'=>$days_working_string,
                        'res_start_time'=>$this->input->post('stime'),
                        'res_end_time'=>$this->input->post('etime'),
                        'res_featured_image'=>$newfilename,
                        'res_images' =>$json_images,
                        'res_cuisine_id'=>$this->input->post('cuisine'),
                        'res_preference_id'=>$this->input->post('preference'),
                        'res_type_id'=>$this->input->post('res_type'),
                        'done_by'=>$done_by,
                        'res_created_at'=>date('Y-m-d h:i:s')
                );  
             
               $id=$this->model->insert_data('restaurants', $fields);
               
               
                if( $id ) {
                    $this->session->set_flashdata('success_msg', 'Entries updated successfully.');
                    redirect('restaurant/edit'."/".$id);
                } else {
                    $this->session->set_flashdata('warning_msg', 'Something went wrong.');
                    redirect('restaurant/edit'."/".$id);
                }
        }//validation else
    }

        function edit($id){
            if(!$this->session->userdata('mazaya_in'))
            {
                redirect('madmin/index','refresh');
            }
           
            $admin=$this->session->userdata('mazaya_in');
            $datas['adm']=$admin;
            $datas['page']='main';
            $datas['image_path']=$this->image_path;
            $datas['multiple_image_path']=$this->multiple_image_path;
            $datas['title']=$this->title;
            $condi1=array('res_type_delete'=>0); 
            $datas['restaurant_id']=$id;
            $select1 = array(
                'res_type_id', 
                'res_type_name'
            ); 
   
            $datas['restaurants_types']=$this->model->get_all_by_order('res_types',$select1, $condi1,'res_type_id','ASC');
            $condi2=array('cuisine_delete'=>0); 
            $select2 = array(
                'cuisine_id ', 
                'cuisine_name'
            ); 
   
            $datas['cuisines']=$this->model->get_all_by_order('res_cuisines',$select2, $condi2,'cuisine_id','ASC');
            $condi3=array('res_pref_delete'=>0); 
            $select3 = array(
                'res_pref_id ', 
                'res_pref_name'
            ); 
   
            $datas['preferences']=$this->model->get_all_by_order('res_preferences',$select3, $condi3,'res_pref_id','ASC');
            $condi=array('res_id'=>$id); 
            $select = array(
                'res_id',
                'res_name', 
                'res_desc', 
                'res_images',
                'res_featured_image',
                'res_cuisine_id',
                'res_type_id',
                'res_preference_id',
                'res_start_time',
                'res_end_time',
                'res_price',
                'res_daily_not',
                'res_days_working' 
            ); 
           
            $row=$this->model->get_row_by_id('restaurants',$select, $condi);
            $datas['days_array']=days_array();
            if (!empty($row->res_days_working)) {
                $res_days_working_array = explode(", ", $row->res_days_working);
            }
            $datas['res_days_working_Arr']=$res_days_working_array;
            $datas['row']=$row;
            $this->load->view('layout/header_view',$datas);
            $this->load->view('layout/sidebar_view',$datas);
            $this->load->view('restaurant/edit',$datas);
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
                $datas['page']='main';
                $datas['image_path']=$this->image_path;
                $datas['multiple_image_path']=$this->multiple_image_path;
                $id=$this->input->post('pri_id');
                $datas['days_array']=days_array();
                $condi1=array('res_type_delete'=>0); 
            $select1 = array(
                'res_type_id', 
                'res_type_name'
            ); 
   
            $datas['restaurants_types']=$this->model->get_all_by_order('res_types',$select1, $condi1,'res_type_id','ASC');
            $condi2=array('cuisine_delete'=>0); 
            $select2 = array(
                'cuisine_id ', 
                'cuisine_name'
            ); 
   
            $datas['cuisines']=$this->model->get_all_by_order('res_cuisines',$select2, $condi2,'cuisine_id','ASC');

            $condi3=array('res_pref_delete'=>0); 
            $select3 = array(
                'res_pref_id ', 
                'res_pref_name'
            ); 
   
            $datas['preferences']=$this->model->get_all_by_order('res_preferences',$select3, $condi3,'res_pref_id','ASC');
            $condi=array('res_id'=>$id); 
            $select = array(
                'res_id',
                'res_name', 
                'res_desc', 
                'res_images',
                'res_featured_image',
                'res_cuisine_id',
                'res_type_id',
                'res_preference_id',
                'res_start_time',
                'res_end_time',
                'res_price',
                'res_daily_not',
                'res_days_working'
                	 
           
            ); 
           
            $row=$this->model->get_row_by_id('restaurants',$select, $condi);
            $datas['row']=$row;
            $this->form_validation->set_rules('name_eng', 'Title in English','trim|required|xss_clean');
            $this->form_validation->set_rules('name_arab', 'Title in Arabic','trim|required|xss_clean');
            $this->form_validation->set_rules('res_type', 'Restaurant Type','trim|required|xss_clean');
            $this->form_validation->set_rules('preference', 'Preference','trim|required|xss_clean');
            $this->form_validation->set_rules('cuisine', 'Cuisine','trim|required|xss_clean');
            $this->form_validation->set_rules('price', 'Price per Seat','trim|required|xss_clean');
            $this->form_validation->set_rules('daily', 'Open Daily or not','trim|required|xss_clean');
            $this->form_validation->set_rules('stime', 'Start Time','trim|required|xss_clean');
            $this->form_validation->set_rules('etime', 'End Time','trim|required|xss_clean');
            $this->form_validation->set_rules('description_eng', 'Description English','trim|required|xss_clean');
            $this->form_validation->set_rules('description_arab', 'Description Arabic','trim|required|xss_clean');
                if($this->form_validation->run() == FALSE) { 
                    $datas['errors']=validation_errors();
                    $this->load->view('layout/header_view',$datas);
                    $this->load->view('layout/sidebar_view',$datas);
                    $this->load->view('restaurant/edit',$datas);
                    $this->load->view('layout/footer_view');
                }
                else { 

                    $days_working_arr=$this->input->post('days_checked');
                    if (is_array($days_working_arr)) {
                        $days_working_string = implode(", ", $days_working_arr);
                    } else {
                        $days_working_string = ""; 
                    }
                    $old_image=$this->input->post('image');
                    if (!empty($_FILES['userfile']['name']) ) { 
                       
                        $ext=pathinfo($_FILES['userfile']['name'], PATHINFO_EXTENSION);
                        $randomnumber = rand(123456,654321);
                        $newfilename = $randomnumber . "." . $ext ;
                        $foractual=$newfilename;
                        $upload_result= handle_file_upload('userfile',$this->image_path, $this->allowed_types,'2048',$newfilename);
                        if(empty($upload_result['upload_data']['error'])){
                            
                        }
                        else{ 
                                $newfilename = $old_image;
                            }
                    
                    }
                    else{
                           $newfilename=$old_image;
                        }
                       
              
            /*-------------multiple uploads--------------------*/
            $multiple_old=$this->input->post('multiimage_old');
              $existing_image_arr = [];
              $final_image_arr = [];
              $last_id=0;  
              $image_arr=[];
              if (!empty($multiple_old)) { 
                          
                     
                foreach ($multiple_old as $key => $old_image) {
                    if (is_array($old_image)) {
                        $existing_image_arr[] = $old_image;
                    } else {
                        $existing_image_arr[] = array(
                            'id' => $last_id,
                            'image' => $old_image
                        );
                    }
                    $last_id++;
                }
               // $final_image_arr=$existing_image_arr;
            }//if 
           
                if (!empty($_FILES['userfile1']['name'][0]))
                { 
                            
                        $images=$this->input->post('userfile1');
                        $file_count=sizeof($_FILES['userfile1']['name']);	
                        for($i=0;$i<$file_count;$i++)
                        {
                            $_FILES['file']['name']     = $_FILES['userfile1']['name'][$i]; 
                            $_FILES['file']['type']     = $_FILES['userfile1']['type'][$i]; 
                            $_FILES['file']['tmp_name'] = $_FILES['userfile1']['tmp_name'][$i]; 
                            $_FILES['file']['error']     = $_FILES['userfile1']['error'][$i]; 
                            $_FILES['file']['size']     = $_FILES['userfile1']['size'][$i]; 
                            $ext=pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
                            $randomnumber = rand(123456,654321);
                            $newName = $randomnumber . "." . $ext ;
                            $uploadPath = $this->multiple_image_path; 
                            $data= handle_file_upload('file',$uploadPath, $this->allowed_types,'0',$newName);
                            $image_arr[] = array(
                                'id' => $last_id ,
                                'image' => $data['upload_data']['file_name']
                               
                            );
                            $last_id++;
                        }//loop
                        
                    }//new image if close 
                   
                    
                   
                    $merged_array = array_merge($existing_image_arr, $image_arr);

                    foreach ($merged_array as $key => &$image) {
                        $image['id'] = $key;
                    }
                    $json_images = json_encode($merged_array);
               
                   /*----------------------------------DEscription----------------------*/ 
           $name_arr= array(
            'english' => $this->input->post('name_eng'),
            'arabic' => $this->input->post('name_arab')
            );
            $json_name=json_encode($name_arr);   
           $desc_arr= array(
            'english' => $this->input->post('description_eng'),
            'arabic' => $this->input->post('description_arab')
            );
            $json_description=json_encode($desc_arr);
             if($admin['admin_type']=='admin'){
                $done_by=0;
               
            }
            else{
               $done_by=$admin['admin_id'];
            }
       
                $fields=array(
                         'res_name'=> $json_name,
                        'res_desc'=>$json_description,
                        'res_price'=>$this->input->post('price'),
                        'res_daily_not'=>$this->input->post('daily'),
                        'res_days_working'=>$days_working_string,
                        'res_start_time'=>$this->input->post('stime'),
                        'res_end_time'=>$this->input->post('etime'),
                        'res_featured_image'=>$newfilename,
                        'res_images' =>$json_images,
                        'res_cuisine_id'=>$this->input->post('cuisine'),
                        'res_preference_id'=>$this->input->post('preference'),
                        'res_type_id'=>$this->input->post('res_type'),
                        'done_by'=>$done_by,
                        'res_updated_at'=>date('Y-m-d h:i:s'),
                    );  
                    
                   $result=$this->model->alter('restaurants', $condi, $fields);
                    if( $result ) {
                        $this->session->set_flashdata('success_msg', 'Entries updated successfully.');
                        redirect('restaurant/edit'."/".$id);
                    } else {
                        $this->session->set_flashdata('warning_msg', 'Something went wrong.');
                        redirect('restaurant/edit'."/".$id);
                    }
                }
        }

    
    function status($id, $status){
        $condi=array('res_id'=>$id);
        if($status=='0'){
            $field=array('res_status'=>1);	
        }
        else{
            $field=array('res_status'=>0);		
           
        }
        $this->model->alter('restaurants',$condi ,$field);		
        redirect('restaurant');
    }
        
        
   function drop($id='')
    {
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
		
		$data=array('res_delete'=>1);	
        $condi=array('res_id'=>$id);
		$result=$this->model->alter('restaurants',$condi, $data);
		if($result) {
			$this->session->set_flashdata('success_msg', 'Deleted Successfully');
			redirect('restaurant');
		}else {
			$this->session->set_flashdata('warning_msg', 'Something went wrong.');
			redirect('restaurant');
		}
	}
	
	
	  function search_list(){
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        if($_POST)
        {
            $name=$this->input->post('name');
    
        }
        else
        {
            $name="";
        }
        if($name=="")
        {
            
            $name=$this->session->userdata("name");
        }
        else
        {
            $this->session->set_userdata("name",$name);
           
        }
        
        
         $select2 = array(
            'res_id',
            'res_name', 
            'res_featured_image',
            'res_cuisine_id',
            'res_type_id',	 
           'res_status'
        ); 
        
        if($name!="" )
        {
             $con=array('res_delete'=>'0',
            'res_name LIKE' => '%' . $name . '%'
    
          );
        }
        else{
             $con=array('res_delete'=>'0');
          
        }
       
         $list=$this->model->get_all('restaurants', $select2, $con);
        $count=count($list);
        
       $datas['image_path']=$this->image_path;
        $datas['links']=get_pagination(base_url(). "restaurant/search_list/", $count, $this->per_page, 3);
        $get_pagination_result=$this->model->pagination_get_all('restaurants', $select2, $con, $this->per_page, $page,'res_id','DESC');
    
        $datas['table_rows']=$get_pagination_result;
        $datas['title']=$this->title;
        $this->load->view('restaurant/ajax_list', $datas);
    

    }
    /*---------------branches------------------------*/
    function branch(){
        if(!$this->session->userdata('mazaya_in')){

            redirect('madmin/index','refresh');
        }

        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
        $datas['page']='branch';
       
      
        $datas['title']=$this->title;
        $datas['resId']=$resId=$this->uri->segment(3);
        if($resId=="")
		{
           
			$this->session->set_flashdata('error_msg', 'Please Insert Package details first');	
			redirect('/restaurant/create','refresh'); 
		}
        else{
            $select=array(
                'res_branch_id',
                'res_branch_address',
                'res_country',
                'res_city',
                'res_branch_lattittude',
                'res_branch_longittude',
                'res_branch_phone',
                'res_branch_email'
            );
            $condi=array('res_restaurant_id'=>$resId);
            $datas['branch_rows']=$this->model->get_all_by_order('res_branch',$select, $condi,'res_branch_id','ASC');
            $country_select=array('co_id','nicename');
        $city_select=array('ci_id','name');
        $city_condi=array('status'=>'1','delete'=>'0');
        $datas['country']=$this->model->get_all('m_country',$country_select, array('status'=>'1','delete_status'=>'0'));
        $datas['cit']=$this->model->get_all('m_city',$city_select, $city_condi);
        print_r($datas['cit']);
            $datas['restaurant_id']=$resId;
            $this->load->view('layout/header_view',$datas);
            $this->load->view('layout/sidebar_view',$datas);
            $this->load->view('restaurant/branch_add',$datas);
            $this->load->view('layout/footer_view');

        }
    }

    function branch_insert(){

        $id=$this->input->post('restaurant_id');
         $country_select=array('co_id','nicename');
        $city_select=array('ci_id','name');
        $city_condi=array('status'=>'1','delete'=>'0');
        $datas['country']=$this->model->get_all('m_country',$country_select, array('status'=>'1','delete_status'=>'0'));
        $datas['cit']=$this->model->get_all('m_city',$city_select, $city_condi);
        $branch_email=$this->input->post('branch_email');
      
        $branch_phone=$this->input->post('branch_phone');
        $branch_lattitude=$this->input->post('branch_lattitude');
        $branch_longittude=$this->input->post('branch_longitude');
        $country=$this->input->post('scountry');
        $city=$this->input->post('scity');
        $branch_address_eng=$this->input->post('branch_address_eng');
        $branch_address_arab=$this->input->post('branch_address_arab');
        
        $select=array(
            'res_branch_id',
            'res_branch_address',
            'res_country',
            'res_city',
            'res_branch_lattittude',
            'res_branch_longittude',
            'res_branch_phone',
            'res_branch_email'
        );
        $condi=array('res_restaurant_id'=>$id);
        $get_branches=$this->model->get_all_by_order('res_branch',$select, $condi,'res_branch_id','ASC');

        $old=[];
        if(!empty($get_branchs)){
            foreach($get_branchs as $o){
                $old[] = $o->res_branch_id;
                
            }
        }
        $count=count($branch_email);
        
      
        $result=[];
        if($count !='0'){
            $now_added=[];
            for ($i = 0; $i <$count; $i++) {
                $Address[]     =   array(
                    'english'    => $branch_address_eng[$i],
                    'arabic'    => $branch_address_arab[$i]
                );
                $address_json    =   json_encode($Address);
                $pri_id=$this->input->post('pri_id');
               
                if (!empty($pri_id[$i])) { 
                   
                     $now_added[]=$pri_id[$i];
                    $condi_for = array('res_branch_id' => $pri_id[$i]);
                    $fields_br = array(
                     'res_restaurant_id'=>$id,
                     'res_branch_address'=>$address_json,
                     'res_country'=>$country[$i],
                     'res_city' => $city[$i],
                        'res_branch_email' => $branch_email[$i],
                        'res_branch_phone' => $branch_phone[$i],
                        'res_branch_longittude' => $branch_longittude [$i],
                        'res_branch_lattittude' => $branch_lattitude [$i]
                    );
                   
            
                    $result = $this->model->alter('res_branch', $condi_for, $fields_br);
                } else { 
                    $fields_br = array(
                     'res_restaurant_id'=>$id,
                     'res_branch_address'=>$address_json,
                     'res_country'=>$country[$i],
                     'res_city' => $city[$i],
                        'res_branch_email' => $branch_email[$i],
                        'res_branch_phone' => $branch_phone[$i],
                        'res_branch_longittude' => $branch_longittude [$i],
                        'res_branch_lattittude' => $branch_lattitude [$i]
                    );
                    $result = $this->model->insert_data('res_branch', $fields_br);
                    
                }
            }//loop
            if (empty($result)) { 
                $this->session->set_flashdata('warning_msg', 'Something went wrong.');
                redirect('restaurant/branch/'.$id);
                } else { 
                    $this->session->set_flashdata('success_msg', 'Branches Added successfully.');
                    redirect('restaurant/branch/'.$id);
                }

        }
        else{

            $this->session->set_flashdata('warning_msg', 'There is no Rooms Details to insert.');
            redirect('restaurant/branch/'.$id);
        }

    }//function 
    
    function get_value(){
        $by_id=$this->input->post('by_id');
        $datas['by_id']=$by_id;
        $datas['days_array']=days_array();
        $this->load->view('restaurant/ajax_daily',$datas);
    
    }
        

        function delete_single_image(){
            $res_id=$this->input->post('res_id');
            $image_id=$this->input->post('image_id');
            $condi=array('res_id'=> $res_id);
            $select=array('res_images');
            $row_res=$this->model->get_row_by_id('restaurants', $select, $condi);
            $image_array=json_decode( $row_res->res_images);
            if (!empty($image_array)) {
                foreach ($image_array as $index => $img) {
                    if ($img->id == $image_id) {
                        $this->delete_image($this->multiple_image_path . $img->image);
                        unset($image_array[$index]);
                    }
                }//loop
            
                $image_array = array_values($image_array); 
                $f = ['res_images' => json_encode($image_array)];
                $this->model->alter('restaurants', $condi, $f);
                $res_row=$this->model->get_row_by_id('restaurants', array('res_images'), $condi);
                $data['row']=$res_row;
                $response=  $this->load->view('restaurant/ajax_images',$data);
               echo json_decode($response);
            }
         }
    
         function delete_image($file_path){
            if (file_exists($file_path)) {
                if (unlink($file_path)) {
                   return "File successfully deleted.";
                } else {
                    return "Failed to delete the file.";
                }
            } else {
                return "File does not exist.";
            }
    
         }
        
    

}
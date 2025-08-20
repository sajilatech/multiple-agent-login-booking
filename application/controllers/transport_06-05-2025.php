<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

// table vehicles

class transport extends CI_Controller 
{
		public $from;
		public $head;
		public $mailConfig;
        var $per_page=10;
        var $title;
        var $language;

	public function __construct()
	{
		parent::__construct();
       
	//	$this->load->model('transport_model','model');
        $this->load->model('common_model','model');
        $this->load->library('form_validation');
		$this->load->model('admin_model');
        $this->load->helper('pagination_helper');
        $this->load->helper('file_helper');
        $language = $this->session->userdata('site_lang') ?? 'english';
        $this->lang->load('sidemenu', $language);
        $this->lang->load('common', $language);
        $this->lang->load('activity', $language);
		$this->load->helper('url');
        $this->title='Transport';
        $this->language=$language;
      
    }

    function index(){
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
        $datas['language_active']=$this->language;
        $datas['pricetype_array']=price_type();
		$datas['title']=$this->title;
		 $datas['login_name']=$admin['admin_type'];
            if($admin['admin_type']=='admin'){
                $done_by=0;
               
            }
            else{
               $done_by=$admin['admin_id'];
            }
           
            $condi=array(
                'vehicle_delete'=>'0',            
                'done_by'=>$done_by
            );
		

            $select = array(
                'vehicle_id', 
                'vehicle_name', 
                'vehicle_description', 
                'vehicle_image', 
                'vehicle_status', 
                'vehicle_created_at', 
                'vehicle_normal_price', 
                'vehicle_transport_type'
            ); 

        $rows=$this->model->get_all_by_order('vehicles', $select, $condi, 'vehicle_id', 'DESC');

       $count=count($rows); 
        $datas['links']=get_pagination(base_url(). "transport/ajax_list/", $count, $this->per_page, 3);
        $get_pagination_result=$this->model->pagination_get_all('vehicles', $select, $condi, $this->per_page, $page,'vehicle_id','DESC');
  
        $datas['table_rows']=$get_pagination_result; 
		$this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('transport/index',$datas);
        $this->load->view('layout/footer_view');
    }
    
    function ajax_list(){
          if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
		$datas['title']=$this->title;
		 $datas['login_name']=$admin['admin_type'];
            if($admin['admin_type']=='admin'){
                $done_by=0;
               
            }
            else{
               $done_by=$admin['admin_id'];
            }
           
            $condi=array(
                'vehicle_delete'=>'0',            
                'done_by'=>$done_by
            );
		

            $select = array(
                'vehicle_id', 
                'vehicle_name', 
                'vehicle_description', 
                'vehicle_image', 
                'vehicle_status', 
                'vehicle_created_at', 
                'vehicle_normal_price', 
                'vehicle_transport_type'
            ); 

        $rows=$this->model->get_all_by_order('vehicles', $select, $condi, 'vehicle_id', 'DESC');

       $count=count($rows); 
        $datas['links']=get_pagination(base_url(). "transport/ajax_list/", $count, $this->per_page, 3);
        $get_pagination_result=$this->model->pagination_get_all('vehicles', $select, $condi, $this->per_page, $page,'vehicle_id','DESC');
  
        $datas['table_rows']=$get_pagination_result; 
	
        $this->load->view('transport/ajax_list',$datas);
       
        
    }

    function add(){
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
         if($admin['admin_type']=='admin'){
                $done_by=0;
               
            }
            else{
               $done_by=$admin['admin_id'];
            }
        $datas['title']=$this->title;
        $datas['pricetype_array']=price_type();
        $datas['transmission_type_arr']=transmission_type();
        $datas['miage_or_kilometers_array']=miage_or_kilometers();
        $datas['rating_array']=rating_array();
        $f_condi=array('status'=>'1', 'deleted'=>'0','parent_id'=>0);
        $f_select=array('id','type');
        $datas['fuel_types']=$this->model->get_all_by_order('fuel_type',$f_select, $f_condi,'id','ASC');
         $seat_condi=array('vehicle_seatcapacity_status'=>'1','vehicle_seatcapacity_delete'=>'0');
         $seat_select=array('vehicle_seatcapacity_no','vehicle_seatcapacity_id');
         $datas['seat_capacity']=$this->model->get_all('vehicle_seatcapacity', $seat_select, $seat_condi);
        $country_select=array('iso','co_id','nicename');
        $datas['country']=$this->model->get_all('m_country',$country_select, array());
       
        $t_select=array('transport_type_name','transport_type_id');
        $t_condi=array('transport_type_status'=>'1','transport_type_delete'=>0);
        $datas['transport_type']=$this->model->get_all_by_order('transport_types',$t_select, $t_condi,'transport_type_id','ASC');

        $c_select=array('tv_category_name','tv_category_id');
        $c_condi=array('tv_category_status'=>'1','tv_category_delete'=>0,'tv_category_parent_id'=>0);
        $datas['category']=$this->model->get_all_by_order('tv_category',$c_select, $c_condi,'tv_category_id','ASC');
        
        $pick_select=array('pickup_id','pickup_name');
        $pick_condi=array('pickup_status'=>'1','pickup_delete'=>'0');
        $datas['pickup_options']=$this->model->get_all_by_order('tv_pickup_options',$pick_select, $pick_condi,'pickup_id','ASC');
		$this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('transport/add_vehicle',$datas);
        $this->load->view('layout/footer_view');

    }

    function insert(){
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
         if($admin['admin_type']=='admin'){
                $done_by=0;
               
            }
            else{
               $done_by=$admin['admin_id'];
            }
		$datas['title']=$this->title;
        $datas['miage_or_kilometers_array']=miage_or_kilometers();
        $datas['transmission_type_arr']=transmission_type();
        $datas['rating_array']=rating_array();
        
        $f_condi=array('status'=>'1', 'deleted'=>'0','parent_id'=>'0');
        $f_select=array('id','type');
        $datas['fuel_types']=$this->model->get_all_by_order('fuel_type',$f_select, $f_condi,'id','ASC');
        
        $country_select=array('iso','co_id','nicename');
        $datas['country']=$this->model->get_all('m_country',$country_select, array());
        $state_select=array('id','name');
        $datas['state']=$this->model->get_all('m_state',$state_select, array());
        $city_select=array('ci_id','name');
        $datas['city']=$this->model->get_all('m_city',$city_select, array());
        $t_select=array('transport_type_name','transport_type_id');
        $t_condi=array('transport_type_status'=>'1','transport_type_delete'=>0);
        $datas['transport_type']=$this->model->get_all_by_order('transport_types',$t_select, $t_condi,'transport_type_id','ASC');
        $c_select=array('tv_category_name','tv_category_id');
        $c_condi=array('tv_category_status'=>'1','tv_category_delete'=>0,'tv_category_parent_id'=>0);
        $datas['category']=$this->model->get_all_by_order('tv_category',$c_select, $c_condi,'tv_category_id','ASC');
        $s_select=array('tv_category_name','tv_category_id');
        $s_condi=array('tv_category_status'=>'1','tv_category_delete'=>0,'tv_category_parent_id !='=>0);
        $datas['sub_category']=$this->model->get_all_by_order('tv_category',$s_select, $s_condi,'tv_category_id','ASC');
        $this->form_validation->set_rules('vehicle_name_eng', ' Vehicle Name in English','trim|required|xss_clean');
        $this->form_validation->set_rules('vehicle_name_arab', 'Vehicle Name in Arabic','trim|required|xss_clean');
        $this->form_validation->set_rules('vehicle_transport_type', ' Vehicle Transport Type','trim|required|xss_clean');
		
         $this->form_validation->set_rules('category', 'Category','trim|required|xss_clean');
		$this->form_validation->set_rules('subcategory', 'Sub Category','trim|required|xss_clean');
		 $this->form_validation->set_rules('scountry', 'Country','trim|required|xss_clean');
	 $this->form_validation->set_rules('sub_subcategory', 'Model','trim|required|xss_clean');
	// $this->form_validation->set_rules('scity', 'City','trim|required|xss_clean');
		 $this->form_validation->set_rules('seat_capacity', 'Seat Capacity','trim|required|xss_clean');
        $this->form_validation->set_rules('vehicle_description_eng', 'Longitude','trim|required|xss_clean');
        // $this->form_validation->set_rules('hourly_rate', 'Hourly Rate','trim|required|xss_clean');
        // $this->form_validation->set_rules('daily_rate', 'Daily Rate','trim|required|xss_clean');
        // $this->form_validation->set_rules('weekly_rate', 'Weekly Rate','trim|required|xss_clean');
        // $this->form_validation->set_rules('monthly_rate', 'Monthly Rate','trim|required|xss_clean');
        $this->form_validation->set_rules('price_amt', 'Price','trim|required|xss_clean');
        $this->form_validation->set_rules('student_price', 'Student Rate','trim|required|xss_clean');
        $this->form_validation->set_rules('senior_citizen_price', 'Senior Citizen Rate','trim|required|xss_clean');
        $this->form_validation->set_rules('special_needs_price', 'Special price','trim|required|xss_clean');
     
        $this->form_validation->set_rules('features_eng[]', 'Features English', 'trim|required|xss_clean');
        $this->form_validation->set_rules('features_arab[]', 'Features Arabic', 'trim|required|xss_clean');
        if($this->form_validation->run() == FALSE) { print_r(validation_errors());exit;
            $datas['pricetype_array']=price_type();
			$data['errors']=validation_errors();
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
			$this->load->view('transport/add_vehicle',$data);
			$this->load->view('layout/footer_view');
		}
		else { 
            
            if (!empty($_FILES['userfile']['name']) ) { 
                $allowed_types='jpg|JPG|JPEG|jpeg|gif|GIF|png|PNG';
                $ext=pathinfo($_FILES['userfile']['name'], PATHINFO_EXTENSION);
                $randomnumber = rand(123456,654321);
                $newfilename = $randomnumber . "." . $ext ;
                $foractual=$newfilename;
                $upload_result= handle_file_upload('userfile','../b2c/dev/uploads/transport/main/', $allowed_types,'2048',$newfilename);
                if(empty($upload_result['upload_data']['error'])){
                     $newfilename = $newfilename;
                    
                }
                else{ 
                         
                         $data['errors']=$upload_result['upload_data']['error'];
            			$this->load->view('layout/header_view',$datas);
            			$this->load->view('layout/sidebar_view',$datas);
            			$this->load->view('transport/add',$data);
            			$this->load->view('layout/footer_view');
                     }
            
            }
            else{
                $newfilename = "default.jpg";
            }
           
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
                    $uploadPath =  "../b2c/dev/uploads/transport/multiple/"; 
                    $data= handle_file_upload('file',$uploadPath, $allowed_types,'0',$newName);
                    $image_arr[]=$data['upload_data']['file_name'];
                    
                }
                $json_images = json_encode($image_arr);
                
            }
            else
            {
                $json_images=NULL;
            }

          
            $v_name_arr= array(
				'english' => $this->input->post('vehicle_name_eng'),
				'arabic' => $this->input->post('vehicle_name_arab')
			);
            $json_v_name=json_encode($v_name_arr);
            
           

            $desc_arr= array(
				'english' => $this->input->post('vehicle_description_eng'),
				'arabic' => $this->input->post('vehicle_description_arab')
			);
            $json_desc=json_encode($desc_arr);
            //==============================FEATURES========================
            $features_eng = $this->input->post('features_eng');
            $features_arab = $this->input->post('features_arab');
            if (!empty($features_eng)) {
                $count = count($features_eng);
            
                for ($i = 0; $i < $count; $i++) {
                   
                    $features_arr[] = array(
                      
                        'english' => $features_eng[$i],
                        'arabic' => $features_arab[$i]
                    );
                }
            $features_json=json_encode($features_arr);
          
            }
           
           
                $driver_have=$this->input->post('driver');
                if($driver_have == '1'){
                        $driver_have=1;
                        $driver_amount=$this->input->post('driver_amt');
                        
                }
                else{
                    $driver_have=0;
                    $driver_amount=0;
                }

                
                $discount_have=$this->input->post('discount_have');
                if($discount_have == 1){
                $discount_amount= $this->input->post('discount_amt');
                }
                else{
                $discount_amount=0;
                }
            
            $fields=array(
                'vehicle_name'=>$json_v_name,
                'vehicle_transport_type'=>$this->input->post('vehicle_transport_type'),
                'vehicle_description'=>$json_desc,
                'vehicle_image'=>$newfilename,
                'vehicle_city_id'=>$this->input->post('scity'),
                'vehicle_country_id'=>$this->input->post('scountry'),
                'vehicle_category_id'=>$this->input->post('category'),
                'vehicle_sub_category_id'=>$this->input->post('subcategory'),
                'vehicle_sub_subcategory_id'=>$this->input->post('sub_subcategory'),
                'vehicle_transmission_type'=>$this->input->post('transmission_type'),//now
                'vehicle_seat_capacity'=>$this->input->post('seat_capacity'),
                'vehicle_normal_price'=>$this->input->post('price_amt'),
                
                'vehicle_rate_type'=>$this->input->post('price_type'),
                'vehicle_fuel_type'=>$this->input->post('fuel_type'),
                'vehicle_driver'=>$driver_have,
                'vehicle_driver_rate'=>$driver_amount,
                'vehicle_discount_amt'=>$discount_amount,
                'vehicle_discount_have'=>$discount_have,
                'vehicle_student_price'=>$this->input->post('student_price'),
                'vehicle_seniors_price'=>$this->input->post('senior_citizen_price'),
                'vehicle_special_price'=>$this->input->post('special_needs_price'),
               // 'vehicle_normal_price'=>$this->input->post('price'),
                'vehicle_count'=>$this->input->post('max_count'),
                'vehicle_multi_image'=>$json_images,
                'vehicle_features_json'=>$features_json,
               
                'vehicle_milage_kilometer'=>$this->input->post('milage_kilo'),//now
                'vehicle_speed'=>$this->input->post('vehicle_speed'),//now
                'vehicle_rating'=>$this->input->post('rating'),//now
                'freecancelation'=>$this->input->post('free_cancellation'),
                'provide_bodyguard'=>$this->input->post('provide_bodyguard'),
                'provide_tourguides'=>$this->input->post('provide_tourguides'),
                'vehicle_pickup_type'=>$this->input->post('pickup_type'),
                'vehicle_duration'=>$this->input->post('duration'),
                'vehicle_deposit'=>$this->input->post('deposit'),
                'vehicle_price_refundable'=>$this->input->post('refundable'),
                
                'done_by'=>$done_by,
                'vehicle_created_at'=>date('Y-m-d h:i:s')
            );
       
            $id =  $this->model->insert_data('vehicles', $fields);
			if( $id ) {;
				$this->session->set_flashdata('success_msg', 'Entries created successfully.');
				redirect('transport/edit'."/".$id);
			} else {
				$this->session->set_flashdata('warning_msg', 'Something went wrong.');
				redirect('transport/add');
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
        $datas['page']='main';
        $datas['vehicle_id']=$id;
        $datas['miage_or_kilometers_array']=miage_or_kilometers();
        $datas['transmission_type_arr']=transmission_type();
        $datas['rating_array']=rating_array();
        $seat_condi=array('vehicle_seatcapacity_status'=>'1','vehicle_seatcapacity_delete'=>'0');
        $seat_select=array('vehicle_seatcapacity_no','vehicle_seatcapacity_id');
        $datas['seat_capacity']=$this->model->get_all('vehicle_seatcapacity', $seat_select, $seat_condi);
        //-----------fuel types--------------------------------
        $f_condi=array('status'=>'1', 'deleted'=>'0','parent_id'=>'0');
        $f_select=array('id','type');
        $datas['fuel_types']=$this->model->get_all_by_order('fuel_type',$f_select, $f_condi,'id','ASC');

        $f_condi=array('status'=>'1', 'deleted'=>'0','parent_id !='=>'0');
        $f_select=array('id','type');
        $datas['fuel_sub_types']=$this->model->get_all_by_order('fuel_type',$f_select, $f_condi,'id','ASC');
     //  print_r($datas['fuel_sub_types']);
        //-----------------------------------------------------------------
        $country_select=array('iso','co_id','nicename');
        $datas['country']=$this->model->get_all('m_country',$country_select, array());
       
        $state_select=array('id','name');
        $datas['sta']=$this->model->get_all('m_state',$state_select, array());
       
        $city_select=array('ci_id','name');
        $datas['cit']=$this->model->get_all('m_city',$city_select, array());

        $t_select=array('transport_type_name','transport_type_id');
        $t_condi=array('transport_type_status'=>'1','transport_type_delete'=>'0');
        $datas['transport_type']=$this->model->get_all_by_order('transport_types',$t_select, $t_condi,'transport_type_id','ASC');
      
        $condi=array('vehicle_id'=>$id);
        $select=array(
            'vehicle_id',
            'vehicle_name',
            'vehicle_description',
            'vehicle_count',
            'vehicle_image',
            'vehicle_features_json',
            'vehicle_multi_image',
            'vehicle_status',
            'vehicle_created_at',
             'vehicle_city_id',
             'vehicle_discount_have',
             'vehicle_student_price',
             'vehicle_seniors_price',
             'vehicle_special_price',
             'vehicle_normal_price',
             'vehicle_speed',
             'vehicle_rating',
             'vehicle_milage_kilometer',
             'vehicle_country_id',
             'vehicle_fuel_type','fuel_sub_type',
             'vehicle_driver',
             'vehicle_discount_amt',
             'vehicle_category_id',
             'vehicle_sub_subcategory_id',
             'vehicle_sub_category_id',
            'vehicle_pickup_type',
            'vehicle_driver_rate',
            'vehicle_rate_type',
             'vehicle_transmission_type',
             'vehicle_transport_type',
             'vehicle_seat_capacity',
            
             'freecancelation',
             'provide_bodyguard',
             'provide_tourguides',
             'vehicle_price_refundable',
             'vehicle_duration','vehicle_deposit'
             
             ); 
       $row=$this->model->get_row_by_id('vehicles',$select, $condi);
      
        // ----------------category---------------------
       
        $c_select=array('tv_category_name','tv_category_id');
        $c_condi=array('tv_category_status'=>'1','tv_category_delete'=>0,'tv_category_parent_id'=>0);
       
        $datas['category']=$this->model->get_all_by_order('tv_category',$c_select, $c_condi,'tv_category_id','ASC');
     
       $s_select=array('tv_category_name','tv_category_id');
        $s_condi=array('tv_category_parent_id '=>$row->vehicle_category_id);
        $datas['sub_category']=$this->model->get_all_by_order('tv_category',$s_select, $s_condi,'tv_category_id','ASC');
      
        $s_sub_select=array('tv_category_parent_id');
        $s_sub_condi=array('tv_category_id'=>$row->vehicle_sub_subcategory_id);
        $sub_sub_cat_row=$this->model->get_row_by_id('tv_category',$s_sub_select, $s_sub_condi);
   
        $s_sc__select=array('tv_category_name','tv_category_id');
        $s__sc_condi=array('tv_category_parent_id '=>$sub_sub_cat_row->tv_category_parent_id);
       
        $datas['sub_sub_category']=$this->model->get_all_by_order('tv_category',$s_sc__select, $s__sc_condi,'tv_category_id','ASC');
        $pick_select=array('pickup_id','pickup_name');
        $pick_condi=array('pickup_status'=>'1','pickup_delete'=>'0');
        $datas['pickup_options']=$this->model->get_all_by_order('tv_pickup_options',$pick_select, $pick_condi,'pickup_id','ASC');
        // -------------------------end------------------
       // $datas['selectedCountry']=$row->vehicle_country_id;
        $vehicle_city=$row->vehicle_city_id;
        $city_row=$this->model->get_row_by_id('m_city',array('*'),array('ci_id'=>$vehicle_city));
       // print_r($city_row);
        $category_row=$this->model->get_row_by_id('tv_category',array('tv_category_parent_id'),array('tv_category_id'=>$row->vehicle_sub_category_id));
        $datas['title']=$this->title;
        $datas['selectedSubcategory']=$sub_sub_cat_row->tv_category_parent_id;
        $datas['selectedCategory']=$row->vehicle_category_id;
       // print_r($datas['selectedCategory']);exit;
        $datas['selectedSubSubCategory']=$row->vehicle_sub_subcategory_id;
		$datas['vehicle_id']=$id;
        $datas['selectedCity']=$vehicle_city;
        $datas['selectedState']=$city_row->state_id;
        $datas['pricetype_array']=price_type();
        $datas['row']=$row;
		$this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('transport/edit_vehicle',$datas);
        $this->load->view('layout/footer_view');

    }

    function update(){  
        if(!$this->session->userdata('mazaya_in'))
       {
           redirect('madmin/index','refresh');
       }
       $id=$this->input->post('pri_id');
        $datas['vehicle_id']=$id;
        $datas['page']='main';
       $admin=$this->session->userdata('mazaya_in');
       $datas['adm']=$admin;
        if($admin['admin_type']=='admin'){
                $done_by=0;
               
            }
            else{
               $done_by=$admin['admin_id'];
            }
       $datas['miage_or_kilometers_array']=miage_or_kilometers();
     
        $datas['transmission_type_arr']=transmission_type();
      
        $datas['rating_array']=rating_array();
       
      
        //-----------fuel types--------------------------------
        $f_condi=array('status'=>'1', 'deleted'=>'0');
        $f_select=array('id','type');
        $datas['fuel_types']=$this->model->get_all_by_order('fuel_type',$f_select, $f_condi,'id','ASC');
       
        $f_condi=array('status'=>'1', 'deleted'=>'0','parent_id !='=>'0');
        $f_select=array('id','type');
        $datas['fuel_sub_types']=$this->model->get_all_by_order('fuel_type',$f_select, $f_condi,'id','ASC');
       
        //-----------------------------------------------------------------
        $seat_condi=array('vehicle_seatcapacity_status'=>'1','vehicle_seatcapacity_delete'=>'0');
        $seat_select=array('vehicle_seatcapacity_no','vehicle_seatcapacity_id');
        $datas['seat_capacity']=$this->model->get_all('vehicle_seatcapacity', $seat_select, $seat_condi);
       $country_select=array('iso','co_id','nicename');
       $datas['country']=$this->model->get_all('m_country',$country_select, array());
       $state_select=array('id','name');
       $datas['sta']=$this->model->get_all('m_state',$state_select, array());
      
       $city_select=array('ci_id','name');
       $datas['cit']=$this->model->get_all('m_city',$city_select, array());

       $t_select=array('transport_type_name','transport_type_id');
       $t_condi=array('transport_type_status'=>'1','transport_type_delete'=>'0');
       $datas['transport_type']=$this->model->get_all_by_order('transport_types',$t_select, $t_condi,'transport_type_id','ASC');
      
       $condi=array('vehicle_id'=>$id);
       $select=array(
        'vehicle_id',
        'vehicle_name',
        'vehicle_description',
        'vehicle_count',
        'vehicle_image',
        'vehicle_features_json',
        'vehicle_multi_image',
        'vehicle_status',
        'vehicle_created_at',
         'vehicle_city_id',
         'vehicle_discount_have',
         'vehicle_student_price',
         'vehicle_seniors_price',
         'vehicle_special_price',
         'vehicle_normal_price',
         'vehicle_speed',
         'vehicle_rating',
         'vehicle_milage_kilometer',
         'vehicle_country_id',
         'vehicle_fuel_type','fuel_sub_type',
         'vehicle_driver',
         'vehicle_discount_amt',
         'vehicle_category_id',
         'vehicle_sub_subcategory_id',
         'vehicle_sub_category_id',
        'vehicle_pickup_type',
        'vehicle_driver_rate',
        'vehicle_rate_type',
         'vehicle_transmission_type',
         'vehicle_transport_type',
         'vehicle_seat_capacity',
        
         'freecancelation',
         'provide_bodyguard',
         'provide_tourguides',
         'vehicle_price_refundable',
         'vehicle_duration',
         'vehicle_deposit'
         
         ); 
      $row=$this->model->get_row_by_id('vehicles',$select, $condi);
     
       // ----------------category---------------------
       $c_select=array('tv_category_name','tv_category_id');
       $c_condi=array('tv_category_status'=>'1','tv_category_delete'=>0,'tv_category_parent_id'=>0);
       $datas['category']=$this->model->get_all_by_order('tv_category',$c_select, $c_condi,'tv_category_id','ASC');
      
      $s_select=array('tv_category_name','tv_category_id');
       $s_condi=array('tv_category_parent_id '=>$row->vehicle_category_id);
       $datas['sub_category']=$this->model->get_all_by_order('tv_category',$s_select, $s_condi,'tv_category_id','ASC');
      
       $s_sub_select=array('tv_category_parent_id');
       $s_sub_condi=array('tv_category_id'=>$row->vehicle_sub_subcategory_id);
       $sub_sub_cat_row=$this->model->get_row_by_id('tv_category',$s_sub_select, $s_sub_condi);
      
   
       //============fetch sub_sub_category of vehicle_sub_category================
       $s_sc__select=array('tv_category_name','tv_category_id');
       $s__sc_condi=array('tv_category_parent_id '=>$sub_sub_cat_row->tv_category_parent_id);
      
       $datas['sub_sub_category']=$this->model->get_all_by_order('tv_category',$s_sc__select, $s__sc_condi,'tv_category_id','ASC');
   
       
       // -------------------------end------------------
       $datas['selectedCountry']=$row->vehicle_country_id;
       $vehicle_city=$row->vehicle_city_id;
       $city_row=$this->model->get_row_by_id('m_city',array('state_id'),array('ci_id'=>$vehicle_city));
       $category_row=$this->model->get_row_by_id('tv_category',array('tv_category_parent_id'),array('tv_category_id'=>$row->vehicle_sub_category_id));
       $datas['title']=$this->title;
       $datas['selectedSubcategory']=$sub_sub_cat_row->tv_category_parent_id;
       $datas['selectedCategory']=$row->vehicle_category_id;
       $datas['selectedSubSubCategory']=$row->vehicle_sub_subcategory_id;
       $datas['vehicle_id']=$id;
       $datas['selectedCity']=$vehicle_city;
       $datas['selectedState']=$city_row->state_id;
       $datas['row']=$row;
       $this->form_validation->set_rules('vehicle_name_eng', ' Vehicle Name in English','trim|required|xss_clean');
        $this->form_validation->set_rules('vehicle_name_arab', 'Vehicle Name in Arabic','trim|required|xss_clean');
        $this->form_validation->set_rules('vehicle_transport_type', ' Vehicle Transport Type','trim|required|xss_clean');
		
         $this->form_validation->set_rules('category', 'Category','trim|required|xss_clean');
		$this->form_validation->set_rules('subcategory', 'Sub Category','trim|required|xss_clean');
		 $this->form_validation->set_rules('scountry', 'Country','trim|required|xss_clean');
		 $this->form_validation->set_rules('sub_subcategory', 'Model','trim|required|xss_clean');
	// $this->form_validation->set_rules('scity', 'City','trim|required|xss_clean');
		 $this->form_validation->set_rules('seat_capacity', 'Seat Capacity','trim|required|xss_clean');
        $this->form_validation->set_rules('vehicle_description_eng', 'Longitude','trim|required|xss_clean');
        // $this->form_validation->set_rules('hourly_rate', 'Hourly Rate','trim|required|xss_clean');
        // $this->form_validation->set_rules('daily_rate', 'Daily Rate','trim|required|xss_clean');
        // $this->form_validation->set_rules('weekly_rate', 'Weekly Rate','trim|required|xss_clean');
        // $this->form_validation->set_rules('monthly_rate', 'Monthly Rate','trim|required|xss_clean');
        $this->form_validation->set_rules('price_amt', 'Price','trim|required|xss_clean');
        $this->form_validation->set_rules('student_price', 'Student Rate','trim|required|xss_clean');
        $this->form_validation->set_rules('senior_citizen_price', 'Senior Citizen Rate','trim|required|xss_clean');
        $this->form_validation->set_rules('special_needs_price', 'Special price','trim|required|xss_clean');
         
        $this->form_validation->set_rules('features_eng[]', 'Features English', 'trim|required|xss_clean');
        $this->form_validation->set_rules('features_arab[]', 'Features Arabic', 'trim|required|xss_clean');
        if($this->form_validation->run() == FALSE) { print_r(validation_errors());exit;
           $datas['errors']=validation_errors();
           $datas['pricetype_array']=price_type();
           $datas['title']=$this->title;
           $datas['vehicle_id']=$id;
           $this->load->view('layout/header_view',$datas);
           $this->load->view('layout/sidebar_view',$datas);
           $this->load->view('transport/edit_vehicle',$datas);
           $this->load->view('layout/footer_view');
          
       }
       else { 
        $allowed_types='jpg|JPG|JPEG|jpeg|gif|GIF|png|PNG';
                $old_image=$this->input->post('image');
                if (!empty($_FILES['userfile']['name']) ) { 
                  
                    $ext=pathinfo($_FILES['userfile']['name'], PATHINFO_EXTENSION);
                    $randomnumber = rand(123456,654321);
                    $newfilename = $randomnumber . "." . $ext ;
                    $foractual=$newfilename;
                    $upload_result= handle_file_upload('userfile','../b2c/dev/uploads/transport/main/', $allowed_types,'2048',$newfilename);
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
	
        $image_arr = [];  

        if (!empty($_FILES['userfile1']['name'][0])) {
            $images = $this->input->post('userfile1');
            $file_count = sizeof($_FILES['userfile1']['name']);    
        
            for ($i = 0; $i < $file_count; $i++) {
                $_FILES['file']['name'] = $_FILES['userfile1']['name'][$i]; 
                $_FILES['file']['type'] = $_FILES['userfile1']['type'][$i]; 
                $_FILES['file']['tmp_name'] = $_FILES['userfile1']['tmp_name'][$i]; 
                $_FILES['file']['error'] = $_FILES['userfile1']['error'][$i]; 
                $_FILES['file']['size'] = $_FILES['userfile1']['size'][$i]; 
        
                $ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
                $randomnumber = rand(123456, 654321);
                $newName = $randomnumber . "." . $ext;
                $uploadPath = "../b2c/dev/uploads/transport/multiple/"; 
        
                $filedata = handle_file_upload('file', $uploadPath, $allowed_types, '0', $newName);
        
                if ($filedata['error'] == "") {
                    $image_arr[] = $filedata['upload_data']['file_name'];
                } else {
                    $datas['error'] = $filedata['error'];
                    $this->load->view('layout/header_view', $datas);
                    $this->load->view('layout/sidebar_view', $datas);
                    $this->load->view('transport/edit_vehicle', $datas);
                    $this->load->view('layout/footer_view');
                }
            } // loop
        
            if (!empty($this->input->post('multiimage_old'))) {
                $existing_image_arr = $this->input->post('multiimage_old');
                $merged_array = array_merge($existing_image_arr, $image_arr);
                $json_images = json_encode($merged_array);
            } else {
              
                $json_images = json_encode($image_arr);
            }
        } elseif (!empty($this->input->post('multiimage_old'))) { 
            $json_images = json_encode($this->input->post('multiimage_old'));
        }
        
               
        // ======================Freatures==================================
        $features_eng = $this->input->post('features_eng');
        $features_arab = $this->input->post('features_arab');
        $features_arr = [];
        
        if (!empty($features_eng)) {
            $count = count($features_eng);
        
            for ($i = 0; $i < $count; $i++) {
              
                $features_arr[] = array(
                  
                    'english' => $features_eng[$i],
                    'arabic' => $features_arab[$i]
                );
            }
        $features_json=json_encode($features_arr);
           
        }
       
        //------------------------------------------------------

        $v_name_arr= array(
            'english' => $this->input->post('vehicle_name_eng'),
            'arabic' => $this->input->post('vehicle_name_arab')
        );
        $json_v_name=json_encode($v_name_arr);

        $desc_arr= array(
            'english' => $this->input->post('vehicle_description_eng'),
            'arabic' => $this->input->post('vehicle_description_arab')
        );
        $json_desc=json_encode($desc_arr);
 
            $driver_have=$this->input->post('driver');
            if($driver_have == '1'){
                    $driver_have=1;
                    $driver_amount=$this->input->post('driver_amt');
                    
            }
            else{
                $driver_have=0;
                $driver_amount=0;
            }
          
            
         $discount_have=$this->input->post('discount_have');
         if($discount_have == 1){
           $discount_amount= $this->input->post('discount_amt');
         }
         else{
            $discount_amount=0;
         }
         if(empty($this->input->post('fuel_sub_type'))){
            $fuel_sub_type=0;
        }
        else{
            $fuel_sub_type=$this->input->post('fuel_sub_type');
        }
            $fields=array(
                'vehicle_name'=>$json_v_name,
                'vehicle_transport_type'=>$this->input->post('vehicle_transport_type'),
                'vehicle_description'=>$json_desc,
                'vehicle_image'=>$newfilename,
                'vehicle_city_id'=>$this->input->post('scity'),
                'vehicle_country_id'=>$this->input->post('scountry'),
                'vehicle_category_id'=>$this->input->post('category'),
                'vehicle_sub_category_id'=>$this->input->post('category'),
                'vehicle_sub_subcategory_id'=>$this->input->post('sub_subcategory'),
                'vehicle_transmission_type'=>$this->input->post('transmission_type'),//now
                'vehicle_seat_capacity'=>$this->input->post('seat_capacity'),
                'vehicle_normal_price'=>$this->input->post('price_amt'),
                'vehicle_driver_rate'=>$driver_amount,
                'vehicle_rate_type'=>$this->input->post('price_type'),
                'vehicle_fuel_type'=>$this->input->post('fuel_type'),
                'fuel_sub_type'=>$fuel_sub_type,
                'vehicle_driver'=>$driver_have,
                'vehicle_discount_amt'=>$discount_amount,
                'vehicle_discount_have'=>$discount_have,
                'vehicle_student_price'=>$this->input->post('student_price'),
                'vehicle_seniors_price'=>$this->input->post('senior_citizen_price'),
                'vehicle_special_price'=>$this->input->post('special_needs_price'),
               // 'vehicle_normal_price'=>$this->input->post('price'),
                'vehicle_count'=>$this->input->post('max_count'),
                'vehicle_multi_image'=>$json_images,
                'vehicle_features_json'=>$features_json,
               
                'vehicle_milage_kilometer'=>$this->input->post('milage_kilo'),//now
                'vehicle_speed'=>$this->input->post('vehicle_speed'),//now
                'vehicle_rating'=>$this->input->post('rating'),//now
                'freecancelation'=>$this->input->post('free_cancellation'),
                'vehicle_price_refundable'=>$this->input->post('refundable'),
                'provide_bodyguard'=>$this->input->post('provide_bodyguard'),
                'provide_tourguides'=>$this->input->post('provide_tourguides'),
                'vehicle_pickup_type'=>$this->input->post('pickup_type'),
                'vehicle_duration'=>$this->input->post('duration'),
                'vehicle_deposit'=>$this->input->post('deposit'),
                'done_by'=>$done_by,
                'vehicle_updated_at'=>date('Y-m-d h:i:s')
            );
          
                $c=array('vehicle_id'=>$id);
                $res = $this->model->alter('vehicles',$c, $fields);
               
                if( $res ) {;
                    $this->session->set_flashdata('success_msg', 'Entries created successfully.');
                    redirect('transport/edit'."/".$id);
                } else {
                    $this->session->set_flashdata('warning_msg', 'Something went wrong.');
                    redirect('transport/edit'."/".$id);
                }
        
       
       }

   }

    

   
    
    function status($id, $status){
        $condi=array('vehicle_id'=>$id);
        if($status=='0'){
            $field=array('vehicle_status'=>1);	
        }
        else{
            $field=array('vehicle_status'=>0);		
           
        }
        $this->model->alter('vehicles',$condi ,$field);		
        redirect('transport');
        
    }

    function drop($row='')
    {
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
		$condi=array('vehicle_id'=>$row);
		$data=array('vehicle_delete'=>1);		
		$result=$this->model->alter('vehicles', $condi, $data);
		if($result) {
			$this->session->set_flashdata('success_msg', 'Deleted Successfully');
			redirect('transport');
		}else {
			$this->session->set_flashdata('warning_msg', 'Something went wrong.');
			redirect('transport');
		}
	}

   
    function search_list(){
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        	$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
		 $datas['login_name']=$admin['admin_type'];
		  if(!empty($this->language)){
		    $datas['language_active'] = $this->language;
		}else{
		     $datas['language_active']='english';
		}
            if($admin['admin_type']=='admin'){
                $done_by=0;
               
            }
            else{
               $done_by=$admin['admin_id'];
            }
        if($_POST)
        {
            $name=trim($this->input->post('vname'));
		
			$date1=trim($this->input->post('from'));
			 $date2=trim($this->input->post('to'));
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
        if($name==""  && $fdate=="" && $tdate=="")
        {
            
            $name=$this->session->userdata("name");
		
            $fdate=$this->session->userdata("fdate");
            $tdate=$this->session->userdata("tdate");
        }
        else
        {
            
            $this->session->set_userdata("name",$name);
		
            $this->session->set_userdata("fdate",$fdate);
            $this->session->set_userdata("tdate",$tdate);
           
        }
		
		
        if($name!=""  && $fdate=="" && $tdate=="")
        {
            $con=array(
             'vehicle_name LIKE' => '%' . $name . '%',
             'done_by'=>$done_by,
             'vehicle_delete'=>'0'
            );
        }


        else if($name==""   && $fdate=="" && $tdate=="" )
        {
            $con=array(
            'done_by'=>$done_by,
             'vehicle_delete'=>'0'
            );
        }
	
      
        else if($name==""  && $fdate!="" && $tdate!="")
        {
            $con=array(
                'vehicle_created_at  >='=>$fdate,
                'vehicle_created_at  <='=>$tdate,
                 'done_by'=>$done_by,
                'vehicle_delete'=>'0'
            );
        }
        else if($name!=""   && $fdate!="" && $tdate!="")
        {
            $con=array(
               'vehicle_name LIKE' => '%' . $name . '%',
                'vehicle_created_at  >='=>$fdate,
                'vehicle_created_at  <='=>$tdate,
                 'done_by'=>$done_by,
                'vehicle_delete'=>'0'
            );
        }
        $select_id=array('vehicle_id');
        
        $list =$this->model->get_all("vehicles",$select_id, $con);
   
        $count=count($list);
        $datas['links']=get_pagination(base_url(). "transport/search_list/", $count, $this->per_page, 3);
        
        $select2=array(
                'vehicle_id', 
                'vehicle_name', 
                'vehicle_description', 
                'vehicle_image', 
                'vehicle_status', 
                'vehicle_created_at', 
                'vehicle_normal_price', 
                'vehicle_transport_type');
                
        $get_pagination_result=$this->model->pagination_get_all('vehicles', $select2, $con, $this->per_page, $page,'vehicle_id','DESC');
       
        $datas['table_rows']=$get_pagination_result;
        $this->load->view('transport/ajax_list', $datas);
        
    
     }
     
       	//=========================Booking===============================
       	
       	  function booking_detail($booking_id){
            if(!$this->session->userdata('mazaya_in'))
            {
                redirect('madmin/index','refresh');
            }
            $admin=$this->session->userdata('mazaya_in');
            $datas['adm']=$admin;
            $datas['title']=$this->title;
            $condi=array('booking_id'=>$booking_id);
            $select=array('participant_details', 'booking_date','vehicle_id', 'Reservation_id', 'user_id', 'Created_at');
            $datas['table_row']=$this->model->get_row_by_id('travel_booking', $select, $condi);
            
            
            $this->load->view('layout/header_view',$datas);
            $this->load->view('layout/sidebar_view',$datas);
            $this->load->view('transport/booking_detail',$datas);
            $this->load->view('layout/footer_view');
    
        }
	function transportBooking()
	{
	     $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
		 if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
        if(!empty($this->language)){
		    $datas['language_active'] = $this->language;
		}else{
		     $datas['language_active']='english';
		}
		 $datas['login_name']=$admin['admin_type'];
        if($admin['admin_type']=='admin'){
            $done_by=0;
           
        }
        else{
           $done_by=$admin['admin_id'];
        }
        $datas['title']=$this->title;
		$condi=array('agent_id'=>$done_by);
     
	    $booking_list=$this->model->get_all_by_order("travel_booking",array('booking_id'), $condi,'Created_at', 'Desc');
	    $total_rows=count($booking_list);
	     $select=array(
	         'participant_details',
	         'booking_date',
	         'vehicle_id',
	         'Reservation_id',
	         'user_id',
	         'booking_status',
	         'cancel_reason',
	         'refund_status',
	         'booking_id');
        $datas['links']=get_pagination(base_url(). "transport/ajax_bookings/", $total_rows, $this->per_page, 3);
        $result_pagination=$this->model->pagination_get_all('travel_booking', $select,  $condi, $this->per_page, $page, 'Created_at','desc');
        $datas['bookList']=$result_pagination;
     $datas['booking_status_array']=booking_status();
        $datas['payment_mode']=payment_mode_array();
        foreach ($datas['payment_mode'] as $method):
            if (isset($method['sub_types'])):
                $sub_types=$method['sub_types'];
            endif;
        endforeach;
        $datas['sub_types']=$sub_types;
		$this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('transport/bookingList',$datas);
        $this->load->view('layout/footer_view');
	}
	
	function ajax_bookings(){
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
      	$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
		 $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
		 $datas['login_name']=$admin['admin_type'];
		  if(!empty($this->language)){
		    $datas['language_active'] = $this->language;
		}else{
		     $datas['language_active']='english';
		}
            if($admin['admin_type']=='admin'){
                $done_by=0;
               
            }
            else{
               $done_by=$admin['admin_id'];
            }
       
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
       	$condi=array('agent_id'=>$done_by);
         $select_one = array('booking_id');
        $list = $this->model->get_all('travel_booking', $select_one, $condi);
        $count=count($list);
        $datas['booking_status_array']=booking_status();
        $datas['links']=get_pagination(base_url(). "transport/ajax_bookings/", $count, $this->per_page, 3);
        
         $select=array(
	         'participant_details',
	         'booking_date',
	         'vehicle_id',
	         'Reservation_id',
	         'user_id',
	         'booking_status',
	         'cancel_reason',
	         'refund_status',
	         'booking_id');
        $get_pagination_result=$this->model->pagination_get_all('travel_booking', $select, $condi, $this->per_page, $page,'Created_at','DESC');
        $datas['bookList']=$get_pagination_result;
        $datas['payment_mode']=payment_mode_array();
           foreach ($datas['payment_mode'] as $method):
            if (isset($method['sub_types'])):
                $sub_types=$method['sub_types'];
            endif;
        endforeach;
        $datas['sub_types']=$sub_types;
        $this->load->view('transport/ajax_bookingList', $datas);
       
    }
	
	 function search_booking(){
	      if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        if(!empty($this->language)){
       
		    $datas['language_active'] = $this->language;
		}else{
		     $datas['language_active']='english';
		}
        if($_POST)
        {
            $bref=$this->input->post('bref');
		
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
            $bref="";
		
            $fdate="";
            $tdate="";
        }
        if($bref==""  && $fdate=="" && $tdate=="")
        {
            
            $bref=$this->session->userdata("bref");
		
            $fdate=$this->session->userdata("fdate");
            $tdate=$this->session->userdata("tdate");
        }
        else
        {
            
            $this->session->set_userdata("bref",$bref);
		
            $this->session->set_userdata("fdate",$fdate);
            $this->session->set_userdata("tdate",$tdate);
           
        }
		
		
        if($bref!=""  && $fdate=="" && $tdate=="")
        {
            $con=array(
                'Reservation_id'=>$bref,
                
            );
        }


        else if($bref==""   && $fdate=="" && $tdate=="" )
        {
            $con=array(
              
            );
        }
	
      
        else if($bref==""  && $fdate!="" && $tdate!="")
        {
            $con=array(
                'booking_date  >='=>$fdate,
                'booking_date  <='=>$tdate
            );
        }
        else if($bref!=""   && $fdate!="" && $tdate!="")
        {
            $con=array(
                'Reservation_id'=>$bref,
                'booking_date  >='=>$fdate,
                'booking_date  <='=>$tdate
            );
        }

         $select_one = array('booking_id');
        $list = $this->model->get_all('travel_booking', $select_one, $con);
        $count=count($list);
      
        $datas['links']=get_pagination(base_url(). "transport/ajax_bookings/", $count, $this->per_page, 3);
        
        $select=array('participant_details','booking_date','vehicle_id','Reservation_id','user_id','Created_at','booking_id');
        $get_pagination_result=$this->model->pagination_get_all('travel_booking', $select, $con, $this->per_page, $page,'Created_at','DESC');
        $datas['booking_status_array']=booking_status();
          $datas['payment_mode']=payment_mode_array();
           foreach ($datas['payment_mode'] as $method):
            if (isset($method['sub_types'])):
                $sub_types=$method['sub_types'];
            endif;
        endforeach;
        $datas['sub_types']=$sub_types;
       
        $datas['bookList']=$get_pagination_result;
        $this->load->view('transport/ajax_bookingList', $datas);

    }
    function actions_update($id, $action){
       switch($action){
            case 'accept':
                    $condi=array('booking_id'=>$id);
                    $fields=array(
                        'booking_status'=>'2');
                    $result= $this->model->alter('travel_booking',$condi,$fields);
                       if($result=='1'){	
                           $this->session->set_flashdata('success_msg', 'Booking Accepted Successfully');
                            redirect('transport/transportBooking');
                           
                       }
                       else{
                        $this->session->set_flashdata('warning_msg', 'Something went wrong.');
                            redirect('transport/transportBooking');  
                       }
                break;
            case 'cancel':
                 $condi=array('booking_id'=>$id);
                    $fields=array(
                        'booking_status'=>'3',
                        'refund_status'=>'1');
                    $result= $this->model->alter('travel_booking',$condi,$fields);
                       if($result=='1'){	
                           return 1;
                        
                           
                       }
                       else{
                           return 0;
                        
                       }
                break;
                
                
        }//switch
        
    }
    
    function add_cancel_details(){
        $booking_id=$this->input->post('booking_id');
        
       $refund_amount=$this->input->post('refund_amount');
       $cancel_reason=$this->input->post('cancel_reason');
       $pay_type=$this->input->post('pay_type');
       $payment_mod=$this->input->post('payment_mod');
       $fields_array=array(
           'refund_amount'=>$refund_amount,
           'cancel_reason'=>$cancel_reason,
           'pay_type'=>$pay_type,
           'payment_mod'=>$payment_mod

           );
           $field_json=json_encode($fields_array);
           $fields=array('cancel_reason'=>$field_json);
          
           $condi=array('booking_id'=>$booking_id);
           $this->model->alter('travel_booking', $condi, $fields);
           
           $cancel_result= $this->actions_update($booking_id,'cancel');
           if($cancel_result =='1'){
                $this->session->set_flashdata('success_msg', 'Successfully Cancelled');
                    echo json_encode(["status" => "success"]);
               
               
           }
           else{
             $this->session->set_flashdata('error_msg', 'Cancellation failed. Please try again.');
                echo json_encode(["status" => "error"]);
           }
      
        
    }
/*------------------------POLICIES-----------------------------*/
function specifications(){
	if(!$this->session->userdata('mazaya_in'))
	{
		redirect('madmin/index','refresh'); 
	}
	$admin=$this->session->userdata('mazaya_in');
	$datas['adm']=$admin;
	$datas['title']= $this->title;

	$datas['page']='accessibility';
	$obj['vehicle_id']=$sid=$this->uri->segment(3);
	if($sid=="")
	{
		$this->session->set_flashdata('error_msg', 'Please Vehicle Details details first');	
		redirect('/transport/add','refresh'); 
	}
	else
	{ 
		
		$c=array('id'=>$sid);
		
		$s=array('Accessibility');
		$get_row=$this->model->get_row_by_id('vehicles',$s, $c);
		$obj['row']=$get_row;
		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('transport/accessibility',$obj);
		$this->load->view('layout/footer_view');
	}
}
function bookingpolicy(){
	if(!$this->session->userdata('mazaya_in'))
	{
		redirect('madmin/index','refresh'); 
	}
	$admin=$this->session->userdata('mazaya_in');
	$datas['adm']=$admin;
    $datas['title']=$this->title;
	$datas['page']='bookingpolicy';
	$obj['vehicle_id']=$sid=$this->uri->segment(3);
	if($sid=="")
	{
		$this->session->set_flashdata('error_msg', 'Please Vehicle Details details first');	
		redirect('/transport/add','refresh'); 
	}
	else
	{ $c=array('id'=>$sid);
		$s=array('Bookingpolicy');
		$get_row=$this->model->get_row_by_id('vehicles',$s, $c);
		$obj['row']=$get_row;
		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('transport/bookingpolicy',$obj);
		$this->load->view('layout/footer_view');
	}
}
function cancellationpolicy(){
	if(!$this->session->userdata('mazaya_in'))
	{
		redirect('madmin/index','refresh'); 
	}
	$admin=$this->session->userdata('mazaya_in');
	$datas['adm']=$admin;
   $datas['title']=$this->title;
  
	$datas['page']='cancellationpolicy';
	$datas['vehicle_id']=$sid=$this->uri->segment(3);
	if($sid=="")
	{
		$this->session->set_flashdata('error_msg', 'Please Vehicle Details details first');	
		redirect('/transport/add','refresh'); 
	}
	else
	{ $c=array('vehicle_id'=>$sid);
		$s=array('vehicle_cancellations_json ');
		$get_row=$this->model->get_row_by_id('vehicles',$s, $c);
		$datas['row']=$get_row;
		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view',$datas);
		$this->load->view('transport/cancellationpolicy',$datas);
		$this->load->view('layout/footer_view');
	}
}


function guidelines(){
	if(!$this->session->userdata('mazaya_in'))
	{
		redirect('madmin/index','refresh'); 
	}
	$admin=$this->session->userdata('mazaya_in');
	$datas['adm']=$admin;
   $datas['title']=$this->title;
	$datas['page']='guidelines';
	$datas['vehicle_id']=$sid=$this->uri->segment(3);
	
	if($sid=="")
	{
		$this->session->set_flashdata('error_msg', 'Please Vehicle Details details first');	
		redirect('/transport/add','refresh'); 
	}
	else
	{ $c=array('id'=>$sid);
		$s=array('guidelines');
		$get_row=$this->model->get_row_by_id('vehicles',$s, $c);
		$datas['row']=$get_row;
		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('transport/guidelines',$datas);
		$this->load->view('layout/footer_view');
	}
}

function insurancepolicy(){
	if(!$this->session->userdata('mazaya_in'))
	{
		redirect('madmin/index','refresh'); 
	}
	$admin=$this->session->userdata('mazaya_in');
	$datas['adm']=$admin;
   $datas['title']=$this->title;
	$datas['page']='insurancepolicy';
	$datas['vehicle_id']=$sid=$this->uri->segment(3);
	if($sid=="")
	{
		$this->session->set_flashdata('error_msg', 'Please Vehicle Details details first');	
		redirect('/transport/add','refresh'); 
	}
	else
	{ $c=array('id'=>$sid);
		$s=array('Insurancepolicy');
		$get_row=$this->model->get_row_by_id('vehicles',$s, $c);
		$datas['row']=$get_row;
		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('transport/insurancepolicy',$datas);
		$this->load->view('layout/footer_view');
	}
}

function add_policies(){
	$mod=$this->input->post('mod');
	$pri_id=$this->input->post('vehicle_id');
	
	$c=array('id'=>$pri_id);
	switch($mod){
		case 'cancellationpolicy':
			$this->form_validation->set_rules('cance_eng', 'Cancellation Policy English','trim|required|xss_clean');
			$this->form_validation->set_rules('cance_arab', 'Cancellation Policy in Arabic','trim|required|xss_clean');
		   
			if($this->form_validation->run() == FALSE) {
				$datas['errors']=validation_errors();
				$datas['page']='main';
				 $datas['title']=$this->title;
				$datas['vehicle_id']=$pri_id;
				$this->load->view('layout/header_view',$datas);
				$this->load->view('layout/sidebar_view',$datas);
				$this->load->view('transport/cancellationpolicy',$datas);
				$this->load->view('layout/footer_view');
			   
			}
				else { 
					$cancellation_arr= array(
						'english' => $this->input->post('cance_eng'),
						'arabic' => $this->input->post('cance_arab')
					);
					$json_cancellation=json_encode($cancellation_arr);
					$fields=array('cancellation_policy'=> $json_cancellation);

					$res = $this->model->alter('vehicles',$c, $fields);
					if( $res ) {
						$this->session->set_flashdata('success_msg', 'Entries created successfully.');
						redirect('transport/cancellationpolicy'."/".$pri_id);
					} else {
						$this->session->set_flashdata('warning_msg', 'Something went wrong.');
						redirect('transport/cancellationpolicy'."/".$pri_id);
					}
		
			}//validation else
			break;
	case 'insurancepolicy' :
		$this->form_validation->set_rules('insurancepolicy_eng', 'Insurance Policy in English','trim|required|xss_clean');
		$this->form_validation->set_rules('insurancepolicy_arab', 'Insurance Policy in Arabic','trim|required|xss_clean');
		if($this->form_validation->run() == FALSE) {
			$datas['errors']=validation_errors();
			$datas['page']='main';
			 $datas['title']=$this->title;
			$datas['vehicle_id']=$pri_id;
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
			$this->load->view('transport/insurancepolicy',$datas);
			$this->load->view('layout/footer_view');
		   
		}
		else { 
			
				$insurancepolicy_arr= array(
					'english' => $this->input->post('insurancepolicy_eng'),
					'arabic' => $this->input->post('insurancepolicy_arab')
				);
	
				$json_insurancepolicy=json_encode($insurancepolicy_arr);
				$fields=array( 'Insurancepolicy'=>  $json_insurancepolicy);
				$res = $this->model->alter('vehicles',$c, $fields);
				if( $res ) {
					$this->session->set_flashdata('success_msg', 'Entries created successfully.');
					redirect('transport/insurancepolicy'."/".$pri_id);
				} else {
					$this->session->set_flashdata('warning_msg', 'Something went wrong.');
					redirect('transport/insurancepolicy'."/".$pri_id);
				}
			 
		}
		break;
	case 'accessibility' :
		$this->form_validation->set_rules('accessibility_eng', 'Accessibility in English','trim|required|xss_clean');
		$this->form_validation->set_rules('accessibility_arab', 'Accessibility in Arabic','trim|required|xss_clean');
	   
		if($this->form_validation->run() == FALSE) {
			$datas['errors']=validation_errors();
			$datas['page']='main';
			 $datas['title']=$this->title;
			$datas['vehicle_id']=$pri_id;
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
			$this->load->view('transport/accessibility',$datas);
			$this->load->view('layout/footer_view');
		   
		}
			else { 
				$accessibility_arr= array(
					'english' => $this->input->post('accessibility_eng'),
					'arabic' => $this->input->post('accessibility_arab')
				);
		
				$json_accessibility=json_encode($accessibility_arr);
			   
			   $fields= array('Accessibility'=> $json_accessibility);
			   $res = $this->model->alter('vehicles',$c, $fields);
			   if( $res ) {
				   $this->session->set_flashdata('success_msg', 'Entries created successfully.');
				   redirect('transport/accessibility'."/".$pri_id);
			   } else {
				   $this->session->set_flashdata('warning_msg', 'Something went wrong.');
				   redirect('transport/accessibility'."/".$pri_id);
			   }
	
		}
		break;
	case 'bookingpolicy' :
		$this->form_validation->set_rules('bookingpolicy_eng', 'Booking Policy in English','trim|required|xss_clean');
		$this->form_validation->set_rules('bookingpolicy_arab', 'Booking Policy in Arabic','trim|required|xss_clean');
	   
		if($this->form_validation->run() == FALSE) {
			$datas['errors']=validation_errors();
			$datas['page']='main';
			 $datas['title']=$this->title;
			$datas['vehicle_id']=$pri_id;
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
			$this->load->view('transport/bookingpolicy',$datas);
			$this->load->view('layout/footer_view');
		   
		}
		else { 
			$booking_policy_arr= array(
				'english' => $this->input->post('bookingpolicy_eng'),
				'arabic' => $this->input->post('bookingpolicy_arab')
			);
	
			$json_booking_policy=json_encode($booking_policy_arr);
			$fields=array('Bookingpolicy'=> $json_booking_policy);
			$res = $this->model->alter('vehicles',$c, $fields);
			if( $res ) {
				$this->session->set_flashdata('success_msg', 'Entries created successfully.');
				redirect('transport/bookingpolicy'."/".$pri_id);
			} else {
				$this->session->set_flashdata('warning_msg', 'Something went wrong.');
				redirect('transport/bookingpolicy'."/".$pri_id);
			}
	
		}
		break;

		case 'guidelines' :
			$this->form_validation->set_rules('guidelines_eng', 'Guidelines in English','trim|required|xss_clean');
			$this->form_validation->set_rules('guidelines_arab', 'Guidelines in Arabic','trim|required|xss_clean');
		   
			if($this->form_validation->run() == FALSE) {
				$datas['errors']=validation_errors();
				$datas['page']='main';
				 $datas['title']=$this->title;
				$datas['vehicle_id']=$pri_id;
				$this->load->view('layout/header_view',$datas);
				$this->load->view('layout/sidebar_view',$datas);
				$this->load->view('transport/guidelines',$datas);
				$this->load->view('layout/footer_view');
			   
			}
			else { 
				$guidelines_arr= array(
					'english' => $this->input->post('guidelines_eng'),
					'arabic' => $this->input->post('guidelines_arab')
				);
		
				$json_guidelines=json_encode($guidelines_arr);
				$fields=array('guidelines'=> $json_guidelines);
				$res = $this->model->alter('vehicles',$c, $fields);
				if( $res ) {
					$this->session->set_flashdata('success_msg', 'Entries created successfully.');
					redirect('transport/guidelines'."/".$pri_id);
				} else {
					$this->session->set_flashdata('warning_msg', 'Something went wrong.');
					redirect('transport/guidelines'."/".$pri_id);
				}
		
			}
			break;
	}//swtich close
   
	}//function close
	
	/*-------------------------policies end-------------------*/
     function category_selection(){
        $id=$this->input->post('by_id');
        $con=array('parent_id'=>$id);
        $data['fuel_sub_type']=$this->model->get_all_by_order('fuel_type', array('id','type'), $con,'id','ASC');
        $this->load->view('transport/ajax_fuel_sub_type',$data);

     }

    function selection(){
        $id=$this->input->post('by_id');
        $mod=$this->input->post('mod');
       
        if($mod=='stateselection'){
            $con=array('country_id'=>$id);
            $data['sta']=$this->model->get_all_by_order('m_state', array('id','name'), $con,'id','ASC');
          
            $this->load->view('transport/stateselection',$data);
        }
        if($mod=='cityselection'){
            $con=array('state_id'=>$id);
            $data['cit']=$this->model->get_all_by_order('m_city',array('ci_id','name'),$con,'ci_id','ASC');
            $this->load->view('transport/cityselection',$data);
        }
        if($mod=='subCategory'){
            $con=array('tv_category_parent_id'=>$id);
          
            $data['sub_category']=$this->model->get_all_by_order('tv_category',array('tv_category_id','tv_category_name'),$con,'tv_category_id','ASC');
            $data['mod']=$mod;
            $this->load->view('transport/subcategory_selection',$data);

        }
        if($mod=='sub_subCategory'){
            $con=array('tv_category_parent_id'=>$id);
            $data['sub_sub_category']=$this->model->get_all_by_order('tv_category',array('tv_category_id','tv_category_name'),$con,'tv_category_id','ASC');
            $data['mod']=$mod;
            $this->load->view('transport/subcategory_selection',$data);

        }
        
    }
    function price_type_selection(){
        $id = $this->input->post('by_id');
       $selected_id=$this->input->post('selected_ids');
      
       // $select_id = $this->session->userdata('ids');

           
       // $select_id[] = $id;
       // print_r($select_id);
        $price_array = price_type();
        
        foreach ($price_array as $price_type) {
            if (!in_array($price_type['id'], $selected_id)) {
                $price_type_Arr[] = array(
                    'id' => $price_type['id'], 
                    'type' => $price_type['type']
                );
            }
        }
        $data['price_type']=$id;
       // $this->session->set_userdata('ids', $selected_id);
        $textInputHTML= $this->load->view('transport/ajax_price_type',$data);
        $datas['price_type_select']= $price_type_Arr;
       // $dropdownHTML=$this->load->view('transport/ajax_price_type_select',$datas);
   
       
    }
   

    function driver_price(){
        $id=$this->input->post('by_id');
        $data['have']=$id;
        $this->load->view('transport/ajax_driver_price',$data);
    }

    function discount_price(){
        $id=$this->input->post('by_id');
        $vehicle=$this->input->post('vehicle_id');
        $condi=array('vehicle_id'=>$vehicle);
        $discount_amount=$this->model->get_row_by_id('vehicles', array('vehicle_discount_amt'),$condi );
        $data['discount_amount']=$discount_amount;
        $data['have']=$id;
        $this->load->view('transport/ajax_discount_price',$data);
    }
}


<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class hotel_onboard extends CI_Controller 
{
		public $from;
		public $head;
		public $mailConfig;
        var $per_page=2;
        public $multiple_image_path;
        public $single_image_path;
        var $title;
        var $allowed_types;
        var $language;

	public function __construct()
	{
		parent::__construct();
       
	//	$this->load->model('hotel_onboard_model','model');
        $this->load->model('common_model','model');
        $this->load->library('form_validation');
	
        $this->load->helper('pagination_helper');
        $this->load->helper('file_helper');
		$this->load->helper('url');
        $this->language = $this->session->userdata('site_lang') ?? 'english';
        $this->lang->load('sidemenu', $this->language);
        $this->lang->load('common', $this->language);
        $this->lang->load('activity', $this->language);
        $this->multiple_image_path="../b2c/dev/uploads/hotel_onboard/main_multiple/";
        $this->single_image_path='../b2c/dev/uploads/hotel_onboard/main/';
        $this->allowed_types='jpg|JPG|JPEG|jpeg|gif|GIF|png|PNG';
        $this->title='Hotel Onboarding';
       
      
    }

    function index(){
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
        if($admin['admin_type']=='agent'){
			$done_by=$admin['admin_id'];
		}
		else {
			$done_by=0;
		}
        $datas['title']=$this->title;
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
		$condi=array(
            'hotel_onboarding_delete'=>0, 
            'done_by'=>$done_by);
       $select_one = array('hotel_onboarding_id');
       $list = $this->model->get_all('hotel_onboarding', $select_one, $condi);
       $count=count($list);
       $datas['language_active']=$this->language;
       $datas['links']=get_pagination(base_url(). "hotel_onboard/ajax_list/", $count, $this->per_page, 3);
       
       $select2=array('hotel_onboarding_id','hotel_onboarding_hotelname', 'hotel_onboarding_address','hotel_onboarding_image','hotel_onboarding_latitude_longitude','created_at','hotel_onboarding_status');
       $get_pagination_result=$this->model->pagination_get_all('hotel_onboarding', $select2, $condi, $this->per_page, $page,'hotel_onboarding_id','DESC');
		$datas['table_rows']=$get_pagination_result;
       $this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('hotel_onboard/index',$datas);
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
        $datas['title']=$this->title;
		$condi=array('hotel_onboarding_delete'=>0, 'done_by'=>$done_by);
       $select_one = array('hotel_onboarding_id');
       $list = $this->model->get_all('hotel_onboarding', $select_one, $condi);
       $count=count($list);
       $datas['language_active']=$this->language;
       $datas['links']=get_pagination(base_url(). "hotel_onboard/ajax_list/", $count, $this->per_page, 3);
       
       $select2=array('hotel_onboarding_id','hotel_onboarding_hotelname', 'hotel_onboarding_address','hotel_onboarding_image','hotel_onboarding_latitude_longitude','created_at','hotel_onboarding_status');
       $get_pagination_result=$this->model->pagination_get_all('hotel_onboarding', $select2, $condi, $this->per_page, $page,'hotel_onboarding_id','DESC');
		$datas['table_rows']=$get_pagination_result;
        $this->load->view('hotel_onboard/ajax_list',$datas);
    }

    function add(){
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
        if($admin['admin_type']=='agent'){
			$done_by=$admin['admin_id'];
		}
		else {
			$done_by=0;
		}
        $datas['title']=$this->title;
		$datas['page']='main';
        $country_select=array('co_id','nicename');
        $datas['country']=$this->model->get_all('m_country',$country_select, array('status'=>'1','delete_status'=>'0'));
      
        $cat_select=array(
            'hotel_category_name',
        'hotel_category_id');
        $cat_condi= array('hotel_category_status'=>'1','hotel_category_delete '=>'0');
        $datas['category']=$this->model->get_all('hotel_category',$cat_select,$cat_condi);
        $meal_select=array('hotel_meal_id','hotel_meal_type_name');
        $meal_condi=array('hotel_meal_type_status'=>'1','hotel_meal_type_delete'=>'0');
        $datas['meals_type']=$this->model->get_all('hotel_meal_types',$meal_select, $meal_condi);
        $this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('hotel_onboard/add',$datas);
        $this->load->view('layout/footer_view');

    }

    function insert(){
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
         if($admin['admin_type']=='agent'){
			$done_by=$admin['admin_id'];
		}
		else {
			$done_by=0;
		}
          $country_select=array('co_id','nicename');
        $datas['country']=$this->model->get_all('m_country',$country_select, array('status'=>'1','delete_status'=>'0'));
      
        $cat_select=array(
            'hotel_category_name',
        'hotel_category_id');
        $cat_condi= array('hotel_category_status'=>'1','hotel_category_delete '=>'0');
        $datas['category']=$this->model->get_all('hotel_category',$cat_select,$cat_condi);
       
        $meal_select=array('hotel_meal_id','hotel_meal_type_name');
        $meal_condi=array('hotel_meal_type_status'=>'1','hotel_meal_type_delete'=>'0');
        $datas['meals_type']=$this->model->get_all('hotel_meal_types',$meal_select, $meal_condi);
       
		$datas['page']='main';
        $datas['title']=$this->title;
 $this->form_validation->set_rules('hotel_name_eng', 'Hotel Name in English','trim|required|xss_clean');
		$this->form_validation->set_rules('hotel_name_arab', 'Hotel Name in Arabic','trim|required|xss_clean');
        // $this->form_validation->set_rules('category', 'Hotel Category','trim|required|xss_clean');
        // $this->form_validation->set_rules('hotel_star', 'Hotel Star','trim|required|xss_clean');
        // $this->form_validation->set_rules('meals[]', 'Hotel Meals Type', 'required|xss_clean');
        // $this->form_validation->set_rules('hotel_landmark', 'Hotel Landmark','trim|required|xss_clean');
         $this->form_validation->set_rules('hotel_distance_landmark', 'Hotel Distance from Landmark','trim|required|xss_clean');
         $this->form_validation->set_rules('hotel_distance_doha', 'Hotel From Doha','trim|required|xss_clean');
        // $this->form_validation->set_rules('neibourhood_eng', 'Neighbours in English','trim|required|xss_clean');
        // $this->form_validation->set_rules('neibourhood_arab', 'Neighbours in Arabic','trim|required|xss_clean');
         $this->form_validation->set_rules('longitude', 'Longitude','trim|required|xss_clean');
         $this->form_validation->set_rules('latitude', 'Latitude','trim|required|xss_clean');
         $this->form_validation->set_rules('address_eng', 'Address in English','trim|required|xss_clean');
         $this->form_validation->set_rules('address_arab', 'Address in Arabic','trim|required|xss_clean');
          $this->form_validation->set_rules('scountry', 'Country','trim|required|xss_clean');
		
          $this->form_validation->set_rules('scity', 'City','trim|required|xss_clean');
		   $this->form_validation->set_rules('discription_eng', 'Description English','trim|required|xss_clean');
		  $this->form_validation->set_rules('discription_arab', 'Description Arabic','trim|required|xss_clean');
         $this->form_validation->set_rules('HotelRating', 'Rating','trim|required|xss_clean');

        // $this->form_validation->set_rules('reservationpolicy_eng', 'Reservation Policy in English','trim|required|xss_clean');
		// $this->form_validation->set_rules('reservationpolicy_arab', 'Reservation in Arabic','trim|required|xss_clean');
        // $this->form_validation->set_rules('room_accessibility_eng', 'Room Accessibility in English','trim|required|xss_clean');
		// $this->form_validation->set_rules('room_accessibility_arab', 'Room Accessibility in Arabic','trim|required|xss_clean');
        // $this->form_validation->set_rules('propertyaccessibility_eng', 'Property Accessibility in English','trim|required|xss_clean');
		// $this->form_validation->set_rules('propertyaccessibility_arab', 'Property Accessibility Name in Arabic','trim|required|xss_clean');
        // $this->form_validation->set_rules('certifications_eng', 'Certifications in English','trim|required|xss_clean');
		// $this->form_validation->set_rules('certifications_arab', 'Certifications in Arabic','trim|required|xss_clean');
        $this->form_validation->set_rules('max_count', 'Maximum Count','trim|required|xss_clean');
        
        if($this->form_validation->run() == FALSE) { 
			$data['errors']=validation_errors();
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
			$this->load->view('hotel_onboard/add',$data);
			$this->load->view('layout/footer_view');
		}
		else { 
          
            if (!empty($_FILES['userfile']['name']) ) { 
              
                $ext=pathinfo($_FILES['userfile']['name'], PATHINFO_EXTENSION);
                $randomnumber = rand(123456,654321);
                $newfilename = $randomnumber . "." . $ext ;
               // $foractual=$newfilename;
                $upload_result= handle_file_upload('userfile',$this->single_image_path, $this->allowed_types,'2048',$newfilename);
               
                if(empty($upload_result['upload_data']['error'])){
                    $newfilename=$newfilename;
                }
                else{ 
                         $newfilename = "default.jpg";
                     }
            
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
             
            // ======================Features==================================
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
          
           
          // ======================neighbourhood==================================
         $neibourhood_arr = [];
       $neibourhood_eng = $this->input->post('neibourhood_eng');
       $neibourhood_arab =$this->input->post('neibourhood_arab');
      
      
       if (!empty($neibourhood_eng)) {
           $count = count($neibourhood_eng);
       
           for ($i = 0; $i < $count; $i++) {
              
               $neibourhood_arr[] = array(
                  
                   'english' => $neibourhood_eng[$i],
                   'arabic' => $neibourhood_arab[$i]
               );
           }
       $neibourhood_json=json_encode($neibourhood_arr);
          
       }
        
       //----------------------------------------------------------------
            $hotel_name_arr= array(
				'english' => $this->input->post('hotel_name_eng'),
				'arabic' => $this->input->post('hotel_name_arab')
			);
            $json_hotel_name=json_encode($hotel_name_arr);

            $hotel_address_arr= array(
				'english' => $this->input->post('address_eng'),
				'arabic' => $this->input->post('address_arab')
			);
            $json_hotel_address=json_encode($hotel_address_arr);

            $longitude_latitude_arr= array(
				'logitude' => $this->input->post('longitude'),
				'latitude' => $this->input->post('latitude')
			);
            $longitude_latitude_json=json_encode($longitude_latitude_arr);

            $desc_arr= array(
				'english' => $this->input->post('discription_eng'),
				'arabic' => $this->input->post('discription_arab')
			);

            $json_description=json_encode($desc_arr);
          
         
            $fields=array(
                'hotel_onboarding_hotelname'=>$json_hotel_name,
                 'hotel_features_json'=>$features_json,
                  'hotel_category_id'=>$this->input->post('category'),
               
                  'hotel_meal_type_id'=>$this->input->post('meals'),
                 'hotel_onboarding_distance_doha'=>trim($this->input->post('hotel_distance_doha')),
                 'hotel_onboarding_landmark'=>trim($this->input->post('hotel_landmark')),
                  'hotel_stars'=>trim($this->input->post('hotel_star')),
                 'hotel_onboarding_distance_landmark'=>trim($this->input->post('hotel_distance_landmark')),
                'hotel_onboarding_address'=>$json_hotel_address,
                'hotel_onboarding_country'=>$this->input->post('scountry'),
                'hotel_onboarding_city'=>$this->input->post('scity'),
                'hotel_onboarding_description'=>$json_description,
                'hotel_onboarding_image'=>$newfilename,
                'hotel_onboarding_multiple_image'=>$json_images,
                 'hotel_onboarding_max_count'=>trim($this->input->post('max_count')),
                'hotel_onboarding_latitude_longitude'=>$longitude_latitude_json,
              
                'hotel_onboarding_rating'=>trim($this->input->post('HotelRating')),
                'hotel_onboarding_neighbourhood'=>$neibourhood_json,
                'created_at'=>date('Y-m-d h:i:s'),
                'done_by'=>$done_by

            );
          
            $insert_id=$this->model->insert_data('hotel_onboarding', $fields);
           
			if( $insert_id ) {;
				$this->session->set_flashdata('success_msg', 'Entries created successfully.');
				redirect('hotel_onboard/edit'."/".$insert_id);
			} else {
				$this->session->set_flashdata('warning_msg', 'Something went wrong.');
				redirect('hotel_onboard/add');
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
        $datas['title']=$this->title;
        $country_select=array('co_id','nicename');
        $datas['country']=$this->model->get_all('m_country',$country_select, array('status'=>'1','delete_status'=>'0'));
        $state_select=array('id','name');
        $datas['sta']=$this->model->get_all('m_state',$state_select, array('status'=>'1','delete'=>'0'));
        $city_select=array('ci_id','name');
        $datas['cit']=$this->model->get_all('m_city',$city_select, array('status'=>'1','delete'=>'0'));
        $meal_select=array('hotel_meal_id','hotel_meal_type_name');
        $meal_condi=array('hotel_meal_type_status'=>'1','hotel_meal_type_delete'=>'0');
        $datas['meals_type']=$this->model->get_all('hotel_meal_types',$meal_select, $meal_condi);
        $cat_select=array(
            'hotel_category_name',
        'hotel_category_id');
        $cat_condi= array('hotel_category_status'=>'1','hotel_category_delete '=>'0');
        $datas['category']=$this->model->get_all('hotel_category',$cat_select,$cat_condi);
        $datas['page']='main';
        $condi=array('hotel_onboarding_id'=>$id);
        $select=array(
            'hotel_onboarding_id',
            'hotel_onboarding_hotelname','hotel_onboarding_description',
            'hotel_features_json','hotel_onboarding_country','hotel_onboarding_city',
             'hotel_onboarding_address',
             'hotel_onboarding_certifications',
             'hotel_onboarding_property_accessibility',
             'hotel_onboarding_room_accessibility',
             'hotel_onboarding_reservation_policy',
             'hotel_onboarding_image',
             'hotel_onboarding_multiple_image',
             'hotel_onboarding_latitude_longitude','hotel_onboarding_rating'
             );
             
            $row=$this->model->get_row_by_id('hotel_onboarding',array('*'), $condi);
           
            $datas['row']=$row;
            $city_row=$this->model->get_row_by_id('m_city',array('state_id'), array('ci_id'=>$row->hotel_onboarding_city));
        //  print_r($city_row->state_id);
            $datas['selectedState']=$city_row->state_id;
           $datas['title']=$this->title;
            $datas['hotel_onboarding_id']=$id;
            $datas['multiple_image_path']=$this->multiple_image_path;
            $datas['single_image_path']=$this->single_image_path;
            $this->load->view('layout/header_view',$datas);
            $this->load->view('layout/sidebar_view',$datas);
            $this->load->view('hotel_onboard/edit',$datas);
            $this->load->view('layout/footer_view');
    }

    function update(){ 
        if(!$this->session->userdata('mazaya_in'))
       {
           redirect('madmin/index','refresh');
       }
       $pri_id=$this->input->post('pri_id');
       $admin=$this->session->userdata('mazaya_in');
       $datas['adm']=$admin;
       if($admin['admin_type']=='agent'){
        $done_by=$admin['admin_id'];
    }
    else {
        $done_by=0;
    }
       $cat_select=array(
        'hotel_category_name',
    'hotel_category_id');
    $cat_condi= array('hotel_category_status'=>'1','hotel_category_delete '=>'0');
    $datas['category']=$this->model->get_all('hotel_category',$cat_select,$cat_condi);
       $datas['title']=$this->title;
       $condi=array('hotel_onboarding_id'=>$pri_id);
       $country_select=array('iso','co_id','nicename');
       $datas['country']=$this->model->get_all('m_country',$country_select, array('status'=>'1','delete_status'=>'0'));
      
       $city_select=array('ci_id','name');
       $datas['cit']=$this->model->get_all('m_city',$city_select, array('status'=>'1','delete'=>'0'));
       $select=array(
        'hotel_onboarding_id',
        'hotel_onboarding_hotelname','hotel_onboarding_description',
        'hotel_features_json',
        'hotel_onboarding_country',
        'hotel_onboarding_city',
         'hotel_onboarding_address',
         'hotel_onboarding_certifications',
         'hotel_onboarding_property_accessibility',
         'hotel_onboarding_room_accessibility',
         'hotel_onboarding_reservation_policy',
         'hotel_onboarding_image',
         'hotel_onboarding_multiple_image',
         'hotel_onboarding_latitude_longitude',
         'hotel_onboarding_rating'
         );
       $datas['row']=$this->model->get_row_by_id('hotel_onboarding',$select, $condi);
       $this->form_validation->set_rules('hotel_name_eng', 'Hotel Name in English','trim|required|xss_clean');
		$this->form_validation->set_rules('hotel_name_arab', 'Hotel Name in Arabic','trim|required|xss_clean');
        $this->form_validation->set_rules('category', 'Hotel Category','trim|required|xss_clean');
        $this->form_validation->set_rules('hotel_star', 'Hotel Star','trim|required|xss_clean');
       // $this->form_validation->set_rules('meals', 'Hotel Meals Type','trim|required|xss_clean');
        // $this->form_validation->set_rules('hotel_landmark', 'Hotel Landmark','trim|required|xss_clean');
        // $this->form_validation->set_rules('hotel_distance_landmark', 'Hotel Distance from Landmark','trim|required|xss_clean');
        // $this->form_validation->set_rules('hotel_distance_doha', 'Hotel From Doha','trim|required|xss_clean');
        // $this->form_validation->set_rules('neibourhood_eng', 'Neighbours in English','trim|required|xss_clean');
        // $this->form_validation->set_rules('neibourhood_arab', 'Neighbours in Arabic','trim|required|xss_clean');
        $this->form_validation->set_rules('longitude', 'Longitude','trim|required|xss_clean');
        $this->form_validation->set_rules('latitude', 'Latitude','trim|required|xss_clean');
        $this->form_validation->set_rules('address_eng', 'Address in English','trim|required|xss_clean');
        $this->form_validation->set_rules('address_arab', 'Address in Arabic','trim|required|xss_clean');
         $this->form_validation->set_rules('scountry', 'Country','trim|required|xss_clean');
         $this->form_validation->set_rules('scity', 'City','trim|required|xss_clean');
		  $this->form_validation->set_rules('discription_eng', 'Description English','trim|required|xss_clean');
		 $this->form_validation->set_rules('discription_arab', 'Description Arabic','trim|required|xss_clean');
        $this->form_validation->set_rules('HotelRating', 'Rating','trim|required|xss_clean');

        // $this->form_validation->set_rules('reservationpolicy_eng', 'Reservation Policy in English','trim|required|xss_clean');
		// $this->form_validation->set_rules('reservationpolicy_arab', 'Reservation in Arabic','trim|required|xss_clean');
        // $this->form_validation->set_rules('room_accessibility_eng', 'Room Accessibility in English','trim|required|xss_clean');
		// $this->form_validation->set_rules('room_accessibility_arab', 'Room Accessibility in Arabic','trim|required|xss_clean');
        // $this->form_validation->set_rules('propertyaccessibility_eng', 'Property Accessibility in English','trim|required|xss_clean');
		// $this->form_validation->set_rules('propertyaccessibility_arab', 'Property Accessibility Name in Arabic','trim|required|xss_clean');
        // $this->form_validation->set_rules('certifications_eng', 'Certifications in English','trim|required|xss_clean');
		// $this->form_validation->set_rules('certifications_arab', 'Certifications in Arabic','trim|required|xss_clean');
        $this->form_validation->set_rules('max_count', 'Maximum Count','trim|required|xss_clean');
       if($this->form_validation->run() == FALSE) {
           $datas['errors']=validation_errors();
           $datas['page']='main';
            $datas['title']=$this->title;
           $datas['hotel_onboarding_id']=$pri_id;
           $this->load->view('layout/header_view',$datas);
           $this->load->view('layout/sidebar_view',$datas);
           $this->load->view('hotel_onboard/edit',$datas);
           $this->load->view('layout/footer_view');
          
       }
       else { 

        $old_image=$this->input->post('image');
        if (!empty($_FILES['userfile']['name']) ) { 
            $ext=pathinfo($_FILES['userfile']['name'], PATHINFO_EXTENSION);
            $randomnumber = rand(123456,654321);
            $newfilename = $randomnumber . "." . $ext ;
            $upload_result= handle_file_upload('userfile',$this->single_image_path, $this->allowed_types,'2048',$newfilename);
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

if (!empty($_FILES['userfile1']['name'][0])) {
    $image_arr = [];
    $file_count = sizeof($_FILES['userfile1']['name']);	

    for ($i = 0; $i < $file_count; $i++) {
        $_FILES['file']['name']     = $_FILES['userfile1']['name'][$i]; 
        $_FILES['file']['type']     = $_FILES['userfile1']['type'][$i]; 
        $_FILES['file']['tmp_name'] = $_FILES['userfile1']['tmp_name'][$i]; 
        $_FILES['file']['error']    = $_FILES['userfile1']['error'][$i]; 
        $_FILES['file']['size']     = $_FILES['userfile1']['size'][$i]; 

        $ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
        $randomnumber = rand(123456, 654321);
        $newName = $randomnumber . "." . $ext;
        $uploadPath = $this->multiple_image_path;

        $data = handle_file_upload('file', $uploadPath, $this->allowed_types, '0', $newName);

        if (!empty($data['upload_data']['file_name'])) {
            $image_arr[] = array(
                'id' => $i + 1,
                'image' => $data['upload_data']['file_name'],
            );
        }
    }

            $existing_image_arr = $this->input->post('multiimage_old');
            $existing_image_arr = is_array($existing_image_arr) ? $existing_image_arr : [];
            
            if (!empty($existing_image_arr)) {
                $merged_array = array_merge($existing_image_arr, $image_arr);
                $json_images = json_encode(array_values($merged_array));
            } else {
                $json_images = json_encode($image_arr);
            }
        } else if (!empty($this->input->post('multiimage_old'))) {
            $json_images = json_encode($this->input->post('multiimage_old'));
        }
       
      
// ======================Freatures==================================
        
        $features_eng = $this->input->post('features_eng');
        $features_arab = $this->input->post('features_arab');
        $features_arr = [];
          $c=array('hotel_onboarding_id'=>$pri_id);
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
       // ======================neighbourhood==================================
        
       $neibourhood_eng = $this->input->post('neibourhood_eng');
       $neibourhood_arab = $this->input->post('neibourhood_arab');
       $neibourhood_arr = [];
      
       if (!empty($neibourhood_eng)) {
           $count = count($neibourhood_eng);
       
           for ($i = 0; $i < $count; $i++) {
              
               $neibourhood_arr[] = array(
                  
                   'english' => $neibourhood_eng[$i],
                   'arabic' => $neibourhood_arab[$i]
               );
           }
       $neibourhood_json=json_encode($neibourhood_arr);
          
       }
       //----------------------------------------------------------------
        $hotel_name_arr= array(
            'english' => $this->input->post('hotel_name_eng'),
            'arabic' => $this->input->post('hotel_name_arab')
        );
        $json_hotel_name=json_encode($hotel_name_arr);

        $hotel_address_arr= array(
            'english' => $this->input->post('address_eng'),
            'arabic' => $this->input->post('address_arab')
        );
        $json_hotel_address=json_encode($hotel_address_arr);

        $longitude_latitude_arr= array(
            'logitude' => $this->input->post('longitude'),
            'latitude' => $this->input->post('latitude')
        );
        $longitude_latitude_json=json_encode($longitude_latitude_arr);

        $desc_arr= array(
            'english' => $this->input->post('description_eng'),
            'arabic' => $this->input->post('description_arab')
        );
       
        $json_description=json_encode($desc_arr);
       
        $fields=array(
            'hotel_onboarding_hotelname'=>$json_hotel_name,
            'hotel_onboarding_hotelstar'=>$this->input->post('hotel_star'),
            'hotel_category_id'=>$this->input->post('category'),
            'hotel_features_json'=>$features_json,
            'hotel_onboarding_address'=>$json_hotel_address,
            'hotel_onboarding_country'=>$this->input->post('scountry'),
            'hotel_onboarding_city'=>$this->input->post('scity'),
            'hotel_onboarding_description'=>$json_description,
            'hotel_onboarding_image'=>$newfilename,
            'hotel_onboarding_multiple_image'=>$json_images,
            'hotel_onboarding_latitude_longitude'=>$longitude_latitude_json,
            
            'hotel_onboarding_rating'=>$this->input->post('HotelRating'),
            'hotel_onboarding_landmark'=>$this->input->post('hotel_landmark'),
            'hotel_onboarding_distance_landmark'=>$this->input->post('hotel_distance_landmark'),
            'hotel_onboarding_distance_doha'=>$this->input->post('hotel_distance_doha'),
            'hotel_onboarding_neighbourhood'=>$neibourhood_json,
            'hotel_onboarding_max_count'=>$this->input->post('max_count'),
            'updated_at'=>date('Y-m-d h:i:s'),
            'done_bye'=>$done_by
        );
      
        $res = $this->model->alter('hotel_onboarding',$c, $fields);
        if( $res ) {;
            $this->session->set_flashdata('success_msg', 'Entries created successfully.');
            redirect('hotel_onboard/edit'."/".$pri_id);
        } else {
            $this->session->set_flashdata('warning_msg', 'Something went wrong.');
            redirect('hotel_onboard/add');
        }
        
       
       }

   }

    function room_add(){
        $hotel_onboarding_id=$this->uri->segment(3);
       $data['title']=$this->title;
        if($hotel_onboarding_id=="")
		{
			$this->session->set_flashdata('error_msg', 'Please Hotel Onboarding Details first');	
			redirect('/hotel_onboard/add','refresh'); 
		}
		else
		{
            
            $condi_room=array('ho_onb_hotel_onboarding_id '=>$hotel_onboarding_id);
            $select_room=array('ho_hotel_onb_room_name',
             'ho_onb_room_type',
             'ho_onb_image',
             'ho_onb_desc',
             'ho_onb_hotel_onboarding_id',
             
             'hotel_onb_room_pri_id');
            $get_rooms=$this->model->get_all_by_order('hotel_onb_rooms',$select_room, $condi_room,'hotel_onb_room_pri_id','ASC');
            $select=array('ho_roomtype_id','ho_room_type_name');
            $condi=array('ho_room_type_delete'=>'0','ho_room_type_status'=>'1');
            $data['room_types']=$this->model->get_all_by_order('ho_room_types',$select, $condi,'ho_roomtype_id','ASC');
            $data['page']='room';
            $data['hotel_onboarding_id']=$hotel_onboarding_id;
            $data['rooms_rows']=$get_rooms;
			$this->load->view('layout/header_view',$data);
			$this->load->view('layout/sidebar_view');
			$this->load->view('hotel_onboard/room_add',$data);
			$this->load->view('layout/footer_view');
		}

    }

    function room_insert(){
        $id=$this->input->post('hotel_onboarding_id');
		$room_name=$this->input->post('room_name');
		$room_type=$this->input->post('room_type');
		$ho_room_desc=$this->input->post('ho_room_desc');
        $pri_id=$this->input->post('pri_id');
	    $ho_old_images=$this->input->post('room_image_old');
        $condi_room=array('ho_onb_hotel_onboarding_id '=>$id);
        $select_room=array('hotel_onb_room_pri_id','ho_hotel_onb_room_name', 'ho_onb_room_type','ho_onb_image','ho_onb_desc');
        $get_rooms=$this->model->get_all_by_order('hotel_onb_rooms',$select_room, $condi_room,'hotel_onb_room_pri_id','ASC');
	
        $old=[];
        if(!empty($get_rooms)){
            foreach($get_rooms as $o){
                $old[] = $o->hotel_onb_room_pri_id;
                
            }
        }
        
        $count=count($room_name);
		$result=[];
		if($count !='0'){
            $old_image_arr=[];
            $image_arr = [];
        	$allowed_types='jpg|JPG|JPEG|jpeg|gif|GIF|png|PNG';
            if($_FILES['room_image']['name']==''){ 
                $r_images=$ho_old_images;

            }
            else{  
                $file_count = count($_FILES['room_image']['name']); 
                    for ($i = 0; $i < $file_count; $i++) { 
                        if (!empty($_FILES['room_image']['name'][$i] )) {
                            $_FILES['file']['name']     = $_FILES['room_image']['name'][$i];
                            $_FILES['file']['type']     = $_FILES['room_image']['type'][$i];
                            $_FILES['file']['tmp_name'] = $_FILES['room_image']['tmp_name'][$i];
                            $_FILES['file']['error']    = $_FILES['room_image']['error'][$i];
                            $_FILES['file']['size']     = $_FILES['room_image']['size'][$i];
                
                            $ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
                            $randomnumber = rand(123456, 654321);
                            $newName = $randomnumber . "." . $ext;
                            $uploadPath = '../b2c/dev/uploads/hotel_onboard/rooms/';
                            $data = handle_file_upload('file', $uploadPath, $this->allowed_types, '0', $newName);
                            if (isset($data['upload_data'])) { 
                                $image_arr[$i] = $data['upload_data']['file_name'];
                            } else {
                                $message= "Error uploading file " . $_FILES['file']['name'] . ": " . $data['error'];
                                $image_arr[$i]=$ho_old_images[$i];

                            }
                        }
                        else{
                
                            $old_image_arr[$i]=$ho_old_images[$i];
                        }
                    }//loop
                    if(!empty( $old_image_arr)){
                            $mergedArray = $old_image_arr + $image_arr;
                            uksort($mergedArray, function($a, $b) {
                                return $a - $b;
                        });
                        $r_images=$mergedArray;
                    }else{
                        $r_images= $image_arr;
                    }
            }//else not empty
	       
      $now_added=[];

           for ($i = 0; $i <$count; $i++) {
               if (!empty($pri_id[$i])) {
                    $now_added[]=$pri_id[$i];
                   $condi_for = array('hotel_onb_room_pri_id' => $pri_id[$i]);
                   $fields_rooms = array(
                       'ho_hotel_onb_room_name' => $room_name[$i],
                       'ho_onb_room_type' => $room_type[$i],
                       'ho_onb_desc' => $ho_room_desc[$i],
                       'ho_onb_image' => $r_images[$i]
                   );
           
                   $result = $this->model->alter('hotel_onb_rooms', $condi_for, $fields_rooms);
               } else {
                   $fields_rooms = array(
                       'ho_onb_hotel_onboarding_id' => $id,
                       'ho_hotel_onb_room_name' => $room_name[$i],
                       'ho_onb_room_type' => $room_type[$i],
                       'ho_onb_desc' => $ho_room_desc[$i],
                       'ho_onb_image' => $r_images[$i]
                   );
                   $result = $this->model->insert_data('hotel_onb_rooms', $fields_rooms);
                   
               }
           }//loop

           
           $diff_array = array_diff($old, $now_added);
         if(!empty($diff_array)){
            foreach($diff_array as $diff){
                $c=array('hotel_onb_room_pri_id'=>$diff);
                $row=$this->model->get_row_by_id('hotel_onb_rooms',array('ho_onb_image'),$c);
                $imagePath="../b2c/dev/uploads/hotel_onboard/rooms/".$row->ho_onb_image;
                $r=$this->delete_image($imagePath);
                if($r==true){
                    $this->model->delete('hotel_onb_rooms', $c);
                }
            }
         }
          
            if (empty($result)) { 
                 $this->session->set_flashdata('warning_msg', 'Something went wrong.');
                 redirect('hotel_onboard/room_add/'.$id);
           } else { 
               $this->session->set_flashdata('success_msg', 'Activities Added successfully.');
                redirect('hotel_onboard/room_add/'.$id);
            }
			
		}
		else{
		    	$this->session->set_flashdata('warning_msg', 'There is no Rooms Details to insert.');
				redirect('hotel_onboard/room_add/'.$id);
		}
		
    }

    
   
    
    function status($id, $status){
        $condi=array('hotel_onboarding_id'=>$id);
        if($status=='0'){
            $field=array('hotel_onboarding_status '=>1);	
        }
        else{
            $field=array('hotel_onboarding_status '=>0);		
           
        }
        $this->model->alter('hotel_onboard',$condi ,$field);		
        redirect('hotel_onboard');
        
    }

    function drop($row='')
    {
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
		
		$data=array('delete_status'=>1);		
		$result=$this->model->alter('hotel_onboard',$data,$row);
		if($result) {
			$this->session->set_flashdata('success_msg', 'Deleted Successfully');
			redirect('hotel_onboard');
		}else {
			$this->session->set_flashdata('warning_msg', 'Something went wrong.');
			redirect('hotel_onboard');
		}
	}

   
    function search_list(){
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
        if($admin['admin_type']=='agent'){
			$done_by=$admin['admin_id'];
		}
		else {
			$done_by=0;
		}
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        if($_POST)
        {
            $hotel_name=$this->input->post('hname');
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
            $hotel_name="";
		
            $fdate="";
            $tdate="";
        }
        if($hotel_name==""  && $fdate=="" && $tdate=="")
        {
            
            $hotel_name=$this->session->userdata("hotel_name");
		
            $fdate=$this->session->userdata("fdate");
            $tdate=$this->session->userdata("tdate");
        }
        else
        {
            
            $this->session->set_userdata("hotel_name",$hotel_name);
            $this->session->set_userdata("fdate",$fdate);
            $this->session->set_userdata("tdate",$tdate);
           
        }
		
		
        if($hotel_name!=""  && $fdate=="" && $tdate=="")
        {
            $con = array(
                'hotel_onboarding_hotelname LIKE' => '%' . $hotel_name . '%',
                'hotel_onboarding_delete'=>0, 
                'done_by'=>$done_by

            );
        }


        else if($hotel_name==""   && $fdate=="" && $tdate=="" )
        {
            $con=array(
                'hotel_onboarding_delete'=>0, 
                'done_by'=>$done_by
            );
        }
	
      
        else if($hotel_name==""  && $fdate!="" && $tdate!="")
        {
            $con=array(
                'created_date  >='=>$fdate,
                'created_date  <='=>$tdate,
                'hotel_onboarding_delete'=>0, 
                'done_by'=>$done_by
            );
        }
        else if($hotel_name!=""   && $fdate!="" && $tdate!="")
        {
            $con=array(
                "hotel_onboarding_hotelname LIKE" => '%' . $hotel_name . '%',
                'created_date  >='=>$fdate,
                'created_date  <='=>$tdate,
                'hotel_onboarding_delete'=>0, 
                'done_by'=>$done_by
            );
        }
      
        $select_one = array('hotel_onboarding_hotelname');
        $list = $this->model->get_all('hotel_onboarding', $select_one, $con);
        $count=count($list);
        
        $datas['links']=get_pagination(base_url(). "hotel_onboard/search_list/", $count, $this->per_page, 3);
        
        $select2=array('hotel_onboarding_id','hotel_onboarding_hotelname', 'hotel_onboarding_address','hotel_onboarding_image','hotel_onboarding_latitude_longitude','created_at','hotel_onboarding_status');
        $get_pagination_result=$this->model->pagination_get_all('hotel_onboarding', $select2, $con, $this->per_page, $page,'hotel_onboarding_id','DESC');
       $datas['title']=$this->title;
        $datas['table_rows']=$get_pagination_result;
        $this->load->view('hotel_onboard/ajax_list', $datas);
        
    
     }

     function selection(){
        $id=$this->input->post('by_id');
        $mod=$this->input->post('mod');
       
        if($mod=='stateselection'){
            $con=array('country_id'=>$id);
            $data['sta']=$this->model->get_all_by_order('m_state', array('id','name'), $con,'id','ASC');
            $this->load->view('hotel_onboard/stateselection',$data);
        }
        if($mod=='cityselection'){
            $con=array('country_id'=>$id);
            $data['cit']=$this->model->get_all_by_order('m_city',array('ci_id','name'),$con,'ci_id','ASC');
            $this->load->view('hotel_onboard/cityselection',$data);
        }
     }

     function delete_single_image(){
        $hotel_id=$this->input->post('hotel_id');
        $image_id=$this->input->post('image_id');
        $condi=array('hotel_onboarding_id'=> $hotel_id);
        $select=array('hotel_onboarding_multiple_image');
        $row_hotel=$this->model->get_row_by_id('hotel_onboarding', $select, $condi);
        $image_array=json_decode( $row_hotel->hotel_onboarding_multiple_image);
        if (!empty($image_array)) {
            foreach ($image_array as $index => $img) {
                if ($img->id == $image_id) {
                    $this->delete_image($this->multiple_image_path . $img->image);
                    unset($image_array[$index]);
                }
            }
        
            $image_array = array_values($image_array); 
            $f = ['hotel_onboarding_multiple_image' => json_encode($image_array)];
            $this->model->alter('hotel_onboarding', $condi, $f);
           $hotel_row=$this->model->get_row_by_id('hotel_onboarding', array('hotel_onboarding_multiple_image'), $condi);
            $data['row']=$hotel_row;
         $response=  $this->load->view('hotel_onboard/ajax_images',$data);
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
     //--------------------------------------booking-------------------------
     function hotelBooking()
	{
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
        $datas['login_name']=$admin['admin_type'];
        if($admin['admin_type']=='admin'){
                $done_by=0;
               
            }
            else{
               $done_by=$admin['admin_id'];
            }
      
      
	 $condi=array('agent_id'=>$done_by);
	
		$select=array(
		    'booking_id',
			'participant_details',
			'booking_date',
			'hotel_id',
			'Reservation_id',
			'booking_status',
			'refund_status',
			'user_id','agent_id');

        	$bookList=$this->model->get_all_by_order('hotel_booking',array('booking_id'), $condi,'booking_id','DESC');

        $total_rows=count($bookList);
        $datas['links']=get_pagination(base_url(). "hotel_onboard/ajax_bookings/", $total_rows, $this->per_page, 3);
         $get_pagination_result=$this->model->pagination_get_all('hotel_booking', $select, $condi, $this->per_page, $page,'booking_id','DESC');
        $datas['bookList']=$get_pagination_result;
          $datas['booking_status_array']=booking_status();
        $datas['payment_mode']=payment_mode_array();
        foreach ($datas['payment_mode'] as $method):
            if (isset($method['sub_types'])):
                $sub_types=$method['sub_types'];
            endif;
        endforeach;
        $datas['sub_types']=$sub_types;
         $datas['title']=$this->title;
		$this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('hotel_onboard/bookingList',$datas);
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
      
      
	 $condi=array('agent_id'=>$done_by);
		$select=array(
		    'booking_id',
			'participant_details',
			'booking_date',
			'hotel_id',
			'Reservation_id',
			'booking_status',
			'refund_status',
			'user_id','agent_id');

        	$bookList=$this->model->get_all_by_order('hotel_booking',array('booking_id'), $condi,'booking_id','DESC');
        
       
        $total_rows=count($bookList);
        $datas['links']=get_pagination(base_url(). "hotel_onboard/ajax_bookings/", $total_rows, $this->per_page, 3);
         $get_pagination_result=$this->model->pagination_get_all('hotel_booking', $select, $condi, $this->per_page, $page,'booking_id','DESC');
        $datas['bookList']=$get_pagination_result;
        $datas['booking_status_array']=booking_status();
        $datas['payment_mode']=payment_mode_array();
        foreach ($datas['payment_mode'] as $method):
            if (isset($method['sub_types'])):
                $sub_types=$method['sub_types'];
            endif;
        endforeach;
        $datas['sub_types']=$sub_types;
         $datas['title']=$this->title;
		$this->load->view('hotel_onboard/ajax_bookingList',$datas);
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
		 if($admin['admin_type']=='admin'){
                $done_by=0;
               
            }
            else{
               $done_by=$admin['admin_id'];
            }
      
      

        if($bref!=""  && $fdate=="" && $tdate=="")
        {
            $con=array(
                'Reservation_id'=>$bref,
                'agent_id'=>$done_by
            );
        }


        else if($bref==""   && $fdate=="" && $tdate=="" )
        {
            $con=array(
                'agent_id'=>$done_by
               // 'activity_booking.participant_details >='=>$email
            );
        }
	
      
        else if($bref==""  && $fdate!="" && $tdate!="")
        {
            $con=array(
                'Created_at  >='=>$fdate,
                'Created_at  <='=>$tdate,
                'agent_id'=>$done_by
            );
        }
        else if($bref!=""   && $fdate!="" && $tdate!="")
        {
            $con=array(
                'Reference_id'=>$bref,
                'Created_at  >='=>$fdate,
                'Created_at  <='=>$tdate,
                'agent_id'=>$done_by
            );
        }

    
       
        $totalrows = $this->model->get_all_by_order('hotel_booking',array('booking_id'), $con,'booking_id','DESC'); 
        $count=count($totalrows);
     $datas['links']=get_pagination(base_url(). "hotel_onboard/search_booking/", $count, $this->per_page, 3); 
	 $select=array(
	     'booking_id',
		'participant_details',
		'booking_date',
		'hotel_id',
		'Reservation_id',
		'booking_status',
		'refund_status',
		'user_id','agent_id');
        $result_pagination=$this->model->pagination_get_all( 'hotel_booking',$select,  $con, $this->per_page, $page, 'booking_id','DESC');
          $datas['booking_status_array']=booking_status();
          $datas['payment_mode']=payment_mode_array();
           foreach ($datas['payment_mode'] as $method):
            if (isset($method['sub_types'])):
                $sub_types=$method['sub_types'];
            endif;
        endforeach;
        $datas['sub_types']=$sub_types;
        $datas['bookList']=$result_pagination;
        $this->load->view('hotel_onboard/ajax_bookingList', $datas);

    }
    
    
    
    function actions_update($id, $action){
       switch($action){
            case 'accept':
                    $condi=array('booking_id'=>$id);
                    $fields=array(
                        'booking_status'=>'2');
                    $result= $this->model->alter('hotel_booking',$condi,$fields);
                       if($result=='1'){	
                           $this->session->set_flashdata('success_msg', 'Booking Accepted Successfully');
                            redirect('hotel_onboard/hotelBooking');
                           
                       }
                       else{
                        $this->session->set_flashdata('warning_msg', 'Something went wrong.');
                            redirect('hotel_onboard/hotelBooking');  
                       }
                break;
            case 'cancel':
                 $condi=array('booking_id'=>$id);
                    $fields=array(
                        'booking_status'=>'3',
                        'refund_status'=>'1');
                        $result= $this->model->alter('hotel_booking',$condi,$fields);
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
           $fields=array('cancel_reason'=>json_encode($fields_array));
           $condi=array('booking_id'=>$booking_id);
           $this->model->alter('hotel_booking', $condi, $fields);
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
    
      function booking_detail($booking_id){
            if(!$this->session->userdata('mazaya_in'))
            {
                redirect('madmin/index','refresh');
            }
            $admin=$this->session->userdata('mazaya_in');
            $datas['adm']=$admin;
            $datas['title']=$this->title;
            $condi=array('booking_id'=>$booking_id);
            $select=array('participant_details', 'booking_date','hotel_id', 'Reservation_id', 'user_id', 'Created_at');
            $datas['table_row']=$this->model->get_row_by_id('hotel_booking', $select, $condi);
              if(!empty($this->language)){
       
        		    $datas['language_active'] = $this->language;
        		}else{
        		     $datas['language_active']='english';
        		}
            
            $this->load->view('layout/header_view',$datas);
            $this->load->view('layout/sidebar_view',$datas);
            $this->load->view('hotel_onboard/booking_detail',$datas);
            $this->load->view('layout/footer_view');
    
        }
    /*------------------------POLIcies------------------------------*/
    function room_accessibility(){
        if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
        $datas['title']=$this->title;
		$datas['page']='room_accessibility';
		$obj['hotel_onboarding_id']=$sid=$this->uri->segment(3);
        
        if($sid=="")
		{
			$this->session->set_flashdata('error_msg', 'Please Hotel Details details first');	
			redirect('/hotel_onboard/add','refresh'); 
		}
		else
		{
            $c=array('hotel_onboarding_id'=>$sid);
            $s=array('hotel_onboarding_room_accessibility');
            $get_row=$this->model->get_row_by_id('hotel_onboarding',$s, $c);
            $datas['row']=$get_row;
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('hotel_onboard/room_accessibility',$obj);
			$this->load->view('layout/footer_view');
		}
    }

    function property_accessibility(){
        if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
       $datas['title']=$this->title;
		$datas['page']='property_accessibility';
		$obj['hotel_onboarding_id']=$sid=$this->uri->segment(3);
        if($sid=="")
		{
			$this->session->set_flashdata('error_msg', 'Please Hotel Details details first');	
			redirect('/hotel_onboard/add','refresh'); 
		}
		else
		{ $c=array('hotel_onboarding_id'=>$sid);
            $s=array('hotel_onboarding_property_accessibility');
            $get_row=$this->model->get_row_by_id('hotel_onboarding',$s, $c);
            $datas['row']=$get_row;
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('hotel_onboard/property_accessibility',$obj);
			$this->load->view('layout/footer_view');
		}
    }

    function reservation_policy(){
        if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
        $datas['title']=$this->title;
        $datas['page']='reservation_policy';
		$obj['hotel_onboarding_id']=$sid=$this->uri->segment(3);
        if($sid=="")
		{
			$this->session->set_flashdata('error_msg', 'Please Hotel Details details first');	
			redirect('/hotel_onboard/add','refresh'); 
		}
		else
		{
            $c=array('hotel_onboarding_id'=>$sid);
            $s=array('hotel_onboarding_reservation_policy');
            $get_row=$this->model->get_row_by_id('hotel_onboarding',$s, $c);
            $datas['row']=$get_row;
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('hotel_onboard/reservation_policy',$obj);
			$this->load->view('layout/footer_view');
		}
    }
    function clarifications(){
        if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
       $datas['title']=$this->title;
        $datas['page']='clarifications';
		$datas['hotel_onboarding_id']=$sid=$this->uri->segment(3);
        if($sid=="")
		{
			$this->session->set_flashdata('error_msg', 'Please Hotel Details details first');	
			redirect('/hotel_onboard/add','refresh'); 
		}
		else
		{
            $c=array('hotel_onboarding_id'=>$sid);
            $s=array('hotel_onboarding_certifications');
            $get_row=$this->model->get_row_by_id('hotel_onboarding',$s, $c);
            $datas['row']=$get_row;
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('hotel_onboard/clarifications',$datas);
			$this->load->view('layout/footer_view');
		}
    }

    function add_policies(){
        $mod=$this->input->post('mod');
        $pri_id=$this->input->post('hotel_onboarding_id');
        $c=array('hotel_onboarding_id'=>$pri_id);
        switch($mod){
            case 'room_accessibility':
                $this->form_validation->set_rules('room_accessibility_eng', 'Room Accessibility English','trim|required|xss_clean');
                $this->form_validation->set_rules('room_accessibility_arab', 'Room Accessibility in Arabic','trim|required|xss_clean');
               
                if($this->form_validation->run() == FALSE) {
                    $datas['errors']=validation_errors();
                    $datas['page']='main';
                     $datas['title']=$this->title;
                    $datas['hotel_onboarding_id']=$pri_id;
                    $this->load->view('layout/header_view',$datas);
                    $this->load->view('layout/sidebar_view',$datas);
                    $this->load->view('hotel_onboard/room_accessibility',$datas);
                    $this->load->view('layout/footer_view');
                   
                }
                    else { 
                        $room_accessibility_arr= array(
                            'english' => $this->input->post('room_accessibility_eng'),
                            'arabic' => $this->input->post('room_accessibility_arab')
                        );
                        $json_room_accessibility=json_encode($room_accessibility_arr);
                        $fields=array('hotel_onboarding_room_accessibility'=> $json_room_accessibility);

                        $res = $this->model->alter('hotel_onboarding',$c, $fields);
                        if( $res ) {
                            $this->session->set_flashdata('success_msg', 'Entries created successfully.');
                            redirect('hotel_onboard/room_accessibility'."/".$pri_id);
                        } else {
                            $this->session->set_flashdata('warning_msg', 'Something went wrong.');
                            redirect('hotel_onboard/room_accessibility'."/".$pri_id);
                        }
            
                }//validation else
                break;
        case 'clarifications' :
            $this->form_validation->set_rules('certifications_eng', 'Certifications in English','trim|required|xss_clean');
            $this->form_validation->set_rules('certifications_arab', 'Certifications in Arabic','trim|required|xss_clean');
            if($this->form_validation->run() == FALSE) {
                $datas['errors']=validation_errors();
                $datas['page']='main';
                 $datas['title']=$this->title;
                $datas['hotel_onboarding_id']=$pri_id;
                $this->load->view('layout/header_view',$datas);
                $this->load->view('layout/sidebar_view',$datas);
                $this->load->view('hotel_onboard/clarifications',$datas);
                $this->load->view('layout/footer_view');
               
            }
                else { 
                    $certifications_arr= array(
                        'english' => $this->input->post('certifications_eng'),
                        'arabic' => $this->input->post('certifications_arab')
                    );
            
                    $json_certifications=json_encode($certifications_arr);
           
                    $fields=array( 'hotel_onboarding_certifications'=>  $json_certifications);
                    $res = $this->model->alter('hotel_onboarding',$c, $fields);
                    if( $res ) {
                        $this->session->set_flashdata('success_msg', 'Entries created successfully.');
                        redirect('hotel_onboard/clarifications'."/".$pri_id);
                    } else {
                        $this->session->set_flashdata('warning_msg', 'Something went wrong.');
                        redirect('hotel_onboard/clarifications'."/".$pri_id);
                    }
                 
            }
            break;
        case 'property_accessibility' :
            $this->form_validation->set_rules('propertyaccessibility_eng', 'Property Accessibility in English','trim|required|xss_clean');
            $this->form_validation->set_rules('propertyaccessibility_arab', 'Property Accessibility in Arabic','trim|required|xss_clean');
           
            if($this->form_validation->run() == FALSE) {
                $datas['errors']=validation_errors();
                $datas['page']='main';
                 $datas['title']=$this->title;
                $datas['hotel_onboarding_id']=$pri_id;
                $this->load->view('layout/header_view',$datas);
                $this->load->view('layout/sidebar_view',$datas);
                $this->load->view('hotel_onboard/property_accessibility',$datas);
                $this->load->view('layout/footer_view');
               
            }
                else { 
                    $property_accessibility_arr= array(
                        'english' => $this->input->post('propertyaccessibility_eng'),
                        'arabic' => $this->input->post('propertyaccessibility_arab')
                    );
            
                    $json_property_accessibility=json_encode($property_accessibility_arr);
                   
                   $fields= array('hotel_onboarding_property_accessibility'=> $json_property_accessibility);
                   $res = $this->model->alter('hotel_onboarding',$c, $fields);
                   if( $res ) {
                       $this->session->set_flashdata('success_msg', 'Entries created successfully.');
                       redirect('hotel_onboard/property_accessibility'."/".$pri_id);
                   } else {
                       $this->session->set_flashdata('warning_msg', 'Something went wrong.');
                       redirect('hotel_onboard/property_accessibility'."/".$pri_id);
                   }
        
            }
            break;
        case 'reservation_policy' :
            $this->form_validation->set_rules('reservationpolicy_eng', 'Reservation Policy in English','trim|required|xss_clean');
            $this->form_validation->set_rules('reservationpolicy_arab', 'Reservation Policy in Arabic','trim|required|xss_clean');
           
            if($this->form_validation->run() == FALSE) {
                $datas['errors']=validation_errors();
                $datas['page']='main';
                 $datas['title']=$this->title;
                $datas['hotel_onboarding_id']=$pri_id;
                $this->load->view('layout/header_view',$datas);
                $this->load->view('layout/sidebar_view',$datas);
                $this->load->view('hotel_onboard/reservation_policy',$datas);
                $this->load->view('layout/footer_view');
               
            }
            else { 
                $reservation_policy_arr= array(
                    'english' => $this->input->post('reservationpolicy_eng'),
                    'arabic' => $this->input->post('reservationpolicy_arab')
                );
        
                $json_reservation_policy=json_encode($reservation_policy_arr);
                $fields=array('hotel_onboarding_reservation_policy'=> $json_reservation_policy);
                $res = $this->model->alter('hotel_onboarding',$c, $fields);
                if( $res ) {
                    $this->session->set_flashdata('success_msg', 'Entries created successfully.');
                    redirect('hotel_onboard/reservation_policy'."/".$pri_id);
                } else {
                    $this->session->set_flashdata('warning_msg', 'Something went wrong.');
                    redirect('hotel_onboard/reservation_policy'."/".$pri_id);
                }
        
            }
            break;
        }//swtich close
       
    }

}
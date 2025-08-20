<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class hotel_onboard extends CI_Controller 
{
		public $from;
		public $head;
		public $mailConfig;
        var $per_page=10;
        public $multiple_image_path;
        public $single_image_path;
        var $title;

	public function __construct()
	{
		parent::__construct();
       
	//	$this->load->model('hotel_onboard_model','model');
        $this->load->model('common_model','model');
        $this->load->library('form_validation');
		$this->load->model('admin_model');
        $this->load->helper('pagination_helper');
        $this->load->helper('file_helper');
		$this->load->helper('url');
        $language = $this->session->userdata('site_lang') ?? 'english';
        $this->lang->load('sidemenu', $language);
        $this->lang->load('common', $language);
        $this->multiple_image_path="../b2c/dev/uploads/hotel_onboard/main_multiple/";
        $this->single_image_path='../b2c/dev/uploads/hotel_onboard/main/';
        $this->title='Hotel Onboarding';
       
      
    }

    function index(){
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
        $datas['title']=$this->title;
		$condi=array('hotel_onboarding_delete'=>0, 'hotel_onboarding_status'=>1);
        $select=array('hotel_onboarding_id','hotel_onboarding_hotelname', 'hotel_onboarding_address','hotel_onboarding_image','hotel_onboarding_latitude_longitude','created_at','hotel_onboarding_status');
        $datas['table_rows']=$this->model->get_all("hotel_onboarding ",$select, $condi);
		$this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('hotel_onboard/index',$datas);
        $this->load->view('layout/footer_view');
    }

    function add(){
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
      
        $datas['title']=$this->title;
		$datas['page']='main';
        $country_select=array('iso','co_id','nicename');
        $datas['country']=$this->model->get_all('m_country',$country_select, array('status'=>'1','delete_status'=>'0'));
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
		$datas['page']='main';
        $datas['title']=$this->title;
        $this->form_validation->set_rules('hotel_name_eng', 'Hotel Name in English','trim|required|xss_clean');
		$this->form_validation->set_rules('hotel_name_arab', 'Hotel Name in Arabic','trim|required|xss_clean');
         $this->form_validation->set_rules('scountry', 'Country','trim|required|xss_clean');
		 $this->form_validation->set_rules('sstate', 'State','trim|required|xss_clean');
         $this->form_validation->set_rules('scity', 'City','trim|required|xss_clean');
		 $this->form_validation->set_rules('address_eng', 'Address in English','trim|required|xss_clean');
		 $this->form_validation->set_rules('address_arab', 'Address in Arabic','trim|required|xss_clean');
		  $this->form_validation->set_rules('discription_eng', 'Description English','trim|required|xss_clean');
		 $this->form_validation->set_rules('discription_arab', 'Description Arabic','trim|required|xss_clean');
        $this->form_validation->set_rules('longitude', 'Longitude','trim|required|xss_clean');
        $this->form_validation->set_rules('latitude', 'Latitude','trim|required|xss_clean');
        $this->form_validation->set_rules('HotelRating', 'Rating','trim|required|xss_clean');
        
        if($this->form_validation->run() == FALSE) { //print_r(validation_errors());exit;
			$data['errors']=validation_errors();
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
			$this->load->view('hotel_onboard/add',$data);
			$this->load->view('layout/footer_view');
		}
		else { 
            if (!empty($_FILES['userfile']['name']) ) { 
                $allowed_types='jpg|JPG|JPEG|jpeg|gif|GIF|png|PNG';
                $ext=pathinfo($_FILES['userfile']['name'], PATHINFO_EXTENSION);
                $randomnumber = rand(123456,654321);
                $newfilename = $randomnumber . "." . $ext ;
               // $foractual=$newfilename;
                $upload_result= handle_file_upload('userfile',$this->single_image_path, $allowed_types,'2048',$newfilename);
               
                if(empty($upload_result['upload_data']['error'])){
                    $newfilename=$newfilename;
                }
                else{ 
                         $newfilename = "default.jpg";
                     }
            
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
                    $uploadPath = $this->multiple_image_path; 
                    $data= handle_file_upload('file',$uploadPath, $allowed_types,'0',$newName);
                    $image_arr[]=$data['upload_data']['file_name'];
                    
                }
                $json_images = json_encode($image_arr);
                
            }
            else
            {
                $json_images=NULL;
            }
           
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
            //------------------------------POLICIES--------------------------------
            $reservation_policy_arr= array(
				'english' => $this->input->post('reservationpolicy_eng'),
				'arabic' => $this->input->post('reservationpolicy_arab')
			);

            $json_reservation_policy=json_encode($reservation_policy_arr);

            $room_accessibility_arr= array(
				'english' => $this->input->post('room_accessibility_eng'),
				'arabic' => $this->input->post('room_accessibility_arab')
			);
            $json_room_accessibility=json_encode($room_accessibility_arr);

            $property_accessibility_arr= array(
				'english' => $this->input->post('propertyaccessibility_eng'),
				'arabic' => $this->input->post('propertyaccessibility_arab')
			);

            $json_property_accessibility=json_encode($property_accessibility_arr);

            $certifications_arr= array(
				'english' => $this->input->post('certifications_eng'),
				'arabic' => $this->input->post('certifications_arab')
			);

            $json_certifications=json_encode($certifications_arr);
           
          
            $fields=array(
                'hotel_onboarding_hotelname'=>$json_hotel_name,
                'hotel_onboarding_address'=>$json_hotel_address,
                'hotel_onboarding_country'=>$this->input->post('scountry'),
                'hotel_onboarding_city'=>$this->input->post('scity'),
                'hotel_onboarding_description'=>$json_description,
                'hotel_onboarding_image'=>$newfilename,
                'hotel_onboarding_latitude_longitude'=>$longitude_latitude_json,
                'hotel_onboarding_multiple_image'=>$json_images,
                'hotel_onboarding_rating'=>$this->input->post('HotelRating'),
                'hotel_features_json'=>$features_json,
                'hotel_onboarding_room_accessibility'=> $json_room_accessibility,
                'hotel_onboarding_property_accessibility'=> $json_property_accessibility,
                'hotel_onboarding_certifications'=>  $json_certifications ,
                'hotel_onboarding_reservation_policy'=> $json_reservation_policy,
                'created_at'=>date('Y-m-d h:i:s')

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
        $country_select=array('iso','co_id','nicename');
        $datas['country']=$this->model->get_all('m_country',$country_select, array('status'=>'1','delete_status'=>'0'));
        $state_select=array('id','name');
        $datas['sta']=$this->model->get_all('m_state',$state_select, array('status'=>'1','delete'=>'0'));
        $city_select=array('ci_id','name');
        $datas['cit']=$this->model->get_all('m_city',$city_select, array('status'=>'1','delete'=>'0'));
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
             
            $row=$this->model->get_row_by_id('hotel_onboarding',$select, $condi);
            $datas['row']=$row;
            $city_row=$this->model->get_row_by_id('m_city',array('state_id'), array('ci_id'=>$row->hotel_onboarding_city));
            $datas['selectedState']=$city_row->state_id;
            $datas['title']='Hotel Onboarding';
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
       $datas['title']=$this->title;
       $condi=array('hotel_onboarding_id'=>$pri_id);
       $country_select=array('iso','co_id','nicename');
       $datas['country']=$this->model->get_all('m_country',$country_select, array('status'=>'1','delete_status'=>'0'));
       $state_select=array('country_id','id','name');
       $datas['sta']=$this->model->get_all('m_state',$state_select, array('status'=>'1','delete'=>'0'));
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
         'hotel_onboarding_latitude_longitude','hotel_onboarding_rating'
         );
       $datas['row']=$this->model->get_row_by_id('hotel_onboarding',$select, $condi);
       $this->form_validation->set_rules('hotel_name_eng', 'Hotel Name in English','trim|required|xss_clean');
		$this->form_validation->set_rules('hotel_name_arab', 'Hotel Name in Arabic','trim|required|xss_clean');
         $this->form_validation->set_rules('scountry', 'Country','trim|required|xss_clean');
		 $this->form_validation->set_rules('sstate', 'State','trim|required|xss_clean');
         $this->form_validation->set_rules('scity', 'City','trim|required|xss_clean');
		 $this->form_validation->set_rules('address_eng', 'Address in English','trim|required|xss_clean');
		 $this->form_validation->set_rules('address_arab', 'Address in Arabic','trim|required|xss_clean');
		  $this->form_validation->set_rules('discription_eng', 'Description English','trim|required|xss_clean');
		 $this->form_validation->set_rules('discription_arab', 'Description Arabic','trim|required|xss_clean');
        $this->form_validation->set_rules('longitude', 'Longitude','trim|required|xss_clean');
        $this->form_validation->set_rules('latitude', 'Latitude','trim|required|xss_clean');
        $this->form_validation->set_rules('HotelRating', 'Rating','trim|required|xss_clean');
       if($this->form_validation->run() == FALSE) {// print_r(validation_errors());exit;
           $datas['errors']=validation_errors();
           $datas['title']='Hotel Onboarding';
           $datas['hotel_onboarding_id']=$pri_id;
           $this->load->view('layout/header_view',$datas);
           $this->load->view('layout/sidebar_view',$datas);
           $this->load->view('hotel_onboard/edit',$data);
           $this->load->view('layout/footer_view');
          
       }
       else { 

        $old_image=$this->input->post('image');
        if (!empty($_FILES['userfile']['name']) ) { 
            $allowed_types='jpg|JPG|JPEG|jpeg|gif|GIF|png|PNG';
            $ext=pathinfo($_FILES['userfile']['name'], PATHINFO_EXTENSION);
            $randomnumber = rand(123456,654321);
            $newfilename = $randomnumber . "." . $ext ;
            $upload_result= handle_file_upload('userfile',$this->single_image_path, $allowed_types,'2048',$newfilename);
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
                $uploadPath =  $this->multiple_image_path; 
                $data= handle_file_upload('file',$uploadPath, $allowed_types,'0',$newName);
                $image_arr[]=$data['upload_data']['file_name'];
                
            }
            if(!empty($this->input->post('multiimage_old'))){ 
                    $existing_image_arr=$this->input->post('multiimage_old');
                    $merged_array = array_merge($existing_image_arr, $image_arr);
                    $json_images = json_encode($merged_array);
            }
            else{ 
                $json_images=json_encode($image_arr);
            }
            
        }
        else if(!empty($this->input->post('multiimage_old'))){ 
        
            $json_images=json_encode($this->input->post('multiimage_old'));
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
      
         //------------------------------POLICIES--------------------------------
         $reservation_policy_arr= array(
            'english' => $this->input->post('reservationpolicy_eng'),
            'arabic' => $this->input->post('reservationpolicy_arab')
        );

        $json_reservation_policy=json_encode($reservation_policy_arr);

        $room_accessibility_arr= array(
            'english' => $this->input->post('room_accessibility_eng'),
            'arabic' => $this->input->post('room_accessibility_arab')
        );
        $json_room_accessibility=json_encode($room_accessibility_arr);

        $property_accessibility_arr= array(
            'english' => $this->input->post('propertyaccessibility_eng'),
            'arabic' => $this->input->post('propertyaccessibility_arab')
        );

        $json_property_accessibility=json_encode($property_accessibility_arr);

        $certifications_arr= array(
            'english' => $this->input->post('certifications_eng'),
            'arabic' => $this->input->post('certifications_arab')
        );

        $json_certifications=json_encode($certifications_arr);
        $fields=array(
            'hotel_onboarding_hotelname'=>$json_hotel_name,
            'hotel_onboarding_address'=>$json_hotel_address,
            'hotel_onboarding_country'=>$this->input->post('scountry'),
            'hotel_onboarding_city'=>$this->input->post('scity'),
            'hotel_onboarding_description'=>$json_description,
            'hotel_onboarding_image'=>$newfilename,
            'hotel_onboarding_latitude_longitude'=>$longitude_latitude_json,
            'hotel_onboarding_multiple_image'=>$json_images,
            'hotel_onboarding_rating'=>$this->input->post('HotelRating'),
            'hotel_features_json'=>$features_json,
            'hotel_onboarding_room_accessibility'=> $json_room_accessibility,
            'hotel_onboarding_property_accessibility'=> $json_property_accessibility,
            'hotel_onboarding_certifications'=>  $json_certifications ,
            'hotel_onboarding_reservation_policy'=> $json_reservation_policy,
            'updated_at'=>date('Y-m-d h:i:s')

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
            //get rooms details by hotel_onboarding_id
            $condi_room=array('ho_onb_hotel_onboarding_id '=>$hotel_onboarding_id);
            $select_room=array('ho_hotel_onb_room_name', 'ho_onb_room_type','ho_onb_image','ho_onb_desc','ho_onb_hotel_onboarding_id','hotel_onb_room_pri_id');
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
                
                            $data = handle_file_upload('file', $uploadPath, $allowed_types, '0', $newName);
            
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

    function terms_conditions(){
        if(!$this->session->userdata('mazaya_in'))
       {
           redirect('madmin/index','refresh');
       }
       $admin=$this->session->userdata('mazaya_in');
       $data['adm']=$admin;
       $hotel_onboarding_id=$this->uri->segment(3);
       if($hotel_onboarding_id=="")
       {
           $this->session->set_flashdata('error_msg', 'Please Hotel Onboarding Details first');	
           redirect('/hotel_onboard/add','refresh'); 
       }
       else
       {
          
           $data['page']='terms';
           $data['title']="Terms & Conditions";
           $data['hotel_onboarding_id']=$hotel_onboarding_id;
           $select=array('hotel_onboarding_terms ');
           $condi=array('hotel_onboarding_id'=>$hotel_onboarding_id);
           $terms_row=$this->model->get_row_by_id('hotel_onboarding', $select, $condi);
           $terms_arr=json_decode($terms_row->hotel_onboarding_terms, true);
           $data['terms_eng']=$terms_arr['eng'];
           $data['terms_arab']=$terms_arr['arab'];
           $this->load->view('layout/header_view',$data);
           $this->load->view('layout/sidebar_view');
           $this->load->view('hotel_onboard/terms_conditions',$data);
           $this->load->view('layout/footer_view');
       }

   }
   
   function terms_conditions_add(){
           $hotel_onboarding_id =$this->input->post('hotel_onboarding_id');
       
        if(!$this->session->userdata('mazaya_in'))
       {
           redirect('madmin/index','refresh');
       }
       $admin=$this->session->userdata('mazaya_in');
       $datas['adm']=$admin;
       $datas['page']='terms';
        $this->form_validation->set_rules('terms_eng', 'Terms & Conditions English','trim|required|xss_clean');
       $this->form_validation->set_rules('terms_arab', 'Terms & Conditions Arabic','trim|required|xss_clean');
        
       $datas['title']=$this->title;
       $datas['hotel_onboarding_id']=$hotel_onboarding_id;
   
         if($this->form_validation->run() == FALSE) {
           $data['errors']=validation_errors();
           $datas['title']="Terms & Conditions";
           $this->load->view('layout/header_view',$datas);
           $this->load->view('layout/sidebar_view',$datas);
           $this->load->view('hotel_onboard/terms_conditions',$datas);
           $this->load->view('layout/footer_view');
          
       }
       else { 
         $terms_arr= array(
               'eng' => $this->input->post('terms_eng'),
               'arab' => $this->input->post('terms_arab')
           );
           $terms_json=json_encode($terms_arr);
          
           $fields=array('hotel_onboarding_terms'=>$terms_json);
           $condi=array('hotel_onboarding_id'=>$hotel_onboarding_id);
          $result= $this->model->alter('hotel_onboarding',$condi, $fields);
         
              if( $result ) {;
               $this->session->set_flashdata('success_msg', 'Entries created successfully.');
               redirect('hotel_onboard/terms_conditions'."/".$hotel_onboarding_id);
           } else {
               $this->session->set_flashdata('warning_msg', 'Something went wrong.');
               redirect('hotel_onboard/terms_conditions'."/".$hotel_onboarding_id);
           }
       }
   }

   function cancellation_policy( ){
    $hotel_onboarding_id=$this->uri->segment(3);
        if(!$this->session->userdata('mazaya_in'))
       {
           redirect('madmin/index','refresh');
       }
       $admin=$this->session->userdata('mazaya_in');
       $data['adm']=$admin;
        $select=array('hotel_onboarding_cancellation ');
           $condi=array('hotel_onboarding_id'=>$hotel_onboarding_id);
           $cancel_row=$this->model->get_row_by_id('hotel_onboarding', $select, $condi);
          
           $cancel_arr=json_decode($cancel_row->hotel_onboarding_cancellation, true);
           $data['cancel_eng']=$cancel_arr['eng'];
           $data['cancel_arab']=$cancel_arr['arab'];
       $data['title']="Cancellation Policy";
       if($hotel_onboarding_id=="")
       {
           $this->session->set_flashdata('error_msg', 'Please Hotel Onboarding Details first');	
           redirect('/hotel_onboard/add','refresh'); 
       }
       else
       {
           $data['page']='cancelation';
           $data['hotel_onboarding_id']=$hotel_onboarding_id;
           $this->load->view('layout/header_view',$data);
           $this->load->view('layout/sidebar_view');
           $this->load->view('hotel_onboard/cancellation_policy',$data);
           $this->load->view('layout/footer_view');
       }

   }
   
    function cancellation_add(){
           $hotel_onboarding_id =$this->input->post('hotel_onboarding_id');
       
        if(!$this->session->userdata('mazaya_in'))
       {
           redirect('madmin/index','refresh');
       }
       $admin=$this->session->userdata('mazaya_in');
       $datas['adm']=$admin;
       $datas['page']='cancelation';
       
         $this->form_validation->set_rules('cance_eng', 'Cancellation Policy English','trim|required|xss_clean');
       $this->form_validation->set_rules('cance_arab', 'Cancellation Policy Arabic','trim|required|xss_clean');
   
       $datas['hotel_onboarding_id']=$hotel_onboarding_id;
   
         if($this->form_validation->run() == FALSE) {
           $datas['errors']=validation_errors();
           
           $datas['title']="Cancellation Policy";
           $this->load->view('layout/header_view',$datas);
           $this->load->view('layout/sidebar_view',$datas);
           $this->load->view('hotel_onboard/cancellation_add',$datas);
           $this->load->view('layout/footer_view');
          
       }
       else { 
        
           $cancel_arr= array(
               'eng' => $this->input->post('cance_eng'),
               'arab' => $this->input->post('cance_arab')
           );
           $cancel_json=json_encode($cancel_arr);
           $fields=array('hotel_onboarding_cancellation'=>$cancel_json);
           $condi=array('hotel_onboarding_id'=>$hotel_onboarding_id);
          $result= $this->model->alter('hotel_onboarding',$condi, $fields);
         
              if( $result ) {;
               $this->session->set_flashdata('success_msg', 'Entries created successfully.');
               redirect('hotel_onboard/cancellation_policy'."/".$hotel_onboarding_id);
           } else {
               $this->session->set_flashdata('warning_msg', 'Something went wrong.');
               redirect('hotel_onboard/cancellation_policy'."/".$hotel_onboarding_id);
           }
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
                'hotel_onboarding_hotelname LIKE' => '%' . $hotel_name . '%'
            );
        }


        else if($hotel_name==""   && $fdate=="" && $tdate=="" )
        {
            $con=array(
             
            );
        }
	
      
        else if($hotel_name==""  && $fdate!="" && $tdate!="")
        {
            $con=array(
                'created_date  >='=>$fdate,
                'created_date  <='=>$tdate
            );
        }
        else if($hotel_name!=""   && $fdate!="" && $tdate!="")
        {
            $con=array(
                "hotel_onboarding_hotelname LIKE" => '%' . $hotel_name . '%',
                'created_date  >='=>$fdate,
                'created_date  <='=>$tdate
            );
        }
      
        $select_one = array('hotel_onboarding_hotelname');
        $list = $this->model->get_all('hotel_onboarding', $select_one, $con);
        $count=count($list);
        
        $datas['links']=get_pagination(base_url(). "hotel_onboard/search_list/", $count, $this->per_page, 3);
        
        $select2=array('hotel_onboarding_id','hotel_onboarding_hotelname', 'hotel_onboarding_address','hotel_onboarding_image','hotel_onboarding_latitude_longitude','created_at','hotel_onboarding_status');
        $get_pagination_result=$this->model->pagination_get_all('hotel_onboarding', $select2, $con, $this->per_page, $page,'hotel_onboarding_id','DESC');
       
        $datas['title']="Hotel Onboarding";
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
            $con=array('state_id'=>$id);
            $data['cit']=$this->model->get_all_by_order('m_city',array('ci_id','name'),$con,'ci_id','ASC');
            $this->load->view('hotel_onboard/cityselection',$data);
        }
     }

     function delete_image($image_path){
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
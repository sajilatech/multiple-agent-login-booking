<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class holiday_package extends CI_Controller 
{
		public $from;
		public $head;
		public $mailConfig;
		public $baseUrl;
		var $per_page=100;
		var $language;
		var $title;
	public function __construct()
	{
		parent::__construct();
	
        $this->baseUrl="../b2c/dev/uploads/";
        $this->load->library('email', $this->mailConfig);
		
		$this->load->library('form_validation');
			$this->load->model('common_model','model');
		$this->load->model('admin_model');
    	$this->load->helper('pagination_helper');
    	$this->load->helper('file_helper');
		$this->load->helper('url');
		 $this->load->helper("array");
	   $this->language = $this->session->userdata('site_lang') ?? 'english';
        $this->lang->load('sidemenu', $this->language);
        $this->lang->load('activity', $this->language);
         $this->lang->load('common', $this->language);
		$this->load->library('session');
		$this->title='Holiday Packages';
		$this->clear_cache();	
	}
	
	function index()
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
        $datas['image_path']=$this->baseUrl."holiday/featured/small/";
        $datas['pack_type']=pack_type();
		$datas['title']=$this->title;
		$select=array('id','title');
		if($admin['admin_type']=='agent'){
			$done_by=$admin['admin_id'];
		}
		else {
			$done_by=0;
		}
		
		$condi=array(
			'delete_status'=>0,
			'done_by'=>$done_by
		);
		
			$datas['pack_title']=$this->model->get_all_by_order("holiday_package",$select ,$condi,'id','DESC');
		 $totalrows = $this->model->get_all_by_order('holiday_package',array('id'), $condi,'id','DESC'); 
		
        $count=count($totalrows);
        $datas['links']=get_pagination(base_url(). "holiday_package/ajax_list/", $count, $this->per_page, 3); 
	    $select=array(
	            'id',
		    'title',
		    'package_price',
		    'night_duration','day_duration',
		    'created_date',
		    'package_status',
		    'featured_image',
		    'pack_type');
        $result_pagination=$this->model->pagination_get_all( 'holiday_package',$select,  $condi, $this->per_page, $page, 'id','DESC');
        $datas['packList']=$result_pagination;
	
		
		$this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('holiday/package_list',$datas);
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
		if(!empty($this->language)){
		 $datas['language_active'] = $this->language;
		}else{
		     $datas['language_active']='english';
		}
        $datas['image_path']=$this->baseUrl."holiday/featured/small/";
        $datas['pack_type']=pack_type();
		$datas['title']=$this->title;
		$select=array('id','title');
		if($admin['admin_type']=='agent'){
			$done_by=$admin['admin_id'];
		}
		else {
			$done_by=0;
		}
		
		$condi=array(
			'delete_status'=>0,
			'done_by'=>$done_by
		);
		
		
		 $totalrows = $this->model->get_all_by_order('holiday_package',array('id'), $condi,'id','DESC'); 
		
        $count=count($totalrows);
        $datas['links']=get_pagination(base_url(). "holiday_package/ajax_list/", $count, $this->per_page, 3); 
	    $select=array(
	            'id',
		    'title',
		    'package_price',
		    'night_duration','day_duration',
		    'created_date',
		    'package_status',
		    'featured_image',
		    'pack_type');
        $result_pagination=$this->model->pagination_get_all( 'holiday_package',$select,  $condi, $this->per_page, $page, 'id','DESC');
        $datas['packList']=$result_pagination;
		$datas['pack_title']=$this->model->get_all_by_order("holiday_package",$select ,$condi,'id','DESC');
		 $this->load->view('holiday/ajax_list',$datas);
   }
        
    function search_packages(){
		if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
        
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
		if($admin['admin_type']=='agent'){
			$done_by=$admin['admin_id'];
		}
		else {
			$done_by=0;
		}
		
        if($_POST)
        {
            $title=$this->input->post('title');
		if($title=='0'){
		    $title="";
		}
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
            $title="";
		
            $fdate="";
            $tdate="";
        }
        if($title==""  && $fdate=="" && $tdate=="")
        {
            
            $title=$this->session->userdata("title");
            $fdate=$this->session->userdata("fdate");
            $tdate=$this->session->userdata("tdate");
        }
        else
        {
            
            $this->session->set_userdata("title",$title);
            $this->session->set_userdata("fdate",$fdate);
            $this->session->set_userdata("tdate",$tdate);
           
        }
		
		
        if($title!=""  && $fdate=="" && $tdate=="")
        {
            $con=array(
              "JSON_UNQUOTE(JSON_EXTRACT(holiday_package.title, '$.english')) LIKE" => "%$title%",
			  'done_by'=>$done_by,
			  'delete_status'=>0

            );
        }


        else if($title==""   && $fdate=="" && $tdate=="" )
        {
            $con=array(
             'delete_status'=>0,
			'done_by'=>$done_by
            );
        }
	
      
        else if($title==""  && $fdate!="" && $tdate!="")
        {
            $con=array(
                'holiday_package.created_date  >='=>$fdate,
                'holiday_package.created_date  <='=>$tdate,
				'delete_status'=>0,
				'done_by'=>$done_by
            );
        }
        else if($title!=""   && $fdate!="" && $tdate!="")
        {
            $con=array(
                "JSON_UNQUOTE(JSON_EXTRACT(holiday_package.title, '$.english')) LIKE" => "%$title%",
                'holiday_package.created_date  >='=>$fdate,
                'holiday_package.created_date  <='=>$tdate,
				'delete_status'=>0,
				'done_by'=>$done_by
            );
        }

        $totalrows = $this->model->get_all('holiday_package',array('id'), $con); 
        $count=count($totalrows);
        $datas['links']=get_pagination(base_url(). "holiday_package/search_packages/", $count, $this->per_page, 3);
        $s=array('*');
        $result_pagination=$this->model->pagination_get_all('holiday_package', $s, $con, $this->per_page, $page,'id','DESC');
        $datas['packList']=$result_pagination;
        $this->load->view('holiday/ajax_list', $datas);
        
    }
    
	function addPackage()
    {
 
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
		$datas['page']='main';
	   $them_cond=array('holiday_theme_status'=>'1', 'holiday_theme_delete'=>'0');
	    $select_theme=array('holiday_theme_id','holiday_theme_name');
	   	$theme_rows=$this->model->get_all_by_order("holiday_package_themes",$select_theme, $them_cond,'holiday_theme_id','ASC');
		$datas['pack_type']=pack_type();
		$datas['flight_array']=flight_array();
		$datas['fair_type_array']=fair_type();
		$datas['theme_rows']=$theme_rows;	
		 $country_select=array('iso','co_id','nicename');
        $datas['country']=$this->model->get_all('m_country',$country_select, array());
	//	$condi_country=array('status'=>'1');
	//	$datas['country']=$this->home_model->getAllCountry(); 
        $datas['title']=$this->title;
       
		$this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('holiday/addPackage',$datas);
        $this->load->view('layout/footer_view');
    }
    
	function insert()
    {
		if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
         $country_select=array('iso','co_id','nicename');
        $datas['country']=$this->model->get_all('m_country',$country_select, array());
        $datas['adm']=$admin;
		$datas['page']='main';
        $datas['title']=$this->title;
	   $them_cond=array('holiday_theme_status'=>'1', 'holiday_theme_delete'=>'0');
	    $select_theme=array('holiday_theme_id','holiday_theme_name');
	   	$theme_rows=$this->model->get_all_by_order("holiday_package_themes",$select_theme, $them_cond,'holiday_theme_id','ASC');
		$datas['theme_rows']=$theme_rows;
		$datas['pack_type']=pack_type();
		$datas['flight_array']=flight_array();
		$datas['fair_type_array']=fair_type();
		$this->form_validation->set_rules('title_eng', 'Title in English','trim|required|xss_clean');
		$this->form_validation->set_rules('title_arab', 'Title in Arabic','trim|required|xss_clean');
		$this->form_validation->set_rules('expiry_date', 'Expiry date','trim|required|xss_clean');
		$this->form_validation->set_rules('package_date', 'Package Start date','trim|required|xss_clean');
		$this->form_validation->set_rules('country', 'Country','trim|required|xss_clean');
		$this->form_validation->set_rules('city', 'City','trim|required|xss_clean');
		 $this->form_validation->set_rules('day', 'Day','trim|required|xss_clean');
		 $this->form_validation->set_rules('night', 'Night','trim|required|xss_clean');
		 $this->form_validation->set_rules('price', 'Price','trim|required|xss_clean');
		  $this->form_validation->set_rules('price_per_person', 'Price Per Person','trim|required|xss_clean');
		 $this->form_validation->set_rules('with_flight', 'Select With Or Without Flight','trim|required|xss_clean');
		 $this->form_validation->set_rules('theme', 'Theme','trim|required|xss_clean');
		 $this->form_validation->set_rules('pack_type', 'Select Type','trim|required|xss_clean');
		 $this->form_validation->set_rules('des_eng', 'Description in English','trim|required|xss_clean');
		 $this->form_validation->set_rules('des_arab', 'Description in Arabic','trim|required|xss_clean');
	    $this->form_validation->set_rules('features_eng[]', 'Features English', 'trim|required|xss_clean');
        $this->form_validation->set_rules('features_arab[]', 'Features Arabic', 'trim|required|xss_clean');
		$this->form_validation->set_rules('max_count', 'Maximum Count','trim|required|xss_clean');

		$this->form_validation->set_rules('location', 'Location','trim|required|xss_clean');
		$this->form_validation->set_rules('longi', 'Longittude','trim|required|xss_clean');
		$this->form_validation->set_rules('latti', 'Lattitude','trim|required|xss_clean');
		$this->form_validation->set_rules('hotel_rating', 'Hotel Rating','trim|required|xss_clean');
		if($this->form_validation->run() == FALSE) { 
			$datas['errors']=validation_errors();
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
			$this->load->view('holiday/addPackage',$datas);
			$this->load->view('layout/footer_view');
           
		}
		else { 
		
		   $features_eng = $this->input->post('features_eng');
            $features_arab = $this->input->post('features_arab');
            $features_arr = [];
            
            if (!empty($features_eng)) {
                $count = count($features_eng);
                for ($i = 0; $i < $count; $i++) {
                    $id = $i + 1;
                    $features_arr[] = array(
                       
                        'english' => $features_eng[$i],
                        'arabic' => $features_arab[$i]
                    );
                }
            $features_json=json_encode($features_arr);
               
            }
		
			$title_eng=trim($this->input->post('title_eng'));
			$title_arab=trim($this->input->post('title_arab'));
			$des_eng=trim($this->input->post('des_eng'));
			$des_arab=trim($this->input->post('des_arab'));
			$terms_eng=trim($this->input->post('terms_eng'));
			$terms_arab=trim($this->input->post('terms_arab'));
			$cance_eng=trim($this->input->post('cance_eng'));
			$cance_arab=trim($this->input->post('cance_arab'));
			$pack_type=trim($this->input->post('pack_type'));
			$with_flight =trim($this->input->post('with_flight'));
			$theme=trim($this->input->post('theme'));
			$titles = array(
				'english' => $title_eng,
				'arabic' => $title_arab
			);
			$description = array(
				'english' => $des_eng,
				'arabic' => $des_arab
			);
			$terms = array(
				'english' => $terms_eng,
				'arabic' => $terms_arab
			);
			$cancellation = array(
				'english' => $cance_eng,
				'arabic' => $cance_arab
			);
			  $insurance1=trim($this->input->post('insurancepolicy_eng'));
            $insurance2=trim($this->input->post('insurancepolicy_arab')); 
            $insurance_policy[]     =   array(
                'english'    => $insurance1,
                'arabic'    => $insurance2
            );
            $insurancepolicy_arr    =   json_encode($insurance_policy);



            $accessibility1=trim($this->input->post('accessibility_eng'));
            $accessibility2=trim($this->input->post('accessibility_arab')); 
            $accessibility[]     =   array(
                'english'    => $accessibility1,
                'arabic'    => $accessibility2
            );
            $accessibility_arr    =   json_encode($accessibility);


            $bookingpolicy1=trim($this->input->post('bookingpolicy_eng'));
            $bookingpolicy2=trim($this->input->post('bookingpolicy_arab')); 
            $bookingpolicy[]     =   array(
                'english'    => $bookingpolicy1,
                'arabic'    => $bookingpolicy2
            );
            $bookingpolicy_arr    =   json_encode($bookingpolicy);
			$json_titles = json_encode($titles);
			$json_des=json_encode($description);
			$json_cance=json_encode($cancellation);
			$json_terms=json_encode($terms);
			$allowed_types='jpg|JPG|JPEG|jpeg|gif|GIF|png|PNG';
				
			if (!empty($_FILES['userfile']['name']) ) {
						$ext=pathinfo($_FILES['userfile']['name'], PATHINFO_EXTENSION);
						$randomnumber = rand(123456,654321);
						$newfilename = $randomnumber . "." . $ext ;
						$foractual=$newfilename;
						$upload_result= handle_file_upload('userfile',$this->baseUrl.'holiday/featured/small/', $allowed_types,'2048',$newfilename);
					if(empty($upload_result['upload_data']['error'])){
						
					
					}
					else{
					$newfilename = $newfilename;
					}
					
			}
			else{
				 	$newfilename = "default.jpg";
				 }
				

				 if(!empty($_FILES['userfile2']['name'])){
					$upload_result2= handle_file_upload('userfile2',$this->baseUrl.'holiday/featured/actual/', $allowed_types,'0',$foractual);

				 }
				 else{
					$newfilename2 = "default.jpg";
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
						$uploadPath = $this->baseUrl. "holiday/multiple/"; 
						$data= handle_file_upload('file',$uploadPath, $allowed_types,'0',$newName);
						$image_arr[]=$data['upload_data']['file_name'];
						
					}
					$json_images = json_encode($image_arr);
					
				}
				else
				{
					$json_images=NULL;
				}
				
				if($admin['admin_type']=='agent'){
					$done_by=$admin['admin_id'];
				}
				else {
					$done_by=0;
				}
			$data = array(
				'image' => $json_images,
				'description' => $json_des,
				'title' => $json_titles,
				'featured_image' => $newfilename,
				'features_json'=>$features_json,
				'package_price' => trim($this->input->post('price')),
				'price_per_person'=>trim($this->input->post('price_per_person')),
				'day_duration' => $this->input->post('day'),
				'night_duration' =>trim( $this->input->post('night')),
				'country_id'=>$this->input->post('country'),
				'city_id'=>$this->input->post('city'),
				'with_flight'=>$this->input->post('with_flight'),
				'pack_type'=>$this->input->post('pack_type'),
				'fair_type'=>$this->input->post('fair_type'),
				'hotel_star'=>$this->input->post('hotel_star'),
				'number_activities'=>$this->input->post('no_activities'),
				'theme'=>$this->input->post('theme'),
				'package_date'=>$this->input->post('package_date'),
				'expiry_date'=>$this->input->post('expiry_date'),
				'location'=>$this->input->post('location'),
				'lattitude '=>$this->input->post('latti'),
			'longittude '=>$this->input->post('longi'),
				'maximum_booking_count'=>$this->input->post('max_count'),
				'free_cancellation '=>$this->input->post('free_cancellation'),
				'reservenow_paylater '=>$this->input->post('reservenow_paylater'),
					'have_instructor '=>$this->input->post('have_instructor'),
					'refundable '=>$this->input->post('refundable'),
             	'hotel_rating'=>$this->input->post('hotel_rating'),
				'done_by'=>$done_by,
				
				'created_date'=>date('Y-m-d h:i:s')
				
			);
			
			$result = $this->model->insert_data('holiday_package', $data);
			if( $result ) {;
				$this->session->set_flashdata('success_msg', 'Entries created successfully.');
				redirect('holiday_package/editPackage'."/".$result);
			} else {
				$this->session->set_flashdata('warning_msg', 'Something went wrong.');
				redirect('holiday_package/addPackage');
			}
			
		}
	}
	
	function package_activity(){

		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
        $datas['title']=$this->title;
		$obj['sid']=$sid=$this->uri->segment(3);
		$select=array('image','title','featured_image','package_price','day_duration','package_status');
		$condi=array('id'=>$obj['sid']);
		$obj['package_row']=$this->model->get_all2('holiday_package',$select, $condi);
		
		if($sid=="")
		{
			$this->session->set_flashdata('error_msg', 'Please Insert Package details first');	
			redirect('/holiday_package/addPackage','refresh'); 
		}
		else
		{
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('holiday_package/edit_activity',$obj);
			$this->load->view('layout/footer_view');
		}

	}

	function activity_insert(){
	    	if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
		$id=$this->input->post('pri_key');
			$select=array('image','title','featured_image','package_price','day_duration','package_status');
		$condi=array('id'=>$obj['sid']);
		$obj['package_row']=$this->model->get_all2('holiday_package',$select, $condi);
		
		$hotel_name=$this->input->post('hotelName');
		$hotel_star=$this->input->post('hotelStar');
		$hotel_location=$this->input->post('location');
		$holiday_activity_title=$this->input->post('holiday_activity_title');
		$holiday_hotel_address =$this->input->post('holiday_hotel_address');
		$activity=$this->input->post('activity');
		$holiday_activity_remarks=$this->input->post('holiday_activity_remarks');
		$holiday_activity_desc_eng=$this->input->post('holiday_activity_desc_eng');
		$holiday_activity_desc_arab=$this->input->post('holiday_activity_desc_arab');
        $datas['title']=$this->title;
        if (!empty($_FILES['holiday_activity_image']['name'][0])) {
            $file_count = count($_FILES['holiday_activity_image']['name']);
            $image_arr = [];
        	$allowed_types='jpg|JPG|JPEG|jpeg|gif|GIF|png|PNG';
            for ($i = 0; $i < $file_count; $i++) {
                $_FILES['file']['name']     = $_FILES['holiday_activity_image']['name'][$i];
                $_FILES['file']['type']     = $_FILES['holiday_activity_image']['type'][$i];
                $_FILES['file']['tmp_name'] = $_FILES['holiday_activity_image']['tmp_name'][$i];
                $_FILES['file']['error']    = $_FILES['holiday_activity_image']['error'][$i];
                $_FILES['file']['size']     = $_FILES['holiday_activity_image']['size'][$i];
        
                $ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
                $randomnumber = rand(123456, 654321);
                $newName = $randomnumber . "." . $ext;
                $uploadPath = $this->baseUrl."holiday/activities/";
        
                $data = handle_file_upload('file', $uploadPath, $allowed_types, '0', $newName);
              
                if (isset($data['upload_data'])) {
                    $image_arr[] = $data['upload_data']['file_name'];
                } else {
                    $message= "Error uploading file " . $_FILES['file']['name'] . ": " . $data['error'];
                }
            }
        
        }
	
		$count=count($hotel_name);
		$result=[];
		
		if($count !='0'){
    		for($i=0; $i<$count; $i++){

    		   $holiday_activity_desc_arr = array(
                    'english' => $holiday_activity_desc_eng[$i],
                    'arabic' => $holiday_activity_desc_arab[$i]
                );
    		   $holiday_activity_desc_json = json_encode($holiday_activity_desc_arr);
    			$fields=array(
    				'holiday_package_id'=>$id,
    				'holiday_activity_title'=>$holiday_activity_title[$i],
    				'holiday_hotel_name'=>$hotel_name[$i],
    				'holiday_hotel_star'=>$hotel_star[$i],
    				'holiday_hotel_location'=>$hotel_location[$i],
    				'holiday_hotel_address'=>$holiday_hotel_address[$i],
                     'holiday_activity_image'=>$foractual,
    				'holiday_activity_names'=>$activity[$i],
    				'holiday_activity_remarks'=>$holiday_activity_remarks[$i],
					'holiday_activity_desc'=>$holiday_activity_desc_json,
					'holiday_activity_image'=>$image_arr[$i]
    			);
    			$result=$this->model->insert_data('holiday_activities', $fields);
    		
    		}
    		
			if( $result ) { 
				$this->session->set_flashdata('success_msg', 'Activities Added successfully.');
				redirect('holiday_package');
			} else {
				$this->session->set_flashdata('warning_msg', 'Something went wrong.');
				redirect('holiday_package/edit_activity/'.$id);
			}
		}
		else{
		    	$this->session->set_flashdata('warning_msg', 'There is no Activities to insert.');
				redirect('holiday_package/edit_activity/'.$id);
		}
		
	}

	function editPackage($row = '') {
		
		if(!$this->session->userdata('mazaya_in')) {
            redirect('madmin/index', 'refresh');
        }
		$admin = $this->session->userdata('mazaya_in');
		$data['adm'] = $admin;
		$data['page']="main";
			$data['title']=$this->title;
		if(!$row) {
            redirect('holiday_package', 'refresh');
        }
		$country_select=array('iso','co_id','nicename');
		$data['country']=$this->model->get_all('m_country',$country_select, array());
		$data['pack_type']=pack_type();
		$data['flight_array']=flight_array();
		$data['fair_type_array']=fair_type();
		$select=array(
			'id',
			'image',
			'description',
			'title',
			'featured_image',
			'features_json',
			'package_price',
			'price_per_person',
			'day_duration',
			'night_duration',
			'country_id',
			'city_id',
			'with_flight',
			'pack_type',
			'fair_type',
			'hotel_star',
			'number_activities',
			'theme',
			'hotel_rating',
			'package_date',
			'expiry_date',
			'location',
			'maximum_booking_count',
			'free_cancellation',
			'reservenow_paylater',
			'have_instructor',
			'lattitude',
			'longittude',
			'refundable'
		);
		
		$data['holiday_package_id']=$row;
		
		$co=array('id'=>$row);
		$key = $this->model->get_row_by_id('holiday_package', $select, $co);
		// $condi_city=array('ci_id'=>$key->city_id);
		// $select_city=array('state_id','name');
	    //  $city_row= $this->model->get_row_by_id('m_city',$select_city, $condi_city);
	
	    $them_cond=array('holiday_theme_status'=>'1', 'holiday_theme_delete'=>'0');
	    $select_theme=array('holiday_theme_id','holiday_theme_name');
	   	$theme_rows=$this->model->get_all_by_order("holiday_package_themes",$select_theme, $them_cond,'holiday_theme_id','ASC');
	   	
	    $conditions_city=array('country_id'=>$key->country_id);
		$select_city=array('ci_id','name');
	    $city_rows=$this->model->get_all_by_order('m_city',$select_city, $conditions_city,'ci_id','ASC');
	    
	    $data['image_path']=$this->baseUrl."holiday/featured/small/";
		$data['theme_rows']=$theme_rows;
		$data['city_rows']=$city_rows;
	
		$data['key'] = $key;
		if(empty($key)) {
			$this->session->set_flashdata('warning_msg', 'Something went wrong.');
            redirect('holiday_package', 'refresh');
        }
		
        $this->load->view('layout/header_view', $data);
        $this->load->view('layout/sidebar_view', $data);
        $this->load->view('holiday/editPackage', $data);
        $this->load->view('layout/footer_view');
	}
	
		function alter()
		{
		if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
        	$id = $this->input->post('row');

		if(!$id) {
			$this->session->set_flashdata('warning_msg', 'Something went wrong.');
            redirect('holiday_package', 'refresh');
        }
		$select=array(
			'id',
			'image',
			'description',
			'title',
			'featured_image',
			'features_json',
			'package_price',
			'price_per_person',
			'day_duration',
			'night_duration',
			'country_id',
			'city_id',
			'with_flight',
			'pack_type',
			'fair_type',
			'hotel_star',
			'number_activities',
			'theme',
			'hotel_rating',
			'package_date',
			'expiry_date',
			'location',
			'maximum_booking_count',
			'free_cancellation',
			'reservenow_paylater',
			'have_instructor',
			'lattitude',
			'longittude',
			'refundable'
		);
		$co=array('id'=>$id);
		$row = $this->model->get_row_by_id('holiday_package', $select, $co);
		
		
	     $them_cond=array('holiday_theme_status'=>'1', 'holiday_theme_delete'=>'0');
	    $select_theme=array('holiday_theme_id','holiday_theme_name');
	   	$theme_rows=$this->model->get_all_by_order("holiday_package_themes",$select_theme, $them_cond,'holiday_theme_id','ASC');
		
		$condi_city=array('ci_id'=>$row->city_id);
		$select_city=array('state_id','name');
	    //  $city_row= $this->model->get_row_by_id('m_city',$select_city, $condi_city);
	 
		$datas['title']=$this->title;
		 
		// $condi_state=array('country_id'=>$row->country_id);
		// $select_state=array('id','name');
		// $state_rows=$this->model->get_all_by_order('m_state',$select_state, $condi_state,'id','ASC'); 
		
		$conditions_city=array('country_id'=>$row->country_id);
		$select_city=array('ci_id','name');
	    $city_rows=$this->model->get_all_by_order('m_city',$select_city, $conditions_city,'ci_id','ASC');
	  
	    $country_select=array('iso','co_id','nicename');
		$datas['country']=$this->model->get_all('m_country',$country_select, array());
	
	
		//$key = $this->model->get_row_by_id('holiday_package', $select, $co);
		$datas['pack_type']=pack_type();
		$datas['flight_array']=flight_array();
		$datas['fair_type_array']=fair_type();
			$datas['theme_rows']=$theme_rows;
		$datas['city_rows']=$city_rows;
	
	
		$datas['key'] = $row;
		$old_image=$row->featured_image;
		$this->form_validation->set_rules('title_eng', 'Title in English','trim|required|xss_clean');
		$this->form_validation->set_rules('title_arab', 'Title in Arabic','trim|required|xss_clean');
		$this->form_validation->set_rules('expiry_date', 'Expiry date','trim|required|xss_clean');
		$this->form_validation->set_rules('package_date', 'Package Start date','trim|required|xss_clean');
		$this->form_validation->set_rules('country', 'Country','trim|required|xss_clean');
	
		$this->form_validation->set_rules('city', 'City','trim|required|xss_clean');
		 $this->form_validation->set_rules('day', 'Day','trim|required|xss_clean');
		 $this->form_validation->set_rules('night', 'Night','trim|required|xss_clean');
		 $this->form_validation->set_rules('price', 'Price','trim|required|xss_clean');
		  $this->form_validation->set_rules('price_per_person', 'Price Per Person','trim|required|xss_clean');
		 $this->form_validation->set_rules('with_flight', 'Select With Or Without Flight','trim|required|xss_clean');
		 $this->form_validation->set_rules('theme', 'Theme','trim|required|xss_clean');
		 $this->form_validation->set_rules('pack_type', 'Select Type','trim|required|xss_clean');
		
		 $this->form_validation->set_rules('des_eng', 'Description in English','trim|required|xss_clean');
		 $this->form_validation->set_rules('des_arab', 'Description in Arabic','trim|required|xss_clean');
		
	    $this->form_validation->set_rules('features_eng[]', 'Features English', 'trim|required|xss_clean');
        $this->form_validation->set_rules('features_arab[]', 'Features Arabic', 'trim|required|xss_clean');
		$this->form_validation->set_rules('max_count', 'Maximum Count','trim|required|xss_clean');
		$this->form_validation->set_rules('location', 'Location','trim|required|xss_clean');
		$this->form_validation->set_rules('longi', 'Longittude','trim|required|xss_clean');
		$this->form_validation->set_rules('latti', 'Lattitude','trim|required|xss_clean');
		$this->form_validation->set_rules('hotel_rating', 'Hotel Rating','trim|required|xss_clean');
		$featured_old_img=$row->featured_image;
		
		if($this->form_validation->run() == FALSE) { 
			$data['errors']=validation_errors();
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
			$this->load->view('holiday/editPackage',$datas);
			$this->load->view('layout/footer_view');
			
		}
		else 
		{
           
			$features_eng = $this->input->post('features_eng');
            $features_arab = $this->input->post('features_arab');
            $features_arr = [];
            
            if (!empty($features_eng)) {
                $count = count($features_eng);
                for ($i = 0; $i < $count; $i++) {
                   // $id = $i + 1;
                    $features_arr[] = array(
                       
                        'english' => $features_eng[$i],
                        'arabic' => $features_arab[$i]
                    );
                }
            $features_json=json_encode($features_arr);
               
            }
           
			$title_eng=trim($this->input->post('title_eng'));
			$title_arab=trim($this->input->post('title_arab'));
			$des_eng=trim($this->input->post('des_eng'));
			$des_arab=trim($this->input->post('des_arab'));
			
			$terms_eng=trim($this->input->post('terms_eng'));
			$terms_arab=trim($this->input->post('terms_arab'));
			$cance_eng=trim($this->input->post('cance_eng'));
			$cance_arab=trim($this->input->post('cance_arab'));
			$titles = array(
				'english' => $title_eng,
				'arabic' => $title_arab
			);
			$description = array(
				'english' => $des_eng,
				'arabic' => $des_arab
			);
			$terms = array(
				'english' => $terms_eng,
				'arabic' => $terms_arab
			);
			$cancellation = array(
				'english' => $cance_eng,
				'arabic' => $cance_arab
			);
			$json_titles = json_encode($titles);
			$json_des=json_encode($description);
			$json_cance=json_encode($cancellation);
			$json_terms=json_encode($terms);
		 $insurance1=trim($this->input->post('insurancepolicy_eng'));
            $insurance2=trim($this->input->post('insurancepolicy_arab')); 
            $insurance_policy[]     =   array(
                'english'    => $insurance1,
                'arabic'    => $insurance2
            );
            $insurancepolicy_arr    =   json_encode($insurance_policy);



            $accessibility1=trim($this->input->post('accessibility_eng'));
            $accessibility2=trim($this->input->post('accessibility_arab')); 
            $accessibility[]     =   array(
                'english'    => $accessibility1,
                'arabic'    => $accessibility2
            );
            $accessibility_arr    =   json_encode($accessibility);


            $bookingpolicy1=trim($this->input->post('bookingpolicy_eng'));
            $bookingpolicy2=trim($this->input->post('bookingpolicy_arab')); 
            $bookingpolicy[]     =   array(
                'english'    => $bookingpolicy1,
                'arabic'    => $bookingpolicy2
            );
            $bookingpolicy_arr    =   json_encode($bookingpolicy);
			$allowed_types='jpg|JPG|JPEG|jpeg|gif|GIF|png|PNG';
			if (!empty($_FILES['userfile']['name'])) {
				$ext=pathinfo($_FILES['userfile']['name'], PATHINFO_EXTENSION);
				$randomnumber = rand(123456,654321);
				$newfilename = $randomnumber . "." . $ext ;
						$path=$this->baseUrl."holiday/featured/small/".$featured_old_img;
						
					    if(file_exists($path)){								
		               		 $delete_img_res=unlink($path); 
						}
				$upload_result= handle_file_upload('userfile',$this->baseUrl.'holiday/featured/small/', $allowed_types,'2048',$newfilename);
			
				if(empty($upload_result['upload_data']['error'])){
					$featured_image=	$upload_result['upload_data']['file_name'];
					
				}
				else{
    				if(!empty($featured_old_img)){
    				$featured_image=$featured_old_img;
    			    }
    			    else{
    			        $featured_image=NULL;
    			    }
				}
			
			}
			else { 
			    if(!empty($featured_old_img)){
				$featured_image=$featured_old_img;
			    }
			    else{
			        $featured_image=NULL;
			    }
			}
		   
	
        	if(!empty($_FILES['userfile2']['name'])){ 
        		$path=$this->baseUrl."holiday/featured/actual/".$featured_old_img;	
        		if(file_exists($path)){								
        				$delete_img_res=unlink($path); 
        		}
        		$upload_result2= handle_file_upload('userfile2',$this->baseUrl.'holiday/featured/actual/', $allowed_types,'0',$featured_image);
        	}
        	else{
        	    
         		$new_path=$this->baseUrl.'holiday/featured/actual/'.$featured_image;
        		rename($this->baseUrl.'holiday/featured/actual/'.$featured_old_img, $new_path);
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
				$uploadPath =  $this->baseUrl."holiday/multiple/"; 
				$data= handle_file_upload('file',$uploadPath, $allowed_types,'0',$newName);
				$image_arr[]=$data['upload_data']['file_name'];
				
			}
			if(!empty($this->input->post('image'))){ 
					$existing_image_arr=$this->input->post('image');
					$merged_array = array_merge($existing_image_arr, $image_arr);
					$json_images = json_encode($merged_array);
			}
			else{ 
				$json_images=json_encode($image_arr);
			}
			

			
		}
		else if(!empty($this->input->post('image'))){ 
		
			$json_images=json_encode($this->input->post('image'));
		}
	
		if($admin['admin_type']=='agent'){
			$done_by=$admin['admin_id'];
		}
		else {
			$done_by=0;
		}
		$data = array(
			'image' => $json_images,
			'description' => $json_des,
			'title' => $json_titles,
			'featured_image' => $featured_image,
			'features_json'=>$features_json,
			'package_price' => trim($this->input->post('price')),
			'price_per_person'=>trim($this->input->post('price_per_person')),
			'day_duration' => $this->input->post('day'),
			'night_duration' =>trim( $this->input->post('night')),
			'country_id'=>$this->input->post('country'),
			'city_id'=>$this->input->post('city'),
			'with_flight'=>$this->input->post('with_flight'),
			'pack_type'=>$this->input->post('pack_type'),
			'fair_type'=>$this->input->post('fair_type'),
			'hotel_star'=>$this->input->post('hotel_star'),
			'number_activities'=>$this->input->post('no_activities'),
			'theme'=>$this->input->post('theme'),
			'package_date'=>$this->input->post('package_date'),
			'expiry_date'=>$this->input->post('expiry_date'),
			'location'=>$this->input->post('location'),
			'lattitude'=>$this->input->post('latti'),
			'longittude'=>$this->input->post('longi'),
			'maximum_booking_count'=>$this->input->post('max_count'),
			'free_cancellation '=>$this->input->post('free_cancellation'),
			'reservenow_paylater '=>$this->input->post('reservenow_paylater'),
			'have_instructor '=>$this->input->post('have_instructor'),
			'refundable '=>$this->input->post('refundable'),
            'hotel_rating'=>$this->input->post('hotel_rating'),
			'updated_date'=>date('Y-m-d h:i:s'),
			'done_by'=>$done_by,
		);
	


			$result = $this->model->alter('holiday_package',$co, $data);
			if( $result ) { 
				$this->session->set_flashdata('success_msg', 'Entries updated successfully.');
				redirect('holiday_package/editPackage/'.$id);
			} else {
				$this->session->set_flashdata('warning_msg', 'Something went wrong.');
				redirect('holiday_package/editPackage/'.$id);
			}
			
		}
	}

	function edit_activity($id=""){
	    	if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
      $datas['page']='activity';
        $select=array('image','title','featured_image','package_price','day_duration','package_status');
		$condi=array('id'=>$id);
		$datas['package_row']=$this->model->get_row_by_id('holiday_package',$select, $condi);
		$condi=array('holiday_package_id'=>$id, 'holiday_activity_delete'=>0);
	
		$s=array(
		    'holiday_package_id',
		    'holiday_activity_title',
		    'holiday_hotel_name',
			'holiday_hotel_star',
			'holiday_hotel_location',
		'holiday_hotel_address',
		'holiday_activity_names',
		'holiday_activity_desc',
		'holiday_activity_image',
		'holiday_activity_remarks');
		$activity_arr=$this->model->get_all_by_order('holiday_activities',$s, $condi,'holi_activity_id','ASC');
		$datas['activity_arr']=$activity_arr;
		  $datas['title']=$this->title;
		$datas['package_id']=$id;
			$datas['holiday_package_id']=$id;
		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('holiday/editActivity',$datas);
		$this->load->view('layout/footer_view');
	}

	function activity_update(){ 
	    	if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
		$package_id=$this->input->post('pri_key');
		$condi=array(
			'holiday_package_id'=>$package_id ,
		'holiday_activity_delete'=>0);
		$hotel_name=$this->input->post('hotelName');
		$hotel_star=$this->input->post('hotelStar');
		$hotel_location=$this->input->post('location');
		$activity=$this->input->post('activity');
		$holiday_hotel_address=$this->input->post('holiday_hotel_address');
	    $holiday_activity_title=$this->input->post('holiday_activity_title');
		$holiday_activity_remarks=$this->input->post('holiday_activity_remarks');
		$holiday_activity_desc_eng=$this->input->post('holiday_activity_desc_eng');
		$holiday_activity_desc_arab=$this->input->post('holiday_activity_desc_arab');
		
		$count=count($hotel_name);
        $old_holiday_activity_image=$this->input->post('old_holiday_activity_image');
         $file_count = count($_FILES['holiday_activity_image']['name']);
		 	$datas['title']=$this->title;
            $old_image_arr=[];
            $image_arr = [];
        	$allowed_types='jpg|JPG|JPEG|jpeg|gif|GIF|png|PNG';
            for ($i = 0; $i < $file_count; $i++) {
                if (!empty($_FILES['holiday_activity_image']['name'][$i] )) {
                    $_FILES['file']['name']     = $_FILES['holiday_activity_image']['name'][$i];
                    $_FILES['file']['type']     = $_FILES['holiday_activity_image']['type'][$i];
                    $_FILES['file']['tmp_name'] = $_FILES['holiday_activity_image']['tmp_name'][$i];
                    $_FILES['file']['error']    = $_FILES['holiday_activity_image']['error'][$i];
                    $_FILES['file']['size']     = $_FILES['holiday_activity_image']['size'][$i];
                    $ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
                    $randomnumber = rand(123456, 654321);
                    $newName = $randomnumber . "." . $ext;
                    $uploadPath =$this->baseUrl. "holiday/activities/";
        
                    $data = handle_file_upload('file', $uploadPath, $allowed_types, '0', $newName);
                   
                   
                    if (isset($data['upload_data'])) {
                        $image_arr[$i] = $data['upload_data']['file_name'];
                    } else {
                       
                        $message= "Error uploading file " . $_FILES['file']['name'] . ": " . $data['error'];
                    }
                }
                 else{
                
		            if(!empty($old_holiday_activity_image)){
                        $old_image_arr[$i]=$old_holiday_activity_image[$i];
		            }
                }
            }
      
	        $mergedArray = $old_image_arr + $image_arr;
	            uksort($mergedArray, function($a, $b) {
                return $a - $b;
            });
           $hotel_images=$mergedArray;
          
          	$s=array(
		    'holiday_package_id',
		    'holiday_activity_title',
		    'holiday_hotel_name','holiday_hotel_location',
		'holiday_hotel_address',
		'holiday_activity_names','holiday_activity_desc','holiday_activity_image',
		'holiday_activity_remarks');
		$old_data_arr=$this->model->get_all_by_order('holiday_activities',$s, $condi,'holi_activity_id','DESC');
		if(!empty($old_data_arr)){
			$this->model->delete('holiday_activities', $condi); 
		}
         
		for($i=0; $i<$count; $i++){
		  $holiday_activity_desc_arr = array(
                    'english' => $holiday_activity_desc_eng[$i],
                    'arabic' => $holiday_activity_desc_arab[$i]
                );
    		   $holiday_activity_desc_json = json_encode($holiday_activity_desc_arr);
			$fields=array(
				'holiday_package_id'=>$package_id,
				'holiday_activity_title'=>$holiday_activity_title[$i],
				'holiday_hotel_name'=>$hotel_name[$i],
				'holiday_hotel_star'=>$hotel_star[$i],
				'holiday_hotel_location'=>$hotel_location[$i],
				'holiday_hotel_address'=>$holiday_hotel_address[$i],
				'holiday_activity_remarks'=>$holiday_activity_remarks[$i],
				'holiday_activity_names'=>$activity[$i],
				'holiday_activity_desc'=>$holiday_activity_desc_json,
				'holiday_activity_image'=>$hotel_images[$i]

			);
			
			
			$result=$this->model->insert_data('holiday_activities', $fields);
		}
		
		
		
			if( $result ) { 
				$this->session->set_flashdata('success_msg', 'Activities updated successfully.');
				redirect('holiday_package/edit_activity/'.$package_id);
			} else {
				$this->session->set_flashdata('warning_msg', 'Something went wrong.');
				redirect('holiday_package/edit_activity/'.$package_id);
			}
		

	}




// 	function ajaxloader()
// 	{
// 		$word = $this->input->post('location');
// 		$data = $this->package_model->location($word);
// 		echo json_encode($data);
// 	}
	function active($row = '')
	{
		$data=array('package_status'=>1);
		$condi=array('id'=>$row);
		$this->model->alter('holiday_package',$condi, $data);		
		redirect('holiday_package');
	}
	function inactive($row = '')
	{
		$data=array('package_status'=>0);	
		$c=array('id'=>$row);
		$this->model->alter('holiday_package',$c,$data);		
		redirect('holiday_package');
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
		$c=array('id'=>$row);
		$result=$this->model->alter('holiday_package',$data, $c);
		if($result) {
			$this->session->set_flashdata('success_msg', 'Deleted Successfully');
			redirect('holiday_package');
		}else {
			$this->session->set_flashdata('warning_msg', 'Something went wrong.');
			redirect('holiday_package');
		}
	}
	//BookingList
	function holidayBooking()
	{
		 if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
        $datas['title']=$this->title;
        
		 $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
		$select=array(
		    'booking_id',
			'participant_details',
			'booking_date',
			'holiday_id',
			'Reservation_id',
			'booking_status',
			'refund_status',
			'user_id','agent_id');
			if($admin['admin_type']=='agent'){
    			$done_by=$admin['admin_id'];
    		}
    		else {
    			$done_by=0;
    		}
		
		$condi=array(
			
			'agent_id'=>$done_by
		);
		
		
	   
        
         $row=$this->model->get_all_by_order('holiday_booking',$select, $condi,'booking_id','DESC');
        $count=count($row);
        $datas['links']=get_pagination(base_url(). "holiday_packages/search_booking/", $count, $this->per_page, 3);
        $get_pagination_result=$this->model->pagination_get_all('holiday_booking', $select, $condi, $this->per_page, $page,'booking_id','DESC');
        $datas['bookList']=$get_pagination_result;
        
        
        
        $datas['payment_mode']=payment_mode_array();
          $datas['booking_status_array']=booking_status();
        foreach ($datas['payment_mode'] as $method):
            if (isset($method['sub_types'])):
                $sub_types=$method['sub_types'];
            endif;
        endforeach;
        $datas['sub_types']=$sub_types;
		$this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('holiday/bookingList',$datas);
        $this->load->view('layout/footer_view');
	}
	
	
	
	 function search_booking(){
       
         
          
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
                'holiday_booking.Reservation_id'=>$bref
            );
        }


        else if($bref==""   && $fdate=="" && $tdate=="" )
        {
            $con=array(
               // 'activity_booking.participant_details >='=>$email
            );
        }
	
      
        else if($bref==""  && $fdate!="" && $tdate!="")
        {
            $con=array(
                'holiday_booking.Created_at  >='=>$fdate,
                'holiday_booking.Created_at  <='=>$tdate
            );
        }
        else if($bref!=""   && $fdate!="" && $tdate!="")
        {
            $con=array(
                'holiday_booking.Reference_id'=>$bref,
                'holiday_booking.Created_at  >='=>$fdate,
                'holiday_booking.Created_at  <='=>$tdate
            );
        }

     $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
       $datas['booking_status_array']=booking_status();
        $datas['payment_mode']=payment_mode_array();
        $totalrows = $this->model->get_all_by_order('holiday_booking',array('booking_id'), $con,'booking_id','DESC'); 
        $count=count($totalrows);
     $datas['links']=get_pagination(base_url(). "holiday_package/search_booking/", $count, $this->per_page, 3); 
	 $select=array(
	       'booking_id',
		'participant_details',
		'booking_date',
		'holiday_id',
		'Reservation_id',
		'booking_status',
		'refund_status',
		'user_id','agent_id');
        $result_pagination=$this->model->pagination_get_all( 'holiday_booking',$select,  $con, $this->per_page, $page, 'booking_id','DESC');
        $datas['bookList']=$result_pagination;
         $datas['title']=$this->title;
        
        $this->load->view('holiday/ajax_bookingList', $datas);

    }

	 function get_options(){
	      if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');

        $data['adm']=$admin;
       
       $type=$this->input->post('type');
       $data['payment_methods']=payment_mode_array();
       $data['selected_type_id']=$type;
      $this->load->view('holiday/ajax_get_options', $data);
    }
	
	
	
// 	function status_update()
// 	{
// 		if(!$this->session->userdata('mazaya_in'))
//         {
//             redirect('madmin/index','refresh');
//         }
//         $admin=$this->session->userdata('mazaya_in');
//         $datas['adm']=$admin;
		
// 		$row = $this->input->post('bid');
// 		if(!$row) {
// 			$this->session->set_flashdata('warning_msg', 'Something went wrong.');
//             redirect('holiday_package/holidayBooking', 'refresh');
//         }
// 		$bookStatus=$this->input->post("status");
// 		$data=array('bookingStatus'=>$bookStatus);
// 		$condi=array();
// 		$this->model->alter("holiday_booking_reports",$data, $row);
		
			
// 		$this->session->set_flashdata('success_msg', 'Updated Successfully');
//         redirect('holiday_package/modify_itinerary'."/".$row);
		
// 	}
	

			
	function getCountry()
	{
	if($_POST){
		 $scat=$this->input->post("scat");
		 $con2="(bc_id=".$scat." )";
		$subcategory=$this->admin_model->select2("bv_consultation_types",$con2);
		$Carray=array();	
              $contries=json_decode($subcategory["bc_countries"]);
			  foreach($contries as $row ) {
				  $Carray[]=array("id"=>$row,			
							"Name"=>country($row)			
							);	
              }													
		    
		$data['countries']=$Carray;
		echo json_encode($data);		
	}
	}
	public function smtpMail($to, $subject, $message) 
	{
       $this->email->initialize($this->config);
       $this->email->from($this->from, $this->head);
       $this->email->to($to);
       $this->email->subject($subject);
       $this->email->message($message);
       $this->email->send();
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

	  

	function delete_image(){
		$pri_id=$this->input->post('pri_id');
		$image=$this->input->post('image');
			$c=array('id'=>$row);
			$s=array('id','image','title');
		$row_package=$this->model->select('holiday_package',$s, $c);
		$image_arr=json_decode($row_package->image, true);
		$key = array_search($image, $image_arr);
		$data['id']=$pri_id;
		if ($key !== false) {
			unset($image_arr[$key]);
		}
		$json_image=json_encode($image_arr);
		$data=array('image'=>$json_image);
		
		$result=$this->model->alter('holiday_package',$c,$data);
		
		 if(!empty($result)){
			$delete_result=	delete_file($this->baseUrl.'holiday/multiple/',$image);
		
			$row=$this->model->select('holiday_package',array('image'),$c);
		 	$data['images']=$row->image;
		 }
		 $this->load->view('holiday/ajax_image_delete', $data);
	}

	
    
    function ajax_get_options(){
       
            $temp=$this->input->post('temp');
         
            if($temp=='Flight'){
                 $data['with_flight']=$this->input->post('by_id');
				
				 $data['flight_array'] = flight_array();
				
                   $this->load->view('holiday/ajax_flight_options', $data);
               
                 
            }
            if($temp=='City'){
			   $country_id=$this->input->post('by_id');
			   $condi=array('country_id'=>$country_id);
                 $s=array('ci_id','name');
                 $state_result=$this->model->get_all_by_order('m_city', $s, $condi,'ci_id','ASC');
                 $data['cities']=$state_result;
                 $this->load->view('holiday/ajax_options_city', $data);

            }


            
    }
    
    
   function actions_update($id, $action){
       switch($action){
            case 'accept':
                    $condi=array('booking_id'=>$id);
                    $fields=array(
                        'booking_status'=>'2');
                    $result= $this->model->alter('holiday_booking',$condi,$fields);
                       if($result=='1'){	
                           $this->session->set_flashdata('success_msg', 'Booking Accepted Successfully');
                            redirect('holiday_package/holidayBooking');
                           
                       }
                       else{
                        $this->session->set_flashdata('warning_msg', 'Something went wrong.');
                            redirect('holiday_package/holidayBooking');  
                       }
                break;
            case 'cancel':
                 $condi=array('booking_id'=>$id);
                    $fields=array(
                        'booking_status'=>'3',
                        'refund_status'=>'1');
                    $result= $this->model->alter('holiday_booking',$condi,$fields);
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
           $this->model->alter('holiday_booking', $condi, $fields);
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
    
        
    
    
   function update_days(){
	$by_id=$this->input->post('by_id');
	$value=$this->input->post('value');
	$res=[];
	$select=array('holi_activity_id');
	$condi=array(
		'holiday_package_id'=>$by_id,
		'holiday_activity_delete'=>0
	);
	$get_holi_activities=$this->model->get_all_by_order('holiday_activities', $select, $condi, 'holi_activity_id', 'ASC');
	$count_activity=count($get_holi_activities);
	if($value < $count_activity){
		$c=1;
		foreach($get_holi_activities as $holi_activities){
			if($c==$count_activity){
				$condi_alter=array('holi_activity_id'=>$holi_activities->holi_activity_id);
				$fields_alter=array('holiday_activity_delete'=>1);
				$res=$this->model->alter('holiday_activities',$condi_alter,$fields_alter);
			}
			
			$c++;
		}
		$mess='Updated Number of Days';
		echo json_decode($mess);
	}
}//close function

/*------------------------POLICIES-----------------------------*/
function accessibility(){
	if(!$this->session->userdata('mazaya_in'))
	{
		redirect('madmin/index','refresh'); 
	}
	$admin=$this->session->userdata('mazaya_in');
	$datas['adm']=$admin;
	$datas['title']= $this->title;

	$datas['page']='accessibility';
	$obj['holiday_package_id']=$sid=$this->uri->segment(3);
	if($sid=="")
	{
		$this->session->set_flashdata('error_msg', 'Please Packages Details details first');	
		redirect('/holiday_package/addPackage','refresh'); 
	}
	else
	{ 
		
		$c=array('id'=>$sid);
		
		$s=array('Accessibility');
		$get_row=$this->model->get_row_by_id('holiday_package',$s, $c);
		$obj['row']=$get_row;
		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('holiday/accessibility',$obj);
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
	$obj['holiday_package_id']=$sid=$this->uri->segment(3);
	if($sid=="")
	{
		$this->session->set_flashdata('error_msg', 'Please Packages Details details first');	
		redirect('/holiday_package/addPackage','refresh'); 
	}
	else
	{ $c=array('id'=>$sid);
		$s=array('Bookingpolicy');
		$get_row=$this->model->get_row_by_id('holiday_package',$s, $c);
		$obj['row']=$get_row;
		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('holiday/bookingpolicy',$obj);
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
	$datas['holiday_package_id']=$sid=$this->uri->segment(3);
	if($sid=="")
	{
		$this->session->set_flashdata('error_msg', 'Please Packages Details details first');	
		redirect('/holiday_package/addPackage','refresh'); 
	}
	else
	{ $c=array('id'=>$sid);
		$s=array('cancellation_policy');
		$get_row=$this->model->get_row_by_id('holiday_package',$s, $c);
		$datas['row']=$get_row;
		
		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view',$datas);
		$this->load->view('holiday/cancellationpolicy',$datas);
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
	$datas['holiday_package_id']=$sid=$this->uri->segment(3);
	
	if($sid=="")
	{
		$this->session->set_flashdata('error_msg', 'Please Packages Details details first');	
		redirect('/holiday_package/addPackage','refresh'); 
	}
	else
	{ $c=array('id'=>$sid);
		$s=array('guidelines');
		$get_row=$this->model->get_row_by_id('holiday_package',$s, $c);
		$datas['row']=$get_row;
		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('holiday/guidelines',$datas);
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
	$datas['holiday_package_id']=$sid=$this->uri->segment(3);
	if($sid=="")
	{
		$this->session->set_flashdata('error_msg', 'Please Packages Details details first');	
		redirect('/holiday_package/addPackage','refresh'); 
	}
	else
	{ $c=array('id'=>$sid);
		$s=array('Insurancepolicy');
		$get_row=$this->model->get_row_by_id('holiday_package',$s, $c);
		$datas['row']=$get_row;
		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('holiday/insurancepolicy',$datas);
		$this->load->view('layout/footer_view');
	}
}

function add_policies(){
	$mod=$this->input->post('mod');
	$pri_id=$this->input->post('holiday_package_id');
	
	$c=array('id'=>$pri_id);
	switch($mod){
		case 'cancellationpolicy':
			$this->form_validation->set_rules('cance_eng', 'Cancellation Policy English','trim|required|xss_clean');
			$this->form_validation->set_rules('cance_arab', 'Cancellation Policy in Arabic','trim|required|xss_clean');
		   
			if($this->form_validation->run() == FALSE) {
				$datas['errors']=validation_errors();
				$datas['page']='main';
				 $datas['title']=$this->title;
				$datas['holiday_package_id']=$pri_id;
				$this->load->view('layout/header_view',$datas);
				$this->load->view('layout/sidebar_view',$datas);
				$this->load->view('hotel_onboard/cancellationpolicy',$datas);
				$this->load->view('layout/footer_view');
			   
			}
				else { 
					$cancellation_arr= array(
						'english' => $this->input->post('cance_eng'),
						'arabic' => $this->input->post('cance_arab')
					);
					$json_cancellation=json_encode($cancellation_arr);
					$fields=array('cancellation_policy'=> $json_cancellation);

					$res = $this->model->alter('holiday_package',$c, $fields);
					if( $res ) {
						$this->session->set_flashdata('success_msg', 'Entries created successfully.');
						redirect('holiday_package/cancellationpolicy'."/".$pri_id);
					} else {
						$this->session->set_flashdata('warning_msg', 'Something went wrong.');
						redirect('holiday_package/cancellationpolicy'."/".$pri_id);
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
			$datas['holiday_package_id']=$pri_id;
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
			$this->load->view('hotel_onboard/insurancepolicy',$datas);
			$this->load->view('layout/footer_view');
		   
		}
		else { 
			
				$insurancepolicy_arr= array(
					'english' => $this->input->post('insurancepolicy_eng'),
					'arabic' => $this->input->post('insurancepolicy_arab')
				);
	
				$json_insurancepolicy=json_encode($insurancepolicy_arr);
				$fields=array( 'Insurancepolicy'=>  $json_insurancepolicy);
				$res = $this->model->alter('holiday_package',$c, $fields);
				if( $res ) {
					$this->session->set_flashdata('success_msg', 'Entries created successfully.');
					redirect('holiday_package/insurancepolicy'."/".$pri_id);
				} else {
					$this->session->set_flashdata('warning_msg', 'Something went wrong.');
					redirect('holiday_package/insurancepolicy'."/".$pri_id);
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
			$datas['holiday_package_id']=$pri_id;
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
			$this->load->view('hotel_onboard/accessibility',$datas);
			$this->load->view('layout/footer_view');
		   
		}
			else { 
				$accessibility_arr= array(
					'english' => $this->input->post('accessibility_eng'),
					'arabic' => $this->input->post('accessibility_arab')
				);
		
				$json_accessibility=json_encode($accessibility_arr);
			   
			   $fields= array('Accessibility'=> $json_accessibility);
			   $res = $this->model->alter('holiday_package',$c, $fields);
			   if( $res ) {
				   $this->session->set_flashdata('success_msg', 'Entries created successfully.');
				   redirect('holiday_package/accessibility'."/".$pri_id);
			   } else {
				   $this->session->set_flashdata('warning_msg', 'Something went wrong.');
				   redirect('holiday_package/accessibility'."/".$pri_id);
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
			$datas['holiday_package_id']=$pri_id;
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
			$this->load->view('hotel_onboard/bookingpolicy',$datas);
			$this->load->view('layout/footer_view');
		   
		}
		else { 
			$booking_policy_arr= array(
				'english' => $this->input->post('bookingpolicy_eng'),
				'arabic' => $this->input->post('bookingpolicy_arab')
			);
	
			$json_booking_policy=json_encode($booking_policy_arr);
			$fields=array('Bookingpolicy'=> $json_booking_policy);
			$res = $this->model->alter('holiday_package',$c, $fields);
			if( $res ) {
				$this->session->set_flashdata('success_msg', 'Entries created successfully.');
				redirect('holiday_package/bookingpolicy'."/".$pri_id);
			} else {
				$this->session->set_flashdata('warning_msg', 'Something went wrong.');
				redirect('holiday_package/bookingpolicy'."/".$pri_id);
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
				$datas['holiday_package_id']=$pri_id;
				$this->load->view('layout/header_view',$datas);
				$this->load->view('layout/sidebar_view',$datas);
				$this->load->view('hotel_onboard/guidelines',$datas);
				$this->load->view('layout/footer_view');
			   
			}
			else { 
				$guidelines_arr= array(
					'english' => $this->input->post('guidelines_eng'),
					'arabic' => $this->input->post('guidelines_arab')
				);
		
				$json_guidelines=json_encode($guidelines_arr);
				$fields=array('guidelines'=> $json_guidelines);
				$res = $this->model->alter('holiday_package',$c, $fields);
				if( $res ) {
					$this->session->set_flashdata('success_msg', 'Entries created successfully.');
					redirect('holiday_package/guidelines'."/".$pri_id);
				} else {
					$this->session->set_flashdata('warning_msg', 'Something went wrong.');
					redirect('holiday_package/guidelines'."/".$pri_id);
				}
		
			}
			break;
	}//swtich close
   
	}//function close
}    
    
?>
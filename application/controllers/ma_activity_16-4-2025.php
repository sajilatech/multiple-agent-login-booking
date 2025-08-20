<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class ma_activity extends CI_Controller //sreya
{

    var  $per_page=10;
    var   $language;
    var $title;
    var $allowed_types;
	public function __construct()
	{
		parent::__construct();
		
		$this->load->library('form_validation');
	//	$this->load->model('booking_model');
		$this->load->model('admin_model');
        
     //   $this->load->model('activity_model');
        $this->load->model('common_model');
		//$this->load->model('subagent_model');
        $this->load->helper('array');
          $this->language = $this->session->userdata('site_lang') ?? 'english';
        $this->lang->load('sidemenu', $this->language);
        $this->lang->load('activity', $this->language);
         $this->lang->load('common', $this->language);
		//$this->load->library('Pdf');
		$this->load->helper('file_helper');
		$this->load->helper('pagination');
		$this->clear_cache();	
        $this->allowed_types='jpg|JPG|JPEG|jpeg|gif|GIF|png|PNG';
		$this->title='Activity';
	}
	
	function index()
	{ 
		if(!$this->session->userdata('mazaya_in'))
			{
			redirect('madmin/index','refresh');
			}
		
		$admin=$this->session->userdata('mazaya_in');
	
	
		$datas['adm']=$admin;
		 $datas['login_name']=$admin['admin_type'];
            if($admin['admin_type']=='admin'){
               	$con=array(
                'delete'=>'0'            
                
            );
               
            }
            else{
               $done_by=$admin['admin_id'];
               	$con=array(
                'delete'=>'0',            
                'done_by'=>$done_by
            );
            }
            
            	if(!empty($this->language)){
        		 $datas['language_active'] = $this->language;
        		}else{
        		     $datas['language_active']='english';
        		}
        $datas['page']='ma_activity_index';
      
	
	
        $activity_list =$this->common_model->get_all("bv_activities",array('activity_id'), $con);
    
        $condi=array('activity_category_status'=>'1','activity_category_delete'=>'0', 'activity_category_type'=>'category');
        $select=array('activity_category_name','activity_category_id');
        $datas['category']=$this->common_model->get_all_by_order('activity_category',$select, $condi,'activity_category_id','ASC');  
        /*pagination*/
        $count=count($activity_list);
       
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $links=get_pagination(base_url() . "ma_activity/ajax_list/", $count, $this->per_page,3);
        $datas['start_counter']=$page;
        $select2=array(
            'activity_id','price','status',
        'activity_title',
        'activity_category_id',
        'activity_sub_category_id',
        'discription',
        'location',
        'featured_image',
        'activity_category_id',
        'multtiple_image'
       
        );
        $get_pagination_result=$this->common_model->pagination_get_all('bv_activities', $select2, $con, $this->per_page, $page,'activity_id','DESC');
      
        $datas['activity_list']=$get_pagination_result;
		$datas['title']=$this->title;  
        $datas['links'] =$links;
     
	  	$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view',$datas);
		$this->load->view('ma_activity/index',$datas);
		$this->load->view('layout/footer_view');
		
	}

    function ajax_list()
	{
		if(!$this->session->userdata('mazaya_in'))
        {
        redirect('madmin/index','refresh'); 
        }
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
       $datas['login_name']=$admin['admin_type'];
             if($admin['admin_type']=='admin'){
               	$con=array(
                'delete'=>'0'            
                
            );
               
            }
            else{
               $done_by=$admin['admin_id'];
               	$con=array(
                'delete'=>'0',            
                'done_by'=>$done_by
            );
            }
            	if(!empty($this->language)){
        		 $datas['language_active'] = $this->language;
        		}else{
        		     $datas['language_active']='english';
        		}
        $activity_list =$this->common_model->get_all("bv_activities",array('activity_id'), $con);
       
        /*pagination*/
        $count=count($activity_list);
       
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $links=get_pagination(base_url() . "ma_activity/ajax_list/", $count, $this->per_page,3);

        $select2=array(
             'activity_id','price','status',
        'activity_title',
        'activity_category_id',
        'activity_sub_category_id',
        'discription',
        'location',
        'featured_image',
        'activity_category_id',
        'multtiple_image'
       
        );
        $get_pagination_result=$this->common_model->pagination_get_all('bv_activities', $select2, $con, $this->per_page, $page,'activity_id','ASC');
        $datas['activity_list']=$get_pagination_result;
		 $datas['start_counter']=$page+1;
        $datas['links'] =$links;
	  
		$this->load->view('ma_activity/ajax_list',$datas);
		
		
	}

    function create()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
		    redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
	    $datas['page']='main';
        $datas['activity_time_array']=activity_time_array();
       $datas['accessible_child_adult_array']=accessible_child_adult();
    
        $condi=array('activity_category_status'=>'1','activity_category_delete'=>'0','activity_category_type'=>'category');
        $select=array('activity_category_name','activity_category_id');
        $datas['category']=$this->common_model->get_all_by_order('activity_category',$select, $condi,'activity_category_id','ASC');
         $condi_sub=array('activity_category_status'=>1, 'activity_category_delete'=>0,'activity_category_type'=>'sub_category');
        $select_sub=array('activity_category_id','activity_category_name');
        $data['subcategory']=$this->common_model->get_all_by_order('activity_category', $select_sub, $condi_sub, 'activity_category_id', 'ASC');
        $datas['title']=$this->title;
        $s_count=array('co_id', 'name','nicename','iso3');
        $s_condi=array('status'=>1);
        $datas['cou']=$this->common_model->get_all_by_order('m_country',$s_count, $s_condi,'co_id','ASC');
        $this->load->view('layout/header_view', $datas);
        $this->load->view('layout/sidebar_view', $datas);
        $this->load->view('ma_activity/create_activity',$datas);
        $this->load->view('layout/footer_view');

	}



	function insert() {
	
		if(!$this->session->userdata('mazaya_in')) {
            redirect('madmin/index', 'refresh');
        }
		
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;		
       $datas['activity_time_array']=activity_time_array();
       $datas['accessible_child_adult_array']=accessible_child_adult();
        $datas['title']=$this->title;
        $condi=array('activity_category_status'=>'1','activity_category_delete'=>'0', 'activity_category_type'=>'category');
        $select=array('activity_category_name','activity_category_id');
        $datas['category']=$this->common_model->get_all_by_order('activity_category',$select, $condi,'activity_category_id','ASC');
		  $condi_sub=array('activity_category_status'=>1, 'activity_category_delete'=>0,'activity_category_type'=>'sub_category');
        $select_sub=array('activity_category_id','activity_category_name');
        $data['subcategory']=$this->common_model->get_all_by_order('activity_category', $select_sub, $condi_sub, 'activity_category_id', 'ASC');
		$this->form_validation->set_rules('title1', 'Title','trim|required|xss_clean');
        $this->form_validation->set_rules('title2', 'Title','trim|required|xss_clean');
        $this->form_validation->set_rules('category', 'Category','trim|required|xss_clean');
         $this->form_validation->set_rules('subcategory', 'Sub Category','trim|required|xss_clean');
       $this->form_validation->set_rules('scountry', 'Country','trim|required|xss_clean');
       $this->form_validation->set_rules('city', 'City','trim|required|xss_clean');
		$this->form_validation->set_rules('discription1', 'Discription','trim|required|xss_clean');
        $this->form_validation->set_rules('discription2', 'Discription','trim|required|xss_clean');
        $this->form_validation->set_rules('activity_time', 'Timings','required|xss_clean');
        $this->form_validation->set_rules('accessibility_child', 'Select one','trim|required|xss_clean');
         $this->form_validation->set_rules('latitude', 'Latitude','trim|required|numeric|xss_clean');
          $this->form_validation->set_rules('longitude', 'Longittude','trim|required|numeric|xss_clean');
         $this->form_validation->set_rules('minimum_persons', 'Minimum No. Of Persons Required','trim|required|numeric|xss_clean');
		 $this->form_validation->set_rules('duration', 'Duration','trim|required|numeric');
		  $this->form_validation->set_rules('address_eng', 'Address in English','trim|required|xss_clean');
		   $this->form_validation->set_rules('address_arab', 'Address in Arabic','trim|required|xss_clean');
        $this->form_validation->set_rules('location', 'Location','trim|required|xss_clean');
        $this->form_validation->set_rules('instructor', 'Instructor', 'required', array('required' => 'Please select one.'));
		$this->form_validation->set_rules('price_type', 'Price Type','required|xss_clean');
		$this->form_validation->set_rules('price', 'Price','trim|numeric|xss_clean');
        $this->form_validation->set_rules('student_price', 'Student Price','trim|numeric|xss_clean');
        $this->form_validation->set_rules('senior_citizen_price', 'Senior Citizen Price','trim|numeric|xss_clean');
        $this->form_validation->set_rules('special_needs_price', 'Special Price','trim|numeric|xss_clean');
        $this->form_validation->set_rules('features_eng[]', 'Features English', 'trim|required|xss_clean');
        $this->form_validation->set_rules('features_arab[]', 'Features Arabic', 'trim|required|xss_clean');
         $this->form_validation->set_rules('discount_have', 'Discount Option', 'required');
            
             if ($this->input->post('discount_have') == '1') {
                $this->form_validation->set_rules('discount_amt', 'Discount Amount', 'required|numeric|greater_than[0]');
            }
             $min_age = 3; 
             $post_age=$this->input->post('child_min_age');
            if ($post_age < $min_age ) {
                $this->form_validation->set_rules('child_min_age', 'The child must be at least ' . $min_age . ' years old.');
               
            }
            if ($post_age < 18) {
                $this->form_validation->set_rules('adult_max_age', 'The child must be less than 18  years old.');
               
            }
        
            if ($this->input->post('discount_have') === '1') {
                    $this->form_validation->set_rules('discount_amt', 'Text Input', 'required', [
                'required' => 'Discount is required if Yes is selected.']);
            }   
        $s_count=array('co_id', 'name','nicename','iso3');
        $s_condi=array('status'=>1);
        $datas['cou']=$this->common_model->get_all_by_order('m_country',$s_count, $s_condi,'co_id','ASC');
        //$this->form_validation->set_rules('child_price', 'Price','trim|numeric|xss_clean');
		$this->form_validation->set_error_delimiters('<li>', '</li>');
		
		if($this->form_validation->run() == FALSE) { 
			$datas['errors']=validation_errors(); 
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
            $this->load->view('ma_activity/create_activity',$datas);
			$this->load->view('layout/footer_view');
		} else {
        

            
		
            if (isset($_FILES['userfile_feature']['name'])) {
                $ext = pathinfo($_FILES['userfile_feature']['name'], PATHINFO_EXTENSION);
                $imgname = current(explode(".", $_FILES['userfile_feature']['name']));
                $extarray = array("jpg","JPG","JPEG","jpeg","gif","GIF","png","PNG","pdf","PDF","xls","XLS");
            
                if (in_array($ext, $extarray)) {
                   
                    $this->load->helper("url");
                    $basepath = "../b2c/dev/uploads/activity/featured_img/";
                    $randomnumber = rand(123456, 654321);
                    $newfilename = $randomnumber . "." . $ext;
                    $target_path = $basepath . $newfilename;
                    $path = "../b2c/dev/uploads/activity/featured_img/" . $newfilename;
            
                        if (file_exists($path)) {
                            $result = unlink($path);
                        }
            
                        if (move_uploaded_file($_FILES['userfile_feature']['tmp_name'], $target_path)) {
                                $original_image = imagecreatefromstring(file_get_contents($target_path));
                                if ($original_image !== false) {
                                    $resized_image = imagescale($original_image, 200); 
                                    $copy_path = "../b2c/dev/uploads/activity/img_list/" . $newfilename;
                                    imagejpeg($resized_image, $copy_path); 
                                    imagedestroy($original_image);
                                    imagedestroy($resized_image);
                                    $data_single = $newfilename; 
                                } else {
                                   
                                    $msg="Error resizing image.";
                            		
                                }
                        } else {
                            $msg ="Error uploading file " . $_FILES['userfile_feature']['name'] . "<br>";
                        }
                } else {
                    $msg= "Invalid file type for file " . $_FILES['userfile_feature']['name'] . "<br>";
                }
            	$datas['errors']=$msg; 
    			$this->load->view('layout/header_view',$datas);
    			$this->load->view('layout/sidebar_view',$datas);
                $this->load->view('ma_activity/create_activity',$datas);
    			$this->load->view('layout/footer_view');
        }
        else{
        	$datas['errors']="Upload Featured Image";
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
            $this->load->view('ma_activity/create_activity',$datas);
			$this->load->view('layout/footer_view');
        }
        /*-------------------------multiple images--------------------------------*/
        $file_count = count($_FILES['userfile_multti']['name']); 
          

           if (!empty($_FILES['userfile_multti']['name'][0])) {
                $total_files = count($_FILES['userfile_multti']['name']);
        

                $data_image = array();
                for ($i = 0; $i < $total_files; $i++) {
                    $file_name = $_FILES['userfile_multti']['name'][$i];
                    $file_tmp = $_FILES['userfile_multti']['tmp_name'][$i];
                    $file_size = $_FILES['userfile_multti']['size'][$i];
                    $file_type = $_FILES['userfile_multti']['type'][$i];
                    $ext = pathinfo($file_name, PATHINFO_EXTENSION);
                    $extarray = array("jpg", "JPG", "JPEG", "jpeg", "png", "PNG", "pdf", "PDF","WEBP");
        
                    if (in_array($ext, $extarray)) {
                        $basepath = "../b2c/dev/uploads/activity/multtiple_image/";
                        $randomnumber = rand(123456, 654321);
                        $newfilename = $randomnumber . "_" . $i . "." . $ext;
                        $target_path = $basepath . $newfilename;
                        
            
                        if (move_uploaded_file($file_tmp, $target_path)) {
                            $data_image[] = $newfilename;                        
                        } else {
                            $msg= "Error uploading file " . $file_name . "<br>";
                        }
                    } else {
                        $msg= "Invalid file type for file " . $file_name . "<br>";
                    }
                }//loop
                	$datas['errors']=$msg;
    			$this->load->view('layout/header_view',$datas);
    			$this->load->view('layout/sidebar_view',$datas);
                $this->load->view('ma_activity/create_activity',$datas);
    			$this->load->view('layout/footer_view');
           
            }
            else{
                	$datas['errors']="Please upload Multiple Image atleast one!";
    			$this->load->view('layout/header_view',$datas);
    			$this->load->view('layout/sidebar_view',$datas);
                $this->load->view('ma_activity/create_activity',$datas);
    			$this->load->view('layout/footer_view');
            }
        /*--------------------------multiple images end------------------------------*/
            $features_eng = $this->input->post('features_eng');
            $features_arab = $this->input->post('features_arab');
            $features_arr = [];

         
            if (!empty($features_eng)) {
                $count = count($features_eng);
            
                for ($i = 0; $i < $count; $i++) {
                    $id = $i + 1;
                    $features_arr[] = array(
                        'id' => $id,
                        'english' => $features_eng[$i],
                        'arabic' => $features_arab[$i]
                    );
                }
            $features_json=json_encode($features_arr);
          
            }


            $tittle1=$this->input->post('title1');
            $tittle2=$this->input->post('title2');
            $activity_category=$this->input->post('category');
            
            $titleData[]     =   array(
                'english'    => $tittle1,
                'arabic'    => $tittle2
            );
           $titlevariables    =   json_encode($titleData);

           $discription1=$this->input->post('discription1');
           $discription2=$this->input->post('discription2');
           

                $discriptionData[]     =   array(
                    'english'    => $discription1,
                    'arabic'    => $discription2
                );
            $discription_variables    =   json_encode($discriptionData);
           

            $scountry=$this->input->post("scountry"); 
		  
			$scity=$this->input->post("city"); 
            $sdate=date("Y-m-d h");
            	 $datas['login_name']=$admin['admin_type'];
            if($admin['admin_type']=='admin'){
                $done_by=0;
               
            }
            else{
               $done_by=$admin['admin_id'];
            }
             $address_english= trim($this->input->post('address_eng'));
              $address_arab= trim($this->input->post('address_arab'));
               $addressData     =   array(
                    'english'    => $address_english,
                    'arabic'    => $address_arab
                );
            $address_json    =   json_encode($addressData);
            
			$data = array(
				
				'activity_title' =>$titlevariables,
                'activity_category_id' =>$activity_category,
                 'activity_sub_category_id' =>$this->input->post('subcategory'),
				'discription' => $discription_variables,
                'multtiple_image' => json_encode($data_image),
                'featured_image' => $data_single,
                'minimum_persons'=>trim($this->input->post('minimum_persons')),
                'activity_timings' => $this->input->post('activity_time'),
                'instructor' => $this->input->post('instructor'),
				'price_type' => $this->input->post('price_type'),
				'price' => trim($this->input->post('price')),
                'student_price' => trim($this->input->post('student_price')),
                'senior_citizen_price' =>trim($this->input->post('senior_citizen_price')),
                'special_needs_price' => trim($this->input->post('special_needs_price')),
                'child_price' => trim($this->input->post('child_price')),
                'discount_amt'=>trim($this->input->post('discount_amt')),
                'discount_have'=>$this->input->post('discount_have'),
                'max_count' => trim($this->input->post('max_count')),
                'address'=>$address_json,
                'location' => trim($this->input->post('location')),
				'child_adult_accessible' => $this->input->post('accessibility_child'),
				'child_min_age'=>trim($this->input->post('child_min_age')),
				'adult_max_age'=>trim($this->input->post('adult_max_age')),
				'lattitude'=>trim($this->input->post('latitude')),
				'longittude '=>trim($this->input->post('longitude')),
				'duration'=>trim($this->input->post('duration')),
                'features_json'=>$features_json,
				'country' =>$scountry,
                'city' =>$scity,
				'created_date' =>$sdate,                
				'done_by' =>$done_by,
			);
		
       // $this->session->set_userdata('activity_preview', $data);
      //  print_r($this->session->userdata('activity_preview'));exit;
	// redirect('ma_activity/preview');
			$result = $this->common_model->insert_data('bv_activities', $data);
      
			if( $result ) {
			
					$this->session->set_flashdata('success_msg', 'Activity created successfully.');
                    redirect('ma_activity/index');
				} else {
					$this->session->set_flashdata('warning_msg', ' failed.');
                    redirect('ma_activity/create');
				}
		
		}
		
	}


function preview(){
    
        $activity = $this->session->userdata('activity_preview');
        print_r($activity);exit;
		$datas['row']=$activity;
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
            $this->load->view('ma_activity/preview_activity',$datas);
			$this->load->view('layout/footer_view');
}

function removeActivity_img()
{
   
    if ($_POST) {
					
        $imageToDelete=$this->input->post("image");		
        $activate_id = $this->input->post('activate_id');
      // print_r($_POST); exit;

     
      $con=array('activity_id'=>$activate_id);
      $s=array('multtiple_image');
        $packDetails=$this->common_model->get_all("bv_activities",$s, $con); 
       
      $images=json_decode($packDetails["multtiple_image"]);
      $imgCount=count($images);
      $images1=array();
      for($i=0;$i<$imgCount;$i++){

          if($images[$i]!=$imageToDelete){
              $images1[]=$images[$i];
          }else{
              $path="../b2c/dev/uploads/activity/multtiple_image/".$images[$i];	
                  if(file_exists($path)){							
                    $result1=unlink($path); }
          }
      }
      $data=array('multtiple_image'=>json_encode($images1));
      $datas=$this->common_model->alter("bv_activities",$con, $data);
  }
    
    
}

    function status($row, $val) {
		
		if(!$this->session->userdata('mazaya_in')) {
            redirect('madmin/index', 'refresh');
        }
		
		if( $row && $val != '' ) {
			
			$data = array( 'status' => $val );
			// $status = 'deactivated';
			if($val != 0) {
               
            $status = 'activated';
			$result = $this->common_model->alter('bv_activities', $row, $data);
			if( $result ) {
				$this->session->set_flashdata('success_msg', 'Activity '.$status.' successfully.');
				redirect('ma_activity/index');
			} else {
				$this->session->set_flashdata('warning_msg', 'Something went wrong.');
				redirect('ma_activity/index');
			}

        } else {


            $status = 'deactivated';
			
			$result = $this->common_model->alter('bv_activities', $row, $data);
			if( $result ) {
				$this->session->set_flashdata('success_msg', 'Activity '.$status.' successfully.');
				redirect('ma_activity/index');
			} else {
				$this->session->set_flashdata('warning_msg', 'Something went wrong.');
				redirect('ma_activity/index');
			}
        }
		} else {
			$this->session->set_flashdata('warning_msg', 'Something went wrong.');
			redirect('ma_activity/index');
		}
	}

	
    function drop($row) {
		
		if(!$this->session->userdata('mazaya_in')) {
            redirect('madmin/index', 'refresh');
        }
		
		if($row) {
			$data = array(  'status' => 2 );
			$result = $this->common_model->alter('bv_activities', $row, $data);
			if( $result ) {
				$this->session->set_flashdata('success_msg', 'Activity deleted successfully.');
				redirect('ma_activity/index');
			} else {
				$this->session->set_flashdata('warning_msg', 'Something went wrong.');
				redirect('ma_activity/index');
			}
		} else {
			$this->session->set_flashdata('warning_msg', 'Something went wrong.');
			redirect('ma_activity/index');
		}
	}

	

    function view_edit_activity() 
	{
       
		if(!$this->session->userdata('mazaya_in'))
			{
			redirect('madmin/index','refresh'); 
			}
		 $datas['accessible_child_adult_array']=accessible_child_adult();
         $datas['activity_time_array']=activity_time_array();
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
	  $datas['title']=$this->title;
		$datas['page']='main';
		$id=$this->uri->segment("3");
		$con=array('activity_id'=>$id); 
        $s=array(
           'activity_id',
            'activity_title',
            'discription',
            // 'cancellation_policy','Insurancepolicy','Accessibility','Bookingpolicy','terms_conditions',
            'instructor',
            'featured_image',
            'discount_amt',
            'discount_have',
            'features_json',
            'address',
            'activity_category_id',
            'activity_sub_category_id',
            'multtiple_image',
            'start_time',
            'end_time',
            'duration',
            'location',
            'country',
            'city',
            'activity_timings',
            'student_price',
            'senior_citizen_price',
            'special_needs_price',
            'minimum_persons',
            'price',
            'price_type',
            'child_price',
            'max_count',
            'lattitude',
            'longittude',
            'child_adult_accessible',
            'child_min_age',
            'adult_max_age','duration');
	 $s_count=array('co_id', 'name','nicename');
        $s_condi=array('status'=>1);
        $datas['cou']=$this->common_model->get_all_by_order('m_country',$s_count, $s_condi,'co_id','ASC');
        $state_s=array('id','name');
        $state_condi=array('status'=>'1','delete'=>0);
        $datas['state']=$cou=$this->common_model->get_all_by_order('m_state',$state_s, $state_condi, 'id','ASC');
        $city_condi=array('status'=>'1','delete'=>0);
        $city_s=array('ci_id','name');
        $datas['city']=$cou=$this->common_model->get_all_by_order('m_city',$city_s, $city_condi, 'ci_id','ASC');
        
		$datas['row'] = $this->common_model->get_row_by_id('bv_activities',$s,$con);
	
		$datas['activity_id']=$datas['row']->activity_id;
		$selected_city=$datas['row']->city;   
	
		$get_state=$this->common_model->get_row_by_id('m_city',array('state_id'), array('ci_id'=>$selected_city));	
        $datas['category_id']=$datas['row']->activity_category_id;
        $condi=array('activity_category_status'=>'1','activity_category_delete'=>'0', 'activity_category_type'=>'category');
        $select=array('activity_category_name','activity_category_id');
        $datas['category']=$this->common_model->get_all('activity_category',$select, $condi);
        $condi2=array('activity_category_status'=>'1','activity_category_delete'=>'0', 'activity_category_parent_id'=>	$datas['row']->activity_category_id);
         $datas['subcategory']=$this->common_model->get_all('activity_category',$select, $condi2);
        $datas['selectedCity']=$selected_city;
        $datas['selectedState']=$get_state->state_id;
		$this->load->view('layout/header_view', $datas);
        $this->load->view('layout/sidebar_view', $datas);
        $this->load->view('ma_activity/edit_activity', $datas);
        $this->load->view('layout/footer_view');
        
	}

    

    function filterActivity() {
		
					
			$bStatus=$this->input->post("bStatus");		
          
            $con=array('status'=>$bStatus);
			//var_dump($con); exit;
        $activity_list=$this->common_model->select1("bv_activities",$con);
        
         $datas['activity_list']=$activity_list->result();
       
		$response=$this->load->view('ma_activity/ajax_list',$datas,TRUE); 
	    echo $response;
	
	 }

     function search_list(){
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        if(!$this->session->userdata('mazaya_in'))
			{
			redirect('madmin/index','refresh'); 
			}
		
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
//         if($admin['admin_type']=='agent'){
// 			$done_by=$admin['admin_id'];
// 		}
// 		else {
// 			$done_by=0;
// 		}
		if(!empty($this->language)){
		 $datas['language_active'] = $this->language;
		}else{
		     $datas['language_active']='english';
		}
        if($_POST)
        {
            
         
            $status=$this->input->post('status');
		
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
            $status="";
		
            $fdate="";
            $tdate="";
        }
        if($status==""  && $fdate=="" && $tdate=="")
        {
            
            $status=$this->session->userdata("status");
		
            $fdate=$this->session->userdata("fdate");
            $tdate=$this->session->userdata("tdate");
        }
        else
        {
            
            $this->session->set_userdata("status",$status);
		
            $this->session->set_userdata("fdate",$fdate);
            $this->session->set_userdata("tdate",$tdate);
           
        }
		
		
        if($status!=""  && $fdate=="" && $tdate=="")
        {
            if($admin['admin_type']=='agent'){
                $done_by=$admin['admin_id'];
                $con=array(
                  "activity_category_id" => $status,
                  'delete'=>'0',
                  'done_by'=>$done_by
                );
            }else{
                $con=array(
                  "activity_category_id" => $status,
                  'delete'=>'0'
                 
                );
            }
        }


        else if($status==""   && $fdate=="" && $tdate=="" )
        {
            
            if($admin['admin_type']=='agent'){
                $done_by=$admin['admin_id'];
                $con=array(
                    'delete'=>'0',
                    'done_by'=>$done_by
                );
            }else{
                
                $con=array(
                    'delete'=>'0'
                    
                );
            }
                
            
        }
	
      
        else if($status==""  && $fdate!="" && $tdate!="")
        {
            
            if($admin['admin_type']=='agent'){
                $done_by=$admin['admin_id'];
                $con=array(
                    'created_date  >='=>$fdate,
                    'created_date  <='=>$tdate,
                    'delete'=>'0',
                    'done_by'=>$done_by
                );
            }else{
                
                $con=array(
                'created_date  >='=>$fdate,
                'created_date  <='=>$tdate,
                'delete'=>'0');
                
                
            }
        }
        else if($status!=""   && $fdate!="" && $tdate!="")
        {
              if($admin['admin_type']=='agent'){
                $done_by=$admin['admin_id'];
                 $con=array(
                "activity_category_id" => $status,
                'created_date  >='=>$fdate,
                'delete'=>'0', 
                'created_date  <='=>$tdate,
                'done_by'=>$done_by
            );
              }else{
                   $con=array(
                "activity_category_id" => $status,
                'created_date  >='=>$fdate,
                'delete'=>'0', 
                'created_date  <='=>$tdate);
              
              }
        }
       
        $activity_list =$this->common_model->get_all("bv_activities",array('activity_id'), $con);
      
        $count=count($activity_list);
        $datas['links']=get_pagination(base_url(). "ma_activity/search_list/", $count, $this->per_page, 3);
        $datas['start_counter']=$page+1;
        $select2=array(
              'activity_id','price','status',
        'activity_title',
        'activity_category_id',
        'activity_sub_category_id',
        'discription',
        'location',
        'featured_image',
        'activity_category_id',
        'multtiple_image'
       
        );
        $get_pagination_result=$this->common_model->pagination_get_all('bv_activities', $select2, $con, $this->per_page, $page,'activity_id','DESC');
      
        $datas['activity_list']=$get_pagination_result;
        $this->load->view('ma_activity/ajax_list', $datas);
        
    
     }

        function editActivity(){  
            $admin=$this->session->userdata('mazaya_in');
            $datas['adm']=$admin;
            $datas['page']='main';
             $datas['accessible_child_adult_array']=accessible_child_adult();
             $datas['activity_time_array']=activity_time_array();
            $row = $this->input->post('row');
            if(!$row) {
                $this->session->set_flashdata('warning_msg', 'Something went wrong.');
                redirect('index', 'refresh');
            }
            $con=array('activity_id'=>$row); 
            $s=array(
                'activity_id',
            'activity_title',
            'discription',
            'instructor',
            'featured_image','discount_amt','discount_have',
            'features_json',
            'activity_category_id','activity_sub_category_id',
            'multtiple_image',
            'start_time',
            'end_time',
            'address',
            'location',
            'country',
            'city','activity_timings',
            'student_price',
            'senior_citizen_price',
            'special_needs_price',
            'price',
            'price_type',
            'child_price',
            'max_count',
            'lattitude',
            'longittude',
            'child_adult_accessible',
            'child_min_age',
            'minimum_persons','duration',
            'adult_max_age');
            $condi=array('activity_category_status'=>'1','activity_category_delete'=>'0', 'activity_category_type'=>'category');
            $datas['row'] = $this->common_model->get_row_by_id('bv_activities',$s,$con);
             $datas['selected_category_id']=$datas['row']->activity_category_id;
            $s_count=array('co_id', 'name','nicename','iso3');
        $s_condi=array('status'=>1);
        $datas['cou']=$this->common_model->get_all_by_order('m_country',$s_count, $s_condi,'co_id','ASC');
            $select=array('activity_category_name','activity_category_id');
            $datas['category']=$this->common_model->get_all('activity_category',$select, $condi);  
              $condi2=array('activity_category_status'=>'1','activity_category_delete'=>'0', 'activity_category_type'=>'subcategory');
         $datas['subcategory']=$this->common_model->get_all('activity_category',$select, $condi2);
            $datas['activity_time_array']=activity_time_array();
           $selected_city=$datas['row']->city;
          
		    $get_state=$this->common_model->get_row_by_id('m_city',array('state_id'), array('ci_id'=>$selected_city));
		   
		    $datas['selectedCity']=$selected_city;
        $datas['selectedState']=$get_state->state_id;
     
        $this->form_validation->set_rules('title1', 'Title','trim|required|xss_clean');
        $this->form_validation->set_rules('title2', 'Title','trim|required|xss_clean');
        $this->form_validation->set_rules('category', 'Category','trim|required|xss_clean');
         $this->form_validation->set_rules('subcategory', 'Sub Category','trim|required|xss_clean');
       $this->form_validation->set_rules('scountry', 'Country','trim|required|xss_clean');
       $this->form_validation->set_rules('city', 'City','trim|required|xss_clean');
		$this->form_validation->set_rules('discription1', 'Discription','trim|required|xss_clean');
        $this->form_validation->set_rules('discription2', 'Discription','trim|required|xss_clean');
        $this->form_validation->set_rules('activity_time', 'Timings','required|xss_clean');
        $this->form_validation->set_rules('accessibility_child[]', 'Select one','trim|required|xss_clean');
         $this->form_validation->set_rules('latitude', 'Latitude','trim|required|numeric|xss_clean');
          $this->form_validation->set_rules('longitude', 'Longittude','trim|required|numeric|xss_clean');
         $this->form_validation->set_rules('minimum_persons', 'Minimum No. Of Persons Required','trim|required|numeric|xss_clean');
		 $this->form_validation->set_rules('duration', 'Duration','trim|required|numeric');
		  $this->form_validation->set_rules('address_eng', 'Address in English','trim|required|xss_clean');
		   $this->form_validation->set_rules('address_arab', 'Address in Arabic','trim|required|xss_clean');
        $this->form_validation->set_rules('location', 'Location','trim|required|xss_clean');
        $this->form_validation->set_rules('instructor', 'Instructor', 'required', array('required' => 'Please select one.'));
		$this->form_validation->set_rules('price_type', 'Price Type','required|xss_clean');
		$this->form_validation->set_rules('price', 'Price','trim|numeric|xss_clean');
        $this->form_validation->set_rules('student_price', 'Student Price','trim|numeric|xss_clean');
        $this->form_validation->set_rules('senior_citizen_price', 'Senior Citizen Price','trim|numeric|xss_clean');
        $this->form_validation->set_rules('special_needs_price', 'Special Price','trim|numeric|xss_clean');
        $this->form_validation->set_rules('features_eng[]', 'Features English', 'trim|required|xss_clean');
        $this->form_validation->set_rules('features_arab[]', 'Features Arabic', 'trim|required|xss_clean');
         $this->form_validation->set_rules('discount_have', 'Discount Option', 'required');
            
             if ($this->input->post('discount_have') == '1') {
                $this->form_validation->set_rules('discount_amt', 'Discount Amount', 'required|numeric|greater_than[0]');
            }
             $min_age = 3; 
             $post_age=$this->input->post('child_min_age');
            if ($post_age < $min_age ) {
                $this->form_validation->set_rules('child_min_age', 'The child must be at least ' . $min_age . ' years old.');
               
            }
            if ($post_age < 18) {
                $this->form_validation->set_rules('adult_max_age', 'The child must be less than 18  years old.');
               
            }
        
            if ($this->input->post('discount_have') === '1') {
                    $this->form_validation->set_rules('discount_amt', 'Text Input', 'required', [
                'required' => 'Discount is required if Yes is selected.']);
            }   
		 $datas['title']=$this->title;
		if($this->form_validation->run() == FALSE) {
            $datas['errors']=validation_errors();
             
            $this->load->view('layout/header_view', $datas);
            $this->load->view('layout/sidebar_view', $datas);
            $this->load->view('ma_activity/edit_activity', $datas);
            $this->load->view('layout/footer_view');
		} else {
          
			if(!empty($_FILES['userfile_feature']['name']))
        	{
               
                $ext=pathinfo($_FILES['userfile_feature']['name'], PATHINFO_EXTENSION);
                $imgname = current(explode(".",$_FILES['userfile_feature']['name']));
                $extarray = array("jpg","JPG","JPEG","jpeg","gif","GIF","png","PNG","pdf","PDF","xls","XLS","WEBP");
                if(in_array($ext,$extarray))
                {
                    $this->load->helper("url");                   
                    $basepath =  "../b2c/dev/uploads/activity/featured_img/"; 			       
                    $randomnumber = rand(123456,654321);				
                    $newfilename = $randomnumber . "." . $ext ; 
                    $target_path = $basepath . $newfilename ;
                    $path="../b2c/dev/uploads/activity/featured_img/".$newfilename;
                    if (file_exists($path)) {								
                    $result=unlink($path); }
                    if (move_uploaded_file($_FILES['userfile_feature']['tmp_name'],$target_path))
                    {
                        $data_single=$newfilename;                      

                    }else {
                        echo "Error uploading file " . $file_name . "<br>";
                    }
                }else {
                    echo "Invalid file type for file " . $file_name . "<br>";
                }
		   }
           else{  
            $data_single=$this->input->post('image');
           }
        $old_multiple_image= $this->input->post('multiimage_old') ;

 /*--------------------------multiple images---------------------------*/
    if (!empty($_FILES['userfile_multti_0']['name']) ) { 
                $allowed_types='jpg|JPG|JPEG|jpeg|gif|GIF|png|PNG';
                $ext=pathinfo($_FILES['userfile_multti_0']['name'], PATHINFO_EXTENSION);
                $randomnumber = rand(123456,654321);
                $newfilename = $randomnumber . "." . $ext ;
               
                  $uploadPath =  "../b2c/dev/uploads/activity/multtiple_image/";
                $upload_result= handle_file_upload('userfile_multti_0',$uploadPath, $allowed_types,'',$newfilename);
               
                if(empty($upload_result['upload_data']['error'])){
                     $newfilename1 = $newfilename;
                    
                }
                else{ 
                         
                         $data['errors']=$upload_result['upload_data']['error'];
            			$this->load->view('layout/header_view',$datas);
            			$this->load->view('layout/sidebar_view',$datas);
            			$this->load->view('ma_activity/create_activity',$datas);
            			$this->load->view('layout/footer_view');
                     }
            
            }
            else{
                $newfilename1 =$old_multiple_image[0];
            }
             
        if (!empty($_FILES['userfile_multti_1']['name']) ) { 
                $allowed_types='jpg|JPG|JPEG|jpeg|gif|GIF|png|PNG';
                $ext=pathinfo($_FILES['userfile_multti_1']['name'], PATHINFO_EXTENSION);
                $randomnumber = rand(123456,654321);
                $foractual = $randomnumber . "." . $ext ;
                
                  $uploadPath =  "../b2c/dev/uploads/activity/multtiple_image/";
                $upload_result= handle_file_upload('userfile_multti_1',$uploadPath, $allowed_types,'',$foractual);
                if(empty($upload_result['upload_data']['error'])){
                     $newfilename2 = $foractual;
                    
                }
                else{ 
                         
                         $data['errors']=$upload_result['upload_data']['error'];
            			$this->load->view('layout/header_view',$datas);
            			$this->load->view('layout/sidebar_view',$datas);
            			$this->load->view('ma_activity/create_activity',$datas);
            			$this->load->view('layout/footer_view');
                     }
            
            }
            else{
                $newfilename2 =$old_multiple_image[1];
            }
          
        // if (!empty($_FILES['userfile_multti']['name'][0]))
        // {
           
                    
        //     $total_files = count($_FILES['userfile_multti']['name']);
           
        //         for($i=0;$i<$total_files;$i++)
        //         {
        //             $_FILES['file']['name']     = $_FILES['userfile_multti']['name'][$i]; 
        //             $_FILES['file']['type']     = $_FILES['userfile_multti']['type'][$i]; 
        //             $_FILES['file']['tmp_name'] = $_FILES['userfile_multti']['tmp_name'][$i]; 
        //             $_FILES['file']['error']     = $_FILES['userfile_multti']['error'][$i]; 
        //             $_FILES['file']['size']     = $_FILES['userfile_multti']['size'][$i]; 
        //             $ext=pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
        //                     $randomnumber = rand(123456,654321);
        //                     $newName = $randomnumber . "." . $ext ; 
        //             $uploadPath =  "../b2c/dev/uploads/activity/multtiple_image/";   
        //             $data= handle_file_upload('file',$uploadPath, $this->allowed_types,'0',$newName);
                  
        //             $image_arr[]=$data['upload_data']['file_name'];
                    
                    
        //         }//loop
        //         if(!empty($this->input->post('multiimage_old'))){ 
        //                 $existing_image_arr=$this->input->post('multiimage_old');
        //                 $merged_array = array_merge($existing_image_arr, $image_arr);
        //                 $json_images = json_encode($merged_array);
                      
        //         }
        //         else{ 
        //             $json_images=json_encode($image_arr);
        //         }
               
                
        //     }
            
        //     else if(!empty($this->input->post('multiimage_old'))){ 
             
        //         $json_images=json_encode($this->input->post('multiimage_old'));
        //     }
          
		$multiple_images=array($newfilename1, $newfilename2);
	
		$json_images=json_encode($multiple_images);
			$features_eng = $this->input->post('features_eng');
            $features_arab = $this->input->post('features_arab');
            $features_arr = [];
            
            if (!empty($features_eng)) {
                $count = count($features_eng);
            
                for ($i = 0; $i < $count; $i++) {
                    $id = $i + 1;
                    $features_arr[] = array(
                        'id' => $id,
                        'english' => $features_eng[$i],
                        'arabic' => $features_arab[$i]
                    );
                }
            $features_json=json_encode($features_arr);
               
            }

            $tittle1=$this->input->post('title1');
            $tittle2=$this->input->post('title2');
            
            $titleData[]     =   array(
                'english'    => $tittle1,
                'arabic'    => $tittle2
            );
           $titlevariables    =   json_encode($titleData);

           $discription1=$this->input->post('discription1');
           $discription2=$this->input->post('discription2');
           

                $discriptionData[]     =   array(
                    'english'    => $discription1,
                    'arabic'    => $discription2
                );
            $discription_variables    =   json_encode($discriptionData);
            
           
           
          

            $scountry=$this->input->post("scountry"); 
			
			$scity=$this->input->post("city"); 
            $sdate=date("Y-m-d ");
            	 $datas['login_name']=$admin['admin_type'];
            if($admin['admin_type']=='admin'){
                $done_by=0;
               
            }
            else{
               $done_by=$admin['admin_id'];
            }
             $activity_category=$this->input->post('category');
             $address_english= trim($this->input->post('address_eng'));
              $address_arab= trim($this->input->post('address_arab'));
               $addressData    =   array(
                    'english'    => $address_english,
                    'arabic'    => $address_arab
                );
             
            $address_json    =   json_encode($addressData);
           $accessibility_child_adult= $this->input->post('accessibility_child');
           $child_min_age=0;$adult_max_age=0;
           if($accessibility_child_adult[0]=='2'){
               $child_min_age= trim($this->input->post('child_min_age'));
               $accessibility_child_adult_posted=2;
           }
           
           if($accessibility_child_adult[0]=='1'){
               $adult_max_age= trim($this->input->post('adult_max_age'));
               $accessibility_child_adult_posted=1;
           }
          
           if (    isset($accessibility_child_adult[0]) &&    isset($accessibility_child_adult[1]) &&    $accessibility_child_adult[0] == '1' &&    $accessibility_child_adult[1] == '2' ) {
            $child_min_age = trim($this->input->post('child_min_age'));
            $adult_max_age = trim($this->input->post('adult_max_age'));
            $accessibility_child_adult_posted = 3;
        }
        

			$data = array(
				
					'activity_title' =>$titlevariables,
                'activity_category_id' =>$activity_category,
                 'activity_sub_category_id' =>$this->input->post('subcategory'),
                 'minimum_persons'=>trim($this->input->post('minimum_persons')),
				'discription' => $discription_variables,
                'multtiple_image' => $json_images,
                'featured_image' => $data_single,
                'activity_timings' => $this->input->post('activity_time'),
                'instructor' => $this->input->post('instructor'),
				'price_type' => $this->input->post('price_type'),
				'price' => trim($this->input->post('price')),
                'student_price' => trim($this->input->post('student_price')),
                'senior_citizen_price' =>trim($this->input->post('senior_citizen_price')),
                'special_needs_price' => trim($this->input->post('special_needs_price')),
                'child_price' => trim($this->input->post('child_price')),
                'discount_amt'=>trim($this->input->post('discount_amt')),
                'discount_have'=>$this->input->post('discount_have'),
                'max_count' => trim($this->input->post('max_count')),
                 'address' => $address_json,
                'location' => trim($this->input->post('location')),
				'child_adult_accessible' => $accessibility_child_adult_posted,
				'child_min_age'=>$child_min_age,
				'adult_max_age'=>$adult_max_age,
					'lattitude'=>trim($this->input->post('latitude')),
						'longittude '=>trim($this->input->post('longitude')),
				'duration'=>trim($this->input->post('duration')),
                'features_json'=>$features_json,
				'country' =>$scountry,
                'city' =>$scity,
				'updated_date'=>date('Y-m-d'),		
				'done_by' => $done_by
			);
            
       
		
            $condi=array('activity_id'=>$row);
			$result = $this->common_model->alter('bv_activities', $condi, $data);

			if( $result ) {
				$this->session->set_flashdata('success_msg', 'Entries updated successfully.');
				redirect('ma_activity');
			} else {
				$this->session->set_flashdata('warning_msg', 'Something went wrong.');
				redirect('ma_activity/view_edit_activity/'.$row);
			}
		}
		
    


        }

function ajax_get_options(){
       
            $temp=$this->input->post('temp');
        
            if($temp=='Flight'){
                 $data['with_flight']=$this->input->post('by_id');
				
				 $data['flight_array'] = flight_array();
				
                   $this->load->view('ma_activity/ajax_flight_options', $data);
               
                 
            }
            if($temp=='City'){
			   $country_id=$this->input->post('by_id');
			   $condi=array('country_id'=>$country_id);
                 $s=array('ci_id','name');
                 $state_result=$this->model->get_all_by_order('m_city', $s, $condi,'ci_id','ASC');
                 $data['cities']=$state_result;
                 $this->load->view('ma_activity/ajax_city', $data);

            }
            
            if($temp=='child_adult'){
               $selected_ids= $this->input->post('selected_ids');
               if (!is_array($selected_ids)) {
                        $selected_ids = array(); 
                    }
               if (in_array(1, $selected_ids) && in_array(2, $selected_ids)) {
                    $data['child_or_adult']=3;
               }
               else if(in_array(1, $selected_ids)){
                    $data['child_or_adult']=1;
               }
               else if(in_array(2, $selected_ids)){
                $data['child_or_adult']=2;
           }
           else{
            $data['child_or_adult']=0;
           }
             
                $this->load->view('ma_activity/ajax_child_adult_input', $data);
            }

        if($temp=='child_adult_edit'){
            $selected_ids= $this->input->post('selected_ids');
            
            if (!is_array($selected_ids)) {
                     $selected_ids = array(); 
                     $s=array();
                     $data['child_or_adult']=0;
                 }
            if (in_array(1, $selected_ids) && in_array(2, $selected_ids)) {
                 $data['child_or_adult']=3;
                 $s=array('child_min_age','adult_max_age','child_adult_accessible');
            }
            else if(in_array(1, $selected_ids)){
                 $data['child_or_adult']=1;
                 $s=array('adult_max_age','child_adult_accessible');
            }
            else if(in_array(2, $selected_ids)){
                $data['child_or_adult']=2;
                $s=array('child_min_age','child_adult_accessible');
            }
       
      
               $activity_id=$this->input->post('activity_id');
                $c=array('activity_id'=>$activity_id);
            
           
            $data['get_row']=$row=$this->common_model->get_row_by_id('bv_activities',$s, $c);
             
                $this->load->view('ma_activity/ajax_child_adult_input', $data);
            }
            
    }
    
        function sstateselection()
		{
            $id=$this->uri->segment(3);
            $con=array('country_id'=>$id,'status'=>'1');
            $data['sta']=$this->common_model->select1('m_state',$con);
            $this->load->view('ma_activity/stateselection',$data);
            }
            function scityselection()
            {
            $id=$this->uri->segment(3);
            $con=array('state_id'=>$id);
            $data['cit']=$this->common_model->select1('m_city',$con);
            $this->load->view('ma_activity/cityselection',$data);
	    }

        function booking_detail($booking_id){
            if(!$this->session->userdata('mazaya_in'))
            {
                redirect('madmin/index','refresh');
            }
            $admin=$this->session->userdata('mazaya_in');
            $datas['adm']=$admin;
            $datas['title']="Activity";
            $condi=array('booking_id'=>$booking_id);
            $select=array(
                'booking_id',
                'participant_details',
                'booking_date',
                'activity_id',
                'bk_coupon_id',
                'bk_price',
                'bk_discount',
                'Reservation_id',
                'booking_status',
                'cancel_reason',
                'refund_status',
                'user_id','agent_id'
                );
            $datas['table_row']=$this->common_model->get_row_by_id('activity_booking',$select,  $condi);
            $this->load->view('layout/header_view',$datas);
            $this->load->view('layout/sidebar_view',$datas);
            $this->load->view('ma_activity/booking_detail',$datas);
            $this->load->view('layout/footer_view');
    
        }

    function bookings(){
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in'); 
        $datas['title']="Activity";
        
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $datas['adm']=$admin;
         $datas['booking_status_array']=booking_status();
          $datas['payment_mode']=payment_mode_array();
           foreach ($datas['payment_mode'] as $method):
            if (isset($method['sub_types'])):
                $sub_types=$method['sub_types'];
            endif;
        endforeach;
        $datas['sub_types']=$sub_types;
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
		'activity_id',
		'Reservation_id',
		'booking_status',
		'refund_status',
		'user_id','agent_id');
		$bookList=$this->common_model->get_all_by_order('activity_booking',array('booking_id'), $condi,'booking_id','DESC');
        
      
        $total_rows=count($bookList);
        $datas['links']=get_pagination(base_url(). "ma_activity/ajax_bookings/", $total_rows, $this->per_page, 3);
         $get_pagination_result=$this->common_model->pagination_get_all('activity_booking', $select, $condi, $this->per_page, $page,'booking_id','DESC');
        $datas['bookList']=$get_pagination_result;
        $this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('ma_activity/bookingList',$datas);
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
         $datas['booking_status_array']=booking_status();
          $datas['payment_mode']=payment_mode_array();
           foreach ($datas['payment_mode'] as $method):
            if (isset($method['sub_types'])):
                $sub_types=$method['sub_types'];
            endif;
        endforeach;
        $datas['sub_types']=$sub_types;
       $datas['login_name']=$admin['admin_type'];
            if($admin['admin_type']=='admin'){
                $done_by=0;
               
            }
            else{
               $done_by=$admin['admin_id'];
            }
            if(!empty($this->language)){
       
		    $datas['language_active'] = $this->language;
		}else{
		     $datas['language_active']='english';
		}
       $condi=array('agent_id'=>$done_by);
         $select=array(
	       'booking_id',
		'participant_details',
		'booking_date',
		'activity_id',
		'Reservation_id',
		'booking_status',
		'refund_status',
		'user_id','agent_id');
		$bookList=$this->common_model->get_all_by_order('activity_booking',array('booking_id'), $condi,'booking_id','DESC');
        $total_rows=count($bookList);
        $datas['links']=get_pagination(base_url(). "ma_activity/ajax_bookings/", $total_rows, $this->per_page, 3);
         $get_pagination_result=$this->common_model->pagination_get_all('activity_booking', $select, $condi, $this->per_page, $page,'booking_id','DESC');
        $datas['bookList']=$get_pagination_result;
        $this->load->view('ma_activity/ajax_bookingList',$datas);
       
    }
    
     function get_options(){
        $id=$this->input->post('pri_id');
        $type=$this->input->post('type');
        $condi=array('activity_category_status'=>1, 'activity_category_delete'=>0,'activity_category_parent_id'=>$id);
        $select=array('activity_category_id','activity_category_name');
        $data['subcategory']=$this->common_model->get_all_by_order('activity_category', $select, $condi, 'activity_category_id', 'ASC');
        $this->load->view('ma_activity/ajax_select', $data);
        

    }

    function search_booking(){
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
         $admin=$this->session->userdata('mazaya_in'); 
         $datas['login_name']=$admin['admin_type'];
            if($admin['admin_type']=='admin'){
                $done_by=0;
               
            }
            else{
              $done_by=$admin['admin_id'];
            }
            if(!empty($this->language)){
       
		    $datas['language_active'] = $this->language;
		}else{
		     $datas['language_active']='english';
		}
            $datas['booking_status_array']=booking_status();
          $datas['payment_mode']=payment_mode_array();
           foreach ($datas['payment_mode'] as $method):
            if (isset($method['sub_types'])):
                $sub_types=$method['sub_types'];
            endif;
        endforeach;
        $datas['sub_types']=$sub_types;
        if($_POST)
        {
            $bref=$this->input->post('ref');
			$bstatus=$this->input->post('bstatus');
			$date1=$this->input->post('from');
            $time=date("h:i:s");
            if ($date1!='')
            {
                $fdate=$date1;
            }
            else
            {
                $fdate="";
            }
            $date2=$_POST['to'];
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
			$bstatus="";
            $fdate="";
            $tdate="";
        }
        if($bref=="" && $bstatus=="" && $fdate=="" && $tdate=="")
        {
            
            $bref=$this->session->userdata("bref");
			$bstatus=$this->session->userdata("bstatus");
            $fdate=$this->session->userdata("fdate");
            $tdate=$this->session->userdata("tdate");
        }
        else
        {
            
            $this->session->set_userdata("bref",$bref);
			$this->session->userdata("bstatus",$bstatus);
            $this->session->set_userdata("fdate",$fdate);
            $this->session->set_userdata("tdate",$tdate);
           
        }
		
		
        if($bref!="" && $bstatus=="" && $fdate=="" && $tdate=="")
        {
            $con=array(
                'activity_booking.Reservation_id'=>$bref,
                'activity_booking.agent_id'=>$done_by
            );
        }


        else if($bref==""  && $bstatus!="" && $fdate=="" && $tdate=="" )
        {
            $con=array(
                'activity_booking.booking_status'=>$bstatus,
                'activity_booking.agent_id'=>$done_by
            );
        }
	
        else if($bref!=""  && $bstatus!="" && $fdate=="" && $tdate=="" )
        {
            $con=array(
                'activity_booking.Reservation_id'=>$bref,
                'activity_booking.booking_status'=>$bstatus,
                'activity_booking.agent_id'=>$done_by
            );
        }
        else if($bref==""  && $bstatus=="" && $fdate!="" && $tdate!="")
        {
            $con=array(
                'activity_booking.booking_date >='=>$fdate,
                'activity_booking.booking_date <='=>$tdate,
                'activity_booking.agent_id'=>$done_by
            );
        }
        else if($bref!=""  && $bstatus=="" && $fdate!="" && $tdate!="")
        {
            $con=array(
                'activity_booking.Reservation_id'=>$bref,
                'activity_booking.booking_date >='=>$fdate,
                'activity_booking.booking_date <='=>$tdate,
                'activity_booking.agent_id'=>$done_by
            );
        }

       
        else if($bref!=""  && $bstatus!="" && $fdate!="" && $tdate!="")
        {
            $con=array(
                'activity_booking.booking_status'=>$bstatus,
                'activity_booking.booking_date >='=>$fdate,
                'activity_booking.booking_date <='=>$tdate,
                'activity_booking.agent_id'=>$done_by
            );
        }
       
        $totalrows = $this->common_model->join_twotables('activity_booking',  $con,0,0); 
      
        $count=count($totalrows);
        $datas['links']=get_pagination(base_url(). "ma_activity/search_booking/", $count, $this->per_page, 3);
        $result_pagination=$this->common_model->join_twotables('activity_booking', $con, $this->per_page, $page, 'booking_id','desc');
       
        $datas['bookList']=$result_pagination;
        $this->load->view('ma_activity/ajax_bookingList', $datas);

    }
    
        function city_selection(){
            $id=$this->uri->segment(3);
                $con=array('state_id'=>$id);
                $s=array('ci_id','name');
        		$data['cit']=$this->common_model->get_all('m_city',$s, $con);
        		$this->load->view('ma_activity/cityselection',$data);
        }

 function actions_update($id, $action){
       switch($action){
            case 'accept':
                    $condi=array('booking_id'=>$id);
                    $fields=array(
                        'booking_status'=>'2');
                    $result= $this->common_model->alter('activity_booking',$condi,$fields);
                       if($result=='1'){	
                           $this->session->set_flashdata('success_msg', 'Booking Accepted Successfully');
                            redirect('ma_activity/bookings');
                           
                       }
                       else{
                        $this->session->set_flashdata('warning_msg', 'Something went wrong.');
                            redirect('ma_activity/bookings');  
                       }
                break;
            case 'cancel':
                 $condi=array('booking_id'=>$id);
                    $fields=array(
                        'booking_status'=>'3',
                        'refund_status'=>'1');
                    $result= $this->common_model->alter('activity_booking',$condi,$fields);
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
           $this->common_model->alter('activity_booking', $condi, $fields);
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
  /*------------------------POLIcies------------------------------*/
    function cancellation_policy(){
        if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
        $datas['title']=$this->title;
		$datas['page']='cancellation_policy';
		$datas['activity_id']=$sid=$this->uri->segment(3);
		
        
        if($sid=="")
		{
			$this->session->set_flashdata('error_msg', 'Please Activity Details details first');	
			redirect('/ma_activity/create','refresh'); 
		}
		else
		{
		   
            $c=array('activity_id'=>$sid);
            $s=array('cancellation_policy');
            $get_row=$this->common_model->get_row_by_id('bv_activities',$s, $c);
            $datas['row']=$get_row;
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('ma_activity/cancellation_policy',$datas);
			$this->load->view('layout/footer_view');
		}
    }

    function insurance_policy(){
        if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
        $datas['title']=$this->title;
		$datas['page']='insurance_policy';
		$datas['activity_id']=$sid=$this->uri->segment(3);
        if($sid=="")
		{
			$this->session->set_flashdata('error_msg', 'Please Activity Details details first');	
			redirect('/ma_activity/create','refresh'); 
		}
		else
		{ $c=array('activity_id'=>$sid);
            $s=array('Insurancepolicy');
            $get_row=$this->common_model->get_row_by_id('bv_activities',$s, $c);
            $datas['row']=$get_row;
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('ma_activity/insurance_policy',$datas);
			$this->load->view('layout/footer_view');
		}
    }

    function terms_conditions (){
        if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
        $datas['title']=$this->title;
        $datas['page']='terms_conditions';
		$datas['activity_id']=$sid=$this->uri->segment(3);
        if($sid=="")
		{
			$this->session->set_flashdata('error_msg', 'Please Activity Details details first');	
			redirect('/ma_activity/create','refresh'); 
		}
		else
		{
            $c=array('activity_id'=>$sid);
            $s=array('terms_conditions');
            $get_row=$this->common_model->get_row_by_id('bv_activities',$s, $c);
            $datas['row']=$get_row;
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('ma_activity/terms_conditions',$datas);
			$this->load->view('layout/footer_view');
		}
    }
    function accessibility(){
    	if(!$this->session->userdata('mazaya_in'))
    	{
    		redirect('madmin/index','refresh'); 
    	}
    	$admin=$this->session->userdata('mazaya_in');
    	$datas['adm']=$admin;
    	$datas['title']= $this->title;
    
    	$datas['page']='accessibility';
    	$datas['activity_id']=$sid=$this->uri->segment(3);
   
    	if($sid=="")
    	{
    		$this->session->set_flashdata('error_msg', 'Please Activity Details details first');	
    		redirect('/ma_activity/create','refresh'); 
    	}
    	else
    	{ 
    		
    		$c=array('activity_id'=>$sid);
    		$s=array('Accessibility');
    		$get_row=$this->common_model->get_row_by_id('bv_activities',$s, $c);
    		
    		$datas['row']=$get_row;
    		$this->load->view('layout/header_view',$datas);
    		$this->load->view('layout/sidebar_view');
    		$this->load->view('ma_activity/accessibility',$datas);
    		$this->load->view('layout/footer_view');
    	}
    }
    
    function booking_policy(){
    	if(!$this->session->userdata('mazaya_in'))
    	{
    		redirect('madmin/index','refresh'); 
    	}
    	$admin=$this->session->userdata('mazaya_in');
    	$datas['adm']=$admin;
        $datas['title']=$this->title;
    	$datas['page']='booking_policy';
    	$datas['activity_id']=$sid=$this->uri->segment(3);
    	if($sid=="")
    	{
    		$this->session->set_flashdata('error_msg', 'Please Activity Details details first');	
    		redirect('/ma_activity/create','refresh'); 
    	}
    	else
    	{ $c=array('activity_id'=>$sid);
    		$s=array('Bookingpolicy');
    		$get_row=$this->common_model->get_row_by_id('bv_activities',$s, $c);
    		$datas['row']=$get_row;
    		$this->load->view('layout/header_view',$datas);
    		$this->load->view('layout/sidebar_view');
    		$this->load->view('ma_activity/booking_policy',$datas);
    		$this->load->view('layout/footer_view');
    	}
    }
    
    function add_policies(){
        $mod=$this->input->post('mod');
        $pri_id=$this->input->post('activity_id');
        $c=array('activity_id'=>$pri_id);
        switch($mod){
           	case 'cancellation_policy':
			$this->form_validation->set_rules('cance_eng', 'Cancellation Policy English','trim|required|xss_clean');
			$this->form_validation->set_rules('cance_arab', 'Cancellation Policy in Arabic','trim|required|xss_clean');
		   
			if($this->form_validation->run() == FALSE) {
				$datas['errors']=validation_errors();
				$datas['page']='main';
				 $datas['title']=$this->title;
				$datas['activity_id']=$pri_id;
				$this->load->view('layout/header_view',$datas);
				$this->load->view('layout/sidebar_view',$datas);
				$this->load->view('ma_activity/cancellation_policy',$datas);
				$this->load->view('layout/footer_view');
			   
			}
				else { 
					$cancellation_arr= array(
						'english' => $this->input->post('cance_eng'),
						'arabic' => $this->input->post('cance_arab')
					);
					$json_cancellation=json_encode($cancellation_arr);
					$fields=array('cancellation_policy'=> $json_cancellation);

					$res = $this->common_model->alter('bv_activities',$c, $fields);
					if( $res ) {
						$this->session->set_flashdata('success_msg', 'Entries created successfully.');
						redirect('ma_activity/cancellation_policy'."/".$pri_id);
					} else {
						$this->session->set_flashdata('warning_msg', 'Something went wrong.');
						redirect('ma_activity/cancellation_policy'."/".$pri_id);
					}
		
			}//validation else
			break;
	case 'insurance_policy' :
		$this->form_validation->set_rules('insurancepolicy_eng', 'Insurance Policy in English','trim|required|xss_clean');
		$this->form_validation->set_rules('insurancepolicy_arab', 'Insurance Policy in Arabic','trim|required|xss_clean');
		if($this->form_validation->run() == FALSE) {
			$datas['errors']=validation_errors();
			$datas['page']='main';
			 $datas['title']=$this->title;
			$datas['activity_id']=$pri_id;
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
			$this->load->view('ma_activity/insurance_policy',$datas);
			$this->load->view('layout/footer_view');
		   
		}
		else { 
			
				$insurancepolicy_arr= array(
					'english' => $this->input->post('insurancepolicy_eng'),
					'arabic' => $this->input->post('insurancepolicy_arab')
				);
		
				$json_insurancepolicy=json_encode($insurancepolicy_arr);
				$fields=array( 'Insurancepolicy'=>  $json_insurancepolicy);
				$res = $this->common_model->alter('bv_activities',$c, $fields);
				if( $res ) {
					$this->session->set_flashdata('success_msg', 'Entries created successfully.');
					redirect('ma_activity/insurance_policy'."/".$pri_id);
				} else {
					$this->session->set_flashdata('warning_msg', 'Something went wrong.');
					redirect('ma_activity/insurance_policy'."/".$pri_id);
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
			$datas['activity_id']=$pri_id;
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
			$this->load->view('ma_activity/accessibility',$datas);
			$this->load->view('layout/footer_view');
		   
		}
			else { 
				$accessibility_arr= array(
					'english' => $this->input->post('accessibility_eng'),
					'arabic' => $this->input->post('accessibility_arab')
				);
		
				$json_accessibility=json_encode($accessibility_arr);
			   
			   $fields= array('Accessibility'=> $json_accessibility);
			   $res = $this->common_model->alter('bv_activities',$c, $fields);
			   if( $res ) {
				   $this->session->set_flashdata('success_msg', 'Entries created successfully.');
				   redirect('ma_activity/accessibility'."/".$pri_id);
			   } else {
				   $this->session->set_flashdata('warning_msg', 'Something went wrong.');
				   redirect('ma_activity/accessibility'."/".$pri_id);
			   }
	
		}
		break;
	case 'booking_policy' :
		$this->form_validation->set_rules('bookingpolicy_eng', 'Booking Policy in English','trim|required|xss_clean');
		$this->form_validation->set_rules('bookingpolicy_arab', 'Booking Policy in Arabic','trim|required|xss_clean');
	   
		if($this->form_validation->run() == FALSE) {
			$datas['errors']=validation_errors();
			$datas['page']='main';
			 $datas['title']=$this->title;
			$datas['activity_id']=$pri_id;
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
			$this->load->view('ma_activity/booking_policy',$datas);
			$this->load->view('layout/footer_view');
		   
		}
		else { 
			$booking_policy_arr= array(
				'english' => $this->input->post('bookingpolicy_eng'),
				'arabic' => $this->input->post('bookingpolicy_arab')
			);
	
			$json_booking_policy=json_encode($booking_policy_arr);
			$fields=array('Bookingpolicy'=> $json_booking_policy);
			$res = $this->common_model->alter('bv_activities',$c, $fields);
			if( $res ) {
				$this->session->set_flashdata('success_msg', 'Entries created successfully.');
				redirect('ma_activity/booking_policy'."/".$pri_id);
			} else {
				$this->session->set_flashdata('warning_msg', 'Something went wrong.');
				redirect('ma_activity/booking_policy'."/".$pri_id);
			}
	
		}
		break;
        case 'terms_conditions' :
            $this->form_validation->set_rules('terms_eng', 'Reservation Policy in English','trim|required|xss_clean');
            $this->form_validation->set_rules('terms_arab', 'Reservation Policy in Arabic','trim|required|xss_clean');
           
            if($this->form_validation->run() == FALSE) {
                $datas['errors']=validation_errors();
                $datas['page']='main';
                 $datas['title']=$this->title;
                $datas['activity_id']=$pri_id;
                $this->load->view('layout/header_view',$datas);
                $this->load->view('layout/sidebar_view',$datas);
                $this->load->view('ma_activity/terms_conditions',$datas);
                $this->load->view('layout/footer_view');
               
            }
            else { 
                $reservation_policy_arr= array(
                    'english' => $this->input->post('terms_eng'),
                    'arabic' => $this->input->post('terms_arab')
                );
        
                $json_reservation_policy=json_encode($reservation_policy_arr);
                $fields=array('terms_conditions'=> $json_reservation_policy);
                $res = $this->common_model->alter('bv_activities',$c, $fields);
                if( $res ) {
                    $this->session->set_flashdata('success_msg', 'Entries created successfully.');
                    redirect('ma_activity/terms_conditions'."/".$pri_id);
                } else {
                    $this->session->set_flashdata('warning_msg', 'Something went wrong.');
                    redirect('ma_activity/terms_conditions'."/".$pri_id);
                }
        
            }
            break;
        }//swtich close
       
    }


	function clear_cache()//clear session and array if it cached in browser 
    {
    $this->output->set_header("Cache-Control: no-store, no-cache, must-revalidate, no-transform, max-age=0, post-check=0, pre-check=0");
    $this->output->set_header("Pragma: no-cache");
    }
}
?>
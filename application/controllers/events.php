<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Events extends CI_Controller 
{
		public $from;
		public $head;
		public $mailConfig;
        var $per_page=10;
        var $title;
        var $allowed_types;
        var $image_path;

	public function __construct()
	{
		parent::__construct();
       
        $this->load->model('common_model','model');
        $this->load->library('form_validation');
		$this->load->model('admin_model');
       
        $this->load->helper('file_helper');
        $this->load->helper('pagination_helper');
		$this->load->helper('url');
        $language = $this->session->userdata('site_lang') ?? 'english';
        $this->lang->load('sidemenu', $language);
        $this->lang->load('common', $language);
        $this->lang->load('activity', $language);
        $this->title='Events';
        $this->allowed_types='jpg|JPG|JPEG|jpeg|gif|GIF|png|PNG';
        $this->image_path='../b2c/dev/uploads/events/';
      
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
        $condi=array('event_delete'=>'0'); 
        $select = array(
            'event_id',
            'event_name', 
            'event_image', 
           'event_location',
            'event_date',
             'event_time','event_status'
        ); 
      
        $row=$this->model->get_all_by_order('events',$select, $condi,'event_id','DESC');
        $count=count($row);
        $datas['links']=get_pagination(base_url(). "events/ajax_list/", $count, $this->per_page, 3);
         $get_pagination_result=$this->model->pagination_get_all('events', $select, $condi, $this->per_page, $page,'event_id','DESC');
      
        $datas['table_rows']=$get_pagination_result;
       
        $this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('event/index',$datas);
        $this->load->view('layout/footer_view');
    }
    
    function ajax_list(){
          $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
       if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
      
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
        $condi=array('event_delete'=>'0'); 
        $select = array(
            'event_id',
            'event_name', 
            'event_image', 
           'event_location',
            'event_date',
             'event_time','event_status'
        ); 
      
        $row=$this->model->get_all_by_order('events',$select, $condi,'event_id','DESC');
        $count=count($row);
        $datas['links']=get_pagination(base_url(). "events/ajax_list/", $count, $this->per_page, 3);
         $get_pagination_result=$this->model->pagination_get_all('events', $select, $condi, $this->per_page, $page,'event_id','DESC');
      
        $datas['table_rows']=$get_pagination_result;
       
        $this->load->view('event/ajax_list',$datas);
     
        
    }

    function create(){

        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
       
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
         $t_select = array(
          'event_type_id', 
            'event_type_name'
        ); 
       $t_condi=array();
        $datas['event_type']=$this->model->get_all_by_order('event_type',$t_select, $t_condi,'event_type_id','ASC');
        $condi=array('event_category_delete'=>0); 
        $select = array(
            'event_category_id', 
            'event_category_name'
        ); 
       
        $datas['event_category']=$this->model->get_all_by_order('event_category',$select, $condi,'event_category_id','ASC');
        $country_select=array('co_id','nicename');
       $datas['country']=$this->model->get_all('m_country',$country_select, array('status'=>'1','delete_status'=>'0'));
        $datas['title']=$this->title;
        $this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('event/add',$datas);
        $this->load->view('layout/footer_view');

    }


    function insert(){
        $this->form_validation->set_rules('name_eng', ' Name in English','trim|required|xss_clean');
        $this->form_validation->set_rules('name_arab', ' Name in Arabic','trim|required|xss_clean');
		$this->form_validation->set_rules('latti', 'Lattitude','trim|required|xss_clean');
		$this->form_validation->set_rules('longi', 'Longittude','trim|required|xss_clean');
		$this->form_validation->set_rules('location', 'Location','trim|required|xss_clean');
        $this->form_validation->set_rules('scity', 'City','trim|required|xss_clean');
		$this->form_validation->set_rules('scountry', 'Country','trim|required|xss_clean');
		$this->form_validation->set_rules('fdate', 'Start Date','trim|required|xss_clean');
        $this->form_validation->set_rules('tdate', 'End Date ','trim|required|xss_clean');
         $this->form_validation->set_rules('description_eng', ' Description in English','trim|required|xss_clean');
         $this->form_validation->set_rules('description_arab', ' Description in Arabic','trim|required|xss_clean');
          $t_select = array(
          'event_type_id', 
            'event_type_name'
        ); 
       $t_condi=array();
        $datas['event_type']=$this->model->get_all_by_order('event_type',$t_select, $t_condi,'event_type_id','ASC');
         $event_c_condi=array('event_category_delete'=>0); 
        $select = array(
            'event_category_id', 
            'event_category_name'
        ); 
       
        $datas['event_category']=$this->model->get_all_by_order('event_category',$select, $event_c_condi,'event_category_id','ASC');
        $country_select=array('co_id','nicename');
        $datas['country']=$this->model->get_all('m_country',$country_select, array('status'=>'1','delete_status'=>'0'));
        if($this->form_validation->run() == FALSE) { 
			$data['errors']=validation_errors();
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
			$this->load->view('event/add',$data);
			$this->load->view('layout/footer_view');
		}
		else { 
          

            if (!empty($_FILES['userfile']['name']) ) { 
              
                $ext=pathinfo($_FILES['userfile']['name'], PATHINFO_EXTENSION);
                $randomnumber = rand(123456,654321);
                $newfilename = $randomnumber . "." . $ext ;
                $foractual=$newfilename;
                $upload_result= handle_file_upload('userfile',$this->image_path, $this->allowed_types,'',$newfilename);
                if(empty($upload_result['upload_data']['error'])){
                    
                }
                else{ 
                         $newfilename = $newfilename;
                     }
            
            }
            else{
               $newfilename = "default.jpg";
            }
           
             //=============================================
          
          $date1=$this->input->post('fdate');
			$date2=$this->input->post('tdate');
			
		
			
            $location=$this->input->post('location');
          

            $tittle1=$this->input->post('name_eng');
            $tittle2=$this->input->post('name_arab');
            
            $titleData[]     =   array(
                'english'    => $tittle1,
                'arabic'    => $tittle2
            );
           $name_json    =   json_encode($titleData); 
           
             $t1=$this->input->post('latti');
            $t2=$this->input->post('longi');
            
         

           $discription1=$this->input->post('description_eng');
           $discription2=$this->input->post('description_arab');
           

                $discriptionData[]     =   array(
                    'english'    => $discription1,
                    'arabic'    => $discription2
                );
            $desc_json    =   json_encode($discriptionData);
          
                if($this->input->post('day_type')=='weekend'){
                    $weekend=1;
                }
                else{
                    $weekend=0;
                }
              
                $selected_categories = $this->input->post('type');
               if (!empty($selected_categories)) {
                    if (is_array($selected_categories)) {
                        $categories_string = implode(", ", $selected_categories);
                    } else {
                        $categories_string = $selected_categories;
                    }
                } else {
                    $categories_string = 0;
                }
                  
            $fields=array(
                'event_name'=>$name_json,
                'event_description'=>$desc_json,
                'event_location'=>$location,
                'event_location_lattitude'=>$t1,
                   'event_location_longittude'=>$t2,
                   'event_country'=>$this->input->post('scountry'),
                   'event_city'=>$this->input->post('scity'),
                'event_date'=>$date1,//start
                 'event_enddate'=>$date2,
                'event_image'=>$newfilename,
                
               'event_weekend'=>$weekend,
              'eventlink'=>$this->input->post('weblink'),
                'event_time'=>$this->input->post('time'),
                 'event_type'=>$categories_string,
                'event_category_id'=>$this->input->post('category'),
                'event_created_at'=>date('Y-m-d h:i:s')
            );  
          
            
           $id= $this->model->insert_data('events', $fields);
            if( $id ) {;
				$this->session->set_flashdata('success_msg', 'Entries created successfully.');
				redirect('events/edit'."/".$id);
			} else {
				$this->session->set_flashdata('warning_msg', 'Something went wrong.');
				redirect('events/create');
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
         $t_select = array(
          'event_type_id', 
            'event_type_name'
        ); 
       $t_condi=array();
        $datas['event_type']=$this->model->get_all_by_order('event_type',$t_select, $t_condi,'event_type_id','ASC');
      
        $event_c_condi=array('event_category_delete'=>0); 
        $event_c_select = array(
            'event_category_id', 
            'event_category_name'
        ); 
       
        $datas['event_category']=$this->model->get_all_by_order('event_category',$event_c_select, $event_c_condi,'event_category_id','ASC');
        $condi=array('event_id'=>$id); 
        $select = array(
            'event_id',
            'event_name',
             'event_description',
            'event_image', 
           
            'event_category_id',
            'event_type',
           'event_location',
           'event_country',
           'event_city',
           'event_location_lattitude',
           'event_location_longittude',
            'event_date',
            'event_weekend',
            'event_enddate',
             'event_time',
             'event_status',
             'eventlink'
        ); 
       $datas['pri_id']=$id;
       $country_select=array('co_id','nicename');
       $datas['country']=$this->model->get_all('m_country',$country_select, array('status'=>'1','delete_status'=>'0'));
      
       $row=$this->model->get_row_by_id('events',$select, $condi);
        $datas['oldfile']=$row->event_image;
       
        $city_select=array('ci_id','name');
       $city_condi=array('status'=>'1','delete'=>'0' ,'country_id'=>$row->event_country);
       $datas['cit']=$this->model->get_all('m_city',$city_select, $city_condi); 
      
        $datas['row']=$row;
        $this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('event/edit',$datas);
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
       
        $t_select = array(
            'event_type_id', 
              'event_type_name'
          ); 
         $t_condi=array();
          $datas['event_type']=$this->model->get_all_by_order('event_type',$t_select, $t_condi,'event_type_id','ASC');
        
          $event_c_condi=array('event_category_delete'=>0); 
          $event_c_select = array(
              'event_category_id', 
              'event_category_name'
          ); 
         
          $datas['event_category']=$this->model->get_all_by_order('event_category',$event_c_select, $event_c_condi,'event_category_id','ASC');
        $id=$this->input->post('pri_id');
         $condi=array('event_id'=>$id); 
         $select = array(
            'event_id',
            'event_name',
             'event_description',
            'event_image',
           
             'event_category_id',
             'event_type',
           'event_location',
           'event_country',
           'event_city',
           'event_location_lattitude',
           'event_location_longittude',
            'event_date',
            'event_weekend',
            'event_enddate',
             'event_time',
             'event_status',
             'eventlink'
        );  
       
        $row=$this->model->get_row_by_id('events',$select, $condi); 
       
        $datas['row']=$row;
        $country_select=array('co_id','nicename');
        $country_condi=array('status'=>'1','delete_status'=>'0');
        $datas['country']=$this->model->get_all('m_country',$country_select, $country_condi);
        $city_select=array('ci_id','name');
       $city_condi=array('status'=>'1','delete'=>'0' ,'country_id'=>$row->event_country);
       $datas['cit']=$this->model->get_all('m_city',$city_select, $city_condi); 
        $oldfile=$row->event_image;
        $this->form_validation->set_rules('name_eng', ' Name in English','trim|required|xss_clean');
        $this->form_validation->set_rules('name_arab', ' Name in Arabic','trim|required|xss_clean');
        
		$this->form_validation->set_rules('fdate', 'Start Date','trim|required|xss_clean');
        $this->form_validation->set_rules('tdate', 'End Date ','trim|required|xss_clean');
		$this->form_validation->set_rules('location', 'Location','trim|required|xss_clean');
		$this->form_validation->set_rules('latti', 'Lattitude','trim|required|xss_clean');
		$this->form_validation->set_rules('longi', 'Longittude','trim|required|xss_clean');
        $this->form_validation->set_rules('scity', 'City','trim|required|xss_clean');
		$this->form_validation->set_rules('scountry', 'Country','trim|required|xss_clean');
         $this->form_validation->set_rules('description_eng', ' Description in English','trim|required|xss_clean');
         $this->form_validation->set_rules('description_arab', ' Description in Arabic','trim|required|xss_clean');
       
         if($this->form_validation->run() == FALSE) { 
            $datas['oldfile']=$oldfile;
            $datas['pri_id']=$id;
            $datas['errors']=validation_errors();
            $this->load->view('layout/header_view',$datas);
            $this->load->view('layout/sidebar_view',$datas);
            $this->load->view('event/edit',$datas);
            $this->load->view('layout/footer_view');
        }
        else { 
            if (!empty($_FILES['userfile']['name']) ) { 
                $allowed_types='jpg|JPG|JPEG|jpeg|gif|GIF|png|PNG';
                $ext=pathinfo($_FILES['userfile']['name'], PATHINFO_EXTENSION);
                $randomnumber = rand(123456,654321);
                $newfilename = $randomnumber . "." . $ext ;
                $foractual=$newfilename;
                $upload_result= handle_file_upload('userfile','../b2c/dev/uploads/events/', $allowed_types,'',$newfilename);
              
                if(empty($upload_result['upload_data']['error'])){
                    if (file_exists('../b2c/dev/uploads/events/'.$oldfile)) {
                    $delete_res=$this->delete_image('../b2c/dev/uploads/events/'.$oldfile);
                     }
                   
                }
                else{ 
                         $newfilename = $newfilename;
                     }
            
            }
            else{
               $newfilename = $oldfile;
            }
          
//----------------------------------------------------------------
      
             $t1=$this->input->post('latti');
            $t2=$this->input->post('longi');
            
        
           
            $location=$this->input->post('location');
          

            $tittle1=$this->input->post('name_eng');
            $tittle2=$this->input->post('name_arab');
            
            $titleData[]     =   array(
                'english'    => $tittle1,
                'arabic'    => $tittle2
            );
           $name_json    =   json_encode($titleData); 

           $discription1=$this->input->post('description_eng');
           $discription2=$this->input->post('description_arab');
           

                $discriptionData[]     =   array(
                    'english'    => $discription1,
                    'arabic'    => $discription2
                );
            $desc_json    =   json_encode($discriptionData);
           
            if($this->input->post('day_type')=='weekend'){
                $weekend=1;
            }
            else{
                $weekend=0;
            }
             $selected_categories = $this->input->post('type');
               if (!empty($selected_categories)) {
                    if (is_array($selected_categories)) {
                        $categories_string = implode(", ", $selected_categories);
                    } else {
                        $categories_string = $selected_categories;
                    }
                } else {
                    $categories_string = 0;
                }
                 $date1=$this->input->post('fdate');
			$date2=$this->input->post('tdate');
                  
            $fields=array(
                'event_name'=>$name_json,
                'event_description'=>$desc_json,
                'event_location'=>$location,
                  'event_location_lattitude'=>$t1,
                   'event_location_longittude'=>$t2,
                   'event_country'=>$this->input->post('scountry'),
                   'event_city'=>$this->input->post('scity'),
                'event_date'=>$date1,
                'event_enddate'=>$date2,
                'event_image'=>$newfilename,
               
               'event_weekend'=>$weekend,
                'event_time'=>$this->input->post('time'),
                'event_type'=>$categories_string,
                 'eventlink'=>$this->input->post('weblink'),
                'event_category_id'=>$this->input->post('category'),
                'event_updated_at'=>date('Y-m-d h:i:s')
            );  
           $result=$this->model->alter('events', $condi, $fields);
            if( $result ) {
                $this->session->set_flashdata('success_msg', 'Entries updated successfully.');
                redirect('events/edit'."/".$id);
            } else {
                $this->session->set_flashdata('warning_msg', 'Something went wrong.');
                redirect('events/edit'."/".$id);
            }
    
        }
    
        
    }
    
    function status($id, $status){
        $condi=array('event_id'=>$id);
       
        if($status=='0'){
            $field=array('event_status'=>1);	
        }
        else{
            $field=array('event_status'=>0);		
           
        }
      
        $this->model->alter('events',$condi ,$field);		
        redirect('events');
        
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
                'event_id',
            'event_name', 
            'event_image', 
           'event_location',
            'event_date',
             'event_time','event_status'
         
        ); 
        if($name!="" )
        {
             $con=array('event_delete'=>'0',
          'event_name LIKE' => '%' . $name . '%'
    
          );
        }
        else{
             $con=array('event_delete'=>'0'
          );
          
        }
       
         $list=$this->model->get_all('events', $select2, $con);
        $count=count($list);
        $datas['links']=get_pagination(base_url(). "events/search_list/", $count, $this->per_page, 3);
         $get_pagination_result=$this->model->pagination_get_all('events', $select2, $con, $this->per_page, $page,'event_id','DESC');
    
        $datas['table_rows']=$get_pagination_result;
        $this->load->view('event/ajax_list', $datas);
        
    
     }

    
      function drop($id='')
    {
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
		
		$data=array('event_delete'=>1);	
        $condi=array('event_id'=>$id);
		$result=$this->model->alter('events',$condi,$data);
		if($result) {
			$this->session->set_flashdata('success_msg', 'Deleted Successfully');
			redirect('events');
		}else {
			$this->session->set_flashdata('warning_msg', 'Something went wrong.');
			redirect('events');
		}
	}

    function delete_image($path){
        if (file_exists($path)) {								
            $result=unlink($path);
            return $result;
         }
         return 0;
    }

    function selection(){
        $id=$this->input->post('by_id');
        $con=array('country_id'=>$id);
        $data['cit']=$this->model->get_all_by_order('m_city',array('ci_id','name'),$con,'ci_id','ASC');
        $this->load->view('event/cityselection',$data);
    }

   

     

}
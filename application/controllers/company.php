<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');



class company extends CI_Controller 

{

		public $from;

		public $head;

		public $mailConfig;

        var $per_page;

          var $extarray;



	public function __construct()

	{

		parent::__construct();

       

        $this->load->model('common_model', 'model');

        $this->load->library('form_validation');

		$this->load->model('admin_model');

        $this->load->helper('pagination_helper');

        $this->load->helper('file_helper');

		$this->load->helper('url');

        $language = $this->session->userdata('site_lang') ?? 'english';

        $this->lang->load('sidemenu', $language);

        $this->lang->load('common', $language);

        $this->lang->load('activity', $language);

        $this->extarray = 'jpg|JPG|JPEG|jpeg|gif|GIF|png|PNG';
        $this->per_page=3;

      

    }



    function index(){ 

        if(!$this->session->userdata('mazaya_in'))

        {

            redirect('madmin/index','refresh');

        }

        $admin=$this->session->userdata('mazaya_in');

        $datas['adm']=$admin;

          $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;

		$datas['title']='Company';

		$condi = array('delete' => 0); 

            $select = array(

                'comp_id', 

                'comp_name', 

               'comp_postcode',

                'comp_add', 

                'status', 'comp_phone1',

                'created_date'

            ); 



        $row =$this->model->get_all_by_order('bv_company', $select , $condi, 'comp_id', 'desc');

        $count=count($row);

        $datas['links']=get_pagination(base_url(). "company/ajax_list/", $count, $this->per_page, 3);

        $get_pagination_result=$this->model->pagination_get_all('bv_company', $select, $condi, $this->per_page, $page,'comp_id','DESC');

   

        $datas['table_rows']=$get_pagination_result;  

		$this->load->view('layout/header_view',$datas);

        $this->load->view('layout/sidebar_view',$datas);

        $this->load->view('company/index',$datas);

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

		$datas['title']='Company';

		$condi = array('delete' => 0); 

            $select = array(

                'comp_id', 

                'comp_name', 

               'comp_postcode',

                'comp_add', 

                'status', 'comp_phone1',

                'created_date'

            ); 



        $row =$this->model->get_all_by_order('bv_company', $select , $condi, 'comp_id', 'desc');

        $count=count($row);

        $datas['links']=get_pagination(base_url(). "company/ajax_list/", $count, $this->per_page, 3);

        $get_pagination_result=$this->model->pagination_get_all('bv_company', $select, $condi, $this->per_page, $page,'comp_id','DESC');

        $datas['table_rows']= $get_pagination_result;   

        $this->load->view('company/ajax_list',$datas);

    }

    

    function add(){

        if(!$this->session->userdata('mazaya_in'))

        {

            redirect('madmin/index','refresh');

        }

        $admin=$this->session->userdata('mazaya_in');

        $datas['adm']=$admin;

        $datas['allowed_types']=$this->extarray;

		$datas['title']='Company';

        $country_select=array('co_id','nicename'); 

        $country_condi= array('delete_status'=>'0','status'=>'1');

        $datas['country']=$this->model->get_all('m_country',$country_select, $country_condi);

       

        

		$this->load->view('layout/header_view',$datas);

        $this->load->view('layout/sidebar_view',$datas);

        $this->load->view('company/create',$datas);

        $this->load->view('layout/footer_view');

    }



    function insert(){

        $this->form_validation->set_rules('comp_name', 'Company Name','trim|required|xss_clean');

        $this->form_validation->set_rules('comp_add', 'Company Address','trim|required|xss_clean');

        $this->form_validation->set_rules('scountry', 'Select Country','trim|required|xss_clean');

        $this->form_validation->set_rules('sstate', 'State','trim|required|xss_clean');

        $this->form_validation->set_rules('scity', 'Select city','trim|required|xss_clean');

        $this->form_validation->set_rules('comp_postcode', 'Post code','trim|required|xss_clean');

        $this->form_validation->set_rules('comp_phone1', 'Phone number','trim|required|numeric|xss_clean');

        $this->form_validation->set_rules('comp_phone2', 'Second Phone Number','trim|required|numeric|xss_clean');

        $this->form_validation->set_rules('comp_fax', 'Fax','trim|required|numeric|xss_clean');

        $this->form_validation->set_rules('discount', 'Discount','trim|required|xss_clean');

        $country_select=array('co_id','nicename'); 

        $country_condi= array('delete_status'=>'0','status'=>'1');



        $datas['country']=$this->model->get_all('m_country',$country_select, $country_condi);

        if($this->form_validation->run() == FALSE) { 

			$data['errors']=validation_errors();

			$this->load->view('layout/header_view',$datas);

			$this->load->view('layout/sidebar_view',$datas);

			$this->load->view('company/create',$data);

			$this->load->view('layout/footer_view');

		}

		else { 

		      if (!empty($_FILES['userfile_logo']['name']) ) {    

                    $path = '../b2c/dev/uploads/company/';
                    $newfilename = rand(1000, 9999) . "_" . str_replace(' ', '_', trim($_FILES['userfile_logo']['name']));
            

                    $upload_result = handle_file_upload('userfile_logo', $path, $this->extarray, '', $newfilename);

                 

                    if(empty($upload_result['upload_data']['error'])){

                        

                    }

                    else{ 

                            $newfilename = $old_image;

                    }

                

                }

                else{

                       $newfilename='NULL';

                }



            $fields=array(

                'comp_name'=>$this->input->post('comp_name'),

                'comp_add'=>$this->input->post('comp_add'),

                'country_id'=>$this->input->post('scountry'),

                'city_id'=>$this->input->post('scity'),

                'comp_postcode'=>$this->input->post('comp_postcode'),

                'comp_phone1'=>$this->input->post('comp_phone1'),

                'comp_phone2'=>$this->input->post('comp_phone2'),

                'comp_fax'=>$this->input->post('comp_fax'),

                'discount'=>$this->input->post('discount'),

                 'comp_logo'=>$newfilename,

                'created_date'=>date('Y-m-d h:i:s')

                

            );

           $pri_id= $this->model->insert_data('bv_company', $fields);

           if( $pri_id ) {

                $this->session->set_flashdata('success_msg', 'Entries created successfully.');

                redirect('company/edit'."/".$pri_id);

            } else {

                $this->session->set_flashdata('warning_msg', 'Something went wrong.');

                redirect('company/add');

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
        $country_select=array('co_id','nicename'); 

        $country_condi= array('delete_status'=>'0');

        $datas['country']=$this->model->get_all('m_country',$country_select, $country_condi);

        $condi=array('comp_id'=>$id); 

        $select = array(

            'comp_id', 

            'comp_name', 

           'comp_postcode',

            'comp_add', 'country_id','city_id',

            'status', 'comp_phone1','comp_phone2','comp_fax',

            'created_date','discount','comp_logo'

        ); 

       

        $row=$this->model->get_row_by_id('bv_company',$select, $condi);

       

        $state_select=array('id','name'); 

        $state_condi= array('delete'=>'0', 'country_id'=>$row->country_id);

        $datas['state']=$this->model->get_all('m_state',$state_select, $state_condi);



        $city_condi=array('ci_id'=>$row->city_id);

        $city_row=$this->model->get_row_by_id('m_city',array('state_id'), $city_condi);



        $city_select=array('ci_id','name'); 

        $city_co= array('delete'=>'0','state_id'=>$city_row->state_id);

        $datas['city']=$this->model->get_all('m_city',$city_select, $city_co);

      

        

        $datas['selected_country']=$row->country_id;

        $datas['selected_state']=$city_row->state_id;

        $datas['selected_city']=$row->city_id;

        $datas['row']=$row;

        $this->load->view('layout/header_view',$datas);

			$this->load->view('layout/sidebar_view',$datas);

			$this->load->view('company/edit',$data);

			$this->load->view('layout/footer_view');



    }



    function update(){

        $pri_id=$this->input->post('pri_id');

         $condi=array('comp_id'=>$pri_id); 

        $select = array(

            'comp_id', 

            'comp_name', 

           'comp_postcode','comp_logo',

            'comp_add', 'country_id','city_id',

            'status', 'comp_phone1','comp_phone2','comp_fax',

            'created_date','discount','comp_logo'

        ); 

       

        $row=$this->model->get_row_by_id('bv_company',$select, $condi);

        $datas['row']=$row;

         $old_image=$row->comp_logo;

        $this->form_validation->set_rules('comp_name', 'Company Name','trim|required|xss_clean');

        $this->form_validation->set_rules('comp_add', 'Company Address','trim|required|xss_clean');

        $this->form_validation->set_rules('scountry', 'Select Country','trim|required|xss_clean');

        $this->form_validation->set_rules('sstate', 'State','trim|required|xss_clean');

        $this->form_validation->set_rules('scity', 'Select city','trim|required|xss_clean');

        $this->form_validation->set_rules('comp_postcode', 'Post code','trim|required|xss_clean');

        $this->form_validation->set_rules('comp_phone1', 'Phone number','trim|required|numeric|xss_clean');

        $this->form_validation->set_rules('comp_phone2', 'Second Phone Number','trim|required|numeric|xss_clean');

        $this->form_validation->set_rules('comp_fax', 'Fax','trim|required|numeric|xss_clean');

        $this->form_validation->set_rules('discount', 'Discount','trim|required|xss_clean');

        $country_select=array('co_id','nicename'); 

        $country_condi= array('delete_status'=>'0','status'=>'1');



        $datas['country']=$this->model->get_all('m_country',$country_select, $country_condi);

        if($this->form_validation->run() == FALSE) { 

			$data['errors']=validation_errors();

			$this->load->view('layout/header_view',$datas);

			$this->load->view('layout/sidebar_view',$datas);

			$this->load->view('company/edit',$data);

			$this->load->view('layout/footer_view');

		}

		else { 

		     if (!empty($_FILES['userfile_logo']['name']) ) {    

                    $path = '../b2c/dev/uploads/company/';
                    $newfilename = rand(1000, 9999) . "_" . str_replace(' ', '_', trim($_FILES['userfile_logo']['name']));

                    $upload_result = handle_file_upload('userfile_logo', $path, $this->extarray, '', $newfilename);

              
                    if(empty($upload_result['upload_data']['error'])){
                            delete_file($path, $old_image);
                    }

                    else{ 

                            $newfilename = $old_image;

                    }

                

                }

                else{

                       $newfilename=$old_image;

                }



            $fields=array(

                'comp_name'=>$this->input->post('comp_name'),

                'comp_add'=>$this->input->post('comp_add'),

                'country_id'=>$this->input->post('scountry'),

                'city_id'=>$this->input->post('scity'),

                'comp_postcode'=>$this->input->post('comp_postcode'),

                'comp_phone1'=>$this->input->post('comp_phone1'),

                'comp_phone2'=>$this->input->post('comp_phone2'),

                'comp_fax'=>$this->input->post('comp_fax'),

                'discount'=>$this->input->post('discount'),

                 'comp_logo'=>$newfilename,

                'created_date'=>date('Y-m-d h:i:s')

                

            );

            $co=array('comp_id'=>$pri_id);

           $this->model->alter('bv_company', $co,  $fields);

           if( $pri_id ) {

                $this->session->set_flashdata('success_msg', 'Entries Updated successfully.');

                redirect('company/edit'."/".$pri_id);

            } else {

                $this->session->set_flashdata('warning_msg', 'Something went wrong.');

                redirect('company/edit'."/".$pri_id);

            }

        }

       

    }



    function status($id, $status){ 

        $condi=array('comp_id'=>$id);

        if($status=='0'){

            $field=array('status'=>1);	

        }

        else{

            $field=array('status'=>0);		

           

        }

        

       $res= $this->model->alter('bv_company',$condi ,$field);

       if($res){

        $this->session->set_flashdata('success_msg', 'Status Updated successfully.');		

        redirect('company');

       }

       else{

        $this->session->set_flashdata('warning_msg', 'Something went wrong.');	

        redirect('company');

       }

       

        

    }



    function drop($id){

        $fields=array('delete'=>1);		

        $c=array('comp_id'=>$id);

		$result=$this->model->alter('bv_company',$c,$fields);

		if($result) {

			$this->session->set_flashdata('success_msg', 'Deleted Successfully');

			redirect('company');

		}else {

			$this->session->set_flashdata('warning_msg', 'Something went wrong.');

			redirect('company');

		}

    }



    function search_list(){ 

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;

        if($_POST)

        {

            $name=$this->input->post('company_name');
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

             'comp_name LIKE' => '%' . $name . '%',

              'delete'=>'0'

            );

        }

        else if($name==""   && $fdate=="" && $tdate=="" )

        {

            $con=array(

             'delete'=>'0'

            );

        }

	

      

        else if($name==""  && $fdate!="" && $tdate!="")

        {

            $con=array(

                'created_date  >='=>$fdate,

                'created_date  <='=>$tdate,

                 'delete'=>'0'

            );

        }

        else if($name!=""   && $fdate!="" && $tdate!="")

        {

            $con=array(

               'comp_name LIKE' => '%' . $name . '%',

                'created_date  >='=>$fdate,

                'created_date  <='=>$tdate,

                 'delete'=>'0'

            );

        }

       

        $select_id=array('comp_id');

        $list =$this->model->get_all("bv_company",$select_id, $con);

        $count=count($list);

       

        $datas['links']=get_pagination(base_url(). "company/search_list/", $count, $this->per_page, 3);

       

        $select = array(

            'comp_id', 

            'comp_name', 

           'comp_postcode',

            'comp_add', 

            'status', 'comp_phone1'

        ); 

       

        $get_pagination_result=$this->model->pagination_get_all('bv_company', $select , $con, $this->per_page, $page,'comp_id','DESC');

        $datas['table_rows']=$get_pagination_result;

        $this->load->view('company/ajax_list', $datas);

    }
    /*----------------------employees---------------------------*/
    
    function list_employees(){ 

        if(!$this->session->userdata('mazaya_in'))

        {

            redirect('madmin/index','refresh');

        }

        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;

          $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;

		$datas['title']='Company';
        $select2=array('comp_id', 'comp_name');
            $condi2=array('status'=>'1','delete'=>0);
            $datas['company_rows']=$this->model->get_all_by_order('bv_company', $select2,$condi2,'comp_id','ASC'); 
		$condi = array('delete' => 0); 

            $select = array(
            'comp_employee_id',
               'comp_employee_firstname', 
                'comp_employee_lastname',
                'comp_employee_identity',
                'comp_employee_email',
                'comp_employee_phone',
                'comp_employee_address',
                'comp_employee_pincode',
                'comp_company_id',
                'status'

            ); 



        $row =$this->model->get_all_by_order('company_employees', array('comp_employee_id') , $condi, 'comp_employee_id', 'desc');
        $count=count($row);

        $datas['links']=get_pagination(base_url(). "company/ajax_employee_list/", $count, $this->per_page, 3);

        $get_pagination_result=$this->model->pagination_get_all('company_employees', $select, $condi, $this->per_page, $page,'comp_employee_id','DESC');

   

        $datas['table_rows']=$get_pagination_result;  

		$this->load->view('layout/header_view',$datas);

        $this->load->view('layout/sidebar_view',$datas);

        $this->load->view('company/list_employees',$datas);

        $this->load->view('layout/footer_view');

    }
    
    function ajax_employee_list(){
         $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;

		$datas['title']='Company';
        $select2=array('comp_id', 'comp_name');
            $condi2=array('status'=>'1','delete'=>0);
            $datas['company_rows']=$this->model->get_all_by_order('bv_company', $select2,$condi2,'comp_id','ASC'); 
		$condi = array('delete' => 0); 

            $select = array(
            'comp_employee_id',
               'comp_employee_firstname', 
                'comp_employee_lastname',
                'comp_employee_identity',
                'comp_employee_email',
                'comp_employee_phone',
                'comp_employee_address',
                'comp_employee_pincode',
                'comp_company_id',
                'status'

            ); 



        $row =$this->model->get_all_by_order('company_employees', array('comp_employee_id') , $condi, 'comp_employee_id', 'desc');
        $count=count($row);

        $datas['links']=get_pagination(base_url(). "company/ajax_employee_list/", $count, $this->per_page, 3);

        $get_pagination_result=$this->model->pagination_get_all('company_employees', $select, $condi, $this->per_page, $page,'comp_employee_id','DESC');

   

        $datas['table_rows']=$get_pagination_result; 
        $this->load->view('company/ajax_employee_list', $datas);
        
    }
    
    function create_employees(){
        
        $select=array('comp_id', 'comp_name');
        $condi=array('status'=>'1','delete'=>0);
        
          $datas['company_rows']=$this->model->get_all_by_order('bv_company', $select,$condi,'comp_id','ASC'); 

		$this->load->view('layout/header_view',$datas);

        $this->load->view('layout/sidebar_view',$datas);

        $this->load->view('company/create_employee',$datas);

        $this->load->view('layout/footer_view');
        
    }

    function insert_employees(){
     
            $this->form_validation->set_rules('company', 'Rating','trim|required|xss_clean');
            $this->form_validation->set_rules('employee_firstname', 'First name','trim|required|xss_clean');
            $this->form_validation->set_rules('employee_lastname', 'Last name','trim|required|xss_clean');
            $this->form_validation->set_rules('employee_phone', 'Phone','trim|required|numeric|xss_clean');
            $this->form_validation->set_rules('employee_email', 'Email','trim|required|xss_clean');
            $this->form_validation->set_rules('employee_identity', 'Employee Identification','trim|required|xss_clean');
            $this->form_validation->set_rules('employee_address', 'Address','trim|required|xss_clean');
            $this->form_validation->set_rules('employee_pincode', 'Pincode','trim|required|xss_clean');
            
            if($this->form_validation->run() == FALSE) {print_r(validation_errors());exit;
                $datas['errors']=validation_errors();
               
                 $datas['title']=$this->title;
              
                $this->load->view('layout/header_view',$datas);
                $this->load->view('layout/sidebar_view',$datas);
                $this->load->view('company/create_employee',$datas);
                $this->load->view('layout/footer_view');
               
            }
            else { 

                $fields=array(
                  
                    'comp_company_id'=>$this->input->post('company'),
                    'comp_employee_firstname'=>$this->input->post('employee_firstname'),
                    'comp_employee_lastname'=>$this->input->post('employee_lastname'),
                    'comp_employee_identity'=>$this->input->post('employee_identity'),
                    'comp_employee_email'=>$this->input->post('employee_email'),
                    'comp_employee_pincode'=>$this->input->post('employee_pincode'),
                    'comp_employee_phone'=>$this->input->post('employee_phone'),
                    'comp_employee_address'=> $this->input->post('employee_address'),
                    'created_at'=>date('Y-m-d h:i:s')
                );  
              
                
               $id= $this->model->insert_data('company_employees', $fields);
                if( $id ) {;
                    $this->session->set_flashdata('success_msg', 'Entries created successfully.');
                    redirect('company/edit_employees'."/".$id);
                } else {
                    $this->session->set_flashdata('warning_msg', 'Something went wrong.');
                    redirect('company/create_employee');
                }
            }
        }
        
        
         function edit_employees($id){
            $select2=array('comp_id', 'comp_name');
            $condi2=array('status'=>'1','delete'=>0);
            $datas['company_rows']=$this->model->get_all_by_order('bv_company', $select2,$condi2,'comp_id','ASC'); 
            
             $select=array(
                 'comp_employee_id',
                 'comp_employee_firstname', 
                'comp_employee_lastname',
                'comp_employee_identity',
                'comp_employee_email',
                'comp_employee_phone',
                'comp_employee_address',
                'comp_employee_pincode',
                'comp_company_id');
                $condi=array('comp_employee_id'=> $id);
            $datas['table_row']=$this->model->get_row_by_id('company_employees', $select,$condi);
            
    		$this->load->view('layout/header_view',$datas);
    
            $this->load->view('layout/sidebar_view',$datas);
    
            $this->load->view('company/edit_employee',$datas);
    
            $this->load->view('layout/footer_view');
        
    }
    
    
    function update_employees(){
        $id=$this->input->post('pri_id');
         $select2=array('comp_id', 'comp_name');
            $condi2=array('status'=>'1','delete'=>0);
            $datas['company_rows']=$this->model->get_all_by_order('bv_company', $select2,$condi2,'comp_id','ASC'); 
            
             $select=array(
                 'comp_employee_firstname', 
                'comp_employee_lastname',
                'comp_employee_identity',
                'comp_employee_email',
                'comp_employee_phone',
                'comp_employee_address',
                'comp_employee_pincode',
                'comp_company_id');
                $condi=array('comp_employee_id'=> $id);
            $datas['table_row']=$this->model->get_all_by_order('company_employees', $select,$condi,'comp_employee_id','ASC');
     
            $this->form_validation->set_rules('company', 'Rating','trim|required|xss_clean');
            $this->form_validation->set_rules('employee_firstname', 'First name','trim|required|xss_clean');
            $this->form_validation->set_rules('employee_lastname', 'Last name','trim|required|xss_clean');
            $this->form_validation->set_rules('employee_phone', 'Phone','trim|required|numeric|xss_clean');
            $this->form_validation->set_rules('employee_email', 'Email','trim|required|xss_clean');
            $this->form_validation->set_rules('employee_identity', 'Employee Identification','trim|required|xss_clean');
            $this->form_validation->set_rules('employee_address', 'Address','trim|required|xss_clean');
            $this->form_validation->set_rules('employee_pincode', 'Pincode','trim|required|xss_clean');
            
            if($this->form_validation->run() == FALSE) {
                $datas['errors']=validation_errors();
                 $datas['title']=$this->title;
                
                $this->load->view('layout/header_view',$datas);
                $this->load->view('layout/sidebar_view',$datas);
                $this->load->view('company/edit_employee',$datas);
                $this->load->view('layout/footer_view');
               
            }
            else { 

                $fields=array(
                  
                    'comp_company_id'=>$this->input->post('company'),
                    'comp_employee_firstname'=>$this->input->post('employee_firstname'),
                    'comp_employee_lastname'=>$this->input->post('employee_lastname'),
                    'comp_employee_identity'=>$this->input->post('employee_identity'),
                    'comp_employee_email'=>$this->input->post('employee_email'),
                    'comp_employee_pincode'=>$this->input->post('employee_pincode'),
                    'comp_employee_phone'=>$this->input->post('employee_phone'),
                    'comp_employee_address'=> $this->input->post('employee_address'),
                    'updated_at'=>date('Y-m-d h:i:s')
                );  
              
               
               $res= $this->model->alter('company_employees', $condi, $fields);
                if( $res ) {;
                    $this->session->set_flashdata('success_msg', 'Entries created successfully.');
                    redirect('company/edit_employees'."/".$id);
                } else {
                    $this->session->set_flashdata('warning_msg', 'Something went wrong.');
                    redirect('company/edit_employees'."/".$id);
                }
            }
        }
        
        function employee_status($id, $status){ 

        $condi=array('comp_employee_id'=>$id);

        if($status=='0'){

            $field=array('status'=>1);	
        }

        else{

            $field=array('status'=>0);		
        }


       $res= $this->model->alter('company_employees',$condi ,$field);

       if($res){

        $this->session->set_flashdata('success_msg', 'Status Updated successfully.');		

       	redirect('company/list_employees');

       }

       else{

        $this->session->set_flashdata('warning_msg', 'Something went wrong.');	

        	redirect('company/list_employees');

       }


    }


    function drop_employees($id){

        $fields=array('delete'=>1);		

        $c=array('comp_employee_id'=>$id);

		$result=$this->model->alter('company_employees',$c,$fields);

		if($result) {

			$this->session->set_flashdata('success_msg', 'Deleted Successfully');

			redirect('company/list_employees');

		}else {

			$this->session->set_flashdata('warning_msg', 'Something went wrong.');

			redirect('company/list_employees');

		}

    }

         function employee_search_list(){ 

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;

        if($_POST)

        {

            $name=$this->input->post('company_name');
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

             'comp_company_id' =>  $name,

              'delete'=>'0'

            );

        }

        else if($name==""   && $fdate=="" && $tdate=="" )

        {

            $con=array(

             'delete'=>'0'

            );

        }

	

      

        else if($name==""  && $fdate!="" && $tdate!="")

        {

            $con=array(

                'created_at  >='=>$fdate,

                'created_at  <='=>$tdate,

                 'delete'=>'0'

            );

        }

        else if($name!=""   && $fdate!="" && $tdate!="")

        {

            $con=array(

               'comp_company_id' =>  $name,

                'created_at  >='=>$fdate,

                'created_at  <='=>$tdate,

                 'delete'=>'0'

            );

        }


        $select_id=array('comp_employee_id');

        $list =$this->model->get_all("company_employees",$select_id, $con);

        $count=count($list);

        $datas['links']=get_pagination(base_url(). "company/employee_search_list/", $count, $this->per_page, 3);
        
        $select = array(

                'comp_employee_id',
               'comp_employee_firstname', 
                'comp_employee_lastname',
                'comp_employee_identity',
                'comp_employee_email',
                'comp_employee_phone',
                'comp_employee_address',
                'comp_employee_pincode',
                'comp_company_id',
                'status'
        ); 

      

        $get_pagination_result=$this->model->pagination_get_all('company_employees', $select , $con, $this->per_page, $page,'comp_employee_id','DESC');
 
        $datas['table_rows']=$get_pagination_result;

        $this->load->view('company/ajax_employee_list', $datas);

    }
/****************--------------------end employees section-------------------------------*/
    function selection(){

        $id=$this->input->post('by_id');

        $mod=$this->input->post('mod');

       

        if($mod=='stateselection'){

            $con=array('country_id'=>$id);

            $data['sta']=$this->model->get_all_by_order('m_state', array('id','name'), $con,'id','ASC');

            $this->load->view('company/stateselection',$data);

        }

        if($mod=='cityselection'){

            $con=array('state_id'=>$id);

            $data['cit']=$this->model->get_all_by_order('m_city',array('ci_id','name'),$con,'ci_id','ASC');

            $this->load->view('company/cityselection',$data);

        }

    }



}
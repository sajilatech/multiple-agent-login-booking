<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');



class Taxation extends CI_Controller 

{

		public $from;
		public $head;
		public $mailConfig;
        var $per_page;
        var $title;
        var $image_path;
         var $icon_path;
        var $allowed_types;
        var $icon_allowed_types;



	public function __construct()

	{

		parent::__construct();
        $this->load->model('common_model','model');

        $this->load->library('form_validation');

		$this->load->model('admin_model');
        $this->load->helper('file_helper');

        $this->load->helper('pagination_helper');

		$this->load->helper('url');
        $this->load->helper('custom', 'array');
        $language = $this->session->userdata('site_lang') ?? 'english';

        $this->lang->load('sidemenu', $language);

        $this->lang->load('common', $language);

        $this->lang->load('activity', $language);
        $this->title='Tax';
        $this->per_page=10;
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
         $datas['modules_listing_array']=modules_listing();
      
        $condi=array('delete'=>'0'); 

        $select = array(

            'taxation_id',
            'modules',
            'percentage',
            'agent_id',
           'status'

        ); 

      

        $row=$this->model->get_all_by_order('taxation',$select, $condi,'taxation_id','DESC');
       
        $count=count($row);
        $datas['links']=get_pagination(base_url(). "taxation/ajax_list/", $count, $this->per_page, 3);
        $get_pagination_result=$this->model->pagination_get_all('taxation', $select, $condi, $this->per_page, $page,'taxation_id','DESC');
        
        
        $datas['table_rows']=$get_pagination_result;
        $this->load->view('layout/header_view',$datas);
        // $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('taxation/index',$datas);
        $this->load->view('layout/footer_view');

    }

    

    function ajax_list()
    {

         $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;

        $admin=$this->session->userdata('mazaya_in');

        $datas['adm']=$admin;
        $datas['title']=$this->title;
         $datas['modules_listing_array']=modules_listing();
      
        $condi=array('delete'=>'0'); 

          $select = array(

            'taxation_id',
            'modules',
            'percentage',
            'agent_id',
           'status'
        );      

        $row=$this->model->get_all_by_order('taxation',$select, $condi,'taxation_id','DESC');       
        $count=count($row);
        $datas['links']=get_pagination(base_url(). "taxation/ajax_list/", $count, $this->per_page, 3);
        $get_pagination_result=$this->model->pagination_get_all('taxation', $select, $condi, $this->per_page, $page,'taxation_id','DESC');
        $datas['table_rows']=$get_pagination_result;        
        $this->load->view('taxation/ajax_list',$datas);
    }


        function add(){
            $admin=$this->session->userdata('mazaya_in');
            $datas['adm']=$admin;
            $datas['modules_listing_array']=modules_listing();
            $datas['title']=$this->title;
            $con=array(
                'agent_status'=>1,
                'deleted_status'=>0,
                'agent_type'=>'1'
            );
            $datas['agent_rows']=$this->model->get_all_by_order('m_agent', array('agent_id','agent_name'), $con,'agent_id','ASC');
            $this->load->view('layout/header_view',$datas);
            // $this->load->view('layout/sidebar_view',$datas);
            $this->load->view('taxation/create',$datas);
            $this->load->view('layout/footer_view');
        }

        function insert(){
            $admin=$this->session->userdata('mazaya_in');
            $datas['adm']=$admin;
            $datas['modules_listing_array']=modules_listing();
            $datas['title']=$this->title;
            $con=array(
                'agent_status'=>1,
                'deleted_status'=>0,
                'agent_type'=>'1'
            );
            $datas['agent_rows']=$this->model->get_all_by_order('m_agent', array('agent_id','agent_name'), $con,'agent_id','ASC');
            $this->form_validation->set_rules('percentage', 'Percentage Value','trim|required|numeric|xss_clean');
            $this->form_validation->set_rules('modules', 'Modules','trim|required|xss_clean');
            $this->form_validation->set_rules('agent_id', 'Select Company/Agent','trim|required|xss_clean');
          

            if($this->form_validation->run() == FALSE) { 
                $datas['errors']=validation_errors(); 
                 $this->load->view('layout/header_view',$datas);
                // $this->load->view('layout/sidebar_view',$datas);
                $this->load->view('taxation/create',$datas);
                $this->load->view('layout/footer_view');
            }
            else {                
              $fields=array(
                        'modules'=>$this->input->post('modules'),                       
                        'percentage'=>$this->input->post('percentage'),
                        'agent_id'=>$this->input->post('agent_id'),
                        'created_at'=>date('Y-m-d h:i:s')        
                    );                     
                $insert_id=$this->model->insert_data('taxation', $fields);
                if( $insert_id ) {              

                    $this->session->set_flashdata('success_msg', 'Coupons Created successfully.');
                    redirect('taxation');

                } else {
                    $this->session->set_flashdata('warning_msg', 'Something went wrong.');
                    redirect('taxation');
                }

        }

    }

    function edit($id){        
        $datas['title']=$this->title;
        $datas['modules_listing_array']=modules_listing();
        $con=array(
            'agent_status'=>1,
            'deleted_status'=>0,
            'agent_type'=>'1'
        );
        $datas['agent_rows']=$this->model->get_all_by_order('m_agent', array('agent_id','agent_name'), $con,'agent_id','ASC');
        $admin=$this->session->userdata('mazaya_in');

        $datas['adm']=$admin;
        $condi=array('taxation_id'=>$id); 

        $select = array(
            'taxation_id', 
            'percentage',
           'agent_id',
            'modules'
        );       

        $row=$this->model->get_row_by_id('taxation',$select, $condi);  
        $datas['row']=$row;
        $this->load->view('layout/header_view',$datas);
			// $this->load->view('layout/sidebar_view',$datas);
			$this->load->view('taxation/edit',$datas);
			$this->load->view('layout/footer_view');
    }

    function update(){

        $pri_id=$this->input->post('pri_id');
        $datas['modules_listing_array']=modules_listing();
         $condi=array('taxation_id'=>$pri_id); 
         $datas['title']=$this->title;
        $select = array(
            'taxation_id',
            'percentage', 
           'agent_id',
            'modules'
        );       

        $row=$this->model->get_row_by_id('taxation',$select, $condi);

        $datas['row']=$row;
        $con=array(
            'agent_status'=>1,
            'deleted_status'=>0,
            'agent_type'=>'1'
        );
        $datas['agent_rows']=$this->model->get_all_by_order('m_agent', array('agent_id','agent_name'), $con,'agent_id','ASC');       

         $this->form_validation->set_rules('percentage', 'Percentage Value','trim|required|numeric|xss_clean');
         $this->form_validation->set_rules('modules', 'Modules','trim|required|xss_clean');
         $this->form_validation->set_rules('agent_id', 'Select Company/Agent','trim|required|xss_clean');

        if($this->form_validation->run() == FALSE) { 
			$data['errors']=validation_errors();
			$this->load->view('layout/header_view',$datas);
			// $this->load->view('layout/sidebar_view',$datas);
			$this->load->view('taxation/edit',$datas);
			$this->load->view('layout/footer_view');
		}

		else { 
            $fields=array(
                'modules'=>$this->input->post('modules'),               
                'percentage'=>$this->input->post('percentage'),
                'agent_id'=>$this->input->post('agent_id'),                
                'created_at'=>date('Y-m-d h:i:s')
            );  
		   
            $co=array('taxation_id'=>$pri_id);
           $this->model->alter('taxation', $co,  $fields);
           if( $pri_id ) {
                $this->session->set_flashdata('success_msg', 'Entries Updated successfully.');
                redirect('taxation/edit'."/".$pri_id);
            } else {
                $this->session->set_flashdata('warning_msg', 'Something went wrong.');
                redirect('taxation/edit'."/".$pri_id);

            }
        }

       

    }

    function status($id, $status){ 

        $condi=array('taxation_id'=>$id);

        if($status=='0'){

            $field=array('status'=>1);	

        }

        else{

            $field=array('status'=>0);		

           

        }

        

       $res= $this->model->alter('taxation',$condi ,$field);

       if($res){

        $this->session->set_flashdata('success_msg', 'Status Updated successfully.');		

        redirect('taxation');

       }

       else{

        $this->session->set_flashdata('warning_msg', 'Something went wrong.');	

        redirect('taxation');

       }

       

        

    }



    function drop($id){

        $fields=array('delete'=>1);		

        $c=array('taxation_id'=>$id);

		$result=$this->model->alter('taxation',$c,$fields);

		if($result) {

			$this->session->set_flashdata('success_msg', 'Deleted Successfully');

			redirect('taxation');

		}else {

			$this->session->set_flashdata('warning_msg', 'Something went wrong.');

			redirect('taxation');

		}

    }

    function search_list(){ 

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $datas['modules_listing_array']=modules_listing();

        if($_POST)

        {

            $agent=$this->input->post('agent_id');

		 $module=$this->input->post('modules');
		 

        }
        else
        {
            $module="";
		    $agent== "";
           
        }

           

        if($agent==""  && $module=="" )

        {

            

            $agent=$this->session->userdata("agent");

		

            $module=$this->session->userdata("module");


        }

        else

        {

            

            $this->session->set_userdata("module",$module);
            $this->session->set_userdata("agent",$agent);


        }

		

		

        if($agent!=""  && $module=="" )

        {

            $con=array(

            'agent_id'=>$agent,

              'delete'=>'0'

            );

        }





        else if($name==""   && $module=="" )

        {

            $con=array(

             'delete'=>'0'

            );

        }

	

      

        else if($name==""  && $module!="")

        {

            $con=array(

                'modules'=>$module,


                 'delete'=>'0'

            );

        }

        else if($module!="" && $agent!="")

        {

            $con=array(

               'modules'=>$module,

               'agent_id'=>$agent,

                 'delete'=>'0'

            );

        }
        $select_id=array('taxation_id');

        $list =$this->model->get_all("taxation",$select_id, $con);

        $count=count($list);

        $datas['links']=get_pagination(base_url(). "taxation/search_list/", $count, $this->per_page, 3);

       

           $select = array(

            'taxation_id',
            'modules',
            'percentage',
            'agent_id',
           'status'

        ); 

   

        $get_pagination_result=$this->model->pagination_get_all('taxation', $select , $con, $this->per_page, $page,'taxation_id','DESC');
       
        
        $datas['table_rows']=$get_pagination_result;

        $this->load->view('taxation/ajax_list', $datas);

    }

    }
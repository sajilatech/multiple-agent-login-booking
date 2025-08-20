<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');



class Agent_company extends CI_Controller 

{

		public $from;

		public $head;

		public $mailConfig;

        var $per_page=10;

          var $extarray;
          var $title;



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
        $this->agent_type_array=agent_type();
        $this->title='Agent-Company';
       
    }
  
    

    function add(){

        if(!$this->session->userdata('mazaya_in'))

        {
            redirect('madmin/index','refresh');
        }

        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
		$datas['title']=$this->title;
        $country_select=array('co_id','nicename'); 
        $country_condi= array('delete_status'=>'0','status'=>'1');
        $datas['country']=$this->model->get_all('m_country',$country_select, $country_condi);
		$this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_disabled_view',$datas);
        $this->load->view('agent/create_agent_company',$datas);
        $this->load->view('layout/footer_view');

    }



    function insert(){ 
        if(!$this->session->userdata('mazaya_in'))

        {
            redirect('madmin/index','refresh');
        }

        $admin=$this->session->userdata('mazaya_in');
        $datas['title']=$this->title;
        $this->form_validation->set_rules('comp_name', 'Company Name','trim|required|xss_clean');

        $this->form_validation->set_rules('comp_add', 'Company Address','trim|required|xss_clean');

        $this->form_validation->set_rules('scountry', 'Select Country','trim|required|xss_clean');

       

        $this->form_validation->set_rules('city', 'Select city','trim|required|xss_clean');

        $this->form_validation->set_rules('comp_postcode', 'Post code','trim|required|xss_clean');

        $this->form_validation->set_rules('comp_phone1', 'Phone number','trim|required|numeric|xss_clean');

        $this->form_validation->set_rules('comp_phone2', 'Second Phone Number','trim|required|numeric|xss_clean');

        $this->form_validation->set_rules('comp_fax', 'Fax','trim|required|numeric|xss_clean');

       

        $country_select=array('co_id','nicename'); 

        $country_condi= array('delete_status'=>'0','status'=>'1');



        $datas['country']=$this->model->get_all('m_country',$country_select, $country_condi);

        if($this->form_validation->run() == FALSE) {

			$data['errors']=validation_errors();

			$this->load->view('layout/header_view',$datas);

			$this->load->view('layout/sidebar_disabled_view',$datas);

			$this->load->view('agent/create_agent_company',$datas);

			$this->load->view('layout/footer_view');

		}

		else { 

		   $agent_id=$admin['admin_id'];


            $fields=array(

                'agent_comp_name'=>$this->input->post('comp_name'),

                'agent_comp_add'=>$this->input->post('comp_add'),

                'agent_country_id'=>$this->input->post('scountry'),

                'agent_city_id'=>$this->input->post('city'),

                'agent_comp_postcode'=>$this->input->post('comp_postcode'),

                'agent_comp_phone1'=>$this->input->post('comp_phone1'),
                'agent_comp_email'=>$this->input->post('comp_email'),

                'agent_comp_phone2'=>$this->input->post('comp_phone2'),

                'agent_comp_fax'=>$this->input->post('comp_fax'),
                'agent_id'=>$agent_id,

                'agent_created_date'=>date('Y-m-d h:i:s')

            );

           $pri_id= $this->model->insert_data('agent_company', $fields);
      
           if( $pri_id ) {

                $this->session->set_flashdata('success_msg', 'Entries created successfully.');

                redirect('agent_company/edit'."/".$agent_id);

            } else {

                $this->session->set_flashdata('warning_msg', 'Something went wrong.');

                redirect('agent_company/add');

            }

        }

       

    }



    function edit($id){

        if(!$this->session->userdata('mazaya_in')){

            redirect('madmin/index','refresh');

        }

        $admin=$this->session->userdata('mazaya_in');

        $datas['adm']=$admin;
        $datas['title']=$this->title;
        $country_select=array('co_id','nicename'); 

        $country_condi= array('delete_status'=>'0');

        $datas['country']=$this->model->get_all('m_country',$country_select, $country_condi);

        $condi=array('agent_id'=>$id); 

        $select = array(

            'agent_comp_id', 

            'agent_comp_name', 

           'agent_comp_postcode',

            'agent_comp_add', 
            'agent_country_id',
            'agent_city_id',
            'agent_comp_email',
            'agent_id',
            'agent_comp_phone1','agent_comp_phone2','agent_comp_fax'
        ); 

        $row=$this->model->get_row_by_id('agent_company',$select, $condi);
      

        $city_select=array('ci_id','name'); 

        $city_co= array('delete'=>'0','country_id'=>$row->agent_country_id);

        $datas['city']=$this->model->get_all('m_city',$city_select, $city_co);

        $datas['selected_country']=$row->agent_country_id;

        $datas['selected_city']=$row->agent_city_id;

        $datas['row']=$row;

        $this->load->view('layout/header_view',$datas);

			$this->load->view('layout/sidebar_view',$datas);

			$this->load->view('agent/edit_agent_company',$datas);

			$this->load->view('layout/footer_view');

    }



    function update(){

        $pri_id=$this->input->post('pri_id');
       
         $condi=array('agent_id'=>$pri_id); 
       
         $datas['title']=$this->title;
        $select = array(

            'agent_comp_id', 

            'agent_comp_name', 

           'agent_comp_postcode','agent_id',

            'agent_comp_add', 'agent_country_id','agent_city_id','agent_comp_email',

            'agent_comp_phone1','agent_comp_phone2','agent_comp_fax'

        ); 

        $row=$this->model->get_row_by_id('agent_company',$select, $condi);
        $datas['row']=$row;

      

      $this->form_validation->set_rules('comp_name', 'Company Name','trim|required|xss_clean');

        $this->form_validation->set_rules('comp_add', 'Company Address','trim|required|xss_clean');

        $this->form_validation->set_rules('scountry', 'Select Country','trim|required|xss_clean');

       

        $this->form_validation->set_rules('city', 'Select city','trim|required|xss_clean');

        $this->form_validation->set_rules('comp_postcode', 'Post code','trim|required|xss_clean');

        $this->form_validation->set_rules('comp_phone1', 'Phone number','trim|required|numeric|xss_clean');

        $this->form_validation->set_rules('comp_phone2', 'Second Phone Number','trim|required|numeric|xss_clean');

        $this->form_validation->set_rules('comp_fax', 'Fax','trim|required|numeric|xss_clean');

        $country_select=array('co_id','nicename'); 

        $country_condi= array('delete_status'=>'0','status'=>'1');



        $datas['country']=$this->model->get_all('m_country', $country_select, $country_condi);

        if($this->form_validation->run() == FALSE) { 

			$data['errors']=validation_errors();

			$this->load->view('layout/header_view',$datas);

			$this->load->view('layout/sidebar_view',$datas);

			$this->load->view('company/edit',$data);

			$this->load->view('layout/footer_view');

		}

		else { 
            $fields=array(

               'agent_comp_name'=>$this->input->post('comp_name'),

                'agent_comp_add'=>$this->input->post('comp_add'),

                'agent_country_id'=>$this->input->post('scountry'),

                'agent_city_id'=>$this->input->post('city'),

                'agent_comp_postcode'=>$this->input->post('comp_postcode'),

                'agent_comp_phone1'=>$this->input->post('comp_phone1'),
                'agent_comp_email'=>$this->input->post('comp_email'),

                'agent_comp_phone2'=>$this->input->post('comp_phone2'),

                'agent_comp_fax'=>$this->input->post('comp_fax'),
                
                'agent_updated_date'=>date('Y-m-d h:i:s')
            );

          

          $res= $this->model->alter('agent_company', $condi,  $fields);
         

           if( $res ) {

                $this->session->set_flashdata('success_msg', 'Entries Updated successfully.');

                redirect('agent_company/edit'."/".$pri_id);

            } else {

                $this->session->set_flashdata('warning_msg', 'Something went wrong.');

                redirect('agent_company/edit'."/".$pri_id);

            }

        }

       

    }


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
<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class contacts extends CI_Controller 
{
		public $from;
		public $head;
		public $mailConfig;
        var $per_page=2;

	public function __construct()
	{
		parent::__construct();
       
        $this->load->model('contact_model', 'model');
        $this->load->library('form_validation');
		$this->load->model('admin_model');
        $this->load->helper('pagination_helper');
        $this->load->helper('file_helper');
		$this->load->helper('url');
        $language = $this->session->userdata('site_lang') ?? 'english';
        $this->lang->load('sidemenu', $language);
        $this->lang->load('common', $language);
        $this->lang->load('activity', $language);
      
    }

   function edit($id){
    if(!$this->session->userdata('mazaya_in'))
    {
        redirect('madmin/index','refresh');
    }
   
    $admin=$this->session->userdata('mazaya_in');
    $datas['adm']=$admin;

    $condi=array('status'=>'1'); 
    $select = array(
        'contact_id', 
        'contact_name', 
       'contact_email',
        'contact_address',
         'contact_phone'
    ); 
  
    $row=$this->model->get_row_by_id('contacts',$select, $condi);
    $data['row']=$row;
    $this->load->view('layout/header_view',$datas);
    $this->load->view('layout/sidebar_view',$datas);
    $this->load->view('contacts/edit',$data);
    $this->load->view('layout/footer_view');

   }

   function update(){
    $pri_id=$this->input->post('pri_id');
    $condi=array('status'=>'1'); 
    $select = array(
        'contact_id', 
        'contact_name', 
       'contact_email',
        'contact_address',
         'contact_phone'
    ); 
   
    $row=$this->model->get_row_by_id('contacts',$select, $condi);
    $this->form_validation->set_rules('contact_name', 'Name','trim|required|xss_clean');
    $this->form_validation->set_rules('contact_email', 'Email','trim|required|xss_clean');
    $this->form_validation->set_rules('contact_address', 'Address','trim|required|xss_clean');
    $this->form_validation->set_rules('contact_phone', 'Phone','trim|required|xss_clean');

    if($this->form_validation->run() == FALSE) { 
        $data['errors']=validation_errors();
        $data['row']=$row;
        $this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('company/edit',$data);
        $this->load->view('layout/footer_view');
    }
    else { 

        $fields=array(
            'contact_name'=>$this->input->post('contact_name'), 
            'contact_email'=>$this->input->post('contact_email'),
             'contact_address'=>$this->input->post('contact_address'),
              'contact_phone'=>$this->input->post('contact_phone')
        );
        $condi=array('contact_id'=>$pri_id);
        $this->model->alter('contacts', $condi,  $fields);
        if( $pri_id ) {
             $this->session->set_flashdata('success_msg', 'Entries Updated successfully.');
             redirect('contacts/edit'."/".$pri_id);
         } else {
             $this->session->set_flashdata('warning_msg', 'Something went wrong.');
             redirect('contacts/edit'."/".$pri_id);
         }
    }
   }
}
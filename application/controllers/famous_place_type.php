<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Famous_place_type extends CI_Controller 
{
		public $from;
		public $head;
		public $mailConfig;
        var $per_page=2;
        var $title;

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
        $this->title='Famous Place';
      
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
        $condi=array('fplace_type_delete'=>'0'); 
        $select = array(
            'fplace_type_id',
            'fplace_type_name', 
           'fplace_type_status'
        ); 
        
        $row=$this->model->get_all_by_order('fplace_type',$select, $condi,'fplace_type_id','DESC');
        $count=count($row);
        $datas['links']=get_pagination(base_url(). "famous_place_type/ajax_list/", $count, $this->per_page, 3);
        $get_pagination_result=$this->model->pagination_get_all('fplace_type', $select, $condi, $this->per_page, $page,'fplace_type_id','DESC');

        $datas['table_rows']=$get_pagination_result;
        $this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('famous_place_type/index',$datas);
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
        $condi=array('fplace_type_delete'=>'0'); 
        $select = array(
            'fplace_type_id',
            'fplace_type_name', 
           'fplace_type_status'
        ); 
      
        $row=$this->model->get_all_by_order('fplace_type',$select, $condi,'fplace_type_id','DESC');
        $count=count($row);
        $datas['links']=get_pagination(base_url(). "famous_place_type/ajax_list/", $count, $this->per_page, 3);
        $get_pagination_result=$this->model->pagination_get_all('fplace_type', $select, $condi, $this->per_page, $page,'fplace_type_id','DESC');
      
        $datas['table_rows']=$get_pagination_result;
       
        $this->load->view('famous_place_type/ajax_list',$datas);
    }

        function create(){
            if(!$this->session->userdata('mazaya_in')){
    
                redirect('madmin/index','refresh');
            }
   
            $admin=$this->session->userdata('mazaya_in');
            $datas['adm']=$admin;
            $datas['title']=$this->title;
            $condi=array('fplace_type_delete'=>0); 
            $select = array(
                'fplace_type_id', 
                'fplace_type_name'
            ); 
   
            $datas['event_category']=$this->model->get_all_by_order('fplace_type',$select, $condi,'fplace_type_id','ASC');
            $this->load->view('layout/header_view',$datas);
            $this->load->view('layout/sidebar_view',$datas);
            $this->load->view('famous_place_type/add',$datas);
            $this->load->view('layout/footer_view');

        }

        function edit($id){
            if(!$this->session->userdata('mazaya_in'))
            {
                redirect('madmin/index','refresh');
            }
           
            $admin=$this->session->userdata('mazaya_in');
            $datas['adm']=$admin;
            $datas['title']=$this->title;
            $condi=array('fplace_type_id'=>$id); 
            $select = array(
                'fplace_type_name', 
                 'fplace_type_id'
            ); 
           
            $row=$this->model->get_row_by_id('fplace_type',$select, $condi);
            $data['row']=$row;
            $this->load->view('layout/header_view',$datas);
            $this->load->view('layout/sidebar_view',$datas);
            $this->load->view('famous_place_type/edit',$data);
            $this->load->view('layout/footer_view');
        
        }

        function update(){
           
                if(!$this->session->userdata('mazaya_in'))
                {
                    redirect('madmin/index','refresh');
                }
               
                $admin=$this->session->userdata('mazaya_in'); 
                $datas['adm']=$admin;
                $id=$this->input->post('pri_id');
                $condi=array('fplace_type_id'=>$id); 
                $data['title']=$this->title;
                $select = array(
                    'fplace_type_name'
                  
                ); 
               
                $row=$this->model->get_row_by_id('fplace_type',$select, $condi);
                $this->form_validation->set_rules('name', 'Name','trim|required|xss_clean');
                if($this->form_validation->run() == FALSE) { 
                    $datas['errors']=validation_errors();
                    $this->load->view('layout/header_view',$datas);
                    $this->load->view('layout/sidebar_view',$datas);
                    $this->load->view('famous_place_type/edit',$datas);
                    $this->load->view('layout/footer_view');
                }
                else { 
                    $fields=array(
                        'fplace_type_name'=>$this->input->post('name'),
                     
                        'fplace_type_updated_at'=>date('Y-m-d h:i:s')
                    );  
                    
                   $result=$this->model->alter('fplace_type', $condi, $fields);
                    if( $result ) {
                        $this->session->set_flashdata('success_msg', 'Entries updated successfully.');
                        redirect('famous_place_type/edit'."/".$id);
                    } else {
                        $this->session->set_flashdata('warning_msg', 'Something went wrong.');
                        redirect('famous_place_type/edit'."/".$id);
                    }
                }
        }


        function insert(){
            $this->form_validation->set_rules('name', 'Name','trim|required|xss_clean');
            if($this->form_validation->run() == FALSE) { 
                $data['title']=$this->title;
                $datas['errors']=validation_errors();
                $this->load->view('layout/header_view',$datas);
                $this->load->view('layout/sidebar_view',$datas);
                $this->load->view('famous_place_type/edit',$datas);
                $this->load->view('layout/footer_view');
            }
            else { 
                $fields=array(
                    'fplace_type_name'=>$this->input->post('name'),
                 
                    'fplace_type_updated_at'=>date('Y-m-d h:i:s')
                );  
               
               $id=$this->model->insert_data('fplace_type', $fields);
                if( $id ) {
                    $this->session->set_flashdata('success_msg', 'Entries updated successfully.');
                    redirect('famous_place_type/edit'."/".$id);
                } else {
                    $this->session->set_flashdata('warning_msg', 'Something went wrong.');
                    redirect('famous_place_type/edit'."/".$id);
                }
        }
    }
    
    function status($id, $status){
        $condi=array('fplace_type_id'=>$id);
        if($status=='0'){
            $field=array('fplace_type_status'=>1);	
        }
        else{
            $field=array('fplace_type_status'=>0);		
           
        }
        $this->model->alter('fplace_type',$condi ,$field);		
        redirect('famous_place_type');
        
    }
        
        
   function drop($id='')
    {
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
		
		$data=array('fplace_type_delete'=>1);	
        $condi=array('fplace_type_id'=>$id);
		$result=$this->model->alter('fplace_type',$condi, $data);
		if($result) {
			$this->session->set_flashdata('success_msg', 'Deleted Successfully');
			redirect('famous_place_type');
		}else {
			$this->session->set_flashdata('warning_msg', 'Something went wrong.');
			redirect('famous_place_type');
		}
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
            'fplace_type_id',
            'fplace_type_name', 
           'fplace_type_status'
        ); 
        
        if($name!="" )
        {
             $con=array('fplace_type_delete'=>'0',
          'fplace_type_name LIKE' => '%' . $name . '%'
    
          );
        }
        else{
             $con=array('fplace_type_delete'=>'0'
          );
          
        }
       
         $list=$this->model->get_all('fplace_type', $select2, $con);
        $count=count($list);
      //  print_r($count);exit;
       
        $datas['links']=get_pagination(base_url(). "famous_place_type/search_list/", $count, $this->per_page, 3);
         $get_pagination_result=$this->model->pagination_get_all('fplace_type', $select2, $con, $this->per_page, $page,'fplace_type_id','DESC');
    
        $datas['table_rows']=$get_pagination_result;
        $datas['title']=$this->title;
        $this->load->view('famous_place_type/ajax_list', $datas);
    

    }
}
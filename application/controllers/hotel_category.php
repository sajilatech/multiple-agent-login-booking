<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Hotel_category extends CI_Controller 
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
        $this->extarray =  'jpg|jpeg|png|gif';
        $this->title='Hotel Onboarding';
      
    }

    function index(){ 
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
          $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
		$datas['title']=$this->title;
		$condi = array('hotel_category_delete' => 0); 
            $select = array(
                'hotel_category_id', 
                'hotel_category_name', 
               'hotel_category_image',
                'hotel_category_status'
                  
            ); 

        $row =$this->model->get_all_by_order('hotel_category', $select , $condi, 'hotel_category_id', 'desc');
        $count=count($row);
        $datas['links']=get_pagination(base_url(). "hotel_category/ajax_list/", $count, $this->per_page, 3);
        $get_pagination_result=$this->model->pagination_get_all('hotel_category', $select, $condi, $this->per_page, $page,'hotel_category_id','DESC');
   
        $datas['table_rows']=$get_pagination_result;  
		$this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('hotel_category/index',$datas);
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
          $datas['title']=$this->title;
          $condi = array('hotel_category_delete' => 0); 
            $select = array(
                'hotel_category_id', 
                'hotel_category_name', 
               'hotel_category_image',
                'hotel_category_status'
               
            ); 

        $row =$this->model->get_all_by_order('hotel_category', $select , $condi, 'hotel_category_id', 'desc');
        $count=count($row);
        $datas['links']=get_pagination(base_url(). "hotel_category/ajax_list/", $count, $this->per_page, 3);
        $get_pagination_result=$this->model->pagination_get_all('hotel_category', $select, $condi, $this->per_page, $page,'hotel_category_id','DESC');
        $datas['table_rows']= $get_pagination_result;   
        $this->load->view('hotel_category/ajax_list',$datas);
    }
    
    function add(){
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
        $datas['allowed_types']=$this->extarray;
        $datas['allowed_icons']='svg';
		$datas['title']=$this->title;
        
        
		$this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('hotel_category/create',$datas);
        $this->load->view('layout/footer_view');
    }

    function insert(){
        $this->form_validation->set_rules('hotel_category_name', 'Company Name','trim|required|xss_clean');
      
        $datas['allowed_types']=$this->extarray;
        $datas['title']=$this->title;
        if($this->form_validation->run() == FALSE) { 
			$data['errors']=validation_errors();
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
			$this->load->view('hotel_category/create',$data);
			$this->load->view('layout/footer_view');
		}
		else { 
		      if (!empty($_FILES['userfile_logo']['name']) ) {    
                    $path = '../b2c/dev/uploads/hotel_category/';
                    
                    
                    $newfilename = rand(1000, 9999) . "_" . $_FILES['userfile_logo']['name'];
            
                    $upload_result = handle_file_upload('userfile_logo', $path, $this->extarray, '', $newfilename);
                    if(empty($upload_result['upload_data']['error'])){
                        
                    }
                    else{ 
                            $newfilename = $newfilename;
                    }
                
                }
                else{
                       $newfilename='NULL';
                }
             
//=============================================icon grey-========================================

if (!empty($_FILES['userfile_icon']['name']) ) { 
    $path2 = '../b2c/dev/uploads/hotel_category_icons/';
    $allowed_icons = 'svg|png';
    
  
     $newfilename2 = rand(1000, 9999) . "_" . str_replace(' ', '_', trim($_FILES['userfile_icon']['name']));
    $upload_result = handle_file_upload('userfile_icon', $path2, $allowed_icons, '', $newfilename2);
  //print_r($upload_result);exit;
    if(empty($upload_result['upload_data']['error'])){
        
    }
    else{ 
            $newfilename2 =  $newfilename2;
        }

}
else{
       $newfilename2='NULL';
}
//===========================================icon dark=====================================================
if (!empty($_FILES['userfile_icon2']['name']) ) { 
    $path3 = '../b2c/dev/uploads/hotel_category_icons_dark/';
    $allowed_icons = 'svg|png';
    
  
    
   $newfilename3 = rand(1000, 9999) . "_" . str_replace(' ', '_', trim($_FILES['userfile_icon2']['name']));
    $upload_result = handle_file_upload('userfile_icon2', $path3, $allowed_icons, '', $newfilename3);
    if(empty($upload_result['upload_data']['error'])){
        
    }
    else{ 
            $newfilename3 =$newfilename3;
        }

}
else{
       $newfilename3='NULL';
}
            $fields=array(
                'hotel_category_name'=>$this->input->post('hotel_category_name'),
                 'hotel_category_image'=>$newfilename,
                 'hotel_category_icons'=>$newfilename2,
                 'hotel_category_icons_dark'=>$newfilename3,
                'hotel_category_created_at'=>date('Y-m-d h:i:s')
                
            );
           $pri_id= $this->model->insert_data('hotel_category', $fields);
           if( $pri_id ) {
                $this->session->set_flashdata('success_msg', 'Entries created successfully.');
                redirect('hotel_category/edit'."/".$pri_id);
            } else {
                $this->session->set_flashdata('warning_msg', 'Something went wrong.');
                redirect('hotel_category/add');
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
        $datas['allowed_types']=$this->extarray;
        $datas['allowed_icons']='svg';
        $condi=array('hotel_category_id'=>$id); 
        $select = array(
            'hotel_category_id', 
            'hotel_category_name', 'hotel_category_icons','hotel_category_icons_dark',
            'hotel_category_image'
        ); 
       
        $row=$this->model->get_row_by_id('hotel_category',$select, $condi);
        $datas['row']=$row;
        $this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
			$this->load->view('hotel_category/edit',$datas);
			$this->load->view('layout/footer_view');

    }

    function update(){
        $pri_id=$this->input->post('pri_id');
       
         $datas['title']=$this->title;
         $datas['allowed_types']=$this->extarray;
         $datas['allowed_icons']='svg|png';
       
         $select = array(
            'hotel_category_id', 
            'hotel_category_name', 'hotel_category_icons','hotel_category_icons_dark',
            'hotel_category_image'
        ); 
        $condi=array('hotel_category_id'=>$pri_id); 
        $row=$this->model->get_row_by_id('hotel_category',$select, $condi);
       
        $datas['row']=$row;
         $old_image=$row->hotel_category_image;
         $old_icon=$row->hotel_category_icons;
         $old_icon2=$row->hotel_category_icons_dark;
        $this->form_validation->set_rules('hotel_category_name', 'Hotel category Name','trim|required|xss_clean');
      
       
        if($this->form_validation->run() == FALSE) { 
			$data['errors']=validation_errors();
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
			$this->load->view('hotel_category/edit',$datas);
			$this->load->view('layout/footer_view');
		}
		else { 
           
            if (!empty($_FILES['userfile_logo']['name']) ) {    
                $path = '../b2c/dev/uploads/hotel_category/';
                
                
                $newfilename = rand(1000, 9999) . "_" . $_FILES['userfile_logo']['name'];
                $upload_result = handle_file_upload('userfile_logo', $path, $this->extarray, '', $newfilename);
                if(empty($upload_result['upload_data']['error'])){
                   
                }
                else{ 
                        $newfilename = $newfilename;
                }
            
            }
            else{
                   $newfilename= $old_image;
            }
          
//------------------------------------icons--grey---------------------------------->
if (!empty($_FILES['userfile_icon']['name']) ) { 
    $path_icon = '../b2c/dev/uploads/hotel_category_icons/';
    $allowed_icons = 'svg|png';
    
 
   $newfilename_icon = rand(1000, 9999) . "_" . str_replace(' ', '_', trim($_FILES['userfile_icon']['name']));
    $upload_result = handle_file_upload('userfile_icon', $path_icon, $allowed_icons, '', $newfilename_icon);
  
    if(empty($upload_result['upload_data']['error'])){
        
    }
    else{ 
            $newfilename_icon =  $old_icon;
        }

}
else{
  
       $newfilename_icon=$old_icon;
    }
  
//===================================icons dark=========================================================                   
if (!empty($_FILES['userfile_icon2']['name']) ) { 
    $path_d = '../b2c/dev/uploads/hotel_category_icons_dark/';
    $allowed_icons = 'svg|png';
    
   $newfilename_icon_drk = rand(1000, 9999) . "_" . str_replace(' ', '_', trim($_FILES['userfile_icon2']['name']));
    $upload_result = handle_file_upload('userfile_icon2', $path_d, $allowed_icons, '', $newfilename_icon_drk);
    if(empty($upload_result['upload_data']['error'])){
      
    }
    else{ 
       
            $newfilename_icon_drk = $old_icon2;
        }

}
else{
       $newfilename_icon_drk=$old_icon2;
    }
 
   
                $fields=array(
                    'hotel_category_name'=>$this->input->post('hotel_category_name'),
                     'hotel_category_image'=>$newfilename,
                     'hotel_category_icons'=>$newfilename_icon,
                     'hotel_category_icons_dark'=>$newfilename_icon_drk,
                    'hotel_category_updated_at'=>date('Y-m-d h:i:s')
                );
              
             
            $co=array('hotel_category_id'=>$pri_id);
           $res= $this->model->alter('hotel_category', $co,  $fields);
          
           if( $res ) {
                $this->session->set_flashdata('success_msg', 'Entries Updated successfully.');
                redirect('hotel_category/edit'."/".$pri_id);
            } else {
                $this->session->set_flashdata('warning_msg', 'Something went wrong.');
                redirect('hotel_category/edit'."/".$pri_id);
            }
        }
       
    }

    function status($id, $status){ 
        $datas['title']=$this->title;
        $condi=array('hotel_category_id'=>$id);
        if($status=='0'){
            $field=array('hotel_category_status'=>1);	
        }
        else{
            $field=array('hotel_category_status'=>0);		
           
        }
        
       $res= $this->model->alter('hotel_category',$condi ,$field);
       if($res){
        $this->session->set_flashdata('success_msg', 'Status Updated successfully.');		
        redirect('hotel_category');
       }
       else{
        $this->session->set_flashdata('warning_msg', 'Something went wrong.');	
        redirect('hotel_category');
       }
       
        
    }

    function drop($id){
        $datas['title']=$this->title;
        $fields=array('hotel_category_delete'=>1);		
        $c=array('hotel_category_id'=>$id);
		$result=$this->model->alter('hotel_category',$c,$fields);
		if($result) {
			$this->session->set_flashdata('success_msg', 'Deleted Successfully');
			redirect('hotel_category');
		}else {
			$this->session->set_flashdata('warning_msg', 'Something went wrong.');
			redirect('hotel_category');
		}
    }

    function search_list(){ 
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        if($_POST)
        {
            $name=$this->input->post('hotel_category_name');
		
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
             'hotel_category_name LIKE' => '%' . $name . '%',
              'hotel_category_delete'=>'0'
            );
        }


        else if($name==""   && $fdate=="" && $tdate=="" )
        {
            $con=array(
             'hotel_category_delete'=>'0'
            );
        }
	
      
        else if($name==""  && $fdate!="" && $tdate!="")
        {
            $con=array(
                'hotel_category_created_at  >='=>$fdate,
                'hotel_category_created_at  <='=>$tdate,
                 'hotel_category_delete'=>'0'
            );
        }
        else if($name!=""   && $fdate!="" && $tdate!="")
        {
            $con=array(
               'hotel_category_name LIKE' => '%' . $name . '%',
                'hotel_category_created_at  >='=>$fdate,
                'hotel_category_created_at  <='=>$tdate,
                 'hotel_category_delete'=>'0'
            );
        }
       
        $select_id=array('comp_id');
        $list =$this->model->get_all("hotel_category",$select_id, $con);
        $count=count($list);
       
        $datas['links']=get_pagination(base_url(). "hotel_category/search_list/", $count, $this->per_page, 3);
       
        $select = array(
            'hotel_category_id', 
            'hotel_category_name', 
           'hotel_category_image',
            'hotel_category_status', 
              
        ); 
       
        $get_pagination_result=$this->model->pagination_get_all('hotel_category', $select , $con, $this->per_page, $page,'hotel_category_id','DESC');
        $datas['table_rows']=$get_pagination_result;
        $this->load->view('hotel_category/ajax_list', $datas);
    }

    

}
<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');



class Event_category extends CI_Controller 

{

		public $from;
		public $head;
		public $mailConfig;
        var $per_page=5;
        var $title;
        var $image_path;
         var $icon_path;
        var $allowed_types;
        var $icon_allowed_types;
        var $replace_charactors;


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
        $this->image_path= '../b2c/dev/uploads/event_category/image/';
        $this->icon_path = '../b2c/dev/uploads/event_category/icons/';
        $this->icon_allowed_types = 'svg|png';
        $this->allowed_types = 'jpg|jpeg|png|gif';
        $this->replace_charactors=array(' ', '&','#','@','%','?','^','*','!');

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

        $condi=array('event_category_delete'=>'0'); 

        $select = array(

            'event_category_id',

            'event_category_name', 
            'event_category_image',

           'event_category_status'

        ); 

      

        $row=$this->model->get_all_by_order('event_category',$select, $condi,'event_category_id','DESC');

       

       $count=count($row);

        $datas['links']=get_pagination(base_url(). "event_category/ajax_list/", $count, $this->per_page, 3);

        $get_pagination_result=$this->model->pagination_get_all('event_category', $select, $condi, $this->per_page, $page,'event_category_id','DESC');
        $datas['iconpath']=$this->icon_path;
        $datas['imagepath']=$this->image_path;
      

        $datas['table_rows']=$get_pagination_result;

        $this->load->view('layout/header_view',$datas);

        $this->load->view('layout/sidebar_view',$datas);

        $this->load->view('event_category/index',$datas);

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
        $datas['iconpath']=$this->icon_path;
        $datas['imagepath']=$this->image_path;
        $condi=array('event_category_delete'=>'0'); 

        $select = array(

            'event_category_id',

            'event_category_name', 
            'event_category_image',

           'event_category_status'

        ); 

      

        $row=$this->model->get_all('event_category',$select, $condi);

       

        $count=count($row);

        $datas['links']=get_pagination(base_url(). "event_category/ajax_list/", $count, $this->per_page, 3);

        $get_pagination_result=$this->model->pagination_get_all('event_category', $select, $condi, $this->per_page, $page,'event_category_id','DESC');

        $datas['table_rows']=$get_pagination_result;

        $this->load->view('event_category/ajax_list',$datas);

       

    }

        

    



        function create(){

            if(!$this->session->userdata('mazaya_in')){

    

                redirect('madmin/index','refresh');

            }

            $admin=$this->session->userdata('mazaya_in');

            $datas['adm']=$admin;
            $datas['allowed_types']=$this->allowed_types;
            $datas['allowed_icons']=$this->icon_allowed_types;
            $datas['iconpath']=$this->icon_path;
            $datas['imagepath']=$this->image_path;
            $datas['title']=$this->title;

            $this->load->view('layout/header_view',$datas);

            $this->load->view('layout/sidebar_view',$datas);

            $this->load->view('event_category/add',$datas);

            $this->load->view('layout/footer_view');



        }



        function edit($id){

            if(!$this->session->userdata('mazaya_in'))

            {

                redirect('madmin/index','refresh');

            }

           

            $admin=$this->session->userdata('mazaya_in');

            $datas['adm']=$admin;

           $datas['allowed_types']=$this->allowed_types;
           $datas['allowed_icons']=$this->icon_allowed_types;
           $datas['iconpath']=$this->icon_path;
           $datas['imagepath']=$this->image_path;
         
            $condi=array('event_category_id'=>$id); 

            $select = array(

                'event_category_id', 
                'event_category_name',
                'event_category_image',
                'event_category_icons'

            ); 

           

            $row=$this->model->get_row_by_id('event_category',$select, $condi);

            $datas['row']=$row;
            $datas['title']=$this->title;
            $this->load->view('layout/header_view',$datas);

            $this->load->view('layout/sidebar_view',$datas);

            $this->load->view('event_category/edit',$datas);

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
                $condi=array('event_category_id'=>$id); 


                $select = array(

                      'event_category_id', 
                    'event_category_name',
                    'event_category_image',
                    'event_category_icons'

                ); 


                $row=$this->model->get_row_by_id('event_category',$select, $condi);
                $old_icon=$row->event_category_icons;
                $old_image=$row->event_category_image;

                $this->form_validation->set_rules('name', 'Name','trim|required|xss_clean');

                if($this->form_validation->run() == FALSE) { 

                    $datas['errors']=validation_errors();

                    $this->load->view('layout/header_view',$datas);

                    $this->load->view('layout/sidebar_view',$datas);

                    $this->load->view('event_category/edit',$data);

                    $this->load->view('layout/footer_view');

                }

                else { 

                    
                          //----------------------------------------Image----------------------------->
                          if (!empty($_FILES['userfile']['name']) ) {    
                            $newfilename = rand(1000, 9999) . "_" . str_replace($this->replace_charactors, '_', trim($_FILES['userfile']['name']));
                            $upload_result = handle_file_upload('userfile', $this->image_path, $this->allowed_types, '', $newfilename);
                            if(empty($upload_result['upload_data']['error'])){
                                
                            }
                            else{ 
                                if(!empty( $old_image)){
                                    $newfilename = $old_image;
                                }
                                else{
                                    $newfilename=NULL;
                                }
                            }
                        
                        }
                        else{
                            if(!empty( $old_image)){
                                $newfilename = $old_image;
                            }
                            else{
                                $newfilename=NULL;
                            }
                            $delete_result=	delete_file($this->baseUrl.$this->image_path,$old_image);
                        }
        //=============================================icon grey-========================================
        
                        if (!empty($_FILES['userfile_icon']['name']) ) { 
                              
                                
                              
                                 $newfilename2 = rand(1000, 9999) . "_" . str_replace(' ', '_', trim($_FILES['userfile_icon']['name']));
                                $upload_result = handle_file_upload('userfile_icon', $this->icon_path, $this->icon_allowed_types, '', $newfilename2);
                                if(empty($upload_result['upload_data']['error'])){
                                    
                                }
                                else{ 
                                    if(!empty($old_icon)){
                                        $newfilename2 = $old_icon;
                                    }
                                    else{
                                        $newfilename2=NULL;
                                    }
                                    }
                            
                            }
                            else{
                                if(!empty($old_icon)){
                                    $newfilename2 = $old_icon;
                                }
                                else{
                                    $newfilename2=NULL;
                                }
                                
                            }
                           
                            $delete_result=	delete_file($this->baseUrl.$this->icon_path,$old_icon);
                $fields=array(

                    'event_category_name'=>$this->input->post('name'),
                    'event_category_image'=>$newfilename,
                    'event_category_icons'=>$newfilename2,
                    'event_category_updated_at'=>date('Y-m-d h:i:s')

                );  
                

                   $result=$this->model->alter('event_category', $condi, $fields);

                    if( $result ) {

                        $this->session->set_flashdata('success_msg', 'Entries updated successfully.');

                        redirect('event_category/edit'."/".$id);

                    } else {

                        $this->session->set_flashdata('warning_msg', 'Something went wrong.');

                        redirect('event_category/edit'."/".$id);

                    }

                }

        }





        function insert(){

            $this->form_validation->set_rules('name', 'Name','trim|required|xss_clean');

            if($this->form_validation->run() == FALSE) { 

                 $this->load->view('layout/header_view',$datas);

                $this->load->view('layout/sidebar_view',$datas);

                $this->load->view('event_category/add',$datas);

                $this->load->view('layout/footer_view');

            }

            else { 

                          //----------------------------------------Image----------------------------->
                          if (!empty($_FILES['userfile']['name']) ) {    
                            $newfilename = rand(1000, 9999) . "_" . str_replace($this->replace_charactors, '_', trim($_FILES['userfile']['name']));
                            $upload_result = handle_file_upload('userfile', $this->image_path, $this->allowed_types, '', $newfilename);
                            if(empty($upload_result['upload_data']['error'])){
                                
                            }
                            else{ 
                                    $newfilename = 'NULL';
                            }
                        
                        }
                        else{
                               $newfilename='NULL';
                        }
        //=============================================icon grey-========================================
        
                        if (!empty($_FILES['userfile_icon']['name']) ) { 
                              
                                
                              
                                 $newfilename2 = rand(1000, 9999) . "_" . str_replace(' ', '_', trim($_FILES['userfile_icon']['name']));
                                $upload_result = handle_file_upload('userfile_icon', $this->icon_path, $this->icon_allowed_types, '', $newfilename2);
                              //print_r($upload_result);exit;
                                if(empty($upload_result['upload_data']['error'])){
                                    
                                }
                                else{ 
                                        $newfilename2 = 'NULL';
                                    }
                            
                            }
                            else{
                                   $newfilename2='NULL';
                            }

                $fields=array(

                    'event_category_name'=>$this->input->post('name'),
                    'event_category_image'=>$newfilename,
                    'event_category_icons'=>$newfilename2,
                    'event_category_created_at'=>date('Y-m-d h:i:s')

                );  

               

               $id=$this->model->insert_data('event_category', $fields);

                if( $id ) {

                    $this->session->set_flashdata('success_msg', 'Entries updated successfully.');

                    redirect('event_category/edit'."/".$id);

                } else {

                    $this->session->set_flashdata('warning_msg', 'Something went wrong.');

                    redirect('event_category/edit'."/".$id);

                }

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

            'event_category_id',

            'event_category_name', 

           'event_category_status'

        );

        

        if($name!="" )

        {

             $con=array('event_category_delete'=>'0',

          'event_category_name LIKE' => '%' . $name . '%'

    

          );

        }

        else{

             $con=array('event_category_delete '=>'0'

          );

          

        }

         $list=$this->model->get_all('event_category', $select2, $con);

        $count=count($list);

       

        $datas['links']=get_pagination(base_url(). "event_category/search_list/", $count, $this->per_page, 3);

         $get_pagination_result=$this->model->pagination_get_all('event_category', $select2, $con, $this->per_page, $page,'event_category_id','DESC');

    

        $datas['table_rows']=$get_pagination_result;

        $this->load->view('event_category/ajax_list', $datas);

    



    }

    

     function status($id, $status){

        $condi=array('event_category_id'=>$id);

        if($status=='0'){

            $field=array('event_category_status'=>1);	

        }

        else{

            $field=array('event_category_status'=>0);		

           

        }

        $this->model->alter('event_category',$condi ,$field);		

        redirect('event_category');

        

    }

    

    function drop($id='')

    {

        if(!$this->session->userdata('mazaya_in'))

        {

            redirect('madmin/index','refresh');

        }

        $admin=$this->session->userdata('mazaya_in');

        $datas['adm']=$admin;

		

		$data=array('event_category_delete'=>1);	

        $condi=array('event_category_id'=>$id);

		$result=$this->model->alter('event_category',$condi, $data);

		if($result) {

			$this->session->set_flashdata('success_msg', 'Deleted Successfully');

			redirect('event_category');

		}else {

			$this->session->set_flashdata('warning_msg', 'Something went wrong.');

			redirect('event_category');

		}

	}

        

}
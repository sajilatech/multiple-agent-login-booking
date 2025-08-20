<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');



class Cuisines extends CI_Controller 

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
        var $baseUrl;
        var $dark_icon;
        var $icons;
        var $allowed_icons;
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
        $this->title='Cuisines';
        
       $this->baseUrl=base_url();
        $this->dark_icon='../b2c/dev/uploads/restaurant/dark_icons/';
        $this->image_path= '../b2c/dev/uploads/restaurant/cuisines/';
        $this->icons='../b2c/dev/uploads/restaurant/icons/';
        $this->allowed_types = 'jpg|jpeg|png|gif';
        $this->allowed_icons = 'svg';
        $this->replace_charactors=array(' ', '&','#','@','%','?','^','*','!','_');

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

        $condi=array('cuisine_delete'=>'0'); 

        $select = array(

            'cuisine_id',

            'cuisine_name', 
            'cuisine_image',

           'cuisine_status'

        ); 

      

        $row=$this->model->get_all_by_order('res_cuisines',$select, $condi,'cuisine_id','DESC');

       

       $count=count($row);

        $datas['links']=get_pagination(base_url(). "cuisines/ajax_list/", $count, $this->per_page, 3);

        $get_pagination_result=$this->model->pagination_get_all('res_cuisines', $select, $condi, $this->per_page, $page,'cuisine_id','DESC');
      
        $datas['imagepath']=$this->image_path;
      

        $datas['table_rows']=$get_pagination_result;

        $this->load->view('layout/header_view',$datas);

        $this->load->view('layout/sidebar_view',$datas);

        $this->load->view('restuarant_cuisine/index',$datas);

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
     
        $datas['imagepath']=$this->image_path;
        $condi=array('cuisine_delete'=>'0'); 

        $select = array(

            'cuisine_id',

            'cuisine_name', 
            'cuisine_image',

           'cuisine_status'

        ); 

      

        $row=$this->model->get_all('res_cuisines',$select, $condi);

       

        $count=count($row);

        $datas['links']=get_pagination(base_url(). "cuisines/ajax_list/", $count, $this->per_page, 3);

        $get_pagination_result=$this->model->pagination_get_all('res_cuisines', $select, $condi, $this->per_page, $page,'cuisine_id','DESC');

        $datas['table_rows']=$get_pagination_result;

        $this->load->view('restuarant_cuisine/ajax_list',$datas);

       

    }

        

    



        function create(){

            if(!$this->session->userdata('mazaya_in')){

    

                redirect('madmin/index','refresh');

            }

            $admin=$this->session->userdata('mazaya_in');

            $datas['adm']=$admin;
            $datas['allowed_types']=$this->allowed_types;
            $datas['imagepath']=$this->image_path;
            $datas['allowed_icons']=$this->$allowed_icons;
            $datas['title']=$this->title;

            $this->load->view('layout/header_view',$datas);

            $this->load->view('layout/sidebar_view',$datas);

            $this->load->view('restuarant_cuisine/add',$datas);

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
           $datas['iconpath']=$this->icons;
           $datas['imagepath']=$this->image_path;
            $datas['darkiconpath']=$this->dark_icon;
            $condi=array('cuisine_id'=>$id); 

            $select = array(

                'cuisine_id', 
                    'cuisine_name',
                    'cuisine_image',
                    'cuisine_dark_icon',
                    'cuisine_icon'

            ); 

           

            $row=$this->model->get_row_by_id('res_cuisines',$select, $condi);

            $datas['row']=$row;
            $datas['title']=$this->title;
            $this->load->view('layout/header_view',$datas);

            $this->load->view('layout/sidebar_view',$datas);

            $this->load->view('restuarant_cuisine/edit',$datas);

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
                $condi=array('cuisine_id'=>$id); 


                $select = array(

                    'cuisine_id', 
                    'cuisine_name',
                    'cuisine_image',
                    'cuisine_dark_icon',
                    'cuisine_icon'

                ); 


                $row=$this->model->get_row_by_id('res_cuisines',$select, $condi);
                $old_image=$row->cuisine_image;
                 $old_icon=$this->input->post('old_icon');
                    $old_icon2=$this->input->post('old_icon2');
                $datas['allowed_types']=$this->allowed_types;
               $datas['allowed_icons']=$this->icon_allowed_types;
               $datas['iconpath']=$this->icons;
               $datas['imagepath']=$this->image_path;
                $datas['darkiconpath']=$this->dark_icon;
                $this->form_validation->set_rules('name', 'Name','trim|required|xss_clean');

                if($this->form_validation->run() == FALSE) { 

                    $datas['errors']=validation_errors();

                    $this->load->view('layout/header_view',$datas);

                    $this->load->view('layout/sidebar_view',$datas);

                    $this->load->view('restuarant_cuisine/edit',$data);

                    $this->load->view('layout/footer_view');

                }

                else { 
                   
                    //------------------------------------icons--grey---------------------------------->
                    if (!empty($_FILES['userfile_icon']['name']) ) { 
                        $path_icon = $this->icons;

                      
                       $newfilename_icon = rand(1000, 9999) . "_" . str_replace($this->replace_charactors, '_', trim($_FILES['userfile_icon']['name']));
                        $upload_result = handle_file_upload('userfile_icon', $path_icon, $this->allowed_icons, '', $newfilename_icon);
                   
                        if(empty($upload_result['upload_data']['error'])){
                            
                        }
                        else{ 
                                if(!empty($old_icon)){
                                    $newfilename_icon=$old_icon;
                                }
                                else{
                                    $newfilename_icon=NULL;
                                }
                            }
                    
                    }
                    else{
                            if(!empty($old_icon)){
                               $newfilename_icon=$old_icon;
                            }
                            else{
                                $newfilename_icon=NULL;
                            }
                    }
                   
                        
     //===================================icons dark=========================================================                   
                if (!empty($_FILES['userfile_icon2']['name']) ) { 
                        $path_d = $this->dark_icon;

                       $newfilename_icon_drk = rand(1000, 9999) . "_" . str_replace($this->replace_charactors, '_', trim($_FILES['userfile_icon2']['name']));
                        $upload_result = handle_file_upload('userfile_icon2', $path_d, $this->allowed_icons, '', $newfilename_icon_drk);
                      //print_r($upload_result);exit;
                        if(empty($upload_result['upload_data']['error'])){
                            
                        }
                        else{  
                                if(!empty($old_icon2)){
                                  $newfilename_icon_drk = $old_icon2;
                                }
                                else{
                                    $newfilename_icon_drk=NULL;
                                }
                                
                        }
                    
                    }
                    else{
                            if(!empty($old_icon2)){
                                  $newfilename_icon_drk = $old_icon2;
                                }
                                else{
                                    $newfilename_icon_drk=NULL;
                                }
                        }
                        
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
                      
        
                $fields=array(

                    'cuisine_name'=>$this->input->post('name'),
                    'cuisine_image'=>$newfilename,
                     'cuisine_icon' => $newfilename_icon,
                    'cuisine_dark_icon' => $newfilename_icon_drk,
                    'cuisine_updated_at'=>date('Y-m-d h:i:s')

                );  
                

                   $result=$this->model->alter('res_cuisines', $condi, $fields);

                    if( $result ) {

                        $this->session->set_flashdata('success_msg', 'Entries updated successfully.');

                        redirect('cuisines/edit'."/".$id);

                    } else {

                        $this->session->set_flashdata('warning_msg', 'Something went wrong.');

                        redirect('cuisines/edit'."/".$id);

                    }

                }

        }





        function insert(){

            $this->form_validation->set_rules('name', 'Name','trim|required|xss_clean');

            if($this->form_validation->run() == FALSE) { 

                 $this->load->view('layout/header_view',$datas);

                $this->load->view('layout/sidebar_view',$datas);

                $this->load->view('restuarant_cuisine/add',$datas);

                $this->load->view('layout/footer_view');

            }

            else { 
                
                
                //=============================================icon grey-=================================================

                if (!empty($_FILES['userfile_icon']['name']) ) { 
                        $path2 = $this->icons;
                    
                         $newfilename2 = rand(1000, 9999) . "_" . str_replace($this->replace_charactors, '_', trim($_FILES['userfile_icon']['name']));
                         
                        $upload_result = handle_file_upload('userfile_icon', $path2, $this->allowed_icons, '', $newfilename2);
                        if(empty($upload_result['upload_data']['error'])){
                            
                        }
                        else{ 
                                $newfilename2 = 'NULL';
                            }
                    
                    }
                    else{
                           $newfilename2='NULL';
                    }
                //===========================================icon dark=====================================================
                 if (!empty($_FILES['userfile_icon2']['name']) ) { 
                        $path3 = $this->dark_icon;

                       $newfilename3 = rand(1000, 9999) . "_" . str_replace($this->replace_charactors, '_', trim($_FILES['userfile_icon2']['name']));
                        $upload_result = handle_file_upload('userfile_icon2', $path3, $this->allowed_icons, '', $newfilename3);
                        if(empty($upload_result['upload_data']['error'])){
                            
                        }
                        else{ 
                                $newfilename3 = 'NULL';
                            }
                    
                    }
                    else{
                           $newfilename3='NULL';
                    }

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
      

                $fields=array(

                  'cuisine_name'=>$this->input->post('name'),
                    'cuisine_image'=>$newfilename,
                    'cuisine_icon' => $newfilename2,
                    'cuisine_dark_icon' => $newfilename3,
                    'cuisine_created_at'=>date('Y-m-d h:i:s')

                );  

               $id=$this->model->insert_data('res_cuisines', $fields);
              

                if( $id ) {

                    $this->session->set_flashdata('success_msg', 'Entries updated successfully.');

                    redirect('cuisines/edit'."/".$id);

                } else {

                    $this->session->set_flashdata('warning_msg', 'Something went wrong.');

                    redirect('cuisines/edit'."/".$id);

                }

        }

    }

    

    	function search_list(){

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        
        if($_POST)

        {

            $name=trim($this->input->post('name'));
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

            'cuisine_id',
            'cuisine_name', 
            'cuisine_image',
           'cuisine_status'

        );

        

        if($name!="" )

        {

             $con=array('cuisine_delete'=>'0',

          'cuisine_name LIKE' => '%' . $name . '%'

    

          );

        }

        else{

             $con=array('cuisine_delete '=>'0'

          );

          

        }

         $list=$this->model->get_all('res_cuisines', $select2, $con);

        $count=count($list);

       

        $datas['links']=get_pagination(base_url(). "cuisines/search_list/", $count, $this->per_page, 3);

         $get_pagination_result=$this->model->pagination_get_all('res_cuisines', $select2, $con, $this->per_page, $page,'cuisine_id','DESC');

    

        $datas['table_rows']=$get_pagination_result;
        $datas['imagepath']=$this->image_path;
        $this->load->view('restuarant_cuisine/ajax_list', $datas);

    }

    

     function status($id, $status){

        $condi=array('cuisine_id'=>$id);

        if($status=='0'){

            $field=array('cuisine_status'=>1);	

        }

        else{

            $field=array('cuisine_status'=>0);		

           

        }

        $this->model->alter('res_cuisines',$condi ,$field);		

        redirect('cuisines');

        

    }

    

    function drop($id='')

    {

        if(!$this->session->userdata('mazaya_in'))

        {

            redirect('madmin/index','refresh');

        }

        $admin=$this->session->userdata('mazaya_in');

        $datas['adm']=$admin;

		

		$data=array('cuisine_delete'=>1);	

        $condi=array('cuisine_id'=>$id);

		$result=$this->model->alter('res_cuisines',$condi, $data);

		if($result) {

			$this->session->set_flashdata('success_msg', 'Deleted Successfully');

			redirect('res_cuisines');

		}else {

			$this->session->set_flashdata('warning_msg', 'Something went wrong.');

			redirect('res_cuisines');

		}

	}

        

}
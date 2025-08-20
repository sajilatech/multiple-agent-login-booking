<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class activity_category extends CI_Controller 
{
		
        var $per_page=5;
          var $basepath = "../b2c/dev/uploads/";
          var $replace_charactors;
        var $extarray;
	public function __construct()
	{
		parent::__construct();
       
        $this->load->model('common_model','model');
        $this->load->library('form_validation');
		$this->load->model('admin_model');
        $this->load->helper('pagination_helper');
        $this->load->helper('file_helper');
		$this->load->helper('url');
		$language = $this->session->userdata('site_lang') ?? 'english';
            $this->lang->load('sidemenu', $language);
            $this->lang->load('activity', $language);
          $this->lang->load('common', $language);
          $this->extarray = array("jpg","JPG","JPEG","jpeg","gif","GIF","png","PNG","pdf","PDF","xls","XLS");
          $this->replace_charactors=array(' ', '&','#','@','%','?','^','*','!');
      
    }

    function category(){
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
         $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;
         $datas['allowed_icons']='svg';
        $datas['allowed_types']=$this->extarray;
		$datas['title']='Activity';
		$datas['p']='category';
		
		$condi=array('activity_category_delete'=>0, 'activity_category_type'=>'category');
        $select=array('activity_category_id','activity_category_name', 'activity_category_status','activity_category_created_at ');
        
        
        $list=$this->model->get_all_by_order("activity_category",$select, $condi,'activity_category_id','DESC');
         $count=count($list);
   
        $datas['links']=get_pagination(base_url(). "activity_category/ajax_category/category/", $count, $this->per_page, 4);
       
       $get_pagination_result =$this->model->pagination_get_all("activity_category ",$select, $condi, $this->per_page, $page,'activity_category_id','DESC');
    
       $datas['table_rows']=$get_pagination_result;
		$this->load->view('layout/v1/header',$datas);
        //$this->load->view('layout/sidebar_view',$datas);
        $this->load->view('activity_category/v1/category',$datas);
        $this->load->view('layout/v1/footer');
    }
    
    function ajax_category(){
        $type=$this->uri->segment(3);
        //  if(!$this->session->userdata('mazaya_in'))
        // {
        //     redirect('madmin/index','refresh');
        // }
        // $admin=$this->session->userdata('mazaya_in');
        // $datas['adm']=$admin;
        switch($type){
            case 'category':
            $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;
            	$datas['p']='category';
            $datas['allowed_icons']='svg';
            $datas['allowed_types']=$this->extarray;
    		$datas['title']='Activity';
    		$condi=array('activity_category_delete'=>0, 'activity_category_type'=>'category');
            $select=array('activity_category_id','activity_category_name', 'activity_category_status','activity_category_created_at ');
        
        
            $list=$this->model->get_all_by_order("activity_category",$select, $condi,'activity_category_id','DESC');
            $count=count($list);
     
            $datas['links']=get_pagination(base_url(). "activity_category/ajax_category/category", $count, $this->per_page, 4);
       
            $get_pagination_result =$this->model->pagination_get_all("activity_category ",$select, $condi, $this->per_page, $page,'activity_category_id','DESC');
    
            $datas['table_rows']=$get_pagination_result;
	
            $this->load->view('activity_category/ajax_category',$datas);
            break;
            case 'sub_category':
                 $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;
        		$datas['title']='Activity';
        		$condi=array('activity_category_delete'=>0, 'activity_category_status'=>1,'activity_category_type'=>'category');
                $select=array('activity_category_id','activity_category_name', 'activity_category_status','activity_category_parent_id','activity_category_created_at');
                $datas['category_rows']=$this->model->get_all("activity_category",$select, $condi);
        
                $condi2=array('activity_category_delete'=>0, 'activity_category_type'=>'subcategory');
                $list=$this->model->get_all("activity_category",$select, $condi2);
                $count=count($list);             
                $datas['links']=get_pagination(base_url(). "activity_category/ajax_category/sub_category", $count, $this->per_page, 4);
               
               $get_pagination_result =$this->model->pagination_get_all("activity_category ",$select, $condi2, $this->per_page, $page,'activity_category_id','DESC');
           	$datas['p']='subcategory';
                $datas['table_rows']=$get_pagination_result;
                $this->load->view('activity_category/ajax_subcategory',$datas);
                break;
        }
     
        
    }

    function sub_category(){
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
        	$datas['p']='subcategory';
        $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;
		$datas['title']='Activity';
		$condi=array('activity_category_delete'=>0, 'activity_category_status'=>1,'activity_category_type'=>'category');
        $select=array('activity_category_id','activity_category_name', 'activity_category_status','activity_category_parent_id','activity_category_created_at');
        $datas['category_rows']=$this->model->get_all("activity_category",$select, $condi);

        $condi2=array('activity_category_delete'=>0, 'activity_category_type'=>'subcategory');
        $list=$this->model->get_all("activity_category",$select, $condi2);
          $count=count($list);
     
        $datas['links']=get_pagination(base_url(). "activity_category/ajax_category/sub_category", $count, $this->per_page, 4);
       
       $get_pagination_result =$this->model->pagination_get_all("activity_category ",$select, $condi2, $this->per_page, $page,'activity_category_id','DESC');
    
       $datas['table_rows']=$get_pagination_result;
		$this->load->view('layout/v1/header',$datas);
        //$this->load->view('layout/sidebar_view',$datas);
        $this->load->view('activity_category/v1/subcategory',$datas);
        $this->load->view('layout/footer_view');
    }
    
    


    function add() {
        $type = $this->input->post('type');
   
    
        if ($type == 'category') {  
            
            $this->form_validation->set_rules('category_name', ' Category','trim|required|xss_clean');
              if($this->form_validation->run() == FALSE) { 
			$data['errors']=validation_errors();
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
		    $this->load->view('activity_category/category',$datas);
			$this->load->view('layout/footer_view');
		}
		else { 
            $category_name=$this->input->post('category_name');
            //----------------------------------------Banner----------------------------->
                if (!empty($_FILES['userfile_banner']['name']) ) {    
                    $path = '../b2c/dev/uploads/activity_category/';
                    $allowed_types = 'jpg|jpeg|png|gif';
                    	$datas['p']='category';
                    $category_name = $this->input->post('category_name');
                    $newfilename = rand(1000, 9999) . "_" . str_replace($this->replace_charactors, '_', trim($_FILES['userfile_banner']['name']));
                    $upload_result = handle_file_upload('userfile_banner', $path, $allowed_types, '', $newfilename);
                    if(empty($upload_result['upload_data']['error'])){
                        
                    }
                    else{ 
                            $newfilename = $old_image;
                    }
                
                }
                else{
                      	$data['errors']='There is no Banner selected';
        			$this->load->view('layout/header_view',$datas);
        			$this->load->view('layout/sidebar_view',$datas);
        		    $this->load->view('activity_category/category',$datas);
        			$this->load->view('layout/footer_view');
                }
//=============================================icon grey-=================================================

                if (!empty($_FILES['userfile_icon']['name']) ) { 
                        $path2 = '../b2c/dev/uploads/activity_category_icons/';
                        $allowed_icons = 'svg';
                        
                      
                         $newfilename2 = rand(1000, 9999) . "_" . str_replace(' ', '_', trim($_FILES['userfile_icon']['name']));
                        $upload_result = handle_file_upload('userfile_icon', $path2, $allowed_icons, '', $newfilename2);
                      //print_r($upload_result);exit;
                        if(empty($upload_result['upload_data']['error'])){
                            
                        }
                        else{ 
                                $newfilename2 = 'NULL';
                            }
                    
                    }
                    else{
                           	$data['errors']='There is no icons selected';
        			$this->load->view('layout/header_view',$datas);
        			$this->load->view('layout/sidebar_view',$datas);
        		    $this->load->view('activity_category/category',$datas);
        			$this->load->view('layout/footer_view');
                    }
        //===========================================icon dark=====================================================
                 if (!empty($_FILES['userfile_icon2']['name']) ) { 
                        $path3 = '../b2c/dev/uploads/activity_category_icons_dark/';
                        $allowed_icons = 'svg';
                        
                      
                        
                       $newfilename3 = rand(1000, 9999) . "_" . str_replace(' ', '_', trim($_FILES['userfile_icon2']['name']));
                        $upload_result = handle_file_upload('userfile_icon2', $path3, $allowed_icons, '', $newfilename3);
                      //print_r($upload_result);exit;
                        if(empty($upload_result['upload_data']['error'])){
                            
                        }
                        else{ 
                                $newfilename3 = 'NULL';
                            }
                    
                    }
                    else{
                            	$data['errors']='There is no icons selected';
        			$this->load->view('layout/header_view',$datas);
        			$this->load->view('layout/sidebar_view',$datas);
        		    $this->load->view('activity_category/category',$datas);
        			$this->load->view('layout/footer_view');
                    }
                    
                    // ====================featured image=========================
                     
                     
                       if (!empty($_FILES['featured_image']['name']) ) { 
                        $path_featured = '../b2c/dev/uploads/activity_cateogy_featured/';
                        $allowed_types = 'jpg|jpeg|png|gif';
                        
                        $newfilename_featured = rand(1000, 9999) . "_" . str_replace($this->replace_charactors, '_', trim($_FILES['featured_image']['name']));
                        
                        $upload_result = handle_file_upload('featured_image', $path_featured, $allowed_types, '', $newfilename_featured);
                      //print_r($upload_result);exit;
                        if(empty($upload_result['upload_data']['error'])){
                            
                        }
                        else{ 
                                $newfilename_featured = 'NULL';
                            }
                    
                    }
                    else{
                           	$data['errors']='There is no image selected';
        			$this->load->view('layout/header_view',$datas);
        			$this->load->view('layout/sidebar_view',$datas);
        		    $this->load->view('activity_category/category',$datas);
        			$this->load->view('layout/footer_view');
                    }
                       
                //  if (!empty($_FILES['featured_image']['name']))
                // {
                  
                //     $file_count=sizeof($_FILES['featured_image']['name']);	
                //     for($i=0;$i<$file_count;$i++)
                //     {
    
                //         $_FILES['file']['name']     = $_FILES['featured_image']['name'][$i]; 
                //         $_FILES['file']['type']     = $_FILES['featured_image']['type'][$i]; 
                //         $_FILES['file']['tmp_name'] = $_FILES['featured_image']['tmp_name'][$i]; 
                //         $_FILES['file']['error']     = $_FILES['featured_image']['error'][$i]; 
                //         $_FILES['file']['size']     = $_FILES['featured_image']['size'][$i]; 
                //         $ext=pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
                //         $randomnumber = rand(123456,654321);
                //         $newName = $randomnumber . "." . $ext ;
                //         $uploadPath =  "../b2c/dev/uploads/activity_cateogy_featured_multiple/"; 
                //         $data= handle_file_upload('file',$uploadPath, $allowed_types,'0',$newName);
                      
                //         $image_arr_featured[]=$data['upload_data']['file_name'];
                        
                //     }
                //     $json_featured_images = json_encode($image_arr_featured);
                    
                // }
                // else
                // {
                //     $json_featured_images=NULL;
                // }
    
           
                $fields = array(
                    'activity_category_name' => $category_name,
                    'activity_category_banner' => $newfilename,
                     'activity_category_image' => $newfilename_featured,
                    'activity_category_icons' => $newfilename2,
                    'activity_category_icon_dark' => $newfilename3,
                    'activity_category_type' => $type,
                    'activity_category_created_at' => date('Y-m-d H:i:s'),
                    'activity_category_parent_id' => 0 
                );
        
                $name = $category_name; 
                $res = $this->model->insert_data('activity_category', $fields);
           
                if($res){
                   
                    
                    	$this->session->set_flashdata('success_msg', 'Entries created successfully.');
        				redirect('activity_category/edit_category'."/".$res."/".$type);
                }
                else{
                    	$this->session->set_flashdata('warning_msg', 'Something went wrong.');
        				redirect('activity_category/add/'.$type);
                }
		    }//validation else
                 
    
        } elseif ($type == 'subcategory') {
            $category_id = $this->input->post('category_id');
            $subcategory_name = $this->input->post('sub_category');
    
            $fields = array(
                'activity_category_name' => $subcategory_name,
                'activity_category_image' => 0,
                'activity_category_parent_id' => $category_id,
                'activity_category_type' => $type,
                'activity_category_created_at' => date('Y-m-d H:i:s')
            );
            $name = $subcategory_name; 
        // } else {
        //     echo json_encode(['status' => 'error', 'message' => 'Invalid category type']);
        //     return;
        // }
    
        $res = $this->model->insert_data('activity_category', $fields);
       
   // print_r($res);exit;
        $data['type'] = $type;
        if ($res) {
            $select = array('activity_category_name', 'activity_category_status', 'activity_category_id', 'activity_category_created_at', 'activity_category_parent_id');
            $condi = array('activity_category_type' => $type, 'activity_category_delete' => 0);
            $data['table_rows'] = $this->model->get_all_by_order('activity_category', $select, $condi, 'activity_category_id', 'DESC');
        
            $data['success_msg'] = "Successfully Inserted the " . $name;
        } else {
            $data['error_msg'] = "Problem inserting data";
        }
    	$data['p']='subcategory';
        $response = $this->load->view('activity_category/ajax_main', $data, TRUE);
        echo json_encode($response);
        }
    }

    function edit_category(){
        $type=$this->uri->segment(4);
        $category_id=$this->uri->segment(3);
        $condi=array('activity_category_id'=>$category_id);
        $select=array('activity_category_name','activity_category_image','activity_category_icons','activity_category_icon_dark','activity_category_banner');
        $row=$this->model->get_row_by_id('activity_category', $select, $condi);
       
       	$datas['p']='category';
        $data['row']=$row;
                $data['category_id']=$category_id;
                $data['type']=$type;
                $this->load->view('layout/header_view',$data);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('activity_category/edit_category',$data);
        $this->load->view('layout/footer_view');
    }

    

    function edit(){
        $type=$this->input->post('type');
      
        switch($type){
            case 'category':
                $category_id=$this->input->post('pri_id');
                $condi=array('activity_category_id'=>$category_id);
                $select=array('activity_category_name');
                $row=$this->model->get_row_by_id('activity_category', $select, $condi);
               
                $data['row']=$row;
                $data['category_id']=$category_id;
                $data['type']=$type;
               $data['temp']='before_update';
                $response = $this->load->view('activity_category/ajax_edit', $data, TRUE);
                echo $response;
                break;

            case 'subcategory':
                $pri_id=$this->input->post('pri_id');
           	$data['p']='subcategory';
                $condi=array('activity_category_id'=>$pri_id);
                $select=array('activity_category_name','activity_category_parent_id');
                $row=$this->model->get_row_by_id('activity_category', $select, $condi);
            
                $condi=array('activity_category_delete'=>0, 'activity_category_status'=>1,'activity_category_type'=>'category');
                $select=array('activity_category_id','activity_category_name', 'activity_category_status','activity_category_parent_id','activity_category_created_at');
                $data['category_rows']=$this->model->get_all("activity_category",$select, $condi);
            
                $data['row']=$row;
                $data['pri_id']=$pri_id;
                $data['type']=$type;
                $data['temp']='before_update';
                $response = $this->load->view('activity_category/ajax_edit', $data, TRUE);
            
                echo $response;
                break;
            }
        }
    function update(){
        $type=$this->input->post('type');
        $id=$this->input->post('pri_id'); 
       
        switch($type){
            case 'category':
             	$datas['p']='category';
                $category_name=$this->input->post('category_name');
                $old_icon=$this->input->post('old_icon');
                 $old_icon2=$this->input->post('old_icon2');
                $old_image=$this->input->post('old_banner');
                 $old__featuredimage=$this->input->post('featured_image');
                  $allowed_types = 'jpg|jpeg|png|gif';
                
//====================================banner==================================================
                if (!empty($_FILES['userfile_banner']['name']) ) {    
                    $path = '../b2c/dev/uploads/activity_category/';
                  
                    
                    $category_name = $this->input->post('category_name');
                   
                    $newfilename = rand(1000, 9999) . "_" . str_replace($this->replace_charactors, '_', trim($_FILES['userfile_banner']['name']));
                    $upload_result = handle_file_upload('userfile_banner', $path, $allowed_types, '', $newfilename);
                    if(empty($upload_result['upload_data']['error'])){
                        
                    }
                    else{ 
                            $newfilename = $old_image;
                        }
                
                }
                else{
                       $newfilename=$old_image;
                    }
//------------------------------------icons--grey---------------------------------->
                    if (!empty($_FILES['userfile_icon']['name']) ) { 
                        $path_icon = '../b2c/dev/uploads/activity_category_icons/';
                        $allowed_icons = 'svg';
                        
                      
                       $newfilename_icon = rand(1000, 9999) . "_" . str_replace(' ', '_', trim($_FILES['userfile_icon']['name']));
                        $upload_result = handle_file_upload('userfile_icon', $path_icon, $allowed_icons, '', $newfilename_icon);
                      //print_r($upload_result);exit;
                        if(empty($upload_result['upload_data']['error'])){
                             $newfilename_icon = $newfilename_icon;
                        }
                        else{ 
                                $newfilename_icon = $old_icon;
                            }
                    
                    }
                    else{
                           $newfilename_icon=$old_icon;
                        }
                        
     //===================================icons dark=========================================================                   
                if (!empty($_FILES['userfile_icon2']['name']) ) { 
                        $path_d = '../b2c/dev/uploads/activity_category_icons_dark/';
                        $allowed_icons = 'svg';
                        
                      
                        
                       $newfilename_icon_drk = rand(1000, 9999) . "_" . str_replace(' ', '_', trim($_FILES['userfile_icon2']['name']));
                        $upload_result = handle_file_upload('userfile_icon2', $path_d, $allowed_icons, '', $newfilename_icon_drk);
                      //print_r($upload_result);exit;
                        if(empty($upload_result['upload_data']['error'])){
                            $newfilename_icon_drk = $newfilename_icon_drk;
                        }
                        else{ 
                                $newfilename_icon_drk = $old_icon2;
                            }
                    
                    }
                    else{
                           $newfilename_icon_drk=$old_icon2;
                        }
                         
                 /*-------------featured image--------------------*/
                   if (!empty($_FILES['featured_image']['name']) ) { 
                        $path_featured = '../b2c/dev/uploads/activity_cateogy_featured/';
                        $allowed_types = 'jpg|jpeg|png|gif';
                        
                      
                        $newfilename_featured = rand(1000, 9999) . "_" . str_replace($this->replace_charactors, '_', trim($_FILES['featured_image']['name']));
                        $upload_result = handle_file_upload('featured_image', $path_featured, $allowed_types, '', $newfilename_featured);
                     
                        if(empty($upload_result['upload_data']['error'])){
                            $newfilename_featured = $newfilename_featured;
                        }
                        else{ 
                                $newfilename_featured = $old__featuredimage;
                            }
                    
                    }
                    else{
                           $newfilename_featured=$old__featuredimage;
                        }
                        
                       
                 

            // if (!empty($_FILES['featured_image']['name'][0]))
            // {
                        
            //         $file_count=sizeof($_FILES['featured_image']['name']);	  
            //         for($i=0;$i<$file_count;$i++)
            //         { 	
            //             $_FILES['file']['name']     = $_FILES['featured_image']['name'][$i]; 
            //             $_FILES['file']['type']     = $_FILES['featured_image']['type'][$i]; 
            //             $_FILES['file']['tmp_name'] = $_FILES['featured_image']['tmp_name'][$i]; 
            //             $_FILES['file']['error']     = $_FILES['featured_image']['error'][$i]; 
            //             $_FILES['file']['size']     = $_FILES['featured_image']['size'][$i]; 
            //             $ext=pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
            //                     $randomnumber = rand(123456,654321);
            //                     $newName = $randomnumber . "." . $ext ;
            //             $uploadPath =  "../b2c/dev/uploads/activity_cateogy_featured_multiple/"; 
            //             $data= handle_file_upload('file',$uploadPath, $allowed_types,'0',$newName); 
            //             $image_arr[]=$data['upload_data']['file_name'];
                        
                        
            //         }
                  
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
               
             
        // ========================================================
                $condi=array('activity_category_id'=>$id);
                 
               $fields = array(
                'activity_category_name' => $category_name,
                'activity_category_banner' => $newfilename,
                 'activity_category_image' => $newfilename_featured,
                'activity_category_icons' => $newfilename_icon,
                 'activity_category_icon_dark' => $newfilename_icon_drk,
                'activity_category_type' => $type,
                'activity_category_updated_at' => date('Y-m-d H:i:s'),
                'activity_category_parent_id' => 0 
            );
         
                $res=$this->model->alter('activity_category', $condi, $fields);
                $this->session->set_flashdata('success_msg', 'Status Updated successfully.');
                        redirect('activity_category/edit_category/'.$id.'/category');
               // $row=$this->model->get_row_by_id('activity_category', array('activity_category_name'), $condi);
               
                    break;

            case 'subcategory';
                    $sub_category_name=$this->input->post('sub_category_name');
                    $parent_category_id=$this->input->post('parent_id');
                    $id=$this->input->post('pri_id');
                
                    $condi=array('activity_category_id'=>$id);
                    $fields=array(
                        'activity_category_name'=>$sub_category_name,
                        'activity_category_parent_id'=>$parent_category_id
                    );
                    $this->model->alter('activity_category', $condi, $fields);
                    $row=$this->model->get_row_by_id('activity_category', array('activity_category_name'), $condi);
                    $condi2=array('activity_category_id'=>$parent_category_id);
                    $category_row=$this->model->get_row_by_id('activity_category' ,array('activity_category_name'), $condi2);
                    $html_response = '<span class="category-name">' . $category_row->activity_category_name . '</span>' .
                    '<span class="subcategory-name">' . $row->activity_category_name . '</span>';

                    echo json_encode(array(
                        'success' => true,
                        'html' => $html_response
                    ));
                    break;
                }
            }

            function get_options(){
                $id=$this->input->post('pri_id');
                $type=$this->input->post('type');
                $condi=array('activity_category_status'=>1, 'activity_category_delete'=>0,'activity_category_parent_id'=>$id);
                $select=array('activity_category_id','activity_category_name');
                $data['subcategory']=$this->model->get_all_by_order('activity_category', $select, $condi, 'activity_category_id', 'DESC');
                $response = $this->load->view('activity_category/ajax_select', $data, TRUE);
                echo $response; 
        
            }
        
            function status(){
              
               $id= $this->uri->segment(3);
               $curr_status= $this->uri->segment(4);
              
                $type=$this->uri->segment(5);
                
                switch($type){
        
                    case 'category':
                        
                        if($curr_status=='1'){
                            $field=array('activity_category_status'=>0);
                        }
                       if($curr_status=='0'){
                            $field=array('activity_category_status'=>1);
                        }
                        $condi=array('activity_category_id'=> $id);
                       
                        $this->model->alter('activity_category', $condi, $field);
                        $this->session->set_flashdata('success_msg', 'Status Updated successfully.');
                        redirect('activity_category/category');
                        break;
        
                    case 'subcategory':
                       
                        if($curr_status=='1'){
                            $field=array('activity_category_status'=>'0');
                        }
                        else{
                            $field=array('activity_category_status'=>'1');
                        }
                       
                        $condi=array('activity_category_id'=> $id);
                        $res= $this->model->alter('activity_category', $condi, $field);
                        $this->session->set_flashdata('success_msg', 'Status Updated successfully.');
                        redirect('activity_category/sub_category');
                        break;
                    }
    }
    
    function ajax_display(){
        
        $id=$this->input->post('pri_id');
        
        $type=$this->input->post('type');
         switch($type){
        
                    case 'category':
                        break;
                        
                         case 'subcategory':
                               $condi=array('activity_category_parent_id'=> $id,'activity_category_delete'=>'0');
                               $select=array('activity_category_id','activity_category_name', 'activity_category_status','activity_category_parent_id','activity_category_created_at');
                               $row=$this->model->get_all_by_order('activity_category', $select , $condi,'activity_category_id','ASC');
                              
                               $data['table_rows']=$row;
                              $data['type']=$type;
                                $response=$this->load->view('activity_category/ajax_main',$data,TRUE);
                                echo json_encode($response);
                             
                        break;
         }
        
    }

                    function drop(){
                        $type=$this->uri->segment(4);
                        $pri_id=$this->uri->segment(3); 
                       
                        if($type=='category'){
                                $condi=array('activity_category_id'=>$pri_id,'activity_category_delete'=>'0');
                                $table='activity_category';
                                
                                $fields=array('activity_category_delete'=>'1');
                                $url='activity_category/category';
                                 $check_condi=$condi;  
                                 $r1=$this->model->check_exists('activity_category',array('activity_category_parent_id'=>$pri_id,'activity_category_delete'=>1));
                               
                                
                        }
                        if($type=='subcategory'){
                            $condi=array('activity_category_id'=>$pri_id);
                            $table='activity_category';
                            $fields=array('activity_category_delete'=>'1');
                            $url='activity_category/sub_category';
                            $check_condi=array('activity_sub_category_id'=>$pri_id);
                            $r1-0;
                          
                        }
                         if($r1>0){
                                    $this->session->set_flashdata('error_msg', 'Problem to delete! which relates to sub category .');  
                            }
                            else{
                                $r= $this->model->check_exists('bv_activities',$check_condi);
                                if($r > 0){
                                      $this->session->set_flashdata('error_msg', 'Problem to delete its relates to activities .');
                                       
                                }
                                else{
                                       $res= $this->model->alter($table, $condi, $fields);
                                      // print_r($res);exit;
                                        $this->session->set_flashdata('success_msg', 'Deleted successfully.');
                                }
                            }
                        redirect($url);
                    
                }        
}
    ?>
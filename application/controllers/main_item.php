<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class main_item extends CI_Controller 
{
		public $from;
		public $head;
		public $mailConfig;
        var $per_page=10;
        public $category_path;
        var $replace_charactors;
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
        $this->lang->load('common', $language);
        $this->category_path = '../b2c/dev/uploads/transport_category/';
        $this->replace_charactors=array(' ', '&','#','@','%','?','^','*','!');
    }

    function category(){
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
         //$page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $datas['page']='category';
		$datas['title']='Transport';
		$condi=array('tv_category_delete'=>0, 'tv_category_type'=>'category');
        $select=array('tv_category_id','tv_category_name', 'tv_category_status','tv_category_image');
        $list=$this->model->get_all_by_order("tv_category",$select, $condi,'tv_category_id','DESC');
         $count=count($list);
   
        $datas['links']=get_pagination(base_url(). "main_item/ajax_list/category/", $count, $this->per_page, 4);
      
       $get_pagination_result =$this->model->pagination_get_all("tv_category ",$select, $condi, $this->per_page, $page,'tv_category_id','DESC');
        $datas['image_path']=$this->category_path;
       $datas['table_rows']=$get_pagination_result;
		$this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('main_item/category',$datas);
        $this->load->view('layout/footer_view');
    }

    function sub_category(){
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
        $datas['page']='subcategory';
		$datas['title']='Transport';
		$condi=array('tv_category_delete'=>0, 'tv_category_status'=>1,'tv_category_type'=>'category');
        $select=array('tv_category_id','tv_category_name', 'tv_category_status','tv_category_parent_id','tv_category_created_at');
        $datas['category_rows']=$this->model->get_all("tv_category",$select, $condi);
        $condi2=array('tv_category_delete'=>0, 'tv_category_type'=>'sub_category');
        $list=$this->model->get_all("tv_category",$select, $condi2);
         $count=count($list);
   
        $datas['links']=get_pagination(base_url(). "main_item/ajax_list/sub_category/", $count, $this->per_page, 4);
      
       $get_pagination_result =$this->model->pagination_get_all("tv_category ",$select, $condi2, $this->per_page, $page,'tv_category_id','DESC');
   
       $datas['table_rows']=$get_pagination_result;
        
		$this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('main_item/subcategory',$datas);
        $this->load->view('layout/footer_view');
    }

    function model(){
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
        $datas['page']='model';
		$datas['title']='Transport';
        $condi2=array('tv_category_delete'=>0, 'tv_category_status'=>1,'tv_category_type'=>'category');
        $select1=array('tv_category_id','tv_category_name', 'tv_category_status','tv_category_parent_id','tv_category_created_at');
        $datas['category_rows']=$this->model->get_all("tv_category",$select1, $condi2);

		$condi=array('tv_category_delete'=>0, 'tv_category_type'=>'model');
        $select=array(
            'tv_category_id',
        'tv_category_name',
         'tv_category_status',
         'tv_category_created_at',
         'tv_category_parent_id');
        $list=$this->model->get_all("tv_category", $select, $condi);
        $count=count($list);
   
        $datas['links']=get_pagination(base_url(). "main_item/ajax_list/model/", $count, $this->per_page, 4);
      
       $get_pagination_result =$this->model->pagination_get_all("tv_category ",$select, $condi, $this->per_page, $page,'tv_category_id','DESC');
   
       $datas['table_rows']=$get_pagination_result;
		$this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('main_item/vehicle_model',$datas);
        $this->load->view('layout/footer_view');
    }

    function transport(){ 
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
        $datas['page']='transport';
		$datas['title']='Transport';
		$condi=array('transport_type_delete'=>0);
        $select=array('transport_type_id','transport_type_name', 'transport_type_status','transport_type_created_at');
        $datas['table_rows']=$this->model->get_all("transport_types",$select, $condi);
       
		$this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('main_item/transport',$datas);
        $this->load->view('layout/footer_view');
    }
    
    function ajax_list(){
       $type= $this->uri->segment(3);
       
       switch($type){
           case 'category':
               
               $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;
                $datas['page']='category';
        		$datas['title']='Transport';
        		$condi=array('tv_category_delete'=>0, 'tv_category_type'=>'category');
                $select=array('tv_category_id','tv_category_name', 'tv_category_status','tv_category_image');
                $list=$this->model->get_all_by_order("tv_category",$select, $condi,'tv_category_id','DESC');
                 $count=count($list);
                 $datas['image_path']=$this->category_path;
                $datas['links']=get_pagination(base_url(). "main_item/ajax_list/category/", $count, $this->per_page, 4);
                $get_pagination_result =$this->model->pagination_get_all("tv_category ",$select, $condi, $this->per_page, $page,'tv_category_id','DESC');
                $datas['table_rows']=$get_pagination_result;
                $this->load->view('main_item/ajax_category',$datas);
               break;
               
               case 'sub_category':
                     $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;
                   	$condi=array('tv_category_delete'=>0, 'tv_category_status'=>1,'tv_category_type'=>'category');
                    $select=array('tv_category_id','tv_category_name', 'tv_category_status','tv_category_parent_id','tv_category_created_at');
                    $datas['category_rows']=$this->model->get_all("tv_category",$select, $condi);
                    $condi2=array('tv_category_delete'=>0, 'tv_category_type'=>'subcategory');
                    $list=$this->model->get_all("tv_category",$select, $condi2);
                     $count=count($list);
               
                    $datas['links']=get_pagination(base_url(). "main_item/ajax_list/sub_category/", $count, $this->per_page, 4);
                  
                   $get_pagination_result =$this->model->pagination_get_all("tv_category ",$select, $condi2, $this->per_page, $page,'tv_category_id','DESC');
               
                   $datas['table_rows']=$get_pagination_result;
                    $this->load->view('main_item/ajax_subcategory',$datas);
                   break;
       }
        
        
    }

    function add(){ 
      //  $type=$this->input->post('type');
      $type=$this->uri->segment(3);
      
        if($type=='category'){
              //----------------------------------------Banner----------------------------->
              if (!empty($_FILES['userfile_banner']['name']) ) {    
               
                $allowed_types = 'jpg|jpeg|png|gif';
                    $datas['p']='category';
                $category_name = $this->input->post('category_name');
               
                $newfilename = rand(1000, 9999) . "_" . str_replace($this->replace_charactors, '_', trim($_FILES['userfile_banner']['name']));
                $upload_result = handle_file_upload('userfile_banner', $this->category_path, $allowed_types, '', $newfilename);
                if(empty($upload_result['upload_data']['error'])){
                    
                }
                else{ 
                        $newfilename = $old_image;
                }
            
                }
                else{
                    $newfilename='NULL';
                }
            
               $category_name=$this->input->post('category_name');
               $fields=array(
                'tv_category_name'=>$category_name,
                'tv_category_type'=>$type,
                'tv_category_image'=>$newfilename,
                'tv_category_created_at'=>date('Y-m-d h:i:s')
            );
            $name=$category_name;
        }
        if($type=='sub_category'){
            
            $category_id=$this->input->post('category');
          
            $subcategory_name=$this->input->post('sub_category_name');
            $fields=array(
                'tv_category_name'=>$subcategory_name,
                'tv_category_parent_id'=>$category_id,
                'tv_category_type'=>$type,
                'tv_category_created_at'=>date('Y-m-d h:i:s')
            );
            $name=$subcategory_name;
        }
        if($type=='model'){
            $subcategory_id=$this->input->post('subcategory');
          
            $model_name=$this->input->post('model_name');
            $fields=array(
                'tv_category_name'=>$model_name,
                'tv_category_parent_id'=>$subcategory_id,
                'tv_category_type'=>$type,
                'tv_category_created_at'=>date('Y-m-d h:i:s')
            );
            $name=$model_name;
        }
       
            $res= $this->model->insert_data('tv_category',$fields); 
            // $data['type']=$type;
            if($res) {
                $this->session->set_flashdata('success_msg', 'Insertion of '.$type.' successful!');
                redirect('main_item/'.$type);
                  
             }else{
                $this->session->set_flashdata('error_msg', 'Problem to insert '.$type.'!');
                redirect('main_item/add/'.$type);
             }
       

    }
    

    function insert_transport( $id=""){

         $category_name=$this->input->post('category_name');
         $type=$this->input->post('type');
         $fields=array(
            'transport_type_name'=>$category_name,
            'transport_type_created_at'=>date('Y-m-d h:i:s')
           );

        if(!empty($id)){
            $res= $this->model->alter('transport_types', $condi,$fields); 
        }
        else{
           
            $condi=array('transport_type_id'=>$id);
            $res= $this->model->insert_data('transport_types',$fields); 
           
        }
        $data['type']=$type;
       
          $name=$category_name;  
        if($res) {
            $condi=array('transport_type_delete'=>0);
            $select=array('transport_type_id','transport_type_name', 'transport_type_status','transport_type_created_at');
            $data['table_rows']=$this->model->get_all_by_order("transport_types",$select, $condi,'transport_type_id','DESC');
          
            $data['success_msg']="Successfully Inserted  ".$name;
            
      }else{
        $data['error_msg']="Problem to Insert data";
      }
     
        $response=$this->load->view('main_item/ajax_main',$data,TRUE);
        echo json_encode($response);
 

        
           

    }

    function edit(){
        //$type=$this->input->post('type');
      $type=$this->uri->segment(3);
      $pri_id=$this->uri->segment(4);
     
       if($type=='category'){
        $condi=array('tv_category_id'=>$pri_id);
        $select=array('tv_category_name','tv_category_image');
        $row=$this->model->get_row_by_id('tv_category', $select, $condi);
        $datas['image_path']=$this->category_path;

       }
        if($type=='sub_category'){
            $condi=array('tv_category_id'=>$pri_id);
            $select=array('tv_category_name','tv_category_parent_id');
            $row=$this->model->get_row_by_id('tv_category', $select, $condi);
        
            $condi=array('tv_category_delete'=>0, 'tv_category_status'=>1,'tv_category_type'=>'category');
            $select=array('tv_category_id','tv_category_name', 'tv_category_status','tv_category_parent_id','tv_category_created_at');
            $datas['category_rows']=$this->model->get_all("tv_category",$select, $condi);

        }
        if($type=='transport'){
            $transport_id=$pri_id;
            $condi=array('transport_type_id'=>$transport_id);
            $select=array('transport_type_name');
            $row=$this->model->get_row_by_id('transport_types', $select, $condi);
        }
        if($type=='model'){
            $condi=array('tv_category_id'=>$pri_id);
            $select=array('tv_category_name','tv_category_parent_id');
            $row=$this->model->get_row_by_id('tv_category', $select, $condi);
           
            $c=array('tv_category_id'=>$row->tv_category_parent_id);
            $sub_cate_row=$this->model->get_row_by_id('tv_category', $select, $c);
        
            $cat_condi=array('tv_category_delete'=>0, 'tv_category_status'=>1,'tv_category_type'=>'category');
            $cat_select=array('tv_category_id','tv_category_name', 'tv_category_status','tv_category_parent_id','tv_category_created_at');
            $category_rows=$this->model->get_all("tv_category",$cat_select, $cat_condi);

            $sub_condi=array('tv_category_delete'=>0, 'tv_category_status'=>1,'tv_category_type'=>'subcategory');
            $sub_select=array('tv_category_id','tv_category_name', 'tv_category_status','tv_category_parent_id','tv_category_created_at');
            $sub_category_rows=$this->model->get_all("tv_category",$sub_select, $sub_condi);

            $category_id=$sub_cate_row->tv_category_parent_id;
            $datas['category_id']=$category_id;
            $datas['category_rows']=$category_rows;
            $datas['sub_category_rows']=$sub_category_rows;
        }
        $datas['row']=$row;
        $datas['type']=$type;   
        $datas['pri_id']=$pri_id;  
        $this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('main_item/edit',$datas);
        $this->load->view('layout/footer_view');
       
       
    }

    function update(){
        $type=$this->input->post('type');
        $id=$this->input->post('pri_id'); 
        switch($type){
            case 'category':
                $old_image=$this->input->post('old_image');
                $id=$this->input->post('pri_id');
                $condi=array('tv_category_id'=>$id);
                //----------------------------------------Banner----------------------------->
              if (!empty($_FILES['userfile_banner']['name']) ) {    
               
                $allowed_types = 'jpg|jpeg|png|gif';
                    $datas['p']='category';
                $category_name = $this->input->post('category_name');
                $newfilename = rand(1000, 9999) . "_" . str_replace($this->replace_charactors, '_', trim($_FILES['userfile_banner']['name']));
                $upload_result = handle_file_upload('userfile_banner', $this->category_path, $allowed_types, '', $newfilename);
              
                if(empty($upload_result['upload_data']['error'])){
                    
                }
                else{ 
                        $newfilename = $old_image;
                }
            
            }
            else{
                if(!empty($old_image))
                {
                    $newfilename = $old_image; 
                }
                else{ $newfilename='NULL';}
                  
            }
            
               $category_name=$this->input->post('category_name');
               $fields=array(
                'tv_category_name'=>$category_name,
                'tv_category_type'=>$type,
                'tv_category_image'=>$newfilename,
                'tv_category_updated_at'=>date('Y-m-d h:i:s'));
               // print_r($fields);exit;
                $this->model->alter('tv_category', $condi, $fields);
                redirect('main_item/'.$type);
              
                    break;

            case 'sub_category';
                    $sub_category_name=$this->input->post('sub_category_name');
                    $category_id=$this->input->post('category');
                   
                
                    $condi=array('tv_category_id'=>$id);
                    $fields=array(
                        'tv_category_name'=>$sub_category_name,
                        'tv_category_parent_id'=>$category_id
                    );
                  
                    $this->model->alter('tv_category', $condi, $fields);
                    redirect('main_item/'.$type);
                   
                    break;
            case 'transport':

                $category_name=$this->input->post('category_name');
                $condi=array('transport_type_id'=>$id);
                $fields=array('transport_type_name'=>$category_name);
                $this->model->alter('transport_types', $condi, $fields);
                redirect('main_item/'.$type);
                // $row=$this->model->get_row_by_id('transport_types', array('transport_type_name'), $condi);
                // if ($row) {
                //         echo json_encode(array(
                //     'success' => true,
                //     'name' => $row->transport_type_name
                // ));
                // } 
                    break;
                case 'model';
                    $model_name=$this->input->post('model_name');
                    $sub_category=$this->input->post('subcategory');//sub category id
                  
                    $category_id=$this->input->post('cat_id');
                
                    $condi=array('tv_category_id'=>$id);
                    $fields=array(
                        'tv_category_name'=>$model_name,
                        'tv_category_parent_id'=>$sub_category
                    );
                  
                    $this->model->alter('tv_category', $condi, $fields);
                    redirect('main_item/'.$type);
                    break;
        }
       
    }

    function get_options(){
        $id=$this->input->post('pri_id');
        $type=$this->input->post('type');
        $condi=array('tv_category_status'=>1, 'tv_category_delete'=>0,'tv_category_parent_id'=>$id);
        $select=array('tv_category_id','tv_category_name');
        $data['subcategory']=$this->model->get_all_by_order('tv_category', $select, $condi, 'tv_category_id', 'DESC');
        $response = $this->load->view('main_item/ajax_select', $data, TRUE);
        echo $response; 

    }

    function status(){
      
       $id= $this->uri->segment(3);
       $curr_status= $this->uri->segment(4);
        $type=$this->uri->segment(5);
        
        switch($type){

            case 'category':
                if($curr_status=='1'){
                    $field=array('tv_category_status'=>0);
                }
                else{
                    $field=array('tv_category_status'=>1);
                }
                $condi=array('tv_category_id'=> $id);
                $this->model->alter('tv_category', $condi, $field);
                $this->session->set_flashdata('success_msg', 'Status Updated successfully.');
                redirect('main_item/category');
                break;

            case 'subcategory':
               
                if($curr_status=='1'){
                    $field=array('tv_category_status'=>'0');
                }
                else{
                    $field=array('tv_category_status'=>'1');
                }
               
                $condi=array('tv_category_id'=> $id);
                $res= $this->model->alter('tv_category', $condi, $field);
                $this->session->set_flashdata('success_msg', 'Status Updated successfully.');
                redirect('main_item/sub_category');
                break;

            case 'vehicle_model':
               
                if($curr_status=='1'){
                    $field=array('tv_category_status'=>0);
                }
                else{
                    $field=array('tv_category_status'=>1);
                } 
                $condi=array('tv_category_id'=> $id);
                $this->model->alter('tv_category', $condi, $field);
                $this->session->set_flashdata('success_msg', 'Status Updated successfully.');
                redirect('main_item/model');
                break;

        
       
            case 'transport':
            
                if($curr_status=='1'){
                        $field=array('transport_type_status'=>0);
                }
                else{
                    $field=array('transport_type_status'=>1);
                }
                $condi=array('transport_type_id'=> $id);
                $this->model->alter('transport_types', $condi, $field);
                $this->session->set_flashdata('success_msg', 'Status Updated successfully.');
                redirect('main_item/transport');
                break;
            }

    }
// ---i_am_here---
    function drop(){
        $type=$this->uri->segment(4);
        $pri_id=$this->uri->segment(3); 
       
        if($type=='category'){
                $condi=array('tv_category_id'=>$pri_id);
                $table='tv_category';
                $fields=array('tv_category_delete'=>'1');
                $url='main_item/category';
                $ck=array('tv_category_parent_id'=>$pri_id , 'tv_category_delete'=>'0');
               $r= $this->model->check_exists('tv_category',$ck);
              
                 $check_condi=array('vehicle_category_id'=>$pri_id);
                 $r1=$this->model->check_exists('vehicles',$check_condi);
                
        }
        if($type=='subcategory'){
            $condi=array('tv_category_id'=>$pri_id);
            $table='tv_category';
            $fields=array('tv_category_delete'=>'1');
            $url='main_item/sub_category';
            $ck=array('tv_category_parent_id'=>$pri_id , 'tv_category_delete'=>'0');
             $r= $this->model->check_exists('tv_category',$ck);
              print_r($r);exit;
           
        }
        if($type=='vehicle_model'){
            $table='tv_category';
            $condi=array('tv_category_id'=>$pri_id);
            $fields=array('tv_category_delete'=>'1');
            $url='main_item/model';
             $check_condi=array('vehicle_sub_subcategory_id'=>$pri_id);
            $r1=$this->model->check_exists('vehicles',$check_condi);
            $r=0;
        }
              
           if($type=='transport')
           {
            $table='transport_types';
            $condi=array('transport_type_id'=>$pri_id);
            $fields=array('transport_type_delete'=>'1');
            $url='main_item/transport';
             $check_condi=array('vehicle_transmission_type'=>$pri_id);
            $r1=$this->model->check_exists('vehicles',$check_condi);
            $r=0;
           }

          if($r>0){
                    $this->session->set_flashdata('error_msg', 'Problem to delete! which relates to Another category .');  
            }
            else{
               
                if($r1 > 0){
                      $this->session->set_flashdata('error_msg', 'Problem to delete Which relates to activities .');
                       
                }
                else{
                        $this->model->alter($table, $condi, $fields);
                        $this->session->set_flashdata('success_msg', 'Deleted successfully.');
                }
            }
        redirect($url);
           
           
         
    }
    
    function language_converter(){
        $language=$this->input->post('by_id');
        $url=$this->input->post('url');
        $this->session->set_userdata('site_lang', $language);
       
    }


}
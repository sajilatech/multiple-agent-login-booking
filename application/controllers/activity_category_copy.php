<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class activity_category extends CI_Controller 
{
		
        var $per_page=10;
          var $basepath = "../b2c/dev/uploads/";
         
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
      
    }

    function category(){
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
      $datas['allowed_types']=$this->extarray;
		$datas['title']='Activity';
		$condi=array('activity_category_delete'=>0, 'activity_category_type'=>'category');
        $select=array('activity_category_id','activity_category_name', 'activity_category_status','activity_category_created_at ');
        $datas['table_rows']=$this->model->get_all_by_order("activity_category",$select, $condi,'activity_category_id','DESC');
       
		$this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('activity_category/category',$datas);
        $this->load->view('layout/footer_view');
    }

    function sub_category(){
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
       
		$datas['title']='Activity';
		$condi=array('activity_category_delete'=>0, 'activity_category_status'=>1,'activity_category_type'=>'category');
        $select=array('activity_category_id','activity_category_name', 'activity_category_status','activity_category_parent_id','activity_category_created_at');
        $datas['category_rows']=$this->model->get_all("activity_category",$select, $condi);

        $condi2=array('activity_category_delete'=>0, 'activity_category_type'=>'subcategory');
        $datas['table_rows']=$this->model->get_all("activity_category",$select, $condi2);
		$this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('activity_category/subcategory',$datas);
        $this->load->view('layout/footer_view');
    }

    function add() {
        $type = $this->input->post('type');
    
        if ($type == 'category') {
            $path = '../b2c/dev/uploads/activity_category/';
            $allowed_types = 'jpg|jpeg|png|gif';
            
            $category_name = $this->input->post('category_name');
            $newfilename = rand(1000, 9999) . "_" . $_FILES['userfile_feature']['name'];
    
            $upload_result = handle_file_upload('userfile_feature', $path, $allowed_types, '', $newfilename);
            
            if (isset($upload_result['error'])) {
                echo json_encode(['status' => 'error', 'message' => $upload_result['error']]);
                return; 
            } else {
                $upload_data = $upload_result['upload_data'];
                $file_name = $upload_data['file_name'];
            }
    
            $fields = array(
                'activity_category_name' => $category_name,
                'activity_category_image' => $file_name,
                'activity_category_type' => $type,
                'activity_category_created_at' => date('Y-m-d H:i:s'),
                'activity_category_parent_id' => 0 
            );
            $name = $category_name; 
    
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
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid category type']);
            return;
        }
    
        $res = $this->model->insert_data('activity_category', $fields);
    
        $data['type'] = $type;
        if ($res) {
            $select = array('activity_category_name', 'activity_category_status', 'activity_category_id', 'activity_category_created_at', 'activity_category_parent_id');
            $condi = array('activity_category_type' => $type, 'activity_category_delete' => 0);
            $data['table_rows'] = $this->model->get_all_by_order('activity_category', $select, $condi, 'activity_category_id', 'DESC');
          
            $data['success_msg'] = "Successfully Inserted the " . $name;
        } else {
            $data['error_msg'] = "Problem inserting data";
        }
    
        $response = $this->load->view('activity_category/ajax_main', $data, TRUE);
        echo json_encode($response);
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
                $category_name=$this->input->post('category_name');
                $condi=array('activity_category_id'=>$id);
                $fields=array('activity_category_name'=>$category_name);
                $this->model->alter('activity_category', $condi, $fields);
                $row=$this->model->get_row_by_id('activity_category', array('activity_category_name'), $condi);
                if ($row) {
                        echo json_encode(array(
                    'success' => true,
                    'activity_category_name' => $row->activity_category_name
                ));
                } 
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
                        else{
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
                                $condi=array('activity_category_id'=>$pri_id);
                                $table='activity_category';
                                $fields=array('activity_category_delete'=>'1');
                                $url='activity_category/category';
                                
                        }
                        if($type=='subcategory'){
                            $condi=array('activity_category_id'=>$pri_id);
                            $table='activity_category';
                            $fields=array('activity_category_delete'=>'1');
                            $url='activity_category/sub_category';
                        }

                        $this->model->alter($table, $condi, $fields);
                        $this->session->set_flashdata('success_msg', 'Deleted successfully.');
                        redirect($url);
                    
                }        
}
    ?>
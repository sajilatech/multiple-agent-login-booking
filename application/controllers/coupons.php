<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');



class Coupons extends CI_Controller 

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
        var $admin_login;
        var  $filtered_modules;
        var $modules;


	public function __construct()

	{

		parent::__construct();

       

        $this->load->model('common_model','model');

        $this->load->library('form_validation');

		$this->load->model('admin_model');

       

        $this->load->helper('file_helper');

        $this->load->helper('pagination_helper');

		$this->load->helper('url');
        $this->load->helper('custom');
        $language = $this->session->userdata('site_lang') ?? 'english';

        $this->lang->load('sidemenu', $language);

        $this->lang->load('common', $language);

        $this->lang->load('activity', $language);
        $this->title='Coupons';
        $this->per_page=10;
        
		    $this->modules = modules_listing();

                $this->filtered_modules = array_filter($this->modules, function($module) {
                    return isset($module['id']) && !in_array($module['id'], [5, 6, 7]);
                });
                
                $this->filtered_modules = array_values($this->filtered_modules); 
    }

    function index(){ 

    	if(!$this->session->userdata('mazaya_in'))
			{
			redirect('madmin/index','refresh');
			}
		
		    $admin=$this->session->userdata('mazaya_in');

         
         $agent_id=get_main_agent_id();
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        if($admin['admin_type']=='admin'){
               	$condi=array(
                'coupons_code.delete'=>'0'            
                
            );
               
            }
            else{
               $done_by=$agent_id;
             
               	$condi=array(
                'coupons_code.delete'=>'0',            
                'coupons.done_by'=>$done_by
                );
            }
           
        $datas['adm']=$admin;
        $datas['title']=$this->title;
        $datas['modules_listing_array']=$this->filtered_modules;
        $datas['discount_type_array']=discount_type();
       
        $condi_agent=array('deleted_status'=>0, 'agent_status'=>1,'agent_type'=>1);
            $datas['agent_rows']=$this->model->get_all('m_agent', array('agent_id','agent_name'), $condi_agent);
        $select = array(
            'coupons_code.coupon_code_id',
            'coupons_code.coupon_id',
            'coupons_code.coupon_code',
            'coupons_code.no_times_use',
            'coupons_code.limit',
           'coupons_code.status',
          'coupons_code.module_primary_id',
         'coupons.done_by',
           'coupons_code.expiry_date'
        ); 
      
        $join_condition = 'coupons.coupon_id = coupons_code.coupon_id';
        $row=$this->model->get_all_by_order_join('coupons_code',array('coupons_code.coupon_code_id'), $condi,'coupons',$join_condition,'LEFT','coupons_code.coupon_code_id','DESC');
        $count=count($row);
        $datas['links']=get_pagination(base_url(). "coupons/ajax_list/", $count, $this->per_page, 3);
        $get_pagination_result=$this->model->pagination_get_all_join('coupons_code', $select, $condi,'coupons',$join_condition,'LEFT', $this->per_page, $page,'coupon_code_id','DESC');
        $datas['table_rows']=$get_pagination_result;

       $this->load->view('layout/header_view', $datas);
        $this->load->view('coupons/index', $datas);
        $this->load->view('layout/footer_view');

    }

    

    function ajax_list()
    {

         	if(!$this->session->userdata('mazaya_in'))
			{
			redirect('madmin/index','refresh');
			}
		
		    $admin=$this->session->userdata('mazaya_in');

         
         $agent_id=get_main_agent_id();
         $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
          $condi_agent=array('deleted_status'=>0, 'agent_status'=>1,'agent_type'=>1);
            $datas['agent_rows']=$this->model->get_all('m_agent', array('agent_id','agent_name'), $condi_agent);
       if($admin['admin_type']=='admin'){
               	$condi=array(
                'coupons_code.delete'=>'0'            
                
            );
               
            }
            else{
               $done_by=$agent_id;
             
               	$condi=array(
                'coupons_code.delete'=>'0',            
                'coupons.done_by'=>$done_by
                );
            }
        $datas['adm']=$admin;
        $datas['title']=$this->title;
      $datas['modules_listing_array']=$this->filtered_modules; 
        $datas['discount_type_array']=discount_type();
       

        $select = array(
            'coupons_code.coupon_code_id',
            'coupons_code.coupon_id',
            'coupons_code.coupon_code',
            'coupons_code.no_times_use',
            'coupons_code.limit',
           'coupons_code.status',
          'coupons_code.module_primary_id',
           'coupons_code.expiry_date',
           'coupons.done_by'
        ); 
      
        $join_condition = 'coupons.coupon_id = coupons_code.coupon_id';
        $row=$this->model->get_all_by_order_join('coupons_code',array('coupons_code.coupon_code_id'), $condi,'coupons',$join_condition,'LEFT','coupons_code.coupon_code_id','DESC');
        $count=count($row);
        $datas['links']=get_pagination(base_url(). "coupons/ajax_list/", $count, $this->per_page, 3);
        $get_pagination_result=$this->model->pagination_get_all_join('coupons_code', $select, $condi,'coupons',$join_condition,'LEFT', $this->per_page, $page,'coupon_code_id','DESC');
        $datas['table_rows']=$get_pagination_result;
        
        $this->load->view('coupons/ajax_list',$datas);

    }


        function create(){

          	if(!$this->session->userdata('mazaya_in'))
			{
			redirect('madmin/index','refresh');
			}
		
		    $admin=$this->session->userdata('mazaya_in');
            if($admin['admin_type']=='admin'){
              $done_by=0;
               
            }
            else{
               $done_by=$admin['admin_id'];

            }
            $datas['adm']=$admin;
            $datas['modules_listing_array']=$this->filtered_modules;
            $datas['discount_type_array']=discount_type();
             $datas['no_times_use_array']=no_times_use();
            $datas['title']=$this->title;
            $condi_agent=array('deleted_status'=>0, 'agent_status'=>1,'agent_type'=>1);
            $datas['agent_rows']=$this->model->get_all('m_agent', array('agent_id','agent_name'), $condi_agent);
          
            $this->load->view('layout/header_view', $datas);
            $this->load->view('coupons/add', $datas);
            $this->load->view('layout/footer_view');

        }

        function insert(){
            	if(!$this->session->userdata('mazaya_in'))
			{
			redirect('madmin/index','refresh');
			}
		
		    $admin=$this->session->userdata('mazaya_in');
            $posted_pri_id=0;
            $agent_id=get_main_agent_id();
            if($admin['admin_type']=='admin'){
              $done_by=0;
              $agent_id=$this->input->post('agent_id');
            }
            else{
               $done_by=$agent_id;
               $agent_id=$agent_id;

            }
             $condi_agent=array('deleted_status'=>1, 'agent_status'=>0);
            $datas['agent_rows']=$this->model->get_all('m_agent', array('agent_id','agent_name'), $condi_agent);
            $this->form_validation->set_rules('no_coupons', 'No of Coupons','trim|required|xss_clean');
            $this->form_validation->set_rules('discount_type', 'Discount Type','trim|required|xss_clean');
            $this->form_validation->set_rules('modules', 'Modules','trim|required|xss_clean');
             $this->form_validation->set_rules('no_times_use', 'No. of Usage','trim|required|xss_clean');
             $this->form_validation->set_rules('no_coupons', 'No of Coupons','trim|required|xss_clean');
            $this->form_validation->set_rules('limit', 'Limit of Usage of Coupons','trim|required|xss_clean');
            $this->form_validation->set_rules('expiry_date', 'Expiry Date', 'trim|required|valid_date');
           //  $this->form_validation->set_rules('agent_id', 'Agent','trim|required|xss_clean');
            $datas['no_times_use_array']=no_times_use();
            if($this->form_validation->run() == FALSE) {
                $data['errors']=validation_errors();

                 $this->load->view('layout/header_view',$datas);

                $this->load->view('layout/sidebar_view',$datas);

                $this->load->view('coupons/add',$datas);

                $this->load->view('layout/footer_view');

            }

            else { 
                $number_of_coupons=$this->input->post('no_coupons');
               
                $modules=$this->input->post('modules');
               
              $fields=array(
                        'modules'=>$modules,
                      
                        'description'=>$this->input->post('description'),
                        'discount_type'=>$this->input->post('discount_type'),
                        'discount_value'=>$this->input->post('discount_value'),
                        'agent_id'=>$agent_id,
                        'done_by'=>$done_by,
                        'created_at'=>date('Y-m-d h:i:s')
        
                    );  
                   
                    $coupon_insert_id=$this->model->insert_data('coupons', $fields);
                  
                  //  $coupon_insert_ids=array($coupon_insert_id);
              
                if($modules=='1'){//activity
                        $posted_pri_id=$this->input->post('activity');
                }
                
                for($i=0; $i<$number_of_coupons; $i++){  
                        $created_otp= generate_otp(6);
                       
                        $fields_code=array(
                             'coupon_code'=>$created_otp,
                            
                            'coupon_id'=>$coupon_insert_id, 
                             'no_times_use'=>$this->input->post('no_times_use'),
                            'limit'=>$this->input->post('limit'),
                            'expiry_date'=>$this->input->post('expiry_date'),
                            'module_primary_id'=>$posted_pri_id
                            
                           
                           );
           
                       $code_insert_id=$this->model->insert_data('coupons_code', $fields_code);
                        
                    //   if ($insert_id) {
                    //         $insert_ids[] = $insert_id; //coupon_code_id
                    //     }
                      
                }
               

           
                if( $code_insert_id ) {
                    
                    //  if($modules=='1'){//activity
                    //     $post_activity=$this->input->post('activity');
                        
                       
                        // $activity_condi=array('activity_id'=>$post_activity); 
                        
                        // $get_activity_row=$this->model->get_row_by_id('bv_activities',array('coupons_json'),$activity_condi );
                      
                        
                        //   if(!empty($get_activity_row->coupons_json)  ){
                              
                        //      $old_coupons_arr=json_decode($get_activity_row->coupons_json, true);  
                        //      $mergedArrayCoupons = array_merge($old_coupons_arr, $coupon_insert_ids);
                        //      $coupons_json_insert = json_encode($mergedArrayCoupons);
                        //   }
                        //   else{
                        //       $coupons_json=json_encode($coupon_insert_ids);//coupon_id
                        //      $coupons_json_insert = $coupons_json;
                        //   }
                    
                        // $activity_fields=array('coupons_json'=>$coupons_json_insert);
                       
                        // $this->model->alter('bv_activities',$activity_condi, $activity_fields);
                   // }
                     
                    if($modules=='5'){ //restaurant
                         $branches=$this->input->post('branches');
                         
                         foreach($branches as $br){
                            
                            $br_condi=array('res_branch_id'=>$br); 
                            $get_brank_row=get_row_by_id('res_branch',array('coupons_json'),$br_condi );
                          
                           
                            if(!empty($get_brank_row->coupons_json)  ){
                              
                             $old_coupons_arr=json_decode($get_brank_row->coupons_json, true);  
                             $mergedArrayCoupons = array_merge($old_coupons_arr, $coupon_insert_ids);
                             $coupons_json_insert = json_encode($mergedArrayCoupons);
                          }
                          else{
                               $coupons_json=json_encode($coupon_insert_ids);//coupon_id
                             $coupons_json_insert = $coupons_json;
                          }
                            $br_fields=array('coupons_json'=>$coupons_json_insert);
                            $this->model->alter('res_branch',$br_condi, $br_fields);

                        }
                    }
                    
                    $this->session->set_flashdata('success_msg', 'Coupons Created successfully.');

                    redirect('coupons');

                } else {

                    $this->session->set_flashdata('warning_msg', 'Something went wrong.');

                    redirect('coupons');

                }

        }

    }

     
        function view($id){

            	if(!$this->session->userdata('mazaya_in'))
			{
			redirect('madmin/index','refresh');
			}
		
		    $admin=$this->session->userdata('mazaya_in');
            $datas['adm']=$admin;
            $condi=array('coupon_code_id'=>$id); 

            $select = array(

             'coupon_code_id',
            'coupon_id',
            'modules',
            'discount_type',
            'discount_value',
           'status',
           'expiry_date'

            ); 

           

            $row=$this->model->get_row_by_id('coupons_code',$select, $condi);

            $datas['row']=$row;
            $datas['title']=$this->title;
           $datas['modules_listing_array']=$this->filtered_modules;
            $datas['discount_type_array']=discount_type();
            
            
        
        
        
             $this->load->view('layout/header_view', $datas);

          

            $this->load->view('coupons/view',$datas);

            $this->load->view('layout/footer_view');

        

        }

    function edit($id){

           	if(!$this->session->userdata('mazaya_in'))
			{
			redirect('madmin/index','refresh');
			}
		
		    $admin=$this->session->userdata('mazaya_in');
          
            $datas['adm']=$admin;
            $datas['modules_listing_array']=$this->filtered_modules;
            
            $datas['discount_type_array']=discount_type();
            
             $datas['no_times_use_array']=no_times_use(); 
               $select = array(
                 
            'coupon_code_id',
            'coupon_id',
            'coupon_code',
            'no_times_use',
            'limit',
           'status',
          'module_primary_id',
           'expiry_date'
        ); 
        $condi=array('coupon_code_id'=>$id);
             $datas['row']=$row=$this->model->get_row_by_id('coupons_code',$select, $condi);
            
             $condi2=array('coupon_id'=>$row->coupon_id);
             $select2=array(
                 'modules',
                
                 'description',
                 'discount_type',
                 'discount_value');
             $datas['coupon_row']=$this->model->get_row_by_id('coupons',$select2, $condi2);
            
            
             $select_activity=array(
                        'activity_title',
                        'activity_id'
                    );
                    
               if($admin['admin_type']=='admin'){    
                    $condi_activity=array(
                        'status'=>1,
                        'delete'=>0
                    );
               }
               else{
                    $agent_id=get_main_agent_id();
                     $condi_activity=array(
                         'done_by'=>$agent_id,
                        'status'=>1,
                        'delete'=>0
                    );
               }
                    $activity_rows=$this->model->get_all_by_order('bv_activities',$select_activity, $condi_activity, 'activity_id','ASC');
            $datas['title']=$this->title;
            $datas['activity_rows']=$activity_rows;
         $this->load->view('layout/header_view', $datas);
        $this->load->view('coupons/edit', $datas);
        $this->load->view('layout/footer_view');

        }


        function update(){

            	if(!$this->session->userdata('mazaya_in'))
			{
			redirect('madmin/index','refresh');
			}
		
		    $admin=$this->session->userdata('mazaya_in');
            $datas['adm']=$admin;
            $coupon_code_id=$this->input->post('coupon_code_id');
              $coupon_id=$this->input->post('coupon_id');
             $agent_id=get_main_agent_id();
          
          if($admin['admin_type']=='admin'){
              $done_by=0;
              $agent_id=$this->input->post('agent_id');
            }
            else{
              $done_by=$agent_id;
              $agent_id=$agent_id;

            }
              
           $datas['modules_listing_array']=$this->filtered_modules;
            $datas['discount_type_array']=discount_type();
             $datas['no_times_use_array']=no_times_use();
               $select = array(
                  
            'coupon_code_id',
            'coupon_id',
            'coupon_code',
            'no_times_use',
            'limit',
            'status',
            'module_primary_id',
           'expiry_date'
          
        ); 
        $condi_coupon_code=array('coupon_code_id'=>$coupon_code_id);
             $datas['row']=$row=$this->model->get_row_by_id('coupons_code',$select, $condi_coupon_code);
           
             $condi_main=array('coupon_id'=>$coupon_id);
             $select2=array(
                 'agent_id',
                 'modules',
                 'description',
                 'discount_type',
                 'discount_value');
             $datas['coupon_row']=$this->model->get_row_by_id('coupons',$select2, $condi_main);
             
            $this->form_validation->set_rules('coupon_code', 'Code','trim|required|xss_clean');
              $this->form_validation->set_rules('modules', 'Modules','trim|required|xss_clean');
            $this->form_validation->set_rules('discount_type', 'Discount Type','trim|required|xss_clean');
            $this->form_validation->set_rules('discount_value', 'Discount Value','trim|required|xss_clean');
            $this->form_validation->set_rules('no_times_use', 'No. of Usage','trim|required|xss_clean');
           //  $this->form_validation->set_rules('agent_id', 'Agent/Company','trim|required|xss_clean');
            
            $this->form_validation->set_rules('limit', 'Limit of Usage of Coupons','trim|required|xss_clean');
            $this->form_validation->set_rules('expiry_date', 'Expiry Date', 'trim|required|valid_date');
                if($this->form_validation->run() == FALSE) { 

                    $datas['errors']=validation_errors();

                   $this->load->view('layout/header_view', $datas);
                    $this->load->view('coupons/edit', $datas);
                    $this->load->view('layout/footer_view');

                }

                else { 
           
                   //  $number_of_coupons=$this->input->post('no_coupons');
                    $modules=$this->input->post('modules');
                   
                       if($modules=='1'){
                                $posted_pri_id=$this->input->post('activity');
                        }
                  

                        $fields_code=array(
                             'coupon_code'=>$this->input->post('coupon_code'),
                           
                            'coupon_id'=>$this->input->post('coupon_id'), 
                             'no_times_use'=>$this->input->post('no_times_use'),
                            'limit'=>$this->input->post('limit'),
                            'expiry_date'=>$this->input->post('expiry_date'),
                            'module_primary_id'=>$posted_pri_id
                          
                           
                           );
           
                     $results1= $this->model->alter('coupons_code', $condi_coupon_code, $fields_code);
                    
                 //  if($results1)
                     $fields=array(
                            'modules'=>$modules,
                            'description'=>$this->input->post('description'),
                            'discount_type'=>$this->input->post('discount_type'),
                            'discount_value'=>$this->input->post('discount_value'),
                           //  'agent_id' =>$agent_id,
                            'done_by' =>$done_by,
                            'updated_at'=>date('Y-m-d h:i:s')
            
                        ); 
                        
                   
                     $results=$this->model->alter('coupons', $condi_main, $fields);
                  

                    if( $results ) {

                        $this->session->set_flashdata('success_msg', 'Entries updated successfully.');
                         redirect('coupons');

                       // redirect('coupons/edit'."/".$coupon_code_id);

                    } else {

                        $this->session->set_flashdata('warning_msg', 'Something went wrong.');

                        redirect('coupons/edit'."/".$coupon_code_id);

                    }

                }

        }
        


    	function search_list(){ 

       	if(!$this->session->userdata('mazaya_in'))
			{
			redirect('madmin/index','refresh');
			}
		
		    $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
        $datas['modules_listing_array']=$this->filtered_modules;
        $datas['discount_type_array']=discount_type();
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
// 		if($admin['admin_type']=='admin'){
// 			$done_by=$admin['admin_id'];
// 		}
// 		else {
// 			$done_by=0;
// 		}
		
        if($_POST)
        {
            $modules=$this->input->post('modules');
          
             $pri_id=$this->input->post('pri_id');
              
        		if($modules=='0'){
        		    $modules="";
        		}
                if($admin['admin_type'] =='admin'){
			        $posted_agent=$this->input->post('agent_id');
			        
			            
        		}
        		else{
         		    $posted_agent="";
         		}
   
// 			$date1=$this->input->post('from');
// 			 $date2=$this->input->post('to');
//             $time=date("h:i:s");
//             if ($date1!='')
//             {
//                 $fdate=$date1;
//             }
//             else
//             {
//                 $fdate="";
//             }
           
//             if ($date2!='')
//             {
//                 $tdate=$date2;
//             }
//             else
//             {
//                 $tdate="";
//             }
           
        }
        else
        {
            $modules="";
            $pri_id="";
		$agent== "";
           
        }
        if($modules==""  && $pri_id=="")
        {
            
            $modules=$this->session->userdata("modules");
             $pri_id=$this->session->userdata("pri_id");
             
          //  $fdate=$this->session->userdata("fdate");
           // $tdate=$this->session->userdata("tdate");
        }
        else
        {
              $this->session->set_userdata("pri_id",$pri_id);
            // $this->session->set_userdata("agent",$agent);
            $this->session->set_userdata("modules",$modules);
            // $this->session->set_userdata("fdate",$fdate);
            // $this->session->set_userdata("tdate",$tdate);
           
        }
	
	if($admin['admin_type']=='admin')	{
    	    if($modules==""){
    	         $posted_agent=$this->session->userdata("posted_agent");
    	    }
    	    else{
    	        $posted_agent=$this->session->userdata("posted_agent");
    	    }
    	    
            if($modules!=""   && $pri_id =="" &&  $posted_agent="")
            {
                $con=array(
                 
                  'coupons.modules' => $modules,
    			  'coupons.done_by'=>$done_by,
    			  'coupons.coupons_delete'=>0
    
                );
            }
            else if($modules==""     && $pri_id =="" &&  $posted_agent !="" )
            {
                $con=array(
                 'coupons.coupons_delete'=>0,
    			'coupons.done_by'=>$posted_agent
                );
            

            }
            else if($modules!=""   && $pri_id!="" && $posted_agent !="" )
            {
               $con = array(
                    'coupons.done_by' => $posted_agent,
                    'coupons.modules'                 => $modules,
                    'coupons.coupons_delete'          => 0,
                     'coupons_code.module_primary_id'=>$pri_id
                );
            }
                
            else if($modules==""     && $pri_id!="" && $posted_agent =="")
            {
               $con = array(
                   'coupons_code.module_primary_id'=>$pri_id,
                    'coupons.coupons_delete'          => 0,
                );
            }
            else if($modules !=""     && $pri_id!="" && $posted_agent =="")
            {
               $con = array(
                    'coupons.modules'                 => $modules,
                   'coupons_code.module_primary_id'=>$pri_id,
                    'coupons.coupons_delete'          => 0,
                );
            }
             else if($modules !=""     && $pri_id=="" && $posted_agent !="")
            {
               $con = array(
                    'coupons.modules'                 => $modules,
                   'coupons.done_by' => $posted_agent,
                    'coupons.coupons_delete'          => 0,
                );
            }
                
	}
	else{
	    $company_agent = $agent_id=get_main_agent_id();
	    if($modules!=""    && $pri_id =="")
        {
            
            $con=array(
               
              'coupons.modules' => $modules,
			   'coupons.done_by' => $company_agent,
			  'coupons.coupons_delete'=>0

            );
        }


        else if($modules==""   && $pri_id =="" )
        {
            $con=array(
             'coupons.coupons_delete'=>0,
			'coupons.done_by'=>$company_agent
            );
        }
	   
      
      
       
         else if($modules!=""     && $pri_id!="")
                {
                   $con = array(
                        'coupons.done_by' => $company_agent,
                        'coupons.modules'                 => $modules,
                      
                        'coupons.coupons_delete'          => 0,
                         'coupons_code.module_primary_id'=>$pri_id
                    );
                }
                
            else if($modules==""    && $pri_id!="")
                {
                   $con = array(
                        'coupons.done_by' => $company_agent,
                       'coupons_code.module_primary_id'=>$pri_id,
                        'coupons.coupons_delete'          => 0
                    );
                }
               
	}
          $select = array(
            'coupons_code.coupon_code_id',
            'coupons_code.coupon_id',
            'coupons_code.coupon_code',
            'coupons_code.no_times_use',
            'coupons_code.limit',
           'coupons_code.status',
          'coupons_code.module_primary_id',
         'coupons.done_by',
           'coupons_code.expiry_date'
        ); 
      
        $join_condition = 'coupons.coupon_id = coupons_code.coupon_id';
        $row=$this->model->get_all_by_order_join('coupons_code',array('coupons_code.coupon_code_id'), $con,'coupons',$join_condition,'LEFT','coupons_code.coupon_code_id','DESC');
        
        $count=count($row);
     
        $datas['links']=get_pagination(base_url(). "coupons/search_list/", $count, $this->per_page, 3);
        $get_pagination_result=$this->model->pagination_get_all_join('coupons_code', $select, $con,'coupons',$join_condition,'LEFT', $this->per_page, $page,'coupon_code_id','DESC');
        
       
        $datas['table_rows']=$get_pagination_result;
        $this->load->view('coupons/ajax_list', $datas);

    }

    

     function status($id, $status){

        $condi=array('coupon_code_id'=>$id);

        if($status=='0'){

            $field=array('status'=>1);	

        }

        else{

            $field=array('status'=>0);		

        }

      $res=  $this->model->alter('coupons_code',$condi ,$field);
          if($res){
            $this->session->set_flashdata('success_msg', 'Entries updated successfully.');
            redirect('coupons');
          }
          else{
               $this->session->set_flashdata('warning_msg', 'Something went wrong.');
               redirect('coupons');
          }

        

    }

    

    function drop($id='')

    {

        if(!$this->session->userdata('mazaya_in'))

        {

            redirect('madmin/index','refresh');

        }

        $admin=$this->session->userdata('mazaya_in');

        $datas['adm']=$admin;

		

		$data=array('delete '=>1);	

        $condi=array('coupon_code_id'=>$id);

		$result=$this->model->alter('coupons_code',$condi, $data);

		if($result) {

			$this->session->set_flashdata('success_msg', 'Deleted Successfully');

			redirect('coupons');

		}else {

			$this->session->set_flashdata('warning_msg', 'Something went wrong.');

			redirect('coupons');

		}

	}


    function ajax_modules(){
         	if(!$this->session->userdata('mazaya_in'))
			{
			redirect('madmin/index','refresh');
			}
		
		    $admin=$this->session->userdata('mazaya_in');
		   
       $by_id=$this->input->post('by_id');
        $mod=$this->input->post('mod');
    
        switch($mod){
            case 'modules':
                    $data['module']=$by_id;
                    if($by_id=='1'){
                        $data['temp']='activity';
                       
                       
                        if($admin['admin_type']=='admin'){
                            $condi=array(
                                'status'=>1,
                                'delete'=>0
                            );
                        }
                        else{
                             $agent_id=get_main_agent_id();
                              $condi=array(
                                  'done_by'=>$agent_id,
                                'status'=>1,
                                'delete'=>0
                            );
                        }
                         $select=array(
                            'activity_title',
                            'activity_id'
                        );
                      
                        $activity_rows=$this->model->get_all_by_order('bv_activities',$select, $condi, 'activity_id','ASC');
                  
                        $data['activity_rows']=$activity_rows;
                         
                       
    
                    }
                    if($by_id=='5'){
                        $data['temp']='restaurant';
                        $select=array(
                            'res_name',
                            'res_id'
                        );
                        $condi=array(
                            'res_status'=>1,
                            'res_delete'=>0
                        );
                        $restaurant_rows=$this->model->get_all_by_order('restaurants',$select, $condi, 'res_id','ASC');
                       
                        $data['restaurant_rows']=$restaurant_rows;
                       
    
                    }
                $this->load->view('coupons/ajax_module', $data);
                break;

                case 'branches':
                  
                    $data['temp']='branches';
                        $condi=array(
                            'res_restaurant_id'=>$by_id,
                            'res_branch_delete'=>'0',
                            'res_branch_status'=>'1'
                        );
                        $select=array('res_branch_address','res_city','res_country','res_branch_id');
                        $data['branch_rows']=$this->model->get_all_by_order('res_branch',$select, $condi, 'res_branch_id','ASC');
                       
                        $this->load->view('coupons/ajax_module', $data);

                    break;
        }


    }

    // function create_otp(){
    //    $created_otp= generate_otp(6);
    //   $data['created_otp']=$created_otp;
    //   $this->load->view('coupons/ajax_input_otp', $data);

    // }

    


    
//function close
        

}
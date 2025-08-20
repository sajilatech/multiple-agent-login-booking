<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Madmin extends CI_Controller //Anoopa
{
	private $category = 1;
	private $currency = 'NGN';
	private $language = 'english';
	public function __construct()
	{
		parent::__construct();
		
		$this->load->library('form_validation');
		$this->load->model('admin_model');
		$this->load->model('dashboard_model');
		$this->load->model('common_model');
		//$this->load->model('agent_model');
		//$this->load->model('booking_model');
		//$this->load->model('admin_model_b2c');
		$this->load->library("pagination");
		$language = $this->session->userdata('site_lang') ?? 'english';
	    $this->lang->load('sidemenu', $language);
        $this->lang->load('common', $language);
        $this->lang->load('activity', $language);
		$this->clear_cache();	
	}
	//indexing function from login page
	function index()
	{
		if($this->session->userdata('mazaya_in'))
		{
				
			redirect('madmin/dashboard','refresh');
		}
		else
		{
			$this->form_validation->set_rules('name', 'Name', 'trim|required|xss_clean');
			$this->form_validation->set_rules('password', 'Password','trim|required|xss_clean|callback_check_database');		
			
			if($this->form_validation->run() == FALSE)
			{	
				$datas['val']="";
				$datas['value']=0;
				$admin=$this->session->userdata('mazaya_in');					
				$datas['adm']=$admin;	
				$this->load->view('login/login',$datas);
			}
			else
			{ $sess_array = array();
				$name =$this->input->post("name");
				$password =md5($this->input->post("password"));
				
				$con=array(
					'a_status'=>'1',
				'a_login_name'=> $name,
				'a_password'=>$password
					);
				$result = $this->admin_model->login('m_admin', $con);
				
				// echo "<pre>";print_r($this->db->last_query());die;
				if($result ==0)
				{
					$datas['val']="";
					$datas['value']=1;
					$datas['msg']="incorrect username or password";
					$admin=$this->session->userdata('mazaya_in');					
					$datas['adm']=$admin;	
					$this->load->view('login/login',$datas);
				}
				else
				{
					$dt=date("Y-m-d");
					$time=date("H:i");
					if (isset($_SERVER['HTTP_CLIENT_IP']))
					{
				        $ip = $_SERVER['HTTP_CLIENT_IP'];
				    }
				    else if(isset($_SERVER['HTTP_X_FORWARDED_FOR']))
				    {
				        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
				    }
				    else if(isset($_SERVER['HTTP_X_FORWARDED']))
				    {
				        $ip = $_SERVER['HTTP_X_FORWARDED'];
				    }
				    else if(isset($_SERVER['HTTP_FORWARDED_FOR']))
				    {
				        $ip = $_SERVER['HTTP_FORWARDED_FOR'];
				    }
				    else if(isset($_SERVER['HTTP_FORWARDED']))
				    {
				        $ip = $_SERVER['HTTP_FORWARDED'];
				    }
				    else if(isset($_SERVER['REMOTE_ADDR']))
				    {
				        $ip = $_SERVER['REMOTE_ADDR'];
				    }
				    else
				    {
				        $ip = "0.0.0.0";
				    }
					
					
					$result=$row; 
						$sess_array = array(
							'admin_id' => $row->admin_id,
							'admin_name' => $row->a_employee_name, 
								 'admin_logid'=>$row->a_login_name,
								  'admin_email' => $row->a_email,
								  'admin_type'=>'admin',
								   'ip_addrs' => $ip);
						
						$this->session->set_userdata('mazaya_in', $sess_array);
						$admin=$this->session->userdata('mazaya_in');
						
						$datas['adm']=$admin;
						
						$postdata=array(
						    'admin_login_name'=>$row->a_login_name,
						    'admin_type'=>'admin',
						    'admin_name'=>$row->a_employee_name,
						    'login_date'=>$dt,
						    'login_time'=>$time,
						    'ip_address'=>$ip
						    );
						$this->admin_model->insert("m_staff_login_history",$postdata);
						$this->setup_session();	
					
						redirect('madmin/dashboard','refresh');
				}// result 0
			}//validation
		}
	}
	//dashboard view

	// function agent_login(){
	// 	$datas['title']='Login';  
    //     $datas['links'] =$links;

	  
	// 	$this->load->view('login/agent_login',$datas);
		

	// }

	
	
	function dashboard()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin = $this->session->userdata('mazaya_in');
		if ($admin['admin_type'] == 'admin') {
			$done_by = 0;

		} else {
			$done_by = $this->get_agent_company_id();
		}
		$condi = array('agent_id' => $done_by);
		$select = array(
			'booking_id',
			'participant_details',
			'booking_date',
			'activity_id',
			'Reservation_id',
			'booking_status',
			'refund_status',
			'user_id',
			'agent_id',
			'bk_price'
		);
		$bookList = $this->dashboard_model->get_all_by_order('activity_booking', $select, $condi, 'booking_id', 'DESC', 2);
		$datas['bookList'] = $bookList;
		$admin=$this->session->userdata('mazaya_in');
		$all_status = [1,2,3];
		$datas['upcoming_bookings'] = $upcoming_bookings =  $this->dashboard_model->total_bookings([1], false, $done_by, true);
		$datas['total_bookings'] =  $current_bookings = $this->dashboard_model->total_bookings($all_status,false, $done_by, true);
		$datas['total_activities_active'] = $this->dashboard_model->total_activities(1, $done_by, true);
		$datas['total_activities_inactive'] = $this->dashboard_model->total_activities(0, $done_by, true);
		$datas['total_payments'] =  $this->dashboard_model->total_payments(false,$done_by, true);
		$last_month_total_bookings = $this->dashboard_model->total_bookings($all_status, true, $done_by, true);
		$datas['last_month_booking_percent'] = $this->calculate_percent($last_month_total_bookings, $current_bookings);
		$weekly_bookings_array =  $this->dashboard_model->get_weekly_booking_report($done_by, true);
		$datas['weekly_bookings'] = json_encode($weekly_bookings_array);
		$datas['adm']=$admin;
		//$condition = "(done_by = ".$admin.")";
		$datas['vendor_admin']=$admin['admin_type'];
		$datas['agent_type_array']=agent_type();
		$datas['login_name']=$admin['admin_id'];
		$datas['title']="Dashboard";
		$datas['admin_type']=$admin['admin_type'];
		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view', $datas);
		$this->load->view('dashboard/dashboard',$datas);
		// $this->load->view('dashboard/dashboardNew',$datas);   //old dashboard view
		//$this->load->view('dashboard/footer_dashboard',$data);
		$this->load->view('layout/footer_view');
	}
	
	
	function calculate_percent($last_month, $current_month){
		if($last_month != 0){
			$percent = (($current_month - $last_month) / $last_month) * 100;
		} else {
			$percent = 0;
		}
		return round($percent); // returns positive or negative value
	}
	
	
	
	function get_agent_company_id(){
    
		if(!$this->session->userdata('mazaya_in')) {
            redirect('madmin/index', 'refresh');
        }
		
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;	
    switch($admin['admin_type']){
        case '1':
            $done_by=$admin['admin_id'];
            return $done_by;
            break;

        case '2':
            $agent_condi=array('agent_id'=>$admin['admin_id']);
            $agent_select=array('agent_parent_id');
            $get_agent_row=$this->common_model->get_row_by_id('m_agent', $agent_select, $agent_condi);
            $done_by=$get_agent_row->agent_parent_id;
            return $done_by;
            break;
        case '3':
                $agent_sub_condi=array('agent_id'=>$admin['admin_id']);
                $agent_sub_select=array('agent_parent_id','agent_type');
                $get_agent_sub_row=$this->common_model->get_row_by_id('m_agent', $agent_sub_select, $agent_sub_condi);//get editor row , and parent id  
                
               // if( $get_agent_sub_row->agent_type !='1'){ 
                    $agent_condi=array('agent_id'=>$get_agent_sub_row->agent_parent_id);
                    $agent_select=array('agent_parent_id','agent_type');
                //get editor parent id row and type
                    $get_agent_row=$this->common_model->get_row_by_id('m_agent', $agent_select, $agent_condi);//get super admin id
                
                 if( $get_agent_row->agent_type !='1'){// parent user_type
                     $agent_super_condi=array('agent_id'=>$get_agent_row->agent_parent_id);
                    $get_agent_super_row=$this->common_model->get_row_by_id('m_agent', array('agent_parent_id'), $agent_super_condi);
                     $done_by=$get_agent_super_row->agent_parent_id;
                
                }
                else{
                    $done_by=$get_agent_row->agent_parent_id;
                }
                   
                return $done_by;
            break;
    }
   
}
	
	
	//Auto generate Password
	public function generate_password($length = 8, $complex=3)
	{
		$min = "abcdefghijklmnopqrstuvwxyz";
		$num = "0123456789";
		$maj = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
		$symb = "!@#$%^&*()_-=+;:,.?";
		$chars = $min;
		if ($complex >= 2) { $chars .= $num; }
		if ($complex >= 3) { $chars .= $maj; }
		if ($complex >= 4) { $chars .= $symb; }
		$password = substr( str_shuffle( $chars ), 0, $length );
		return $password;
	}
	//Forget Password
	public function forget_mail()
	{
		if($this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		else
		{ 
			$this->form_validation->set_rules('mail', 'E-mail', 'trim|required|valid_email|xss_clean');
			if($this->form_validation->run() == FALSE)
			{
				$data['val']="";
				$data['err']="";
				$this->load->view('login/forget_pswd',$data);
			}
			else
			{
				$mail =$this->input->post("mail");
				$cond= "(a_email='$mail' )";
				$pass=$this->generate_password(8);
				$pswd=md5($pass);
				$postdata=array("a_password"=>$pswd);
				$result = $this->admin_model->updatedata("m_admin",$postdata,$cond);
				if($this->db->affected_rows()>0)
				{
					$obj = array(
						'pass'=>$pass,
					);
					
					$to = $mail;
					$subject = "Swingi Midoffice Password" .date('Y:m:d H:i:s');

					$message = $this->load->view('login/forget_mail',$obj,TRUE);

					// Always set content-type when sending HTML email
					$headers = "MIME-Version: 1.0" . "\r\n";
					$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

					// More headers
					$headers .= 'From: <info@swingi.com>' . "\r\n";
					//$headers .= 'Cc: jizankk@gmail.com' . "\r\n";

					mail($to,$subject,$message,$headers);
					$this->session->set_flashdata('success_msg', 'Email Sent successfully');
					redirect('madmin/index');
					
				}
				else
				{
					$data['val']=0;
					$data['err']="Incorrect E-mail";
					$this->load->view('login/forget_pswd',$data);	
				}
			}
		}
	}
	
	//State Selection
	public function sta_sel()
	{
		$id=$this->uri->segment(3);
		$cond=array('country_id' => $id);
		$data['sta']=$this->admin_model->fetch2_db("m_state",$cond);
		$this->load->view('administration/state',$data);
	}
	// City Selection
	public function city_sel()
	{
		$id=$this->uri->segment(3);
		$cond=array('state_id' => $id);
		$data['ct']=$this->admin_model->fetch2_db("m_city",$cond);
		$this->load->view('administration/city',$data);
	}
	
	
	
	// Login history search
	public function login_history()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('staff_management/history_search');
		$this->load->view('layout/footer_view');
	}
	
	// done by sreehari
	function setup_session() {
		if ( $this->session->userdata('mazaya_in') ) {
			
			// setup category session
			if ( $this->session->userdata('bv_category') ) {
				$this->category = $this->session->userdata('bv_category');
			} else {
				$this->session->set_userdata('bv_category', $this->category);
			}
			
			// setup currency session
			if ( $this->session->userdata('bv_currency') ) {
				$this->currency = $this->session->userdata('bv_currency');
			} else {
				$this->session->set_userdata('bv_currency', $this->currency);
			}
			
			// setup language session
			if ( $this->session->userdata('bv_language') ) {
				$this->language = $this->session->userdata('bv_language');
			} else {
				$this->session->set_userdata('bv_language', $this->language);
			}
		} else {
			redirect('madmin/index', 'refresh');
		}
    }

	// Logout function
	function logout()
	{    $admin=$this->session->userdata('mazaya_in'); 
		$admin_type=$admin['admin_type'];
    	$this->session->unset_userdata('mazaya_in');
    	$this->session->sess_destroy();
		if($admin_type=='admin'){
			redirect('madmin/index','refresh');
		}
		else{
			redirect('agent','refresh');
		}
		
	}
	function error()
	{
		$this->load->view('layout/header_view');
		$this->load->view('layout/sidebar_view');
		$this->load->view('error');
		$this->load->view('layout/footer_view');
	}
	function clear_cache()//clear session and array if it casched in browser 
    {
        $this->output->set_header("Cache-Control: no-store, no-cache, must-revalidate, no-transform, max-age=0, post-check=0, pre-check=0");
        $this->output->set_header("Pragma: no-cache");
    }
}
<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Dashboard controller V1
 * @author Sathyanand <sathyanand.sysitco@gmail.com>
 */

class Dashboard extends CI_Controller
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
				
			redirect('dashboard/home','refresh');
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


    function home()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('dashboard/index','refresh'); 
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
			'agent_id'
		);
		$bookList = $this->common_model->get_all_by_order('activity_booking', array('booking_id'), $condi, 'booking_id', 'DESC');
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
		$this->load->view('layout/v1/header',$datas);
		// $this->load->view('layout/sidebar_view', $datas);
		$this->load->view('dashboard/v1/dashboard',$datas);
		// $this->load->view('dashboard/dashboardNew',$datas);   //old dashboard view
		//$this->load->view('dashboard/footer_dashboard',$data);
		$this->load->view('layout/v1/footer');
	}
	
	/**
	 * Function to get todays booking
	 * **/
	function get_current_bookings(){
		$admin = $this->session->userdata('mazaya_in');
		if ($admin['admin_type'] == 'admin') {
			$done_by = 0;

		} else {
			$done_by = $this->get_agent_company_id();
		}
		$data['upcoming_bookings'] = $this->dashboard_model->todays_booking([1, 2, 3], $done_by, true);
		echo json_encode($data, true);
	}


    function calculate_percent($last_month, $current_month){
		if($last_month != 0){
			$percent = (($current_month - $last_month) / $last_month) * 100;
		} else {
			$percent = 100;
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
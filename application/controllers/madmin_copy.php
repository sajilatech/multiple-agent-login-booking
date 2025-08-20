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
		 $language = $this->session->userdata('site_lang') ?? 'english';
        $this->lang->load('sidemenu', $language);
		//$this->load->model('booking_model');
		$this->load->model('admin_model_b2c');
		$this->load->library("pagination");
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
			{ 
				$name =$this->input->post("name");
				$password =md5($this->input->post("password"));
				
				$con="(m_admin.primaryrole_id=m_role.role_id AND m_admin.a_status=1 AND m_role.role!='VISA Manager')";
				$result = $this->admin_model->login('m_admin,m_role',$name, $password, $con);
				// echo "<pre>";print_r($this->db->last_query());die;
				if($result==FALSE)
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
					$sess_array = array();
					foreach($result as $row)
					{
						$sess_array = array('admin_id' => $row->admin_id,'admin_name' => $row->a_employee_name, 'staff_code' => $row->a_staff_code, 'admin_plinks' => $row->primaryrole_id, 'admin_slinks' => $row->secondaryrole_id, 'admin_team' => $row->team_id, 'admin_branch' => $row->branch_id, 'admin_department' => $row->department_id, 'admin_logid'=>$row->a_login_name, 'admin_email' => $row->a_email, 'ip_addrs' => $ip);
						
						$this->session->set_userdata('mazaya_in', $sess_array);
						$admin=$this->session->userdata('mazaya_in');
						
						$datas['adm']=$admin;
						
						$postdata=array('admin_login_name'=>$row->a_login_name, 'admin_name'=>$row->a_employee_name, 'login_date'=>$dt, 'login_time'=>$time, 'ip_address'=>$ip, 'branch_id'=>$row->branch_id);
						$this->admin_model->insert("m_staff_login_history",$postdata);
						$this->setup_session();	
					}
					
					redirect('madmin/dashboard','refresh');
				}
			}
		}
	}
	//dashboard view
	
	function dashboard()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
		$datas['title']="Dashboard";
		
		// $conwu="(sales_channel='website' AND client_status=1)";
		// $datas['wUser']=$this->admin_model->count2('m_client',$conwu);
		// $conmu="(sales_channel='BO-DC' AND client_status=1)";
		// $datas['mUser']=$this->admin_model->count2('m_client',$conmu);
		
		
		// $conaa="(s_status=1)";
		// $datas['aSchool']=$this->admin_model->count2('bv_school_main',$conaa);
		// $conda="(s_status=0)";
		// $datas['dSchool']=$this->admin_model->count2('bv_school_main',$conda);
		
		// $conaa="(be_method='self_apply' AND be_status=2)";
		// $datas['selfAppo']=$this->admin_model->count2('bv_study_enquiries',$conaa);
		// $conaa="(be_method='self_apply' AND be_status=5)";
		// $datas['selfAppa']=$this->admin_model->count2('bv_study_enquiries',$conaa);		
		// $conaa="(be_method='self_apply' AND be_status=6)";
		// $datas['selfAppr']=$this->admin_model->count2('bv_study_enquiries',$conaa);
		
		// $conaa="(be_method='with_support' AND be_status=2)";
		// $datas['suppAppo']=$this->admin_model->count2('bv_study_enquiries',$conaa);
		// $conaa="(be_method='with_support' AND be_status=5)";
		// $datas['suppAppa']=$this->admin_model->count2('bv_study_enquiries',$conaa);		
		// $conaa="(be_method='with_support' AND be_status=6)";
		// $datas['suppAppr']=$this->admin_model->count2('bv_study_enquiries',$conaa);
		
		// $conaa="(s_status=1)";
		// $datas['aSupplier']=$this->admin_model->count2('bv_supplier',$conaa);
		// $conda="(s_status=0)";
		// $datas['dSupplier']=$this->admin_model->count2('bv_supplier',$conda);
		
	
		// $conaa="(ac_status=1)";
		// $datas['aActivity']=$this->admin_model->count2('bv_activity',$conaa);
		// $conda="(ac_status=0)";
		// $datas['dActivity']=$this->admin_model->count2('bv_activity',$conda);
		
		// $consb="(sup_id!=0 AND booking_status=0)";
		// $datas['sBookingOn']=$this->admin_model->count2('bv_activity_book',$consb);
		// $consb="(sup_id!=0 AND booking_status=1)";
		// $datas['sBookingBo']=$this->admin_model->count2('bv_activity_book',$consb);
		// $consb="(sup_id!=0 AND booking_status=2)";
		// $datas['sBookingRe']=$this->admin_model->count2('bv_activity_book',$consb);
		// $consb="(sup_id!=0 AND booking_status=3)";
		// $datas['sBookingCa']=$this->admin_model->count2('bv_activity_book',$consb);
		
		// $conbb="(sup_id=0 AND booking_status=0)";
		// $datas['bBookingOn']=$this->admin_model->count2('bv_activity_book',$conbb);
		// $conbb="(sup_id=0 AND booking_status=1)";
		// $datas['bBookingBo']=$this->admin_model->count2('bv_activity_book',$conbb);
		// $conbb="(sup_id=0 AND booking_status=2)";
		// $datas['bBookingRe']=$this->admin_model->count2('bv_activity_book',$conbb);
		// $conbb="(sup_id=0 AND booking_status=3)";
		// $datas['bBookingCa']=$this->admin_model->count2('bv_activity_book',$conbb);
		
		// $conbb="(be_bv_id=1 AND be_status=1)";
		// $datas['sPending']=$this->admin_model->count2('bv_visa_enquiries',$conbb);
		// $conbb="(be_bv_id=1 AND be_status=2)";
		// $datas['sAttending']=$this->admin_model->count2('bv_visa_enquiries',$conbb);
		// $conbb="(be_bv_id=1 AND be_status=3)";
		// $datas['sOncall']=$this->admin_model->count2('bv_visa_enquiries',$conbb);
		// $conbb="(be_bv_id=1 AND be_status=4)";
		// $datas['sClosed']=$this->admin_model->count2('bv_visa_enquiries',$conbb);
		// $conbb="(be_bv_id=1 AND be_status=5)";
		// $datas['sRejected']=$this->admin_model->count2('bv_visa_enquiries',$conbb);
		
		// $conbb="(be_bv_id=2 AND be_status=1)";
		// $datas['mPending']=$this->admin_model->count2('bv_visa_enquiries',$conbb);
		// $conbb="(be_bv_id=2 AND be_status=2)";
		// $datas['mAttending']=$this->admin_model->count2('bv_visa_enquiries',$conbb);
		// $conbb="(be_bv_id=2 AND be_status=3)";
		// $datas['mOncall']=$this->admin_model->count2('bv_visa_enquiries',$conbb);
		// $conbb="(be_bv_id=2 AND be_status=4)";
		// $datas['mClosed']=$this->admin_model->count2('bv_visa_enquiries',$conbb);
		// $conbb="(be_bv_id=2 AND be_status=5)";
		// $datas['mRejected']=$this->admin_model->count2('bv_visa_enquiries',$conbb);
		
		// $conbb="(be_bv_id=3 AND be_status=1)";
		// $datas['iPending']=$this->admin_model->count2('bv_visa_enquiries',$conbb);
		// $conbb="(be_bv_id=3 AND be_status=2)";
		// $datas['iAttending']=$this->admin_model->count2('bv_visa_enquiries',$conbb);
		// $conbb="(be_bv_id=3 AND be_status=3)";
		// $datas['iOncall']=$this->admin_model->count2('bv_visa_enquiries',$conbb);
		// $conbb="(be_bv_id=3 AND be_status=4)";
		// $datas['iClosed']=$this->admin_model->count2('bv_visa_enquiries',$conbb);
		// $conbb="(be_bv_id=3 AND be_status=5)";
		// $datas['iRejected']=$this->admin_model->count2('bv_visa_enquiries',$conbb);
		
		// $conbb="(ba_status=1)";
		// $datas['aPending']=$this->admin_model->count2('bv_visa_appointments',$conbb);
		// $conbb="(ba_status=2)";
		// $datas['aAttending']=$this->admin_model->count2('bv_visa_appointments',$conbb);
		// $conbb="(ba_status=3)";
		// $datas['aOncall']=$this->admin_model->count2('bv_visa_appointments',$conbb);
		// $conbb="(ba_status=4)";
		// $datas['aClosed']=$this->admin_model->count2('bv_visa_appointments',$conbb);
		// $conbb="(ba_status=5)";
		// $datas['aRejected']=$this->admin_model->count2('bv_visa_appointments',$conbb);
		
		// 	$conaa="(vp_status=1)";
		// $datas['aTour']=$this->admin_model->count2('bv_vaccationpackage',$conaa);
		// $conda="(vp_status=0)";
		// $datas['dTour']=$this->admin_model->count2('bv_vaccationpackage',$conda);
		
		// $conbb="(tb_status=1)";
		// $datas['tPending']=$this->admin_model->count2('bv_tour_bookings',$conbb);
		// $conbb="(tb_status=2)";
		// $datas['tAttending']=$this->admin_model->count2('bv_tour_bookings',$conbb);
		// $conbb="(tb_status=3)";
		// $datas['tOncall']=$this->admin_model->count2('bv_tour_bookings',$conbb);
		// $conbb="(tb_status=4)";
		// $datas['tClosed']=$this->admin_model->count2('bv_tour_bookings',$conbb);
		// $conbb="(tb_status=5)";
		// $datas['tRejected']=$this->admin_model->count2('bv_tour_bookings',$conbb);
		
		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view', $datas);
$this->load->view('dashboard/dashboardNew',$datas);
		//$this->load->view('dashboard/footer_dashboard',$data);
		$this->load->view('layout/footer_view');
	}
	
	public function notification_details()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
		$id=$this->uri->segment(3);
		$adid=$admin['admin_id'];
		$adBranch=$admin['admin_branch'];
		$adDepartment=$admin['admin_department'];
		$co="((branch_id=$adBranch OR dep_id=$adDepartment) AND notice_status=1 AND notice_id=$id)";
		$datas['notdet']=$notdet=$this->admin_model->fetch_det('m_company_notice',$co);
		
		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('dashboard/notification_details',$datas);
		$this->load->view('layout/footer_view');
	}
	public function viewAll_notice()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
		
		$adid=$admin['admin_id'];
		$adBranch=$admin['admin_branch'];
		$adDepartment=$admin['admin_department'];
		$co="((branch_id=$adBranch OR dep_id=$adDepartment) AND notice_status=1)";
		$datas['notdet']=$notdet=$this->admin_model->fetch_all('m_company_notice',$co);
		
		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('dashboard/viewAll_notice',$datas);
		$this->load->view('layout/footer_view');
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
	//Company Details View
	public function company_details()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
		$datas['title']="Administration";

		$this->form_validation->set_rules('comp_phone1', 'Phone Number','min_length[8]|max_length[13]');
		$this->form_validation->set_rules('comp_phone2', 'Phone Number','min_length[8]|max_length[13]');
		$this->form_validation->set_rules('comp_email', 'E-mail','required|valid_email');
		if ($this->form_validation->run() == FALSE)
		{
			$obj['val'] = $this->admin_model->fetch1_db("m_company");
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('administration/company',$obj);
			$this->load->view('layout/footer_jquery');
		}
		else
		{
			$comp_id=$this->input->post('comp_id');
			$comp_name=$this->input->post('comp_name');
			$comp_add=$this->input->post('comp_add');
			$country=$this->input->post('country');
			$state=$this->input->post('state');
			$city=$this->input->post('city');
			$comp_postcode=$this->input->post('comp_postcode');
			$comp_phone1=$this->input->post('comp_phone1');
			$comp_phone2=$this->input->post('comp_phone2');
			$comp_fax=$this->input->post('comp_fax');
			$comp_website=$this->input->post('comp_website');
			$comp_email=$this->input->post('comp_email');
			$comp_service_taxno=$this->input->post('comp_service_taxno');
			$comp_atol_no=$this->input->post('comp_atol_no');
			$comp_pan_no=$this->input->post('comp_pan_no');
			$comp_tan_no=$this->input->post('comp_tan_no');
			$comp_abta_no=$this->input->post('comp_abta_no');
			$comp_ntn_no=$this->input->post('comp_ntn_no');
			$comp_vat_no=$this->input->post('comp_vat_no');
			$comp_npwp_no=$this->input->post('comp_npwp_no');
			$userfile=$this->input->post('userfile');
			$img=$this->input->post('image');

			$ip = $admin['ip_addrs'];
			$updt_by = $admin['admin_name'];

			$con=array('comp_id'=>$comp_id);
			if(!empty($_FILES['userfile']['name'])) 
			{
				$ext=pathinfo($_FILES['userfile']['name'], PATHINFO_EXTENSION);
				$imgname = current(explode(".",$_FILES['userfile']['name']));
				
				$extarray = array("jpg","JPG","JPEG","jpeg","gif","GIF","png","PNG");
				if(in_array($ext,$extarray))
				{
					$this->load->helper("url");
        			$path =  "./uploads/logo/".$img;
        			if (file_exists($path))
        			{   
           				$result=unlink($path); 
           			}
           			$basepath =  "./uploads/logo/";
					$randomnumber = rand(123456,654321);
					$newfilename = $randomnumber . "." . $ext ;          
					$target_path = $basepath . $newfilename ;

					if (move_uploaded_file($_FILES['userfile']['tmp_name'],$target_path))
					{
						$postdata=array('comp_client_logo'=>$newfilename);
				
						$this->admin_model->updatedata('m_company',$postdata,$con);
					}
				}
				
			}
			$postdata=array('comp_name'=>$comp_name, 'comp_add'=>$comp_add, 'country_id'=>$country, 'state_id'=>$state, 'city_id'=>$city, 'comp_postcode'=>$comp_postcode, 'comp_phone1'=>$comp_phone1, 'comp_phone2'=>$comp_phone2, 'comp_fax'=>$comp_fax, 'comp_website'=>$comp_website, 'comp_email'=>$comp_email, 'comp_service_taxno'=>$comp_service_taxno, 'comp_atol_no'=>$comp_atol_no, 'comp_pan_no'=>$comp_pan_no, 'comp_tan_no'=>$comp_tan_no, 'comp_abta_no'=>$comp_abta_no, 'comp_ntn_no'=>$comp_ntn_no, 'comp_vat_no'=>$comp_vat_no, 'comp_npwp_no'=>$comp_npwp_no, 'ip_address'=>$ip, 'update_by'=>$updt_by);
				
			$this->admin_model->updatedata('m_company',$postdata,$con);
		
			$this->session->set_flashdata('success_cmsg', 'Details Updated successfully');
			$obj['val'] = $this->admin_model->fetch1_db("m_company");
			redirect('madmin/company_details',$obj);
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
	//Regional settings
	public function regional_details()
	{ 
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$comp_id=$this->input->post('comp_id');
		$country=$this->input->post('country');
		$timezone=$this->input->post('timezone');
		$language=$this->input->post('language');
		$ip = $admin['ip_addrs'];
		$updt_by = $admin['admin_name'];
			$datas['title']="Administration";
		$con=array("comp_id"=>$comp_id);
		$postdata=array('country_id'=>$country, 'time_id'=>$timezone, 'language'=>$language, 'ip_address'=>$ip, 'update_by'=>$updt_by);
		$this->admin_model->updatedata('m_company',$postdata,$con);
	
		if ($this->db->affected_rows()==0)
		{
			$obj['val'] = $this->admin_model->fetch1_db("m_company");
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('administration/regional',$obj);
			$this->load->view('layout/footer_view');
		}
		else
		{
			$this->session->set_flashdata('success_rmsg', 'Details Updated successfully');
			$obj['val'] = $this->admin_model->fetch1_db("m_company");
			redirect('madmin/regional_details',$obj);
		}

		
	}
	//Terms and Conditions
	public function terms_details()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
	$datas['title']="Administration";
		$comp_id=$this->input->post('comp_id');
		$terms_id=$this->input->post('terms_id');
		$presented=$this->input->post('presented');
		$terms=$this->input->post('terms');
		$language=$this->input->post('language');
		$ip = $admin['ip_addrs'];
		$updt_by = $admin['admin_name'];
		
		$cond=array('comp_id'=>$comp_id);
		$postd=array('language'=>$language, 'ip_address'=>$ip, 'update_by'=>$updt_by);
		$this->admin_model->updatedata('m_company',$postd,$cond);
		$con=array("terms_id"=>$terms_id);
		$postdata=array('sales_channel'=>$presented, 'terms'=>$terms, 'language'=>$language, 'ip_address'=>$ip, 'update_by'=>$updt_by);
		$this->admin_model->updatedata('m_co_terms',$postdata,$con);

		if ($this->db->affected_rows()==0)
		{
			$obj['val'] = $this->admin_model->fetch1_db("m_company");
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('administration/conditions',$obj);
			$this->load->view('layout/footer_view');
		}
		else
		{
			$this->session->set_flashdata('success_tmsg', 'Details Updated successfully');
			$obj['val'] = $this->admin_model->fetch1_db("m_company");
			redirect('madmin/terms_details',$obj);
		}
	}
	//Business Unit
	public function business_details()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$obj['list'] = $this->admin_model->fetch1_db("m_company");
		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('administration/business_unit',$obj);
		$this->load->view('layout/footer_view');
	}
	//Branch Details View
	public function branch_details()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
	    $datas['title']="Administration";
		$config['base_url'] =base_url()."index.php/madmin/branch_details/" ;
        $config['total_rows'] =$this->admin_model->count1('m_branch');                
        $config['per_page'] = 10;
        $config["uri_segment"] = 3;
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] =5;

        $this->pagination->initialize($config);
 
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $datas['num']=$this->admin_model->count1('m_branch');
        $datas['links'] = $this->pagination->create_links();

  		$datas['list']=$this->admin_model->selectp('m_branch',$config["per_page"],$page);

		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('administration/branch_view',$datas);
		$this->load->view('layout/footer_view');
	}
	//Add new Branch
	public function branch_add()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
	$datas['title']="Administration";
		$this->form_validation->set_rules('mobile', 'Mobile Number','min_length[8]|max_length[13]');
		$this->form_validation->set_rules('telephone', 'Phone Number','min_length[8]|max_length[13]');
		$this->form_validation->set_rules('branch_email','Email','valid_email|is_unique[m_branch.branch_email]');

		if($this->form_validation->run() == FALSE)
		{
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('administration/branch_add');
			$this->load->view('layout/footer_jquery');
		}
		else
		{

			$branch_name=$this->input->post('branch_name');
			$branch_code=$this->input->post('branch_code');
			$branch_head=$this->input->post('branch_head');
			$branch_add=$this->input->post('branch_add');
			$country=$this->input->post('country');
			$state=$this->input->post('state');
			$city=$this->input->post('city');
			$post_code=$this->input->post('post_code');
			$mobile=$this->input->post('mobile');
			$telephone=$this->input->post('telephone');
			$fax=$this->input->post('fax');
			$branch_email=$this->input->post('branch_email');
			$time_from=$this->input->post('time_from');
			$time_to=$this->input->post('time_to');
			$iata_code=$this->input->post('iata_code');
			$bank_name=$this->input->post('bank_name');
			$acc_no=$this->input->post('acc_no');
			$bank_name1=$this->input->post('bank_name1');
			$acc_no1=$this->input->post('acc_no1');
			$bank_name2=$this->input->post('bank_name2');
			$acc_no2=$this->input->post('acc_no2');
			$npwp_no=$this->input->post('npwp_no');
			$userfile=$this->input->post('userfile');

			$dt = date("Y-m-d");
			$ip = $admin['ip_addrs'];
			$updt_by = $admin['admin_name'];

			if(!empty($_FILES['userfile']['name'])) 
			{
				$ext=pathinfo($_FILES['userfile']['name'], PATHINFO_EXTENSION);
				$imgname = current(explode(".",$_FILES['userfile']['name']));
					
				$extarray = array("jpg","JPG","JPEG","jpeg","gif","GIF","png","PNG");
				if(in_array($ext,$extarray))
				{
					$this->load->helper("url");
	        		$basepath =  "./uploads/logo/";
					$randomnumber = rand(123456,654321);
					$newfilename = $randomnumber . "." . $ext ;          
					$target_path = $basepath . $newfilename ;

					if (move_uploaded_file($_FILES['userfile']['tmp_name'],$target_path))
					{
						$postdata=array('branch_name'=>$branch_name, 'branch_code'=>$branch_code, 'branch_head'=>$branch_head, 'branch_add'=>$branch_add, 'country_id'=>$country, 'state_id'=>$state, 'city_id'=>$city, 'branch_postcode'=>$post_code, 'branch_mobile'=>$mobile, 'branch_phone'=>$telephone, 'branch_fax'=>$fax, 'branch_email'=>$branch_email, 'branch_tym_from'=>$time_from, 'branch_tym_to'=>$time_to, 'iata_code'=>$iata_code, 'b_bank_name'=>$bank_name, 'b_account_no'=>$acc_no, 'b_bank_name1'=>$bank_name, 'b_account_no1'=>$acc_no1, 'b_bank_name2'=>$bank_name, 'b_account_no2'=>$acc_no2, 'b_npwp_no'=>$npwp_no, 'b_image'=>$newfilename, 'created_date'=>$dt, 'ip_address'=>$ip, 'update_by'=>$updt_by);
					}
				}	
			}
			else
			{
				$postdata=array('branch_name'=>$branch_name, 'branch_code'=>$branch_code, 'branch_head'=>$branch_head, 'branch_add'=>$branch_add, 'country_id'=>$country, 'state_id'=>$state, 'city_id'=>$city, 'branch_postcode'=>$post_code, 'branch_mobile'=>$mobile, 'branch_phone'=>$telephone, 'branch_fax'=>$fax, 'branch_email'=>$branch_email, 'branch_tym_from'=>$time_from, 'branch_tym_to'=>$time_to, 'iata_code'=>$iata_code, 'b_bank_name'=>$bank_name, 'b_account_no'=>$acc_no, 'b_bank_name1'=>$bank_name, 'b_account_no1'=>$acc_no1, 'b_bank_name2'=>$bank_name, 'b_account_no2'=>$acc_no2, 'b_npwp_no'=>$npwp_no, 'created_date'=>$dt, 'ip_address'=>$ip, 'update_by'=>$updt_by);
			}
				
			$this->admin_model->insert('m_branch',$postdata);

			$this->session->set_flashdata('success_bmsg', 'Branch Details inserted successfully');
	        redirect('madmin/branch_add');
		}
		
	}
	//Branch Active or Deactive
	public function branch_active()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
	    $datas['title']="Administration";
		$bid=$this->uri->segment(3);
		$status=$this->uri->segment(4);
		$ip = $admin['ip_addrs'];
		$updt_by = $admin['admin_name'];
		$postdata=array('b_status'=>$status, 'ip_address'=>$ip, 'update_by'=>$updt_by);
		$cond=array('branch_id'=>$bid);
		$this->admin_model->updatedata('m_branch',$postdata,$cond);
		if($this->db->affected_rows()==1)
		{
			$this->session->set_flashdata('success_smsg', 'Status changed successfully');
		    redirect('madmin/branch_details');
		}
		else
		{
			$this->session->set_flashdata('error_smsg', 'System error please try again');
			redirect('madmin/branch_details');
		}
	}
	//Branch Edit
	public function branch_edit()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
	    $datas['title']="Administration";
		$bid=$this->uri->segment(3);
		if($bid=="")
		{
			redirect('madmin/dashboard');
		}

		$con=array("branch_id"=>$bid);

		$this->form_validation->set_rules('mobile', 'Mobile Number','min_length[8]|max_length[13]');
		$this->form_validation->set_rules('telephone', 'Phone Number','min_length[8]|max_length[13]');
		$old_email=$this->input->post('old_email');
		$branch_email=$this->input->post('branch_email');
		if ($old_email!=$branch_email)
		{
			$this->form_validation->set_rules('branch_email','Email','is_unique[m_branch.branch_email]');
		}

		if($this->form_validation->run() == FALSE)
		{
			$obj['data']=$this->admin_model->fetch2_db('m_branch',$con);		
		
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('administration/branch_edit',$obj);
			$this->load->view('layout/footer_jquery');
		}
		else
		{
		
			$branch_name=$this->input->post('branch_name');
			$branch_code=$this->input->post('branch_code');
			$branch_head=$this->input->post('branch_head');
			$branch_add=$this->input->post('branch_add');
			$country=$this->input->post('country');
			$state=$this->input->post('state');
			$city=$this->input->post('city');
			$post_code=$this->input->post('post_code');
			$mobile=$this->input->post('mobile');
			$telephone=$this->input->post('telephone');
			$fax=$this->input->post('fax');
			$time_from=$this->input->post('time_from');
			$time_to=$this->input->post('time_to');
			$iata_code=$this->input->post('iata_code');
			$bank_name=$this->input->post('bank_name');
			$acc_no=$this->input->post('acc_no');
			$bank_name1=$this->input->post('bank_name1');
			$acc_no1=$this->input->post('acc_no1');
			$bank_name2=$this->input->post('bank_name2');
			$acc_no2=$this->input->post('acc_no2');
			$npwp_no=$this->input->post('npwp_no');
			$userfile=$this->input->post('userfile');

			$ip = $admin['ip_addrs'];
			$updt_by = $admin['admin_name'];

			if(!empty($_FILES['userfile']['name'])) 
			{
				$ext=pathinfo($_FILES['userfile']['name'], PATHINFO_EXTENSION);
				$imgname = current(explode(".",$_FILES['userfile']['name']));
					
				$extarray = array("jpg","JPG","JPEG","jpeg","gif","GIF","png","PNG");
				if(in_array($ext,$extarray))
				{
					$this->load->helper("url");
	        		$basepath =  "./uploads/logo/";
					$randomnumber = rand(123456,654321);
					$newfilename = $randomnumber . "." . $ext ;          
					$target_path = $basepath . $newfilename ;

					if (move_uploaded_file($_FILES['userfile']['tmp_name'],$target_path))
					{
						$postdata=array('b_image'=>$newfilename);
						$this->admin_model->updatedata('m_branch',$postdata,$con);
					}
				}	
			}

			$postdata=array('branch_name'=>$branch_name, 'branch_code'=>$branch_code, 'branch_head'=>$branch_head, 'branch_add'=>$branch_add, 'country_id'=>$country, 'state_id'=>$state, 'city_id'=>$city, 'branch_postcode'=>$post_code, 'branch_mobile'=>$mobile, 'branch_phone'=>$telephone, 'branch_fax'=>$fax, 'branch_email'=>$branch_email, 'branch_tym_from'=>$time_from, 'branch_tym_to'=>$time_to, 'iata_code'=>$iata_code, 'b_bank_name'=>$bank_name, 'b_account_no'=>$acc_no, 'b_bank_name1'=>$bank_name, 'b_account_no1'=>$acc_no1, 'b_bank_name2'=>$bank_name, 'b_account_no2'=>$acc_no2, 'b_npwp_no'=>$npwp_no, 'ip_address'=>$ip, 'update_by'=>$updt_by);
				
			$this->admin_model->updatedata('m_branch',$postdata,$con);
						
			$this->session->set_flashdata('success_msg', 'Branch Details Updated successfully');
	        
			redirect('madmin/branch_edit/'.$bid);
		}
	}
	// Edit Staff Details
	public function staff_edit()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
        $datas['title']='Administration';
		$aid=$this->uri->segment(3);
		if($aid=="")
		{
			redirect('madmin/dashboard');
		}
		$cond=array("admin_id"=>$aid);

		$obj['list'] = $this->admin_model->fetch2_db("m_admin",$cond);

		$this->form_validation->set_rules('mobile_one', 'Mobile Number', 'min_length[8]|max_length[13]');
		$this->form_validation->set_rules('mobile_two', 'Mobile Number', 'min_length[8]|max_length[13]');
		$oemail=$this->input->post('oemail');
		$email=$this->input->post('email');
		if ($oemail!=$email)
		{
			$this->form_validation->set_rules('email','Email','is_unique[m_admin.a_email]');
		}

		if($this->form_validation->run() == FALSE)
		{
			
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('staff_management/staff_edit',$obj);
			$this->load->view('layout/footer_view');
		}
		else
		{
			$company_name=$this->input->post('company_name');
			$branch=$this->input->post('branch');
			$department=$this->input->post('department');
			$designation=$this->input->post('designation');
			$primary_role=$this->input->post('primary_role');
			$secondary_role=$this->input->post('secondary_role');
			$team=$this->input->post('team');
			$employee_name=$this->input->post('employee_name');
			$staff_code=$this->input->post('staff_code');
			$mobile_one=$this->input->post('mobile_one');
			$mobile_two=$this->input->post('mobile_two');
			$bkl=$this->input->post('booking_limit');
			if($bkl=="")
			{
				$booking_limit=0;
			}
			else
			{
				$booking_limit=$bkl;
			}
			$login_name=$this->input->post('login_name');
			$airpot_type=$this->input->post('airpot_type');
			$rg=$this->input->post('region');
			if ($rg=="")
			{
				$region=0;
			}
			else
			{
				$region=implode(',',$rg);
			}
			$status=$this->input->post('status');

			$ip = $admin['ip_addrs'];
			$updt_by = $admin['admin_name'];

			$postdata=array('a_company_name'=>$company_name, 'branch_id'=>$branch, 'department_id'=>$department, 'designation_id'=>$designation, 'primaryrole_id'=>$primary_role, 'secondaryrole_id'=>$secondary_role, 'team_id'=>$team, 'a_employee_name	'=>$employee_name, 'a_staff_code'=>$staff_code, 'a_phone1'=>$mobile_one, 'a_phone2'=>$mobile_two, 'a_email'=>$email, 'a_daily_booking_limit'=>$booking_limit, 'a_login_name'=>$login_name, 'airlinetype'=>$airpot_type, 'a_region'=>$region, 'a_status'=>$status, 'ip_address'=>$ip, 'update_by'=>$updt_by);
			$this->admin_model->updatedata('m_admin',$postdata,$cond);
			$this->session->set_flashdata('success_smsg', 'Details Updated successfully');

			redirect('madmin/staff_edit/'.$aid);
		}
	}
	//Admin Change Password
	public function change_password()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$aid=$this->uri->segment(3);
		$uname=$this->uri->segment(4);
		$cond="(a_staff_code='$aid' && a_login_name='$uname')";

		$this->form_validation->set_rules('npass', 'New Password', 'trim|required');
		$this->form_validation->set_rules('cpass', 'Confirm Password', 'trim|required|matches[npass]');
		
		if($this->form_validation->run() == FALSE)
		{
			$this->load->view('staff_management/change_password');
		}
		else
		{
			$cpass=md5($this->input->post('cpass'));
			$updt_by = $admin['admin_name'];
			$ip = $admin['ip_addrs'];
			$postdata=array('a_password'=>$cpass, 'update_by'=>$updt_by, 'ip_address'=>$ip);
			$this->admin_model->updatedata('m_admin',$postdata,$cond);
			$this->session->set_flashdata('success_cmsg', 'Password changed successfully');
			redirect('madmin/change_password/'.$aid.'/'.$uname);
		}
	}
	//Register New Staff
	public function staff_reg()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
	    $datas['title']="Administration";
		$this->form_validation->set_rules('mobile_one', 'Mobile Number', 'min_length[8]|max_length[13]');
		$this->form_validation->set_rules('mobile_two', 'Mobile Number', 'min_length[8]|max_length[13]');
		$this->form_validation->set_rules('password', 'Password', 'trim|xss_clean');
		$this->form_validation->set_rules('cpassword', 'Confirm Password', 'trim|matches[password]');
		$this->form_validation->set_rules('email','Email','is_unique[m_admin.a_email]');

		if($this->form_validation->run() == FALSE)
		{
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('staff_management/staff_add');
			$this->load->view('layout/footer_view');
		}
		else
		{
			$company_name=$this->input->post('company_name');
			$branch=$this->input->post('branch');
			$department=$this->input->post('department');
			$designation=$this->input->post('designation');
			$primary_role=$this->input->post('primary_role');
			$secondary_role=$this->input->post('secondary_role');
			$team=$this->input->post('team');
			$employee_name=$this->input->post('employee_name');
			$staff_code=$this->input->post('staff_code');
			$mobile_one=$this->input->post('mobile_one');
			$mobile_two=$this->input->post('mobile_two');
			$email=$this->input->post('email');
			$bkl=$this->input->post('booking_limit');
			if ($bkl=="")
			{
				$booking_limit=0;
			}
			else
			{
				$booking_limit=$bkl;
			}
			$login_name=$this->input->post('login_name');
			$pass=$this->input->post('cpassword');
			$cpassword=md5($pass);
			$airpot_type=$this->input->post('airpot_type');
			$rg=$this->input->post('region');
			if ($rg=="")
			{
				$region=0;
			}
			else
			{
				$region=implode(',',$rg);
			}

			$dt = date("Y-m-d");
			$ip = $admin['ip_addrs'];
			$updt_by = $admin['admin_name'];

			$postdata=array('a_company_name'=>$company_name, 'branch_id'=>$branch, 'department_id'=>$department, 'designation_id'=>$designation, 'primaryrole_id'=>$primary_role, 'secondaryrole_id'=>$secondary_role, 'team_id'=>$team, 'a_employee_name	'=>$employee_name, 'a_staff_code'=>$staff_code, 'a_phone1'=>$mobile_one, 'a_phone2'=>$mobile_two, 'a_email'=>$email, 'a_daily_booking_limit'=>$booking_limit, 'a_login_name'=>$login_name, 'a_password'=>$cpassword, 'airlinetype'=>$airpot_type, 'a_region'=>$region, 'created_date'=>$dt, 'ip_address'=>$ip, 'update_by'=>$updt_by);
			$inid=$this->admin_model->insert('m_admin',$postdata);
			if ($inid>0)
			{
				$to = $email;
				$subject = "Greetings from Swingi";

				$message = "
					<html>
					<head>
					<title>Swingi Staff Credentials</title>
					</head>
					<body>
					<p>Dear ".$employee_name.",</p></br>
					<p>Greetings from Swingi.</p>
					<p>Your Password is <b>".$pass."</b></p> 
					<p>Kindly save following details for your account with Swingi.</p>
					<p>Login/UserName: ".$login_name."</p>
					<p>Password: ".$pass."</p>
					<p><b>Note :</b> if you are visa manager please following link to login </p>
					<p><a href=\"http://visaportal.swingi.com\" target=\"_blank\">Visa manager Click here</a></p>
					<p></p> </br>
					<p>Regards,<br>
					Swingi Travels</p>
					</body>
					</html>
					";

					// Always set content-type when sending HTML email
					$headers = "MIME-Version: 1.0" . "\r\n";
					$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

					// More headers
					$headers .= 'From: <info@swingi.com>' . "\r\n";
					//$headers .= 'Cc: jizankk@gmail.com' . "\r\n";

					mail($to,$subject,$message,$headers);
					$this->session->set_flashdata('success_smsg', 'Email Sent successfully');
			}
			else
			{
				$this->session->set_flashdata('success_smsg', 'Incorrect Email');	
			}
			redirect('madmin/staff_reg');
		}
	}

	// Add Role
	public function role_manage()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
	    $datas['title']="Administration";
		$this->form_validation->set_rules('chkAdmn[]', 'Role', 'required|xss_clean');
		$this->form_validation->set_rules('role_name', 'User Role', 'is_unique[m_role.role]');
		if($this->form_validation->run() == FALSE)
		{ 
			
			//$data['validation_error']=validation_errors();
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view', $datas);
			$this->load->view('staff_management/role_add');
			$this->load->view('layout/footer_view');
		}
		else
		{
			$role=$this->input->post('role_name');
			$admn=$this->input->post('chkAdmn');
			$admnlinks=implode(",", $admn);
			$dt = date("Y-m-d");
			$ip = $admin['ip_addrs'];
			$updt_by = $admin['admin_name'];

			$postdata=array("role"=>$role,"sub_role"=>$admnlinks, 'created_date'=>$dt, 'ip_address'=>$ip, 'update_by'=>$updt_by);

			$this->admin_model->insert('m_role',$postdata);
			
			$this->session->set_flashdata('success_rmsg', 'Role Inserted successfully');
			redirect('madmin/role_manage');
		}		
	}

	// Edit Role
	public function role_edit()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
        $datas['title']='Administration';
		$this->form_validation->set_rules('role_name', 'Role name', 'xss_clean|required');

		if($this->form_validation->run() == FALSE)
		{
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('staff_management/role_edit');
			$this->load->view('layout/footer_view');
		}
		else
		{
			$role=$this->input->post('role_name');
			$admn=$this->input->post('chkAdmn');
			
			$admnlinks=implode(",", $admn);
			$ip = $admin['ip_addrs'];
			$updt_by = $admin['admin_name'];

			$con=array("role_id"=>$role);
			$postdata=array("sub_role"=>$admnlinks, 'ip_address'=>$ip, 'update_by'=>$updt_by);

			$this->admin_model->updatedata('m_role',$postdata,$con);
			
			$this->session->set_flashdata('success_rmsg', 'Role Updated successfully');
			redirect('madmin/role_edit');
		}
	}

	// Role select box
	public function role_sel()
	{
		$id=$this->uri->segment(3);
		$cond=array('role_id' => $id);
		$data['sta']=$this->admin_model->fetch2_db("m_role",$cond);
		$this->load->view('staff_management/role_sta',$data);
	}

	// View Department 
	public function departments()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
	    $datas['title']="Administration";
		/*$config['base_url'] =base_url()."index.php/madmin/departments/" ;
        $config['total_rows'] =$this->admin_model->count1('m_department');                
        $config['per_page'] = 10;
        $config["uri_segment"] = 3;
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] =5;
        $this->pagination->initialize($config);
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $datas['num']=$this->admin_model->count1('m_department');
        $datas['links'] = $this->pagination->create_links();
  		$datas['list']=$this->admin_model->selectp('m_department',$config["per_page"],$page);*/

  		$datas['list']=$this->admin_model->fetch1_db('m_department');

		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('staff_management/departments',$datas);
		$this->load->view('layout/footer_view');
	}

	// Add Departments
	public function add_department()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
        $datas['title']='Administration';
		$this->form_validation->set_rules('dept_name', 'Department name', 'is_unique[m_department.dep_name]');

		if($this->form_validation->run() == FALSE)
		{
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('staff_management/dept_add');
			$this->load->view('layout/footer_view');
		}
		else
		{
			$dept_name=$this->input->post("dept_name");
			$dt = date("Y-m-d");
			$ip = $admin['ip_addrs'];
			$updt_by = $admin['admin_name'];

			$postdata=array("dep_name"=>$dept_name, 'created_date'=>$dt, 'ip_address'=>$ip, 'update_by'=>$updt_by);

			$this->admin_model->insert('m_department',$postdata);
			
			$this->session->set_flashdata('success_dmsg', 'Department Added successfully');
			redirect('madmin/add_department');
		}
	} 

	// Edit Department
	public function edit_department()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$dept_id=$this->uri->segment(3);
		if($dept_id=="")
		{
			redirect('madmin/dashboard');
		}
		$con=array("department_id"=>$dept_id);
        $datas['title']='Administration';
		$dept_name=$this->input->post("dept_name");
		$dept_name_old=$this->input->post("dept_name_old");

		if ($dept_name!=$dept_name_old) {
			$this->form_validation->set_rules('dept_name', 'Department name', 'is_unique[m_department.dep_name]');
		}

		if($this->form_validation->run() == FALSE)
		{
			$obj['list'] = $this->admin_model->fetch2_db("m_department",$con);
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('staff_management/dept_edit',$obj);
			$this->load->view('layout/footer_view');
		}
		else
		{
			$dept_name=$this->input->post("dept_name");
			$ip = $admin['ip_addrs'];
			$updt_by = $admin['admin_name'];

			$postdata=array("dep_name"=>$dept_name, 'ip_address'=>$ip, 'update_by'=>$updt_by);

			$this->admin_model->updatedata('m_department',$postdata,$con);
			
			$this->session->set_flashdata('success_dmsg', 'Department Updated successfully');
			redirect('madmin/edit_department/'.$dept_id);
		}
	}

	// Delete Departments
	public function delete_department()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$id=$this->uri->segment(3);
		$cond=array("department_id"=>$id);
		$this->admin_model->delete_r("m_department",$cond);

		$this->session->set_flashdata('success_dmsg', 'Department Deleted successfully');

		redirect('madmin/departments');
	}

	// View Team
	public function team()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
	$datas['title']="Administration";
		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('staff_management/team',$datas);
		$this->load->view('layout/footer_view');
	}

	// Display team
	public function team_sel()
	{
		$id=$this->uri->segment(3);
		$cond=array('branch_id' => $id);
		$data['list']=$this->admin_model->fetch2_db("m_team",$cond);
		$this->load->view('staff_management/team_sta',$data);
	}

	// Edit Team
	public function edit_team()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$team_id=$this->uri->segment(3);
		if($team_id=="")
		{
			redirect('madmin/dashboard');
		}
		$con=array("team_id"=>$team_id);
        $datas['title']='Administration';
		$team_name=$this->input->post("team_name");
		$team_name_old=$this->input->post("team_name_old");

		if ($team_name!=$team_name_old) {
			$this->form_validation->set_rules('team_name', 'Team name', 'is_unique[m_team.team_name]');
		}

		//$this->form_validation->set_rules('team_name', 'Team name', 'trim|xss_clean');

		if($this->form_validation->run() == FALSE)
		{

			$obj['list'] = $this->admin_model->fetch2_db("m_team",$con);
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('staff_management/team_edit',$obj);
			$this->load->view('layout/footer_view');
		}
		else
		{
			$ip = $admin['ip_addrs'];
			$updt_by = $admin['admin_name'];

			$postdata=array("team_name"=>$team_name, 'ip_address'=>$ip, 'update_by'=>$updt_by);

			$this->admin_model->updatedata('m_team',$postdata,$con);
			
			$this->session->set_flashdata('success_tmsg', 'Team Updated successfully');
			redirect('madmin/edit_team/'.$team_id);
		}
	}

	// team add
	public function team_add()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
        $datas['title']='Administration';
		$bid=$this->input->post("branch");
		
		if($bid=="")
		{
			redirect('madmin/dashboard');
		}
		$obj['bnid']=$bid;
		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('staff_management/team_add',$obj);
		$this->load->view('layout/footer_view');
	}

	// Add Team
	public function add_team()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
        $datas['title']='Administration';
		$this->form_validation->set_rules('team_name', 'Team name', 'is_unique[m_team.team_name]');

		if($this->form_validation->run() == FALSE)
		{
			$b=$this->input->post("branch");
			if ($b=="")
			{
				$bid=$this->uri->segment(3);
			}
			else
			{
				$bid=$b;
			}
			if($bid=="")
			{
				redirect('madmin/dashboard');
			}
			$obj['bnid']=$bid;
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('staff_management/team_add',$obj);
			$this->load->view('layout/footer_view');
		}
		else
		{
			$bid=$this->uri->segment(3);
			if($bid=="")
			{
				redirect('madmin/dashboard');
			}
			$team_name=$this->input->post("team_name");
			$dt = date("Y-m-d");
			$ip = $admin['ip_addrs'];
			$updt_by = $admin['admin_name'];

			$postdata=array("team_name"=>$team_name, "branch_id"=>$bid, 'created_date'=>$dt, 'ip_address'=>$ip, 'update_by'=>$updt_by);

			$this->admin_model->insert('m_team',$postdata);
			
			$this->session->set_flashdata('success_tmsg', 'Team Inserted successfully');
			redirect('madmin/add_team/'.$bid);
		}
	}

	// Delete Team
	public function delete_team()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$id=$this->uri->segment(3);
		$cond=array("team_id"=>$id);
		$this->admin_model->delete_r("m_team",$cond);

		$this->session->set_flashdata('success_tmsg', 'Department Deleted successfully');

		redirect('madmin/team');
	}

	// View Designation
	public function designation()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
	    $datas['title']="Administration";
		/*$config['base_url'] =base_url()."index.php/madmin/designation/" ;
        $config['total_rows'] =$this->admin_model->count1('m_designation');                
        $config['per_page'] = 10;
        $config["uri_segment"] = 3;
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] =5;
        $this->pagination->initialize($config);
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $datas['num']=$this->admin_model->count1('m_designation');
        $datas['links'] = $this->pagination->create_links();
  		$datas['list']=$this->admin_model->selectp('m_designation',$config["per_page"],$page);*/

  		$datas['list']=$this->admin_model->fetch1_db('m_designation');
		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('staff_management/designation',$datas);
		$this->load->view('layout/footer_view');
	}

	// Add Designation
	public function add_designation()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
        $datas['title']='Administration';
		$this->form_validation->set_rules('desg_name', 'Designation name', 'is_unique[m_designation.designation]');

		if($this->form_validation->run() == FALSE)
		{
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('staff_management/desg_add');
			$this->load->view('layout/footer_view');
		}
		else
		{
			$desg_name=$this->input->post("desg_name");
			$dt = date("Y-m-d");
			$ip = $admin['ip_addrs'];
			$updt_by = $admin['admin_name'];

			$postdata=array("designation"=>$desg_name, 'created_date'=>$dt, 'ip_address'=>$ip, 'update_by'=>$updt_by);

			$this->admin_model->insert('m_designation',$postdata);
			
			$this->session->set_flashdata('success_dsmsg', 'Designation Added successfully');
			redirect('madmin/add_designation');
		}
	} 

	// Edit Department
	public function edit_designation()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$desg_id=$this->uri->segment(3);
		if($desg_id=="")
		{
			redirect('madmin/dashboard');
		}
		$con=array("desg_id"=>$desg_id);
        $datas['title']='Administration';
		$desg_name=$this->input->post("desg_name");
		$desg_name_old=$this->input->post("desg_name_old");

		if ($desg_name!=$desg_name_old) {
			$this->form_validation->set_rules('desg_name', 'Designation name', 'is_unique[m_designation.designation]');
		}

		if($this->form_validation->run() == FALSE)
		{
			$obj['list'] = $this->admin_model->fetch2_db("m_designation",$con);
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('staff_management/desg_edit',$obj);
			$this->load->view('layout/footer_view');
		}
		else
		{
			$desg_name=$this->input->post("desg_name");
			$ip = $admin['ip_addrs'];
			$updt_by = $admin['admin_name'];

			$postdata=array("designation"=>$desg_name, 'ip_address'=>$ip, 'update_by'=>$updt_by);
			$this->admin_model->updatedata('m_designation',$postdata,$con);
			$this->session->set_flashdata('success_dsmsg', 'Designation Updated successfully');
			redirect('madmin/edit_designation/'.$desg_id);
		}
	}

	// Delete Departments
	public function delete_designation()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$id=$this->uri->segment(3);
		$cond=array("desg_id"=>$id);
		$this->admin_model->delete_r("m_designation",$cond);

		$this->session->set_flashdata('success_dsmsg', 'Designation Deleted successfully');

		redirect('madmin/designation');
	}

	// change Password
	public function change_pass()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
	    $datas['title']="Administration";
		$aid=$this->uri->segment(3);
		$uname=$this->uri->segment(4);
		$cond="(a_staff_code='$aid' && a_login_name='$uname')";

		$this->form_validation->set_rules('cpass', 'Confirm Password', 'trim|required|matches[npass]');
		
		if($this->form_validation->run() == FALSE)
		{
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('staff_management/password_change',$datas);
			$this->load->view('layout/footer_view');
		}
		else
		{
			$oldpass=md5($this->input->post('oldpass'));
			$con=array("a_password"=>$oldpass);
			$count=$this->admin_model->fetch2_db("m_admin",$con);
			if ($count->num_rows()!=0)
			{
				$cpass=md5($this->input->post('cpass'));
				$ip = $admin['ip_addrs'];
				$updt_by = $admin['admin_name'];

				$postdata=array('a_password'=>$cpass, 'ip_address'=>$ip, 'update_by'=>$updt_by);
				$this->admin_model->updatedata('m_admin',$postdata,$cond);
				$this->session->set_flashdata('success_cmsg', 'Password changed successfully');
			}
			else
			{
				$this->session->set_flashdata('old_pass', 'Incorrect Password');
			}
			
			redirect('madmin/change_pass/'.$aid.'/'.$uname);
		}
	}

	// Notice Board view
	public function notice_board()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
			$datas['title']="Administration";
		$obj['list'] = $this->admin_model->fetch1_db("m_company_notice");
		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('staff_management/notice_view',$obj);
		$this->load->view('layout/footer_view');
	}

	// Add New Notice
	public function add_notice()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
		$datas['title']='Administration';
		$this->form_validation->set_rules('notice_title', 'Title', 'trim|xss_clean');
		
		if($this->form_validation->run() == FALSE)
		{
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('staff_management/notice_add');
			$this->load->view('layout/footer_view');
		}
		else
		{
			$lan=$this->input->post("language");
			$bnch=$this->input->post("branch");
			if($bnch=="")
			{
				$branch=0;
			}
			else
			{
				$branch=$bnch;
			}
			$dep=$this->input->post("department");
			$title=$this->input->post("notice_title");
			$sdes=$this->input->post("sdes");
			//$pref=$this->input->post("preference");
			$status=$this->input->post("status");
			$ddes=$this->input->post("ddes");
			$dt = date("Y-m-d");
			$ip = $admin['ip_addrs'];
			$updt_by = $admin['admin_name'];

			$postdata=array("notice_language"=>$lan, "notice_title"=>$title, "notice_short_desc"=>$sdes, "branch_id"=>$branch, "dep_id"=>$dep,"notice_status"=>$status, "notice_detailed_desc"=>$ddes, 'created_date'=>$dt, 'ip_address'=>$ip, 'update_by'=>$updt_by);
			$this->admin_model->insert('m_company_notice',$postdata);

			$this->session->set_flashdata('success_nmsg', 'Company Notice Added successfully');
			redirect('madmin/add_notice');
		}
	}

	// Edit Notice
	public function edit_notice()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
		$datas['title']='Administration';
		$notice_id=$this->uri->segment(3);
		if($notice_id=="")
		{
			redirect('madmin/dashboard');
		}
		$con=array("notice_id"=>$notice_id);

		$this->form_validation->set_rules('notice_title', 'Title', 'trim|xss_clean');
		
		if($this->form_validation->run() == FALSE)
		{
			$obj['list'] = $this->admin_model->fetch2_db("m_company_notice",$con);
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('staff_management/notice_edit',$obj);
			$this->load->view('layout/footer_view');
		}
		else
		{
			$lan=$this->input->post("language");
			$bnch=$this->input->post("branch");
			if($bnch=="")
			{
				$branch=0;
			}
			else
			{
				$branch=$bnch;
			}
			$dep=$this->input->post("department");
			$title=$this->input->post("notice_title");
			$sdes=$this->input->post("sdes");
			$pref=$this->input->post("preference");
			$status=$this->input->post("status");
			$ddes=$this->input->post("ddes");
			$ip = $admin['ip_addrs'];
			$updt_by = $admin['admin_name'];

			$postdata=array("notice_language"=>$lan, "notice_title"=>$title, "notice_short_desc"=>$sdes, "branch_id"=>$branch, "dep_id"=>$dep, "notice_status"=>$status, "notice_detailed_desc"=>$ddes, 'ip_address'=>$ip, 'update_by'=>$updt_by);
			
			$this->admin_model->updatedata('m_company_notice',$postdata,$con);
			
			$this->session->set_flashdata('success_nmsg', 'Company Notice Updated successfully');
			redirect('madmin/edit_notice'."/".$notice_id);
		}
	}

	// Delete Company Notice
	public function delete_notice()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$n_id=$this->uri->segment(3);
		$cond=array("notice_id"=>$n_id);
		$this->admin_model->delete_r("m_company_notice",$cond);

		$this->session->set_flashdata('success_nmsg', 'Notice Deleted successfully');

		redirect('madmin/notice_board');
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
	{    
    	$this->session->unset_userdata('mazaya_in');
    	$this->session->sess_destroy();
		redirect('madmin/index','refresh');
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
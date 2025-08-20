<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class ms_search extends CI_Controller //Anoopa
{
	public function __construct()
	{
		parent::__construct();
		
		$this->load->model('admin_model');
		$this->clear_cache();	
	}
	//indexing function
	public function index()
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
		$this->load->view('staff_management/staff_search');
		$this->load->view('layout/footer_view');
	}
	public function staff_search()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
		$datas['title']='Administration';

		$name=$this->input->post("name");
		$loginid=$this->input->post("loginid");
		$branch=$this->input->post("branch");
		$role=$this->input->post("role");
		$department=$this->input->post("department");
		$team=$this->input->post("team");
		$status=$this->input->post("status");

		if ($name=="" && $loginid=="" && $branch=="" && $role=="" && $department=="" && $team=="" && $status=="") 
		{
			$datas['staf']=$this->admin_model->fetch1_db('m_admin');
		}
		
		elseif ($name!="" && $loginid=="" && $branch=="" && $role=="" && $department=="" && $team=="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid!="" && $branch=="" && $role=="" && $department=="" && $team=="" && $status=="") 
		{
			$con="(a_login_name LIKE '$loginid%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid=="" && $branch!="" && $role=="" && $department=="" && $team=="" && $status=="") 
		{
			$con="(branch_id LIKE '$branch%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid=="" && $branch=="" && $role!="" && $department=="" && $team=="" && $status=="") 
		{
			$con="(primaryrole_id LIKE '$role%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid=="" && $branch=="" && $role=="" && $department!="" && $team=="" && $status=="") 
		{
			$con="(department_id LIKE '$department%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid=="" && $branch=="" && $role=="" && $department=="" && $team!="" && $status=="") 
		{
			$con="(team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid=="" && $branch=="" && $role=="" && $department=="" && $team=="" && $status!="") 
		{
			$con="(a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}

		elseif ($name!="" && $loginid!="" && $branch=="" && $role=="" && $department=="" && $team=="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid=="" && $branch!="" && $role=="" && $department=="" && $team=="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && branch_id LIKE '$branch%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid=="" && $branch=="" && $role!="" && $department=="" && $team=="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && primaryrole_id LIKE '$role%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid=="" && $branch=="" && $role=="" && $department!="" && $team=="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && department_id LIKE '$department%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid=="" && $branch=="" && $role=="" && $department=="" && $team!="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid=="" && $branch=="" && $role=="" && $department=="" && $team=="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid!="" && $branch!="" && $role=="" && $department=="" && $team=="" && $status=="") 
		{
			$con="(a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid!="" && $branch=="" && $role!="" && $department=="" && $team=="" && $status=="") 
		{
			$con="(a_login_name LIKE '$loginid%' && primaryrole_id LIKE '$role%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid!="" && $branch=="" && $role=="" && $department!="" && $team=="" && $status=="") 
		{
			$con="(a_login_name LIKE '$loginid%' && department_id LIKE '$department%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid!="" && $branch=="" && $role=="" && $department=="" && $team!="" && $status=="") 
		{
			$con="(a_login_name LIKE '$loginid%' && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid!="" && $branch=="" && $role=="" && $department=="" && $team=="" && $status!="") 
		{
			$con="(a_login_name LIKE '$loginid%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid=="" && $branch!="" && $role!="" && $department=="" && $team=="" && $status=="") 
		{
			$con="(branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid=="" && $branch!="" && $role=="" && $department!="" && $team=="" && $status=="") 
		{
			$con="(branch_id LIKE '$branch%' && department_id LIKE '$department%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid=="" && $branch!="" && $role=="" && $department=="" && $team!="" && $status=="") 
		{
			$con="(branch_id LIKE '$branch%' && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid=="" && $branch!="" && $role=="" && $department=="" && $team=="" && $status!="") 
		{
			$con="(branch_id LIKE '$branch%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid=="" && $branch=="" && $role!="" && $department!="" && $team=="" && $status=="") 
		{
			$con="(primaryrole_id LIKE '$role%' && department_id LIKE '$department%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid=="" && $branch=="" && $role!="" && $department=="" && $team!="" && $status=="") 
		{
			$con="(primaryrole_id LIKE '$role%' && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid=="" && $branch=="" && $role!="" && $department=="" && $team=="" && $status!="") 
		{
			$con="(primaryrole_id LIKE '$role%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid=="" && $branch=="" && $role=="" && $department!="" && $team!="" && $status=="") 
		{
			$con="(department_id LIKE '$department%' && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid=="" && $branch=="" && $role=="" && $department!="" && $team=="" && $status!="") 
		{
			$con="(department_id LIKE '$department%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid=="" && $branch=="" && $role=="" && $department=="" && $team!="" && $status!="") 
		{
			$con="(team_id LIKE '$team%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}

		elseif ($name!="" && $loginid!="" && $branch!="" && $role=="" && $department=="" && $team=="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid!="" && $branch=="" && $role!="" && $department=="" && $team=="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && primaryrole_id LIKE '$role%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid!="" && $branch=="" && $role=="" && $department!="" && $team=="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && department_id LIKE '$department%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid!="" && $branch=="" && $role=="" && $department=="" && $team!="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid!="" && $branch=="" && $role=="" && $department=="" && $team=="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid=="" && $branch!="" && $role!="" && $department=="" && $team=="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid=="" && $branch!="" && $role=="" && $department!="" && $team=="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && branch_id LIKE '$branch%' && department_id LIKE '$department%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid=="" && $branch!="" && $role=="" && $department=="" && $team!="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && branch_id LIKE '$branch%' && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid=="" && $branch!="" && $role=="" && $department=="" && $team=="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && branch_id LIKE '$branch%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid=="" && $branch=="" && $role!="" && $department!="" && $team=="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && primaryrole_id LIKE '$role% && department_id LIKE '$department%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid=="" && $branch=="" && $role!="" && $department=="" && $team!="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && primaryrole_id LIKE '$role% && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid=="" && $branch=="" && $role!="" && $department=="" && $team=="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && primaryrole_id LIKE '$role% && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid=="" && $branch=="" && $role=="" && $department!="" && $team!="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && department_id LIKE '$department%' && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid=="" && $branch=="" && $role=="" && $department!="" && $team=="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && department_id LIKE '$department%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid=="" && $branch=="" && $role=="" && $department=="" && $team!="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && team_id LIKE '$team%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid!="" && $branch!="" && $role!="" && $department=="" && $team=="" && $status=="") 
		{
			$con="(a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid!="" && $branch!="" && $role=="" && $department!="" && $team=="" && $status=="") 
		{
			$con="(a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && department_id LIKE '$department%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid!="" && $branch!="" && $role=="" && $department=="" && $team!="" && $status=="") 
		{
			$con="(a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid!="" && $branch!="" && $role=="" && $department=="" && $team=="" && $status!="") 
		{
			$con="(a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid!="" && $branch=="" && $role!="" && $department!="" && $team=="" && $status=="") 
		{
			$con="(a_login_name LIKE '$loginid%' && primaryrole_id LIKE '$role%' && department_id LIKE '$department%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid!="" && $branch=="" && $role!="" && $department=="" && $team!="" && $status=="") 
		{
			$con="(a_login_name LIKE '$loginid%' && primaryrole_id LIKE '$role%' && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid!="" && $branch=="" && $role!="" && $department=="" && $team=="" && $status!="") 
		{
			$con="(a_login_name LIKE '$loginid%' && primaryrole_id LIKE '$role%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid!="" && $branch=="" && $role=="" && $department!="" && $team!="" && $status=="") 
		{
			$con="(a_login_name LIKE '$loginid%' && department_id LIKE '$department%' && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid!="" && $branch=="" && $role=="" && $department!="" && $team=="" && $status!="") 
		{
			$con="(a_login_name LIKE '$loginid%' && department_id LIKE '$department%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid!="" && $branch=="" && $role=="" && $department=="" && $team!="" && $status!="") 
		{
			$con="(a_login_name LIKE '$loginid%' && team_id LIKE '$team%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid=="" && $branch!="" && $role!="" && $department!="" && $team=="" && $status=="") 
		{
			$con="(branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%' && department_id LIKE '$department%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid=="" && $branch!="" && $role!="" && $department=="" && $team!="" && $status=="") 
		{
			$con="(branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%' && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid=="" && $branch!="" && $role!="" && $department=="" && $team=="" && $status!="") 
		{
			$con="(branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid=="" && $branch!="" && $role=="" && $department!="" && $team!="" && $status=="") 
		{
			$con="(branch_id LIKE '$branch%' && department_id LIKE '$department%' && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid=="" && $branch!="" && $role=="" && $department!="" && $team=="" && $status!="") 
		{
			$con="(branch_id LIKE '$branch%' && department_id LIKE '$department%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid=="" && $branch!="" && $role=="" && $department=="" && $team!="" && $status!="") 
		{
			$con="(branch_id LIKE '$branch%' && team_id LIKE '$team%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid=="" && $branch=="" && $role!="" && $department!="" && $team!="" && $status=="") 
		{
			$con="(primaryrole_id LIKE '$role%' && department_id LIKE '$department%' && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid=="" && $branch=="" && $role!="" && $department!="" && $team=="" && $status!="") 
		{
			$con="(primaryrole_id LIKE '$role%' && department_id LIKE '$department%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid=="" && $branch=="" && $role!="" && $department=="" && $team!="" && $status!="") 
		{
			$con="(primaryrole_id LIKE '$role%' && team_id LIKE '$team%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid=="" && $branch=="" && $role=="" && $department!="" && $team!="" && $status!="") 
		{
			$con="(department_id LIKE '$department%' && team_id LIKE '$team%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}

		elseif ($name!="" && $loginid!="" && $branch!="" && $role!="" && $department=="" && $team=="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid!="" && $branch!="" && $role=="" && $department!="" && $team=="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && department_id LIKE '$department%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid!="" && $branch!="" && $role=="" && $department=="" && $team!="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid!="" && $branch!="" && $role=="" && $department=="" && $team=="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid!="" && $branch=="" && $role!="" && $department!="" && $team=="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && primaryrole_id LIKE '$role%' && department_id LIKE '$department%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid!="" && $branch=="" && $role!="" && $department=="" && $team!="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && primaryrole_id LIKE '$role%' && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid!="" && $branch=="" && $role!="" && $department=="" && $team=="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && primaryrole_id LIKE '$role%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid!="" && $branch=="" && $role=="" && $department!="" && $team!="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && department_id LIKE '$department%' && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid!="" && $branch=="" && $role=="" && $department!="" && $team=="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && department_id LIKE '$department%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid!="" && $branch=="" && $role=="" && $department=="" && $team!="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && team_id LIKE '$team%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid=="" && $branch!="" && $role!="" && $department!="" && $team=="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%' && department_id LIKE '$department%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid=="" && $branch!="" && $role!="" && $department=="" && $team!="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%' && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid=="" && $branch!="" && $role!="" && $department=="" && $team=="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid=="" && $branch!="" && $role=="" && $department!="" && $team!="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && branch_id LIKE '$branch%' && department_id LIKE '$department%' && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid=="" && $branch!="" && $role=="" && $department!="" && $team=="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && branch_id LIKE '$branch%' && department_id LIKE '$department%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid=="" && $branch!="" && $role=="" && $department=="" && $team!="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && branch_id LIKE '$branch%' && team_id LIKE '$team%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid=="" && $branch=="" && $role!="" && $department!="" && $team!="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && primaryrole_id LIKE '$role%' && department_id LIKE '$department%' && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid=="" && $branch=="" && $role!="" && $department!="" && $team=="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && primaryrole_id LIKE '$role%' && department_id LIKE '$department%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid=="" && $branch=="" && $role!="" && $department=="" && $team!="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && primaryrole_id LIKE '$role%' && team_id LIKE '$team%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid=="" && $branch=="" && $role=="" && $department!="" && $team!="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && department_id LIKE '$department%' && team_id LIKE '$team%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid!="" && $branch!="" && $role!="" && $department!="" && $team=="" && $status=="") 
		{
			$con="(a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%' && department_id LIKE '$department%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid!="" && $branch!="" && $role!="" && $department=="" && $team!="" && $status=="") 
		{
			$con="(a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%' && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid!="" && $branch!="" && $role!="" && $department=="" && $team=="" && $status!="") 
		{
			$con="(a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid!="" && $branch!="" && $role!="" && $department=="" && $team=="" && $status!="") 
		{
			$con="(a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid!="" && $branch!="" && $role=="" && $department!="" && $team!="" && $status=="") 
		{
			$con="(a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && department_id LIKE '$department%' && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid!="" && $branch!="" && $role=="" && $department!="" && $team=="" && $status!="") 
		{
			$con="(a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && department_id LIKE '$department%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid!="" && $branch!="" && $role=="" && $department=="" && $team!="" && $status!="") 
		{
			$con="(a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && team_id LIKE '$team%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid=="" && $branch!="" && $role!="" && $department!="" && $team!="" && $status=="") 
		{
			$con="(branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%' && department_id LIKE '$department%' && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid=="" && $branch!="" && $role!="" && $department!="" && $team=="" && $status!="") 
		{
			$con="(branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%' && department_id LIKE '$department%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid=="" && $branch!="" && $role!="" && $department=="" && $team!="" && $status!="") 
		{
			$con="(branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%' && team_id LIKE '$team%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid=="" && $branch!="" && $role=="" && $department!="" && $team!="" && $status!="") 
		{
			$con="(branch_id LIKE '$branch%' && department_id LIKE '$department%' && team_id LIKE '$team%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid=="" && $branch=="" && $role!="" && $department!="" && $team!="" && $status!="") 
		{
			$con="(primaryrole_id LIKE '$role%' && department_id LIKE '$department%' && team_id LIKE '$team%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}

		elseif ($name!="" && $loginid!="" && $branch!="" && $role!="" && $department!="" && $team=="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%' && department_id LIKE '$department%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid!="" && $branch!="" && $role!="" && $department=="" && $team!="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%' && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid!="" && $branch!="" && $role!="" && $department=="" && $team=="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid!="" && $branch!="" && $role!="" && $department=="" && $team!="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%' && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid!="" && $branch!="" && $role!="" && $department=="" && $team=="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid!="" && $branch!="" && $role=="" && $department!="" && $team!="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && department_id LIKE '$department%' && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid!="" && $branch!="" && $role=="" && $department!="" && $team=="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && department_id LIKE '$department%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid!="" && $branch!="" && $role=="" && $department=="" && $team!="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && team_id LIKE '$team%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid!="" && $branch!="" && $role=="" && $department!="" && $team=="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && department_id LIKE '$department%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid!="" && $branch!="" && $role=="" && $department!="" && $team!="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && department_id LIKE '$department%' && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid!="" && $branch=="" && $role=="" && $department!="" && $team!="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && department_id LIKE '$department%' && team_id LIKE '$team%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid!="" && $branch=="" && $role!="" && $department!="" && $team!="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && primaryrole_id LIKE '$role%' && department_id LIKE '$department%' && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid!="" && $branch=="" && $role!="" && $department!="" && $team=="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && primaryrole_id LIKE '$role%' && department_id LIKE '$department%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid!="" && $branch=="" && $role!="" && $department=="" && $team!="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && primaryrole_id LIKE '$role%' && team_id LIKE '$team%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid=="" && $branch=="" && $role!="" && $department!="" && $team!="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && primaryrole_id LIKE '$role%' && department_id LIKE '$department%' && team_id LIKE '$team%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid=="" && $branch!="" && $role!="" && $department!="" && $team!="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%' && department_id LIKE '$department%' && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid=="" && $branch!="" && $role!="" && $department!="" && $team=="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%' && department_id LIKE '$department%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid=="" && $branch!="" && $role!="" && $department=="" && $team!="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%' && team_id LIKE '$team%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid=="" && $branch!="" && $role=="" && $department!="" && $team!="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && branch_id LIKE '$branch%' && department_id LIKE '$department%' && team_id LIKE '$team%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid!="" && $branch!="" && $role!="" && $department!="" && $team!="" && $status=="") 
		{
			$con="(a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%' && department_id LIKE '$department%' && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid!="" && $branch!="" && $role!="" && $department!="" && $team=="" && $status!="") 
		{
			$con="(a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%' && department_id LIKE '$department%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid!="" && $branch!="" && $role!="" && $department=="" && $team!="" && $status!="") 
		{
			$con="(a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%' && team_id LIKE '$team%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid!="" && $branch!="" && $role=="" && $department!="" && $team!="" && $status!="") 
		{
			$con="(a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && department_id LIKE '$department%' && team_id LIKE '$team%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid!="" && $branch=="" && $role!="" && $department!="" && $team!="" && $status!="") 
		{
			$con="(a_login_name LIKE '$loginid%' && primaryrole_id LIKE '$role%' && department_id LIKE '$department%' && team_id LIKE '$team%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid=="" && $branch!="" && $role!="" && $department!="" && $team!="" && $status!="") 
		{
			$con="(branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%' && department_id LIKE '$department%' && team_id LIKE '$team%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}

		elseif ($name!="" && $loginid!="" && $branch!="" && $role!="" && $department!="" && $team!="" && $status=="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%' && department_id LIKE '$department%' && team_id LIKE '$team%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid!="" && $branch!="" && $role!="" && $department!="" && $team=="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%' && department_id LIKE '$department%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid!="" && $branch!="" && $role!="" && $department=="" && $team!="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%' && team_id LIKE '$team%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid!="" && $branch!="" && $role=="" && $department!="" && $team!="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && department_id LIKE '$department%' && team_id LIKE '$team%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid!="" && $branch=="" && $role!="" && $department!="" && $team!="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && primaryrole_id LIKE '$role%' && department_id LIKE '$department%' && team_id LIKE '$team%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name!="" && $loginid=="" && $branch!="" && $role!="" && $department!="" && $team!="" && $status!="") 
		{
			$con="(a_employee_name LIKE '$name%' && branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%' && department_id LIKE '$department%' && team_id LIKE '$team%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
		elseif ($name=="" && $loginid!="" && $branch!="" && $role!="" && $department!="" && $team!="" && $status!="") 
		{
			$con="(a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%' && department_id LIKE '$department%' && team_id LIKE '$team%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}



		elseif($name!="" && $loginid!="" && $branch!="" && $role!="" && $department!="" && $team!="" && $status!="")
		{
			$con="(a_employee_name LIKE '$name%' && a_login_name LIKE '$loginid%' && branch_id LIKE '$branch%' && primaryrole_id LIKE '$role%' && department_id LIKE '$department%' && team_id LIKE '$team%' && a_status LIKE '$status%')";
			$datas['staf']=$this->admin_model->fetch2_db('m_admin',$con);
		}
	
		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('staff_management/staff_view',$datas);
		$this->load->view('layout/footer_view');
	}



	function clear_cache()//clear session and array if it casched in browser 
    {
        $this->output->set_header("Cache-Control: no-store, no-cache, must-revalidate, no-transform, max-age=0, post-check=0, pre-check=0");
        $this->output->set_header("Pragma: no-cache");
    }
}
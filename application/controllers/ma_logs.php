<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class ma_logs extends CI_Controller //Anoopa
{
	public function __construct()
	{
		parent::__construct();
		
		$this->load->library('form_validation');
		$this->load->model('admin_model');
		$this->load->model('booking_model');
		$this->load->library("pagination");
		$this->clear_cache();	
	}

	//indexing function from login page
	public function index()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
	    $datas['title']="Admiistration";
		$datas['list']=$this->admin_model->get_desc('m_staff_login_history','login_date');

		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('logs/logs_view');
		$this->load->view('layout/footer_view');
	}

	// branch details logs
	public function branch_log()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
        $datas['title']='Administration';
		$datas['list']=$this->admin_model->get_desc('m_branch','updated_date');

		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('logs/branch_log_view');
		$this->load->view('layout/footer_view');
	}

	// Staff management logs
	public function staff_logs()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
        $datas['title']='Administration';
		$datas['list']=$this->admin_model->get_desc('m_admin','updated_date');

		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('logs/staff_log_view');
		$this->load->view('layout/footer_view');
	}

	// Role and Department Logs
	public function role_logs()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$datas['list']=$this->admin_model->get_desc('m_role','updated_date');
		$datas['list1']=$this->admin_model->get_desc('m_department','updated_date');
		$datas['list2']=$this->admin_model->get_desc('m_designation','updated_date');
		$datas['list3']=$this->admin_model->get_desc('m_team','updated_date');

		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('logs/role_log_view');
		$this->load->view('layout/footer_view');
	}

	public function modification_log()
    {       
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh'); 
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
        $datas['title']='Administration';
        $con="(modification_type='I')";  
        $config['base_url'] =base_url()."index.php/ma_logs/modification_log/" ;  
        $config['total_rows'] =$this->booking_model->count1('m_flight_log',$con);
        $config['per_page'] = 10;
        $config["uri_segment"] = 3;
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] =5;
        $this->pagination->initialize($config);
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $datas['num']=$this->booking_model->count1('m_flight_log',$con);
        $datas['links'] = $this->pagination->create_links();
        $datas['mod']=$this->booking_model->selectlog('m_flight_log',$con,$config["per_page"],$page);
        
        $this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('logs/modification_log',$datas);
        $this->load->view('layout/footer_view');
	}

	public function payment_log()
    {       
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh'); 
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
        $datas['title']='Administration';
        $con="(modification_type='P')";  
        $config['base_url'] =base_url()."index.php/ma_logs/payment_log/" ;  
        $config['total_rows'] =$this->booking_model->count1('m_flight_log',$con);
        $config['per_page'] = 10;
        $config["uri_segment"] = 3;
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] =5;
        $this->pagination->initialize($config);
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $datas['num']=$this->booking_model->count1('m_flight_log',$con);
        $datas['links'] = $this->pagination->create_links();
        $datas['pay']=$this->booking_model->selectlog('m_flight_log',$con,$config["per_page"],$page);
        
        $this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('logs/payment_log',$datas);
        $this->load->view('layout/footer_view');
	}

	public function expiry_log()
    {       
        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh'); 
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;
        $datas['title']='Administration';
        $con="(modification_type='expiry_date')";  
        $config['base_url'] =base_url()."index.php/ma_logs/expiry_log/" ;  
        $config['total_rows'] =$this->booking_model->count1('m_flight_log',$con);
        $config['per_page'] = 10;
        $config["uri_segment"] = 3;
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] =5;
        $this->pagination->initialize($config);
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $datas['num']=$this->booking_model->count1('m_flight_log',$con);
        $datas['links'] = $this->pagination->create_links();
        $datas['mod']=$this->booking_model->selectlog('m_flight_log',$con,$config["per_page"],$page);
        
        $this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('logs/booking_expiry_log',$datas);
        $this->load->view('layout/footer_view');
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
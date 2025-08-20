<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class ma_dashboard extends CI_Controller //Anoopa
{
	public function __construct()
	{
		parent::__construct();
		
		$this->load->library('form_validation');
		$this->load->model('admin_model');
		//$this->load->model('booking_model');
	//	$this->load->model('B2b_Model');
		//$this->load->model('admin_model_b2c');
		$this->load->library("pagination");
		$this->clear_cache();	
	}

	// indexing function
	function index()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$config['base_url'] =base_url()."index.php/ma_dashboard/index/" ; 
        $config['total_rows'] =$this->admin_model->count1('m_subagent');               
        $config['per_page'] = 10;
        $config["uri_segment"] = 3;
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] =5;

       	$this->pagination->initialize($config);

       	$page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
       	$datas['num']=$this->admin_model->count1('m_subagent');
   		$datas['links'] = $this->pagination->create_links();

		$datas['sub']=$bok=$this->admin_model->selectp2('m_subagent',$config["per_page"],$page,'subagent_id','desc');

		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('dashboard/subagents',$datas);
		$this->load->view('layout/footer_view');
	}

	// subagent Active
	public function sactive()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$id=$this->uri->segment(3);
		if($id=="")
		{
			redirect('madmin/dashboard');
		}
		$con=array('subagent_id'=>$id);
		$data=array('sub_status'=>1);		
		$this->admin_model->updatedata('m_subagent',$data,$con);		
		redirect('ma_dashboard/index');
	}

	// subagent Deactive
	public function sdeactive()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$id=$this->uri->segment(3);			
		$con=array('subagent_id'=>$id);
		$data=array('sub_status'=>0);		
		$this->admin_model->updatedata('m_subagent',$data,$con);		
		redirect('ma_dashboard/index');
	}

	// client list function
	function client()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$config['base_url'] =base_url()."index.php/ma_dashboard/client/" ; 
        $config['total_rows'] =$this->admin_model->count1('m_client');               
        $config['per_page'] = 10;
        $config["uri_segment"] = 3;
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] =5;

       	$this->pagination->initialize($config);

       	$page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
       	$datas['num']=$this->admin_model->count1('m_client');
   		$datas['links'] = $this->pagination->create_links();

		$datas['clt']=$bok=$this->admin_model->selectp2('m_client',$config["per_page"],$page,'client_id','desc');

		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('dashboard/client',$datas);
		$this->load->view('layout/footer_view');
	}

	// subagent Active
	public function cactive()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$id=$this->uri->segment(3);				
		$con=array('client_id'=>$id);
		$data=array('client_status'=>1);		
		$this->admin_model->updatedata('m_client',$data,$con);		
		redirect('ma_dashboard/client');
	}

	// subagent Deactive
	public function cdeactive()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$id=$this->uri->segment(3);				
		$con=array('client_id'=>$id);
		$data=array('client_status'=>0);		
		$this->admin_model->updatedata('m_client',$data,$con);		
		redirect('ma_dashboard/client');
	}

	// flight list function
	function flight()
	{
		if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

        $datas['brn']=$this->booking_model->select('m_branch');
        $con="(user_id=0 AND BookingRefId!='XXXXX')";

        $config['base_url'] =base_url()."index.php/ma_flight_booking/index/" ;
        $config['total_rows'] =$this->booking_model->count1('flight_booking_reports',$con);
        $config['per_page'] = 100;
        $config["uri_segment"] = 3;
        $config["total_rows"] / $config["per_page"];
        $config["num_links"] =5;

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $datas['num']=$this->booking_model->count1('flight_booking_reports',$con);
        $datas['links'] = $this->pagination->create_links();

        $datas['bok']=$this->booking_model->selectpf1('flight_booking_reports',$con,$config["per_page"],$page);

        $this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('booking/flight_booking',$datas);
        $this->load->view('layout/footer_view');
	}

	// hotel list function
	function hotel()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$con=array('services'=>'hotels');
		$config['base_url'] =base_url()."index.php/ma_dashboard/hotel/" ; 
        $config['total_rows'] =$this->admin_model->count2('m_subagent_order',$con);               
        $config['per_page'] = 10;
        $config["uri_segment"] = 3;
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] =5;

       	$this->pagination->initialize($config);

       	$page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
       	$datas['num']=$this->admin_model->count2('m_subagent_order',$con);
   		$datas['links'] = $this->pagination->create_links();

		$datas['bok']=$bok=$this->admin_model->selectp1('m_subagent_order',$con,$config["per_page"],$page);

		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('dashboard/hotel',$datas);
		$this->load->view('layout/footer_view');
	}
	
	function pnrhold()
	{
		if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;

        $datas['brn']=$this->booking_model->select('m_branch');
        $con="(user_id=0 AND BookingStatus='pnrhold')";
        $config['base_url'] =base_url()."index.php/ma_flight_booking/index/" ;
        $config['total_rows'] =$this->booking_model->count1('flight_booking_reports',$con);
        $config['per_page'] = 100;
        $config["uri_segment"] = 3;
        $config["total_rows"] / $config["per_page"];
        $config["num_links"] =5;

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $datas['num']=$this->booking_model->count1('flight_booking_reports',$con);
        $datas['links'] = $this->pagination->create_links();

        $datas['bok']=$this->booking_model->selectpf('flight_booking_reports',$con,$config["per_page"],$page);

        $this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('dashboard/issue',$datas);
        $this->load->view('layout/footer_view');
	}
	function issue()
	{
		if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;

        $datas['brn']=$this->booking_model->select('m_branch');
        $con="(user_id=0 AND BookingStatus='issue')";
        $config['base_url'] =base_url()."index.php/ma_flight_booking/index/" ;
        $config['total_rows'] =$this->booking_model->count1('flight_booking_reports',$con);
        $config['per_page'] = 100;
        $config["uri_segment"] = 3;
        $config["total_rows"] / $config["per_page"];
        $config["num_links"] =5;

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $datas['num']=$this->booking_model->count1('flight_booking_reports',$con);
        $datas['links'] = $this->pagination->create_links();

        $datas['bok']=$this->booking_model->selectpf('flight_booking_reports',$con,$config["per_page"],$page);

        $this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('dashboard/issue',$datas);
        $this->load->view('layout/footer_view');
	}
	function ticketed()
	{
		if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;

        $datas['brn']=$this->booking_model->select('m_branch');
        $con="(user_id=0 AND BookingStatus='ticketed')";
        $config['base_url'] =base_url()."index.php/ma_flight_booking/index/" ;
        $config['total_rows'] =$this->booking_model->count1('flight_booking_reports',$con);
        $config['per_page'] = 100;
        $config["uri_segment"] = 3;
        $config["total_rows"] / $config["per_page"];
        $config["num_links"] =5;

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $datas['num']=$this->booking_model->count1('flight_booking_reports',$con);
        $datas['links'] = $this->pagination->create_links();

        $datas['bok']=$this->booking_model->selectpf('flight_booking_reports',$con,$config["per_page"],$page);

        $this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('dashboard/ticketed',$datas);
        $this->load->view('layout/footer_view');
	}
	function proccessCancel()
	{
		if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;

        $datas['brn']=$this->booking_model->select('m_branch');
        $con="(BookingStatus='processCancel')";
        $config['base_url'] =base_url()."index.php/ma_flight_booking/index/" ;
        $config['total_rows'] =$this->booking_model->count1('flight_booking_reports',$con);
        $config['per_page'] = 100;
        $config["uri_segment"] = 3;
        $config["total_rows"] / $config["per_page"];
        $config["num_links"] =5;

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $datas['num']=$this->booking_model->count1('flight_booking_reports',$con);
        $datas['links'] = $this->pagination->create_links();

        $datas['processCancel']=$processCancel=$this->booking_model->selectpf('flight_booking_reports',$con,$config["per_page"],$page);

        $this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('dashboard/processCancel',$datas);
        $this->load->view('layout/footer_view');
	}
	function cancelled()
	{
		if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

        if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
        $admin=$this->session->userdata('mazaya_in');
        $datas['adm']=$admin;

        $datas['brn']=$this->booking_model->select('m_branch');
        $con="(BookingStatus='cancel')";
        $config['base_url'] =base_url()."index.php/ma_flight_booking/index/" ;
        $config['total_rows'] =$this->booking_model->count1('flight_booking_reports',$con);
        $config['per_page'] = 100;
        $config["uri_segment"] = 3;
        $config["total_rows"] / $config["per_page"];
        $config["num_links"] =5;

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $datas['num']=$this->booking_model->count1('flight_booking_reports',$con);
        $datas['links'] = $this->pagination->create_links();

        $datas['bok']=$this->booking_model->selectpf('flight_booking_reports',$con,$config["per_page"],$page);

        $this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('dashboard/issue',$datas);
        $this->load->view('layout/footer_view');
	}
	function b2c_ticketed()
	{
		if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

        $datas['brn']=$this->booking_model->select('m_branch');
        $con="(user_id!=0 AND BookingStatus='ticketed')";
        $config['base_url'] =base_url()."index.php/ma_dashboard/b2c_ticketed/" ;
        $total_rows =$this->booking_model->fetch2_db('flight_booking_reports',$con);
        $config['total_rows']=$total_rows->num_rows();
        $config['per_page'] = 100;
        $config["uri_segment"] = 3;
        $config["total_rows"] / $config["per_page"];
        $config["num_links"] =5;

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        //$datas['num']=$this->booking_model->count1('flight_booking_reports',$con);
        $datas['links'] = $this->pagination->create_links();

        $datas['bok']=$this->booking_model->selectpf('flight_booking_reports',$con,$config["per_page"],$page);

        $this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('dashboard/b2c_ticketed',$datas);
        $this->load->view('layout/footer_view');
	}
	function b2c_pnrhold()
	{
		if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

        
        $datas['brn']=$this->booking_model->select('m_branch');
        $con="(user_id!=0 AND BookingStatus='pnrhold')";
        $config['base_url'] =base_url()."index.php/ma_flight_booking/index/" ;
        $config['total_rows'] =$this->booking_model->count1('flight_booking_reports',$con);
        $config['per_page'] = 100;
        $config["uri_segment"] = 3;
        $config["total_rows"] / $config["per_page"];
        $config["num_links"] =5;

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $datas['num']=$this->booking_model->count1('flight_booking_reports',$con);
        $datas['links'] = $this->pagination->create_links();

        $datas['bok']=$this->booking_model->selectpf('flight_booking_reports',$con,$config["per_page"],$page);

        $this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('dashboard/b2c_pnrhold',$datas);
        $this->load->view('layout/footer_view');
	}
	function b2c_issue()
	{
		if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

       
        $datas['brn']=$this->booking_model->select('m_branch');
        $con="(user_id!=0 AND BookingStatus='issue')";
        $config['base_url'] =base_url()."index.php/ma_dashboard/b2c_issue" ;
		$total_rows =$this->booking_model->fetch2_db('flight_booking_reports',$con);
        $config['total_rows']=$total_rows->num_rows();
		$config['per_page'] = 100;
        $config["uri_segment"] = 3;
        $config["total_rows"] / $config["per_page"];
        $config["num_links"] =5;

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        
		$datas['links'] = $this->pagination->create_links();

        $datas['bok']=$this->booking_model->selectpf('flight_booking_reports',$con,$config["per_page"],$page);

        $this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('dashboard/b2c_issue',$datas);
        $this->load->view('layout/footer_view');
	}
	/*function b2c_holded()
	{
		if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

        $datas['brn']=$this->booking_model->select('m_branch');
        $con="(user_id!=0 AND BookingStatus='holded')";
        $config['base_url'] =base_url()."index.php/ma_flight_booking/index/" ;
        $config['total_rows'] =$this->booking_model->count1('flight_booking_reports',$con);
        $config['per_page'] = 100;
        $config["uri_segment"] = 3;
        $config["total_rows"] / $config["per_page"];
        $config["num_links"] =5;

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $datas['num']=$this->booking_model->count1('flight_booking_reports',$con);
        $datas['links'] = $this->pagination->create_links();

        $datas['bok']=$this->booking_model->selectpf('flight_booking_reports',$con,$config["per_page"],$page);

        $this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('dashboard/b2c_issue',$datas);
        $this->load->view('layout/footer_view');
	}*/
	function b2c_proccessCancel()
	{
		if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

       
        $datas['brn']=$this->booking_model->select('m_branch');
        $con="(user_id!=0 AND BookingStatus='processCancel')";
        $config['base_url'] =base_url()."index.php/ma_dashboard/b2c_processCancel/" ;
        $total_rows =$this->booking_model->fetch2_db('flight_booking_reports',$con);
		$config['total_rows']=$total_rows->num_rows();
        $config['per_page'] = 100;
        $config["uri_segment"] = 3;
        $config["total_rows"] / $config["per_page"];
        $config["num_links"] =5;

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        //$datas['num']=$this->booking_model->count1('flight_booking_reports',$con);
        $datas['links'] = $this->pagination->create_links();

        $datas['bok']=$this->booking_model->selectpf('flight_booking_reports',$con,$config["per_page"],$page);

        $this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('dashboard/b2c_issue',$datas);
        $this->load->view('layout/footer_view');
	}
	function b2c_cancelled()
	{
		if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

        
        $datas['brn']=$this->booking_model->select('m_branch');
        $con="(user_id!=0 AND BookingStatus='cancel')";
        $config['base_url'] =base_url()."index.php/ma_dashboard/b2c_cancelled/" ;
        $total_rows =$this->booking_model->fetch2_db('flight_booking_reports',$con);
        $config['total_rows']=$total_rows->num_rows();
		$config['per_page'] = 100;
        $config["uri_segment"] = 3;
        $config["total_rows"] / $config["per_page"];
        $config["num_links"] =5;

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        //$datas['num']=$this->booking_model->count1('flight_booking_reports',$con);
        $datas['links'] = $this->pagination->create_links();

        $datas['bok']=$this->booking_model->selectpf('flight_booking_reports',$con,$config["per_page"],$page);

        $this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('dashboard/b2c_issue',$datas);
        $this->load->view('layout/footer_view');
	}
	function b2c_reissue()
	{
		if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

       

        $datas['brn']=$this->booking_model->select('m_branch');
        $con="(user_id!=0 AND BookingStatus='reissuequeue')";
        $config['base_url'] =base_url()."index.php/ma_dashboard/b2c_reissue/" ;
        $total_rows =$this->booking_model->fetch2_db('flight_booking_reports',$con);
        $config['total_rows']=$total_rows->num_rows();
        $config['per_page'] = 100;
        $config["uri_segment"] = 3;
        $config["total_rows"] / $config["per_page"];
        $config["num_links"] =5;

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
       //$datas['num']=$this->booking_model->count1('flight_booking_reports',$con);
        $datas['links'] = $this->pagination->create_links();

        $datas['bok']=$this->booking_model->selectpf('flight_booking_reports',$con,$config["per_page"],$page);

        $this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('dashboard/b2c_issue',$datas);
        $this->load->view('layout/footer_view');
	}
	function b2c_reissued()
	{
		if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

       

        $datas['brn']=$this->booking_model->select('m_branch');
        $con="(user_id!=0 AND BookingStatus='reissued')";
        $config['base_url'] =base_url()."index.php/ma_dashboard/b2c_reissued/" ;
        $total_rows =$this->booking_model->fetch2_db('flight_booking_reports',$con);
        $config['total_rows']=$total_rows->num_rows();
        $config['per_page'] = 100;
        $config["uri_segment"] = 3;
        $config["total_rows"] / $config["per_page"];
        $config["num_links"] =5;

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
       // $datas['num']=$this->booking_model->count1('flight_booking_reports',$con);
        $datas['links'] = $this->pagination->create_links();

        $datas['bok']=$this->booking_model->selectpf('flight_booking_reports',$con,$config["per_page"],$page);

        $this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('dashboard/b2c_issue',$datas);
        $this->load->view('layout/footer_view');
	}
	function b2c_refund()
	{
		if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

        $datas['brn']=$this->booking_model->select('m_branch');
        $con="(user_id!=0 AND BookingStatus='refund')";
        $config['base_url'] =base_url()."index.php/ma_dashboard/b2c_refund/" ;
        $total_rows =$this->booking_model->fetch2_db('flight_booking_reports',$con);
        $config['total_rows']=$total_rows->num_rows();
        $config['per_page'] = 100;
        $config["uri_segment"] = 3;
        $config["total_rows"] / $config["per_page"];
        $config["num_links"] =5;

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
       // $datas['num']=$this->booking_model->count1('flight_booking_reports',$con);
        $datas['links'] = $this->pagination->create_links();

        $datas['bok']=$this->booking_model->selectpf('flight_booking_reports',$con,$config["per_page"],$page);

        $this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('dashboard/b2c_issue',$datas);
        $this->load->view('layout/footer_view');
	}
	function b2c_refunded()
	{
		if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

        $datas['brn']=$this->booking_model->select('m_branch');
        $con="(user_id!=0 AND BookingStatus='refunded')";
        $config['base_url'] =base_url()."index.php/ma_dashboard/b2c_refunded/" ;
        $config['total_rows'] =$this->booking_model->count1('flight_booking_reports',$con);
        $config['per_page'] = 100;
        $config["uri_segment"] = 3;
        $config["total_rows"] / $config["per_page"];
        $config["num_links"] =5;

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $datas['num']=$this->booking_model->count1('flight_booking_reports',$con);
        $datas['links'] = $this->pagination->create_links();

        $datas['bok']=$this->booking_model->selectpf('flight_booking_reports',$con,$config["per_page"],$page);

        $this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('dashboard/b2c_issue',$datas);
        $this->load->view('layout/footer_view');
	}
	function b2c_disputes()
	{
		if(!$this->session->userdata('mazaya_in'))
        {
            redirect('madmin/index','refresh');
        }
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

        $datas['brn']=$this->booking_model->select('m_branch');
        $con="(user_id!=0 AND BookingStatus='disputes')";
        $config['base_url'] =base_url()."index.php/ma_dashboard/b2c_disputes/" ;
        $total_rows =$this->booking_model->fetch2_db('flight_booking_reports',$con);
        $config['total_rows']=$total_rows->num_rows();
        $config['per_page'] = 100;
        $config["uri_segment"] = 3;
        $config["total_rows"] / $config["per_page"];
        $config["num_links"] =5;

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        //$datas['num']=$this->booking_model->count1('flight_booking_reports',$con);
        $datas['links'] = $this->pagination->create_links();

        $datas['bok']=$this->booking_model->selectpf('flight_booking_reports',$con,$config["per_page"],$page);

        $this->load->view('layout/header_view',$datas);
        $this->load->view('layout/sidebar_view',$datas);
        $this->load->view('dashboard/b2c_issue',$datas);
        $this->load->view('layout/footer_view');
	}
	function b2c_h_ticketed()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
		
		$datas['brn']=$this->booking_model->select('m_branch');
		$con="(ticket_status='vouchered' AND sales_channel='online-dc' AND services='hotels')";
		$config['base_url'] =base_url()."index.php/ma_booking/b2c_booking/" ; 
        $config['total_rows'] =$this->booking_model->count1('m_subagent_order',$con);               
        $config['per_page'] = 100;
        $config["uri_segment"] = 3;
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] =5;

       	$this->pagination->initialize($config);

       	$page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
       	$datas['num']=$this->admin_model->count2('m_subagent_order',$con);
   		$datas['links'] = $this->pagination->create_links();

		$datas['bok']=$bok=$this->booking_model->selectp('m_subagent_order',$con,$config["per_page"],$page);
		$brf=0;
		foreach ($bok->result() as $raw)
		{
 			$brf=$raw->booking_ref_id;
 		}
 			 	  
		$con1="(m_subagent_order.booking_ref_id='$brf' AND m_subagent_order.subagent_id=m_client.client_id)";
 		$datas['cnf']=$cnf=$this->booking_model->select1('m_subagent_order,m_client',$con1);

		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('dashboard/b2c_h_ticketed',$datas);
		$this->load->view('layout/footer_view');
	}
	
	function b2c_h_cancelled()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh');
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$con="(ticket_status='cancelled' AND sales_channel='online-dc' AND services='hotels')";
		$config['base_url'] =base_url()."index.php/ma_dashboard/b2c_h_cancelled/" ; 
        $config['total_rows'] =$this->admin_model->count2('m_subagent_order',$con);               
        $config['per_page'] = 100;
        $config["uri_segment"] = 3;
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] =5;

       	$this->pagination->initialize($config);

       	$page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
       	$datas['num']=$this->admin_model->count2('m_subagent_order',$con);
   		$datas['links'] = $this->pagination->create_links();

		$datas['bok']=$bok=$this->admin_model->selectp1('m_subagent_order',$con,$config["per_page"],$page);
		$brf=0;
		foreach ($bok->result() as $raw)
		{
 			$brf=$raw->booking_ref_id;
 		}
 			 	  
		$con1="(m_subagent_order.booking_ref_id='$brf' AND m_subagent_order.subagent_id=m_client.client_id)";
 		$datas['cnf']=$cnf=$this->booking_model->select1('m_subagent_order,m_client',$con1);

		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('booking/b2c_booking',$datas);
		$this->load->view('layout/footer_view');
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
        $datas['title']="Dashboard";
		$aid=$this->uri->segment(3);
		$uname=$this->uri->segment(4);
		
		$cond="(a_staff_code='$aid' && a_login_name='$uname')";

		$this->form_validation->set_rules('cpass', 'Confirm Password', 'trim|required|matches[npass]');
		
		if($this->form_validation->run() == FALSE)
		{
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('dashboard/password_change',$datas);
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
				$postdata=array('a_password'=>$cpass);
				$this->admin_model->updatedata('m_admin',$postdata,$cond);
				$this->session->set_flashdata('success_cmsg', 'Password changed successfully');
			}
			else
			{
				$this->session->set_flashdata('old_pass', 'Incorrect Password');
			}
			
			redirect('ma_dashboard/change_pass/'.$aid.'/'.$uname);
		}
	}

	//visa status list
   	public function status_list()
   	{
       if(!$this->session->userdata('mazaya_in'))
       {
           redirect('madmin/index','refresh');
       }
       $admin=$this->session->userdata('mazaya_in');
       $datas['adm']=$admin;

       $status=$this->uri->segment(3);

       $con="(m_visa_attachment.visa_status = '$status' AND m_visa_order.created_at >= '2018-10-17' AND m_visa_order.visa_ref_no=m_visa_attachment.main_ref_no AND m_visa_order.deleted != 0)";
       $field="m_visa_order.id";
       $datas['list']=$this->admin_model->ordrfetch2('m_visa_order,m_visa_attachment',$con,$field,'DESC');
       $datas['status']=$status;

       $this->load->view('layout/header_view',$datas);
       $this->load->view('layout/sidebar_view');
       $this->load->view('dashboard/status_list',$datas);
       $this->load->view('layout/footer_view');

   	}

   	//visa status list
   	public function status_list_b2c()
   	{
       if(!$this->session->userdata('mazaya_in'))
       {
           redirect('madmin/index','refresh');
       }
       $admin=$this->session->userdata('mazaya_in');
       $datas['adm']=$admin;

       $status=$this->uri->segment(3);

       $con="(m_visa_attachment_b2c.visa_status = '$status' AND m_visa_order_b2c.visa_ref_no = m_visa_attachment_b2c.main_ref_no)";
       $field="m_visa_order_b2c.id";
       $datas['list']=$this->admin_model_b2c->ordrfetch('m_visa_order_b2c,m_visa_attachment_b2c',$con,$field,'DESC');
       $datas['status']=$status;

       $this->load->view('layout/header_view',$datas);
       $this->load->view('layout/sidebar_view');
       $this->load->view('dashboard/status_list_b2c',$datas);
       $this->load->view('layout/footer_view');
   	}

   	public function filter_visa_bar()
	{
		$year = $_POST['year'];
		$cond="(m_visa_attachment.created_date LIKE '%$year%' AND m_visa_order.visa_ref_no = m_visa_attachment.main_ref_no AND m_visa_order.deleted != 0)";
		
		$field="*,m_visa_attachment.b2b_markup as b2b_mkp,m_visa_attachment.branch_markup as branch_mkp,m_visa_attachment.price as prc,m_visa_attachment.base_amount as base_amt,m_visa_attachment.created_date as cre_date";
		$vis=$this->admin_model->fetch3_db('m_visa_attachment,m_visa_order',$cond,$field);

		//echo "<pre>";print_r($vis->result());die;

		$jan=0; $feb=0; $mar=0; $apr=0; $may=0; $jun=0; $jul=0; $aug=0; $sep=0; $oct=0; $nov=0; $dec=0;
		$jan1=0; $feb1=0; $mar1=0; $apr1=0; $may1=0; $jun1=0; $jul1=0; $aug1=0; $sep1=0; $oct1=0; $nov1=0; $dec1=0;
		$jan2=0; $feb2=0; $mar2=0; $apr2=0; $may2=0; $jun2=0; $jul2=0; $aug2=0; $sep2=0; $oct2=0; $nov2=0; $dec2=0;
  		foreach ($vis->result() as $key => $value)
  		{
			$gdate=$value->cre_date;
			$orderdate = explode('-', $gdate);
			$month = $orderdate[1];
			
			if ($month==1) 
			{
				$jan = $jan+$value->b2b_mkp + $value->branch_mkp;
				if ($value->visa_status!="rejected") {
					$jan1 = $jan1+$value->prc;
					$jan2 = $jan2+$value->base_amt;
				}
			}
			elseif ($month==2)
			{
				$feb = $feb+$value->b2b_mkp + $value->branch_mkp;
				if ($value->visa_status!="rejected") {
					$feb1 = $feb1+$value->prc;
					$feb2 = $feb2+$value->base_amt;
				}
			}
			elseif ($month==3)
			{
				$mar = $mar+$value->b2b_mkp + $value->branch_mkp;
				if ($value->visa_status!="rejected") {
					$mar1 = $mar1+$value->prc;
					$mar2 = $mar2+$value->base_amt;
				}
			}
			elseif ($month==4)
			{
				$apr = $apr+$value->b2b_mkp + $value->branch_mkp;
				if ($value->visa_status!="rejected") {
					$apr1 = $apr1+$value->prc;
					$apr2 = $apr2+$value->base_amt;
				}
			}
			elseif ($month==5)
			{
				$may = $may+$value->b2b_mkp + $value->branch_mkp;
				if ($value->visa_status!="rejected") {
					$may1 = $may1+$value->prc;
					$may2 = $may2+$value->base_amt;
				}
			}
			elseif ($month==6)
			{
				$jun = $jun+$value->b2b_mkp + $value->branch_mkp;
				if ($value->visa_status!="rejected") {
					$jun1 = $jun1+$value->prc;
					$jun2 = $jun2+$value->base_amt;
				}
			}
			elseif ($month==7)
			{
				$jul = $jul+$value->b2b_mkp + $value->branch_mkp;
				if ($value->visa_status!="rejected") {
					$jul1 = $jul1+$value->prc;
					$jul2 = $jul2+$value->base_amt;
				}
			}
			elseif ($month==8)
			{
				$aug = $aug+$value->b2b_mkp + $value->branch_mkp;
				if ($value->visa_status!="rejected") {
					$aug1 = $aug1+$value->prc;
					$aug2 = $aug2+$value->base_amt;
				}
			}
			elseif ($month==9)
			{
				$sep = $sep+$value->b2b_mkp + $value->branch_mkp;
				if ($value->visa_status!="rejected") {
					$sep1 = $sep1+$value->prc;
					$sep2 = $sep2+$value->base_amt;
				}
			}
			elseif ($month==10)
			{
				$oct = $oct+$value->b2b_mkp + $value->branch_mkp;
				if ($value->visa_status!="rejected") {
					$oct1 = $oct1+$value->prc;
					$oct2 = $oct2+$value->base_amt;
				}
			}
			elseif ($month==11)
			{
				$nov = $nov+$value->b2b_mkp + $value->branch_mkp;
				if ($value->visa_status!="rejected") {
					$nov1 = $nov1+$value->prc;
					$nov2 = $nov2+$value->base_amt;
				}
			}
			elseif ($month==12)
			{
				$dec = $dec+$value->b2b_mkp + $value->branch_mkp;
				if ($value->visa_status!="rejected") {
					$dec1 = $dec1+$value->prc;
					$dec2 = $dec2+$value->base_amt;
				}
			}
		} 
		$data['pro']=$pro=array($jan, $feb, $mar, $apr, $may, $jun, $jul, $aug, $sep, $oct, $nov, $dec);
		$data['sal']=$sal=array($jan1, $feb1, $mar1, $apr1, $may1, $jun1, $jul1, $aug1, $sep1, $oct1, $nov1, $dec1);
		$data['exp']=$exp=array($jan2, $feb2, $mar2, $apr2, $may2, $jun2, $jul2, $aug2, $sep2, $oct2, $nov2, $dec2);
		echo json_encode($data);
	}

	public function filter_visa_pie()
	{
		$cyear = $_POST['year'];
		$cmnth = $_POST['month'];
		$pro=$this->admin_model->visa_pie_pro($cyear,$cmnth);
		$data['pro_pie']=0;
		if (!empty($pro)) {
			if (!empty($pro['markup'])) {
				$data['pro_pie']=$pro['markup'];
			}
		}

		$paid=$this->admin_model->visa_pie_sal($cyear,$cmnth);
		
		$data['sal_pie']=0;
		if (!empty($paid)) {
			$data['sal_pie']=$paid['price'];
		}
		//echo "<pre>";print_r($paid);exit();

		$exp=$this->admin_model->visa_pie_exp($cyear,$cmnth);
		$data['exp_pie']=0;
		if (!empty($exp)) {
			if (!empty($exp['base'])) {
				$data['exp_pie']=$exp['base'];
			}
		}

		echo json_encode($data);
	}
	
	function error()
	{
		$this->load->view('layout/header_view');
		$this->load->view('layout/sidebar_view');
		$this->load->view('error');
		$this->load->view('layout/footer_view');
	}
	//clear session and array if it casched in browser 
	function clear_cache()
    {
        $this->output->set_header("Cache-Control: no-store, no-cache, must-revalidate, no-transform, max-age=0, post-check=0, pre-check=0");
        $this->output->set_header("Pragma: no-cache");
    }
}
?>
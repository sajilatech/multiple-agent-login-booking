<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class maclient extends CI_Controller //sreya
{
	    public $from;
		public $head;
		public $mailConfig;
	public function __construct()
	{
		parent::__construct();
		$this->from = 'noreply@sys.com';
        $this->head = 'Sys';
        $this->mailConfig = Array(
           'protocol' => 'sendmail',
           'smtp_host' => 'smtp.zoho.com',
           'smtp_port' => '465',
           'smtp_user' => 'noreply@sys.com',
           'smtp_pass' => 'Noreply@1',
           'mailtype' => 'html',
           'charset'   => 'iso-8859-1',
           'starttls' => true,
           'newline' => "\r\n"
       );
        $this->load->library('email', $this->mailConfig);
		
		$this->load->library('form_validation');
		$this->load->model('client_model');
		$this->load->model('admin_model');
		$this->load->model('booking_model');
		$this->load->library("pagination");
		$this->load->helper('web_helper');
		$this->clear_cache();	
	}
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
	function add_client()//client registration
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$this->session->unset_userdata('mclient_in');
		$this->form_validation->set_rules('cfname','fname','trim|xss_clean');
		$this->form_validation->set_rules('cmobile','cmobile','min_length[8]|max_length[12]');
		$this->form_validation->set_rules('cusername','username','trim|xss_clean|is_unique[m_client.client_username]');		

		if($this->form_validation->run() == FALSE)
		{
			
		   //$datas['clt']=$this->client_model->select('m_client');//all db table values are  stored in 'clt'       
			$datas['nat']=$this->client_model->select('m_nationality');
			$datas['cou']=$this->client_model->select('m_country');
			$datas['sta']=$this->client_model->select('m_state');
			$datas['cit']=$this->client_model->select('m_city');
			$admin=$this->session->userdata('mazaya_in');					
			$datas['adm']=$admin;	
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
			$this->load->view('client/add_client',$datas);
			$this->load->view('layout/footer_view');
		}
		else
		{
			$cfname=$this->input->post("cfname");
			$clname=$this->input->post("clname");
			$cdob=$this->input->post("cdob");
			//$cemail=$this->input->post("cemail");
			//$cdob=date('m-d-y',strtotime($dob));
			
			//$cgender=$this->input->post("cgender");
			$cnationality=$this->input->post("cnationality");
			$cusrname=$this->input->post("cusername");
			//$cpswd=$this->input->post("cpswd");
			$cstaffid=$this->input->post("cstaffid");
			$cpfno=$this->input->post("cpf");
			$vatno=$this->input->post("vat");
			$affilate=$this->input->post("affilate");
			$cadd1=$this->input->post("cadd1");
			$cadd2=$this->input->post("cadd2");
			$ccity=$this->input->post("ccity");
			$cpostcode=$this->input->post("cpostcode");
			$ccountry=$this->input->post("ccountry");
			$cstate=$this->input->post("cstate");
			$cpassport=$this->input->post("cpassport");
			$cpport_expdate=$this->input->post("cpport_expdate");
			//$cpport_expdate=date('m-d-y',strtotime($pport_expdate));
			$cpport_country=$this->input->post("cpport_country");
			$ccode=$this->input->post("txtextension");
			$cmobile=$this->input->post("cmobile");
			$cfax=$this->input->post("cfax");
			$ccontact_time=$this->input->post("ccontact_time");
			//$clanguage=$this->input->post("clanguage");
			$cremarks=$this->input->post("cremarks");
			$regdate=date("Y-m-d");
			$passw=$this->generate_password(8);
			$pswd=md5($passw);
			$sales_channel=$this->input->post("sales_channel");
			//var_dump($regdate);
			//exit();
			$data=array("client_fname"=>$cfname,"nationality_id"=>$cnationality,"client_username"=>$cusrname,"client_add1"=>$cadd1,"country_id"=>$ccountry,"client_mobile_prefix"=>$ccode,"client_mobile"=>$cmobile,"client_postcode"=>$cpostcode,"client_lname"=>$clname,"client_dob"=>$cdob,"client_username"=>$cusrname,"client_staff_id"=>$cstaffid,"client_cpf_no"=>$cpfno,"client_vat_no"=>$vatno,"client_affiliate"=>$affilate,"client_add2"=>$cadd2,"client_passport_no"=>$cpassport,"state_id"=>$cstate,"city_id"=>$ccity,"client_passport_exp"=>$cpport_expdate,"client_fax"=>$cfax,"c_pref_time_contact"=>$ccontact_time,"client_remarks"=>$cremarks,"client_reg_date"=>$regdate,"client_password"=>$pswd,"sales_channel"=>"BO-DC");
			
			$datas['res']=$res=$this->client_model->insert('m_client',$data);
			if($res>0)
			{
				$obj=array(
				    'cfname'=>$cfname,
					'password'=>$passw,
					'email'=>$cusrname
					
				);
				$to = "$cusrname";
				
				$subject = "Sys Client Password";

				$message = $this->load->view("client/mail",$obj,TRUE);


				// Always set content-type when sending HTML email
				$headers = "MIME-Version: 1.0" . "\r\n";
				$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

				// More headers
				$headers .= 'From: <noreply@sys.com>' . "\r\n";
				//$headers .= 'Cc: jizankk@gmail.com' . "\r\n";

				//mail($to,$subject,$message,$headers);
				$this->smtpMail($to, $subject, $message, $headers);
				
				$this->session->set_flashdata('success_msg', 'Your Email has been sent successfully ');
			}
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('client/add_cpref',$datas);
	    	$this->load->view('layout/footer_view');
				//$ses_array=array("client_id"=>$res);
				//$this->session->set_userdata('mclient_in',$ses_array);
				//$client=$this->session->userdata('mclient_in');
				//$datas['reg']=$res;
				
				//redirect('maclient/add_cpref'."/".$res);
		}
	}
	public function smtpMail($to, $subject, $message) 
	{
       $this->email->initialize($this->config);
       $this->email->from($this->from, $this->head);
       $this->email->to($to);
       $this->email->subject($subject);
       $this->email->message($message);
       $this->email->send();
    }
	function add_cpref()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

	    $cid=$this->uri->segment(3);
		$cairline=$this->input->post("cairline");
		$cpref_seat=$this->input->post("cpref_seat");
		$cpref_meal=$this->input->post("cpref_meal");
		$cpref_cabin=$this->input->post("cpref_cabin");
		$crequest=$this->input->post("crequest");
		$cother_pref=$this->input->post("cother_pref");
		$cnearest_airport=$this->input->post("cnearest_airport");
		$cflight_to=$this->input->post("cflight_to");
		$cpref_currency=$this->input->post("cpref_currency");

        //var_dump($cid);
        //exit();
		$con=array('client_id'=>$cid);
		$data=array('airline_id'=>$cairline,'client_prefseat'=>$cpref_seat,'client_prefmeal'=>$cpref_meal,'client_prefcabin'=>$cpref_cabin,'client_specialreqst'=>$crequest,'client_otherpref'=>$cother_pref,'client_nearstairport'=>$cnearest_airport,'client_mostflight_to'=>$cflight_to,'client_prefcurrency'=>$cpref_currency);
		//var_dump($con);
		//exit();
		$datas['cid']=$cid;
		$this->client_model->updatedata('m_client',$data,$con);
		if($this->db->affected_rows() == 0)
		{
			$dat['res']="";
			//exit();
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('client/add_cpref',$dat);
	    	$this->load->view('layout/footer_view');
		}
		else
		{
			
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('client/add_cdoc',$datas);
	    	$this->load->view('layout/footer_view');
			//redirect('maclient/add_cdoc'."/".$cid);
		}
	}
	function add_cdoc()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
		
       $cid=$this->uri->segment(3);
	    $cdoc_title=$this->input->post("cdoc_title");
	    $image=$this->input->post("image");
	    $con=array('client_id'=>$cid);
	    $data=array('client_doc_tittle'=>$cdoc_title);
	    $dats['cid']=$cid;
	    $var1=$this->client_model->updatedata('m_client',$data,$con);
	    if (!empty($_FILES['userfile']['name']))
        {
	    	$ext=pathinfo($_FILES['userfile']['name'], PATHINFO_EXTENSION);
			$imgname = current(explode(".",$_FILES['userfile']['name']));
			$extarray = array("jpg","JPG","JPEG","jpeg","gif","GIF","png","PNG","pdf","PDF","xls","XLS");
			if(in_array($ext,$extarray))
			{
				$this->load->helper("url");
				$path="../uploads/client/".$image;	
				//var_dump($path);
				if (file_exists($path)) {								
	             $result=unlink($path); }
	             $basepath =  "./uploads/client/"; 			       
				$randomnumber = rand(123456,654321);				
				$newfilename = $randomnumber . "." . $ext ; 
				$target_path = $basepath . $newfilename ;
				if (move_uploaded_file($_FILES['userfile']['tmp_name'],$target_path))
				{
					$dat=array('client_doc_file'=>$newfilename);
					$this->client_model->updatedata('m_client',$dat,$con);
				}
			}
		}
		
		if($this->db->affected_rows() == 0)
		{
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('client/add_cdoc',$dats);
	    	$this->load->view('layout/footer_view');
			
        }
        else
        {
        	$this->session->set_flashdata('success_msg', 'Your data has been saved successfully ');
        	redirect('maclient/add_client');
	    }
	  }

	 
	  function edit_client()//client updation
	  {
	  	if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$this->form_validation->set_rules('cfname', 'fname','trim|xss_clean');
		$this->form_validation->set_rules('cmobile','cmobile','min_length[8]|max_length[12]');
		
		$cid=$this->uri->segment(3);
		
		if($this->form_validation->run() == FALSE)
		{
			
			$datas['nat']=$this->client_model->select('m_nationality');
			$datas['cou']=$this->client_model->select('m_country');
			$datas['sta']=$this->client_model->select('m_state');
			$datas['cit']=$this->client_model->select('m_city');
			//$datas['cl']=$cid;
			$con=array("client_id"=>$cid);
			$datas['clt']=$this->client_model->select1('m_client',$con);
			$admin=$this->session->userdata('mazaya_in');					
			$datas['adm']=$admin;
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
			$this->load->view('client/edit_client',$datas);
			$this->load->view('layout/footer_view');	

		}
		else{
			//$this->session->set_userdata('cid',$cid);
			$cfname=$this->input->post("cfname");

			$clname=$this->input->post("clname");
			$cdob=$this->input->post("cdob");
			//$cdob=date('m-d-y',strtotime($dob));
			
			//$cgender=$this->input->post("cgender");
			$cnationality=$this->input->post("cnationality");
			$cusrname=$this->input->post("cusername");
			//$cpswd=$this->input->post("cpswd");
			$cstaffid=$this->input->post("cstaffid");
			$cpfno=$this->input->post("cpf");
			$vatno=$this->input->post("vat");
			$affilate=$this->input->post("affilate");
			$cadd1=$this->input->post("cadd1");
			$cadd2=$this->input->post("cadd2");
			$ccity=$this->input->post("ccity");
			$cpostcode=$this->input->post("cpostcode");
			$ccountry=$this->input->post("ccountry");
			$cstate=$this->input->post("cstate");

			$cpassport=$this->input->post("cpassport");
			$cpport_expdate=$this->input->post("cpport_expdate");
			//$cpport_expdate=date('m-d-y',strtotime($pport_expdate));
			$cpport_country=$this->input->post("cpport_country");
			$ccode=$this->input->post("txtextension");
			$cmobile=$this->input->post("cmobile");

			$cfax=$this->input->post("cfax");
			$ccontact_time=$this->input->post("ccontact_time");
			

			//$clanguage=$this->input->post("clanguage");
			$cremarks=$this->input->post("cremarks");
			

			$con=array('client_id'=>$cid);
			$data=array("client_fname"=>$cfname,"nationality_id"=>$cnationality,"client_username"=>$cusrname,"client_add1"=>$cadd1,"country_id"=>$ccountry,"client_mobile_prefix"=>$ccode,"client_mobile"=>$cmobile,"client_postcode"=>$cpostcode,"client_lname"=>$clname,"client_dob"=>$cdob,"client_username"=>$cusrname,"client_staff_id"=>$cstaffid,"client_cpf_no"=>$cpfno,"client_vat_no"=>$vatno,"client_affiliate"=>$affilate,"client_add2"=>$cadd2,"client_passport_no"=>$cpassport,"state_id"=>$cstate,"city_id"=>$ccity,"client_passport_exp"=>$cpport_expdate,"client_fax"=>$cfax,"c_pref_time_contact"=>$ccontact_time,"client_remarks"=>$cremarks);


			$this->client_model->updatedata('m_client',$data,$con);

		$this->session->set_flashdata('success_msg', 'Your data has been saved successfully ');
			redirect('maclient/edit_client'."/".$cid);
			
	    }

	  }

	  function edit_cpref()
	  {
	  	if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$this->form_validation->set_rules('cairline', 'airline','trim|xss_clean');
		
		if($this->form_validation->run() == FALSE)
		{
			$cid=$this->uri->segment(3);

			$con=array("client_id"=>$cid);
			$datas['clt']=$this->client_model->select1('m_client',$con);
			$admin=$this->session->userdata('mazaya_in');					
			$datas['adm']=$admin;
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
			$this->load->view('client/edit_cpref',$datas);
			$this->load->view('layout/footer_view');
		}
		else{
	    $cid=$this->uri->segment(3);

		$cairline=$this->input->post("cairline");
		$cpref_seat=$this->input->post("cpref_seat");
		$cpref_meal=$this->input->post("cpref_meal");
		$cpref_cabin=$this->input->post("cpref_cabin");
		$crequest=$this->input->post("crequest");
		$cother_pref=$this->input->post("cother_pref");   
		$cnearest_airport=$this->input->post("cnearest_airport");
		$cflight_to=$this->input->post("cflight_to");
		$cpref_currency=$this->input->post("cpref_currency");

        //var_dump($cid);
        //exit();
		$con=array('client_id'=>$cid);

		$data=array('airline_id'=>$cairline,'client_prefseat'=>$cpref_seat,'client_prefmeal'=>$cpref_meal,'client_prefcabin'=>$cpref_cabin,'client_specialreqst'=>$crequest,'client_otherpref'=>$cother_pref,'client_nearstairport'=>$cnearest_airport,'client_mostflight_to'=>$cflight_to,'client_prefcurrency'=>$cpref_currency);
		//var_dump($con);
		//exit();
		

		//$datas['cid']=$cid;
		
		$this->client_model->updatedata('m_client',$data,$con);

		$this->session->set_flashdata('success_msg', 'Your data has been saved successfully ');
		redirect('maclient/edit_cpref'."/".$cid);
	}
		
	}

	function edit_cdoc()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$this->form_validation->set_rules('title', 'title','trim|xss_clean');
		
		if($this->form_validation->run() == FALSE)
		{
			$cid=$this->uri->segment(3);
			$con=array("client_id"=>$cid);
			$datas['clt']=$this->client_model->select1('m_client',$con);
			$admin=$this->session->userdata('mazaya_in');					
			$datas['adm']=$admin;
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
			$this->load->view('client/edit_cdoc',$datas);
			$this->load->view('layout/footer_view');
			}
			else{
		$cid=$this->uri->segment(3);
	    $cdoc_title=$this->input->post("cdoc_title");
	    $image=$this->input->post("image");
	    $con=array('client_id'=>$cid);
	    $data=array('client_doc_tittle'=>$cdoc_title);
	    
	    $var1=$this->client_model->updatedata('m_client',$data,$con);
	    if (!empty($_FILES['userfile']['name']))
        {
	    	$ext=pathinfo($_FILES['userfile']['name'], PATHINFO_EXTENSION);
			$imgname = current(explode(".",$_FILES['userfile']['name']));
			$extarray = array("jpg","JPG","JPEG","jpeg","gif","GIF","png","PNG","pdf","PDF","xls","XLS","docx","DOCX");
			if(in_array($ext,$extarray))
			{
				$this->load->helper("url");
				
				$path="./uploads/client/".$image;	
				//var_dump($path);
				if (file_exists($path)) {								
	             $result=unlink($path); }
	             $basepath =  "./uploads/client/"; 			       
				$randomnumber = rand(123456,654321);				
				$newfilename = $randomnumber . "." . $ext ; 
				$target_path = $basepath . $newfilename ;
				if (move_uploaded_file($_FILES['userfile']['tmp_name'],$target_path))
				{
					$dat=array('client_doc_file'=>$newfilename);
					$this->client_model->updatedata('m_client',$dat,$con);
				}
			}
		}
		
		$this->session->set_flashdata('success_msg', 'Your data has been saved successfully ');
		redirect('maclient/edit_cdoc'."/".$cid);
	}
	}
	  

	  function search_client()
	  {
	  	if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

	  	    $this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view');
			$this->load->view('client/search_client');
			$this->load->view('layout/footer_view');
	  }

	   function view_client()
	  {
	  	if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
		$con="(m_client.city_id=m_city.id)";
		
	  	$datas['clt']=$this->client_model->select1('m_client,m_city',$con);
		$admin=$this->session->userdata('mazaya_in');					
		$datas['adm']=$admin;
		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view',$datas);
		$this->load->view('client/view_client',$datas);
		$this->load->view('layout/footer_view');

	  }

	   function view_expclient()
	  {
	  	if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

	  	$datas['clt']=$this->client_model->select('m_client');
		$admin=$this->session->userdata('mazaya_in');					
		$datas['adm']=$admin;
		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view',$datas);
		$this->load->view('client/view_expclient',$datas);
		$this->load->view('layout/footer_view');

	  }
	  function client_login()
	  {
	  	if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

	  		$this->form_validation->set_rules('npassword', 'New password','trim|required|matches[cpassword]');
	  		$this->form_validation->set_rules('cpassword', 'Confirm password', 'trim|required');
	  		$cid=$this->uri->segment(3);


		if($this->form_validation->run() == FALSE)
		{
			
			
			//$datas['cl']=$cid;
			$con=array("client_id"=>$cid);

			$datas['clt']=$this->client_model->select1('m_client',$con);
			$admin=$this->session->userdata('mazaya_in');					
			$datas['adm']=$admin;
		   	$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
			$this->load->view('client/login_history',$datas);
			$this->load->view('layout/footer_view');
			}
			else
			{
				//$cid=$this->uri->segment(3);

				$cpassword=md5($this->input->post("cpassword"));

				$con=array('client_id'=>$cid);
				$data=array("client_password"=>$cpassword);
				$this->client_model->updatedata('m_client',$data,$con);

				
				$this->session->set_flashdata('success_msg', 'Your data has been saved successfully ');
				redirect('maclient/client_login'."/".$cid);

			}



	  }
	  
	  function clactive()
		{
			$id=$this->uri->segment(3);				
			$con=array('client_id'=>$id);
			$data=array('client_status'=>1);		
			$this->client_model->updatedata('m_client',$data,$con);		
			redirect('ma_csearch/index');
		}
		function cldeactive()
		{
			$id=$this->uri->segment(3);				
			$con=array('client_id'=>$id);
			$data=array('client_status'=>0);		
			$this->client_model->updatedata('m_client',$data,$con);		
			redirect('ma_csearch/index');
		}
		function cstateselection()
		{
		$id=$this->uri->segment(3);
        $con=array('country_id'=>$id);
		$data['sta']=$this->client_model->select1('m_state',$con);
		$this->load->view('client/stateselection',$data);
	    }
	    function ccityselection()
		{
		$id=$this->uri->segment(3);
        $con=array('state_id'=>$id);
		$data['cit']=$this->client_model->select1('m_city',$con);
		$this->load->view('client/cityselection',$data);
	    }

	    function view_cenquiry()
	    {
	    	if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

	    $datas['ecount']=$this->client_model->count('m_client_enquiry');
	    $datas['enq']=$this->client_model->select('m_client_enquiry');
		$admin=$this->session->userdata('mazaya_in');					
		$datas['adm']=$admin;
	    $this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view',$datas);
		$this->load->view('cenquiry/view_cenquiry',$datas);
		$this->load->view('layout/footer_view');
	    }

	    function download() 
		{
			$list=$this->client_model->select("m_client");	
			$etot=0; $stot=0;
			if ($list->num_rows()!=0)
			{
				

				foreach($list ->result() as $raw1)
				{
					$dataa["Client Name"]=$raw1->client_fname;
					$dataa["Email"]=$raw1->client_username;
					$dataa["Phone/Mobile No."]=$raw1->client_mobile;
					$dataa["City"]=$raw1->client_city;
					$dataa["Address"]=$raw1->client_add1;;
					$dataa["Postcode"]=$raw1->client_postcode;;
					$data[]=$dataa;
				}
			}
			else
			{
				$dataa["Client Name"]="";
				$dataa["Email"]="";
				$dataa["Contact Email"]="";
				$dataa["Phone/Mobile No."]="";
				$dataa["City"]="";
				$dataa["Address"]="";
				$dataa["Postcode"]="";
				$data[]=$dataa;
			}

			function filterData($str)
			{

				$str = preg_replace("/\t/", "\\t", $str);
				$str = preg_replace("/\r?\n/", "\\n", $str);
				if(strstr($str, '"')) $str = '"' . str_replace('"', '""', $str) . '"';
			}
			// file name for download
			$fileName = "client_list_export_data" . date('Ymd') . ".xls";
			// headers for download
			header("Content-Disposition: attachment; filename=\"$fileName\"");
			header("Content-Type: application/vnd.ms-excel");
			$flag = false;
			foreach($data as $row)
			{
				if(!$flag)
				{
					// display column names as first row
					echo implode("\t", array_keys($row)) . "\n";
					$flag = true;
				}
				// filter data
				array_walk($row, 'filterData');
				echo implode("\t", array_values($row)) . "\n";
			}
		}




		function add_cenquiry()//new enquiry registration
		{
			if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$this->form_validation->set_rules('ecity', 'ecity','trim|xss_clean');
		$this->form_validation->set_rules('cmobile','cmobile','min_length[8]|max_length[12]');
		

		if($this->form_validation->run() == FALSE)
		{
			
		    
			
			$datas['cou']=$this->client_model->select('m_country');
			$admin=$this->session->userdata('mazaya_in');					
			$datas['adm']=$admin;	
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
			$this->load->view('cenquiry/add_cenquiry',$datas);
			$this->load->view('layout/footer_view');
		}
		else
		{
			$eprodcat=$this->input->post("eprodcat");
			$ecity=$this->input->post("ecity");
			$dcountry=$this->input->post("dcountry");
			$dcity=$this->input->post("dcity");
			$eregion=$this->input->post("eregion");
			$tdate=$this->input->post("tdate");
			$eadult=$this->input->post("eadult");
			$echildren=$this->input->post("echildren");
			$einfant=$this->input->post("einfant");
			$enq=$this->input->post("enq");
			$epriority=$this->input->post("epriority");
			$estatus=$this->input->post("estatus");
			$emarkt=$this->input->post("emarkt");

			$cfname=$this->input->post("cfname");
			$clname=$this->input->post("clname");
			$ccountry=$this->input->post("ccountry");
			$cstate=$this->input->post("cstate");
			$cusername=$this->input->post("cusername");
			$cmobile=$this->input->post("cmobile");
			$fdate=$this->input->post("fdate");
			$remark=$this->input->post("remark");
			//var_dump($eadult);
			


			$data=array("product_category"=>$eprodcat,"client_city"=>$ecity,"country_id"=>$dcountry,"dest_city"=>$dcity,"region"=>$eregion,"travel_date"=>$tdate,"no_adults"=>$eadult,"no_children"=>$echildren,"no_infants"=>$einfant,"enq_details"=>$enq,"enq_priority"=>$epriority,"enq_status"=>$estatus,"enq_markt_source"=>$emarkt,"client_fname"=>$cfname,"client_lname"=>$clname,"country_id"=>$ccountry,"state_id"=>$cstate,"client_email"=>$cusername,"client_mobile"=>$cmobile,"follow_date"=>$fdate,"enq_agent_remark"=>$remark);
			$this->client_model->insert('m_client_enquiry',$data);
			$this->session->set_flashdata('success_msg', 'Your data has been  inserted successfully');
			redirect('maclient/add_cenquiry');

		
		}
	}


	function edit_cenquiry()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$this->form_validation->set_rules('ecity', 'ecity','trim|xss_clean');
		$this->form_validation->set_rules('cmobile','cmobile','min_length[8]|max_length[12]');
		

		if($this->form_validation->run() == FALSE)
		{
			$eid=$this->uri->segment(3);
			if($eid=="")
			{
				$eid=$this->input->post("eid");
			}
			$con=array('enquiry_id'=>$eid);
			$datas['cou']=$this->client_model->select('m_country');
			$datas['sta']=$this->client_model->select('m_state');
			$datas['enq']=$this->client_model->select1('m_client_enquiry',$con);
			
			$this->load->view('layout/header_view',$datas);
			$this->load->view('layout/sidebar_view',$datas);
			$this->load->view('cenquiry/edit_cenquiry',$datas);
			$this->load->view('layout/footer_view');
		}
		else
		{
			$eid=$this->input->post("eid");
			$eprodcat=$this->input->post("eprodcat");
			$ecity=$this->input->post("ecity");
			$dcountry=$this->input->post("dcountry");
			$dcity=$this->input->post("dcity");
			$eregion=$this->input->post("eregion");
			$tdate=$this->input->post("tdate");
			$eadult=$this->input->post("eadult");
			$echildren=$this->input->post("echildren");
			$einfant=$this->input->post("einfant");
			$enq=$this->input->post("enq");
			$epriority=$this->input->post("epriority");
			$estatus=$this->input->post("estatus");
			$emarkt=$this->input->post("emarkt");

			$cfname=$this->input->post("cfname");
			$clname=$this->input->post("clname");
			$ccountry=$this->input->post("ccountry");
			$cstate=$this->input->post("cstate");
			$cusername=$this->input->post("cusername");
			$cmobile=$this->input->post("cmobile");
			$fdate=$this->input->post("fdate");
			$remark=$this->input->post("remark");


			$con=array('enquiry_id'=>$eid);

			$data=array("product_category"=>$eprodcat,"client_city"=>$ecity,"country_id"=>$dcountry,"dest_city"=>$dcity,"region"=>$eregion,"travel_date"=>$tdate,"no_adults"=>$eadult,"no_children"=>$echildren,"no_infants"=>$einfant,"enq_details"=>$enq,"enq_priority"=>$epriority,"enq_status"=>$estatus,"enq_markt_source"=>$emarkt,"client_fname"=>$cfname,"client_lname"=>$clname,"country_id"=>$ccountry,"state_id"=>$cstate,"client_email"=>$cusername,"client_mobile"=>$cmobile,"follow_date"=>$fdate,"enq_agent_remark"=>$remark);
			$this->client_model->updatedata('m_client_enquiry',$data,$con);
			$this->session->set_flashdata('success_msg', 'Your data has been updated successfully ');
    		redirect('maclient/edit_cenquiry'."/".$eid);



		}

	}
	function search_cenquiry()
	    {
	    	if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
	    
	    $this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('cenquiry/search_cenquiry');
		$this->load->view('layout/footer_view');
	    }
       
	   function viewClient()
	    {
	    	if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
	    $datas['title']="Clients";
		$con="(bc_delete=0)";
		$datas['clientList']=$this->admin_model->select1("bv_clients",$con);
		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('clientManagement/clients');
		$this->load->view('layout/footer_view');
		}
		
		
		function clientDetails($cId)
	    {
	    	if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
	    
		$con="(bc_id=".$cId.")";
		$datas['clientDetails']=$this->admin_model->select2("bv_clients",$con);
		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('clientManagement/clientDetails');
		$this->load->view('layout/footer_view');
		}
		
		function deleteClient($cId){
			if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$con="(bc_id=".$cId.")";
		$data=array("bc_delete"=>1);
		$datas['clientDetails']=$this->admin_model->updatedata("bv_clients",$data,$con);
		redirect("maclient/viewClient");
		}
		
           function viewSuscription()
	    {
				if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
		$datas['suscriptionList']=$this->admin_model->select("bv_subscribtion");
	    $this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('clientManagement/suscription');
		$this->load->view('layout/footer_view');
		}
		
	    function email()
	    {
	    	if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;
		
	    	$this->form_validation->set_rules('to', 'to','trim|required|xss_clean');
	    	$this->form_validation->set_rules('from', 'from','trim|required|xss_clean');
	    	$this->form_validation->set_rules('subject', 'subject','trim|required|xss_clean');
	    	if($this->form_validation->run() == FALSE)
	    	{
	    		$this->load->view('layout/header_view',$datas);
				$this->load->view('layout/sidebar_view');
				$this->load->view('client/client_email');
				$this->load->view('layout/footer_view');
	    	}
	    	else{

	    	$cto=$this->input->post("to");
	    	$cfrom=$this->input->post("from");
	    	$ccc=$this->input->post("cc");
	    	$cbcc=$this->input->post("bcc");
	    	$csubject=$this->input->post("subject");
	    	$cmessage=$this->input->post("message");



	    	$to = $cto;
					$subject = $csubject;

					$message = "
						<html>
						<head>
						<title>Sys Midoffice Password</title>
						</head>
						<body>
						<p>Dear ,</p></br>
						<p>$cmessage</p>
						<p></p> </br>
						<p>Regards,<br>
						Sys Travels </p>
						</body>
						</html>
						";

					// Always set content-type when sending HTML email
					$headers = "MIME-Version: 1.0" . "\r\n";
					$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

					// More headers
				$headers .= 'From: '.$cfrom. "\r\n";
				$headers .= 'Cc: '.$ccc. "\r\n";
				$headers .= 'Bcc: '.$cbcc. "\r\n";
					//$headers .= 'Bcc: <swingitt@gmail.com.com>' . "\r\n";

					mail($to,$subject,$message,$headers);
					$this->session->set_flashdata('success_msg', 'Your Email has been sent successfully ');
					redirect('maclient/email','refresh');
	    }
	}

	public function feedback()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$datas['rvw']=$this->admin_model->get_desc("service_review","date");

		$this->load->view('layout/header_view',$datas);
		$this->load->view('layout/sidebar_view');
		$this->load->view('client/review',$datas);
		$this->load->view('layout/footer_view');
	}

	public function review_list()
	{
		if(!$this->session->userdata('mazaya_in'))
		{
			redirect('madmin/index','refresh'); 
		}
		$admin=$this->session->userdata('mazaya_in');
		$datas['adm']=$admin;

		$rvw=$this->admin_model->get_sorted($_POST,"date");
		$i=1;
		$detail_rows ='';
		foreach ($rvw as $key => $value) {
			$sm = $value->smily;
			if ($sm==0){
				$smily = "Happy";
			}elseif ($sm==1){
				$smily = "Satisfactory";
			}elseif ($sm==2){
				$smily = "Very Poor";
			}
			$date=date("d M Y H:i",strtotime($value->date));

			$detail_rows .= '<tr>
				<td>'.$i++.'</td>
				<td>'.$smily.'</td>
				<td>'.$value->name.'</td>
				<td>'.$value->comments.'</td>
				<td>'.$date.'</td>
			</tr>';
		}
	
		//echo "<pre>";print_r($rvw);die;
		
		$details= '<table id="example2" class="table table-bordered table-striped">
			<thead>
				<tr>
					<th>SL No</th>
					<th>Customer/Visitors Review</th>
					<th>Employee Name</th>
					<th>Remarks</th>
					<th>Review Date</th>
				</tr>
			</thead>
			<tbody>'.$detail_rows.'</tbody>
		</table>';
		echo json_encode($details);
		
	}




	function clear_cache()//clear session and array if it casched in browser 
    {
    	$this->output->set_header("Cache-Control: no-store, no-cache, must-revalidate, no-transform, max-age=0, post-check=0, pre-check=0");
        $this->output->set_header("Pragma: no-cache");
    }
}
?>
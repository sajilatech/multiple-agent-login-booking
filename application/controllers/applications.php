<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Applications extends CI_Controller {
	
	private $from;
	private $head;
	private $data = [];
	private $school = [];
    function __construct() {
		
        parent::__construct();
		
		$this->from = 'help@birdviewtravels.com';
        $this->head = 'birdviewtravels.com';
        
        $this->load->library('email'); 
        $this->load->library('session');
        $this->load->library("pagination");
        $this->load->library('form_validation');
        $this->load->helper('url');
        $this->load->helper('web_helper');
        $this->load->model('admin_model');
        $this->load->model('application_model');
		$this->setup_session();
        $this->clear_cache();
    }
	
	function index() {
		
		$this->data['result'] = $result = $this->application_model->fetch_groupby();
		$this->data['schools'] = $schools = $this->application_model->fetch_schools(true);
		// echo "<pre>";print_r($result);die;
		
		$this->load->view('layout/header_view', $this->data);
        $this->load->view('layout/sidebar_view');
        $this->load->view('applications/study/index');
        $this->load->view('layout/footer_view');
	}
	
	function lists($academic = '', $submethod = '') {
		
		if ( trim($academic) ) {
			
			$this->data['academic'] = $academic;
			$this->data['submethod'] = trim($submethod) ? $submethod : 'pay_proceed';
			$this->data['result'] = $result = $this->application_model->fetch_result($academic, $submethod);
			// echo "<pre>";print_r($result);die;
			
			$this->load->view('layout/header_view', $this->data);
			$this->load->view('layout/sidebar_view');
			$this->load->view('applications/study/lists');
			$this->load->view('layout/footer_view');
		} else {
			redirect('applications', 'refresh');
		}
	}
	
	function filter_groupby() {
		$response = $this->application_model->filter_groupby($this->input->post());
		echo json_encode($response, JSON_UNESCAPED_SLASHES);
	}
	
	function filter_orderby() {
		$response = $this->application_model->filter_orderby($this->input->post());
		echo json_encode($response, JSON_UNESCAPED_SLASHES);
	}
	
	function popup() {
		$data = array();
		$response = array( 'status' => 404 );
		if ( trim($this->input->post('target')) ) { $html = '';
			if ( trim($this->input->post('popup')) == 'detail' ) {
				$data['result'] = $result = $this->application_model->fetch_row(trim($this->input->post('target')), true);
				$data['payment'] = $payment = $this->application_model->fetch_payment($result->be_payment);
				$html = $this->load->view('applications/study/details', $data, TRUE);
				// echo "<pre>";print_r($result);die;
			} else if ( trim($this->input->post('popup')) == 'client' ) {
				$data['result'] = $result = $this->application_model->fetch_client(trim($this->input->post('target')));
			}
			
			$response = array( 'status' => 200, 'html' => $html );
		}
		
		echo json_encode($response);
	}
	
	function print($target = '') {
		if ( trim($target) ) {
			$this->data['result'] = $result = $this->application_model->fetch_row(trim($target), true);
			if ( empty($result) == false ) {
				$this->load->view('applications/study/print/application', $this->data);
			} else {
				redirect('applications', 'refresh');
			}
		} else {
			redirect('applications', 'refresh');
		}
	}
	
	function open($target = '') {
		if ( trim($target) ) {
			$this->data['result'] = $result = $this->application_model->fetch_row(trim($target), true);
			if ( empty($result) == false ) {
				$this->load->view('applications/study/open/application', $this->data);
			} else {
				redirect('applications', 'refresh');
			}
		} else {
			redirect('applications', 'refresh');
		}
	}
	
	function status() {
		$response = array( 'status' => 404 );
		if ( empty($this->input->post()) == false ) {
			$target = trim($this->input->post('target'));
			$result = $this->application_model->alter('bv_study_enquiries', [ 'be_status' => $this->input->post('value'), 'be_updated_at' => date('Y-m-d H:i:s', strtotime("now")) ], [ 'be_id' => $target ]);
			if ( $result ) {
				$this->logger(trim($this->input->post('target')), 'status changed', study_status(trim($this->input->post('value'))), trim($this->input->post('message')));
				$response = [ 'status' => 200, 'alerts' => 'Status updated' ];
			}
		}
		
		echo json_encode($response);
	}
	
	function logger($target = '', $action = '', $value = '', $message = '') {
		if ( trim($target) && trim($action) ) {
			$this->mailer($target, $action, $value, $message);
			$result = $this->application_model->insert('bv_study_enquiries_log', [
				'bl_be_id' => $target,
				'bl_action' => strtolower($action),
				'bl_value' => strtolower($value),
				'bl_message' => trim($message),
				'bl_done_by' => $this->user->admin_id,
				'bl_created_at' => date('Y-m-d H:i:s', strtotime("now")),
				'bl_updated_at' => date('Y-m-d H:i:s', strtotime("now")),
				'bl_ip_address' => $this->input->ip_address()
			]);
		}
		
		return true;
	}
	
	function mailer($target = '', $action = '', $value = '', $message = '') {
		if ( trim($target) && trim($action) ) {
			$result = $this->application_model->fetch_row($target);
			if ( empty($result) == false ) {
				if ( $result->be_client_info->email ) {
					$content = '';
					if ( $action == 'status changed' ) {
						$content = '<p>Your visa enquiry status has now been changed to '.$value.'</p>';
					} else if ( $action == 'staff assigned' ) {
						$content = '<p>We are happy to receive your email. Assisting you is our priority, so a member of our support team will contact you within the next 24 hours.</p>';
					}
					
					if ( trim($message) ) {
						$content .= '<p><strong>Note:</strong> '.trim($message).'</p>';
					}
					
					$subject = 	'Notification from '.$this->head;
					$message = 	'<p>Hi '.$result->be_client_info->name.',</p>
								<div style="margin-top: 20px">
									<p>This auto-reply is just to let you know…</p>
								</div>
								<div style="margin-top: 20px">'.$content.'</div>
								<div style="margin-top: 20px">
									<p>Thanks for inquiring about our services!</p>
								</div>
								<div style="margin-top: 30px">
									<p>Best Regards,</p>
									<p>Team Birdview</p>
								</div>';
					
					$this->send_mail($result->be_client_info->email, $subject, $message);
				}
			}			
		}
		
		return true;
	}
	
	function send_mail($to = '', $subject = '', $message = '', $cc = '', $bcc = '') {
		
		$this->email->clear();
		$config['protocol'] = 'sendmail';
		$config['smtp_host'] = 'smtp.gmail.com';
		$config['smtp_port'] = 465;
		$config['smtp_user'] = 'info@decordmenu.com';
		$config['smtp_pass'] = 'Noreply@1';
		$config['newline'] = "\r\n";
		$config['crlf'] = "\n";
		$config['mailtype'] = 'html';
		$config['charset'] = 'utf-8';
		$config['starttls'] = TRUE;
		
		$this->email->initialize($config);
		$this->email->from($this->from, $this->head);
		$this->email->to($to);
		$this->email->subject($subject);
		$this->email->message($message);
		$this->email->send();
		
		return true;
	}
	
	function autoload() {
		
		$required = false; $academics = '';
		$academics .= '<option value="" selected>All academic courses</option>';
		if ( in_array(trim($this->input->post('target')), ['filter_school']) ) {
			// fetch academics
			$result = $this->application_model->fetch_academics(trim($this->input->post('value')), true);
			if ( empty($result) == false ) { $required = true;
				foreach ( $result as $row ) {
					$academics .= '<option value="'.$row->id.'">'.$row->title.'</option>';
				}
			}
		}
		
		$response = [ 'required' => $required, 'academics' => $academics ];
		
		echo json_encode($response);
	}
	
	function setup_session() {
		if ( $this->session->userdata('mazaya_in') ) {
			$this->data['adm'] = $this->session->userdata('mazaya_in');
			$this->user = (object) $this->session->userdata('mazaya_in');
			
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
	
    //clear session and array if it casched in browser 
    function clear_cache() {
        $this->output->set_header("Cache-Control: no-store, no-cache, must-revalidate, no-transform, max-age=0, post-check=0, pre-check=0");
        $this->output->set_header("Pragma: no-cache");
    }
} ?>
<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Hotel_model extends CI_Model {
	
	private $user;
	function __construct() {
		parent::__construct();
		$this->setup_session();
	}
	
	function alter($table, $data, $where) {
		$this->db->where($where);
		$result = $this->db->update($table, $data);
		return $result;
	}
	
	function fetch_booking($target = '', $decode = false) {
		
		$result = array();
		if ( trim($target) ) {
			$this->db->select('*');
			$this->db->from("bv_hotel_bookings");
			$this->db->where("hb_id", trim($target));
			$query = $this->db->get();
			if ( empty($query->row()) == false ) {
				$result = $query->row();
				if ( $decode == true ) {
					$result->hb_request = json_decode($result->hb_request);
					$result->hb_request = reset($result->hb_request);
					$result->hb_response = json_decode($result->hb_response);
					$result->hb_response = reset($result->hb_response);
					$result->hb_contact = json_decode($result->hb_contact);
					$result->hb_contact = reset($result->hb_contact);
				}
			}
		}
		
		return $result;
    }
	
	function fetch_bookings($decode = false) {
		
		$result = array();
		if ( $this->session->userdata('mazaya_in') ) {
			$this->db->select('*');
			$this->db->from("bv_hotel_bookings");
			$this->db->where_in("hb_status", [1,2]);
			$this->db->where("hb_delete", 0);
			$this->db->order_by("hb_created_at", "DESC");
			$query = $this->db->get();
			if ( empty($query->result()) == false ) {
				$result = $query->result();
				if ( $decode == true ) {
					foreach ( $result as $row ) {
						$row->hb_request = json_decode($row->hb_request);
						$row->hb_response = json_decode($row->hb_response);
						$row->hb_contact = json_decode($row->hb_contact);
					}
				}
			}
		}
		
		return $result;
    }
	
	function fetch_payment($target = '') {
		$result = array();
		if ( trim($target) ) {
			$this->db->select("*");
			$this->db->from("bv_payment_log");
			$this->db->where("pl_id", trim($target));
			$query = $this->db->get();
			if ( empty($query->row()) == false ) {
				$result = $query->row();
				$result->pl_response = json_decode($result->pl_response);
				$result->pl_response = reset($result->pl_response);
			}
		}
		
		return $result;
    }
	
	function filter_bookings($input = array()) {
		$result = array();
		if ( empty($input) == false ) {
			$this->db->select('*');
			$this->db->from("bv_hotel_bookings");
			if ( trim($input['filter_status']) ) {
			$this->db->where("hb_status", trim($input['filter_status'])); }
			$this->db->where_in("hb_status", [1,2]);
			$this->db->where("hb_delete", 0);
			$this->db->order_by("hb_created_at", "desc");
			$query = $this->db->get();
			if ( empty($query->result()) == false ) {
				foreach ( $query->result() as $key => $row ) { $key++;
					
					$status_options  = '<select id="change-status-'.$row->be_id.'" class="form-control form-block" data-title="Change Status" onchange="change_status('.$row->be_id.', this.value)">';
					if ( in_array($row->be_status, [3,6]) ) { $status_options .= '<option value="1">'.study_status(1).'</option>'; }
					if ( in_array($row->be_status, [5,6]) ) {
						$status_options .= '<option value="'.$row->be_status.'" selected>'.study_status($row->be_status).'</option>';
					} else if ( empty(study_status_array()) == false ) {
						foreach ( study_status_array() as $value => $field ) {
							$selected = ''; if ( $row->be_status == $value ) { $selected = 'selected'; }
							if ( $value >= $row->be_status ) {
								$status_options .= '<option value="'.$value.'" '.$selected.'>'.$field.'</option>';
							}
						}
					}
					$status_options .= '</select>';
					
					$result[] = [
						'key' => $key,
						'ref' => '<a href="javascript:;" class="popup-link" onclick="trigger_popup('.$row->hb_id.', \'detail\')">'.$row->hb_ref.'</a>',
						'school' => school($row->be_sm_id),
						'academic' => academic($row->be_ac_id),
						'client' => client($row->be_bc_id),
						'score' => $row->af_percentage.'%',
						'method' => study_method($row->be_method),
						'status' => $status_options,
						'updated' => date('Y-m-d h:i A', strtotime($row->hb_updated_at)),
						'background' => study_color($row->hb_status)
					];
				}
			}
		}
		
		return $result;
    }
	
	function insert($table, $data) {
		$this->db->insert($table, $data);
		$result = $this->db->insert_id();
		return $result;
	}
	
	function setup_session() {
        if ( $this->session->userdata('mazaya_in') ) {
			$this->user = (object) $this->session->userdata('mazaya_in');
			$this->category = $this->session->userdata('bv_category');
			$this->currency = $this->session->userdata('bv_currency');
			$this->langauge = $this->session->userdata('bv_language');
		}
    }
}
?>
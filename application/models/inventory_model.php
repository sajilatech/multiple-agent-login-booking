<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Inventory_model extends CI_Model {
	
	function __construct() {
		parent::__construct();
		$this->db = $this->load->database('default', TRUE,TRUE);
	}
	
	function select($table, $where = '') {
		$this->db->distinct();	
		$this->db->select('*');
		$this->db->from($table);
		if($where) {
			$this->db->where($where);
		}
		$this->db->where('deleted', 1);
		$this->db->order_by('flight_t_id', 'desc');
		$query	= $this->db->get();   
		return $query->result();
	}
	
	function entries($table, $where = '') {
		$this->db->distinct();	
		$this->db->select('*');
		$this->db->from($table);
		if($where) {
			$this->db->where($where);
		}
		$this->db->where('deleted', 1);
		$this->db->order_by('id', 'desc');
		$query	= $this->db->get();   
		return $query->result();
	}
	
	function filter($table, $data) {
		$this->db->distinct();		
		$this->db->select('*');
		$this->db->from($table);
		if(count($data)) {
			if($data['origin']) {
				$this->db->like('Origin', $data['origin']);
			}
			if($data['destination']) {
				$this->db->like('Destination', $data['destination']);
			}
			if($data['airline']) {
				$this->db->like('MarketingAirline_Code', $data['airline']);
			}
			if($data['flight']) {
				$this->db->like('FlightNumber', $data['flight']);
			}
			if($data['status'] != '') {
				$this->db->where('status', $data['status']);
			}
		}
		$this->db->where('deleted', 1);
		$this->db->order_by('flight_t_id', 'desc');
		$query	= $this->db->get();   
		return $query->result();
	}
	
	function fetch($table, $id) {    
		$this->db->select('*');    
		$this->db->from($table);  
		$this->db->where('deleted', 1); 
		$this->db->where('flight_t_id', $id);      
		$query = $this->db->get();
		return $query->row();
	}
	
	function result($table, $id, $where = '') {    
		$this->db->select('*');    
		$this->db->from($table);    
		if(is_numeric($id)) {
			$this->db->where('flight_t_id', $id); 
		} else {
			$this->db->where('uniqueRefNo', $id);
		}
		if($where) {
			$this->db->where($where);
		}     
		$query = $this->db->get();
		return $query->row_array();
	}
	
	function unique($table, $fields) {   
		$this->db->select('*');    
		$this->db->from($table); 
		if( count($fields) ) {
			foreach( $fields as $field => $value ) {
				$this->db->where($field, $value);  
			}
		}	
		$this->db->order_by('priority', 'desc');	
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			$result = $query->row();
            return $result->priority + 1;
        } else {
            return 1;
        }
	}
	
	function insert($table, $data) {
		$this->db->insert($table, $data);
		$result = $this->db->insert_id();
		return $result;
	}
	
	function alter($table, $data, $row) {
		if(is_numeric($row)) {
			$this->db->where('flight_t_id', $row); 
		} else {
			$this->db->where('uniqueRefNo', $row);
		}
		$result = $this->db->update($table, $data);
		return $result;
	}
	
	function trash($table, $data, $row) {
		$this->db->where('inventory', $row);
		$result = $this->db->update($table, $data);
		return $result;
	}
	
    function countrows($table) {
		$this->db->select("*");
		$this->db->from($table);
		$query = $this->db->get();
		
		if ($query->num_rows()) {
			return $query->num_rows();
		} else {
			return 0;
		}
    }
	
	function gettitle($title, $table, $where) {
		$this->db->distinct();       
		$this->db->select($title);
		$this->db->from($table);
		$this->db->where($where);
		$query	= $this->db->get();
		if($query->num_rows()) {
			return $query->row($title);
		} else {
			return false;
		}
	}
	
	function getclass($code) {
		if($code) {
			if( $code == "C" ) {
				return "Business";
			} else if( $code == "Y" ) {
				return "Economy";
			} else if( $code == "F" ) {
				return "First Class";
			} else if( $code == "J" ) {
				return "Premium Business";
			} else if( $code == "S" ) {
				return "Premium Economy";
			} else if( $code == "P" ) {
				return "Premium First Class";
			}
		} else {
			return false;
		}
	}
	
	function airports($word = '') {
		$this->db->distinct();       
		$this->db->select('airport_code as code, airport_city as text');
		$this->db->from('airport_list');
		$this->db->like('airport_code', $word, 'both');
		$this->db->or_like('airport_city', $word, 'both');
		$this->db->order_by('airport_code', 'asc');
		$this->db->limit(5);
		$query	= $this->db->get();
		return $query->result();
	}
	
	function airlines($word = '') {
		$this->db->distinct();       
		$this->db->select('airline_code as code, airline_name as text');
		$this->db->from('airlines_list');
		$this->db->like('airline_code', $word, 'both');
		$this->db->or_like('airline_name', $word, 'both');
		$this->db->order_by('airline_code', 'asc');
		$this->db->limit(5);
		$query	= $this->db->get();
		return $query->result();
	}
}
<?php if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class agent_model extends CI_Model {
    function __construct()
    {
        parent::__construct();
    }

    function insert_data($table,$data)
	{ 
        $this->db->insert($table, $data);
        $pri_id=$this->db->insert_id();
	//	 echo $this->db->last_query();exit;
        return $pri_id;
        
	}
    public function login($table, $con)
    { 
    

        $this->db->select('*');
        $this->db->from($table);
        $this->db->where($con);
        $this->db->limit(1);
        $query = $this->db->get();
 
        $row = $query->row(); 
        return $row;
    }
   
    

     public function check_row_exists($table, $where) {
            $this->db->where($where);
            $query = $this->db->get($table);
            // echo $this->db->last_query();exit;
            return $query->num_rows() > 0;
        }
    

    function get_all_by_order($table, $select,$condi, $order_by, $order){
        $this->db->select($select);
        $this->db->from($table);
        $this->db->where($condi);
        $this->db->order_by($order_by, $order);
        $query = $this->db->get();
       
        return  $query->result();
    }

    function get_row_by_id($table, $select, $condi){
        $this->db->select($select);
        $this->db->where($condi);
        $this->db->from($table);
        $query = $this->db->get();
     
        $row = $query->row(); 
        return $row;
      }

      function alter($table, $condi, $fields){
        $this->db->where($condi);
        $this->db->update($table, $fields);
      
        $afftectedRows = $this->db->affected_rows();
        return $afftectedRows; 
    }
    
      function get_all($table, $select,$condi){
        $this->db->select($select);
        $this->db->from($table);
        $this->db->where($condi);
        $query = $this->db->get();
    
        return  $query->result();
    }

    
     function pagination_get_all($table, $select, $con, $limit, $start, $order_colum, $order_by){
    $this->db->select($select);
    $this->db->where($con);
    $this->db->from($table);
    $this->db->order_by($order_colum, $order_by);
    $this->db->limit($limit,$start);
    $query = $this->db->get();
    //echo $this->db->last_query();
    return $query->result();
}
    
    
}
<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Contact_model extends CI_Model
{
   
    function __construct()
    {
        parent::__construct();
      
    }
     function alter($table, $condi, $fields){
        $this->db->where($condi);
        $this->db->update($table, $fields);
     
        $afftectedRows = $this->db->affected_rows();
        return $afftectedRows; 
    }
     function get_row_by_id($table, $select, $condi){
    $this->db->select($select);
    $this->db->where($condi);
    $this->db->from($table);
    $query = $this->db->get();
   //echo $this->db->last_query();
    $row = $query->row(); 
    return $row;
  }
}
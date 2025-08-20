<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class transport_model extends CI_Model
{
   
    function __construct()
    {
        parent::__construct();
      //  $this->db = $this->load->database('default', TRUE, TRUE);
    }

    public function insert_data($table, $data)
{ 
    $this->db->insert($table, $data);
   
    $pri_id = $this->db->insert_id();
    return $pri_id;
}

    function alter($table, $condi, $fields){
        $this->db->where($condi);
        $this->db->update($table, $fields);
     // echo $this->db->last_query();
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

    function get_all_by_order($table, $select, $condi, $order_by, $order){
     // var_dump($table, $select, $condi, $order_by, $order);exit;
      $this->db->select($select);
      $this->db->from($table);
      $this->db->where($condi);
      $this->db->order_by($order_by, $order);
      $query = $this->db->get();
    //  echo $this->db->last_query(); exit;
      return  $query->result();
  }

  function get_row_by_id($table, $select, $condi){
    $this->db->select($select);
    $this->db->where($condi);
    $this->db->from($table);
    $query = $this->db->get();
 // echo $this->db->last_query();
    $row = $query->row(); 
    return $row;
  }

  function delete($table, $con)
  {
      $this->db->where($con);
     $result= $this->db->delete($table);
      $afftectedRows = $this->db->affected_rows();
      return $afftectedRows; 
  }
}


?>
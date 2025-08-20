<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Package_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
       
    }




    function join_twotables(  $condi, $limit, $offset){
			$this->db->from('holiday_booking');
			$this->db->join('holiday_package', 'holiday_booking.holiday_id = holiday_package.id');
			$this->db->where($condi);
			$this->db->order_by('holiday_booking.Created_at', 'desc');
			$this->db->limit($limit,$offset);
			$query = $this->db->get();
		  // echo $this->db->last_query(); exit;
			return $query->result();
		}
		

}

?>
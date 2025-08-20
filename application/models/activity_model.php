<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Activity_model extends CI_Model {
	function __construct()
	{
		parent::__construct();
		//$this->load->helper(array('form', 'url'));
		$this->db = $this->load->database('default', TRUE,TRUE);
	}


	    function insert($table,$data)
	    {
		$this->db->insert($table,$data);
		$reg=$this->db->insert_id();
    	//echo  $this->db->last_query(); exit;
		return $reg;
		}
		function select_all($table,$cond)
		{
			  $this->db->where($cond);
			$reg = $this->db->get($table);
			return $reg;
		}

		function pagination_select_all($table, $con, $limit, $start, $order_colum, $order_by){
			$this->db->where($con);
			$this->db->from($table);
			$this->db->order_by($order_colum, $order_by);
			$this->db->limit($limit,$start);
			$query = $this->db->get();
		
			return $query->result();
		}
		function select($table)//view   
		{       
		$this->db->from($table);   
        $reg=$this->db->get();
		return $reg;
		}
		function alter_status($table, $data, $row) {
			$this->db->where('activity_id', $row);
			$result = $this->db->update($table, $data);
		//	echo  $this->db->last_query(); exit;
			return $result;
		}
		function alter($table, $data, $condi) {
			$this->db->where($condi);
			$result = $this->db->update($table, $data);
		//	echo  $this->db->last_query(); exit;
			return $result;
		}

		function select1($table,$cond)//edit
		{
		 $this->db->from($table);
         $this->db->where($cond);           
         $reg=$this->db->get();
		// echo  $this->db->last_query(); exit;
		 return $reg;
		}
	
		function last_row()
		{
			$query = $this->db->query("SELECT * FROM m_payment_collection WHERE product='H' ORDER BY pay_id DESC LIMIT 1");
			$result = $query->row_array();
			return $result;
		}
		function last_row1()
		{
			$query = $this->db->query("SELECT * FROM m_supplier_voucher WHERE product='H' ORDER BY id DESC LIMIT 1");
			$result = $query->row_array();
			return $result;
		}
		function last_f_row()
		{
			$query = $this->db->query("SELECT * FROM m_payment_collection WHERE product='F' ORDER BY pay_id DESC LIMIT 1");
			$result = $query->row_array();
			return $result;
		}

		function select2($table,$cond)//edit
		{
		 $this->db->from($table);
         $this->db->where($cond);
        // $this->db->where("m_subagent.branch_id=m_branch.branch_id");
         $reg=$this->db->get();
		 return $reg;
		}
		function selectarray($table,$cond)//edit
		{
			$query = $this->db->query("SELECT * FROM $table WHERE $cond ");
			$result = $query->row_array();
			return $result;
		
		}


		function selectmax($table)//edit
		{
			$this->db->select_max("subagent_code");
		 $this->db->from($table);     
         $reg=$this->db->get();
		 return $reg->result();
		}
		function selectmax1($table)//edit
		{
			$this->db->select_max("reciept_no");
		 $this->db->from($table);     
         $reg=$this->db->get();
		 return $reg->result();
		}
		function selectmax2($table)//edit
		{
			$this->db->select_max("receipt_no");
		 $this->db->from($table);     
         $reg=$this->db->get();
		 return $reg->result();
		}

		function updatedata($table,$data,$cond)
		{	  
          $this->db->where($cond);
		  $this->db->update($table,$data);
		 // echo $this->db->last_query();exit;
		 // $aff=$this->db->affected_rows();
		  return true;
		}

		function selectrow($table,$cond)//edit
		{
		 $this->db->from($table);
         $this->db->where($cond);           
         $reg=$this->db->get()->row_array();
		 return $reg;
		}



		function count($table)
		{ 		
		     
        return $this->db->count_all_results($table);
		}
		
		function count1($table,$cond)
		{ 		
		   $this->db->where($cond);  
        return $this->db->count_all_results($table);
		}

		public function delete($table,$con)
		{
		$this->db->where($con);
  		$this->db->delete($table);
		}

		function select_limit1($table, $cond)//edit
        {
        $this->db->from($table);
        $this->db->group_by('m_visa_order.subagent_id');
        $this->db->where($cond);
        $reg = $this->db->get();
        return $reg;
        }
		function select_flight($table, $cond)//edit
    	{

        $this->db->from($table);
        $this->db->group_by('flight_booking_reports.agent_id');
        $this->db->where($cond);
        $reg = $this->db->get();
        return $reg;
    	}
		function select_hotel($table, $cond)//edit
    	{

        $this->db->from($table);
        $this->db->group_by('m_subagent_order.subagent_id');
        $this->db->where($cond);
        $reg = $this->db->get();
        return $reg;
    	}
		function getlists()  
		{       
		$query  =  $this->db->select('*')
							->from('m_payment_collection')
							->group_by('reciept_no')
							->order_by('pay_id', "asc")
							->get();
		return $query->result_array();
		}
		function filter1($data)  
		{       
		$query  =	$this->db->select('*');
					if($data['branch'] !=''){
						$this->db->where('m_branch.branch_id',$data['branch']);
					}if($data['agent'] !=''){
						$this->db->where('m_payment_collection.subagent_id',$data['agent']);
					}if($data['date1'] !=''){
						$this->db->where('m_payment_collection.payment_date >=', $data['date1']);
					}if($data['date2'] !=''){
						$this->db->where('m_payment_collection.payment_date <=', $data['date2']);
					}
					
					$this->db->group_by('m_payment_collection.reciept_no');
					$this->db->order_by('m_payment_collection.pay_id', "asc");
		$query 	=   $this->db->get('m_payment_collection,m_branch');
		$result =  $query->result_array();
		return $result;
		}
		function getbranches()  
	{       
		$query  =  $this->db->select('branch_id,branch_name')
							->from('m_branch')
							->order_by('branch_id', "asc")
							->get();
		return $query->result_array();
	}
	function getagent($branch,$agent)  
	{       
		$query  =  $this->db->select('subagent_name,subagent_code')
							->from('m_subagent')
							->where('m_subagent.branch_id',$branch)
							->where('m_subagent.subagent_id',$agent)
							->order_by('subagent_id', "asc")
							->get();
		return $query->row_array();
	}
	
	function list_row()
	{
			$query = $this->db->query("SELECT * FROM m_payment_collection WHERE product='H'");
			$result = $query->row_array();
			return $result;
	}
	function list_f_row()
	{
			$query = $this->db->query("SELECT * FROM m_payment_collection WHERE product='F'");
			$result = $query->row_array();
			return $result;
	}

	function select_row($table, $condi) {    
		$this->db->select('*');    
		$this->db->from($table);      
		$this->db->where($condi);    
		$query = $this->db->get();
		return $query->row();
	}

		function join_twotables($table_one,  $condi, $limit, $offset){
			$this->db->from('activity_booking');
			$this->db->join('bv_activities', 'activity_booking.activity_id = bv_activities.activity_id');
			$this->db->where($condi);
			$this->db->order_by('activity_booking.booking_id', 'desc');
			$this->db->limit($limit,$offset);
			$query = $this->db->get();
		  // echo $this->db->last_query(); exit;
			return $query->result();
		}
		
	}
?>
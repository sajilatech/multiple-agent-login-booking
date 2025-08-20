<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class admin_model_b2c extends CI_Model 
{
	function __construct()
	{
		parent::__construct();
	}

    public function insert($table,$data)
    {
        $this->db->insert($table,$data);
        $reg=$this->db->insert_id();
        return $reg;
    }

	function ordrfetch($table,$con,$field,$order)
	{
        $this->db->group_by('m_visa_attachment_b2c.main_ref_no');
        $this->db->where($con);
        $this->db->order_by($field,$order);     
        $reg=$this->db->get($table);
        return $reg;
    }

    function fetch2($table,$con)
    {
        // $this->db->group_by('m_visa_attachment_b2c.main_ref_no');
        $this->db->where($con);  
        $reg=$this->db->get($table);
        return $reg;
    }

    public function fetch1_db($table,$field,$order,$con)
    {
        $this->db->group_by('m_visa_attachment_b2c.main_ref_no');
        $this->db->where($con);
        $this->db->order_by($field,$order);
        $v = $this->db->get($table);
        return $v;
    }

	public function fetch2_db($table,$con)
	{
		$this->db->from($table);
		$this->db->where($con);
        $dis=$this->db->get();
		return $dis;
	}

	public function fetch3_db($table,$con,$field)
	{
		$this->db->select($field);
		$this->db->from($table);
		$this->db->where($con);
        $dis=$this->db->get();
		return $dis;
	}

    public function updatedata($table,$data,$cond)
    {
        $this->db->where($cond);
        $this->db->update($table,$data);
        $affect=$this->db->affected_rows();
        return $affect;
    }

    public function fetch_val($table,$con,$field)
    {
        $this->db->select($field);
        $this->db->from($table);
        $this->db->where($con);
        $dis=$this->db->get();
        return $dis->result();
    }

    public function selectval2($con)
    {
        $this->db->select('m_visa_attachment_b2c.docs_url as path,m_client.client_fname as client_name,m_client.client_username as client_mail,m_visa_order_b2c.visa_date as visa_app,m_visa_order_b2c.created_at as visa_book'); // by jizan
        $this->db->from('m_visa_attachment_b2c');
        $this->db->join('m_visa_order_b2c', 'm_visa_order_b2c.visa_ref_no = m_visa_attachment_b2c.main_ref_no');
        $this->db->join('m_client', 'm_client.client_id = m_visa_order_b2c.user_id');
        $this->db->where($con);
        $query = $this->db->get();
        return $query->result();
    }

	public function selectval($data,$con)
    {
        $con_visa="(m_visa_order_b2c.visa_ref_no LIKE '".$data['visa_ref']."%')";
    	$con_name="(m_client.client_fname LIKE '".$data['name']."%')";
    	$con_pay="(m_visa_attachment_b2c.payment_method = '".$data['payment']."')";
    	$date_visa=date('Y-m-d',strtotime($data['date_visa']));
    	$con_date_visa="(m_visa_order_b2c.visa_date LIKE '".$date_visa."%')";
        $date_app=date('Y-m-d',strtotime($data['date_app']));
        $con_date_app="(m_visa_order_b2c.created_at LIKE '".$date_app."%')";
    	$con_status="(m_visa_attachment_b2c.visa_status LIKE '".$data['status']."%')";
        $con_pass="(m_visa_attachment_b2c.name LIKE '".$data['pass_name']."%')";
        $con_passport="(m_visa_attachment_b2c.passport_no LIKE '".$data['pass_no']."%')";

		$this->db->select('*,m_visa_order_b2c.created_at as cre,m_visa_order_b2c.id as visa,m_visa_order_b2c.visa_status as visa_status');
        $this->db->from('m_visa_order_b2c,m_visa_attachment_b2c');
        $this->db->join('m_client', 'm_visa_order_b2c.user_id = m_client.client_id', 'left');
        $this->db->join('m_visa_type', 'm_visa_order_b2c.visa_id = m_visa_type.id', 'left');
        $this->db->where($con);

    	if ($data['payment']!='')
    	{
    		if($data['payment']!='all')
    		{
    			$this->db->where($con_pay);
    		}
    	}
    	if ($data['status']!='')
    	{
    		if($data['status']!='all')
    		{
    			$this->db->where($con_status);
    		}
    	}
    	if ($data['date_visa']!='')
    	{
    		$this->db->where($con_date_visa);
    	}
        if ($data['date_app']!='')
        {
            $this->db->where($con_date_app);
        }
        if ($data['visa_ref']!='')
        {
            $this->db->where($con_visa);
        }
    	if ($data['name']!='')
    	{
    		$this->db->where($con_name);
    	}
        if ($data['pass_name']!='')
        {
            $this->db->where($con_pass);
        }
        if ($data['pass_no']!='')
        {
            $this->db->where($con_passport);
        }
        $this->db->group_by('m_visa_attachment_b2c.main_ref_no');
    	$this->db->order_by('m_visa_order_b2c.created_at','DESC');
        $query = $this->db->get();
        return $query->result_array();
    }

}
?>
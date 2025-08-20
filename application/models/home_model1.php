<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Home_Model1 extends CI_Model {
    //Define default API
    var $defaultAPI = array(0=>
	 array(
        "su_name" => "nirvana",
        "su_api_type" => "json"
    )
	);
    /*
     * Return current active API
     */

    function getAPIModel()
    {
		//$agent= $this->session->userdata('b2b_in'); // added by jizan
		//$branch=$agent['branch_id']; // added by jizan
		$this->db->select('su_name,su_api_type,su_username,su_password,su_url');
		$this->db->where('su_api_status = ' . "'active'");
		$this->db->where('su_b2b = 1'); // added by jizan 
		//$this->db->where('su_branches LIKE "%'.$branch.'%"');  // added by jizan
		$query 	= $this->db->get('m_supplier_hotel_api');
		$result =  $query->result_array();

		if(count($result)>= 1){
			return  $result;
		} else {
			return false;
		}
    }
	
	function generate_token($length = 6, $complex=3) 
	{
		$num = "0123456789";
		$maj = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
		$chars = $maj;
		if ($complex >= 2) { $chars .= $num; }
		if ($complex >= 4) { $chars .= $maj; }
		$token = substr( str_shuffle( $chars ), 0, $length );
		return $token;
	}
	
	function getDeliveryItems($product)
    {
        $this->db->select('*');
        $this->db->from('m_delivery_charges');
        $this->db->where('product = "'.$product.'"');
        $this->db->order_by('update_date','desc');
        $this->db->limit(1);
        $query=$this->db->get();
        return $query->result();
    }

    function getSales($product) {
        $this->db->select('*');
        $this->db->from('m_sales_commission');
        $this->db->where('supp_id = "' .ucfirst($product).'"');
        $query=$this->db->get();
        return $query->result();
    }

    function getVatItems($product) {
        $this->db->select('*');
        $this->db->from('m_vat_management');
        $this->db->where('product_name = "'.$product.'"');
        $this->db->order_by('update_date','desc');
        $this->db->limit(1);
        $query=$this->db->get();
        return $query->result();
    }

    function getcityvalid($city)
    {
        $arr = explode(",",$city);
        if(count($arr) == 2){
            $cityName 		= trim($arr[0]);
            $countryName 	= trim($arr[1]);
            $arr1 = explode("-",$countryName);
            $query = $this->db->get_where('m_hotel_cities', array('city_name' => $cityName,'country_name' => $arr1[0]));
            $data = $query->row_array();
            $data = array_filter($data);
            if(empty($data)){
                $response = 0;
            }else{
                $response = 1;
            }
        }else{
            $response = 0;
        }

        return $response;
    }

    function getCityAutoFillData($input){
		$query ="SELECT * FROM m_hotel_cities WHERE country_name like '" . $input . "%' OR city_name like '" . $input . "%' ORDER BY country_name";
		$result = $this->db->query($query);
		return $result;
	}

	function getB2b2bComm($id)
	{
		$this->db->select('*');
		$this->db->from('m_b2b2b_commission');
		$this->db->where('subagent_id = "' .$id.'"');
		$query=$this->db->get();
		return $query->row();
	}

	function getCountryId($name) 
	{
		$this->db->select('*');
		$this->db->from('m_hotel_country');
		$this->db->where('country_name = "' .$name.'"');
		$query=$this->db->get();
		return $query->row();
	}

    function updateBookingAmount($outstandingAmount, $agentId) {
        $this->db->set('outstanding_balance', $outstandingAmount);
        $this->db->where('subagent_id', $agentId);
        $this->db->update('m_suba_finance');
    }

    function updateBookingAmountcred($creditLimit, $agentId) {
        $this->db->set('credit_limit', $creditLimit);
        $this->db->where('subagent_id', $agentId);
        $this->db->update('m_suba_finance');
    }

    function insertCancellationTbl($data) {
        $this->db->insert('m_hotel_cancellation', $data);
    }
}
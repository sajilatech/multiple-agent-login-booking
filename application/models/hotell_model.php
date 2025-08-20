<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Hotel_model extends CI_Model {
	
    function getVisaBookings($userId, $lang, $page){
		
		if($lang == "arabic") {
			$select = "visa_title_arabic as visa_title";
		} else {
			$select = "visa_title_eng as visa_title";
		}
		
		$this->db->select("m_visa_order_b2c.*,".$select);
		$this->db->from("m_visa_order_b2c");
		$this->db->join('m_visa_type', 'm_visa_type.id = m_visa_order_b2c.visa_id');
		$this->db->where("user_id", $userId);
		$this->db->order_by("m_visa_order_b2c.id", "desc");
		$this->db->limit(9, $page);
		$query = $this->db->get();
		
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$data[] = $row;
			}
			return $data;
		} else {
			return false;
		}
    }
	
	
    function allHotelBookings($userId, $upcoming = false){

        $this->db->select('*');
        $this->db->from('m_subagent_order');
        $this->db->join('m_hotel_cancellation', 'm_hotel_cancellation.booking_detail_id = m_subagent_order.booking_detail_id');
        $this->db->join('m_client', 'm_client.client_id = m_subagent_order.subagent_id');
        $this->db->order_by('book_date','desc');
        $this->db->where("`m_subagent_order.subagent_id` = ".$userId);
        $this->db->where('m_subagent_order.product_name = ' . "'hotel'");

		if($upcoming) {
			$this->db->where("m_subagent_order.trip_date >", date('d-m-Y'));
			$this->db->order_by("m_subagent_order.trip_date", "asc");
		} else {
            $this->db->where("m_subagent_order.trip_date <", date('d-m-Y'));
            $this->db->order_by("m_subagent_order.book_date", "desc");
		}
		$query = $this->db->get();
		
		//echo $this->db->last_query();exit;
		return $query->result_array();
    }
    function getHoteDetail($userId, $id){
        $this->db->select('*');
        $this->db->from('m_subagent_order');
        $this->db->join('m_hotel_cancellation', 'm_hotel_cancellation.booking_detail_id = m_subagent_order.booking_detail_id');
        $this->db->join('m_client', 'm_client.client_id = m_subagent_order.subagent_id');
        $this->db->join('m_payment_details', 'm_payment_details.booking_ref_id = m_subagent_order.booking_ref_id');
        $this->db->order_by('book_date','desc');
        $this->db->where("`m_subagent_order.subagent_id` = ".$userId);
        $this->db->where("`m_subagent_order.booking_detail_id` = ".$id);
        $this->db->where('m_subagent_order.product_name = ' . "'hotel'");
        $query = $this->db->get();
        return $query->row();
    }
    function getBookingDetails($bookingId){
        $this->db->select('*');
        $this->db->from('m_subagent_order');
        $this->db->where('booking_detail_id = '.$bookingId);
        $this->db->where('subagent_id = '.$this->uri->segment(4));
        $query = $this->db->get();
        return $query->row();
    }
	
}
?>
<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

/**
 * Dashboard model
 * @author Sathyanand <sathyanand.sysitco@gmail.com>
 */

class Dashboard_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }
    public function total_bookings($status = [1], $last_month = false, $done_by=0, $is_admin= false)
    {
        $month = date('m');
        $year = date('Y');
        if ($last_month) {
            $month = date('m', strtotime('first day of last month'));
            $year = date('Y', strtotime('first day of last month'));
        }
        $this->db->select("COUNT('booking_id') as booking_count");
        $this->db->from('activity_booking as b');
        $this->db->join('bv_activities as a', 'b.activity_id = a.activity_id', 'inner');
        if(!$is_admin){
            $this->db->where('a.done_by', $done_by);
        }
        $this->db->where_in('booking_status', $status);
        $this->db->where('MONTH(booking_date)', $month);
        $this->db->where('YEAR(booking_date)', $year);
        $query = $this->db->get();
        $row = $query->row()->booking_count;
        if ($query->num_rows() > 0) {
            return $row;
        } else {
            return 0;
        }
    }
    

    public function total_activities($status=1, $done_by=0, $is_admin=false)
    {
        $this->db->select("COUNT(DISTINCT a.activity_id) as activity_count");
        $this->db->from('bv_activities as a');
        $this->db->where('status', $status);
        if(!$is_admin){
            $this->db->where('a.done_by', $done_by);
        }
        $query = $this->db->get();
        $row = $query->row()->activity_count;
        if ($query->num_rows() > 0) {
            return $row;
        } else {
            return 0;
        }
    }
    
    public function todays_booking($status = [1, 2, 3], $done_by=0, $is_admin= false)
    {
        $today = date('Y-m-d');
        $this->db->select("COUNT('booking_id') as booking_count");
        $this->db->from('activity_booking as b');
        if(!$is_admin){
            $this->db->where('a.done_by', $done_by);
        }
        $this->db->where_in('booking_status', $status);
        $this->db->where('booking_date', $today);
        $query = $this->db->get();
        $row = $query->row()->booking_count;
        if ($query->num_rows() > 0) {
            return $row;
        } else {
            return 0;
        }
    }

    public function total_payments($last_month = false, $done_by=0, $is_admin=false)
    {
        $month = date('m');
        $year = date('Y');
        if ($last_month) {
            $month = date('m', strtotime('first day of last month'));
            $year = date('Y', strtotime('first day of last month'));
        }
        $this->db->select("SUM(bk_price) as total_price");
        $this->db->from('activity_booking as b');
        $this->db->join('bv_activities as a', 'b.activity_id = a.activity_id', 'inner');
        $this->db->where_in('booking_status', [1, 2]);
        if(!$is_admin){
            $this->db->where('a.done_by', $done_by);
        }
        $this->db->where('MONTH(booking_date)', $month);
        $this->db->where('YEAR(booking_date)', $year);
        $query = $this->db->get();
        $row = $query->row()->total_price;
        if ($query->num_rows() > 0) {
            return $row;
        } else {
            return 0;
        }
    }


    public function get_weekly_booking_report($done_by=0, $is_admin=false)
{
    $month = date('m');
    $year = date('Y');

    $this->db->select("COUNT(*) AS total_bookings");
    $this->db->from('activity_booking as b');
    $this->db->join('bv_activities as a', 'b.activity_id = a.activity_id', 'inner');
    $this->db->where_in('booking_status', [1, 2, 3]);
    $this->db->where('MONTH(booking_date)', $month);
    $this->db->where('YEAR(booking_date)', $year);
    $this->db->group_by('WEEK(booking_date)');
    if(!$is_admin){
        $this->db->where('a.done_by', $done_by);
    }
    $this->db->order_by('WEEK(booking_date)');

    $query = $this->db->get();
    $result = $query->result_array();
    $counts = array_map('intval', array_column($result, 'total_bookings'));
    return $counts;
    }

    public function get_monthly_booking_report($done_by = 0, $is_admin = false)
    {
        $year = date('Y');

        $this->db->select("MONTH(booking_date) AS month, COUNT(*) AS total_bookings");
        $this->db->from('activity_booking as b');
        $this->db->join('bv_activities as a', 'b.activity_id = a.activity_id', 'inner');
        $this->db->where_in('booking_status', [1, 2, 3]);
        $this->db->where('YEAR(booking_date)', $year);
        if (!$is_admin) {
            $this->db->where('a.done_by', $done_by);
        }
        $this->db->group_by('MONTH(booking_date)');
        $this->db->order_by('MONTH(booking_date)');

        $query = $this->db->get();
        $result = $query->result_array();

        // Initialize all months with 0
        $monthly_report = array_fill(1, 12, 0);

        // Replace with actual data where available
        foreach ($result as $row) {
            $month = (int) $row['month'];
            $monthly_report[$month] = (int) $row['total_bookings'];
        }

        // Return array of 12 elements (Jan to Dec)
        return array_values($monthly_report);
    }



    public function get_bookings_by_status($done_by = 0, $is_admin = false)
    {
        $year = date('Y');
        $this->db->select("b.booking_status, COUNT(*) AS total_bookings");
        $this->db->from('activity_booking as b');
        $this->db->join('bv_activities as a', 'b.activity_id = a.activity_id', 'inner');
        $this->db->where_in('booking_status', [1, 2, 3]);
        $this->db->where('YEAR(booking_date)', $year);
        if (!$is_admin) {
            $this->db->where('a.done_by', $done_by);
        }
        $this->db->group_by('b.booking_status');
        $this->db->order_by('b.booking_status');

        $query = $this->db->get();
        $result = $query->result_array();
        // Initialize all status with 0
        $status_report = array_fill(1, 3, 0);

        // Replace with actual data where available
        foreach ($result as $row) {
            $booking_status = (int) $row['booking_status'];
            $status_report[$booking_status] = (int) $row['total_bookings'];
        }
        // Return array of 12 elements (Jan to Dec)
        return array_values($status_report);
    }

    function get_all_by_order($table, $select,$condi, $order_by, $order, $limit){
        $this->db->select($select);
        $this->db->from($table);
        $this->db->where($condi);
        $this->db->order_by($order_by, $order);
        $this->db->limit($limit);
        $query = $this->db->get();
   //echo $this->db->last_query();exit;
        return  $query->result();
    }
} ?>
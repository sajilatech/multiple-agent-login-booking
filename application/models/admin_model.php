<?php if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class admin_model extends CI_Model {
    function __construct()
    {
        parent::__construct();
    }
    public function login($table, $con)
    {
        $this->db->select('*');
        $this->db->from($table);
        // $this->db->where('m_admin.a_login_name = ' . "'" . $name . "'");
        // $this->db->where('m_admin.a_password = ' . "'" . $password . "'");
        $this->db->where($con);
        //echo $this->db->last_query();exit;
        //$this->db->limit(1);
        $query = $this->db->get();
        $row = $query->row(); 
        if ($query->num_rows() > 0) {
            return $row;
        }
        else{
            return 0;
        }
    }

    
    public function fetch1_db($table)
    {
        $v = $this->db->get($table);
        return $v;
    }
    public function fetch_group($table)
    {
        $this->db->group_by('country_name');
        $v = $this->db->get($table);
        return $v;
    }
    public function fetch2_db($table, $con)
    {
        $this->db->from($table);
        $this->db->where($con);
        $dis = $this->db->get();
        return $dis;
    }
    public function fetch3_db($table, $con, $field)
    {
        $this->db->select($field);
        $this->db->from($table);
        $this->db->where($con);
        $dis = $this->db->get();
        return $dis;
    }
    public function fetch4_db($table, $id)
    {
        $this->db->from($table);
        $this->db->where("suf_branches LIKE '%$id%'");
        $dis = $this->db->get();
        return $dis;
    }
    public function fetch5_db($table, $id)
    {
        $this->db->from($table);
        $this->db->where("su_branches LIKE '%$id%'");
        $dis = $this->db->get();
        return $dis;
    }
    public function fetch6_db($table, $con)
    {
        $this->db->from($table);
        $this->db->where($con);
        // $this->db->group_by('m_visa_attachment.main_ref_no');
        $dis = $this->db->get();
        return $dis;
    }
    public function fetch7_db($sel, $table, $con)
    {
        $this->db->select('*,' . $sel . '');
        $this->db->from($table);
        $this->db->where($con);
        $this->db->group_by('m_visa_attachment.main_ref_no');
        $dis = $this->db->get();
        return $dis;
    }
    public function updatedata($table, $data, $cond)
    {
        $this->db->where($cond);
        $this->db->update($table, $data);
        $affect = $this->db->affected_rows();
        return $affect;
    }
    public function insert($table, $data)
    {
        $this->db->insert($table, $data);
       // echo $this->db->last_query();exit;
        $reg = $this->db->insert_id();
        return $reg;
    }
    public function delete_r($table, $con)
    {
        $this->db->where($con);
        $this->db->delete($table);
    }
    function selectp($table, $limit, $start)
    {
        $this->db->limit($limit, $start);
        $reg = $this->db->get($table);
        return $reg;
    }
    function selectp2($table, $limit, $start, $field, $order)
    {
        $this->db->limit($limit, $start);
        $this->db->order_by($field, $order);
        $reg = $this->db->get($table);
        return $reg;
    }
    function count1($table)
    {
        return $this->db->count_all_results($table);
    }
    function selectpc($table, $con, $limit, $start)
    {
        $this->db->limit($limit, $start);
        $this->db->where($con);
        $reg = $this->db->get($table);
        return $reg;
    }
    function count2($table, $con)
    {
        $this->db->where($con);
        return $this->db->count_all_results($table);
    }
    function selectp1($table, $cond, $limit, $start)
    {
        $this->db->limit($limit, $start);
        $this->db->from($table);
        $this->db->where($cond);
        $this->db->order_by("book_date", "DESC");
        $reg = $this->db->get();
        return $reg;
    }
    function countc($table, $con)
    {
        $this->db->where($con);
        return $this->db->count_all_results($table);
    }
    function selectpv($table, $cond, $limit, $start)
    {
        $this->db->limit($limit, $start);
        $this->db->from($table);
        $this->db->where($cond);
        $this->db->order_by("created_at", "DESC");
        $reg = $this->db->get();
        return $reg;
    }
    function selectmax($table, $con)
    {
        //edit
        $this->db->select_max("priority");
        $this->db->from($table);
        $this->db->where($con);
        $reg = $this->db->get();
        return $reg->result();
    }
    function ordrfetch($table, $con, $field, $order)
    {
        $this->db->group_by('m_visa_attachment.main_ref_no');
        $this->db->where($con);
        $this->db->order_by($field, $order);
        $reg = $this->db->get($table);
        return $reg;
    }
    function ordrfetch1($table, $field, $order)
    {
        $this->db->order_by($field, $order);
        $reg = $this->db->get($table);
        return $reg;
    }
    function ordrfetch2($table, $con, $field, $order)
    {
        $this->db->select('*,m_visa_order.id as order_id,m_visa_order.booking_amount as bk_amt');
        $this->db->group_by('m_visa_attachment.main_ref_no');
        $this->db->where($con);
        $this->db->order_by($field, $order);
        $reg = $this->db->get($table);
        return $reg;
    }
    function selectrow($table, $cond)
    {
        //edit
        $this->db->from($table);
        $this->db->where($cond);
        $reg = $this->db->get()->row_array();
        //echo $this->db->last_query();exit;
        return $reg;
    }
    public function fetch_val($table, $con, $field)
    {
        $this->db->select($field);
        $this->db->from($table);
        $this->db->where($con);
        $dis = $this->db->get();
        return $dis->result();
    }
    public function fetch_val1($table, $con, $field)
    {
        $this->db->select($field);
        $this->db->from($table);
        $this->db->where($con);
        $this->db->limit(1);
        $dis = $this->db->get();
        return $dis->result();
    }
    function selectmax1($table)
    {
        //edit
        $this->db->select_max("reciept_no");
        $this->db->from($table);
        $reg = $this->db->get();
        return $reg->result();
    }
    function select_array1($table, $cond, $barray)
    {
        //edit
        $this->db->from($table);
        $this->db->where_in('m_visa_order.branch_id', $barray);
        $this->db->where($cond);
        $reg = $this->db->get();
        return $reg;
    }
    function select_agents($table, $cond, $sarray)
    {
        $this->db->from($table);
        $this->db->where_in('m_visa_order.subagent_id', $sarray);
        $this->db->where($cond);
        $reg = $this->db->get();
        return $reg;
    }
    function select_managers($table, $cond, $varray)
    {
        $this->db->from($table);
        $this->db->where_in('m_visa_order.visa_mngr_id', $varray);
        $this->db->where($cond);
        $reg = $this->db->get();
        return $reg;
    }
    function select_array2($table, $cond, $barray, $sarray)
    {
        $this->db->from($table);
        $this->db->where_in('m_visa_order.branch_id', $barray);
        $this->db->where_in('m_visa_order.subagent_id', $sarray);
        $this->db->where($cond);
        $reg = $this->db->get();
        return $reg;
    }
    function select_array3($table, $cond, $barray, $varray)
    {
        $this->db->from($table);
        $this->db->where_in('m_visa_order.branch_id', $barray);
        $this->db->where_in('m_visa_order.visa_mngr_id', $varray);
        $this->db->where($cond);
        $reg = $this->db->get();
        return $reg;
    }
    function select_array4($table, $cond, $sarray, $varray)
    {
        $this->db->from($table);
        $this->db->where_in('m_visa_order.subagent_id', $sarray);
        $this->db->where_in('m_visa_order.visa_mngr_id', $varray);
        $this->db->where($cond);
        $reg = $this->db->get();
        return $reg;
    }
    function select_array5($table, $cond, $barray, $sarray, $varray)
    {
        $this->db->from($table);
        $this->db->where_in('m_visa_order.branch_id', $barray);
        $this->db->where_in('m_visa_order.subagent_id', $sarray);
        $this->db->where_in('m_visa_order.visa_mngr_id', $varray);
        $this->db->where($cond);
        $reg = $this->db->get();
        return $reg;
    }

    public function selectval2($con)
    {
        $this->db->select(
            'm_visa_attachment.docs_url as path,m_subagent.subagent_name as agent_name,m_subagent.subagent_email as agent_mail,m_visa_order.visa_date as visa_app,m_visa_order.created_at as visa_book,m_visa_order.b2b2b_id as b2b2bId'
        ); // by jizan
        $this->db->from('m_visa_attachment');
        $this->db->join('m_visa_order', 'm_visa_order.visa_ref_no = m_visa_attachment.main_ref_no');
        $this->db->join('m_subagent', 'm_subagent.subagent_id = m_visa_order.subagent_id');
        $this->db->where($con);
        $query = $this->db->get();
        return $query->result();
    }

    public function selectval($data, $con)
    {
        $con_visa = "(m_visa_order.visa_ref_no LIKE '" . $data['visa_ref'] . "%')";
        $con_name = "(m_subagent.subagent_name LIKE '" . $data['name'] . "%')";
        $con_pay = "(m_visa_order.payment_method LIKE '" . $data['payment'] . "%')";
        $con_branch = "(m_visa_order.branch_id LIKE '" . $data['branch'] . "%')";
        $date_visa = date('d/m/Y', strtotime($data['date_visa']));
        $con_date_visa = "(m_visa_order.visa_date LIKE '" . $date_visa . "%')";
        $date_app = date('Y-m-d', strtotime($data['date_app']));
        $con_date_app = "(m_visa_order.created_at LIKE '" . $date_app . "%')";
        $con_status = "(m_visa_attachment.visa_status LIKE '" . $data['status'] . "%')";
        $con_pass = "(m_visa_attachment.name LIKE '" . $data['pass_name'] . "')";
        $con_passport = "(m_visa_attachment.passport_no LIKE '" . $data['pass_no'] . "')";
        $con_method = "(m_visa_order.payment_mode LIKE '" . $data['method'] . "')";

        $this->db->select('*,m_visa_order.created_at as cre,m_visa_order.id as visa,m_visa_order.status as visa_status,m_visa_order.booking_amount as bk_amt');
        $this->db->from('m_visa_order,m_visa_attachment');
        $this->db->join('m_subagent', 'm_visa_order.subagent_id = m_subagent.subagent_id', 'left');
        $this->db->join('m_visa_type', 'm_visa_order.visa_id = m_visa_type.id', 'left');
        $this->db->where($con);
        $this->db->where('m_visa_order.created_at >= "2018-10-17"');

        if ($data['branch'] != '') {
            if ($data['branch'] != 'all') {
                $this->db->where($con_branch);
            }
        }
        if ($data['payment'] != '') {
            if ($data['payment'] != 'all') {
                $this->db->where($con_pay);
            }
        }
        if ($data['status'] != '') {
            if ($data['status'] != 'all') {
                $this->db->where($con_status);
            }
        }
        if ($data['date_visa'] != '') {
            $this->db->where($con_date_visa);
        }
        if ($data['date_app'] != '') {
            $this->db->where($con_date_app);
        }
        if ($data['visa_ref'] != '') {
            $this->db->where($con_visa);
        }
        if ($data['name'] != '') {
            $this->db->where($con_name);
        }
        if ($data['pass_name'] != '') {
            $this->db->where($con_pass);
        }
        if ($data['pass_no'] != '') {
            $this->db->where($con_passport);
        }
        if ($data['method'] != '') {
            if ($data['method'] != 'all') {
                $this->db->where($con_method);
            }
        }

        $this->db->group_by('m_visa_attachment.main_ref_no');
        $this->db->order_by('m_visa_order.created_at', 'DESC');
        $query = $this->db->get();
        return $query->result_array();
    }

    function ordrfetchp($table, $con, $field, $order)
    {
        $this->db->where($con);
        $this->db->order_by($field, $order);
        $reg = $this->db->get($table);
        return $reg;
    }

    public function selectfil($data)
    {
        $con_proof = "(m_b2b_payment_proof.proof_ref_no LIKE '" . $data['proof_ref'] . "%')";
        $con_name = "(m_subagent.subagent_name LIKE '" . $data['name'] . "%')";
        $con_branch = "(m_b2b_payment_proof.branch_id LIKE '" . $data['branch'] . "%')";
        $date_proof = date('Y-m-d', strtotime($data['pdate']));
        $con_date_proof = "(m_b2b_payment_proof.date_of_payment LIKE '" . $date_proof . "%')";
        $con_status = "(m_b2b_payment_proof.verification_status LIKE '" . $data['proof'] . "%')";

        $this->db->select('*,m_b2b_payment_proof.currency as crn');
        $this->db->from('m_b2b_payment_proof');
        $this->db->join('m_subagent', 'm_b2b_payment_proof.subagent_id = m_subagent.subagent_id', 'left');

        if ($data['proof_ref'] != '') {
            $this->db->where($con_proof);
        }

        if ($data['name'] != '') {
            $this->db->where($con_name);
        }

        if ($data['branch'] != '') {
            if ($data['branch'] != 'all') {
                $this->db->where($con_branch);
            }
        }

        if ($data['pdate'] != '') {
            $this->db->where($con_date_proof);
        }

        if ($data['proof'] != '') {
            if ($data['proof'] != 'all') {
                $this->db->where($con_status);
            }
        }

        $this->db->order_by('m_b2b_payment_proof.proof_ref_no', 'DESC');
        $query = $this->db->get();
        return $query->result_array();
    }

    function last_row()
    {
        $query = $this->db->query("SELECT * FROM m_visa_payment_collection ORDER BY id DESC LIMIT 1");
        $result = $query->row_array();
        return $result;
    }

    public function fetch_year()
    {
        $sql = "SELECT DATE_FORMAT(created_at, '%Y') as year FROM m_visa_order GROUP BY DATE_FORMAT(created_at, '%Y') DESC";
        $reg = $this->db->query($sql);
        return $reg;
    }

    public function count_pie($sql)
    {
        $reg = $this->db->query($sql);
        return $reg->row_array();
    }

    public function count_pie1($sql)
    {
        $reg = $this->db->query($sql);
        return $reg;
    }

    public function visa_pie_pro($cyear, $cmnth)
    {
        $sql_pie = "SELECT SUM(m_visa_attachment.b2b_markup + m_visa_attachment.branch_markup) as markup 
                    FROM m_visa_attachment 
                    INNER JOIN m_visa_order ON m_visa_attachment.main_ref_no=m_visa_order.visa_ref_no 
                    WHERE YEAR(m_visa_attachment.created_date) = '$cyear' AND MONTH(m_visa_attachment.created_date) = '$cmnth' AND m_visa_order.branch_id!='1'  AND m_visa_order.deleted != 0 
                    GROUP BY MONTH(m_visa_attachment.created_date) = '$cmnth' AND YEAR(m_visa_attachment.created_date) = '$cyear'";
        $reg = $this->db->query($sql_pie);
        return $reg->row_array();
    }

    public function visa_pie_sal($cyear, $cmnth)
    {
        $sql_pie = "SELECT SUM(m_visa_attachment.price) as price 
                    FROM m_visa_attachment 
                    INNER JOIN m_visa_order ON m_visa_attachment.main_ref_no=m_visa_order.visa_ref_no 
                    WHERE m_visa_attachment.visa_status!='rejected' AND (YEAR(m_visa_attachment.created_date) = '$cyear' AND MONTH(m_visa_attachment.created_date) = '$cmnth') AND m_visa_order.branch_id!='1'  AND m_visa_order.deleted != 0 
                    GROUP BY MONTH(m_visa_attachment.created_date) = '$cmnth' AND YEAR(m_visa_attachment.created_date) = '$cyear'";
        $reg = $this->db->query($sql_pie);
        return $reg->row_array();
    }

    public function visa_pie_exp($cyear, $cmnth)
    {
        $sql_pie = "SELECT SUM(m_visa_attachment.base_amount) as base 
                    FROM m_visa_attachment 
                    INNER JOIN m_visa_order ON m_visa_attachment.main_ref_no=m_visa_order.visa_ref_no 
                    WHERE m_visa_attachment.visa_status!='rejected' AND (YEAR(m_visa_attachment.created_date) = '$cyear' AND MONTH(m_visa_attachment.created_date) = '$cmnth') AND m_visa_order.branch_id!='1'  AND m_visa_order.deleted != 0 
                    GROUP BY MONTH(m_visa_attachment.created_date) = '$cmnth' AND YEAR(m_visa_attachment.created_date) = '$cyear'";
        $reg = $this->db->query($sql_pie);
        return $reg->row_array();
    }

    public function get_desc($table, $field)
    {
        $this->db->from($table);
        $this->db->order_by($field, "DESC");
        $reg = $this->db->get();
        return $reg;
    }

    public function get_name($table)
    {
        $qry = "SELECT `name` FROM `service_review` GROUP BY `name`";
        $reg = $this->db->query($qry);
        return $reg->result();
    }

    public function get_sorted($data, $field)
    {
        $name = $data['name'];
        $month = $data['month'];

        if ($data['name'] != '' && $data['month'] != '') {
            if ($data['name'] != 'all') {
                $qry = "SELECT * FROM `service_review` WHERE name = '$name' AND MONTH(date) = '$month' ORDER BY date DESC";
            } else {
                $qry = "SELECT * FROM `service_review` WHERE MONTH(date) = '$month' ORDER BY date DESC";
            }
        }
        $reg = $this->db->query($qry);
        return $reg->result();
    }

    public function getlists()
    {
        $query = $this->db
            ->select('*')
            ->from('m_visa_payment_collection')
            ->group_by('reciept_no')
            ->order_by('id', "asc")
            ->get();
        return $query->result_array();
    }

    public function getbranches()
    {
        $query = $this->db
            ->select('branch_id,branch_name')
            ->from('m_branch')
            ->order_by('branch_id', "asc")
            ->get();
        return $query->result_array();
    }

    public function filter1($data)
    {
        /*$date1 = date("d-M-Y", strtotime($data['date1']));
         $date2 = date("d-M-Y", strtotime($data['date2']));*/
        $query = $this->db->select('*');
        if ($data['branch'] != '') {
            $this->db->where('m_branch.branch_id', $data['branch']);
        }
        if ($data['agent'] != '') {
            $this->db->where('m_visa_payment_collection.subagent_id', $data['agent']);
        } /*if($data['date1'] !=''){
                        $this->db->where('DATE_FORMAT(m_visa_payment_collection.date_of_payment, "%d-%M-%Y") >=', $date1);
                    }if($data['date2'] !=''){
                        $this->db->where('DATE_FORMAT(m_visa_payment_collection.date_of_payment, "%d-%M-%Y") <=', $date2);
                    }*/

        $this->db->group_by('m_visa_payment_collection.reciept_no');
        $this->db->order_by('m_visa_payment_collection.id', "asc");
        $query = $this->db->get('m_visa_payment_collection,m_branch');
        $result = $query->result_array();
        //echo $this->db->last_query();exit;
        return $result;
    }

    public function get_airport_list($search)
    {
        $where = "(airport_code LIKE '" . $search . "%')";
        $this->db->select('*');
        $this->db->from('airport_list');
        $this->db->where($where);
        $this->db->order_by('airport_city');
        $query = $this->db->get();

        if ($query->num_rows() == '') {
            $where2 = "(airport_city  LIKE '" . $search . "%')";
            $this->db->select('*');
            $this->db->from('airport_list');
            $this->db->where($where2);
            $this->db->order_by('airport_city');
            $query2 = $this->db->get();
            if ($query2->num_rows() == '') {
                $where3 = "(airport_city  LIKE '%" . $search . "%')";
                $this->db->select('*');
                $this->db->from('airport_list');
                $this->db->where($where3);
                $this->db->order_by('airport_city');
                $query3 = $this->db->get();
                if ($query3->num_rows() == '') {
                    return '';
                } else {
                    return $query3->result_array();
                }
            } else {
                return $query2->result_array();
            }
        } else {
            return $query->result_array();
        }
    }

    function filter_analysis($table, $data)
    {
        if ($data['date_from'] != "" and $data['date_to'] != "") {
            $cont = "(created_at BETWEEN '" . $data['date_from'] . "' AND '" . $data['date_to'] . "' AND ticket_issued LIKE '%Yes%')";
        } elseif ($data['date_from'] != "" and $data['date_to'] == "") {
            $cont = "(created_at LIKE '%" . $data['date_from'] . "%' AND ticket_issued = 'Yes')";
        }
        //var_dump($cont);exit();
        $this->db->where($cont);
        return $this->db->count_all_results($table);
    }

    function filter_analysis1($table, $data)
    {
        if ($data['date_from'] != "" and $data['date_to'] != "") {
            $cont = "(created_at BETWEEN '" . $data['date_from'] . "' AND '" . $data['date_to'] . "' AND ticket_issued LIKE '%No%')";
        } elseif ($data['date_from'] != "" and $data['date_to'] == "") {
            $cont = "(created_at LIKE '%" . $data['date_from'] . "%' AND ticket_issued = 'No')";
        }
        //var_dump($cont);exit();
        $this->db->where($cont);
        return $this->db->count_all_results($table);
    }

    public function fetch_not($table, $con)
    {
        $this->db->where($con);
        $this->db->order_by('notice_id', "desc");
        $this->db->limit(2);
        $dis = $this->db->get($table);
        return $dis;
    }
    public function fetch_all($table, $con)
    {
        $this->db->where($con);
        $this->db->order_by('notice_id', "desc");
        $dis = $this->db->get($table);
        return $dis;
    }
    public function fetch_det($table, $con)
    {
        $this->db->where($con);
        $dis = $this->db->get($table)->row_array();
        return $dis;
    }
	
    function fetch_feeds($cond = '', $field = 'g_feedpost.created_at', $by = 'DESC') {
        $this->db->select("g_feedpost.*, go_easy_settings.es_title as pdt_type");
        $this->db->join("go_easy_settings", "g_feedpost.fp_es_id = go_easy_settings.es_id", "left");
        $this->db->where($cond);
        $this->db->order_by($field, $by);
        $reg = $this->db->get('g_feedpost');
        return $reg;
    }
	
    function select($table)
    {
        //  $this->db->where($cond);
        $reg = $this->db->get($table);
        return $reg;
    }

    function selectRaw($table)
    {
        $reg = $this->db->get($table)->row_array();
        return $reg;
    }

    function select1($table, $cond)
    {
        $this->db->where($cond);
        $reg = $this->db->get($table);
        return $reg;
    }
    function select2($table, $cond)
    {
        //edit

        $this->db->where($cond);
        $reg = $this->db->get($table)->row_array();
        return $reg;
    }
	
    function select21($table, $cond)
    {
        //edit

        $this->db->where($cond);
        $reg = $this->db->get($table)->row();
        return $reg;
    }
    function select3($table)
    {
        //edit
        //$this->db->where($cond);
        $reg = $this->db->get($table)->row_array();
        return $reg;
    }

    function selectDesc1($table, $field)
    {
        // $this->db->where($con);
        $this->db->order_by($field, "desc");
        $reg = $this->db->get($table)->row_array();
        return $reg;
    }
	
    function generate_password($length = 8, $complex = 3)
    {
        $min = "abcdefghijklmnopqrstuvwxyz";
        $num = "0123456789";
        $maj = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
        $symb = "!@#$%^&*()_-=+;:,.?";
        $chars = $min;
        if ($complex >= 2) {
            $chars .= $num;
        }
        if ($complex >= 3) {
            $chars .= $maj;
        }
        if ($complex >= 4) {
            $chars .= $symb;
        }
        $password = substr(str_shuffle($chars), 0, $length);
        return $password;
    }
	
	function gopoints($table = 'go_points', $data = [], $result = false) {
		if ( empty($data) == false ) {
			$this->db->select("gp_id");
			$this->db->from("go_points");
			$this->db->where("gp_status", 1);
			$this->db->where("gp_delete", 0);
			$this->db->order_by("gp_created_at", "DESC");
			$query = $this->db->get();
			if ( empty($query->row()) == false ) {
				unset($data['gp_created_at']);
				$result = $query->row('gp_id');
				$this->db->where([ 'gp_id' => $result ]);
				$this->db->update($table, $data);
			} else {
				$this->db->insert($table, $data);
				$result = $this->db->insert_id();
			}
		}
		
		return $result;
	}
	
	function alter($table = '', $data = [], $where = '') {
		$this->db->where($where);
		$this->db->update($table, $data);
		$result = $this->db->affected_rows();
		return $result;
	}
	
} ?>
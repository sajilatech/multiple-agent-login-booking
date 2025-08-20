<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Home_Model extends CI_Model {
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
    function getAPIModel(){
        $agent= $this->session->userdata('mazayab2b_in'); // added by jizan
        $branch=$agent['branch_id']; // added by jizan
		  $this->db->select('su_name,su_api_type,su_username,su_password,su_url');
		  $this->db->where('su_api_status = ' . "'active'");
		  $this->db->where('su_b2b = 1'); // added by jizan 
		  $this->db->where('su_branches LIKE "%'.$branch.'%"');  // added by jizan
		  $query 	= $this->db->get('m_supplier_hotel_api');
		  $result =  $query->result_array();

		  if(count($result)>= 1){
                return  $result;
			} else {
            return $this->defaultAPI;
        }
    }
	public function getFlightBookingDetails($id) 
	{   
	//echo"<pre>";print_r($id);die;
		$this->db->select('flight_booking_reports.*,flight_booking_passengers.*')
		->from('flight_booking_reports')
		->join('flight_booking_passengers', 'flight_booking_reports.AirlinersRefNo = flight_booking_passengers.AirlinersRefNo')
		->where('flight_booking_reports.AirlinersRefNo',$id)
		->group_by('flight_booking_passengers.first_name')
		->order_by('flight_booking_reports.report_id','DESC');
		$query = $this->db->get();
		//$query =  $this->db
		if($query->num_rows() > 0) 
		{      
			return $query->result();
		}
		return false;
	}
	public function login($name, $password)
	{
		//echo $name; 
		//echo $password;
		$this->db->select('*');
		$this->db->from('m_subagent');
        $this->db->join('m_suba_finance', 'm_suba_finance.subagent_id = m_subagent.subagent_id');
		$this->db->where('subagent_email = ' . "'" . $name . "'");
		$this->db->where('subagent_password = ' . "'" . $password . "'");
		$this->db->limit(1);
		$query1 = $this->db->get();
		$reslt = $query1->result_array();
		//echo"<pre>";print_r($reslt);die;
		if($query1 -> num_rows() == 1)
		{
			return $query1->result();
		}
		else
		{
			return FALSE;
		}
 	}
    function getFlightAutoFillData($input)
    {
        $sql = "select * from airport_list where (airport_name like '%$input%' or airport_code like '%$input%') order by airport_code desc, airport_city desc ";
        $query=$this->db->query($sql);
        if($query->num_rows() > 0)
        {
            return $query->result_array();
        }
        else return '';
    }
    
    function getHotelAutoFillData1($input)
    {
        $sql = "select * from development_static_data_cities where ( name like '%".$input."%' or country_name like '%".$input."%') order by name asc,country_name asc";
        $query=$this->db->query($sql);
        if($query->num_rows() > 0)
        {
             $hotelston = $query->result_array();
        }
        else $hotelston = '';
		
		//echo var_dump($hotelston); exit;
        
//        $sql1 = "select * from hotelspro_city where (City like '%".$input."%' or Country like '%".$input."%') order by City asc,Country asc";
//        $query1=$this->db->query($sql1);
//        if($query1->num_rows() > 0)
//        {
//             $hotelsPro = $query1->result_array();
//        }
//        else $hotelsPro = '';
        
        $list = array('hotelston'=>$hotelston,'gta'=>'');
        
        return $list;
    }
	  function save_data($data,$agent_id,$uniq)
    {
      
		/*if($this->session->userdata('unique_id')) {
		$uniq = $this->session->userdata('unique_id');
		}else{
		
		}*/
		  //echo"<pre>";print_r($data);die;
		foreach($data as $key=>$hotel){
			//echo"ff";
			// echo"<pre>";print_r($hotel['HotelList']);//die;
			 $sid=$hotel['SearchUniqueId']; 

			foreach($hotel['HotelList'] as $hote){
				
				$data1 = array(
					'unique_id'	 	=> $uniq,
					'api_name'	 	=> $key,
					'agent_id'	 	=> $agent_id,
					'SearchUniqueId'=> $sid,
					'HotelId' 		=> $hote['HotelId'],
					'LocalHotelId'	=> $hote['LocalHotelId'],
					'HotelName'		=> $hote['HotelName'],
					'PropertyRating'=> $hote['PropertyRating'],
					'Available'		=> $hote['Available'],
					'Location'		=> $hote['Location'],
					'Latitude'		=> $hote['Latitude'],
					'Longitude'		=> $hote['Longitude'],
					'Address'		=> $hote['Address'],
					'ShortDescription'=>$hote['ShortDescription'],
					'ThumbNailUrl'	=> $hote['ThumbNailUrl'],
					'RateCurrencyCode'=> $hote['RateCurrencyCode'],
					'TotalCharges'	=> $hote['TotalCharges'],
					'HotelProperty'	=> json_encode($hote['HotelProperty']),
					'created_at'	=> date('Y-m-d H:i:s'),
					'updated_at' 	=> date('Y-m-d H:i:s')
				);   
			$this->db->insert('m_search_result',$data1); 
			
			}
		}
		 
    }
	function get_total($uniq) 
    {
		//echo $uniq;die;
		if($this->session->userdata('unique_id')) {
			$id = $this->session->userdata('mazayab2b_in')['agent_id'];
			$condition = "(agent_id = $id AND unique_id = '$uniq')";
			
			 $query = $this->db->select('*')
							->from('m_search_result')
							->where($condition)
							->order_by('TotalCharges', "asc")
							->group_by('HotelId')
							->get();
			$result  = $query->result_array();
			return count($result);
		}
       
    }
	function getvisatypes() 
    {
		$query  =  $this->db->select('*')
							->from('m_visa_type')
							->order_by('id', "asc")
							->get();
		return $query->result_array();
	}
	function get_total_refine($uniq,$starRating) 
    {
		
		if($this->session->userdata('unique_id')) {
			$id = $this->session->userdata('mazayab2b_in')['agent_id'];
			if(!empty($starRating)){
				if (in_array("all", $starRating)){
					$condition = "(agent_id = $id AND unique_id = '$uniq')";
					$query = $this->db->select('*')
								->from('m_search_result')
								->where($condition)
								->order_by('TotalCharges', "asc")
								->group_by('HotelId')
								->get();
					$result  = $query->result_array();
				}else{
					$str = implode(',', $starRating);	
					$condition = "(agent_id = $id AND unique_id = '$uniq' AND PropertyRating IN ($str))";
					$query = $this->db->select('*')
								->from('m_search_result')
								->where($condition)
								->order_by('TotalCharges', "asc")
								->group_by('HotelId')
								->get();
					$result  = $query->result_array();
				}
				return count($result);
			}else{
				return 0;
			}
			
		}
       
    }
	function get_total_range($uniq,$range) 
    {
		
		if($this->session->userdata('unique_id')) {
			$id = $this->session->userdata('mazayab2b_in')['agent_id'];
			if(!empty($range)){
					$condition = "(agent_id = $id AND unique_id = '$uniq')";
					$query = $this->db->select('*')
								->from('m_search_result')
								->where($condition)
								->where('TotalCharges >=', $range['min'])
								->where('TotalCharges <=', $range['max'])
								->order_by('TotalCharges', "asc")
								->group_by('HotelId')
								->get();
					$result  = $query->result_array();
				return count($result);
			}else{
				return 0;
			}
			
		}
       
    }
	public function get_data($limit, $start,$uniq) 
    {
		//echo $limit.'<br>';
		//echo $start;die;
		$id=$this->session->userdata('mazayab2b_in')['agent_id'];
		$condition = "(agent_id = $id AND unique_id = '$uniq')";
        $query = $this->db->select('*')
							->from('m_search_result')
							->where($condition)
							->order_by('TotalCharges', "asc")
							->group_by('HotelId')
							->limit($limit, $start)
							->get();
			$result  = $query->result_array();
				
        if ($query->num_rows() > 0) 
        {
            foreach ($result as $row) 
            {
                $data[] = $row;
            }
             
            return $data;
        }
		
        return false;
    }
	public function get_data_refine($limit, $start,$uniq,$starRating) 
    {
		if(!empty($starRating)){
			$id=$this->session->userdata('mazayab2b_in')['agent_id'];
			if(in_array("all", $starRating)){
				$condition = "(agent_id = $id AND unique_id = '$uniq')";
				$query = $this->db->select('*')
							->from('m_search_result')
							->where($condition)
							->order_by('TotalCharges', "asc")
							->group_by('HotelId')
							->limit($limit, $start)
							->get();
				$result  = $query->result_array();
			}else{
				$str = implode(',', $starRating);	
				$condition = "(agent_id = $id AND unique_id = '$uniq' AND PropertyRating IN ($str))";
				$query = $this->db->select('*')
							->from('m_search_result')
							->where($condition)
							->order_by('TotalCharges', "asc")
							->group_by('HotelId')
							->limit($limit, $start)
							->get();
				$result  = $query->result_array();
			}
			if($query->num_rows() > 0){
				foreach ($result as $row){
					$data[] = $row;
				}
				return $data;
			}else{
				return false;
			}
		}else{
			return false;
		}
		
    }
	public function get_data_range($limit, $start,$uniq,$range) 
    {
		if(!empty($range)){
			$id=$this->session->userdata('mazayab2b_in')['agent_id'];
			
				$condition = "(agent_id = $id AND unique_id = '$uniq')";
				$query = $this->db->select('*')
							->from('m_search_result')
							->where($condition)
							->where('TotalCharges >=', $range['min'])
							->where('TotalCharges <=', $range['max'])
							->order_by('TotalCharges', "asc")
							->group_by('HotelId')
							->limit($limit, $start)
							->get();
				$result  = $query->result_array();
			if($query->num_rows() > 0){
				foreach ($result as $row){
					$data[] = $row;
				}
				return $data;
			}else{
				return false;
			}
		}else{
			return false;
		}
		
    }
	 public function get_hotel_detail($data)
    {
		//echo"<pre>";print_r($data);die;
		$id= $this->session->userdata('mazayab2b_in')['agent_id'];
		$uniq= $this->session->userdata('unique_id');
		$condition = "(agent_id = $id AND unique_id = '$uniq')";
        $query = $this->db->select('*')
            ->from('m_search_result')
            ->where($condition)
            ->where('HotelId',$data['hotelId'])
            ->where('SearchUniqueId',$data['searchUid'])
            ->get();
        return  $query->row_array();
    } 
	public function get_lowest($uniq)
    {
		
        $query = $this->db->select_min('TotalCharges')
            ->from('m_search_result')
            ->where('agent_id',$this->session->userdata('mazayab2b_in')['agent_id'])
            ->where('unique_id',$uniq)
            ->get();
        return  $query->row_array();
    }
	public function get_largest($uniq)
    {
		
        $query = $this->db->select_max('TotalCharges')
            ->from('m_search_result')
            ->where('agent_id',$this->session->userdata('mazayab2b_in')['agent_id'])
            ->where('unique_id',$uniq)
            ->get();
        return  $query->row_array();
    } 
	public function get_hotel_name_detail($uniq,$hotelname)
    {
		
        $query = $this->db->select('*')
            ->from('m_search_result')
            ->where('agent_id',$this->session->userdata('mazayab2b_in')['agent_id'])
            ->where('unique_id',$uniq)
            ->where('HotelName',$hotelname)
            ->get();
        return  $query->result_array();
    }
	public function get_hotel_names($data)
    {
		//echo"<pre>";print_r($data);die;
        $query =   $this->db->select('HotelName')
							->from('m_search_result')
							->where('agent_id',$this->session->userdata('mazayab2b_in')['agent_id'])
							->where('unique_id',$data)
							->get();
		return $result = $query->result_array();
		/* foreach($result as $val){
			echo $val['HotelName']; die;
		} */
    }
    function delete_data()
	{   
		if($this->session->userdata('unique_id')) {
			$this->db->where('unique_id', $this->session->userdata('unique_id'));
			$this->db->where('agent_id',$this->session->userdata('mazayab2b_in')['agent_id']);
			return $this->db->delete('m_search_result');	
		}
	}
    

    function checkUserLoginExist($email,$pass)
    {
        $sql = "select * from user_info where user_email = '".$email."' and user_password = '".md5($pass)."'";
        //echo $sql;die;
        $query=$this->db->query($sql);
        if($query->num_rows() > 0)
        {
            $data = $query->row();
            return $data;
        }
        else return '';
    }
    
    function registerNewUserData($email,$pass)
    {
        $check = $this->db->query($sql = "select user_email from user_info where user_email = '".trim($email)."'");
        if($check->num_rows() > 0)
        {
            return 'exist';
        }
        else
        {
            $sql = "insert into user_info set user_email = '".trim($email)."', user_password = '".trim(md5($pass))."',user_type='3', register_date='".date('Y-m-d H:i:s')."', status='1'";
            $query=$this->db->query($sql);
            $id = $this->db->insert_id();
            return $id;
        }
    }
    function getadmininfo($agentid){
		
        //$this->db->select('*,m_country.name as countname,m_city.name as cityname,m_state.name as statename');
        $this->db->select('*,m_country.name as countname,m_state.name as statename');
        $this->db->from('m_subagent');
        $this->db->where('m_subagent.subagent_id = '.$agentid);
		$this->db->join('m_country', 'm_country.id = m_subagent.country_id', 'left');
		$this->db->join('m_state', 'm_state.id = m_subagent.state_id', 'left'); 
		$this->db->join('m_city', 'm_city.id = m_subagent.city_id', 'left');
        $query = $this->db->get();
        return $query->row_array();
		//echo"<pre>";print_r($result);die;
    } 
	function get_ledger_statements($agentid){
        $this->db->select('*');
        $this->db->from('m_subagent_order');
        $this->db->where('subagent_id = '.$agentid);
        $query = $this->db->get();
        return $query->result();
    }
    function checkEmailExistForgotPassword($email)
    {
        $sql = "select * from user_info where user_email = '".trim($email)."'";
        $query=$this->db->query($sql);
        if($query->num_rows() > 0)
        {
            $pass = 'ASFAR'.rand(1,999999);
            $this->db->query($sql = "update user_info set user_password ='".md5($pass)."' where user_email='".$email."'");
            return $pass;
        }
        else return '';
    }
	
	function getHotelAutoFillData($input, $cityCode){
        if (!empty($cityCode) and $cityCode != ' ') {
            $query ="SELECT * FROM m_hotel_list WHERE hotel_name COLLATE UTF8_GENERAL_CI like '" . $input . "%' AND city_code = '".$cityCode."' ORDER BY hotel_name LIMIT 0,6";
        } else {
            $query ="SELECT * FROM m_hotel_list WHERE hotel_name COLLATE UTF8_GENERAL_CI like '" . $input . "%' ORDER BY hotel_name LIMIT 0,6";
        }
//		$query ="SELECT mhl.hotel_name,mhl.city_name,mhc.country_name FROM m_hotel_list as mhl join m_hotel_cities as mhc on mhc.city_code = mhl.city_code WHERE mhl.hotel_name like '" . $input . "%' ORDER BY mhl.city_name LIMIT 0,6";
        $result = $this->db->query($query);
		return $result;

	}
	function getCityAutoFillData($input){
		$query ="SELECT * FROM m_hotel_cities WHERE country_name like '" . $input . "%' OR city_name like '" . $input . "%' ORDER BY country_name LIMIT 0,6";
        $result = $this->db->query($query);
		return $result;
	}
	function selectmax($table)//edit
		{
			$this->db->select_max("subagent_code");
			$this->db->from($table);    
			$reg=$this->db->get();
			return $reg->result();
		}
	function username_exist($email)	
	{
		 $query = $this->db->get_where('m_subagent', array(//making selection
            'subagent_email' => $email
        ));
        $count = $query->num_rows(); //counting result from query

        if ($count === 0) {
            $data = 1; 
        }else{
			$data = 0;
		}
		return $data;
	}
	function agent_registration($data,$password)
    {
		//echo"<pre>";print_r($data);die;
		$id1=$this->selectmax("m_subagent");
        $id=$id1[0]->subagent_code;
        if($id!="")
        {
            $code1=explode("Z",$id);
            $code=$code1[1]+1;
            //var_dump($code1);
            //var_dump($code);
            $scode="MZ"."".$code;
        }
        else
        {
            $scode="MZ1111";
        }
		$result_data =  array(
		  'subagent_name' 	=> $data['agent_company_name'],
		  'sub_add'			=> $data['agent_address'],
		  'country_id' 		=> $data['agent_country'],
		  'state_id' 		=> $data['agent_state'],
		  'city_id'			=> $data['agent_city'],
		  'sub_postcode'	=> $data['agent_postal_code'],
		  'sub_mobile'		=> $data['agent_mobile_no'],
		  'currency'		=> $data['currency'],
		  'sub_tphone' 		=> $data['agent_telephone_no'],
		  'sub_fax' 		=> $data['agent_fax'],
		  'sub_fname' 		=> $data['agent_first_name'],
		  'sub_lname' 		=> $data['agent_last_name'],
		  'sub_designation'	=> $data['agent_designation'],
		  'sub_mobile_2' 	=> $data['agent_mobile'],
		  'subagent_email' 	=> $data['agent_email'],
		  'subagent_password' => md5($password),
		  'subagent_code' 	=> $scode
		);
		 $this->db->insert('m_subagent',$result_data);
		 $insert_id = $this->db->insert_id();
		 if($agent_financial == 'Credit'){
			 $d = 1;
		 }else{
			 $d = 2;
		 }
			 
		 $datas = array(
			'subagent_id' => $insert_id,
			'payment' => $d,
			'credit_limit' => $data['agent_credit_limit'],
			'currency_type' => 'SAR'
			);
		return $this->db->insert('m_suba_finance',$datas);
	} 
	function updatepassword($data){
		 //echo"<pre>";print_r($data);die;
		 $new_password = $this->generate_token();
		 $query = $this->db->select('subagent_id')
						   ->from('m_subagent')
						   ->where('m_subagent.subagent_email',$data['email'])
						   ->where('m_subagent.token',$data['token'])
						   ->get();
		$up_data = $query->row_array();
		if(!empty($up_data)){
		  $updated_data=array('subagent_password'=>md5($new_password));
		  $this->db->where('subagent_id',$up_data['subagent_id']);
		  $this->db->update('m_subagent',$updated_data);
		  return $new_password;
		  }else{
			return null;  
		  }
	}
	 function generate_token($length = 10, $complex=3) 
	{
		$min = "abcdefghijklmnopqrstuvwxyz";
		$num = "0123456789";
		$maj = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
		$chars = $min;
		if ($complex >= 2) { $chars .= $num; }
		if ($complex >= 4) { $chars .= $maj; }
		if ($complex >= 4) { $chars .= $min; }
		$token = substr( str_shuffle( $chars ), 0, $length );
		return $token;
	}
	
	function resetpassword($data) {
		  $this->db->select('m_subagent.subagent_id');
		  $this->db->from('m_subagent');
		  $this->db->where('m_subagent.subagent_email =',$data['email']); 
		  $query 	= $this->db->get();
		  $result  = $query->row_array();
		  $token = $this->generate_token();
		  if(!empty($result)){
		  $updated_data=array('token'=>$token);
		  $this->db->where('subagent_id',$result['subagent_id']);
		  $this->db->update('m_subagent',$updated_data);
		  return $token;
		  }else{
			return null;  
		  }
    }
	
	function getAllCountry() {
        $query = "SELECT iso,id,nicename FROM m_country";
        $result = $this->db->query($query);
        return $result->result();
    }
	function getstates($country) {
		$this->db->select('id,name');
        $this->db->from('m_state');
		$this->db->where('country_id = '.$country);
        $query=$this->db->get();
        return $query->result();
    }
	function getcities($state) {
		$this->db->select('id,name');
        $this->db->from('m_city');
		$this->db->where('state_id = '.$state);
        $query=$this->db->get();
        return $query->result();
    }
	function getAllPhoneCodes() {
        $query = "SELECT code FROM m_phone_codes";
        $result = $this->db->query($query);
        return $result->result();
    }
    function getBookingDtails($agentId){
        $this->db->select('*');
        $this->db->from('m_subagent_order');
        $this->db->join('m_hotel_cancellation', 'm_hotel_cancellation.booking_detail_id = m_subagent_order.booking_detail_id');
        $this->db->order_by('book_date','desc');
        $this->db->where('services = ' . "'hotels'");
        $this->db->where('subagent_id = ' .$agentId);
        $query=$this->db->get();
        return $query->result();
    }  
	 function getCountUnread($agentId){
		$this->db->select('branch_id');
		$this->db->where('subagent_id = ' .$agentId);
		$query 	= $this->db->get('m_subagent');
		$result =  $query->row_array();
		$this->db->select('*');
		$this->db->from('m_notice');
		$this->db->where('FIND_IN_SET('.$result['branch_id'].',branch_id) !=', 0);
		$this->db->order_by('notice_id','desc');
		$query=$this->db->get();
		$result = $query->result();
		$i = 0;
		foreach($result as $res){
			if(!empty($res->read_status)){
				$id_array = explode(",",$res->read_status);
				if(!in_array($agentId, $id_array)){
					$i++;
				}
			}else{
				$i++;
			}	
		}
		return $i;
    } 
	function getNotifications($agentId,$limit){
		$this->db->select('branch_id');
		$this->db->where('subagent_id = ' .$agentId);
		$query 	= $this->db->get('m_subagent');
		$result =  $query->row_array();
		$this->db->select('*');
		$this->db->from('m_notice');
		$this->db->where('FIND_IN_SET('.$result['branch_id'].',branch_id) !=', 0);
		$this->db->order_by('notice_id','desc');
		if($limit ==1){
			$this->db->limit(5, 0);
		}
		$query=$this->db->get();
		return $query->result();
		  
    }
	function getdetails_agent($agentId){
        $this->db->select('*');
        $this->db->from('m_subagent');
        $this->db->where('subagent_id = ' .$agentId);
        $query=$this->db->get();
        return $query->row();
    }
	function getnotification_info($id,$agentId){
		$this->db->select('*');
		$this->db->where('notice_id = ' .$id);
		$query 	= $this->db->get('m_notice');
		$result = $query->row_array();
		if(!empty($result['read_status'])){
			$id_array = explode(",",$result['read_status']);
			if(!in_array($agentId, $id_array)){
				$updated_ids = $result['read_status'].','.$agentId;
				$data = array('read_status' =>$updated_ids);
				$this->db->where('notice_id', $id);
				$this->db->update('m_notice', $data);
			}
		}else{
			$data = array('read_status' =>$agentId);
			$this->db->where('notice_id', $id);
			$this->db->update('m_notice', $data);
		}
		
		return $result;
    }
	function get_old_password($id){
		$this->db->select('subagent_password');
		$this->db->where('subagent_id = ' .$id);
		$query 	= $this->db->get('m_subagent');
		return $query->row_array();  
    }
	function update_password($id,$data){
		$data = array('subagent_password' => md5($data['txtNewPwd']));
        $this->db->where('subagent_id', $id);
		$this->db->update('m_subagent', $data);
		return 1;
    }
    function getBookingDetails($bookingId){
        $this->db->select('*');
        $this->db->from('m_subagent_order');
        $this->db->where('booking_detail_id = '.$bookingId);
        $query = $this->db->get();
        return $query->row();
    }
    function getCancelInfo($bookingId){
        $this->db->select('*');
        $this->db->from('m_hotel_cancellation');
        $this->db->where('booking_detail_id = '.$bookingId);
        $query = $this->db->get();
        return $query->row();
    } 
	function get_phone($id){
        $this->db->select('sub_mobile');
        $this->db->from('m_subagent');
        $this->db->where('subagent_id = '.$id);
        $query = $this->db->get();
        return $query->row();
    }
    function getPassengerInfo($bookId) {
        $this->db->select('*');
        $this->db->from('m_passenger_details');
        $this->db->where('booking_ref_id = "' .$bookId.'"');
        $query=$this->db->get();
        return $query->result();
    }
    function updateBookingDetails($id) {
        $this->db->set('ticket_status', 'Cancelled');
        $this->db->set('booking_status', 'cancelled');
        $this->db->where('booking_detail_id', $id);
        $this->db->update('m_subagent_order');
    }
    function getHotelCity($id) {
        $this->db->select('*');
        $this->db->from('m_hotel_cities');
        $this->db->where('city_code', $id);
        $query=$this->db->get();
        return $query->row();
    }
    function updateBookingAmount($outstandingAmount, $agentId) {
        $this->db->set('outstanding_balance', $outstandingAmount);
        $this->db->where('subagent_id', $agentId);
        $this->db->update('m_suba_finance');
    }
    public function resetSession($agentId) {
        $this->db->select('*');
        $this->db->from('m_subagent');
        $this->db->join('m_suba_finance', 'm_suba_finance.subagent_id = m_subagent.subagent_id');
        $this->db->where('m_suba_finance.subagent_id = ' .$agentId);
        $this->db->where('m_subagent.subagent_id = ' .$agentId);
        $this->db->limit(1);
        $query1 = $this->db->get();

        if($query1 -> num_rows() == 1)
        {
            return $query1->result();
        }
        else
        {
            return FALSE;
        }
    }
    function getcityvalid($city){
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
    
    function getOrder($agent, $id) {
        $this->db->select('supplier_id');
        $this->db->from('m_subagent_order');
        $this->db->where('subagent_id = ' .$agent);
        $this->db->where('booking_detail_id = ' .$id);
        $this->db->limit(1);
        $query = $this->db->get();
        if($query -> num_rows() == 1)
        {
            return $query->rowupdateBookingAmount();
        }
        else
        {
            return FALSE;
        }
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
    function getDeliveryItems($product) {
        $this->db->select('*');
        $this->db->from('m_delivery_charges');
        $this->db->where('product = "'.$product.'"');
        $this->db->order_by('update_date','desc');
        $this->db->limit(1);
        $query=$this->db->get();
        return $query->result();
    }
    function getSearchItems($id) {
        $this->db->select('*');
        $this->db->from('m_search_result');
        $this->db->where('HotelId = "' .$id.'"');
        $query=$this->db->get();
        return $query->row();
    }
	public function get_airport_list($search)
    {
        $where = "(airport_code LIKE '".$search."%')";
        $this->db->select('*');
        $this->db->from('airport_list');            
        $this->db->where($where);
        $this->db->order_by('airport_city');                    
        $query = $this->db->get();
        
        if($query->num_rows() =='') {
           $where2 = "(airport_city  LIKE '".$search."%')";
           $this->db->select('*');
           $this->db->from('airport_list');
           $this->db->where($where2);
           $this->db->order_by('airport_city');
           $query2 = $this->db->get();
           if($query2->num_rows() =='') {
               $where3 = "(airport_city  LIKE '%".$search."%')";
               $this->db->select('*');
               $this->db->from('airport_list');
               $this->db->where($where3);
               $this->db->order_by('airport_city');
               $query3 = $this->db->get();
               if($query3->num_rows() =='') {
                   return '';
               } else{
                   return $query3->result_array();
               }
           } else {
               return $query2->result_array();
           }
        } else {
            return $query->result_array();
        }
    }
    
}
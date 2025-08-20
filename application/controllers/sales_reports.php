<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
require 'vendor/autoload.php';


class Sales_reports extends CI_Controller 

{

		public $from;
		public $head;
		public $mailConfig;
        var $per_page=10;
        var $agent_type_array;
          var $extarray;
          var $admin_login;
          
          var $title;

	public function __construct()

	{

		parent::__construct();

       

        $this->load->model('common_model');

        $this->load->library('form_validation');

		$this->load->model('admin_model');

        $this->load->helper('pagination_helper');

        $this->load->helper('file_helper');

		$this->load->helper('url');
        $this->load->helper('array');
        $language = $this->session->userdata('site_lang') ?? 'english';

        $this->lang->load('sidemenu', $language);

        $this->lang->load('common', $language);

        $this->lang->load('activity', $language);

        $this->extarray = array("jpg","JPG","JPEG","jpeg","gif","GIF","png","PNG","pdf","PDF","xls","XLS");
        $this->agent_type_array=agent_type();
        if(!$this->session->userdata('mazaya_in'))
        {
        redirect('madmin/index','refresh');
        }
    
        $this->admin_login=$this->session->userdata('mazaya_in');
        $this->title="Sales Report";

    }



    function index(){ 

        $admin=$this->admin_login;
        $datas['title']=$this->title;
        $datas['agent_type_array']=$this->agent_type_array;
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $datas['adm']=$admin;
         $datas['booking_status_array']=booking_status();
          $datas['payment_mode']=payment_mode_array();
           foreach ($datas['payment_mode'] as $method):
            if (isset($method['sub_types'])):
                $sub_types=$method['sub_types'];
            endif;
        endforeach;
        $datas['sub_types']=$sub_types;
        $month=date('m');
        $year=date('Y');
        if(!empty($this->language)){
       
		    $datas['language_active'] = $this->language;
		}else{
		     $datas['language_active']='english';
		}
        $datas['login_name']=$admin['admin_type'];
       if($admin['admin_type']=='admin'){
            $condi=array(
                'MONTH(booking_date)' => $month,
                    'YEAR(booking_date)' => $year,
                'booking_status'=>'2'
                ); 
                 $condi_p=array(
                'MONTH(booking_date)' => $month,
                    'YEAR(booking_date)' => $year,
                'booking_status'=>'1'
                ); 
               
            }
            else{
                $done_by= get_main_agent_id();
                $condi = array(
                    'MONTH(booking_date)' => $month,
                    'YEAR(booking_date)' => $year,
                    'booking_status' => '2',
                    'agent_id' => $done_by
                );
                 $condi_p = array(
                    'MONTH(booking_date)' => $month,
                    'YEAR(booking_date)' => $year,
                    'booking_status' => '1',
                    'agent_id' => $done_by
                );
            }
       
        $select=array(
	       'booking_id',
		'booking_date',
		'activity_id',
        'bk_coupon_id','bk_price','bk_discount',
		'agent_id');
		$bookList=$this->common_model->get_all_by_order('activity_booking',$select, $condi,'booking_id','DESC');
		$bookList_pending=$this->common_model->get_all_by_order('activity_booking',array('booking_id'), $condi_p,'booking_id','DESC');
	  /*----------------------Total Sales and Discount amount of confirmed booking----------------------*/
        	$total_sales=0;
        	$total_pending=0;
		$total_sale_amount=0;
		$total_discount_amount;
		$total_discount_amount;
		if(!empty($bookList)){
		    foreach($bookList as $b){
		        $coupon_condi=array('coupon_id'=>$b->bk_coupon_id);
		        $coupon_select=array('discount_type','discount_value');
		        $coupon_row=get_row_by_id('coupons', $coupon_condi, $coupon_select);
		        if(!empty($coupon_row)){
		            if($coupon_row->discount_type =='2'){
		                $coupon_amount=sprintf('%0.2f',($item->bk_discount *$coupon_row->discount_value)) / 100;
		            }
		            else{
		                 $coupon_amount=$coupon_row->coupon_value;
		            }
		        }
		       	$total_sale_amount=	$total_sale_amount+$b->bk_price;
		       	$total_discount_amount=$total_discount_amount + $b->bk_discount;
		       	$total_coupont_amount=$coupon_amount + $total_coupont_amount;
		        $total_sales++;  
		    }
		}  
        $total_rows=count($bookList);
        $datas['links']=get_pagination(base_url(). "ma_activity/ajax_bookings/", $total_rows, $this->per_page, 3);
        $get_pagination_result=$this->common_model->pagination_get_all('activity_booking', $select, $condi, $this->per_page, $page,'booking_id','DESC');
        $datas['total_net_sales']=	$total_sale_amount;
        $datas['total_sales']=$total_sales;
        $datas['total_pending']=count($bookList_pending);
         $datas['grand_total_discount']=$total_coupont_amount + $total_discount_amount;
        $datas['bookings']=$get_pagination_result;
        $this->load->view('layout/header_view',$datas);
        $this->load->view('sales_reports/reports',$datas);
        $this->load->view('layout/footer_view');

    }
    
    function get_booking_report($booking_status="", $month, $year){
          $admin=$this->admin_login;
         if($admin['admin_type']=='admin'){
            $condi=array(
                'MONTH(booking_date)' => $month,
                    'YEAR(booking_date)' => $year,
                'booking_status'=>$booking_status
                ); 
               
            }
            else{
                $done_by= get_main_agent_id();
                $condi = array(
                    'MONTH(booking_date)' => $month,
                    'YEAR(booking_date)' => $year,
                    'booking_status' => '2',
                    'agent_id' => $done_by
                );
            }
       
        $select=array(
	       'booking_id',
		'booking_date',
		'activity_id',
        'bk_coupon_id','bk_price','bk_discount',
		'agent_id');
		$bookList=$this->common_model->get_all_by_order('activity_booking',$select, $condi,'booking_id','DESC');
		return $bookingList;
    }





    function ajax_list(){

        $admin=$this->admin_login;
        $datas['title']=$this->title;
        $datas['agent_type_array']=$this->agent_type_array;
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $datas['adm']=$admin;
         $datas['booking_status_array']=booking_status();
          $datas['payment_mode']=payment_mode_array();
           foreach ($datas['payment_mode'] as $method):
            if (isset($method['sub_types'])):
                $sub_types=$method['sub_types'];
            endif;
        endforeach;
        $datas['sub_types']=$sub_types;
        if(!empty($this->language)){
       
		    $datas['language_active'] = $this->language;
		}else{
		     $datas['language_active']='english';
		}
        $datas['login_name']=$admin['admin_type'];
         if($admin['admin_type']=='admin'){
            $condi=array(
                'MONTH(booking_date)' => $month,
                    'YEAR(booking_date)' => $year,
                'booking_status'=>'2'
                ); 
                 $condi_p=array(
                'MONTH(booking_date)' => $month,
                    'YEAR(booking_date)' => $year,
                'booking_status'=>'1'
                ); 
               
            }
            else{
                $done_by= get_main_agent_id();
                $condi = array(
                    'MONTH(booking_date)' => $month,
                    'YEAR(booking_date)' => $year,
                    'booking_status' => '2',
                    'agent_id' => $done_by
                );
                 $condi_p = array(
                    'MONTH(booking_date)' => $month,
                    'YEAR(booking_date)' => $year,
                    'booking_status' => '1',
                    'agent_id' => $done_by
                );
            }
       
        $select=array(
	       'booking_id',
		'booking_date',
		'activity_id',
        'bk_coupon_id','bk_price','bk_discount',
		'agent_id');
		$bookList=$this->common_model->get_all_by_order('activity_booking',$select, $condi,'booking_id','DESC');
		$bookList_pending=$this->common_model->get_all_by_order('activity_booking',array('booking_id'), $condi_p,'booking_id','DESC');
	  /*----------------------Total Sales and Discount amount of confirmed booking----------------------*/
        	$total_sales=0;
        	$total_pending=0;
		$total_sale_amount=0;
		$total_discount_amount;
		$total_discount_amount;
		if(!empty($bookList)){
		    foreach($bookList as $b){
		        $coupon_condi=array('coupon_id'=>$b->bk_coupon_id);
		        $coupon_select=array('discount_type','discount_value');
		        $coupon_row=get_row_by_id('coupons', $coupon_condi, $coupon_select);
		        if(!empty($coupon_row)){
		            if($coupon_row->discount_type =='2'){
		                $coupon_amount=sprintf('%0.2f',($item->bk_discount *$coupon_row->discount_value)) / 100;
		            }
		            else{
		                 $coupon_amount=$coupon_row->coupon_value;
		            }
		        }
		       	$total_sale_amount=	$total_sale_amount+$b->bk_price;
		       	$total_discount_amount=$total_discount_amount + $b->bk_discount;
		       	$total_coupont_amount=$coupon_amount + $total_coupont_amount;
		        $total_sales++;  
		    }
		}  
        $total_rows=count($bookList);
        $datas['links']=get_pagination(base_url(). "ma_activity/ajax_bookings/", $total_rows, $this->per_page, 3);
        $get_pagination_result=$this->common_model->pagination_get_all('activity_booking', $select, $condi, $this->per_page, $page,'booking_id','DESC');
        $datas['total_net_sales']=	$total_sale_amount;
        $datas['total_sales']=$total_sales;
        $datas['total_pending']=count($bookList_pending);
         $datas['grand_total_discount']=$total_coupont_amount + $total_discount_amount;
        $datas['bookings']=$get_pagination_result;
        $this->load->view('sales_reports/ajax_list',$datas);

    }

    

    

    function search(){
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $admin=$this->admin_login;
        $month_year=$this->input->post('month_year'); 
        $payment_status=$this->input->post('payment_status');
        $agent_id=get_main_agent_id();
        if($payment_status==""){
             $payment_status=$this->session->userdata("bStatus");
             if(empty($payment_status)){
                 $payment_status='2';
             }
        }
        else{
             $this->session->set_userdata("bStatus",$payment_status);
        }
        if(!empty($month_year)){
           $exploeded_m_y=explode('-',$month_year);
           $month=$exploeded_m_y[0];
           $year=$exploeded_m_y[1];
           $monthName  = date('F', mktime(0, 0, 0, $month, 10));
           $current_m_y=$monthName.'-'.$year;
        }
        else{
           $month=date('m');
           $year=date('Y');
           $current_m_y= date('F').'-'.date('Y');

        }
        
        $this->session->set_userdata("month",$month);
        $this->session->set_userdata("year",$year);
        
        $bookingList=$this->get_booking_report($payment_status,$month, $year);
       $total_sales=0;
       $total_admin_markup=0;
       $total_refund_amount=0;
       $total_net_fare=0;
       $select=array(
            'booking_id',
             'booking_date',
             'activity_id',
             'bk_coupon_id','bk_price','bk_discount',
             'agent_id');
       if(!empty($payment_status)){

            if($admin['admin_type']=='admin'){
                $condi=array(
                    'booking_status'=>$payment_status,
                    'MONTH(booking_date)'=>$month,
                    'YEAR(booking_date)'=>$year,
                    
                );
        
            }
            else{
            
            
                $condi=array(
                    'booking_status'=>$payment_status,
                    'MONTH(booking_date)'=>$month,
                    'YEAR(booking_date)'=>$year,
                    'agent_id'=>$agent_id
                    
                );
            }
              
           
       }
       else{ 
        if($admin['admin_type']=='admin'){
        $condi=array(
           
            'MONTH(booking_date)'=>$month,
            'YEAR(booking_date)'=>$year,
           'booking_status'=>2,
        );
    }else{
        $condi=array(
           
            'MONTH(booking_date)'=>$month,
            'YEAR(booking_date)'=>$year,
            'booking_status'=>2,
            'agent_id'=>$agent_id
        );
    }
         
     }
        $total_bookings=$this->common_model->get_all('activity_booking',$select, $condi);
        /*----------------------Total Sales and Discount amount of confirmed booking----------------------*/
        	$total_sales=0;
		$total_sale_amount=0;
		$total_discount_amount;
		$total_discount_amount;
		if(!empty($total_bookings)){
		    foreach($total_bookings as $b){
		        $coupon_condi=array('coupon_id'=>$b->bk_coupon_id);
		        $coupon_select=array('discount_type','discount_value');
		        $coupon_row=get_row_by_id('coupons', $coupon_condi, $coupon_select);
		        if(!empty($coupon_row)){
		            if($coupon_row->discount_type =='2'){
		                $coupon_amount=sprintf('%0.2f',($item->bk_discount *$coupon_row->discount_value)) / 100;
		            }
		            else{
		                 $coupon_amount=$coupon_row->coupon_value;
		            }
		        }
		       	$total_sale_amount=	$total_sale_amount+$b->bk_price;
		       	$total_discount_amount=$total_discount_amount + $b->bk_discount;
		       	$total_coupont_amount=$coupon_amount + $total_coupont_amount;
		        $total_sales++;  
		    }
		}  
	
		
        if(!empty($this->language)){
       
		    $this->data['language_active'] = $this->language;
		}else{
            $this->data['language_active']='english';
		}
        $count=count($total_bookings);
        $this->data['links']=get_pagination(base_url(). "sales_reports/search/", $count, $this->per_page, 3);
        $get_pagination_result=$this->common_model->pagination_get_all('activity_booking', $select, $condi, $this->per_page, $page,'booking_id','DESC');
    //    $this->data['b_status']=$payment_status;
        $this->data['bookings']=$get_pagination_result;
         $this->data['total_net_sales']=	$total_sale_amount;
        $this->data['total_sales']=$total_sales;
         $this->data['grand_total_discount']=$total_coupont_amount + $total_discount_amount;
   
    //       $this->data['total_refund_amount']=$total_refund_amount;
    //       $this->data['total_admin_markup']=$total_admin_markup;
   
         $this->load->view('sales_reports/ajax_list', $this->data);

   }

   public function export_bookings()
    {
          $admin=$this->admin_login;
             $payment_status=$this->session->userdata("bStatus");
            
             $month=$this->session->userdata("month");
             $year=$this->session->userdata("year");
            

        if(empty($month)){
          
    
           $month=date('m');
           $year=date('Y');
           $current_m_y= date('F').'-'.date('Y');

        }
        
      if(!empty($payment_status)){
     
                 if($admin['admin_type']=='admin'){
                    $condi=array(
                        'MONTH(booking_date)' => $month,
                            'YEAR(booking_date)' => $year,
                        'booking_status'=>$payment_status
                        ); 
                       
                    }
                    else{
                        $done_by= get_main_agent_id();
                        $condi = array(
                            'MONTH(booking_date)' => $month,
                            'YEAR(booking_date)' => $year,
                            'booking_status' => $payment_status,
                            'agent_id' => $done_by
                        );
                    }
      }
      else{
            if($admin['admin_type']=='admin'){
                    $condi=array(
                        'MONTH(booking_date)' => $month,
                            'YEAR(booking_date)' => $year,
                             'booking_status'=>2
                       
                        ); 
                       
                    }
                    else{
                        $done_by= get_main_agent_id();
                        $condi = array(
                            'MONTH(booking_date)' => $month,
                            'YEAR(booking_date)' => $year,
                            'booking_status'=>2
                        );
                    }
      }
       
        $select=array(
	       'booking_id',
		'booking_date',
		'activity_id',
        'bk_coupon_id','bk_price','bk_discount',
		'agent_id');
		$bookList=$this->common_model->get_all_by_order('activity_booking',$select, $condi,'booking_id','DESC');
     
       // $total_rows = count($bookList);
        // Create spreadsheet
        
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        // Set header row
        $sheet->setCellValue('A1', 'Sl No');
        $sheet->setCellValue('B1', 'Booking Date');
        $sheet->setCellValue('C1', 'Activity');
        $sheet->setCellValue('D1', 'Price');
        $sheet->setCellValue('E1', 'Discount');
        $sheet->setCellValue('F1', 'Coupons');
        $sheet->setCellValue('G1', 'Total Price');
        // Fill data rows
        $row = 2;
        $count = 1;
        foreach ($bookList as $item) { 
            $condi=array('coupon_id'=>$item->bk_coupon_id);
            $coupon_row=get_row_by_id('coupons',$condi, array('discount_value','discount_type'));
            $coupon_discount_amt=0;
                    if(!empty($coupon_row)){
                    if($coupon_row->discount_type==2){
                        $coupon_discount_amt=sprintf('%0.2f',($item->bk_discount *$coupon_row->discount_value))/100;
                       
                    }
                    else{
                        $coupon_discount_amt=sprintf('%0.2f',($item->bk_discount *$coupon_row->discount_value));
                    }
                    $c=array('activity_id'=>$item->activity_id);
                    $activity_row = get_row_by_id('bv_activities', $c, array('activity_title','price','child_price'));
 
                                                    

                    $activity_title_arr=json_decode($activity_row->activity_title, true);

                    if($language_active=='english'){

                        $title=  $activity_title_arr[0]['english'];
                    }

                    if($language_active=='arabic'){

                        $title= $activity_title_arr[0]['arabic'];

                    }
                }
                $grand_total_price=$item->bk_price+$item->bk_discount + $coupon_discount_amt ;
            $sheet->setCellValue("A$row", $count);
            $sheet->setCellValue("B$row", $item->booking_date);
            $sheet->setCellValue("C$row", $title);
            $sheet->setCellValue("D$row", $item->bk_price);
            $sheet->setCellValue("E$row", $item->bk_discount);
            $sheet->setCellValue("F$row", $coupon_discount_amt);
            $sheet->setCellValue("G$row", $grand_total_price);
            $row++;
            $count++;
        }
        // Set filename
        $filename = 'bookings_' . date('Ymd_His') . '.xlsx';
        // Output headers
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=\"$filename\"");
        header('Cache-Control: max-age=0');
        // Write and output file
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }



}
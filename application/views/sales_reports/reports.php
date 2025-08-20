 <link href="<?= base_url() ?>assets/css/reports.css" rel="stylesheet">
                    <link rel="stylesheet" type="text/css" href="<?=base_url('assets/month_year_picker/css/StyleCalender.css')?>"> 
<div class="ox-dashboard">
    <!-- Main Content -->
    <div class="container">
        <!-- Info Boxes -->
        <div class="row">
            <div class="col-md-12">
                <div class="page-head">
                    <h2><?=$title?></h2>
                   
                </div>
            </div>
        </div>
        <div class="top-filter">
            <!-- Filters Section -->
            <div class="row mb-3">
            <div class="col-lg-2 col-md-2 col-12">
                <label>Month-Year</label>
                <input type="text" id="MonthYear"  style="height: 35px; width:190px" class="form-control" onclick="showCalendarControl('MonthYear');" />
            </div>
            <div class="col-lg-2 col-md-2 col-12">
                <label>Booking Status</label>
               <select  id="bStatus" class="selectbox" >

                          <option value=""><?=$this->lang->line('booking_status'); ?></option>

                          

                          <?php  foreach($booking_status_array as $b_status){ ?>

            						<option value="<?=$b_status['id']?>">

            						<?=$b_status['type']?></option>

            					    <?php } ?>

                        

                          </select>
            </div>
            
            <div class="col-lg-2 col-md-2 col-12">
                         <label> </label><br>
                    <div class="form-group">
                        <button class="btn btn-block btn-outline-dark" type="submit" style="height: 35px; width:120px" onclick="return my_search()"><?php echo $this->lang->line('search'); ?></button>
                            <a href="javascript:;" onclick="location.reload()" class="btn btn-default"><i style="font-size:20px" class="fa">&#xf021;</i> <?php echo $this->lang->line('refresh'); ?></a>
                    </div>
            </div>
          </div>
        </div>
        <!-- Latest Booking Table -->
        <div id="bk">
            
           
                   <div class="box-container">
    <!-- Net Sale Value -->
    <div class="small-box bg-blue">
        <div class="inner">
            <?php if(empty($total_net_sales)){ $total_net_sales='0.0'; } ?>
            <h4><?= number_format($total_net_sales, 2) ?></h4>
            <p>Net Sale Value</p>
        </div>
    </div>

    <!-- Company Profit -->
    <div class="small-box bg-green">
        <div class="inner">
            <?php if(empty($total_sales)){ $total_sales='0'; } ?>
            <h4><?= number_format($total_sales, 0) ?></h4>
            <p>No. Sales</p>
        </div>
    </div>
 <div class="small-box bg-yellow">
        <div class="inner">
            <?php if(empty($total_pending)){ $total_pending='0'; } ?>
            <h4><?= number_format($total_pending, 0) ?></h4>
            <p>Upcoming Sales</p>
        </div>
    </div>
    <!-- Pending Orders -->
    <div class="small-box bg-red">
        <div class="inner">
            <?php if(empty($grand_total_discount)){ $grand_total_discount='0'; } ?>
            <h4><?= number_format($grand_total_discount, 0) ?></h4>
            <p>Discount Amount</p>
        </div>
    </div>

    <!-- Admin Mark-up -->
    <div class="small-box bg-blue">
        <div class="inner">
            <?php if(empty($admin_markup)){ $admin_markup='0.00'; } ?>
            <h4><?= number_format($admin_markup, 2) ?></h4>
            <p>Admin Commission</p>
        </div>
    </div>
</div>
<div class="box-spacing"></div>

          <a href="<?=site_url('sales_reports/export_bookings')?>"><button type="button" class="btn btn-success">
                <i class="bi bi-file-earmark-excel"></i> Export to Excel
                </button></a>   
                <div class="box-spacing"></div>
        <div class="card ox-card">
   <table  class="table table-bordered" >
   <thead>

                                        <tr>

                                            <th>Sl.No.</th>

                                          

                                            <th>Booking Date</th>

                                            <th>Activity</th>

                                            <th>Price</th>

                                            <th>Discount</th>

                                            <th>Coupons</th>


                                            <th>Total Price</th>

                                           


                                        </tr>

                                    </thead>

                                    <tbody>

                                    <?php

                                    $i=0;

                                 

                                    $total_price=0;

                                   

                                    foreach($bookings as $row){ 
                                        $condi=array('coupon_id'=>$row->bk_coupon_id);
                                        $coupon_row=get_row_by_id('coupons',$condi, array('discount_value','discount_type'));
                                        $coupon_discount_amt=0;
                                        if(!empty($coupon_row)){
                                            if($coupon_row->discount_type==2){
                                                $coupon_discount_amt=sprintf('%0.2f',($row->bk_discount *$coupon_row->discount_value))/100;
                                            }
                                            else{
                                                $coupon_discount_amt=sprintf('%0.2f',($row->bk_discount *$coupon_row->discount_value));
                                          }
                                        }
                                      

                                    ?>

                                        <tr>

                                            <td><?php echo $i+1;?></td>

                                           

                                            <td><?php  $date=$row->booking_date; 
                                            $formatted_date = date("d F Y", strtotime($date));
                                            echo $formatted_date;
                                            ?></td>

                                        <td><?php  $condi=array('activity_id'=>$row->activity_id);

                                            $activity_row = get_row_by_id('bv_activities', $condi, array('activity_title','price','child_price'));

                                            

                                            $activity_title_arr=json_decode($activity_row->activity_title, true);

                                           if($language_active=='english'){

                                                 echo $activity_title_arr[0]['english'];

                                                 

                                           }

                                            if($language_active=='arabic'){

                                                echo $activity_title_arr[0]['arabic'];

                                            }

                                                 ?>

                                       

                                     </td>

                                      <td><?=$row->bk_price?>                               </td>

                                       

                                       

                                        <td><?=$row->bk_discount?></td>
                                        <td>   <?=$coupon_discount_amt?>                      </td>
                                        <td><?php $grand_total_price=$row->bk_price+$row->bk_discount + $coupon_discount_amt ;
                                       echo  $grand_total_price;?></td>

                                        <?php  $i++; } ?>	

                                    </tbody>

                                   

                                    

                                </table>
</div>
            <!-- Pagination -->
            <div class="pagination justify-content-center" id="ajax_pg"><?php echo $links; ?></div>
            <!-- <nav aria-label="Page navigation example">
                <ul class="pagination justify-content-center">
                    <li class="page-item">
                        <a class="page-link" href="#" aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>
                    <li class="page-item"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item"><a class="page-link" href="#">4</a></li>
                    <li class="page-item">
                        <a class="page-link" href="#" aria-label="Next">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>
                </ul>
            </nav> -->

        </div>
    </div>
</div>

<script type="text/javascript" language="javascript" src="<?=base_url('assets/month_year_picker/js/CalendarControl.js')?>"></script>
<!-- Bootstrap 5 JS and dependencies -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script>
    $( document ).ready(function() {
        paginate();
        
    });

    function paginate() { 
        $(document).on('click', '#ajax_pg a', function(event) {
          
            event.preventDefault();
            var url = $(this).attr('href'); 
            $.ajax({
                type: 'get',
                url: url,
                dataType:"html",
                success: function(data)
                {
                
                    $("#filter-table").html(data);
                }
            });
        });
    }
   function my_search()
    { 
        datepick=$("#MonthYear").val();
        payment_status=$("#bStatus").val();
       


        $.ajax({

            url: "<?=site_url('sales_reports/search');?>",
            type: "POST",
            data: {'month_year': datepick,'payment_status': payment_status},
            dataType: "html",
            success: function(response){ 
                $("#bk").html(response);


            }
            
        });
    }

function export_excel(booking_list){
    $.ajax({

        url: "<?=site_url('sales_reports/export_bookings');?>",
        type: "POST",
        data: {'booking_list': booking_list},
        dataType: "html",
        success: function(response){ 
            $("#bk").html(response);


        }

    });
}

// function filters()
// {
    
// 		var siteUrl="<?= site_url() ?>";
// 		var bStatus	= $.trim($('#bStatus').val());
// 	$.ajax({
// 			type: 'POST',
// 			url: siteUrl + 'ma_activity/filterActivity',
// 			dataType: "html",
// 			data: {					
// 					bStatus: bStatus
// 			      },
// 			success: function (response) {
// 				if ( response ) {
// 					alert(response);
// 				$("#filter-table").html(response);
          
// 				}
// 			}
// 		});
        
// 	}
</script>	
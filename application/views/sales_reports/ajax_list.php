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
            <p>No.Sales</p>
        </div>
    </div>
    <div class="small-box bg-yellow">
        <div class="inner">
            <?php if(empty($total_pending)){ $total_pending='0'; } ?>
            <h4><?= number_format($total_pending, 0) ?></h4>
            <p>No. of Pending Sales</p>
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
 <a href="<?=site_url('sales_reports/export_bookings')?>"><button type="button" class="btn btn-success">
                <i class="bi bi-file-earmark-excel"></i> Export to Excel
                </button></a>   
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
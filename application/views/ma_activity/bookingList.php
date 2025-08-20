<link href="<?=base_url('assets/css/pagination.css')?>" rel="stylesheet">
<div class="ox-dashboard">
<div class="container">
<main class="col-12">

          <div class="page-body">
  <div class="container">
              <div class="page-head">
        <h2 class="float-start">List Activities Bookings</h2>
                 
       
              </div>
              <?php if($this->session->flashdata('success_msg')){ ?>
				<div class="alert alert-success alert-dismissible show" role="alert">
					<?php echo $this->session->flashdata('success_msg');?>
					<button type="button" class="close" data-dismiss="alert" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<?php } ?>
				<?php if($this->session->flashdata('warning_msg')){ ?>
				<div class="alert alert-warning alert-dismissible show" role="alert">
					<?php echo $this->session->flashdata('warning_msg');?>
					<button type="button" class="close" data-dismiss="alert" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<?php } ?>
				<?php if($this->session->flashdata('error_msg')){ ?>
				<div class="alert alert-danger alert-dismissible show" role="alert">
					<?php echo $this->session->flashdata('error_msg');?>
					<button type="button" class="close" data-dismiss="alert" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<?php } ?>
                <div class="top-filter mb-3">
                <div class="row">
                  <div class="col-lg-2 col-md-2 col-12">
                    <label>Booking Ref ID</label>
                      <input type="text" name="bref" class="form-control" placeholder="Booking Ref Id" id="bref">
					</div>
					 <div class="col-lg-2 col-md-2 col-12">
                         <label>From</label>
                         <input type="text" name="fdate" class="form-control datepicker" id="datepick"  placeholder="From" >
					</div>
					 <div class="col-lg-2 col-md-2 col-12">
                         <label>To</label>
                         <input type="text" name="tdate" class="form-control datepicker" placeholder="To" id="datepick1">			
					</div>
					 <div class="col-lg-2 col-md-2 col-12">
                         <label>Booking Status</label>
                          <select  id="bStatus" class="selectbox" >
                          <option value=""><?php echo $this->lang->line('booking_status'); ?></option>     
                          	<option value="0">All</option>
                          <?php  foreach($booking_status_array as $b_status){ ?>
            						<option value="<?=$b_status['id']?>">
            						<?=$b_status['type']?></option>
            					    <?php } ?>                        
                          </select>
					</div>
                    <div class="col-lg-2 col-md-2 col-12">
                         <label> </label><br>
                                <div class="form-group">
                                    <button class="btn btn-block btn-outline-dark" type="submit" onclick="return myfunction4()">Search</button>
                                </div>
                              </div>
                    <div class="col-md-2 col-12">
                                <label> </label><br>
                                <div class="form-group">
                             <a href="javascript:;" onclick="location.reload()" class="btn btn-default"><i style="font-size:20px" class="fa">&#xf021;</i> Refresh</a>
                              </div>
                              </div>
                              </div>
                              </div>

              <div class="page-content">
                <div class="card ox-card">
              <div id="activity_bk" class="table-responsive  ">						
              <table  class="table table-striped table-bordered" >
                                    <thead>
                                        <tr>
                                            <th>Sl.No.</th>
                                            <th>Booking Reference Id</th>
                                            <th>Booking Date</th>
                                            <th>Activity</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Participants Name</th>
                                          
                                            <th>Child Name</th>
                                            <th>Total Price</th>
                                            <th>Booking Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $i=0;
                                    $participants_count=0;
                                    $total_price=0;
                                    $adult_price=0;
                                    $child_price=0;
                                    foreach($bookList as $row){ 
                                    ?>
                                        <tr>
                                            <td><?php echo $i+1;?></td>
                                            <td><a href="<?=base_url('ma_activity/booking_detail/'.$row->booking_id)?>"><?=$row->Reservation_id?></a></td>
                                            <td><?=$row->booking_date?></td>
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
                                      <td> <?php  $participants_arr=json_decode($row->participant_details, true); 
                                     
                                        if(!empty($participants_arr)){
                                            echo $participants_arr['mobile_number'][0];
                                            }?></td $participants_arr>
                                        <td> <?php 
                                        if(!empty($participants_arr)){
                                           echo  $participants_arr['email'][0];
                                            }
                                            ?></td>
                                     <td>
                                         <table>
                                             <tr>
                                                 <td>Name</td> 
                                                 </tr>
                                                  <?php 
                                       
                                        if(!empty($participants_arr)){
                                            $count_parti=count($participants_arr['first_name']);
                                            $adult_price=$activity_row->price * $count_parti;
                                       
                                          for($p=0; $p< $count_parti; $p++){?>
                                             <tr>
                                               
                                        <td><?=$participants_arr['first_name'][$p].",".$participants_arr['last_name'][$p];?></td>
                                       
                                        <?php } ?>  
                                             </tr>
                                           <?php  }else{ echo '<tr><td colspan="3">There is not participants Data found!</td> </tr>'; }?>
                                         </table>
                                     </td>
                                       
                                       
                                        <td>
                                            <?php 
                                            if(!empty($participants_arr['childfirst_name'])){
                                                $count_child=count($participants_arr['childfirst_name']);
                                                $child_price=$activity_row->child_price * $count_child;
                                                for($c=0; $c< $count_parti; $c++){
                                                    echo $participants_arr['childfirst_name'][$c].",  ".$participants_arr['childlast_name'][$c];
                                                  }
                                            }else{ echo "There is no Child  Data found!"; }?>
                                        
                                        <?php  $total_price=  $adult_price + $child_price; ?></td>
                                        <td><?=$total_price;?></td>
                                        <td>
                                            <?php $booking_status=$row->booking_status; 
                                          
                                           foreach($booking_status_array as $b_status){ 
                                               if($booking_status == $b_status['id']){ 
                                                   echo $b_status['type'];
                                                   
                                               }
                                           }?>
                                            </td>
                                           
                                        <td>  <?php if($booking_status ==1){?>
                                        
                                        <div class="dropdown">
    										<button class="btn btn-green dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
    										  Actions
    										</button>
										<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
										  <li><p>
										      
										      <a href="<?php echo site_url('ma_activity/actions_update')."/".$row->booking_id."/accept";?>" class="btn btn-green">Accept</a></p>
										      </li>
									<?php if($booking_status !=3){?>	<li>
											<a type="button" class="btn btn-green" data-toggle="modal" data-target="#myModal" data-bookid="<?= htmlspecialchars($row->booking_id); ?>">

Cancel
</a>	<?php }?>			
																		</li>
										</ul>
									  </div>
									  <?php }
									  else{ ?>
									   <a  class="btn btn-white"><?php
									   if($booking_status=='2'){
									       echo 'Confirmed';
									   }
									    if($booking_status=='3'){
									       echo 'Cancelled';
									   }
									   ?></a>
									  <?php }?>
									  </td>
                                        <?php  $i++; } ?>	
                                    </tbody>
                                   
                                    
                                </table><div id="ajax_pg">
                                <?php echo $links; ?></div>
                    </div>
                 </div>                              
                </div>              
              </div>
              </div>
      </main>
    </div>
    </div>
     <!------------------------------ The Modal--------------------------- -->
   <div class="modal" id="myModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Cancel Confirmation</h4>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <form id="cancelForm">
                    <div class="mb-3">
                        <label for="refund_amount" class="form-label">Refund Amount</label>
                        <input type="text" name="refund_amount" class="form-control m-input" id="refund_amount">
                    </div>
                    <div class="mb-3">
                        <label for="cancel_reason" class="form-label">Cancel Reason</label>
                        <input type="text" name="cancel_reason" class="form-control m-input" id="cancel_reason">
                    </div>
                    <div class="mb-3">
                        <div class="form-label">Select Payment Mode</div>
                        <select name="payment_mod" class="form-select" id="payment_mod" onchange="get_sub_options(this.value)">
                            <option value="">-Select-</option>
                            <?php foreach($payment_mode as $mod){ ?>
                            <option value="<?=$mod['id']?>"><?=$mod['type']?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div id="display_options">
                        <div class="mb-3">
                            <div class="form-label">Pay Type</div>
                            <select name="pay_type" class="form-select" id="pay_type">
                                <option value="">-Select-</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer">
                 <input type="hidden" name="modalInputId" id="bookingId">
                <button type="button" class="btn btn-primary" onclick="modal_submission()" id="submitBtn">Submit</button>
            </div>
        </div>
    </div>
</div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script type="text/javascript">
 document.addEventListener("DOMContentLoaded", function () {
    document.body.addEventListener("click", function (event) { 
        let target = event.target.closest('a[data-target="#myModal"], a[data-bs-target="#myModal"]');
        if (target) {
            event.preventDefault(); 
            
           
            let bookingId = target.getAttribute("data-bookid");
            let inputField = document.querySelector("#myModal input#bookingId");
            if (inputField) {
                inputField.value = bookingId; 
            }
        }
    });
});

function modal_submission() {
    var booking_id = $("#bookingId").val(); 
    var refund_amount = $("#refund_amount").val();
    var cancel_reason = $("#cancel_reason").val();
    var payment_mod = $("#payment_mod").val();
    var pay_type = $("#pay_type").val();

    if (refund_amount == "") {
        alert("Enter Refund Amount");
        return;
    } else if (cancel_reason == "") {
        alert("Enter Cancel Reason");
        return;
    } else if (payment_mod == "") {
        alert("Enter Payment Mode");
        return;
    } else if (pay_type == "") {
        alert("Enter Pay Type");
        return;
    }

    $.ajax({
        type: 'post',
        url: '<?=base_url()?>ma_activity/add_cancel_details/',
        dataType: "json",
        data: { 
            'booking_id': booking_id, 
            'payment_mod': payment_mod, 
            'pay_type': pay_type, 
            'cancel_reason': cancel_reason, 
            'refund_amount': refund_amount 
        },
        success: function(data) {
            if (data.status === "success") {
                $('#myModal').modal({ show: false, backdrop: false });
            
                $("#messageDiv_" + booking_id)
                    .removeClass("d-none alert-danger")
                    .addClass("alert-success")
                    .html("Successfully Cancelled")
                    .fadeIn();

               setTimeout(function() {
                    window.location.href = "<?=base_url()?>ma_activity/bookings";
                }, 2000); 
            } else {
                alert("Cancellation failed!");
            }
        },
        error: function() {
            alert("Error processing request. Please try again.");
        }
    });
}
    function myfunction4()
    {
        var bref=$("#bref").val();
     
		booking_status=$("#bStatus").val();
        fdate=$("#datepick").val();
        tdate=$("#datepick1").val();
       


        $.ajax({

            url: "<?php echo site_url('ma_activity/search_booking');?>",
            type: "POST",
            data: {'ref': bref,'bstatus': booking_status,'from': fdate,'to': tdate},
            dataType: "html",
            success: function(response){ 
                $("#activity_bk").html(response);


            }
            
        });
    }
 function get_sub_options(id){
          $.ajax({
                type: 'post',
                url: '<?=base_url()?>holiday_package/get_options/',
                dataType:"html",
                data: {'type': id},
                success: function(data)
                {
                    $("#display_options").html('');
                    //alert('hello');
                    $("#display_options").html(data);
                }
            });
        }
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

                    $("#activity_bk").html('');
                    //alert('hello');
                    $("#activity_bk").html(data);
                }
            });
        });
    }


</script>
       
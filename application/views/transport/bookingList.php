 <link href="<?=base_url('assets/css/pagination.css')?>" rel="stylesheet">
 
<main class="col-10 ">
          <div class="page-body">
   <div class="top-filter">
                <div class="row">
                  <div class="col-lg-3 col-md-3 col-12">
                    <label><?=$this->lang->line('booking_ref_id'); ?></label>
                      <input type="text" name="bref" class="form-control" placeholder="<?=$this->lang->line('booking_ref_id'); ?>" id="bref">
					</div>
                    
                   
					 <div class="col-lg-3 col-md-3 col-12">
                         <label><?=$this->lang->line('from'); ?></label>
                         <input type="text" name="fdate" class="form-control datepicker" id="datepick"  placeholder="<?=$this->lang->line('from'); ?>" >

					</div>
					 <div class="col-lg-3 col-md-3 col-12">
                         <label><?=$this->lang->line('to'); ?></label>
                         <input type="text" name="tdate" class="form-control datepicker" placeholder="<?=$this->lang->line('to'); ?>" id="datepick1">
							

					</div>
                    <div class="col-lg-2 col-md-2 col-12">
                         <label> </label><br>
                                <div class="form-group">
                                    <button class="btn btn-block btn-outline-dark" type="submit" style="height: 35px; width:120px" onclick="return myfunction4()"><?=$this->lang->line('search'); ?></button>
                                    <a href="javascript:;" onclick="location.reload()" class="btn btn-default"><i style="font-size:20px" class="fa">&#xf021;</i> <?=$this->lang->line('refresh'); ?></a>
                                </div>
                              </div>
                            
              <div class="page-head">
        <h2 class="float-start"><?=$this->lang->line('bookings'); ?></h2>
              
       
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
				
             
              <div class="page-content"><div id="hbk">
											
												<table class="table table-bordered table-striped">
													<thead>
														<tr>
															<th><?=$this->lang->line('sl_no'); ?></th>
															<th><?=$this->lang->line('booking_ref_id'); ?></th>
															<th><?=$this->lang->line('booking_date'); ?></th>
														
															<th><?=$this->lang->line('vehicle_name'); ?></th>
															<th><?=$this->lang->line('passenger_details'); ?> </th>
														
															<!--<th>Email</th>-->
															<th><?=$this->lang->line('contact_name'); ?> </th>
														
															<th><?=$this->lang->line('total_fare'); ?></th>
														
															<th><?=$this->lang->line('booking_status'); ?></th>
																<th><?=$this->lang->line('actions'); ?></th>
															
														</tr>
													</thead>
												<?php 
													$i=1;
													$total_price=0;
													$adult_price=0;
													$child_price=0;
													foreach($bookList as $row){ 
													  $participants_arr=json_decode($row->participant_details, true);
													?>
													<tr>
															<td><?=$i?></td>
															<td><a href="<?=base_url('transport/booking_detail/'.$row->booking_id)?>"><?=$row->Reservation_id?></a></td>
																<td><?=$row->booking_date?></td>
														
																<td><?php 	
																$vehicle_id=$row->vehicle_id;
															$v_row=get_row_by_id('vehicles', array('vehicle_id'=>$vehicle_id), array('vehicle_name','vehicle_normal_price'));
											
															$vehicle_name_arr=json_decode($v_row->vehicle_name,true);
														
															  if($language_active=='english'){
															      echo $vehicle_name_arr['english'];
															  }
															    if($language_active=='arabic'){
															        echo $vehicle_name_arr['arabic'];
															  }
															?></td>
															
															  <?php  
															
															 if(!empty($participants_arr)){
                                                                $count_parti=count($participants_arr['first_name']);
															  
    														    for($p=0; $p< $count_parti; $p++){?>
                                                                      <td><?php    echo $participants_arr['first_name'][$p].",".$participants_arr['last_name'][$p];?>
                                                                      <td><?php echo $participants_arr['mobile_number'][$p];?></td> 
                                                                        <!--<td><?php echo $participants_arr['email'][$p];?></td> -->
                                                             <?php   }  
                                        
                                                            }else{ echo "There is not participants Data found!"; }?></td>
													
                                            <td><?php echo $v_row->vehicle_normal_price; ?></td>
                                            <td>
                                            <?php $booking_status=$row->booking_status; 
                                            
                                           foreach($booking_status_array as $b_status){ 
                                               if($booking_status == $b_status['id']){ echo $b_status['type'];}
                                           }?>
                                            </td>
                                        <td> <div class="dropdown">
    										<button class="btn btn-green dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
    										  Actions
    										</button>
										<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
										  <li><p>
										      
										      <a href="<?=site_url('transport/actions_update')."/".$row->booking_id."/accept";?>" class="btn btn-green">Accept</a></p>
										      </li>
										<li>
														<a type="button" class="btn btn-green" data-toggle="modal" data-target="#myModal" data-bookid="<?= htmlspecialchars($row->booking_id); ?>">
    Cancel
</a>				
																		</li>
										</ul>
									  </div></td>
															</tr>
												<?php	$i++; }?>
												</table>
												<div class="bottom-container">
  <div class="pagination" id="ajax_pg"><?php echo $links; ?></div></div>
												</div>

										  </div>
              </div>
      </main>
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
    <script>
   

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
        
    function myfunction4()
    { 
        var bref=$("#bref").val();
        fdate=$("#datepick").val();
        tdate=$("#datepick1").val();

        $.ajax({

            url: "<?php echo site_url('transport/search_booking');?>",
            type: "POST",
            data: {bref: bref,from: fdate,to: tdate},
            dataType: "html",
            success: function(response){ 
                $("#hbk").html(response);


            }
            
        });
    }
    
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
        url: '<?=base_url()?>transport/add_cancel_details/',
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
                
                    $("#hbk").html(data);
                }
            });
        });
    }


</script>
     
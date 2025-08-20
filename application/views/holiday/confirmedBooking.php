<style type="text/css">
  #main_scrl {
    height:100%;
 }
 #scrl_list {
    overflow-x:scroll;
    overflow-y:scroll;
    height:700px;
    width:100%;
    overflow:none;
 }
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<section class="content">
		<div class="row">
			<div class="col-md-12">
				<div class="nav-tabs-custom">
					<ul class="nav nav-tabs">
						<li><a href="<?php echo site_url('holiday_package/holidayBooking');?>">Holiday Bookings</a></li> 
						<li class="active"><a href="<?php echo site_url('holiday_package/confirmedBooking');?>">Confirmed Bookings</a></li> 
						<li><a href="<?php echo site_url('holiday_package/onprocessBooking');?>">Onprocess Bookings</a></li> 
						<li><a href="<?php echo site_url('holiday_package/cancelledBooking');?>">Cancelled Bookings</a></li> 
							
					</ul>
					
					<?php if($this->session->flashdata('success_msg')){?>
						<div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div>
					<?php  } ?>
					
						<div class="box-body">
							<div class="box box-primary">
								<br>
								<!--<a href="<?php echo site_url("flight_management/add_flight");?>"><button type="button" class="btn btn-primary" >Add</button></a>-->
								<div class="pull-right">
									<div class="col-md-2">
										<a href="javascript:;" onclick="location.reload()" class="btn btn-default"><i class="fa fa-refresh" aria-hidden="true">&nbsp;</i> Refresh</a>
									</div>
									<!-- col-2 -->
								</div>
								<!-- pull-right -->
								<div class="clearfix"></div>
								<br>
								<!--<div class="col-md-12">
									<div class="col-md-2">
										<label>Status:</label>
										<select name="status" id="stat" class="form-control" onchange="filters1()">
											<option value="all">All</option>
											<option value="confirmed">Confirmed</option>
											
										</select>
									</div>
									
									<div class="col-md-2">
										<label>Booking Order:</label>
										<select name="list" id="lis" class="form-control" onchange="filters1()">
											<option value="">Select</option>
											<option value="desc">Descending</option>
											<option value="asc">Ascending</option>
										</select>
									</div>
									<!-- col-2 -->
									<!--<div class="col-md-2">
										<div class="bootstrap-timepicker">
											<div class="form-group">
												<label>Created Date:</label>
												<input type="text" name="time[]" id="datepick2" class="form-control" value="" onchange="filters1()">
											 </div>
										</div>
									</div>
									<!-- col-2 -->
								<!--</div>-->
								<!-- col-12 -->
								<div class="box-body">
									<div id="discountable">
										<div id="main_scrl">
											<div id="scrl_list">
											
												<table class="table table-bordered table-striped" id="example3">
													<thead>
														<tr>
															<th>Sl.No.</th>
															<th>Booking Reference Id</th>
															<th>Booking Date</th>
															<th>Origin</th>
															<th>Destination</th>
															<th>Departure Date</th>
															<th>Return Date</th>
															<th>Package Name</th>
															<!--<th>Passenger First Name</th>
															<th>Passenger Last Name</th>
															<th>Email</th>
															<th>Contact Number</th>-->
															<th>Adult</th>
															<th>Child</th>
															<th>Services</th>
															<th>Base Fare</th>
															<th>Total Fare</th>
															<th>Base Fare(AED)</th>
															<th>Total Fare(AED)</th>
															<th>Payment Type</th>
															<th>Booking Status</th>
															
															
														</tr>
													</thead>
													<tbody>
													<?php
													$i=1;
													foreach($bookList->result() as $row){?>
														<tr>
															<td><?=$i?></td>
															<td><a href="<?php echo site_url('holiday_package/bookingCard')."/".$row->bookingReferenceId;?>"><?=$row->bookingReferenceId?></a></td>
															<td><?=$row->booking_date?></td>
															<td><?=$row->departure?></td>
															<td><?=$row->destination?></td>
															<td><?=$row->departure_date?></td>
															<td><?=$row->return_date?></td>
															<td><?=$row->title?></td>
															<!--<td></td>
															<td></td>
															<td></td>
															<td></td>-->
															<td><?=$row->adult?></td>
															<td><?=$row->child?></td>
															<td><?=$row->services?></td>
															<td><?=$row->selectedCurrency?>&ensp;<?=$row->booking_amount?></td>
															<td><?=$row->selectedCurrency?>&ensp;<?=$row->totalFare?></td>
															<td><?=$row->AED_baseFare?></td>
															<td><?=$row->AED_totalFare?></td>
															<td><?=$row->payment_type?></td>
															<td><?=$row->bookingStatus?></td>
														
														</tr>
													<?php  $i++; } ?>	
													</tbody>
												</table>
											</div>
											<!-- discountable -->
										</div>
										<!-- scrl-list -->
									</div>
									<!-- main-scrl -->
								</div>
								<!-- box-body -->
							</div>
							<!-- box-primary -->
						</div>
						<!-- box-body -->
					
        </div>
      	<!-- /.tab-content -->
      </div>
    	<!-- /.col -->
    </div>
  	<!-- /.row -->
  </section>
</div>

       
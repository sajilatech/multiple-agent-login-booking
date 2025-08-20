<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
.dropbtn {
    background-color: #cce6ff;
    color: black;
    padding: 5px;
    font-size: 16px;
    border: none;

}
.dropdown {
    position: relative;
    display: inline-block;
}
.dropdown-content {
    display: none;
    position: absolute;
    background-color: #cce6ff;
    min-width: 160px;
    box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
    z-index: 1;
}
.dropdown-content a {
    color: black;
    padding: 6px 8px;
    text-decoration: none;
    display: block;
}
.dropdown-content a:hover {background-color: #99ccff}
.dropdown:hover .dropdown-content {
    display: block;
    width: 300%;
}
.dropdown:hover .dropbtn {
    background-color: #99ccff;
}
#pen {
    color: inherit;
}


#pen:hover, #pen:active {
    background-color: #99ccff;
}
</style>
<div class="content-wrapper">
  <section class="content">
      <?php if($this->session->flashdata('msg_success')) { ?>
          <div class="alert alert-success fade in alert-dismissible" style="margin-top:18px;">
              <a href="#" class="close" data-dismiss="alert" aria-label="close" title="close">×</a>
              <strong>Success!</strong> <?=$this->session->flashdata('msg_success')?>.
          </div>
      <?php } ?>

      <?php if($this->session->flashdata('msg_error')) { ?>
          <div class="alert alert-error fade in alert-dismissible" style="margin-top:18px;">
              <a href="#" class="close" data-dismiss="alert" aria-label="close" title="close">×</a>
              <strong>Warning!</strong> <?=$this->session->flashdata('msg_error')?>.
          </div>
      <?php } ?>
    <div class="row">
      <div class="col-md-12">
        <div class="nav-tabs-custom">
          <ul class="nav nav-tabs" style="background-color:#cce6ff;">
           
          </ul>
          <br>
          <ul class="nav nav-tabs">
            <form action="<?php echo site_url('holiday_package/bookingCard');?>" method="post">
            <div class="col-md-2">
              <h4>Booking Card</h4>
            </div>
            <div class="col-md-2">
              <input type="text" name="refid" class="form-control" style="height: 30px; width:150px" value="<?php echo $holbookId;?>" data-validation="required">
            </div>
            <div class="col-md-2">
              <button type="submit" name="search" class="btn-primary" style="height: 30px; width:100px">Search</button>
            </div>
           </form>
     
           <div class="pull-right">
           
             <a href="<?php echo site_url('holiday_package/holidayBooking');?>" data-dismiss="modal"><button type="submit" name="close" class="btn-primary" style="width: 110px">Close</button></a>
             
               <!-- <?php if($raw->booking_status=="new"){ ?>
                <a href="#"><button type="submit" name="provisional" class="btn-primary">Make Provisional</button></a>
                <a href="#"><button type="submit" name="lock" class="btn-primary">Lock Booking</button></a>
                <?php } else if($raw->booking_status=="authorized") { ?>
                <a href="#"><button type="submit" name="close" class="btn-primary">Authorize</button></a>
                <?php } else if($raw->booking_status=="provisional") { ?>
                <a href="#"><button type="submit" name="lock" class="btn-primary">Lock Booking</button></a>
                <?php } elseif($raw->booking_status=="ticketed") { ?>
                <a href="#"><button type="submit" name="lock" class="btn-primary">Lock Booking</button></a>
                <?php } elseif($raw->booking_status=="dispatch") { ?>
                <a href="#"><button type="submit" name="lock" class="btn-primary">Lock Booking</button></a>
                <?php }?>-->
              </li>
            </div>
          </ul>
          <ul class="nav nav-tabs" style="background-color:#b3d9ff;">
            <li class="active"><a data-toggle="tab" href="#client"><b>Client</b></a>
            </li>
            <li><a data-toggle="tab" href="#passenger"><b>Passenger</b></a></li>
            <li><a data-toggle="tab" href="#itinerary"><b>Itinerary</b></a></li>
           <!-- <li><a data-toggle="tab" href="#costing"><b>Costings</b></a></li>-->
            <li><a data-toggle="tab" href="#payment"><b>Payment</b></a></li>
             <!-- <li><a data-toggle="tab" href="#document"><b>Documents</b></a></li>-->
           <!-- <li><a data-toggle="tab" href="#dispatch"><b>Dispatch</b></a></li>
            <li><a data-toggle="tab" href="#notes"><b>Notes</b></a></li>
            <li><a data-toggle="tab" href="#message"><b>Messages</b></a></li>-->
            
            <li><a href="#"><font color="blue"><b>Locked By :</b></font>&emsp;<font color="red" size="4px"><b><?=$admName?></b></font></style></a></li>
          
          </ul>
          <br>
          <div class="box box-primary">
          </div>
          <div class="box-body table-responsive">
            <div class="col-md-8">
              <table>
                <tr>
                 
                 <?php for ($i = 0; $i < count($clientInfo); $i++) {?>
                 <td>
                  <label style="font-size: 18px;">Creator :</label>&emsp; <b><?=$clientInfo[$i]->cfname.$clientInfo[$i]->cmname.$clientInfo[$i]->clname?></b>
                 </td>
				 <?php }?>
                 <td>
                  <label style="font-size: 18px;">&emsp;&emsp;On : </label>&emsp;<b><?=$bookInfo['booking_date']?></b>
                 </td>
                 <td>
                  <label style="font-size: 18px;">&emsp;&emsp;Sales Channel :</label>&emsp;<b><?=$bookInfo['sales_channel']?></b>
                 </td>
                </tr>
			</table>
			<table>
                <tr>
                 <td colspan="3">&nbsp;</td>
                </tr>
                <tr>
                 <td>
                 <label style="font-size: 18px;">Holiday Package :</label>&emsp;<b><?=$bookInfo['title']?></b>
                 </td>
                </tr>
               
              </table>
            </div>
            <div class="col-md-1">
              <div style="border-left: 1px solid #000;height: 175px;" align="left">
              </div>
            </div>
            <div class="col-md-2">
              <table>
                <tr>
                  <td>
                  
                   <?php if($bookInfo['bookingStatus']=="confirmed"){ ?>
                   <i class="fa fa-circle text-danger" style="font-size: 16px;">Confirmed</i><br>
                   <?php }else{ ?>
                   <i class="fa fa-circle text-primary" style="font-size: 16px;">Confirmed</i><br>
                   <?php } if($bookInfo['bookingStatus']=="onprocess"){ ?>
				   <i class="fa fa-circle text-danger" style="font-size: 16px;">Onprocess</i><br>
				   <?php }else{ ?>
				   <i class="fa fa-circle text-primary" style="font-size: 16px;">Onprocess</i><br>
				   <?php } if($bookInfo['bookingStatus']=="cancelled"){ ?>
				   <i class="fa fa-circle text-danger" style="font-size: 16px;">Cancelled</i><br>
				   <?php }else{ ?>
				   <i class="fa fa-circle text-primary" style="font-size: 16px;">Cancelled</i><br>
				   <?php } ?>
				   
                  </td>
                </tr>
                
              </table>
            </div>
            <div class="clearfix">
            </div>
            <br>
            <div class="box box-#808080">
            </div>
            <div class="tab-content">
            <div id="client" class="active tab-pane"><!--client-->
              <table id="example1" class="table table-bordered table-striped">
                
               <?php for ($i = 0; $i < count($clientInfo); $i++) {?>
                <tr>
                 
                  <td>
                    <label>Client User : </label>&emsp;<?=$clientInfo[$i]->cusername?>
                  </td>
                </tr>
               
                <tr>
                 
                  <td>
                    <label>Mobile :</label>&emsp;<?=$clientInfo[$i]->mobprefix.$clientInfo[$i]->cmobile?>
                  </td>
                </tr>
			   <?php } ?>
              </table>
          
            </div><!--client-->

            <div id="passenger" class="tab-pane"><!--passenger-->
                 
				<table id="example1" class="table table-bordered table-striped">
                    <thead>
						<tr>
							<th>Sl No.</th>
							<th>Title</th>
							<th>Passenger First Name</th>
							<th>Passenger Last Name</th>
							<th>Passenger Type</th>
							
						</tr>
                    </thead>
                    <tbody>
					 <?php 
					 $i=1;
						foreach($pass->result() as $row){
					 ?>
						<tr>
							<td><?=$i?></td>
							<td><?=$row->title?></td>
							<td><?=$row->first_name?></td>
							<td><?=$row->last_lname?></td>
							<td><?=$row->pass_type?></td>
							
						</tr>
						<?php $i++;} ?>
					</tbody>
				</table>
			  
            </div><!--Passenger-->

            <div id="itinerary" class="tab-pane"><!--itinerary-->
			
              <table id="example1" class="table table-bordered table-striped">
                <thead>
				<h4>Itinerary Details</h4>
				
                <tr>
                  <th>Services</th>
				  <th>Origin</th>
                  <th>Destination</th>
                  <th>Start Date</th>
                  <th>End Date</th>
                  <th>Booking Status</th>
                </tr>
                </thead>
                <tbody>
                 
                    <tr>
                      <td><?=$bookInfo['services']?></td>
					  <td><?=$bookInfo['departure']?></td>
                      <td><?=$bookInfo['destination']?></td>
                      <td><?=$bookInfo['departure_date']?></td>
                      <td><?=$bookInfo['return_date']?></td>
                      <td>
						<div class="btn-group">
						<?php if($bookInfo['bookingStatus']!="cancelled"){ ?>
							<button type="button" class="btn btn-sm btn-primary"><?=$bookInfo['bookingStatus']?></button>
								<button type="button" class="btn btn-sm btn-primary dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
									<span class="caret"></span>
									<span class="sr-only">Toggle Dropdown</span>
								</button>
							<ul class="dropdown-menu" role="menu">
								
									<?php if($bookInfo['bookingStatus']=="confirmed") { ?>
									<li>
										<a href="<?php echo site_url("holiday_package/onprocess/".$bookInfo['bookingReferenceId']."/onprocess");?>" onclick="return confirm('Are you sure to change the Booking Status?')">Onprocess</a>
									</li>
									<li>
										<a href="<?php echo site_url("holiday_package/cancelled/".$bookInfo['bookingReferenceId']."/cancelled");?>" onclick="return confirm('Are you sure to change the Booking Status?')">Cancelled</a>
									</li>
									<?php } else if($bookInfo['bookingStatus']=="onprocess") { ?>
									<li>
										<a href="<?php echo site_url("holiday_package/confirmed/".$bookInfo['bookingReferenceId']."/confirmed");?>" onclick="return confirm('Are you sure to change the Booking Status?')">Confirmed</a>
									</li>
									<li>
										<a href="<?php echo site_url("holiday_package/cancelled/".$bookInfo['bookingReferenceId']."/cancelled");?>" onclick="return confirm('Are you sure to change the Booking Status?')">Cancelled</a>
									</li>
									
									<?php } ?>
									
								
							</ul>
						<?php }else{?>
						<button type="button" class="btn btn-sm btn-primary"><?=$bookInfo['bookingStatus']?></button>
						<?php }?>
						</div>
					  </td>
                      
                    </tr>
					
                </tbody>
              </table>
			  
				
            </div><!--itinerary-->

              <div id="costing" class="tab-pane"><!--costing-->
                <table id="example1" class="table table-bordered table-striped">
                  <tr>       
                    <th>Description</th>
                    <th>Start Date</th>
                    <th>Nett(SAR)</th>
                    <th>Gross(SAR)</th>
                    <th>Nett Tax(SAR)</th>
                    <th>Gross Tax(SAR)</th>
                    <th>ROE Against(SAR)</th>
                    <th>Amount(SAR)</th>
                    <th>View In(SAR)</th>
                  </tr>
                  <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                  </tr>
                </table>
              </div><!--costing-->
            
              <div id="payment" class="tab-pane"><!--Payment-->
                
				<table id="example1" class="table table-bordered table-striped">
				<?php if($bookInfo['selectedCurrency']=="AED"){?>
					<tr>
					  <th>Booking Amount</th>
					  <th>Total Passengers</th>
					  <th>Total Amount</th>
					  <th>Payment Type</th>
					  
					</tr>
					<tr>
					  <td><?=$bookInfo['selectedCurrency']?>&ensp;<?=$bookInfo['booking_amount']?></td>
					  <td><?=$bookInfo['passengerQuantity']?></td>
					  <td><?=$bookInfo['selectedCurrency']?>&ensp;<?=$bookInfo['totalFare']?></td>
					  <td><?=$bookInfo['payment_type']?></td>
					</tr>
				<?php }else{?>
					<tr>
					  <th>Booking Amount</th>
					  <th>Total Passengers</th>
					  <th>Total Amount</th>
					  <th>Payment Type</th>
					  
					</tr>
					<tr>
					  <td><?=$bookInfo['selectedCurrency']?>&ensp;<?=$bookInfo['booking_amount']?></td>
					  <td><?=$bookInfo['passengerQuantity']?></td>
					  <td><?=$bookInfo['selectedCurrency']?>&ensp;<?=$bookInfo['totalFare']?></td>
					  <td><?=$bookInfo['payment_type']?></td>
					</tr>
					<tr>
					  <th>Booking Amount(AED)</th>
					  <th>Total Passengers</th>
					  <th>Total Amount(AED)</th>
					  <th>Payment Type</th>
					  
					</tr>
					<tr>
					  <td><?=$bookInfo['baseCurrency']?>&ensp;<?=$bookInfo['AED_baseFare']?></td>
					  <td><?=$bookInfo['passengerQuantity']?></td>
					  <td><?=$bookInfo['baseCurrency']?>&ensp;<?=$bookInfo['AED_totalFare']?></td>
					  <td><?=$bookInfo['payment_type']?></td>
					</tr>
				<?php } ?>
				</table>
             <br>
			 <?php// if($ticket_status=='vouchered' || $ticket_status=='cancelled'){?>
             <!-- <table id="example1" class="table table-bordered table-striped">
								<h4><b>Invoice & Voucher</b></h4>
								<br>
										<thead>
											<tr>
												<td><b>Description</b></td>
												<td><b>Issued On</b></td>
												<td><b>Status</b></td>
												<td><b>View</b></td>
												<td><b>Print</b></td>
											</tr>
										</thead>
										<tbody>
										<tr>
											
											<td>Current Invoice</td>
											<td>-</td>
											<td>-</td>
											<td>
											
											<a href="#" onclick="window.open('<?php echo site_url('ma_b2c_reports/pdf/'.$raw->booking_detail_id."/".$raw->subagent_id); ?>','newwindow','width=800px,height=800px');return false;">View</a>
											</td>
											<td>
											<a href="#"  onclick="window.open('<?php echo site_url('ma_b2c_reports/pdf/'.$raw->booking_detail_id."/".$raw->subagent_id); ?>','newwindow','width=800px,height=800px');return false;">Print</a>
											</td>
										</tr>
										<tr>
											<td>Voucher</td>
											<td>30-JAN-2018</td>
											<td>Ok</td>
											<td>
										
												<a href="#"  onclick="window.open('<?php echo site_url('ma_b2c_reports/voucher_pdf/'.$raw->booking_detail_id."/".$raw->subagent_id); ?>','newwindow','width=800px,height=800px');return false;">View</a>
											</td>
											<td>
												<a href="#"  onclick="window.open('<?php echo site_url('ma_b2c_reports/voucher_pdf/'.$raw->booking_detail_id."/".$raw->subagent_id); ?>','newwindow','width=800px,height=800px');return false;">Print</a>
											</td>
										</tr>
									</tbody>
									</table>-->
			 <?php// }?>
             </div><!--Payment-->
            
            <div id="document" class="tab-pane"><!--Document-->
              <table id="example1" class="table table-bordered table-striped">
                <tr>       
                  <th>Description</th>
                  <th>Start Date</th>
                  <th>Nett(SAR)</th>
                  <th>Gross(SAR)</th>
                  <th>Nett Tax(SAR)</th>
                  <th>Gross Tax(SAR)</th>
                  <th>ROE Against(SAR)</th>
                  <th>Amount(SAR)</th>
                  <th>View In(SAR)</th>
                </tr>
                
                <tr>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                </tr>
               
              </table>
            </div><!--document-->

               
              
           <!--tab content-->
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

 <link href="<?php echo base_url();?>dist/css/popup.css" rel="stylesheet" type="text/css">
    <script src="<?php echo base_url();?>dist/js/popup.js" type="text/javascript"></script>
    
     <script>
     function myFunction() {
         confirm("Are you sure you want to cancel this booking?");
     }
</script>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <section class="content">
    <div class="row">
      <div class="col-md-1">
      </div>
      <div class="col-md-12">
        <div class="box">
          <div class="box-header">
            <h2 class="box-title">Process Cancel Bookings</h2>
          </div>                                    
          <div class="box-body table-responsive">
          <?php if($processCancel->num_rows>0){ ?>
            <table class="table table-bordered table-striped">
              <thead>
                <tr>
                <th>Slno</th>
                   <th>Subagent Name</th>
                                        <th>Booking Ref Id</th>
                                        <th>Supplier Name</th>
                                        <th>Branch</th>
                                        <th>Book Date</th>
                                        <th>Flight Number</th>
                                        <th>Airline PNR</th>
                                        <th>Ticket No</th>
                                        <th>Passenger Name</th>
                                        <th>Email</th>
                                        <th>Mobile</th>
                                        <th>Tour Type</th>
                                        <th>Orgin</th>
                                        <th>Destination</th>
                                        <th>Departure Date</th>
                                        <th>Return Date</th>
                                        <th>Adult</th>
                                        <th>Child</th>
                                        <th>Infant</th>
                                        <th>Status</th>
                                        <th>Net Fare</th>
                                        <th>Admin Markup</th>
                                        <th>Agnet Markup</th>
                                        <th>Total Fare</th>
                                        <th>Cancellation Date</th>
                </tr>
              </thead>
              <tbody>
                <?php
                  $i=1;
                    foreach($processCancel ->result() as $raw)
                    { 
                ?>
                <tr>
                  <td><?= $i;?></td>
                                        <?php
                                        $sid=$raw->agent_id;
                                        $con1="(subagent_id=$sid)";
                                        $sub=$this->admin_model->fetch2_db('m_subagent',$con1); ?>
                                        <td>
                                            <?php foreach($sub ->result() as $raw1){
                                                echo $raw1->subagent_name;
                                            } ?>
                                        </td>
                                        <td><a href="<?php echo site_url('ma_flight_booking/booking_card')."/".$raw->AirlinersRefNo;?>"><?=$raw->AirlinersRefNo;?></a></td>
                                        <td><?=$raw->api;?></td>
                                        <?php
                                        $branch=$raw->branch_id;
                                        $con3="(branch_id='$branch')";
                                        $br=$this->admin_model->fetch2_db('m_branch',$con3); ?>
                                        <td><?php foreach($br ->result() as $raw3){
                                                echo $raw3->branch_name;
                                            } ?></td>
                                        <td><?=$raw->Booking_Date;?></td>
                                       
                                        <td><?=$raw->FlightNumber;?></td>
                                        <td><?=$raw->BookingRefId;?></td>
                                       

                                        <?php $refname=$raw->AirlinersRefNo;
                                                    $cond="(AirlinersRefNo='$refname')";
                                            $bk=$this->admin_model->fetch2_db('flight_booking_passengers',$cond);
                                            ?>
                                        <td><?php foreach($bk ->result() as $raw4){
                                                echo $raw4->ticket_number;
                                            } ?></td>
                                        <td><?php foreach($bk ->result() as $raw4){
                                                echo $raw4->first_name;
                                            } ?></td>
                                        <td><?php foreach($bk ->result() as $raw4){
                                                echo $raw4->email;
                                            } ?></td>
                                        <td><?php foreach($bk ->result() as $raw4){
                                                echo $raw4->mobile;
                                            } ?></td>
                                        <td><?=$raw->Mode;?></td>
                                        <td><?=$raw->Origin;?></td>
                                        <td><?=$raw->Destination;?></td>
                                        <td><?=$raw->DepartureDateTime;?></td>
                                        <td><?=$raw->ArrivalDateTime;?></td>
                                        <td><?=$raw->Adults;?></td>
                                        <td><?=$raw->Childs;?></td>
                                        <td><?=$raw->Infants;?></td>
                                        <td><?=$raw->BookingStatus;?></td>
                                        <td><?=$raw->netfare;?></td>
                                        <td><?=$raw->Admin_Markup;?></td>
                                        <td><?=$raw->Agent_Markup;?></td>
                                        <td><?=$raw->TotalFare;?></td>
                                        <td><?=$raw->cancellation_date;?></td>

                </tr>
                <?php 
                  $i++; 
                    } 
                ?>
              </tbody>
            </table>
          </div>
          <div class="box-footer">
            <?php echo $links; ?>
          </div>
           <?php } else {?>
              <br><br><div style="font-size: 15px; color:red">No Record Exist</div>
            <?php } ?>
        </div>
      </div>
    </div>
  </section>
</div>
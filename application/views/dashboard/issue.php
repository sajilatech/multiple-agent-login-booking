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
     #main_scrl {
       height:100%;
    }
    #scrl_list {
       overflow-y:scroll;
       height:500px;
       width:100%;
       overflow:none;
}
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box">

                    <div class="tab-content">
                        <div class="nav-tabs-custom">
                            <ul class="nav nav-tabs">
                                <div class="dropdown">
                                    <li class="dropbtn">
                                        Queues
                                    </li>
                                    <div class="dropdown-content">
                                        <a href="<?php echo site_url('ma_booking/queue/new');?>">New Bookings Queue</a>
                                        <a href="<?php echo site_url('ma_booking/inprocess');?>">In Process Booking Queue</a>
                                        <a href="<?php echo site_url('ma_booking/authorization/provisional');?>">Authorization Queue</a>
                                        <!--<a href="<?php echo site_url('ma_booking/document/ticketed');?>">Document and Delivery Queue</a>-->
                                        <a href="<?php echo site_url('ma_booking/ticketing/authorized');?>">Ticketing Queue</a>
                                        <!--<a href="<?php echo site_url('ma_booking/pending_dispatch/ticketed');?>">Pending Dispatch Queue</a>-->
                                        <!--<a href="<?php echo site_url('ma_booking/queue/authorized');?>">Exception Queue</a>doubt-->
                                        <a href="<?php echo site_url('ma_booking/cancellation/cancelled');?>">Cancellation Queue</a>
                                        <!-- <a href="<?php echo site_url('ma_booking/refund/authorized');?>">Ticket Refund On Hold Queue</a>doubt-->
                                        <a href="<?php echo site_url('ma_booking/request/cancelled');?>">Ticketing Request Queue</a>
                                    </div>

                                </div>
                                <div class="dropdown">
                                    <li class="dropbtn"><a href="<?php echo site_url('ma_booking/locked_booking');?>" id="pen">Locked Bookings</a>
                                    </li>
                                </div>
                                <div class="dropdown">
                                    <li class="dropbtn">
                                        Subagent Booking Queue
                                    </li>
                                    <div class="dropdown-content">
                                        <a href="<?php echo site_url('ma_booking/sub_queue');?>">Subagent Hotel Bookings</a>
                                        <a href="<?php echo site_url('ma_flight_booking/index');?>">Subagent Flight Bookings</a>
                                    </div>
                                </div>
                                <div class="dropdown">
                                    <li class="dropbtn">
                                        B2B2B Booking Queue
                                    </li>
                                    <div class="dropdown-content">
                                        <a href="<?php echo site_url('ma_booking/b2b2b_queue');?>">B2B2B Hotel Bookings</a>
                                        <a href="<?php echo site_url('ma_flight_booking/b2b2b_queue');?>">B2B2B Flight Bookings</a>
                                    </div>
                                </div>
                                <div class="dropdown">
                                    <li class="dropbtn">
                                        Website Bookings
                                    </li>
                                    <div class="dropdown-content">
                                        <a href="#">Online Bookings</a>
                                        <!--<a href="#">Online Rejected Booking</a>-->
                                    </div>
                                </div>
                                <div class="dropdown">
                                    <li class="dropbtn"><a href="<?php echo site_url('ma_booking/pending_booking');?>" id="pen">Pending Bookings</a> </li>
                                </div>

                            </ul>
                        </div>
                       
                        <!--<div class="pull-right hidden-xs">
                            <h4>Confirmed Bookings : </h4>
                            <h4>Cancelled Bookings : </h4>



                        </div>-->

                    </div>
                    <br>
                    <br>
                    <br>

                    <div class="box-body table-responsive">
                    <div id="main_scrl">
                            <div id="scrl_list">
                        <form action="<?php echo site_url('ma_flight_booking/index');?>" method="post">
                            <div id="bk">
                                <table  class="table table-bordered table-striped">
                                    <thead>
                                    <tr>
                                        <th>Slno</th>
                                        <th>Subagent Name</th>
                                        <th>Booking Ref Id</th>
                                        <th>Supplier Name</th>
                                        <th>Branch</th>
                                        <th>Book Date</th>
                                        <th>Issue Ticket</th>
                                        <th>Cancel Ticket</th>
                                        <th>Status</th>
                                        <th>Flight Number</th>
                                        <th>Airline PNR</th>
                                        <th>Update PNR</th>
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
                                    foreach($bok ->result() as $raw){ ?>
                                    <tr>
                                        <td><?= $i;?></td>
                                        <?php
                                        $sid=$raw->agent_id;
                                        $con1="(subagent_id=$sid)";
                                        $sub=$this->booking_model->select1('m_subagent',$con1); ?>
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
                                        $br=$this->booking_model->select1('m_branch',$con3); ?>
                                        <td><?php foreach($br ->result() as $raw3){
                                                echo $raw3->branch_name;
                                            } ?></td>
                                        <td><?=$raw->Booking_Date;?></td>
                                        <td>
                                        <?php
                                        //echo"<pre>";print_r($raw->price_quote);die;
                                        if($raw->price_quote !='no'){
                                        $status=$raw->BookingStatus;
                                        $current_date=date('Y-m-d');
                                        $issue_date=$raw->last_issue_date;
                                        $cancellation_date=$raw->cancellation_date;
                                        
                                        if($status =="issue"){
                                            if($issue_date>=$current_date){
                                            $passenger_info = $this->B2b_Model->get_passengers_info($raw->AirlinersRefNo);
                                            $RefIDs = array_filter(explode(',',$raw->AirlinersRefNo)); 
                                            if($raw->BookingRefId != 'XXXXX' && empty($passenger_info[0]->ticket_number)) {
                                                $RefIDs = array_filter(explode(',',$raw->AirlinersRefNo)); ?>
                                                <a target="_blank" onclick="pageRefresh()" href="<?php  echo preg_replace('/\/admin/','',site_url()); ?>/flights/issueAirTicket/<?php echo $raw->AirlinersRefNo; ?>/<?php echo $raw->BookingRefId; ?>/<?php echo $raw->Trip_Type; ?>">Issue Ticket</a>
                                        <?php } } } } ?>
                                        </td>
                                        <td>
                                        <?php if($status=="processCancel"){   
                                            if($cancellation_date>=$current_date){
                                            $passenger_info = $this->B2b_Model->get_passengers_info($raw->AirlinersRefNo);
                                            $RefIDs = array_filter(explode(',',$raw->AirlinersRefNo)); 
                                            if($raw->BookingRefId != 'XXXXX' && !empty($passenger_info[0]->ticket_number) && empty($passenger_info[0]->ticket_status)) {
                                                $RefIDs = array_filter(explode(',',$raw->AirlinersRefNo)); ?>
                                                <a target="_blank" onclick="pageRefresh()" href="<?php  echo preg_replace('/\/admin/','',site_url()); ?>/flights/cancelAirTicket/<?php echo $raw->AirlinersRefNo; ?>/<?php echo $raw->BookingRefId; ?>/<?php echo $raw->Trip_Type; ?>">Cancel Ticket</a>
                                        <?php } } }?></td>
                                        <td><?=$raw->BookingStatus;?></td>
                                        <td><?=$raw->FlightNumber;?></td>
                                        <td><?=$raw->BookingRefId;?></td>
                                        <td><a href="<?php echo site_url('ma_flight_booking/update_pnr')."/".$raw->AirlinersRefNo."/".$raw->BookingRefId;?>" target="_blank">Update PNR</a></td>

                                        <?php $refname=$raw->AirlinersRefNo;
                                                    $cond="(AirlinersRefNo='$refname')";
                                            $bk=$this->booking_model->select1('flight_booking_passengers',$cond);
                                            ?>
                                        <td><?php 
                                         $tk="";
                                        foreach($bk ->result() as $raw4){
                                               $tck=$raw4->ticket_number;

                                                if($tck=="")
                                               {
                                                echo "";
                                               }
                                               else
                                               {
                                                $tk[]=$tck;
                                               }
                                           } 
                                            if($tk!="")
                                            {
                                                echo implode(',',$tk);
                                            }
                                          ?></td>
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
                                        
                                        <td><?=$raw->netfare;?></td>
                                        <td><?=$raw->Admin_Markup;?></td>
                                        <td><?=$raw->Agent_Markup;?></td>
                                        <td><?=$raw->TotalFare;?></td>
                                        <td><?=$raw->cancellation_date;?></td>

                                    </tr>
                                        <?php $i++; } ?>
                                    </tbody>
                                </table>
                                <?=$links;?>
                            </div>

                        </form>
                         </div>
                        </div>
                    </div>
                </div>
            </div>

    </section>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script type="text/javascript">
    function myfunction4()
    {

        var sbid=$("#sbid").val();
         bref=$("#bref").val();
        pnr=$("#pnr").val();
        fdate=$("#datepick").val();
        tdate=$("#datepick1").val();
        status=$("#bstatus").val();


        $.ajax({

            url: "<?php echo site_url('ma_flight_booking/flight_booking');?>",
            type: "POST",
            data: {sd: sbid,ref: bref,pn: pnr,from: fdate,to: tdate,stat: status},
            dataType: "json",
            success: function(response){

                $("#bk").html('');
                $("#bk").html(response);


            }
        });
    }
</script>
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
                dataType:"json",
                success: function(data)
                {

                    $("#bk").html('');
                    //alert('hello');
                    $("#bk").html(data);
                }
            });
        });
    }


</script>
<script>
    $(document).on('click','your-element-class', function() {
        if ($(this).hasClass('active')) {
            $(this).removeClass('active');
        } else {
            $(this).addClass('active');
        }
    });
</script>
<script>
  function pageRefresh(){
  opener.location.reload();
  //opener.location.href = opener.location.href;
  window.close(); // or self.close();
}
</script>




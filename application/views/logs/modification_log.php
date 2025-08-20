<!-- Content Wrapper. Contains page content -->
 <main class="col-10 ">
  <?php $this->view('logs/horizontal_tabs'); ?><br>
  
          <div class="page-body">
  
              <div class="page-head">
        <h2 class="float-start">Itinerary Modification Log</h2>
             
              </div>
       <?php $this->view('logs/booking_logs_horizontal_tabs'); ?>
              
              <div class="page-content">
              <table id="data-tables" class="table table-striped table-bordered" >
    <thead>
      <tr>
        <th>Slno</th>
                        <th>Booking Reference Id</th>
                        <th>Agent Name</th>
                        <th>Modified On</th>
                        <th>Remarks</th>
          			        <th>Sales Channel</th>
          			        <th>Ip Address</th>
      </tr>
    </thead>
    <tbody>
    
        
          
       <tbody>
                   <?php
                        $i=1;
                        foreach($mod ->result() as $raw){ ?>
                      <tr>
                        <td><?=$i;?></td>
                        <td><?php echo $raw->booking_ref_id;?></td>
                        <td><?php echo $raw->agent_name;?></td>
                        <td><?php echo $raw->modify_on;?></td>
                        <td><?php echo $raw->remarks;?></td>
                			  <td><?php echo $raw->sales_channel;?></td>
                			  <td><?php echo $raw->ip_address;?></td>
                      </tr>
                      <?php $i++; } ?>
   
    </tbody>
  </table>

              </div>
              </div>
      </main>
    </div>
 

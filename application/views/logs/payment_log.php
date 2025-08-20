<!-- Content Wrapper. Contains page content -->
 <main class="col-10 ">
  <?php $this->view('logs/horizontal_tabs'); ?><br>
  
          <div class="page-body">
  
              <div class="page-head">
        <h2 class="float-start">Payment Log</h2>
             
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
      </tr>
    </thead>
    <tbody>
    
        
          
       <tbody>
                   <?php
                        $i=1;
                        foreach($pay ->result() as $raw){ ?>
                      <tr>
                        <td><?=$i;?></td>
                        <td><?php echo $raw->booking_ref_id;?></td>
                        <td><?php echo $raw->agent_name;?></td>
                        <td><?php echo $raw->modify_on;?></td>
                        <td><?php echo $raw->remarks;?></td>
                      </tr>
                      <?php $i++; } ?>
   
    </tbody>
  </table>

              </div>
              </div>
      </main>
    </div>
 

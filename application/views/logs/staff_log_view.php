<!-- Content Wrapper. Contains page content -->
 <main class="col-10 ">
  <?php $this->view('logs/horizontal_tabs'); ?>
          <div class="page-body">
  
              <div class="page-head">
        <h2 class="float-start">Staff Logs</h2>
               
              </div>
     
              
              <div class="page-content">
              <table id="data-tables" class="table table-striped table-bordered" >
    <thead>
      <tr>
        <th> Name</th>
                        <th>Updated By</th>
                        <th>Updated Date</th>
                        <th>Updated Time</th>
                        <th>IP Address</th>
      </tr>
    </thead>
    <tbody>
    
        
          
       <tbody>
                  <?php
                        foreach($list->result() as $ls)
                        {
                      ?>
                      <tr>
                        <td>
                          <?php echo $ls->a_login_name; ?>
                        </td>
                        <td>
                          <?php echo $ls->update_by; ?>
                        </td>
                        <td>
                           <?php echo date('Y M d',strtotime($ls->updated_date)); ?>
                        </td>
                        <td>
                          <?php echo date("H:i A", strtotime($ls->updated_date)); ?>
                        </td>
                        <td>
                          <?php echo $ls->ip_address; ?>
                        </td>
                      </tr>
                      <?php 
                        } 
                      ?>
   
    </tbody>
  </table>

              </div>
              </div>
      </main>
    </div>
 

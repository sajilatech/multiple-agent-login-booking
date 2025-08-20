 <main class="col-10 ">
 <?php $this->view('logs/horizontal_tabs'); ?>
          <div class="page-body">
  
              <div class="page-head">
        <h2 class="float-start">Login History Logs</h2>
                 
       
              </div>
              
             
              
              <div class="page-content">
              <table id="data-tables" class="table table-striped table-bordered" >
    <thead>
      <tr>
        <th>Sl No</th>
								<th>User Name</th>
								<th>Agent Name</th>
								<th>Login Date</th>
								<th>Login Time</th>
								<th>IP Address</th>
      </tr>
    </thead>
    <tbody>
       <?php
                    $i=1;
                    foreach($list->result() as $ls)
                    {
                  ?>
                  <tr>
                    <td><?php echo $i++; ?></td>
                    <td>
                      <?php echo $ls->admin_login_name; ?>
                    </td>
                    <td>
                      <?php echo $ls->admin_name; ?>
                    </td>
                    <td>
                       <?php echo date('Y M d',strtotime($ls->login_date)); ?>
                    </td>
                    <td>
                      <?php echo date("H:i A", strtotime($ls->login_time)); ?>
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
 

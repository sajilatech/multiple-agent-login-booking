<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Main content -->
  <section class="content">
    <!-- Small boxes (Stat box) -->
    <div class="row">
      <div class="col-md-12">
        <div class="nav-tabs-custom" style="background: #9CB9E1;">
          <ul class="nav nav-tabs">
            <li><a href="<?php echo site_url("ma_logs/index");?>">Login History Log</a></li>
            <li class="dropdown active"><a class="dropdown-toggle" data-toggle="dropdown" href="#" aria-expanded="false">Administration Log <span class="caret"></span></a>
              <ul class="dropdown-menu" role="menu">
                <li><a href="<?php echo site_url("ma_logs/branch_log");?>">Branch Log</a></li>
                <li><a href="<?php echo site_url("ma_logs/staff_logs");?>">Staff Management Log</a></li>
                <!--<li><a href="<?php// echo site_url("ma_logs/airlines");?>">Default Settings Log</a></li>
                <li><a href="<?php// echo site_url("ma_logs/multicity");?>">Supplier Credentials Log</a></li>-->
              </ul>
            </li>
            <li><a href="<?php echo site_url("ma_logs/modification_log");?>">Bookings Log </a></li>
            <!--<li class="dropdown"><a class="dropdown-toggle" data-toggle="dropdown" href="#" aria-expanded="false">Subagent Management Log <span class="caret"></span></a>
              <ul class="dropdown-menu" role="menu">
                <li><a href="<?php// echo site_url("ma_logs/supplier");?>">Payment Proof Log</a></li>
                <li><a href="<?php// echo site_url("ma_logs/credentials");?>">Profit Redeem Log</a></li>
              </ul>
            </li>
            <li class="dropdown"><a class="dropdown-toggle" data-toggle="dropdown" href="#" aria-expanded="false">Visa Portal Log <span class="caret"></span></a>
              <ul class="dropdown-menu" role="menu">
                <li><a href="<?php// echo site_url("ma_logs/supplier");?>">Visa Service Log</a></li>
                <li><a href="<?php// echo site_url("ma_logs/credentials");?>">B2B Visa Log</a></li>
                <li><a href="<?php //echo site_url("ma_logs/airlines");?>">B2C Visa Log</a></li>
                <li><a href="<?php //echo site_url("ma_logs/multicity");?>">Visa Sales Commission Log</a></li>
              </ul>
            </li>-->
          </ul>
          <div class="tab-content">
            <div class="nav-tabs-custom" style="background: #C7D5E8;">
              <ul class="nav nav-tabs">
                <li><a href="<?php echo site_url("ma_logs/staff_logs");?>">Staff Logs</a></li>
                <li class="active"><a href="<?php echo site_url("ma_logs/role_logs");?>" >Role and Other Logs</a></li>
              </ul>
              <div class="tab-content">
                <div class="box-header with-border">
                  <h3 class="box-title">Role, Department, Designation & Team Logs</h3>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                  <br>
                  <table class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th> Name</th>
                        <th>Category</th>
                        <th>Updated By</th>
                        <th>Updated Date</th>
                        <th>Updated Time</th>
                        <th>IP Address</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                        foreach($list->result() as $ls)
                        {
                      ?>
                      <tr>
                        <td>
                          <?php echo $ls->role; ?>
                        </td>
                        <td>Role</td>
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
                      <?php
                        foreach($list1->result() as $ls)
                        {
                      ?>
                      <tr>
                        <td>
                          <?php echo $ls->dep_name; ?>
                        </td>
                        <td>Department</td>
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
                      <?php
                        foreach($list2->result() as $ls)
                        {
                      ?>
                      <tr>
                        <td>
                          <?php echo $ls->designation; ?>
                        </td>
                        <td>Designation</td>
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
                      <?php
                        foreach($list3->result() as $ls)
                        {
                      ?>
                      <tr>
                        <td>
                          <?php echo $ls->team_name; ?>
                        </td>
                        <td>Team</td>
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
                <!-- /.box-body -->
              </div>
              <!-- /.tab-content -->
            </div>
            <!-- /.nav-tabs-custom -->
          </div>
          <!-- /.tab-content -->
        </div>
        <!-- /.nav-tabs-custom -->
      </div>
      <!--col-->
    </div>
    <!-- /.row -->   
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->

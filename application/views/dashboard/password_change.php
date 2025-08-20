<main class="col-10 ">
          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start">Change Password</h2>
                  <div class="float-end"><a class="btns back-btn" href=""><i class="lni lni-arrow-left"></i>Back</a></div>
       
              </div>
              
              <?php
            $logid=$adm['staff_code'];
            $logname=$adm['admin_logid'];
          ?>
           <form role="form" method="post" action="<?php echo site_url("ma_dashboard/change_pass")."/".$logid."/".$logname;?>">
                        <div class="page-content">
                        <?php 
              if($this->session->flashdata('success_cmsg') != '')
              { 
            ?>
                <div style="color:green; font-size:20px;"><?php echo $this->session->flashdata('success_cmsg');?></div> 
            <?php 
              }
            ?>
                            <div class="form-box">
                              <div class="row">
                                <div class="col-6">
                                      <div class="mb-3">
                                          <label for="name" class="form-label">Login ID</label>
                                          <b> <?php echo $logname; ?></b>
                                          <input type="hidden" name="logname" value="<?php echo $logname; ?>">
                                      </div>
                                        <div class="mb-3">
                                          <label for="email" class="form-label">Old Password</label>

                                          <input type="password" class="form-control" name="oldpass" placeholder="Enter Here" value="<?php echo set_value('oldpass'); ?>" data-validation="required">
                                          <?php 
                                            if($this->session->flashdata('old_pass') != '')
                                            { 
                                          ?>
                                              <div style="color:#ff8080; font-size:12px;"><?php echo $this->session->flashdata('old_pass');?></div> 
                                          <?php 
                                            }
                                          ?>



                                        </div>
                                        <div class="mb-3">
                                    <label for="name" class="form-label">New Password</label>
                                    <input type="password" name="npass" placeholder="Enter Here" value="<?php echo set_value('npass'); ?>" data-validation="required">
                                  </div>

                                  <div class="mb-3">
                                    <label for="name" class="form-label">Confirm Password</label>
                                    <input type="password" name="cpass" placeholder="Enter Here" value="<?php echo set_value('cpass'); ?>" data-validation="required">
                                  </div>
                                 
                                    <span style="color:#ff8080; font-size:12px;"><?php echo form_error('cpass'); ?></span>
                                 
                               
                                          </div>
                                

                                          <div class="box-footer">
              <button type="submit" class="btn btn-primary">Save</button>
            </div>
                               
                              </div>
                              
      
                            </div>
                      
                           
                          </div>
</form>
              </div>
              </div></div>
      </main>
    </div>
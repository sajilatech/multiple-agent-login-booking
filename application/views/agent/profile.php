<div class="clearfix"></div>
  <div class="ox-dashboard">
   
<main class="col-12 ">
 <!-- Main Content -->
 <div class="container ">
    <div class="row align-items-center mb-3">
  <div class="col-md-6 d-flex align-items-center">
    <div class="page-head mb-0">
      <h2 class="mb-0">Profile</h2>
    </div>
  </div>
  <div class="col-md-6 d-flex justify-content-end align-items-center">
  <a href="<?=site_url('agent_users/list');?>">
    <button class="btn btn-outline">
      <i class="fa fa-chevron-left"></i>
    </button>
    </a>
  </div>
</div>
      <div class="clearfix"></div>
          <div class="page-body">
             
					 <!------------------------------------session message----------------------->
              <?php $this->load->view('layout/session_message'); ?>
              <!---------------------------------------------------->
                
                        
                       
                            <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url("agent_users/updateProfile");?>" class="form-horizontal">
                            

              <div class="page-content">
                            <div class="form-box">
                              <div class="row">
                                

                                
                                <div class="mb-3">
                                    <label for="title1" class="form-label">First Name </label>
                       
                                        <input type="text" name="agent_name" id="agent_name" class="form-control" placeholder="First" value="<?=set_value('agent_name') ? set_value('agent_name'): $row->agent_name; ?>"data-validation="required" >
                                        <?php echo form_error('agent_name', '<div class="error">', '</div>'); ?>
                                </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Last Name </label>
                       
                                        <input type="text" name="agent_name2" id="agent_name2" class="form-control" placeholder="Last"value="<?=set_value('agent_name2') ? set_value('agent_name2'): $row->agent_lastname; ?>" data-validation="required">
                                        <?php echo form_error('agent_name2', '<div class="error">', '</div>'); ?>
                           
                                </div>
                               

                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Username </label>
                       
                                        <input type="text" name="agent_username" id="agent_username" class="form-control" placeholder="username" value="<?=set_value('agent_username') ? set_value('agent_username') : $row->agent_username; ?>" data-validation="required">
                                        <?php echo form_error('agent_username', '<div class="error">', '</div>'); ?>
                           
                       
							           
                                </div>
                                  <div class="mb-3">
                                <label for="userfile_feature" class="form-label">Profile Photo</label>
                                <input type="file" class="form-control" id="userfile_logo" name="userfile_logo" data-validation-allowing="<?= $allowed_types ?>">
                                <img src="<?=$profile_image_path?><?=$row->agent_profile_img?>" width="50px;" height="50px;">
                            </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Password </label>
                       
                                        <input type="text" name="agent_password" id="agent_password" class="form-control" value=""  >
                                        <?php echo form_error('agent_password', '<div class="error">', '</div>'); ?>
                                        <a onclick=auto_generation()>Generate Password</a>
                       
							           
                                </div>
                          
                                <div class="mb-3">
                                    <label for="title1" class="form-label">Confirm Password </label>
                       
                                        <input type="text" name="agent_confirm_password" id="agent_confirm_password" class="form-control" value="<?=set_value('agent_confirm_password')?>" >
                                        <?php echo form_error('agent_password', '<div class="error">', '</div>'); ?>
                                        
                       
							           
                                </div>
                        
                                      <!-- Buttons -->
                                    <div class="d-flex justify-content-end gap-2 mb-3 ">
                                    <a href="<?php echo site_url("ma_activity"); ?>"><button type="button" class="btn btn-outline-secondary">Cancel</button></a>
                                    <input type="hidden" name="pri_id" value="<?=$row->agent_id?>">
                                        <button type="submit" class="btn  btn-save oryx-primary">Save</button>
                                    </div>
							</form>

              </div>
              </div></div>
      </main>
    </div>
  

<script>

    function auto_generation() {
    $.ajax({
        url: '<?= base_url("agent_users/password_generator") ?>',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            $('#agent_password').val(data.password);
        },
        error: function() {
            alert('Error generating password');
        }
    });
}
</script>


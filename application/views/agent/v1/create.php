<div class="clearfix"></div>
  <div class="ox-dashboard">
   
<main class="col-12 ">
 <!-- Main Content -->
 <div class="container ">
    <div class="row align-items-center mb-3">
  <div class="col-md-6 d-flex align-items-center">
    <div class="page-head mb-0">
      <h2 class="mb-0">Add <?=ucfirst($user_type)?></h2>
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
              <?php 
					  if($this->session->flashdata('success_msg')){?>
					    <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  }
              
               if($this->session->flashdata('error_msg')){?>
                 <div style="color:red"><?php echo $this->session->flashdata('error_msg');?></div><?php  }
                  
                   
                if(isset($error_msg)){?>
					    <div style="color:red"><?php?></div><?=$error_msg?> 
					    <?php }?>
                        
                        <?php if($user_type=='users'){?>
                            <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url("agent_users/insert");?>" class="form-horizontal">
                            <?php }
                            else{?>
              <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url("agent/insert");?>" class="form-horizontal">
                       
              <?php }?>
              <div class="page-content">
                            <div class="form-box">
                              <div class="row">
                                <div class="col-6">
                                    <?php if($user_type=='users'){?>

                                        <div class="mb-3">
                                    <label for="title1" class="form-label"> User Type </label>
                                    <select name="usertype" class="form-control" data-validation="required" >
                                            <option value="">Select Type</option>
                                            <?php foreach($agent_type_array as $t){?>
                                            <option value="<?=$t['id']?>">
                                            <?=$t['type']?></option>
                                                <?php } ?>
            						</select>  
                                       
                                        <?=form_error('agent_name', '<div class="error">', '</div>'); ?>
                                </div>

                                 <?php   }?>
                                <div class="mb-3">
                                    <label for="title1" class="form-label">First Name </label>
                       
                                        <input type="text" name="agent_name" id="agent_name" class="form-control" placeholder="First" value=" <?=set_value('agent_name'); ?>"data-validation="required" >
                                        <?php echo form_error('agent_name', '<div class="error">', '</div>'); ?>
                                </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Last Name </label>
                       
                                        <input type="text" name="agent_name2" id="agent_name2" class="form-control" placeholder="Last"value=" <?=set_value('agent_name2'); ?>" data-validation="required">
                                        <?php echo form_error('agent_name2', '<div class="error">', '</div>'); ?>
                           
                                </div>
                               

                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Username </label>
                       
                                        <input type="text" name="agent_username" id="agent_username" class="form-control" placeholder="username"value=" <?=set_value('agent_username'); ?>" data-validation="required">
                                        <?php echo form_error('agent_username', '<div class="error">', '</div>'); ?>
                           
                       
							           
                                </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Password </label>
                       
                                        <input type="text" name="agent_password" id="agent_password" class="form-control"value="<?=set_value('agent_password')?>" >
                                        <?php echo form_error('agent_password', '<div class="error">', '</div>'); ?>
                                        <a onclick=auto_generation()>Generate Password</a>
                       
							           
                                </div>
                          
                                    
                        
                      
                      
                          

                      <?php if($utype=='admin'){?>
                       <div class="mb-3">
                                    <label for="title1" class="form-label"> Oryx Admin Share </label>
                       
                                        <input type="text" name="admin_commission" id="admin_commission" class="form-control" placeholder="Admin Share"value=" <?=set_value('admin_commission'); ?>" data-validation="required">
                                        <?php echo form_error('admin_commission', '<div class="error">', '</div>'); ?>
                           
                       
							           
                                </div>

                          <div class="mb-3">
                                    <label for="price" class="form-label">Module Accessibility</label>
                                    
                                    <?php foreach($modules_listing as $mod){?>
                                    <input type="checkbox" value="<?=$mod['type']?>" id="<?=$mod['id']?>" name="agent_access[]">
                                    <?=$mod['type']?>
                                    <?php } ?>
                                    <?php echo form_error('agent_access', '<div class="error">', '</div>'); ?>
                                </div>
                            <?php }?>
                        </div>
                                      <!-- Buttons -->
                                    <div class="d-flex justify-content-end gap-2 mb-3 ">
                                    <a href="<?php echo site_url("ma_activity"); ?>"><button type="button" class="btn btn-outline-secondary">Cancel</button></a>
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


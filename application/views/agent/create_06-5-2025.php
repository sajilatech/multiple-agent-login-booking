
<main class="col-10 ">

          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start">Add <?=ucfirst($user_type)?></h2>
                  <?php if($user_type=='users'){?>
                 

                  <div class="float-end"><a class="btns back-btn" href="<?=site_url('agent_users/list');?>"><i class="lni lni-arrow-left"></i>Back</a></div>
                 <?php   }
                  else{?>
                                   <div class="float-end"><a class="btns back-btn" href="<?=site_url('agent/list');?>"><i class="lni lni-arrow-left"></i>Back</a></div>
                   <?php } ?>
              </div>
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
                                    <select name="usertype" class="selectbox" data-validation="required" >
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
                                    <label for="title1" class="form-label"> Name </label>
                       
                                        <input type="text" name="agent_name" id="agent_name" class="form-control" placeholder="Name" value=" <?=set_value('agent_name'); ?>"data-validation="required" >
                                        <?php echo form_error('agent_name', '<div class="error">', '</div>'); ?>
                                </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Email </label>
                       
                                        <input type="text" name="agent_email" id="agent_email" class="form-control" placeholder="Email"value=" <?=set_value('agent_email'); ?>" data-validation="required">
                                        <?php echo form_error('agent_email', '<div class="error">', '</div>'); ?>
                           
                                </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Phone </label>
                       
                                        <input type="text" name="agent_phone" id="agent_phone" class="form-control" placeholder="Phone"value=" <?=set_value('agent_phone'); ?>" data-validation="required">
                                        <?php echo form_error('agent_phone', '<div class="error">', '</div>'); ?>
                           
                                </div>

                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Username </label>
                       
                                        <input type="text" name="agent_username" id="agent_username" class="form-control" placeholder="username"value=" <?=set_value('agent_username'); ?>" data-validation="required">
                                        <?php echo form_error('agent_username', '<div class="error">', '</div>'); ?>
                           
                       
							           
                                </div>
                                <!--<div class="mb-3">-->
                                <!--    <label for="title1" class="form-label"> Password </label>-->
                       
                                <!--        <input type="text" name="agent_password" id="agent_password" class="form-control" placeholder="English"value=" <?=set_value('agent_password'); ?>" >-->
                                <!--        <?php echo form_error('agent_password', '<div class="error">', '</div>'); ?>-->
                           
                       
							           
                                <!--</div>-->
                          
                                <!--    </div>-->
                   
                        
                      
                      
                            <div class="mb-3">
                          
                                      <label for="name" class="form-label">Address </label>
                                      <textarea  name="agent_address" class="form-control" ><?php echo set_value('agent_address'); ?></textarea>
									 
												<?php echo form_error('agent_address', '<div class="error">', '</div>'); ?>
                                      </div>
                                  
                           

                          </div>

                      <?php if($utype=='admin'){?>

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
                                     
                                    
						  <div class="modal-footer">

								<button type="submit" class="submit-primary">Save</button>
							</div>
							</form>

              </div>
              </div></div>
      </main>
    </div>
  




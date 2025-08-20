<div class="clearfix"></div>
  <div class="ox-dashboard">
   <!-- Main Content -->
 <div class="container ">
 
<main class="col-12 ">

          <div class="page-body">  
              <div class="page-head">
                  <h2 class="float-start">Edit <?=ucfirst($user_type)?></h2>                  
          </div>
          <div class="col-md-6 d-flex justify-content-end align-items-center">
          <?php if($user_type=='users'){?>
             <a href="<?=site_url('agent_users/list');?>"> 
                    <?php } else{?>
                    <a  href="<?php echo site_url('agent/list');?>">
                <?php }?>
    <button class="btn btn-outline">
      <i class="fa fa-chevron-left"></i>
    </button>
    </a>
  </div>
              </div>
              <?php if($this->session->flashdata('success_msg')){?>
					    <div style="color:green"><?=$this->session->flashdata('success_msg');?></div><?php } if($this->session->flashdata('error_msg')){?>
                 <div style="color:red"><?=$this->session->flashdata('error_msg');?></div><?php  } if(isset($error_msg)){?>
                 <div style="color:red"><?=$error_msg?></div>
                 <?php  } if($user_type=='users'){?>
                   <form role="form" method="post" enctype="multipart/form-data" action="<?=site_url("agent_users/update");?>" class="form-horizontal">
                  <?php } else{?>
              <form role="form" method="post" enctype="multipart/form-data" action="<?=site_url("agent/update");?>" class="form-horizontal">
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
                                                    <option value="<?=$t['id']?>" <?php if($t['id']==$row->agent_type){
                                                        echo 'selected';
                                                    }?>>
                                                    <?=$t['type']?></option>
                                                        <?php } ?>
                                                </select>  

                                                <?=form_error('agent_name', '<div class="error">', '</div>'); ?>
                                                </div>

                                                <?php   }?>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Name </label>
                       
                                        <input type="text" name="agent_name" id="agent_name" class="form-control" placeholder="English"value=" <?=set_value('agent_name') ? set_value('agent_name'): $row->agent_name; ?>" >
                                        <?=form_error('agent_name', '<div class="error">', '</div>'); ?>
                                </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Email </label>
                       
                                        <input type="text" name="agent_email" id="agent_email" class="form-control" placeholder="English"value=" <?=set_value('agent_email') ? set_value('agent_email') : $row->agent_email; ?>" >
                                        <?=form_error('agent_email', '<div class="error">', '</div>'); ?>
                           
                                </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Phone </label>
                       
                                        <input type="text" name="agent_phone" id="agent_phone" class="form-control" placeholder="English"value=" <?=set_value('agent_phone') ? set_value('agent_phone') : $row->agent_phone; ?>" >
                                        <?=form_error('agent_phone', '<div class="error">', '</div>'); ?>
                           
                                </div>

                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Username </label>
                       
                                        <input type="text" name="agent_username" id="agent_username" class="form-control" placeholder="English"value=" <?=set_value('agent_username') ? set_value('agent_username') : $row->agent_username; ?>" >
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
                                      <textarea  name="agent_address" class="form-control" ><?=set_value('agent_address') ? set_value('agent_address') : $row->agent_address; ?></textarea>
									 
												<?php echo form_error('agent_address', '<div class="error">', '</div>'); ?>
                                      </div>
                                  
                           

                          </div>

                      <?php  if($admin_type=='admin'){
                                if($row->agent_access !=NULL){
                                $agent_access_arr=json_decode($row->agent_access,true); 
                                }else{
                                    $agent_access_arr=0;
                                }
                     ?>

                        <div class="mb-3">
                            <label for="price" class="form-label">Module Accessibility</label>
                            
                            <?php foreach($modules_listing as $mod){  ?>
                                
                                      <input type="checkbox" name="agent_access[]" value="<?= htmlspecialchars($mod['type']) ?>"
    <?php if (is_array($agent_access_arr) && in_array($mod['type'], $agent_access_arr)) echo 'checked'; ?>>
                                <?= $mod['type'] ?>
                            <?php } ?>
                            
                            <?php echo form_error('agent_access', '<div class="error">', '</div>'); ?>
                        </div>
                       <?php }?>                                      
                                    
                       <div class="d-flex justify-content-end gap-2 mb-3 ">
                            <input type="hidden" name="pri_id" value="<?= $row->agent_id ?>">
                        <!-- Buttons -->
                        <a href="<?php echo site_url("ma_activity"); ?>"><button type="button"
                                class="btn btn-outline-secondary">Cancel</button></a>
                        <button type="submit" class="btn  btn-save oryx-primary">Save</button>
                    </div>
                            </div>
                            </div>
                            </div>
							</form>

              </div>
      </main>
 </div>
 </div>

  




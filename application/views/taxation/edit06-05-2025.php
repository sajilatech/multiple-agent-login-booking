
<main class="col-10 ">

          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start">Edit Tax</h2>
                  <div class="float-end"><a class="btns back-btn" href="<?php echo site_url('taxation');?>"><i class="lni lni-arrow-left"></i>Back</a></div>
       
              </div>
              <?php 
					  if($this->session->flashdata('success_msg')){?>
					    <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  }
              
               if($this->session->flashdata('error_msg')){?>
                 <div style="color:red"><?=$this->session->flashdata('error_msg');?></div><?php  }
                  ?>
              <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url("taxation/update");?>" class="form-horizontal">
                        <div class="page-content">
                            <div class="form-box">
                              <div class="row">
                                <div class="col-6">
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Percentage </label>
                       
                                        <input type="text" name="percentage" id="percentage" class="form-control" placeholder="English"value=" <?=set_value('percentage')? set_value('percentage'): $row->percentage?>" data-validation="required" >
                                        <?=form_error('percentage', '<div class="error">', '</div>'); ?>
                                </div>
                              
                                <div class="mb-3">
                                  <label for="title1" class="form-label"> Select Modules </label>

                                  <select name="modules"  class="form-control" >
                                  <option value="">---Select--</option>         
                                  <?php foreach($modules_listing_array as $mod){?>
                                            <option value="<?=$mod['id']?>" <?php if($row->modules == $mod['id']){ echo 'selected';}?>><?=$mod['type']?></option>
                                          <?php } ?>
                                           </select>
                                  
                                      <?=form_error('modules', '<div class="error">', '</div>'); ?>
                                  </div>
                                  <div class="mb-3" >
                                  <label for="title1" class="form-label"> Select Company </label>

                                                <select name="agent_id"  class="form-control" >
                                                <option value="">---Select--</option>         
                                                <?php foreach($agent_rows as $agent){?>
                                                        <option value="<?=$agent->agent_id?>" <?php if($row->agent_id == $agent->agent_id){ echo 'selected';}?>>
                                                            <?=$agent->agent_name?></option>
                                                        <?php } ?>
                                                        </select>

                                                    <?=form_error('agent_id', '<div class="error">', '</div>'); ?>
                                  </div>
                               
                              
                          
                                    </div>
                   
                                  
                           

                          </div>

                            
                                      </div>
                                     
                                    
						  <div class="modal-footer">
                            <input type="hidden" name="pri_id" value="<?=$row->taxation_id?>">
								<button type="submit" class="submit-primary">Save</button>
							</div>
							</form>

              </div>
              </div></div>
      </main>
    </div>
  
<script>
    function active(str,url,div,mod)
{
  
        $.ajax({

            url: url,
            type: "POST",
            data: {'by_id': str,'mod':mod},
            dataType: "html",
            success: function(response){ 
                $("#"+div).html(response);


            }
            
        });
  }
    </script>



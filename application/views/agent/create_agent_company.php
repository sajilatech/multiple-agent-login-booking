
<main class="col-10 ">

          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start">Add Vendor /Agent Company Details</h2>
                  <div class="float-end"><a class="btns back-btn" href="<?=site_url('company');?>"><i class="lni lni-arrow-left"></i>Back</a></div>
       
              </div>
              <?php 
					
                  
                   
                if(isset($error_msg)){?>
					    <div style="color:red"><?php?></div><?=$error_msg?> 
					    <?php }?>
              <form role="form" method="post" enctype="multipart/form-data" action="<?=site_url("agent_company/insert");?>" class="form-horizontal">
                        <div class="page-content">
                            <div class="form-box">
                              <div class="row">
                                <div class="col-6">
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Name </label>
                       
                                        <input type="text" name="comp_name" id="comp_name" class="form-control" placeholder="Name" value="<?=set_value('comp_name'); ?>" data-validation="required" >
                                        <?=form_error('comp_name', '<div class="error">', '</div>'); ?>
                                </div>
                              
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Phone </label>
                       
                                        <input type="text" name="comp_phone1" id="comp_phone1" class="form-control" placeholder="Phone"value="<?=set_value('comp_phone1'); ?>" data-validation="required" >
                                        <?=form_error('comp_phone1', '<div class="error">', '</div>'); ?>
                           
                                </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> phone Secondary </label>
                       
                                        <input type="text" name="comp_phone2" id="comp_phone2" class="form-control" placeholder="Phone"value="<?=set_value('comp_phone2'); ?>" data-validation="required" >
                                        <?=form_error('comp_phone2', '<div class="error">', '</div>'); ?>
                           
                                </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Email</label>
                       
                                        <input type="text" name="comp_email" id="comp_email" class="form-control" placeholder="Email"value="<?=set_value('comp_email'); ?>" data-validation="required" >
                                        <?=form_error('comp_email', '<div class="error">', '</div>'); ?>
                           
                                </div>
                                <div class="mb-3">
                          
                          <label for="name" class="form-label">Address </label>
                          <textarea  name="comp_add" class="form-control" data-validation="required"><?=set_value('comp_add'); ?></textarea>
                         
                                    <?=form_error('comp_add', '<div class="error">', '</div>'); ?>
                          </div>
                          <div class="mb-3">
                                    <label for="title1" class="form-label"> Postcode </label>
                       
                                        <input type="text" name="comp_postcode" id="comp_postcode" class="form-control" placeholder="Address"value=" <?=set_value('comp_postcode'); ?>" data-validation="required" >
                                        <?=form_error('comp_postcode', '<div class="error">', '</div>'); ?>
                           
                       
							           
                                </div>
                                <div class="mb-3">
							      <label for="select" class="form-label">Country</label>
                                    <select name="scountry" class="selectbox" data-validation="required" onChange="get_select(this.value, '<?=base_url()?>holiday_package/ajax_get_options/','City',)";>
                                            <option value="">Select Country</option>
                                            <?php foreach($country as $raw){?>
                                            <option value="<?php echo $raw->co_id;?>">
                                            <?=$raw->nicename;?></option>
                                                <?php } ?>
            						</select>    
							  
						    </div>
					  
							  
                              <div class="mb-3">
									<label for="select" class="form-label">City</label>
							  
									 <div id="divCity">
									 <select name="city" class="selectbox" data-validation="required">
								  <option value="0">Select City</option>
								  

								 </select>
							  </div>
                              <div class="mb-3">
                                    <label for="title1" class="form-label"> Fax </label>
                       
                                        <input type="text" name="comp_fax" id="comp_fax" class="form-control"data-validation="required" placeholder="Fax" value="<?=set_value('comp_fax'); ?>" data-validation="required" >
                                        <?=form_error('comp_fax', '<div class="error">', '</div>'); ?>
                           
                                </div>
                                    </div>

                          </div>

                                      </div>
                                     
                                    
						  <div class="modal-footer">
								<button type="submit" class="submit-primary">Save</button>
							</div>
							</form>

              </div>
              </div></div>
      </main>
    </div>
  
<script>
 function get_select(value,passUrl,temp) { 
   
          $.ajax({
                type: 'post',
                url: passUrl,
                dataType:"html",
                data: {'by_id': value,'temp':temp},
                success: function(data)
                {
                    $("#div"+temp).html('');
                    //alert('hello');
                    $("#div"+temp).html(data);
                }
            });
        }
    </script>



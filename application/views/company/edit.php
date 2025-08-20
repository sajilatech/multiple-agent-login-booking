
<main class="col-10 ">

          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start">Edit Company</h2>
                  <div class="float-end"><a class="btns back-btn" href="<?php echo site_url('company');?>"><i class="lni lni-arrow-left"></i>Back</a></div>
       
              </div>
              <?php 
					  if($this->session->flashdata('success_msg')){?>
					    <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  }
              
               if($this->session->flashdata('error_msg')){?>
                 <div style="color:red"><?php echo $this->session->flashdata('error_msg');?></div><?php  }
                  ?>
              <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url("company/update");?>" class="form-horizontal">
                        <div class="page-content">
                            <div class="form-box">
                              <div class="row">
                                <div class="col-6">
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Name </label>
                       
                                        <input type="text" name="comp_name" id="comp_name" class="form-control" placeholder="English"value=" <?=set_value('comp_name') ? set_value('comp_name') : $row->comp_name ?>" >
                                        <?php echo form_error('comp_name', '<div class="error">', '</div>'); ?>
                                </div>
                              
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Phone </label>
                       
                                        <input type="text" name="comp_phone1" id="comp_phone1" class="form-control" placeholder="English"value=" <?=set_value('comp_phone1') ? set_value('comp_phone1') : $row->comp_phone1 ; ?>" >
                                        <?php echo form_error('comp_phone1', '<div class="error">', '</div>'); ?>
                           
                                </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> phone Secondary </label>
                       
                                        <input type="text" name="comp_phone2" id="comp_phone2" class="form-control" placeholder="English"value=" <?=set_value('comp_phone2') ? set_value('comp_phone2') : $row->comp_phone2 ?>" >
                                        <?php echo form_error('comp_phone2', '<div class="error">', '</div>'); ?>
                           
                                </div>
                                <div class="mb-3">
                          
                          <label for="name" class="form-label">Address </label>
                          <textarea  name="comp_add" class="form-control" ><?=set_value('comp_add') ? set_value('comp_add') : $row->comp_add ?></textarea>
                         
                                    <?php echo form_error('comp_add', '<div class="error">', '</div>'); ?>
                          </div>
                          <div class="mb-3">
                                    <label for="title1" class="form-label"> Postcode </label>
                       
                                        <input type="text" name="comp_postcode" id="comp_postcode" class="form-control" placeholder="English"value=" <?=set_value('comp_postcode') ? set_value('comp_postcode') : $row->comp_postcode ?>" >
                                        <?php echo form_error('comp_postcode', '<div class="error">', '</div>'); ?>
                           
                       
							           
                                </div>
                                <div class="mb-3">
							      <label for="select" class="form-label">Country</label>
                                    <select name="scountry" class="selectbox" data-validation="required" onChange="active(this.value,'<?=site_url('company/selection')?>','txtmsg1','stateselection');">
                                            <option value="">Select Country</option>
                                            <?php foreach($country as $raw){?>
                                            <option value="<?php echo $raw->co_id;?>" <?php if($raw->co_id ==$selected_country){ echo 'selected';}?>>
                                            <?=$raw->nicename?></option>
                                                <?php } ?>
            						</select>    
							  
						    </div>
					  
							  <div class="mb-3">
									<label for="select" class="form-label">State</label>
							  
									<div id="txtmsg1">
									 <select name="sstate" class="selectbox" data-validation="required" >
									  <option value="0">Select State</option>
                                      <?php foreach($state as $raw){?>
                                            <option value="<?php echo $raw->id;?>" <?php if($raw->id ==$selected_state){ echo 'selected';}?>>
                                            <?=$raw->name?></option>
                                                <?php } ?>
									 </select>
									 </div>
							  </div>
                              <div class="mb-3">
									<label for="select" class="form-label">City</label>
							  
									 <div id="txtmsg2">
									 <select name="scity" class="selectbox" data-validation="required">
								  <option value="0">Select City</option>
                                  <?php foreach($city as $raw){?>
                                            <option value="<?php echo $raw->ci_id;?>" <?php if($raw->ci_id ==$selected_city){ echo 'selected';}?>>
                                             <?=$raw->name?></option>
                                                <?php } ?>

								 </select>
							  </div>
							  <div class="mb-3">
                                <label for="userfile_feature" class="form-label">Logo</label>
                                <input type="file" class="form-control" id="userfile_logo" name="userfile_logo" data-validation-allowing="<?= $allowed_types ?>">
                                <img src="<?=base_url()?>../b2c/dev/uploads/company/<?=$row->comp_logo?>" width="50px;" height="50px;">
                            </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Fax </label>
                       
                                        <input type="text" name="comp_fax" id="comp_fax" class="form-control" placeholder="English"value=" <?=set_value('comp_fax') ? set_value('comp_fax') : $row->comp_fax ?>" >
                                        <?php echo form_error('comp_fax', '<div class="error">', '</div>'); ?>
                           
                       
							           
                                </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Dicount </label>
                       
                                        <input type="text" name="discount" id="discount" class="form-control" placeholder="English"value=" <?=set_value('discount') ? set_value('discount') : $row->discount?>" >
                                        <?php echo form_error('discount', '<div class="error">', '</div>'); ?>
                           
                       
							           
                                </div>
                          
                                    </div>
                   
                                  
                           

                          </div>

                            
                                      </div>
                                     
                                    
						  <div class="modal-footer">
                            <input type="hidden" name="pri_id" value="<?=$row->comp_id?>">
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




<main class="col-10 ">

          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start">Add Employee</h2>
                  <div class="float-end"><a class="btns back-btn" href="<?php echo site_url('company/list_employees');?>"><i class="lni lni-arrow-left"></i>Back</a></div>
       
              </div>
              <?php 
					  if($this->session->flashdata('success_msg')){?>
					    <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  }
              
               if($this->session->flashdata('error_msg')){?>
                 <div style="color:red"><?php echo $this->session->flashdata('error_msg');?></div><?php  }
                  ?>
              <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url("company/update_employees");?>" class="form-horizontal">
                        <div class="page-content">
                            <div class="form-box">
                              <div class="row">
                                <div class="col-6">
                                    <div class="mb-3">
                                   
							      <label for="select" class="form-label">Company</label>
                                    <select name="company" class="selectbox" data-validation="required">
                                        
                                            <option value="">Select Company</option>
                                            <?php foreach($company_rows as $raw){?>
                                            <option value="<?=$raw->comp_id?>" <?php if($raw->comp_id ==$table_row->comp_company_id) { echo 'selected';}?>>
                                            <?=$raw->comp_name?></option>
                                                <?php } ?>
            						</select>    
							  
						    </div>
						    <div class="mb-3">
                                    <label for="title1" class="form-label"> Company Identification </label>
                       
                                        <input type="text" name="employee_identity" id="employee_identity" class="form-control" placeholder="English"value=" <?=set_value('employee_identity')? set_value('employee_identity'): $table_row->comp_employee_identity   ?>" data-validation="required" >
                                        <?php echo form_error('employee_identity', '<div class="error">', '</div>'); ?>
                                </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> First Name </label>
                       
                                        <input type="text" name="employee_firstname" id="employee_firstname" class="form-control" placeholder="English"value=" <?=set_value('employee_firstname')? set_value('employee_firstname'): $table_row->comp_employee_firstname ?>" data-validation="required" >
                                        <?php echo form_error('employee_firstname', '<div class="error">', '</div>'); ?>
                                </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Last Name </label>
                       
                                        <input type="text" name="employee_lastname" id="employee_lastname" class="form-control" placeholder="English"value=" <?=set_value('employee_lastname')? set_value('employee_lastname'): $table_row->comp_employee_lastname?>" data-validation="required" >
                                        <?php echo form_error('employee_lastname', '<div class="error">', '</div>'); ?>
                                </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Phone </label>
                       
                                        <input type="text" name="employee_phone" id="employee_phone" class="form-control" placeholder="English"value=" <?=set_value('employee_phone')? set_value('employee_phone'):   $table_row->comp_employee_phone?>" data-validation="required" >
                                        <?php echo form_error('employee_phone', '<div class="error">', '</div>'); ?>
                           
                                </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Email</label>
                       
                                        <input type="text" name="employee_email" id="employee_email" class="form-control" placeholder="English"value=" <?=set_value('employee_email')? set_value('employee_email'):  $table_row->comp_employee_email ?>" data-validation="required" >
                                        <?php echo form_error('employee_email', '<div class="error">', '</div>'); ?>
                           
                                </div>
                                <div class="mb-3">
                          
                          <label for="name" class="form-label">Address </label>
                          <input type="text"  name="employee_address" class="form-control" data-validation="required" value="<?=set_value('employee_address')? set_value('employee_address'): $table_row->comp_employee_address?>">
                         
                                    <?php echo form_error('employee_address', '<div class="error">', '</div>'); ?>
                          </div>
                          <div class="mb-3">
                                    <label for="title1" class="form-label"> Postcode </label>
                       
                                        <input type="text" name="employee_pincode" id="employee_pincode" class="form-control" placeholder="English"value=" <?=set_value('employee_pincode')? set_value('employee_pincode'): $table_row->comp_employee_pincode ?>" data-validation="required" >
                                        <?php echo form_error('employee_pincode', '<div class="error">', '</div>'); ?>
                           
                       
							           
                               
                              
							
                          
                                    </div>
                   

                          </div>

                            
                                    
                                     
                                    
						  <div class="modal-footer">
						      <input type="hidden" name="pri_id" value="<?=$table_row->comp_employee_id?>">
								<button type="submit" class="submit-primary">Save</button>
							</div>
							</form>

              </div>
              </div></div>
      </main>
    </div>
  
<script>
    function active(str,url,div,mod)
{ alert(mod);
  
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




<main class="col-10 ">

          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start">Edit Contact Details</h2>
                 
       
              </div>
              <?php 
					  if($this->session->flashdata('success_msg')){?>
					    <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  }
              
               if($this->session->flashdata('error_msg')){?>
                 <div style="color:red"><?php echo $this->session->flashdata('error_msg');?></div><?php  }
                  ?>
              <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url("contacts/update");?>" class="form-horizontal">
                        <div class="page-content">
                            <div class="form-box">
                              <div class="row">
                                <div class="col-6">
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Name </label>
                       
                                        <input type="text" name="contact_name" id="contact_name" class="form-control" placeholder="English"value=" <?=set_value('contact_name') ? set_value('contact_name'): $row->contact_name; ?>" >
                                        <?php echo form_error('contact_name', '<div class="error">', '</div>'); ?>
                                </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Email </label>
                       
                                        <input type="text" name="contact_email" id="contact_email" class="form-control" placeholder="English"value=" <?=set_value('contact_email') ? set_value('contact_email') : $row->contact_email; ?>" >
                                        <?php echo form_error('contact_email', '<div class="error">', '</div>'); ?>
                           
                                </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Phone </label>
                       
                                        <input type="text" name="contact_phone" id="contact_phone" class="form-control" placeholder="English"value=" <?=set_value('contact_phone') ? set_value('contact_phone') : $row->contact_phone; ?>" >
                                        <?php echo form_error('contact_phone', '<div class="error">', '</div>'); ?>
                           
                                </div>
                                    
                   
                      
                      
                            <div class="mb-3">
                          
                                      <label for="name" class="form-label">Address </label>
                                      <textarea  name="contact_address" class="form-control" ><?=set_value('contact_address') ? set_value('contact_address') : $row->contact_address; ?></textarea>
									 
												<?php echo form_error('contact_address', '<div class="error">', '</div>'); ?>
                                      </div>
                                  
                           

                          </div>

                          <div class="modal-footer">
                            <input type="hidden" name="pri_id" value="<?=$row->contact_id?>">
								<button type="submit" class="submit-primary">Save</button>
							</div>
                                      </div>
                                     
                                    
						
							</form>

              </div>
              </div></div>
      </main>
    </div>
  




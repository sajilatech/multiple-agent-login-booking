
<main class="col-10 ">
<?php echo $this->load->view('hotel_onboard/top_menu');?>
          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start">Hotel Onboarding</h2>
                  <div class="float-end"><a class="btns back-btn" href="<?php echo site_url('hotel_onboard');?>"><i class="lni lni-arrow-left"></i>Back</a></div>
       
              </div>
              <?php 
					  if($this->session->flashdata('success_msg')){?>
					    <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  }
              
               if($this->session->flashdata('error_msg')){?>
                 <div style="color:red"><?php echo $this->session->flashdata('error_msg');?></div><?php  }
                  ?>
              <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url("hotel_onboard/terms_conditions_add");?>" class="form-horizontal">
                        <div class="page-content">
                            <div class="form-box">
                              <div class="row">
                        
                                      <div class="col-6">
                                  <div class="mb-3"> 
                                    <label for="title1" class="form-label">Terms & Conditions </label>
                                      <div class="row">
                                          <div class="col">

                                          <textarea name="terms_eng" id="terms_eng" class="form-control" ><?=set_value('terms_eng') ? set_value('terms_eng') : $terms_eng ; ?></textarea>
                                          <?php echo form_error('terms_eng', '<div class="error">', '</div>'); ?>
                                      </div>
                                      
                                      
                                          <div class="col">
                                          <input type="terms_arab" name="terms_arab" id="terms_arab" class="form-control" placeholder="Arabic" value="<?=set_value('terms_arab') ? set_value('terms_arab') : $terms_arab ?>"  >
                                      </div>
                                      <?php echo form_error('terms_arab', '<div class="error">', '</div>'); ?>
                                      </div>

                                      </div>
                                      
                                      
						  <div class="modal-footer">
						      <input type="hidden" name="hotel_onboarding_id" value="<?=$hotel_onboarding_id?>">
								<button type="submit" class="btn btn-primary">Save</button>
							</div>
							</form>

              </div>
              </div></div>
      </main>
    </div>
   
   



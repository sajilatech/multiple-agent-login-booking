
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
              <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url("hotel_onboard/add_policies");?>" class="form-horizontal">
                        <div class="page-content">
                            <div class="form-box">
                              <div class="row">
                        <?php  if(!empty($row->hotel_onboarding_property_accessibility) || $row->hotel_onboarding_property_accessibility != NULL ){
                                    $property_accessibility_arr=json_decode($row->hotel_onboarding_property_accessibility,true);
                                }
                                $property_accessibility_arr = $property_accessibility_arr ?? [];
                                    ?>
                                      <div class="col-6">
                                      <div class="mb-3">
                                                <label for="title1" class="form-label"><?=$this->lang->line('property_accessibility') ?></label>
                                                
                                                    
                                                        <textarea class="form-control"name="propertyaccessibility_eng" data-validation="required"  id="default-editor">
                                                        <?= set_value('propertyaccessibility_eng') ?: ($property_accessibility_arr['english'] ?? '') ?>
                                                      </textarea>
                                                        
                                                    </div>
               </div>
                                                    <div class="col-6">
                                                    <div class="mb-3">
                                                        <textarea class="form-control"name="propertyaccessibility_arab" data-validation="required"  id="default-editor">
                                                        <?= set_value('propertyaccessibility_arab') ?: ($property_accessibility_arr['arabic'] ?? '') ?>
                                                      </textarea>
                                                    </div>

                                                </div>
                                                
                                           
                                      
                                      
						  <div class="modal-footer">
                            <input type="hidden" name="mod" value="<?=$page;?>">
						       <input type="hidden" name="hotel_onboarding_id" value="<?=$hotel_onboarding_id?>">
								<button type="submit" class="submit-primary">Save</button>
							</div>
							</form>

              </div>
              </div></div>
      </main>
    </div>
   
   



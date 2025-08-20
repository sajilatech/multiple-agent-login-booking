
<main class="col-10 ">
<?=$this->load->view('holiday/top_menu');?>
          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start"><?=$title?></h2>
                  <div class="float-end"><a class="btns back-btn" href="<?=site_url('holiday_package');?>"><i class="lni lni-arrow-left"></i>Back</a></div>
       
              </div>
              <?php 
					  if($this->session->flashdata('success_msg')){?>
					    <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  }
              
               if($this->session->flashdata('error_msg')){?>
                 <div style="color:red"><?php echo $this->session->flashdata('error_msg');?></div><?php  }
                  ?>
              <form role="form" method="post" enctype="multipart/form-data" action="<?=site_url("holiday_package/add_policies");?>" class="form-horizontal">
                        <div class="page-content">
                            <div class="form-box">
                              <div class="row">
                        <?php 
                         if(!empty($row->Insurancepolicy) || $row->Insurancepolicy != NULL ){
                                    $Insurancepolicy_arr=json_decode($row->Insurancepolicy,true);
                                   
                                }
                                $Insurancepolicy_arr = $Insurancepolicy_arr ?? [];
                                    ?>
                                      <div class="col-6">
                                      <div class="mb-3">
                                <label for="title1" class="form-label"><?=$this->lang->line('insurance_policy') ?>English</label>
                               
                               
                                <textarea class="form-control"name="insurancepolicy_eng" data-validation="required" >
                                   
                                    <?= set_value('insurancepolicy_eng') ?: ($Insurancepolicy_arr['english'] ?? '') ?> 
                                </textarea>
                            </div>
                            <?=form_error('insurancepolicy_eng', '<div class="error">', '</div>'); ?>
                            </div>
                            <div class="col-6">
                            <div class="mb-3">
                            <label for="title1" class="form-label"><?=$this->lang->line('insurance_policy') ?>Arabic</label>
                                <textarea class="form-control"name="insurancepolicy_arab" data-validation="required" >
                                   
                                    <?= set_value('insurancepolicy_arab') ?: ($Insurancepolicy_arr['arabic'] ?? '') ?> 
                                </textarea>
                            </div>
                            <?=form_error('insurancepolicy_arab', '<div class="error">', '</div>'); ?>

                        </div>
                         </div>
                                                
                                           
                                      
                                      
						  <div class="modal-footer">
                            <input type="hidden" name="mod" value="<?=$page;?>">
						       <input type="hidden" name="holiday_package_id" value="<?=$holiday_package_id?>">
								<button type="submit" class="submit-primary">Save</button>
							</div>
							</form>

              </div>
              </div></div>
      </main>
    </div>
   
   



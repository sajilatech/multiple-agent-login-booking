
<main class="col-10 ">
<?=$this->load->view('transport/top_menu');?>
          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start"><?=$title?></h2>
                  <div class="float-end"><a class="btns back-btn" href="<?php echo site_url('transport');?>"><i class="lni lni-arrow-left"></i>Back</a></div>
       
              </div>
              <?php 
					  if($this->session->flashdata('success_msg')){?>
					    <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  }
              
               if($this->session->flashdata('error_msg')){?>
                 <div style="color:red"><?php echo $this->session->flashdata('error_msg');?></div><?php  }
                  ?>
              <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url("transport/add_policies");?>" class="form-horizontal">
                        <div class="page-content">
                            <div class="form-box">
                              <div class="row">
                        <?php 
                         if(!empty($row->vehicle_specifications_json ) || $row->vehicle_specifications_json  != NULL ){
                                    $accessibility_arr=json_decode($row->vehicle_specifications_json ,true);
                                    $accessibility_arr=$accessibility_arr;
                                }
                                $accessibility_arr = $accessibility_arr ?? [];
                                
                                    ?>
                                      <div class="col-6">
                                      <div class="mb-3">
                        <label for="title1" class="form-label"><?=$this->lang->line('accessibility') ?> in English</label>
                        
                               
                                <textarea class="form-control"name="accessibility_eng" data-validation="required" >
                                <?= set_value('accessibility_eng') ?: ($accessibility_arr['english'] ?? '') ?> 
                                </textarea>
                            </div>
                            <?=form_error('accessibility_eng', '<div class="error">', '</div>'); ?>
                            </div>
                            <div class="col-6">
                            <div class="mb-3">
                            <label for="title1" class="form-label"><?=$this->lang->line('accessibility') ?> in Arabic</label>
                                <textarea class="form-control"name="accessibility_arab" data-validation="required" >
                                <?= set_value('accessibility_arab') ?: ($accessibility_arr['arabic'] ?? '') ?> 
                                </textarea>
                           
                            <?=form_error('accessibility_arab', '<div class="error">', '</div>'); ?>

                        </div>
                        
                    </div>
                                                
                                           
                                      
                                      
						  <div class="modal-footer">
                            <input type="hidden" name="mod" value="<?=$page;?>">
						       <input type="hidden" name="vehicle_id" value="<?=$vehicle_id?>">
								<button type="submit" class="submit-primary">Save</button>
							</div>
							</form>

              </div>
              </div></div>
      </main>
    </div>
   
   



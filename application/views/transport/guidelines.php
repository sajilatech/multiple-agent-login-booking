
<main class="col-10 ">
<?=$this->load->view('transport/top_menu');?>
          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start"><?=$title?></h2>
                  <div class="float-end"><a class="btns back-btn" href="<?=site_url('transport');?>"><i class="lni lni-arrow-left"></i>Back</a></div>
       
              </div>
              <?php 
					  if($this->session->flashdata('success_msg')){?>
					    <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  }
              
               if($this->session->flashdata('error_msg')){?>
                 <div style="color:red"><?php echo $this->session->flashdata('error_msg');?></div><?php  }
                  ?>
              <form role="form" method="post" enctype="multipart/form-data" action="<?=site_url("transport/add_policies");?>" class="form-horizontal">
                        <div class="page-content">
                            <div class="form-box">
                              <div class="row">
                        <?php  if(!empty($row->vehicle_guideline_json) || $row->vehicle_guideline_json != NULL ){
                                    $guidelines_arr=json_decode($row->vehicle_guideline_json,true);
                                }
                                $guidelines_arr = $guidelines_arr ?? [];
                                    ?>
                                      <div class="col-6">
                                      <div class="mb-3">
                                <label for="title1" class="form-label"><?=$this->lang->line('guidelines') ?>English</label>
                                
                                    
                                        <textarea class="form-control"name="guidelines_eng" data-validation="required" >
                                            
                                            <?= set_value('guidelines_eng') ?: ($guidelines_arr['english'] ?? '') ?> 
                                        </textarea>
                                        
                                            <?php echo form_error('guidelines_eng', '<div class="error">', '</div>'); ?>
                                    </div>
                            </div>
                            <div class="col-6">
                            <div class="mb-3">
                            <label for="title1" class="form-label"><?=$this->lang->line('guidelines') ?>Arabic</label>
                                        <textarea class="form-control"name="guidelines_arab" data-validation="required" >
                                            <?= set_value('guidelines_arab') ?: ($guidelines_arr['arabic'] ?? '') ?>
                                        </textarea>
                                          <?=form_error('guidelines_arab', '<div class="error">', '</div>'); ?>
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
   
   



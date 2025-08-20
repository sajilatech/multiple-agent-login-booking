
<main class="col-10 ">
<?php echo $this->load->view('transport/top_menu');?>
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
              <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url("transport/add_policies");?>" class="form-horizontal">
                        <div class="page-content">
                            <div class="form-box">
                              <div class="row">
                        <?php  if(!empty($row->vehicle_bookingpolicy_json) || $row->vehicle_bookingpolicy_json != NULL ){
                                    $bookingpolicy_arr=json_decode($row->vehicle_bookingpolicy_json,true);
                                    $bookingpolicy_arr=$bookingpolicy_arr;
                                }
                                $bookingpolicy_arr = $bookingpolicy_arr ?? [];
                                    ?>
                                      <div class="col-6">
                                      <div class="mb-3">
                        <label for="title1" class="form-label"><?=$this->lang->line('booking_policy') ?>English</label>
                       
                               
                                <textarea class="form-control"name="bookingpolicy_eng" data-validation="required" >
                                <?= set_value('bookingpolicy_eng') ?: ($bookingpolicy_arr['english'] ?? '') ?> 
                                </textarea>
                            </div>
                            <?=form_error('bookingpolicy_eng', '<div class="error">', '</div>'); ?>
                            </div>
                            <div class="col-6">
                                      <div class="mb-3">
                                      <label for="title1" class="form-label"><?=$this->lang->line('booking_policy') ?>Arabic</label>
                                <textarea class="form-control"name="bookingpolicy_arab" data-validation="required" >
                                <?= set_value('bookingpolicy_arab') ?: ($bookingpolicy_arr['arabic'] ?? '') ?>
                                    </textarea>
                            </div>
                            <?=form_error('bookingpolicy_arab', '<div class="error">', '</div>'); ?>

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
   
   



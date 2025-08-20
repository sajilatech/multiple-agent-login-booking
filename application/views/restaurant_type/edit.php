
<main class="col-10 ">

          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start"> <?=$this->lang->line('edit'); ?><?=$this->lang->line('restuarant') ?> Types</h2>
                  <div class="float-end"><a class="btns back-btn" href="<?php echo site_url("restaurant_type");?>"><i class="lni lni-arrow-left"></i><?=$this->lang->line('back') ?></a></div>
       
              </div>
              <?php 
					  if($this->session->flashdata('success_msg')){?>
					    <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  }
              
               if($this->session->flashdata('error_msg')){?>
                 <div style="color:red"><?php echo $this->session->flashdata('error_msg');?></div><?php  }
                  ?>
              <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url("restaurant_type/update");?>" class="form-horizontal">
                        <div class="page-content">
                            <div class="form-box">
                              <div class="row">
                                <div class="col-6">
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Name </label>
                       
                                        <input type="text" name="name" id="name" class="form-control" placeholder="Type "value=" <?=set_value('name') ? set_value('name'): $row->res_type_name; ?>" >
                                        <?php echo form_error('name', '<div class="error">', '</div>'); ?>
                                </div>
                                  
                               
                     </div>

                          </div>

                          <div class="modal-footer">
                          <input type="hidden" name="pri_id" value="<?=$row->res_type_id?>">
								<button type="submit" class="submit-primary">Save</button>
							</div>
                                      </div>
                                     
                                    
						
							</form>

              </div>
              </div></div>
      </main>
    </div>
  




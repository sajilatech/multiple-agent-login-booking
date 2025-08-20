
<main class="col-10 ">

          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start">Edit Hotel Category</h2>
                  <div class="float-end"><a class="btns back-btn" href="<?php echo site_url('hotel_category');?>"><i class="lni lni-arrow-left"></i>Back</a></div>
       
              </div>
              <?php 
					  if($this->session->flashdata('success_msg')){?>
					    <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  }
              
               if($this->session->flashdata('error_msg')){?>
                 <div style="color:red"><?php echo $this->session->flashdata('error_msg');?></div><?php  }
                  ?>
              <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url("hotel_category/update");?>" class="form-horizontal">
                        <div class="page-content">
                            <div class="form-box">
                              <div class="row">
                                <div class="col-6">
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Name </label>
                       
                                        
                                        <input type="text" name="hotel_category_name" id="hotel_category_name" class="form-control" placeholder="English"value=" <?=set_value('hotel_category_name')? set_value('hotel_category_name') : $row->hotel_category_name ?>" data-validation="required" >
                                        <?php echo form_error('hotel_category_name', '<div class="error">', '</div>'); ?>
                                </div>
							
                            
							  <div class="mb-3">
                                <label for="userfile_feature" class="form-label">Image</label>
                                <input type="file" class="form-control" id="userfile_logo" name="userfile_logo" data-validation-allowing="<?= $allowed_types ?>">
                                <img src="<?=base_url()?>../b2c/dev/uploads/hotel_category/<?=$row->hotel_category_image?>" width="50px;" height="50px;">
                            </div>
                               
                            <div class="mb-3">
                                <label for="featured-icons" class="form-label"><?= $this->lang->line('image') ?></label>
                             <input type="file" class="form-control" id="userfile_icon" name="userfile_icon" data-validation-allowing="svg">
<img src="<?=base_url('../b2c/dev/uploads/hotel_category_icons/' . $row->hotel_category_icons) ?>" width="50px" height="50px">
                            
                            </div>
                            
                             <div class="mb-3">
                                <label for="featured-icons" class="form-label"><?= $this->lang->line('image') ?>&nbsp;Dark</label>
                                <input type="file" class="form-control" id="userfile_icon2" name="userfile_icon2" data-validation-allowing="<?= $allowed_icons ?>">
                            <img src="<?= base_url('../b2c/dev/uploads/hotel_category_icons_dark/' . $row->hotel_category_icons_dark) ?>" width="50px;" height="50px;">
                            </div>
                          
                                    </div>
                   

                          </div>

                                      </div>
                                     
                                    
						  <div class="modal-footer">
                            <input type="hidden" name="pri_id" value="<?=$row->hotel_category_id?>">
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



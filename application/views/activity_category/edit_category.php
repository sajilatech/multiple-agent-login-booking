<main class="col-10 ">
          <div class="page-body">
  
              <div class="page-head">
        <h2 class="float-start"><?=$this->lang->line('activity') ?></h2>
                  <div class="float-end"><a class="btns back-btn" href="<?php echo site_url("activity_category/category");?>"><i class="lni lni-arrow-left"></i><?=$this->lang->line('back') ?></a></div>
       
              </div>
			 
              
              <div class="page-content">
           <div class="form-box">

            <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url("activity_category/update");?>"> 
      <?php 
					  if($this->session->flashdata('success_msg')){?>
					    <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  }
              
               if($this->session->flashdata('error_msg')){?>
                 <div style="color:red"><?php echo $this->session->flashdata('error_msg');?></div><?php  }
                  ?>
                  <div class="row">
					<div class="col-6">
                    <div class="mb-3">
                        <label for="title1" class="form-label"><?=$this->lang->line('category') ?> </label>
                       
                            <input type="text" name="category_name" id="category_name_<?=$category_id ?>" value="<?=set_value('category_name') ? set_value('category_name') : $row->activity_category_name ?>">
                                <?php echo form_error('category_name', '<div class="error">', '</div>'); ?>
                            </div>
                   
                            <div class="mb-3">
                                <label for="featured-image" class="form-label">Banner</label>
                                <input type="file" class="form-control" id="userfile_banner" name="userfile_banner" data-validation-allowing="<?= $allowed_types ?>">
                            <img src="<?=base_url()?>../b2c/dev/uploads/activity_category/<?=$row->activity_category_banner?>" width="50px;" height="50px;">
                            </div>
                              <div class="mb-3">
                                <label for="featured-image" class="form-label"><?= $this->lang->line('featured_image') ?></label>
                                   <input type="file" name="featured_image"  class="form-control" >
                                      <img src="<?=base_url()?>../b2c/dev/uploads/activity_cateogy_featured/<?=$row->activity_category_image?>" width="50px;" height="50px;">
                               
                            
                           
                            </div>
                            <div class="mb-3">
                                <label for="featured-icons" class="form-label"><?= $this->lang->line('image') ?></label>
                             <input type="file" class="form-control" id="userfile_icon" name="userfile_icon" data-validation-allowing="svg">
<img src="<?= base_url('../b2c/dev/uploads/activity_category_icons/' . $row->activity_category_icons) ?>" width="50px" height="50px">
                            
                            </div>
                            
                             <div class="mb-3">
                                <label for="featured-icons" class="form-label"><?= $this->lang->line('image') ?>&nbsp;Dark</label>
                                <input type="file" class="form-control" id="userfile_icon2" name="userfile_icon2" data-validation-allowing="<?= $allowed_icons ?>">
                            <img src="<?= base_url('../b2c/dev/uploads/activity_category_icons_dark/' . $row->activity_category_icon_dark) ?>" width="50px;" height="50px;">
                            </div>
						       <div class="modal-footer">
                               <input type="hidden" name="old_icon"  value="<?=$row->activity_category_icons?>">
                               <input type="hidden" name="old_icon2"  value="<?=$row->activity_category_icon_dark?>">
                                <input type="hidden" name="featured_image"  value="<?=$row->activity_category_image?>">
                                 
                               <input type="hidden" name="old_banner"  value="<?=$row->activity_category_banner?>">
                               <input type="hidden" name="type" id="type_<?=$category_id ?>" value="<?=$type ?>">
                               <input type="hidden" name="pri_id" id="pri_id_<?=$category_id ?>" value="<?=$category_id ?>">
							<button type="submit" class="submit-primary"><?=$this->lang->line('save') ?></button></div>
														
				</form>
                  </div>

              </div>
              </div></div>
      </main>
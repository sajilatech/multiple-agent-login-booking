

<main class="col-10 ">



          <div class="page-body">

  

              <div class="page-head">

                  <h2 class="float-start"> <?=$this->lang->line('edit'); ?>Event Category</h2>

                  <div class="float-end"><a class="btns back-btn" href="<?php echo site_url("event_category");?>"><i class="lni lni-arrow-left"></i><?=$this->lang->line('back') ?></a></div>

       

              </div>

              <?php 

					  if($this->session->flashdata('success_msg')){?>

					    <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  }

              

               if($this->session->flashdata('error_msg')){?>

                 <div style="color:red"><?php echo $this->session->flashdata('error_msg');?></div><?php  }

                  ?>

              <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url("event_category/update");?>" class="form-horizontal">

                        <div class="page-content">

                            <div class="form-box">

                              <div class="row">

                                <div class="col-6">

                                <div class="mb-3">

                                    <label for="title1" class="form-label"> Name </label>

                       

                                        <input type="text" name="name" id="name" class="form-control" placeholder="English"value=" <?=set_value('name') ? set_value('name'): $row->event_category_name; ?>" >

                                        <?php echo form_error('name', '<div class="error">', '</div>'); ?>

                                </div>

                                <div class="mb-3">
                    <label for="userfile_feature" class="form-label"> <?= $this->lang->line('featured_image') ?></label>
                    <input type="file" class="form-control" id="featured_image" name="userfile"   data-validation-allowing="<?= $allowed_types ?>">
                    <img src="<?= base_url().$imagepath.$row->event_category_image  ?>" width="50px" height="50px">
                  </div>
               
                <div class="mb-3">
                    <label for="userfile_icon" class="form-label"><?= $this->lang->line('image') ?> icons </label>
                    <input type="file" class="form-control" id="userfile_icon" name="userfile_icon" data-validation-allowing="<?=$allowed_icons ?>">
                    <img src="<?= base_url().$iconpath.$row->event_category_icons  ?>" width="50px" height="50px">
                  </div> 

                               

                     </div>



                          </div>



                          <div class="modal-footer">

                          <input type="hidden" name="pri_id" value="<?=$row->event_category_id?>">

								<button type="submit" class="submit-primary">Save</button>

							</div>

                                      </div>

                                     

                                    

						

							</form>



              </div>

              </div></div>

      </main>

    </div>

  










<main class="col-10 ">



          <div class="page-body">

  

              <div class="page-head">

                  <h2 class="float-start"><?=$this->lang->line('add'); ?><?=$title?></h2>

                  <div class="float-end"><a class="btns back-btn" href="<?=site_url("cuisines");?>"><i class="lni lni-arrow-left"></i><?=$this->lang->line('back') ?></a></div>

       

              </div>

              <?php 

					  if($this->session->flashdata('success_msg')){?>

					    <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  }

              

               if($this->session->flashdata('error_msg')){?>

                 <div style="color:red"><?php echo $this->session->flashdata('error_msg');?></div><?php  }

                  ?>

              <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url("cuisines/insert");?>" class="form-horizontal">

                        <div class="page-content">

                            <div class="form-box">

                              <div class="row">

                                <div class="col-6">

                                <div class="mb-3">

                                    <label for="title1" class="form-label"> Name </label>

                       

                                        <input type="text" name="name" id="name" class="form-control" placeholder="English"value="<?=set_value('name') ?>" >

                                        <?=form_error('name', '<div class="error">', '</div>'); ?>

                                </div>

                                <div class="mb-3">
                                    <label for="userfile_feature" class="form-label"> <?= $this->lang->line('featured_image') ?></label>
                                    <input type="file" class="form-control" id="featured_image" name="userfile"   data-validation-allowing="<?= $allowed_types ?>">
                                </div>
               
               
  <div class="mb-3">
                    <label for="userfile_icon" class="form-label"><?= $this->lang->line('image') ?> icons </label>
                    <input type="file" class="form-control" id="userfile_icon" name="userfile_icon" data-validation-allowing="<?= $allowed_icons ?>">
                </div>
                <div class="mb-3">
                    <label for="userfile_icon" class="form-label"><?= $this->lang->line('image') ?> icons Dark</label>
                    <input type="file" class="form-control" id="userfile_icon2" name="userfile_icon2" data-validation-allowing="<?= $allowed_icons ?>">
                </div>
                          </div>



                          <div class="modal-footer">

                          

								<button type="submit" class="submit-primary">Save</button>

							</div>

                                      </div>

                                     

                                    

						

							</form>



              </div>

              </div></div>

      </main>

    </div>

  






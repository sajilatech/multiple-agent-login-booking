
<main class="col-10 ">

          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start">Add <?=$title?></h2>
                  <div class="float-end"><a class="btns back-btn" href="<?php echo site_url('ads');?>"><i class="lni lni-arrow-left"></i>Back</a></div>
       
              </div>
              <?php 
					  if($this->session->flashdata('success_msg')){?>
					    <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  }
              
               if($this->session->flashdata('error_msg')){?>
                 <div style="color:red"><?php echo $this->session->flashdata('error_msg');?></div><?php  }
                  ?>
              <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url("ads/insert");?>" class="form-horizontal">
                        <div class="page-content">
                            <div class="form-box">
                              <div class="row">
                                <div class="col-6">
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Title </label>
                       
                                        <input type="text" name="ad_title" id="ad_title" class="form-control" placeholder="English"value=" <?=set_value('ad_title'); ?>" >
                                        <?php echo form_error('ad_title', '<div class="error">', '</div>'); ?>
                                </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Link </label>
                       
                                        <input type="text" name="ad_link" id="ad_link" class="form-control" placeholder="English"value=" <?=set_value('ad_link'); ?>" >
                                        <?php echo form_error('ad_link', '<div class="error">', '</div>'); ?>
                           
                                </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Module </label>
                       
                                    <select name="ad_module" class="selectbox" data-validation="required" onChange="active(this.value,'<?=site_url('ads/ajax_priority_input')?>','divpriority', '');">
                                        <option value="">--Select--</option>
                                        <?php foreach($module_array as $module){?>
                                        <option value="<?=$module['type']?>"><?=$module['type']?></option>
                                        <?php }?>
                                    </select>
                                        <?php echo form_error('ad_module', '<div class="error">', '</div>'); ?>
                           
                                </div>

                                <div class="mb-3" id="divpriority">
                                    <div id="divproritysms"></div>
                                    <label for="title1" class="form-label"> Priority </label>
                       
                                        <input type="text" name="ad_priority" height="50px;" width="50px;" class="form-control" placeholder="Priority" value="<?=set_value('ad_priority'); ?>"  onkeyup="return checkPriority(this.value, '0','0')" >
                                        <?php echo form_error('ad_priority', '<div class="error">', '</div>'); ?>
                           
                       
							           
                                </div>
                                <div class="mb-3">
                                    <label for="name" class="form-label">Image</label>
									                  <input type="file" name="userfile" class="form-control" data-validation="required">
                                  </div>
                   
                            
                                      </div>
                                     
                                    
						  <div class="modal-footer">
								<button type="submit" class="submit-primary">Save</button>
							</div>
							</form>

              </div>
              </div></div>
      </main>
    </div>
  
<script>
    function checkPriority(pri_value, module_name, primary_key) {
    $.ajax({
        url: "<?= site_url('ads/check_priority') ?>",
        type: "POST",
        data: { 
            'priority_value': pri_value, 
            'module_name': module_name, 
            'primary_key': primary_key 
        },
        dataType: "json",
        success: function (response) {
            if (response.status === 'success') {
                console.log("Success:", response.message);
                $("#divproritysms").html(`<span style="color:green;">${response.message}</span>`);
            } else {
                console.error("Error:", response.message);
                $("#divproritysms").html(`<span style="color:red;">${response.message}</span>`);
            }
           
            
        },
        error: function (xhr, status, error) {
            console.error("AJAX Error:", error);
            $("#divproritysms").html(`<span style="color:red;">An error occurred while processing your request.</span>`);
        }
    });
}
function active(str,url,div)
{
  
        $.ajax({

            url: url,
            type: "POST",
            data: {'by_id': str},
            dataType: "html",
            success: function(response){ 
                $("#"+div).html(response);


            }

            
        });
  }
    </script>



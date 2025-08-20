
<main class="col-10 ">

          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start">Edit <?=$title?></h2>
                  <div class="float-end"><a class="btns back-btn" href="<?php echo site_url('ads/index');?>"><i class="lni lni-arrow-left"></i>Back</a></div>
       
              </div>
              <?php 
					  if($this->session->flashdata('success_msg')){?>
					    <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  }
              
               if($this->session->flashdata('error_msg')){?>
                 <div style="color:red"><?php echo $this->session->flashdata('error_msg');?></div><?php  }
                  ?>
              <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url("ads/update");?>" class="form-horizontal">
                        <div class="page-content">
                            <div class="form-box">
                              <div class="row">
                                <div class="col-6">
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Title </label>
                       
                                        <input type="text" name="ad_title" id="ad_title" class="form-control" placeholder="English"value=" <?=set_value('ad_title') ? set_value('ad_title'): $row->ad_title; ?>" >
                                        <?php echo form_error('ad_title', '<div class="error">', '</div>'); ?>
                                </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Link </label>
                       
                                        <input type="text" name="ad_link" id="ad_link" class="form-control" placeholder="English"value=" <?=set_value('ad_link') ? set_value('ad_link') : $row->ad_link; ?>" >
                                        <?php echo form_error('ad_link', '<div class="error">', '</div>'); ?>
                           
                                </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Module </label>
                       
                                      <select name="ad_module" class="selectbox" data-validation="required">
                                        <?php foreach($module_array as $module){?>
                                          <option value="<?=$module['type']?>"><?=$module['type']?></option>
                                        <?php }?>
                                    </select>
        
                                        <?php echo form_error('agent_phone', '<div class="error">', '</div>'); ?>
                           
                                </div>

                                <div class="mb-3"> <div id="divproritysms"></div>
                                    <label for="title1" class="form-label"> Priority </label>
                       
                                        <input type="text" name="ad_priority" id="ad_priority" class="form-control" placeholder="English"value=" <?=set_value('ad_priority') ? set_value('ad_priority') : $row->ad_priority; ?>"  onkeyup="return checkPriority(this.value, '<?= htmlspecialchars($row->ad_module, ENT_QUOTES) ?>','<?=$row->ad_id?>')" >
                                        <?php echo form_error('ad_priority', '<div class="error">', '</div>'); ?>
                           
                       
							           
                                </div>
                                <div class="mb-3">
                                <label for="userfile_feature" class="form-label">Image</label>
                                <input type="file" class="form-control" id="userfile" name="userfile" data-validation-allowing="<?= $allowed_types ?>">
                               
                                 <img src="<?= base_url() ?><?=$image_path?><?=$row->ad_image?>" width="50" height="50" alt="" style="display: inline-block; margin-right: 5px;">
                            </div>
                                                             
                                    
						  <div class="modal-footer">
                            <input type="hidden" name="pri_id" value="<?=$row->ad_id?>">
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
            setTimeout(function () {
                location.reload(); 
            }, 2000); 
            
        },
        error: function (xhr, status, error) {
            console.error("AJAX Error:", error);
            $("#divproritysms").html(`<span style="color:red;">An error occurred while processing your request.</span>`);
        }
    });
}
</script>


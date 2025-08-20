
<main class="col-10 ">

          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start">Add Tax</h2>
                  <div class="float-end"><a class="btns back-btn" href="<?php echo site_url('company');?>"><i class="lni lni-arrow-left"></i>Back</a></div>
       
              </div>
              <?php 
					  if($this->session->flashdata('success_msg')){?>
					    <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  }
              
               if($this->session->flashdata('error_msg')){?>
                 <div style="color:red"><?=$this->session->flashdata('error_msg');?></div><?php  }
                  ?>
              <form role="form" method="post" enctype="multipart/form-data" action="<?=site_url("taxation/insert");?>" class="form-horizontal">
                        <div class="page-content">
                            <div class="form-box">
                              <div class="row">
                                <div class="col-6">
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Percentage </label>
                       
                                        <input type="text" name="percentage" id="percentage" class="form-control" placeholder="English"value=" <?=set_value('percentage'); ?>" data-validation="required" >
                                        <?php echo form_error('percentage', '<div class="error">', '</div>'); ?>
                                </div>
                              
                                <div class="mb-3">
                                  <label for="title1" class="form-label"> Select Modules </label>

                                  <select name="modules"  class="form-control" >
                                  <option value="">---Select--</option>         
                                  <?php foreach($modules_listing_array as $mod){?>
                                            <option value="<?=$mod['id']?>"><?=$mod['type']?></option>
                                          <?php } ?>
                                           </select>
                                  
                                      <?=form_error('modules', '<div class="error">', '</div>'); ?>
                                  </div>
                                  <div class="mb-3" >
                                  <label for="title1" class="form-label"> Select Company </label>

                                                <select name="agent_id"  class="form-control" >
                                                <option value="">---Select--</option>         
                                                <?php foreach($agent_rows as $agent){?>
                                                        <option value="<?=$agent->agent_id?>"><?=$agent->agent_name?></option>
                                                        <?php } ?>
                                                        </select>

                                                    <?=form_error('agent_id', '<div class="error">', '</div>'); ?>
                                  </div>
                               
                              
                          
                                    </div>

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
    function ajax_display(id, url, div){ 
    $.ajax({
    type: 'POST',
    url: url,
    data: { 'by_id': id, 'mod': div },  
    dataType: "html",
    success: function(data) {
        $("#div_" + div).html(data);
    },
    error: function(xhr, status, error) {
        console.log("Error: " + error); 
    }
});
    }
    </script>



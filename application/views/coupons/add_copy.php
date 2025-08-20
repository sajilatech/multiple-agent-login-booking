
<main class="col-10 ">



          <div class="page-body">

  

              <div class="page-head">

                  <h2 class="float-start"><?=$this->lang->line('add'); ?><?=$title?></h2>

                  <div class="float-end" ><a class="btns back-btn" href="<?=site_url("coupons");?>"><i class="lni lni-arrow-left"></i><?=$this->lang->line('back') ?></a></div>

              </div>

              <?php 

					  if($this->session->flashdata('success_msg')){?>

					    <div style="color:green"><?=$this->session->flashdata('success_msg');?></div><?php  }

              

               if($this->session->flashdata('error_msg')){?>

                 <div style="color:red"><?=$this->session->flashdata('error_msg');?></div><?php  }

                  ?>

              <form role="form" method="post" enctype="multipart/form-data" action="<?=site_url("coupons/insert");?>" class="form-horizontal">

                        <div class="page-content">

                            <div class="form-box">

                              <div class="row">

                                <div class="col-6">
                                     <div class="mb-3">
                                  <label for="title1" class="form-label"> Select Modules </label>

                                  <select name="modules"  class="form-control" onchange="ajax_display(this.value,'<?=site_url('coupons/ajax_modules')?>','modules')">
                                  <option value="">---Select--</option>         
                                  <?php foreach($modules_listing_array as $mod){ print_r($mod);
                                      if($mod['id']=='1'){
                                  ?>
                                            <option value="<?=$mod['id']?>"><?=$mod['type']?></option>
                                          <?php } } ?>
                                           </select>
                                  
                                      <?=form_error('modules', '<div class="error">', '</div>'); ?>
                                  </div>
                                  <?php if($admin['admin_type']=='admin'){?>
                                <div class="mb-3">
                                  <label for="title1" class="form-label"> Company/Agent </label>

                                  <select name="agent_id"  class="form-control" >
                                  <option value="">---Select--</option>         
                                  <?php foreach($agent_rows as $row){?>
                                            <option value="<?=$row->agent_id?>"><?=$row->agent_name?></option>
                                          <?php } ?>
                                           </select>
                                  
                                      <?=form_error('agent_id', '<div class="error">', '</div>'); ?>
                                  </div>
                                  <?php }?>
                                  <div class="mb-3" >
                                    <div id="div_modules"></div>
                                  </div>
                                <div class="mb-3">

                                    <label for="title1" class="form-label"> No of Coupons </label>
                                   
                                    
                                        <input type="number" name="no_coupons" id="no_coupons" class="form-control" placeholder="No. Of Coupons"value="<?=set_value('no_coupons') ?>" >
                                     
                                        <?=form_error('no_coupons', '<div class="error">', '</div>'); ?>
                                    </div>
                                    
                                      <div class="mb-3">
                                        <label for="discount_type" class="form-label">Discount Type</label>
                                          <select name="discount_type"  class="form-control">
                                           <?php foreach($discount_type_array as $mod){?>
                                            <option value="<?=$mod['id']?>"><?=$mod['type']?></option>
                                          <?php } ?>
                                           </select>
                                          <?=form_error('discount_type', '<div class="error">', '</div>'); ?>
                                    </div>
                                    <div class="mb-3">

                                              <label for="title1" class="form-label"> Discount Value </label>

                                                  <input type="number" name="discount_value" id="discount_value" class="form-control" placeholder="Discount value"value="<?=set_value('code') ?>" >
                                                  <?=form_error('discount_value', '<div class="error">', '</div>'); ?>

                                        </div>
                                         <div class="mb-3">

                                        <label for="title1" class="form-label">No. of  Usage  </label>
                                        <select name="no_times_use"  class="form-control">
                                            <option value="">--Select--</option>
                                           <?php foreach($no_times_use_array as $mod){?>
                                            <option value="<?=$mod['id']?>"><?=$mod['type']?></option>
                                          <?php } ?>
                                           </select>

                                            
                                            
                                            <?=form_error('no_times_use', '<div class="error">', '</div>'); ?>

                                        </div>
                                        <div class="mb-3">

                                        <label for="title1" class="form-label">  Limit </label>

                                            <input type="number" name="limit" id="limit" class="form-control" placeholder="Limit"value="<?=set_value('limit') ?>" >
                                            <?=form_error('limit', '<div class="error">', '</div>'); ?>

                                        </div>
                                <div class="mb-3">
                          
                                      <label for="name" class="form-label">Description </label>
                                      <textarea  name="description" class="form-control"  data-validation="required"><?php echo set_value('description'); ?></textarea>
                                    <?=form_error('description', '<div class="error">', '</div>'); ?>
                              </div>
               
                              <div class="mb-3">
                              <label for="title1" class="form-label"> Expiry Date </label>
                                   
                                   <div class="row">
                                       <!--<div class="col">-->
                                       <!--    <input type="text" name="start_date" class="form-control datepicker" id="datepick"  placeholder="Start Date" data-validation="required">-->
                                       <!--    <?php echo form_error('start_date', '<div class="error">', '</div>'); ?>-->
                                       <!--</div>-->
                                       <div class="col">
                                          <input type="text" name="expiry_date" class="form-control datepicker" placeholder="End Date" data-validation="required">
                                           <?php echo form_error('expiry_date', '<div class="error">', '</div>'); ?>
                                       </div>
                                   </div>
                      
                     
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





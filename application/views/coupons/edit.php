<div class="ox-dashboard">
  <!-- Main Content -->
  <div class="container ">
    <div class="row align-items-center mb-3">
      <div class="col-md-6 d-flex align-items-center">
        <div class="page-head mb-0">
          <h2 class="mb-0"><?= $this->lang->line('add'); ?><?= $title ?></h2>
        </div>
      </div>
      <div class="col-md-6 d-flex justify-content-end align-items-center">
        <a href="<?= site_url("coupons"); ?>"><button class="btn btn-outline">
            <i class="fa fa-chevron-left"></i>
          </button>
        </a>
      </div>
    </div>
    <div class="page-body">
       <?php $this->load->view('layout/session_message'); ?>
      <form role="form" method="post" enctype="multipart/form-data" action="<?= site_url("coupons/update"); ?>"
        class="form-horizontal">
        <div class="page-content">
          <div class="form-box">
            <div class="row">
              <div class="col-6">
                <div class="mb-3">
                  <label for="title1" class="form-label"> Select Modules </label>
                  <select name="modules" class="form-control"
                    onchange="ajax_display(this.value,'<?= site_url('coupons/ajax_modules') ?>','modules')">
                    <option value="">---Select--</option>
                    <?php foreach ($modules_listing_array as $mod) { 
                         if($mod['id']=='1'){
                    ?>
                      <option value="<?= $mod['id'] ?>" <?php if($mod['id'] == $coupon_row->modules){echo 'selected';}?>><?= $mod['type'] ?></option>
                    <?php } 
                    }?>
                  </select>
                  <?= form_error('modules', '<div class="error">', '</div>'); ?>
                </div>
                <?php if($coupon_row->modules=='1'){?>

     


                            <select name="activity"  class="form-control"   data-validation="required">
                             <option value="">--select--</option>
                              <option value="0">All Activity</option>
                             <?php foreach($activity_rows as $rows){ 
                                $name_arr=json_decode($rows->activity_title,true);
                                $name_arr=$name_arr[0];
                                ?>
                                <option value="<?=$rows->activity_id ?>"  <?php if($rows->activity_id== $row->module_primary_id){echo 'selected';}?>><?=$name_arr['english']?></option>
                              <?php } ?>
                             </select>
                             
                        
                     <?php }?>
                <?php if ($admin['admin_type'] == 'admin') { ?>
                  <div class="mb-3">
                    <label for="title1" class="form-label"> Company/Agent </label>
                    <select name="agent_id" class="form-control">
                      <option value="">---Select--</option>
                      <?php foreach ($agent_rows as $row) { ?>
                        <option value="<?= $row->agent_id ?>" <?php if($mod['id'] == $coupon_row->modules){echo 'selected';}?>><?= $row->agent_name ?></option>
                      <?php } ?>
                    </select>
                    <?= form_error('agent_id', '<div class="error">', '</div>'); ?>
                  </div>
                <?php } ?>
                <div class="mb-3">
                  <div id="div_modules"></div>
                </div>
                 <div class="mb-3">

                                    <label for="title1" class="form-label">Coupon Code </label>
                                   
                                    
                                        <input type="text" name="coupon_code" id="coupon_code" class="form-control" placeholder="English"value="<?=set_value('coupon_code') ? set_value('coupon_code'): $row->coupon_code ?>" >
                                     
                                        <?=form_error('no_coupons', '<div class="error">', '</div>'); ?>
                                    </div>
                 <div class="mb-3">
                                        <label for="discount_type" class="form-label">Discount Type</label>
                                          <select name="discount_type"  class="form-control">
                                           <?php foreach($discount_type_array as $mod){?>
                                            <option value="<?=$mod['id']?>" <?php if($mod['id']==$coupon_row->discount_type){echo 'selected';}?>><?=$mod['type']?></option>
                                          <?php } ?>
                                           </select>
                                          <?=form_error('discount_type', '<div class="error">', '</div>'); ?>
                                    </div>
                                    <div class="mb-3">

                                              <label for="title1" class="form-label"> Discount Value </label>

                                                  <input type="text" name="discount_value" id="discount_value" class="form-control" placeholder="English"value="<?=set_value('discount_value')? set_value('discount_value') : $coupon_row->discount_value ?>" >
                                                  <?=form_error('discount_value', '<div class="error">', '</div>'); ?>

                                        </div>
                                         <div class="mb-3">

                                        <label for="title1" class="form-label">No. of  Usage  </label>
                                        <select name="no_times_use"  class="form-control">
                                            <option value="">--Select--</option>
                                           <?php foreach($no_times_use_array as $mod){?>
                                            <option value="<?=$mod['id']?>" <?php if($mod['id'] == $row->no_times_use){echo 'selected';}?>><?=$mod['type']?></option>
                                          <?php } ?>
                                           </select>

                                            
                                            
                                            <?=form_error('no_times_use', '<div class="error">', '</div>'); ?>

                                        </div>
                                        <div class="mb-3">

                                        <label for="title1" class="form-label">  Limit </label>

                                            <input type="text" name="limit" id="limit" class="form-control" placeholder="English"value="<?=set_value('limit')? set_value('limit'): $row->limit ?>" >
                                            <?=form_error('limit', '<div class="error">', '</div>'); ?>

                                        </div>
                                <div class="mb-3">
                          
                                      <label for="name" class="form-label">Description </label>
                                      <textarea  name="description" class="form-control"  data-validation="required"> <?=set_value('description')? set_value('description') : $coupon_row->description ?></textarea>
                                    <?=form_error('description', '<div class="error">', '</div>'); ?>
                              </div>

                <div class="mb-3">
                  <label for="title1" class="form-label"> Expiry Date </label>

                  <div class="row">
                   
                    <div class="col">
                      <input type="text" name="expiry_date" class="form-control datepicker" placeholder="End Date"  value="<?=set_value('expiry_date')? set_value('expiry_date'): $row->expiry_date ?>"
                        data-validation="required">
                      <?php echo form_error('expiry_date', '<div class="error">', '</div>'); ?>
                    </div>
                  </div>
                </div>
              </div>
              <div class="d-flex justify-content-end gap-2 mb-3 ">
                <a href="<?php echo site_url("ma_activity"); ?>"><button type="button"
                    class="btn btn-outline-secondary">Cancel</button></a>
                      <input type='hidden' value="<?=$row->coupon_code_id?>" name="coupon_code_id"?>
                              <input type='hidden' value="<?=$row->coupon_id?>" name="coupon_id"?>
                <button type="submit" class="btn  btn-save oryx-primary">Save</button>
              </div>
            </div>
      </form>
    </div>
  </div>
</div>
</div>
</div>
<script>
  function ajax_display(id, url, div) {
    $.ajax({
      type: 'POST',
      url: url,
      data: { 'by_id': id, 'mod': div },
      dataType: "html",
      success: function (data) {
        $("#div_" + div).html(data);
      },
      error: function (xhr, status, error) {
        console.log("Error: " + error);
      }
    });
  }
</script>
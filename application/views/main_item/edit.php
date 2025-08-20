<main class="col-10 ">

          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start"><?=$this->lang->line('edit'); ?> <?=$type?></h2>
                  <div class="float-end"><a class="btns back-btn" href="<?php echo site_url('main_item/'.$type);?>"><i class="lni lni-arrow-left"></i>Back</a></div>
       
              </div>
              <?php 
					  if($this->session->flashdata('success_msg')){?>
					    <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  }
              
               if($this->session->flashdata('error_msg')){?>
                 <div style="color:red"><?php echo $this->session->flashdata('error_msg');?></div><?php  }
                  ?>
<?php if($type=='category'){?>
    <form role="form" method="post" enctype="multipart/form-data" action="<?=base_url('main_item/update/');?>" class="form-horizontal">
    <div class="page-content">
        <div class="form-box container">
       
            <div class="row">
                <div class="col-md-6">
                   
                <div class="mb-3">
                                  <label for="title1" class="form-label"><?=$this->lang->line('category'); ?> </label>
                        
                                <input type="text" name="category_name" id="category_name" class="form-control" placeholder="English"value="<?=set_value('category_name') ? set_value('category_name'): $row->tv_category_name ?>" >
                               <div id="message" style="margin-bottom: 10px;"></div>
                            </div>
                            <div class="mb-3">
                    <label for="userfile_feature" class="form-label">Image</label>
                    <input type="file" class="form-control" id="userfile_banner" name="userfile_banner" data-validation-allowing="<?= $allowed_types ?>">
                    <img src="<?=base_url()?><?=$image_path?><?=$row->tv_category_image?>" widht="50px;" height="50px;">
                </div>
                    <!-- Save Button -->
                    <div class="mb-3">
                        
                        <input type="hidden" value="<?=$row->tv_category_image?>"name="old_image" >
                        <input type="hidden" value="<?=$pri_id?>"name="pri_id" >
                        <input type="hidden" value="<?=$type?>"name="type" >
                    <button type="submit" class="submit-primary" ><?=$this->lang->line('save'); ?></button>
                   
                      
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<?php }
if($type=='sub_category'){?>
<form role="form" method="post" enctype="multipart/form-data" action="<?=base_url('main_item/update/');?>" class="form-horizontal">
    <div class="page-content">
        <div class="form-box container">
        
            <div class="row">
                <div class="col-md-6">
                    <!-- Category Selection -->
                    
                    
                    <div class="mb-3">
                                    <label for="title1" class="form-label"><?=$this->lang->line('category'); ?> </label>
                                    <select name="category" id="category" class="selectbox" data-validation="required">
                                            <option value=""><?=$this->lang->line('category'); ?></option>
                                            <?php foreach($category_rows as $raw){?>
                                            <option value="<?php echo $raw->tv_category_id;?>">
                                            <?php echo $raw->tv_category_name;?></option>
                                                <?php } ?>
            						            </select> 
                                
                                  <?php echo form_error('category', '<div class="error">', '</div>'); ?>
                           
                                </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"><?=$this->lang->line('sub_category'); ?> </label>
                       
                                  <input type="text" name="sub_category_name" id="sub_category_name" class="form-control" placeholder="English"value=" <?=set_value('sub_category_name'); ?>" >
                                  <div id="message" style="margin-bottom: 10px;"></div>
                           
                                </div>

                    <!-- Save Button -->
                    <div class="mb-3">
                    <input type="hidden" value="<?=$pri_id?>"name="pri_id" >
                    <input type="hidden" value="<?=$type?>"name="type" >
                    <button type="submit" class="submit-primary" ><?=$this->lang->line('save'); ?></button>
                      
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<?php }
if($type=='model'){?>
 <form role="form" method="post" enctype="multipart/form-data" action="<?=base_url('main_item/update/');?>"class="form-horizontal">
    <div class="page-content">
        <div class="form-box container">
      
            <div class="row">
                <div class="col-md-6">
                    <!-- Category Selection -->
                    <div class="mb-3">
                        <label for="category" class="form-label">inactive</label>
                        <select name="category" id="category" class="form-select" data-validation="required" 
                                onchange="get_select_options('<?php echo site_url('main_item/get_options')?>', this.value, 'divSubcategory', 'subcategory');">
                            <option value=""><?=$this->lang->line('category'); ?></option>
                            <?php foreach($category_rows as $raw){ ?>
                                <option value="<?php echo $raw->tv_category_id; ?>">
                                    <?php echo $raw->tv_category_name; ?>
                                </option>
                            <?php } ?>
                        </select>
                        <?php echo form_error('category', '<div class="error">', '</div>'); ?>
                    </div>
                    
                    <!-- Subcategory Selection -->
                    <div class="mb-3">
                        <label for="subcategory" class="form-label"><?=$this->lang->line('sub_category'); ?></label>
                        <div id="divSubcategory">
                            <select name="sub_category" id="sub_category" class="form-select" data-validation="required">
                                <option value=""><?=$this->lang->line('sub_category'); ?></option>
                            </select>
                        </div>
                        <div id="message_subc" style="margin-bottom: 10px;"></div>
                    </div>

                    <!-- Vehicle Model Input -->
                    <div class="mb-3">
                        <label for="model_name" class="form-label"><?=$this->lang->line('model_name'); ?></label>
                        <input type="text" name="model_name" id="model_name" class="form-control" placeholder="Enter model name" 
                               value="<?= set_value('model_name'); ?>">
                        <div id="message_model" style="margin-bottom: 10px;"></div>
                    </div>

                    <!-- Save Button -->
                    <div class="mb-3">
                    <input type="hidden" value="<?=$pri_id?>"name="pri_id" >
                    <input type="hidden" value="<?=$type?>"name="type" >
                        <button type="submit" class="submit-primary" ><?=$this->lang->line('save'); ?></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<?php }
if($type=='transport'){?>

<form role="form" method="post" enctype="multipart/form-data" action="<?=base_url('main_item/update/');?>" class="form-horizontal">
    <div class="page-content">
        <div class="form-box container">
        
            <div class="row">
                <div class="col-md-6">
                   
                <div class="mb-3">
                        <label for="title1" class="form-label"><?=$this->lang->line('type_name'); ?> </label>
                       
                                <input type="text" name="category_name" id="category_name" class="form-control" placeholder="English"value=" <?=set_value('category_name')? set_value('category_name'): $row->transport_type_name  ?>" >
                                <?php echo form_error('category_name', '<div class="error">', '</div>'); ?>
                          
                       
							       <div id="message" style="margin-bottom: 10px;"></div>
                    </div>

                    <!-- Save Button -->
                    <div class="mb-3">
                    <input type="hidden" value="<?=$pri_id?>"name="pri_id" >
                    <input type="hidden" value="<?=$type?>"name="type" >
                    <button type="submit" class="submit-primary"  ><?=$this->lang->line('save'); ?></button>
                    
                      
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<?php }
?>

</div>
              </div></div>
      </main>
    </div>

    <script>
         function get_select_options(url, id, div, type){
   
   $.ajax({

     url: url,
     type: "POST",
     data: {'pri_id': id, 'type': type},
     dataType: "html",
     success: function(response){ 
       $("#" + div).html(response);


     }

   });
 }
 </script>
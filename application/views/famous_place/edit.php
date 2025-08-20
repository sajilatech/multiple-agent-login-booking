
<main class="col-10 ">

          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start"> <?=$this->lang->line('edit'); ?><?=$this->lang->line('famous_place'); ?></h2>
                  <div class="float-end"><a class="btns back-btn" href="<?php echo site_url("famous_place");?>"><i class="lni lni-arrow-left"></i><?=$this->lang->line('back') ?></a></div>
       
              </div>
              <?php 
					  if($this->session->flashdata('success_msg')){?>
					    <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  }
              
               if($this->session->flashdata('error_msg')){?>
                 <div style="color:red"><?php echo $this->session->flashdata('error_msg');?></div><?php  }
                  ?>
              <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url("famous_place/update");?>" class="form-horizontal">
                        <div class="page-content">
                            <div class="form-box">
                              <div class="row">
                                <div class="col-6">
                                <div class="mb-3"><?php  $name_arr=json_decode($row->name,true);
                                                            $name_english=$name_arr[0]['english'];
                                                            $name_arab=$name_arr[0]['arabic'];
                                                             $desc_arr=json_decode($row->description,true);
                            $desc_english=$desc_arr[0]['english'];
                            $desc_arab=$desc_arr[0]['arabic'];
                                                            
                                                            ?>
                                    <label for="title1" class="form-label"> Name </label>
                       
                                          <div class="row">
                            <div class="col">
                                <input type="text" name="name_eng" id="name_eng" class="form-control" placeholder="English"value="<?=set_value('name_eng') ? set_value('name_eng') :$name_english ?>" data-validation="required">
                                <?php echo form_error('name_eng', '<div class="error">', '</div>'); ?>
                            </div>
                            <div class="col">
                                <input type="name_arab" name="name_arab" id="title_arab" class="form-control" placeholder="Arabic" value="<?=set_value('name_arab') ? set_value('name_arab') :$name_arab ?>" data-validation="required" >
                                <?php echo form_error('name_arab', '<div class="error">', '</div>'); ?>
                            </div>
                                </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Area </label>
                       
                                        <input type="text" name="area" id="area" class="form-control" placeholder="English"value=" <?=set_value('area') ? set_value('area'): $row->area; ?>" data-validation="required" >
                                        <?php echo form_error('area', '<div class="error">', '</div>'); ?>
                                </div>
                                <div class="mb-3"> <?php $selected_place_type=$row->type?>
							      <label for="select" class="form-label">Type</label>
                                    <select name="type" class="selectbox" data-validation="required">
                                            <option value="">Select Type</option>
                                            <?php foreach($type as $raw){?>
                                            <option value="<?php echo $raw->fplace_type_id;?>"  <?php if($raw->fplace_type_id== $selected_place_type){ echo "selected";}?>>
                                            <?php echo $raw->fplace_type_name;?></option>
                                                <?php } ?>
            						</select>    
							  
						    </div>

                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Lattitude </label>
                       
                                        <input type="text" name="latti" id="latti" class="form-control" placeholder="English"value="<?=set_value('latti') ? set_value('latti'): $row->lat ?>" data-validation="required">
                                        <?php echo form_error('latti', '<div class="error">', '</div>'); ?>
                           
                                </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Longitude </label>
                       
                                        <input type="text" name="lng" id="lng" class="form-control" placeholder="English"value=" <?=set_value('lng') ? set_value('lng'): $row->lng ?>" data-validation="required" >
                                        <?php echo form_error('lng', '<div class="error">', '</div>'); ?>
                           
                                </div>
                   
                        <div class="mb-3">
                                   
                                    <div class="row">
                                        <div class="col">
                                              <label for="name" class="form-label">Opening</label>
                                              <input type="time" id="opening" name="opening" value="<?=$row->opening_time?>" class="form-control" data-validation="required">
                                        <?php echo form_error('opening', '<div class="error">', '</div>'); ?>
                                        </div>
                                        <div class="col">  <label for="name" class="form-label">Closing</label>
                                            <input type="time" id="closing" name="closing" value="<?=$row->closing_time?>" class="form-control" data-validation="required">
                                        <?php echo form_error('closing', '<div class="error">', '</div>'); ?>
                                        </div>
                                    </div>
                       
							        
                                </div>
                      
                                <div class="mb-3">
                                    <label for="name" class="form-label">Image</label>
									                  <input type="file" name="userfile" class="form-control">
                                                      <img src="<?=base_url()?>../b2c/dev/uploads/famous_place/<?=$row->img?>" width="50px;" height="50px;" >
                                  </div>
                                  
                                    <div class="mb-3">
                           
                                      <label for="name" class="form-label">Description English</label>
                                      <textarea  name="description_eng" class="form-control" ><?=set_value('description_eng') ? set_value('description_eng') : $desc_english ?></textarea>
									 
												<?php echo form_error('description_eng', '<div class="error">', '</div>'); ?>
                                      </div>
                                  
                              <div class="mb-3">
                                      <label for="name" class="form-label">Description Arabic</label>
                                      <textarea  name="description_arab" class="form-control" data-validation="required"><?=set_value('description_arab') ? set_value('description_arab') : $desc_arab; ?></textarea>
									 
												<?php echo form_error('description_arab', '<div class="error">', '</div>'); ?>
                  
                                  </div>
                                    
                                  
                                <div class="mb-3"><?php $features_json = $row->amenities;
                        $features_arr = json_decode($features_json, true); 
                        ?>
                        <label for="title1" class="form-label"><?=$this->lang->line('features') ?> </label>
                    
                        <div id="dynamic-form">  <button type="button" class="add-btn">+</button>
                            
                                    <?php if($features_arr){
                                    foreach($features_arr as $f){?>
                                    <div class="input-group" >
                                        <input type="text" name="features_eng[]" placeholder="Enter text" class="form-control" value="<?=$f['english']?>" data-validation="required">
                                        <input type="text" name="features_arab[]" placeholder="Enter text" class="form-control" value="<?=$f['arabic']?>" data-validation="required">
                                        <button type="button" class="delete-btn">−</button>
                                    </div>
                                        
                                     <?php } }
                                else{?>
                                    <div class="input-group" >
                                        <input type="text" name="features_eng[]" placeholder="Enter text" class="form-control">
                                        <input type="text" name="features_arab[]" placeholder="Enter text" class="form-control">
                                        <button type="button" class="delete-btn">−</button>
                                    </div>
                                <?php }?>
 
                         </div>
                     </div>

                          </div>

                          <div class="modal-footer">
                          <input type="hidden" name="pri_id" value="<?=$row->id?>">
								<button type="submit" class="submit-primary">Save</button>
							</div>
                                      </div>
                                     
                                    
						
							</form>

              </div>
              </div></div>
      </main>
    </div>
  
<script>
    document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('dynamic-form');

    form.addEventListener('click', function(e) {
        if (e.target.classList.contains('add-btn')) {
            addInput(e.target);
        } else if (e.target.classList.contains('delete-btn')) {
            deleteInput(e.target);
        }
    });

    function addInput(button) {
        const inputGroup = document.createElement('div');
        var featuresArabicPlaceholder = '<?= $this->lang->line('features') ?>';
        inputGroup.className = 'input-group';
        inputGroup.innerHTML = `
        <input type="text" name="features_eng[]" placeholder="Enter text" class="form-control">
        <input type="text" name="features_arab[]" placeholder="${featuresArabicPlaceholder}" class="form-control">
        <button type="button" class="delete-btn">−</button>
    `;
        form.appendChild(inputGroup);
    }

    function deleteInput(button) {
        button.parentElement.remove();
    }
});
   
</script>



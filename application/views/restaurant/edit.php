<style>
    
        fieldset {
            border: 2px solid #474747 ;
            padding: 15px;
            width: 100%;
        }
        legend {
            font-weight: bold;
            color: #474747 ;
        }
    </style>
<main class="col-10 ">

          <div class="page-body">
          <?=$this->load->view('restaurant/top_menu')?>
              <div class="page-head">
                  <h2 class="float-start"><?=$this->lang->line('add') ?> <?=$this->lang->line('restaurant') ?></h2>
                  <div class="float-end"><a class="btns back-btn" href="<?=site_url("restaurant");?>"><i class="lni lni-arrow-left"></i><?=$this->lang->line('back') ?></a></div>
       
              </div>
              <?php 
					  if($this->session->flashdata('success_msg')){?>
					    <div style="color:green"><?=$this->session->flashdata('success_msg');?></div><?php  }
              
               if($this->session->flashdata('error_msg')){?>
                 <div style="color:red"><?=$this->session->flashdata('error_msg');?></div><?php  }
                  ?>
              <form role="form" method="post" enctype="multipart/form-data" action="<?=site_url("restaurant/update");?>" class="form-horizontal">
                        <div class="page-content">
                            <div class="form-box">
                              <div class="row">
                                <div class="col-6">
                                <div class="mb-3"> <?php 
                       $name_arr=json_decode($row->res_name);
                       $name_eng=$name_arr->english;
                       $name_arab=$name_arr->arabic;
                       $data = json_decode($row->res_desc, true);

                       $englishDesc = strip_tags($data['english']); 
                       $arabicDesc  = strip_tags($data['arabic']);
                      // $desc_eng=
                       ?>
                                    <label for="title1" class="form-label"> Name </label>
                      
                                        <div class="row">
                                        <div class="col">
                                            <input type="text" name="name_eng" id="name_eng" class="form-control" placeholder="English"value="<?=set_value('name_eng')? set_value('name_eng'):$name_eng ?>" data-validation="required">
                                            <?=form_error('name_eng', '<div class="error">', '</div>'); ?>
                                        </div>
                                        <div class="col">
                                            <input type="name_arab" name="name_arab" id="name_arab" class="form-control" placeholder="Arabic" value="<?=set_value('name_arab')? set_value('name_arab'): $name_arab?>" data-validation="required" >
                                            <?=form_error('name_arab', '<div class="error">', '</div>'); ?>
                                        </div>
                                    </div>
                                </div>
                             
                              
                                <div class="mb-3">
							      <label for="select" class="form-label">Restaurant Type</label>
                                  <?php 
                                  $selected_type= set_value('res_type') ?  set_value('res_type') : $row->res_type_id
                                 
                                  ?>
                                    <select name="res_type" class="selectbox" data-validation="required">
                                            <option value="">Select Type</option>
                                            <?php foreach($restaurants_types as $raw){?>
                                            <option value="<?=$raw->res_type_id;?>"  <?php if($raw->res_type_id == $selected_type) { echo 'selected'; } ?>>
                                            <?=$raw->res_type_name;?></option>
                                                <?php } ?>
            						</select>    
							  
						    </div>
                            <div class="mb-3">
                                   
                                   <label for="select" class="form-label">Preferences</label>
                                   <?php $selected_preference= set_value('preference') ?  set_value('preference') : $row->res_preference_id ?>
                                     <select name="preference" class="selectbox" data-validation="required">
                                             <option value="">Select Type</option>
                                             <?php foreach($preferences as $raw){?>
                                             <option value="<?=$raw->res_pref_id?>" <?php if($raw->res_pref_id == $selected_preference) { echo 'selected';}?>>
                                             <?=$raw->res_pref_name?></option>
                                                 <?php } ?>
                                     </select>    
                               
                             </div>
                            <div class="mb-3">
                                   
							      <label for="select" class="form-label">Cuisines</label>
                                  <?php $selected_cuisine= set_value('cuisine') ?  set_value('cuisine') : $row->res_cuisine_id ?>
                                    <select name="cuisine" class="selectbox" data-validation="required">
                                        
                                            <option value="">Select Cuisine</option>
                                            <?php foreach($cuisines as $raw){?>
                                            <option value="<?=$raw->cuisine_id;?>" <?php if($raw->cuisine_id == $selected_cuisine) { echo 'selected';}?>>
                                            <?=$raw->cuisine_name;?></option>
                                                <?php } ?>
            						</select>    
							  
						    </div>
                            <div class="row mb-3">
                                    <label for="name" class="form-label">Price Per Seat</label>
                                        <label for="price" class="form-label"><?=$this->lang->line('price_per_seat') ?></label>
                                        <input type="number" name="price" id="price" class="form-control" placeholder="<?=$this->lang->line('price_per_seat') ?>" value="<?=set_value('price')?set_value('price'): $row->res_price ?>" data-validation="required">
                                        <?=form_error('price', '<div class="error">', '</div>'); ?>
                                    </div>
                      
                                <div class="mb-3">
                                    <label for="name" class="form-label"> Image</label>
									    <input type="file" name="userfile" class="form-control">
                                        <?php if(!empty($row->res_featured_image)){
                                            $featured_image=$row->res_featured_image;
                                            ?>
                                        <img src="<?=base_url()?><?=$image_path?><?=$featured_image?>" height="50px;" width="50px;">
                                    
                                    <input type="hidden" name="image" value="<?=$featured_image?>">
                                  <?php }
                                  else{ echo "No Image Selected!";}?>
                                                    
                                  </div>
                                   
                                  <div class="mb-3">
                                    <label for="name" class="form-label">Multiple Images</label>
									            <input type="file" name="userfile1[]" multiple="multiple" class="form-control" >
                                                <div id="divImagemessage"></div>
                              <div id="divImage">
                              <?php 
                              $images = json_decode($row->res_images  , true); 
                             
                              if(!empty($images)){
                              $img_count=count($images);
                              if (is_array($images)) {
                                foreach($images as $image){ 
                                 
                                ?>
                                      <div class="image-container" style="position: relative; display: inline-block; margin-right: 10px;" >
                                          <img src="<?=base_url()?><?=$multiple_image_path?><?=$image['image'];?>" width="100" height="100" alt="">
                                          <input type="hidden" name="multiimage_old[]" value="<?=$image['image'] ;?>">
                                          <a  onclick="return deleteImage('<?=$row->res_id;?>','<?=$image['id'];?>','<?=site_url('restaurant/delete_single_image')?>');">Delete
                                         
                                  </a>
                                      </div>
                                  <?php }
                              }
                            }
                            else { echo 'No Images Selected! ';}
                              ?></div>
                                 </div>
                                 <div class="mb-3">
							      <label for="select" class="form-label">Open Daily/ Not</label>
                                    <select name="daily" class="selectbox" data-validation="required" onchange="active(this.value,'<?=base_url('restaurant/get_value')?>','divValue','daily')">
                                            <option value="">Select</option>
                                            <option value="1" <?php if($row->res_daily_not == '1'){ echo 'selected';}?>>Daily</option>
                                            <option value="0" <?php if($row->res_daily_not == '0'){ echo 'selected';}?>>Not</option>
            						</select>    
							  <div id="divValue">

                              <?php 
                                if($row->res_daily_not=='1'){

                                    foreach($days_array as $days){?>

                                        <input type="checkbox" checked  name="days_checked[]" class="form-label" value="<?=$days['id']?>"><?=$days['type']?>

                                <?php }

                                } 

                                if($row->res_daily_not=='0'){
                                    foreach ($days_array as $days) { 
                                        $checked = '';
                                        if (in_array($days['id'], $res_days_working_Arr)) {
                                            $checked = 'checked';
                                        }
                                        ?>
                                    
                                        <input type="checkbox" class="form-label" <?= $checked ?> name="days_checked[]" value="<?= $days['id'] ?>"> <?= $days['type'] ?>
                                    
                                    <?php }  }
                                ?>
                              </div>
						    </div>
                          <div class="row mb-3">
                          <div class="row">
                          <div class="col">
                                    <div class="col-md-6 d-flex align-items-center">
                                        <label for="price_type" class="form-label me-3">Start Time</label>
                                        <input type="time" id="stime" name="stime" class="form-control" value="<?=set_value('stime')?set_value('stime'): $row->res_start_time ?>" data-validation="required">
                                        <?=form_error('stime', '<div class="error">', '</div>'); ?>
                                    </div>

                                            </div>
                                            <div class="col">
                                    <div class="col-md-6 d-flex align-items-center">
                                        <label for="price_type" class="form-label me-3">End Time</label>
                                        <input type="time" id="etime" name="etime" class="form-control" data-validation="required" value="<?=set_value('etime')?set_value('etime'): $row->res_end_time ?>">
                                        <?=form_error('etime', '<div class="error">', '</div>'); ?>
                                    </div>

                                            </div>
                                            </div>
                                </div>
                          </div><!---mb-6--->
                                 
                                            
                          <div class="mb-3">
                          
                          <label for="name" class="form-label">Description English</label>
                          <textarea  name="description_eng" class="form-control" data-validation="required">
                          <?=set_value('description_eng') ? set_value('description_eng') : $englishDesc?> 
                            </textarea>
                         
                                    <?=form_error('description_eng', '<div class="error">', '</div>') ?>
                          </div>
                      
                 <div class="mb-3">
                          <label for="name" class="form-label">Description Arabic</label>
                          <textarea  name="description_arab" class="form-control" data-validation="required">
                            <?=set_value('description_arab') ? set_value('description_arab') : $arabicDesc?></textarea>
                         
                                    <?=form_error('description_arab', '<div class="error">', '</div>'); ?>
      
                      </div>
                          <div class="modal-footer">
                          <input type="hidden" name="pri_id" value="<?=$row->res_id?>">
								<button type="submit" class="submit-primary">Save</button>
							</div>
							</form>

              </div>
              </div></div>
      </main>
    </div>
  
<script>
    function active(str,url,div,mod)
{
  
        $.ajax({

            url: url,
            type: "POST",
            data: {'by_id': str,'mod':mod},
            dataType: "html",
            success: function(response){ 
                $("#"+div).html(response);


            }
            
        });
  }
  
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
        inputGroup.className = 'input-group';
        
        // PHP values are echoed into JavaScript safely
        let emailPlaceholder = "<?= $this->lang->line('email') ?>";
        let mobilePlaceholder = "<?= $this->lang->line('mobile') ?>";
        let latitudePlaceholder = "<?= $this->lang->line('latitude') ?>";
        let longitudePlaceholder = "<?= $this->lang->line('longitude') ?>";
        let addressEngPlaceholder = "<?= $this->lang->line('address') ?> English";
        let addressArabPlaceholder = "<?= $this->lang->line('address') ?> Arabic";

        inputGroup.innerHTML = `
            <input type="text" name="branch_email[]" placeholder="${emailPlaceholder}" class="form-control" required>
            <input type="text" name="branch_phone[]" placeholder="${mobilePlaceholder}" class="form-control" required>
            <input type="text" name="branch_lattitude[]" placeholder="${latitudePlaceholder}" class="form-control" required>
            <input type="text" name="branch_longitude[]" placeholder="${longitudePlaceholder}" class="form-control" required>
            <input type="text" name="branch_address_eng[]" placeholder="${addressEngPlaceholder}" class="form-control" required>
            <input type="text" name="branch_address_arab[]" placeholder="${addressArabPlaceholder}" class="form-control" required>
            <button type="button" class="delete-btn">−</button>
        `;
        form.appendChild(inputGroup);
    }

    function deleteInput(button) {
        button.parentElement.remove();
    }
});

   
</script>



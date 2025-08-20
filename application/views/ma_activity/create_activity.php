 <div class="row align-items-center mb-3">
  <div class="col-md-6 d-flex align-items-center">
    <div class="page-head mb-0">
      <h2 class="mb-0"><?=$title?></h2>
    </div>
  </div>
  <div class="col-md-6 d-flex justify-content-end align-items-center"><a href="<?php echo site_url("ma_activity"); ?>">
    <button class="btn btn-outline">
      <i class="fa fa-chevron-left"></i>
    </button></a>
  </div>
</div>
      <div class="clearfix"></div>
  <!-- Nav Tabs -->

  <?= $this->load->view('ma_activity/top_menu'); ?>
   

  <!-- Tab Content -->
   <?php $this->load->view('layout/session_message'); ?>
  <div class="tab-content " id="packageTabsContent">
    <div class="tab-pane fade show active" id="package" role="tabpanel" aria-labelledby="package-tab">
        <form role="form" method="post" id="activityForm" class="activityForm" enctype="multipart/form-data" onsubmit="return validation();"
                            action="<?=site_url("ma_activity/insert"); ?>" >
     <div class="p-4 bg-white box-shadow  mb-3 br-bottom">
        <div class="row mb-3">
          <div class="col-md-6">
            <label for="titleEn" class="form-label"><?= $this->lang->line('title') ?> </label>
           <input type="text" name="title1" id="title1" class="form-control"
                                                    placeholder="<?= $this->lang->line('title1') ?>"
                                                    value="<?=set_value('title1')?>"
                                                    data-validation="required">
                                                     <?php echo form_error('title1', '<div class="error">', '</div>'); ?>
          </div>
          <div class="col-md-6">
            <label for="titleAr" class="form-label">Price Type</label>
            <select name="price_type" id="price_type" class="form-select"
                                                data-validation="required" style="width: 200px;">
                                                <option value="">--Select--</option>
                                                <option value="0" selected><?= $this->lang->line('hourly') ?></option>
                                                <option value="1"><?= $this->lang->line('daily') ?></option>
                                            </select>
                                            <?=form_error('price_type', '<div class="error">', '</div>'); ?>
          </div>
        </div>

        <!-- Category -->
        <div class="row mb-3">
          <div class="col-md-6">
            <label for="category" class="form-label"><?= $this->lang->line('category') ?></label>
              <select name="category" class=" form-control"
                                            onchange="get_select_options('<?= site_url('ma_activity/get_options') ?>', this.value, 'divSubcategory', 'subcategory');">
                                            <option value=""><?= $this->lang->line('category') ?></option>
                                            <?php foreach ($category as $raw) { ?>
                                                <option value="<?= $raw->activity_category_id ?>" <?php if (set_value('category') == $raw->activity_category_id) {
                                                    echo 'selected';
                                                } ?>>
                                                    <?= $raw->activity_category_name; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                        <?= form_error('category', '<div class="error">', '</div>'); ?>
          </div>
          <div class="col-md-6"> <label for="select"
                                            class="form-label"><?= $this->lang->line('features') ?></label>
                                        <div class="input-group" id="dynamic-form"> <input type="text" name="features_eng[]"
                                                placeholder="<?= $this->lang->line('features_eng') ?>"
                                                value="<?= set_value('features_eng[]') ?>" class="form-control"
                                                data-validation="required"><button type="button" class="add-btn btn btn-success mb-2">+</button>
                                            <!--<input type="text" name="features_arab[]" placeholder="<?= $this->lang->line('features_arab') ?>" value="<?= set_value('features_arab') ?>" class="form-control" data-validation="required" >-->
                                            
                                              </div>
                                              </div>
                                              </div>
           <div class="row mb-3">
          
          <div class="col-md-6">
            <label for="subcategory" class="form-label">Sub Category</label>
            <div id="divSubcategory">
            <select name="subcategory" class="form-select" data-validation="required">
                                                <option value=""><?= $this->lang->line('sub_category') ?></option>
                                                <?php foreach ($subcategory as $raw) { ?>
                                                    <option value="<?= $raw->activity_category_id; ?>" <?php if (set_value('subcategory') == $raw->activity_category_id) {
                                                        echo 'selected';
                                                    } ?>>
                                                        <?= $raw->activity_category_name; ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                             <?= form_error('subcategory', '<div class="error">', '</div>'); ?>
                                                </div>
          </div>
        </div>

        <!-- Location -->
        <div class="row mb-3">
          <div class="col-md-6">
            <label for="country" class="form-label"><?=$this->lang->line('country') ?></label>
            <select name="scountry" class="form-select" data-validation="required" onChange="get_select(this.value, '<?=base_url()?>holiday_package/ajax_get_options/','City',)";>
            						<option value=""><?=$this->lang->line('country') ?></option>
            						<?php foreach($cou  as $raw){?>
            						<option value="<?=$raw->co_id;?>" <?php if(set_value('scountry')==$raw->co_id){ echo 'selected';}?>>
            						<?=$raw->nicename;?></option>
            					    <?php } ?>
            						</select>    
							    <?= form_error('scountry', '<div class="error">', '</div>'); ?>
          </div>
          <div class="col-md-6">
            <label for="state" class="form-label"><?= $this->lang->line('location') ?></label>
            <input type="text" name="location" id="location1" class="form-control"  placeholder="Location" value="<?php echo set_value('location'); ?>"data-validation="required">
                                                     <?= form_error('location', '<div class="error">', '</div>'); ?>
          </div>
        </div>

        <div class="row mb-3">
          <div class="col-md-6">
             <label for="city" class="form-label"><?=$this->lang->line('city') ?></label>
            <div id="divCity">
           
               
								<select name="city" class="form-select" data-validation="required" >
                                    <option value=" ">---Select --</option>
                                     <?php foreach($cities as $row){?>
                                     <option value="<?=$row->ci_id?>" <?php if(set_value('city')==$row->ci_id){echo 'selected';}?>><?=$row->name?></option>
                                      <?php 
                                     }?>

                                    </select>
   <?=form_error('city', '<div class="error">', '</div>'); ?>
                                    </div>
          </div>
          <div class="row mb-3">
          <div class="col-md-6">

                    <div class="row">

                        <div class="col">
                            <label for="title1"
                                class="form-label"><?= $this->lang->line('address_eng') ?></label>
                            <textarea class="form-control no-editor" name="address_eng" id="address_eng"
                                data-validation="required"><?=set_value('address_eng'); ?></textarea>
                        </div>
                        <!--<div class="col">-->
                        <!-- <label for="title1" class="form-label"><?= $this->lang->line('address_arab') ?></label>-->
                        <!--    <textarea class="form-control no-editor"name="address_arab" id="address_arab" data-validation="required"><?php echo set_value('address_arab'); ?></textarea>-->
                        <!--</div>-->
                        <?php echo form_error('address_eng', '<div class="error">', '</div>'); ?>
                        <?php echo form_error('address_arab', '<div class="error">', '</div>'); ?>
                    </div>
                </div>
                                
                                
           <div class="col-md-6">
 
                    <label for="featured-image"
                        class="form-label"><?= $this->lang->line('featured_image') ?></label>
                    <input type="file" class="form-control" id="featured-image"
                        name="userfile_feature" data-validation-allowing="jpg, jpeg, png, gif">
                    <img id="imageLivePreview"
                        style="display:none; max-width:150px; margin-top:10px;" />
                    
                </div>
                </div>
        
        

        <!-- Price -->
        <div class="row mb-3">
          <div class="col-md-6">
            <label for="regularPrice" class="form-label"><?= $this->lang->line('regular_price_in_amount') ?></label>
             <input type="number" name="price" id="price" class="form-control"
                                                placeholder="<?= $this->lang->line('regular_price_in_amount') ?>"
                                                value="<?=set_value('price'); ?>" data-validation="required">
                                            <?=form_error('price', '<div class="error">', '</div>'); ?>
          </div>
          <div class="col-md-6">
            <label for="childPrice" class="form-label">Child Price</label>
            <input type="number" name="child_price" id="child_price" class="form-control"   placeholder="Child Price"
                                                    value="<?=set_value('child_price') ?>" 
                                                    data-validation="required">
                                                     <?=form_error('child_price', '<div class="error">', '</div>'); ?>
          </div>
        </div>
<div class="row mb-3">
          <div class="col-md-6"> 
            <div class="row">
                    <div class="col">
                        <label for="regularPrice" class="form-label"><?= $this->lang->line('student_price_in_percentage') ?>%</label>
                        <input type="number" name="student_price" id="student_price" class="form-control"
                                                            placeholder="<?= $this->lang->line('student_price_in_percentage') ?>"
                                                            value="<?=set_value('price'); ?>" data-validation="required">
                                                        <?=form_error('student_price', '<div class="error">', '</div>'); ?>
                                                </div>
                                            </div>
                                     
                                           </div>

                                            
          
          <div class="col-md-6">
            <div class="row">
                                            <div class="col">
            <label for="childPrice" class="form-label"><?= $this->lang->line('seniors_price_in') ?>%</label>
            <input type="number" name="senior_citizen_price" id="senior_citizen_price" class="form-control"   placeholder="<?= $this->lang->line('seniors_price_in') ?>%"
                                                    value="<?=set_value('senior_citizen_price') ?>" 
                                                    data-validation="required">
                                                     <?=form_error('senior_citizen_price', '<div class="error">', '</div>'); ?>
          
                                                    </div>
                                   
                                   
                                            <div class="col">
                                               <label for="special_needs_price"
                                                    class="form-label"><?= $this->lang->line('special_needs_price_in_percentage') ?></label>
                                                <input type="number" name="special_needs_price" id="special_needs_price"
                                                    class="form-control small-input" placeholder="%"
                                                    value="<?php echo set_value('special_needs_price'); ?>"
                                                    data-validation="required">
                                                <?php echo form_error('special_needs_price', '<div class="error">', '</div>'); ?>
                                            </div></div>
                                    </div>
                                    </div>                           
                                   <div class="row mb-3">
                                       <div class="col-6">
                                        <div class="row">
                                            <div class="col">
                                                <label for="name" class="form-label">Latitude</label>
                                                <input type="text" name="latitude" id="latitude" class="form-control"
                                                    placeholder="Latitude" value=" <?= set_value('latitude'); ?>"
                                                    data-validation="required">
                                                <?php echo form_error('latitude', '<div class="error">', '</div>'); ?>
                                            </div>


                                            <div class="col">
                                                <label for="name" class="form-label">Longitude</label>
                                                <input type="text" name="longitude" id="longitude" class="form-control"
                                                    placeholder="Longitude" value="<?= set_value('longitude'); ?>"
                                                    data-validation="required">
                                                <?php echo form_error('longitude', '<div class="error">', '</div>'); ?>
                                            </div>
                                        </div>
                                    </div>
                                        <div class="col-6">
                                        <label for="min_persons">Minimum Persons Required:</label>
                                        <input type="number" id="minimum_persons" name="minimum_persons"
                                            class="form-control small-input" value="<?= set_value('minimum_persons') ?>"
                                            data-validation="required">
                                    </div>
                                    </div>
                                     <div class="row mb-3"> <div class="col-6">
                                        <label for="price"
                                            class="form-label"><?= $this->lang->line('have_instructor') ?></label>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="instructor" id="option1"  <?= set_value('instructor') == '1' ? 'checked' : '' ?> 
                                                value="1">
                                            <label class="form-check-label"
                                                for="option1"><?= $this->lang->line('yes') ?></label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="instructor" id="option2"  <?= set_value('instructor') == '0' ? 'checked' : '' ?>
                                                value="0">
                                            <label class="form-check-label"
                                                for="option2"><?= $this->lang->line('no') ?></label>
                                        </div>
                                        <?= form_error('instructor', '<div class="error">', '</div>'); ?>
                                                
                                                  
                                    </div>
                                    <div class="col-6">
                                        <label for="price" class="form-label">Duration</label>
                                        <input type="text" name="duration" id="duration" class="form-control"
                                            placeholder="Duration" value=" <?= set_value('duration'); ?>"
                                            data-validation="required">
                                        <?=form_error('duration', '<div class="error">', '</div>'); ?>
                                    </div></div>

        <div class="row mb-3"><div class="col-6">
                                    <label for="price" class="form-label"><?= $this->lang->line('have_discount') ?></label>
<div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="discount_have" id="option1" value="1"
        <?= set_value('discount_have') == '1' ? 'checked' : '' ?> onclick="toggleInput('show')">
    <label class="form-check-label" for="option1"><?= $this->lang->line('yes') ?></label>
</div>
<div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="discount_have" id="option2" value="0"
        <?= set_value('discount_have') == '0' ? 'checked' : '' ?> onclick="toggleInput('hide')">
    <label class="form-check-label" for="option2"><?= $this->lang->line('no') ?></label>
</div>
<?= form_error('discount_have', '<div class="error">', '</div>'); ?>
</div>

<div class="row mb-3">
    <div class="col-6">
        <div id="textInputContainer" style="display: <?= set_value('discount_have') == '1' ? 'block' : 'none' ?>; margin-top: 10px;">
            <label for="discount_amt" class="form-label"><?= $this->lang->line('discount_amount') ?></label>
            <input type="text" name="discount_amt" id="discount_amt"
                class="form-control" placeholder="Capacity"
                value="<?= set_value('discount_amt'); ?>">
        </div>
    </div>
</div>
                                          <?= form_error('discount_amt', '<div class="error">', '</div>'); ?>
                                       
                                    </div>
                                <div class="row mb-3">    <div class="col-md-6">

<label for="activity_time"
                                                class="form-label me-3"><?= $this->lang->line('activity_timings') ?></label>
                                            <select name="activity_time" id="activity_time"
                                                class="form-select" data-validation="required"
                                                >
                                                <option value="">--Select--</option>
                                                <?php foreach ($activity_time_array as $mod) { ?>
                                                    <option value="<?= $mod['id'] ?>" <?php if (set_value('activity_time') == $mod['id']) {
                                                        echo "selected";
                                                    } ?>>
                                                        <?= $mod['type'] ?></option>
                                                <?php } ?>
                                            </select>
                                            <?=form_error('activity_time', '<div class="error">', '</div>'); ?> 
                                                </div>
                                            <div class="col-6">
                                        <label for="price"
                                            class="form-label"><?= $this->lang->line('maximum_booking_count') ?></label>

                                        <input type="number" name="max_count" id="max_count" class="form-control"
                                            placeholder="<?= $this->lang->line('maximum_booking_count') ?>"
                                            value="<?=set_value('max_count') ?>" data-validation="required">

                                        <?= form_error('max_count', '<div class="error">', '</div>'); ?>
                                    </div>


                                </div>
        <!-- Accessible For -->
        
   <div class="row mb-3"><div class="col-md-6">
          <label class="form-label d-block">Accessible For</label>
            <?php
                                        foreach ($accessible_child_adult_array as $array) {
                                            if ($array['id'] != 3) { ?>
                                              <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="accessibility_checkbox" name="accessibility_child"
                                                                                        value="<?= $array['id'] ?>"  <?= in_array($array['id'], (array)set_value('accessibility_child')) ? 'checked' : '' ?>
                                                                                        onClick="get_all_checked_values( '<?=site_url('ma_activity/ajax_get_options') ?>',  'child_adult');">
                                                <label class="form-check-label" for="adult"><?= $array['type'] ?></label>
                                              </div>
                                             
                                              <?php }
                                                                            }
                                                                            ?>

                                        <?= form_error('accessibility_child', '<div class="error">', '</div>'); ?>
                                    <div id="divchild_adult">
                                         <?php    $child_or_adult=set_value('accessibility_child');
                                        
                                          if($child_or_adult=='3'){
                                            ?>
                                     
                                     <div class="row">
                                                            <div class="col">
                                        <label>Child Minimum Age:</label>
                                                <input type="number"  id="child_min_age" onkeyup="validateAge()" name="child_min_age"  value="<?=set_value('child_min_age') ? set_value('child_min_age'):"" ?>"   class="form-control small-input">
                                               <span id="child-age-error" style="color: red;"></span>
                                            </div>
                                             <div class="col">
                                                <label>Adult Maximum Age:</label>
                                                <input type="number"  name="adult_max_age" id="adult_max_age" onkeyup="validateAge()" value="<?=set_value('adult_max_age')? set_value('adult_max_age'): "" ?>"class="form-control small-input">
                                        <span id="adult-age-error" style="color: red;"></span>
                                       </div>
                                       </div>
                                        <?php }
                                          else if($child_or_adult=='1'){
                                           
                                            ?>
                                           <div class="row">
                                          <div class="col">
                                                <label>Adult Maximum Age:</label>
                                                <input type="number"  name="adult_max_age" id="adult_max_age" onkeyup="validateAge()" value="<?=set_value('adult_max_age')? set_value('adult_max_age'): "" ?>"class="form-control small-input">
                                      <span id="adult-age-error" style="color: red;"></span>
                                       </div>
                                       </div>
                                        
                                        <?php 
                                         }
                                        else if($child_or_adult=='2'){
                                           
                                         ?>
                                          <div class="row">
                                            <div class="col">
                                        <label>Child Minimum Age:</label>
                                                <input type="number"  name="child_min_age" id="child_min_age" onkeyup="validateAge()" value="<?=set_value('child_min_age') ? set_value('child_min_age'):"" ?>" class="form-control small-input">
                                            <span id="child-age-error" style="color: red;"></span>
                                            </div>
                                       </div>
                                       <?php }?>
                                         
                                        
                                            
                                        </div>
                                    </div>
                                    
 <div class="col-md-6">

                                    <div class="row">
                                        <div class="col">
                                            <label for="title1"
                                                class="form-label"><?= $this->lang->line('description_eng') ?></label>
                                            <textarea class="form-control" name="discription1" id="discription1"
                                                data-validation="required"><?php echo set_value('discription1'); ?></textarea>
                                        </div>
                                        <!--<div class="col">-->
                                        <!-- <label for="title1" class="form-label"><?= $this->lang->line('description_arab') ?></label>-->
                                        <!--    <textarea class="form-control"name="discription2" id="discription2" data-validation="required" ><?php echo set_value('discription2'); ?></textarea>-->
                                        <!--</div>-->
                                        <?php echo form_error('discription1', '<div class="error">', '</div>'); ?>
                                        <?php echo form_error('discription2', '<div class="error">', '</div>'); ?>
                                    </div>
                                </div>

                                    </div>
                                    
                                      <div class="row mb-3"><div class="col-md-6"> <div class="row">
                                       
                                       <?php for ($i = 0; $i < 3; $i++) { ?>
                                         <div class="col"> <label for="multiple-images"
                                            class="form-label my-3">Image <?= $i+1?></label>
                                            <input class="form-control m-input file-input my-3" name="userfile_multti[]"
                                                id="multiple_image_<?= $i ?>" accept="image/*" data-index="<?= $i ?>"
                                                type="file">
                                            <img id="preview_image_input_<?= $i ?>"
                                                style="display:none; max-width:150px; margin-top:10px;" />
                                                 </div>
                                        <?php } ?></div></div>
                                        <div id="preview"></div>
                                       </div>
                                       </div>
        <!-- Buttons -->
        <div class="d-flex justify-content-end gap-2  ">
          <button type="button" class="btn btn-outline-secondary">Cancel</button>
          <button type="submit" class="btn  btn-save oryx-primary">Save</button>
        </div>
      </form>
    </div>
  </div>
  <script>



   function toggleInput(action) {
    const container = document.getElementById('textInputContainer');
    if (action === 'show') {
        container.style.display = 'block';
    } else {
        container.style.display = 'none';
    }
}

    // Live image preview (below input)
    $('#featured-image').on('change', function () {
        const file = this.files[0];
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function (e) {
                $('#imageLivePreview').attr('src', e.target.result).show();
            };
            reader.readAsDataURL(file);
        } else {
            $('#imageLivePreview').hide();
        }
    });
    $('.file-input').on('change', function () {
        const file = this.files[0];
        const index = $(this).data('index');
        const preview = $('#preview_image_input_' + index);

        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.attr('src', e.target.result).show();
            };
            reader.readAsDataURL(file);
        } else {
            preview.hide();
        }
    });
    function validateAge() {
        let minAge = 3;
        let maxAge = 18;
        let adultMinAge = 18;
        let adultMaxAge = 60;
        let ageInput = document.getElementById("child_min_age");
        let adultInput = document.getElementById("adult_max_age");
        if (ageInput != null) {
            let age = parseInt(ageInput.value);
            let errorMessage = document.getElementById("age-error");

            if (isNaN(age) || age < minAge || age > maxAge) {
                errorMessage.textContent = "Age must be between " + minAge + " and " + maxAge + " years.";
                ageInput.setCustomValidity("Invalid age");
            } else {
                errorMessage.textContent = "";
                ageInput.setCustomValidity("");
            }
        }
        if (adultInput != null) {

            let adultAge = parseInt(adultInput.value);
            let adultError = document.getElementById("adult-age-error");

            if (isNaN(adultAge) || adultAge < adultMinAge || adultAge > adultMaxAge) {
                adultError.textContent = "Adult age must be between " + adultMinAge + " and " + adultMaxAge + " years.";
                adultInput.setCustomValidity("Invalid age");
            } else {
                adultError.textContent = "";
                adultInput.setCustomValidity("");
            }
        }
    }
    function get_select_options(url, id, div, type) {

        $.ajax({

            url: url,
            type: "POST",
            data: { 'pri_id': id, 'type': type },
            dataType: "html",
            success: function (response) {
                $("#" + div).html(response);


            }

        });
    }
    function get_select(value, passUrl, temp) {

        $.ajax({
            type: 'post',
            url: passUrl,
            dataType: "html",
            data: { 'by_id': value, 'temp': temp },
            success: function (data) {
                $("#div" + temp).html('');
                //alert('hello');
                $("#div" + temp).html(data);
            }
        });
    }

    function get_all_checked_values(passUrl, temp) {
        let selectedValues = [];

        $("#accessibility_checkbox:checked").each(function () {
            selectedValues.push($(this).val());
        });

        $.ajax({
            type: 'post',
            url: passUrl,
            dataType: "html",
            data: {
                'selected_ids': selectedValues,
                'temp': temp
            },
            success: function (data) {
                $("#div" + temp).html(data);
            }
        });
    }
   
    // Function to display error messages
    function displayError(fieldId, errorMessage) {
        let errorSpan = document.createElement('span');
        errorSpan.className = 'error-message';
        errorSpan.textContent = errorMessage;

        let fieldDiv = document.getElementById(fieldId).closest('.mb-3');
        fieldDiv.appendChild(errorSpan);
    }

    // Function to clear all error messages
    function clearErrors() {
        let errorMessages = document.querySelectorAll('.error-message');
        errorMessages.forEach(function (errorMessage) {
            errorMessage.remove();
        });
    }




    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('dynamic-form');

        form.addEventListener('click', function (e) {
            if (e.target.classList.contains('add-btn')) {
                addInput(e.target);
            } else if (e.target.classList.contains('delete-btn')) {
                deleteInput(e.target);
            }
        });

        function addInput(button) {
            const inputGroup = document.createElement('div');
            var featuresEnglishPlaceholder = 'Highlights';
            var featuresEnglishPlaceholder = '<?= $this->lang->line('features_eng') ?>';
          //  var featuresArabicPlaceholder = '<?= $this->lang->line('features_arab') ?>';
            inputGroup.className = 'input-group';
            inputGroup.innerHTML = `
      <input type="text" name="features_eng[]" placeholder="<?= $featuresEnglishPlaceholder ?>" class="form-control" value="<?= set_value('features_eng[]') ?>">
       
        <button type="button" class="delete-btn btn btn-danger">−</button>
    `;
            form.appendChild(inputGroup);
        }

        function deleteInput(button) {
            button.parentElement.remove();
        }
    });

</script>
<script>
    let selectedFiles = [];

    // Preview Selected Images
    $("#multiple-images").on("change", function (event) {
        $.each(event.target.files, function (i, file) {
            let reader = new FileReader();
            reader.onload = function (e) {
                let index = selectedFiles.length; // Index for removal
                selectedFiles.push(file);

                $("#preview").append(`
                    <div class="preview-container" data-index="${index}">
                        <img src="${e.target.result}" class="preview-img">
                        <button class="remove-btn" data-index="${index}">&times;</button>
                    </div>
                `);
            };
            reader.readAsDataURL(file);
        });
    });
    // Remove File from Preview & Selection
    $(document).on("click", ".remove-btn", function () {
        let index = $(this).data("index");

        // Remove from preview
        $(".preview-container[data-index='" + index + "']").remove();

        // Remove from selectedFiles array
        selectedFiles.splice(index, 1);
    });

    $('#preview_link').click(function(){
    $('#preview_message').removeClass('hidden').addClass('error');
    $('#preview_message').text('Please save to preview')
  });
</script>

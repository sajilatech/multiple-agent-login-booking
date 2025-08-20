<style>
    .small-input {
        width: 80px;
    }

    .preview-container {
        display: inline-block;
        position: relative;
        margin: 5px;
    }

    .preview-img {
        width: 100px;
        height: 100px;
        border: 1px solid #ddd;
        padding: 5px;
    }

    .remove-btn {
        position: absolute;
        top: -5px;
        right: -5px;
        background: red;
        color: white;
        border: none;
        cursor: pointer;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        font-size: 14px;
    }
</style>
<div class="ox-dashboard">
    <!-- Main Content -->
  <div class="container ">
    <div class="row align-items-center mb-3">
  <div class="col-md-6 d-flex align-items-center">
    <div class="page-head mb-0">
      <h2 class="mb-0"><?= $this->lang->line('activity') ?></h2>
    </div>
  </div>
  <div class="col-md-6 d-flex justify-content-end align-items-center">
  <a href="#" id="preview_link">
    <button class="btn btn-outline">
    <i class="fa fa-eye" aria-hidden="true"></i>
    </button>
    </a>
  <a href="<?php echo site_url("ma_activity"); ?>">
    <button class="btn btn-outline">
    <i class="fa fa-chevron-left"></i>
    </button>
    </a>
  </div>
  <div class="hidden" id="preview_message"></div>
</div>
      <div class="clearfix"></div>
    <!-- Main Content -->
    <div class="container ">
        <main class="col-12 ">
            <?= $this->load->view('ma_activity/v1/top_menu'); ?>
            <div class="page-body">
                <?php if ($this->session->flashdata('success_msg')) { ?>
                    <div style="color:green"><?php echo $this->session->flashdata('success_msg'); ?></div>
                <?php }
                if ($this->session->flashdata('error_msg')) { ?>
                    <div style="color:red"><?php echo $this->session->flashdata('error_msg'); ?></div>
                <?php } ?>
                <div class="page-content">
                    <div class="form-box">
                        <form role="form" method="post" id="imageUploadForm" class="activityForm" enctype="multipart/form-data"
                            action="<?php echo site_url("ma_activity/insert"); ?>" id="validate-form">

                            <div class="row">
                                <div class="col-6">
                                    <div class="mb-3">
                                        <label for="title1" class="form-label"><?= $this->lang->line('title') ?> </label>
                                        <div class="row">
                                            <div class="col">
                                                <input type="text" name="title1" id="title1" class="form-control"
                                                    placeholder="<?= $this->lang->line('title1') ?>"
                                                    value="<?php echo set_value('title1'); ?>"
                                                    data-validation="required">
                                                <?php echo form_error('title', '<div class="error">', '</div>'); ?>
                                            </div>
                                            <!--<div class="col">-->
                                            <!--    <input type="text" name="title2" id="title2" class="form-control" placeholder="<?= $this->lang->line('title2') ?>" value="<?php echo set_value('title2'); ?>" data-validation="required" >-->

                                            <!--</div>-->
                                        </div>

                                        <?php echo form_error('title', '<div class="error">', '</div>'); ?>
                                    </div>
                                    <div class="mb-3">
                                        <label for="title1" class="form-label"><?= $this->lang->line('category') ?>
                                        </label>
                                        <!-- selectbox class -->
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

                                    <div class="mb-3">
                                        <label for="title1"
                                            class="form-label"><?= $this->lang->line('sub_category') ?></label>
                                        <div id="divSubcategory">
                                            <!-- selectbox class -->
                                            <select name="subcategory" class="form-control" data-validation="required">
                                                <option value=""><?= $this->lang->line('sub_category') ?></option>
                                                <?php foreach ($subcategory as $raw) { ?>
                                                    <option value="<?= $raw->activity_category_id; ?>" <?php if (set_value('subcategory') == $raw->activity_category_id) {
                                                        echo 'selected';
                                                    } ?>>
                                                        <?= $raw->activity_category_name; ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="featured-image"
                                            class="form-label"><?= $this->lang->line('featured_image') ?></label>
                                        <input type="file" class="form-control" id="featured-image"
                                            name="userfile_feature" data-validation-allowing="jpg, jpeg, png, gif">
                                        <img id="imageLivePreview"
                                            style="display:none; max-width:150px; margin-top:10px;" />
                                        <label for="multiple-images"
                                            class="form-label my-3"><?= $this->lang->line('multiple_images') ?></label>
                                        <?php for ($i = 0; $i < 2; $i++) { ?>
                                            <input class="form-control m-input file-input my-3" name="userfile_multti[]"
                                                id="multiple_image_<?= $i ?>" accept="image/*" data-index="<?= $i ?>"
                                                type="file">
                                            <img id="preview_image_input_<?= $i ?>"
                                                style="display:none; max-width:150px; margin-top:10px;" />
                                        <?php } ?>
                                        <div id="preview"></div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="select"
                                            class="form-label"><?= $this->lang->line('country') ?></label>
                                        <select name="scountry" class="form-control" data-validation="required"
                                            onChange="get_select(this.value, '<?= base_url() ?>holiday_package/ajax_get_options/','City',)"
                                            ;>
                                            <option value=""><?= $this->lang->line('country') ?></option>
                                            <?php foreach ($cou as $raw) { ?>
                                                <option value="<?php echo $raw->co_id; ?>">
                                                    <?php echo $raw->nicename; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>

                                    <!--<div class="mb-3">-->
                                    <!--<label for="select" class="form-label"><?= $this->lang->line('state') ?></label>-->

                                    <!--<div id="txtmsg1">-->
                                    <!-- <select name="sstate" class="selectbox" data-validation="required" onChange="active2(this.value)";>-->
                                    <!--  <option value="0"><?= $this->lang->line('state') ?></option>-->
                                    <!-- </select>-->
                                    <!-- </div>-->
                                    <!--</div>-->
                                    <div class="mb-3">
                                        <label for="select" class="form-label"><?= $this->lang->line('city') ?></label>

                                        <div id="divCity">
                                            <select name="city" class="form-select" data-validation="required">
                                                <option value=""><?= $this->lang->line('city') ?></option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="price"
                                            class="form-label"><?= $this->lang->line('location') ?></label>
                                        <div class="row">
                                            <div class="col">
                                                <input type="text" name="location" id="price" class="form-control"
                                                    placeholder="Location" value="<?php echo set_value('location'); ?>"
                                                    data-validation="required">
                                            </div>
                                        </div>
                                        <?= form_error('location', '<div class="error">', '</div>'); ?>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-6 d-flex align-items-center">
                                            <label for="activity_time"
                                                class="form-label me-3"><?= $this->lang->line('activity_timings') ?></label>
                                            <select name="activity_time" id="activity_time"
                                                class="form-select" data-validation="required"
                                                style="width: 200px;">
                                                <option value="">--Select--</option>
                                                <?php foreach ($activity_time_array as $mod) { ?>
                                                    <option value="<?= $mod['id'] ?>" <?php if (set_value('activity_time') == $mod['id']) {
                                                        echo "selected";
                                                    } ?>>
                                                        <?= $mod['type'] ?></option>
                                                <?php } ?>
                                            </select>
                                            <?php echo form_error('activity_time', '<div class="error">', '</div>'); ?>
                                        </div>
                                        <div class="col-md-6 d-flex align-items-center">
                                            <label for="price_type"
                                                class="form-label me-3"><?= $this->lang->line('price_type') ?></label>
                                            <select name="price_type" id="price_type" class="form-select"
                                                data-validation="required" style="width: 200px;">
                                                <option value="">--Select--</option>
                                                <option value="0" selected><?= $this->lang->line('hourly') ?></option>
                                                <option value="1"><?= $this->lang->line('daily') ?></option>
                                            </select>
                                            <?php echo form_error('price_type', '<div class="error">', '</div>'); ?>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label for="price"
                                                class="form-label"><?= $this->lang->line('regular_price_in_amount') ?></label>
                                            <input type="number" name="price" id="price" class="form-control"
                                                placeholder="<?= $this->lang->line('regular_price_in_amount') ?>"
                                                value="<?php echo set_value('price'); ?>" data-validation="required">
                                            <?php echo form_error('price', '<div class="error">', '</div>'); ?>
                                        </div>
                                        <div class="row">
                                            <div class="col">
                                                <label for="student_price"
                                                    class="form-label"><?= $this->lang->line('student_price_in_percentage') ?></label>
                                                <input type="number" name="student_price" id="student_price"
                                                    class="form-control small-input" placeholder="%"
                                                    value="<?php echo set_value('student_price'); ?>"
                                                    data-validation="required">
                                                <?php echo form_error('student_price', '<div class="error">', '</div>'); ?>
                                            </div>
                                            <div class="col">
                                                <label for="senior_citizen_price"
                                                    class="form-label"><?= $this->lang->line('seniors_price_in') ?>%</label>
                                                <input type="number" name="senior_citizen_price"
                                                    id="senior_citizen_price" class="form-control small-input"
                                                    placeholder="%"
                                                    value="<?php echo set_value('senior_citizen_price'); ?>"
                                                    data-validation="required">
                                                <?php echo form_error('senior_citizen_price', '<div class="error">', '</div>'); ?>
                                            </div>
                                            <div class="col">
                                                <label for="special_needs_price"
                                                    class="form-label"><?= $this->lang->line('special_needs_price_in_percentage') ?></label>
                                                <input type="number" name="special_needs_price" id="special_needs_price"
                                                    class="form-control small-input" placeholder="%"
                                                    value="<?php echo set_value('special_needs_price'); ?>"
                                                    data-validation="required">
                                                <?php echo form_error('special_needs_price', '<div class="error">', '</div>'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="price"
                                            class="form-label"><?= $this->lang->line('child_price') ?></label>
                                        <div class="row">
                                            <div class="col">
                                                <input type="number" name="child_price" id="child_price"
                                                    class="form-control"
                                                    placeholder="<?= $this->lang->line('child_price') ?>"
                                                    value="<?php echo set_value('child_price'); ?>"
                                                    data-validation="required">
                                            </div>
                                        </div>
                                        <?php echo form_error('child_price', '<div class="error">', '</div>'); ?>
                                    </div>
                                    <div class="mb-3">
                                        <label for="price" class="form-label">Duration</label>
                                        <input type="text" name="duration" id="duration" class="form-control"
                                            placeholder="Duration" value=" <?= set_value('duration'); ?>"
                                            data-validation="required">
                                        <?php echo form_error('duration', '<div class="error">', '</div>'); ?>
                                    </div>

                                </div>

                                <div class="col-6">
                                    <div class="mb-3">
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
                                                    placeholder="Longitude" value=" <?= set_value('longitude'); ?>"
                                                    data-validation="required">
                                                <?php echo form_error('longitude', '<div class="error">', '</div>'); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="select"
                                            class="form-label"><?= $this->lang->line('features') ?></label>
                                        <div class="input-group" id="dynamic-form">


                                            <input type="text" name="features_eng[]"
                                                placeholder="<?= $this->lang->line('features_eng') ?>"
                                                value="<?= set_value('features_eng') ?>" class="form-control"
                                                data-validation="required">
                                            <!--<input type="text" name="features_arab[]" placeholder="<?= $this->lang->line('features_arab') ?>" value="<?= set_value('features_arab') ?>" class="form-control" data-validation="required" >-->
                                            <button type="button" class="add-btn">+</button>

                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="price"
                                            class="form-label"><?= $this->lang->line('have_instructor') ?></label>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="instructor" id="option1"
                                                value="1">
                                            <label class="form-check-label"
                                                for="option1"><?= $this->lang->line('yes') ?></label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="instructor" id="option2"
                                                value="0">
                                            <label class="form-check-label"
                                                for="option2"><?= $this->lang->line('no') ?></label>
                                        </div>
                                        <?= form_error('instructor', '<div class="error">', '</div>'); ?>

                                    </div>



                                    <div class="mb-3">
                                        <label for="price"
                                            class="form-label"><?= $this->lang->line('have_discount') ?></label>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="discount_have"
                                                id="option1" value="1" onclick="toggleInput('show')">
                                            <label class="form-check-label"
                                                for="option1"><?= $this->lang->line('yes') ?></label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="discount_have"
                                                id="option2" value="0" onclick="toggleInput('hide')">
                                            <label class="form-check-label"
                                                for="option2"><?= $this->lang->line('no') ?></label>
                                        </div>
                                        <?= form_error('discount_have', '<div class="error">', '</div>'); ?>

                                    </div>
                                    <div class="mb-3">
                                        <div id="textInputContainer" style="display: none; margin-top: 10px;">
                                            <label for="name"
                                                class="form-label"><?= $this->lang->line('discount_amount') ?></label>
                                            <input type="text" name="discount_amt" id="discount_amt"
                                                class="form-control" placeholder="Capacity"
                                                value=" <?= set_value('discount_amt'); ?>">
                                            <?= form_error('discount_amt', '<div class="error">', '</div>'); ?>
                                        </div>
                                    </div>

                                    <div class="mb-3">

                                        <label>Accessible For:</label>
                                        <?php
                                        foreach ($accessible_child_adult_array as $array) {
                                            if ($array['id'] != 3) { ?>
                                                <input type="checkbox" id="accessibility_checkbox" name="accessibility_child"
                                                    value="<?= $array['id'] ?>"
                                                    onClick="get_all_checked_values( '<?=site_url('ma_activity/ajax_get_options') ?>',  'child_adult');">
                                                <?= $array['type'] ?>


                                            <?php }
                                        }
                                        ?>

                                        <?= form_error('accessibility_child', '<div class="error">', '</div>'); ?>
                                    </div>
                                    <div class="mb-3">
                                        <div id="divchild_adult"></div>

                                    </div>
                                    <div class="mb-3">
                                        <label for="min_persons">Minimum Persons Required:</label>
                                        <input type="number" id="minimum_persons" name="minimum_persons"
                                            class="form-control small-input" value="<?= set_value('minimum_persons') ?>"
                                            data-validation="required">
                                    </div>



                                    <div class="mb-3">
                                        <label for="price"
                                            class="form-label"><?= $this->lang->line('maximum_booking_count') ?></label>

                                        <input type="number" name="max_count" id="max_count" class="form-control"
                                            placeholder="<?= $this->lang->line('maximum_booking_count') ?>"
                                            value="<?php echo set_value('max_count'); ?>" data-validation="required">

                                        <?= form_error('max_count', '<div class="error">', '</div>'); ?>
                                    </div>


                                </div>
                                <div class="mb-3">

                                    <div class="row">

                                        <div class="col">
                                            <label for="title1"
                                                class="form-label"><?= $this->lang->line('address_eng') ?></label>
                                            <textarea class="form-control no-editor" name="address_eng" id="address_eng"
                                                data-validation="required"><?php echo set_value('address_eng'); ?></textarea>
                                        </div>
                                        <!--<div class="col">-->
                                        <!-- <label for="title1" class="form-label"><?= $this->lang->line('address_arab') ?></label>-->
                                        <!--    <textarea class="form-control no-editor"name="address_arab" id="address_arab" data-validation="required"><?php echo set_value('address_arab'); ?></textarea>-->
                                        <!--</div>-->
                                        <?php echo form_error('address_eng', '<div class="error">', '</div>'); ?>
                                        <?php echo form_error('address_arab', '<div class="error">', '</div>'); ?>
                                    </div>
                                </div>
                                <div class="mb-3">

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
                                    <!-- Buttons -->
                                    <div class="d-flex justify-content-end gap-2 mb-3 ">
                                    <a href="<?php echo site_url("ma_activity"); ?>"><button type="button" class="btn btn-outline-secondary">Cancel</button></a>
                                        <button type="submit" class="btn  btn-save oryx-primary">Save</button>
                                    </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
</div>
<script>
document.getElementById("imageUploadForm").addEventListener("submit", function (e) {
    const inputs = document.querySelectorAll(".file-input");
    const allowedTypes = ["image/jpeg", "image/png", "image/jpg", "image/gif"];
    const maxSize = 2 * 1024 * 1024; // 2MB
    let valid = true;

    inputs.forEach(function (input) {
        const file = input.files[0];
        if (!file) {
            alert("Please select all required images.");
            valid = false;
            return false;
        }

        if (!allowedTypes.includes(file.type)) {
            alert("Invalid file type: Only JPG, PNG, and GIF are allowed.");
            valid = false;
            return false;
        }

        if (file.size > maxSize) {
            alert("File size must not exceed 2MB.");
            valid = false;
            return false;
        }
    });

    if (!valid) {
        e.preventDefault(); // stop form from submitting
    }
});
    function toggleInput(action) {
        const textInputContainer = document.getElementById('textInputContainer');
        if (action === 'show') {
            textInputContainer.style.display = 'block';
        } else {
            textInputContainer.style.display = 'none';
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
    // Function to validate the form on submission
    function validateForm() {
        // Reset all error messages
        clearErrors();

        // Flag to track if form is valid
        let isValid = true;

        // Validate Title (English)
        let title1 = document.getElementById('title1').value.trim();
        if (title1 === '') {
            isValid = false;
            displayError('title1', 'Title (English) is required.');
        }

        // Validate Title (Arabic)
        let title2 = document.getElementById('title2').value.trim();
        if (title2 === '') {
            isValid = false;
            displayError('title2', 'Title (Arabic) is required.');
        }


        // Validate discription (English)
        let discription1 = document.getElementById('discription1').value.trim();
        if (discription1 === '') {
            isValid = false;
            displayError('discription1', 'Discription (English) is required.');
        }
        // Validate discription (Arabic)
        //  let discription2 = document.getElementById('discription2').value.trim();
        // if (discription2 === '') {
        //     isValid = false;
        //     displayError('discription2', 'Discription (Arabic) is required.');
        // }

        // Validate Cancellation policy (English)
        let policy1 = document.getElementById('policy1').value.trim();
        if (policy1 === '') {
            isValid = false;
            displayError('policy2', 'Cancellation policy (English) is required.');
        }
        // Validate discription (Arabic)
        let policy2 = document.getElementById('policy2').value.trim();
        if (policy2 === '') {
            isValid = false;
            displayError('policy2', 'Cancellation policy (Arabic) is required.');
        }



        // Validate Featured Image (optional, just an example)
        let featuredImage = document.getElementById('featured-image').value.trim();
        if (featuredImage === '') {
            // isValid = false; // Uncomment if this field is required
            displayError('featured-image', 'Featured Image is required.');
        }

        // Validate Multiple Images (optional, just an example)
        let multipleImage = document.getElementById('multiple-image').value.trim();
        if (multipleImage === '') {
            // isValid = false; // Uncomment if this field is required
            displayError('multiple-image', 'Multiple Images are required.');
        }

        // Similarly, validate other fields (description, policy, dates, etc.)

        // Example validation for Price
        let price = document.getElementById('price').value.trim();
        if (price === '') {
            isValid = false;
            displayError('price', 'Price is required.');
        } else if (isNaN(price)) {
            isValid = false;
            displayError('price', 'Price should be a valid number.');
        }


        discription1
        // Example validation for Starting Date
        let startDate = document.getElementById('start_dateonly').value.trim();
        if (startDate === '') {
            isValid = false;
            displayError('start_dateonly', 'Starting Date is required.');
        }

        // Example validation for Ending Date
        let expiryDate = document.getElementById('expiry_dateonly').value.trim();
        if (expiryDate === '') {
            isValid = false;
            displayError('expiry_dateonly', 'Expiry Date is required.');
        }

        // If form is valid, allow submission
        if (isValid) {
            return true;
        } else {
            return false;
        }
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
          //  var featuresEnglishPlaceholder = '<?= $this->lang->line('features_eng') ?>';
            var featuresArabicPlaceholder = '<?= $this->lang->line('features_arab') ?>';
            inputGroup.className = 'input-group';
            inputGroup.innerHTML = `
        <input type="text" name="features_eng[]" placeholder="${featuresEnglishPlaceholder}" class="form-control">
       
        <button type="button" class="delete-btn">−</button>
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
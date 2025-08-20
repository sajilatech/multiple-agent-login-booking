<style>
    .small-input {
        width: 80px;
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
  <a href="<?php echo site_url("ma_activity"); ?>">
    <button class="btn btn-outline">
    <i class="fa fa-chevron-left"></i>
    </button>
    </a>
    <a href="<?php echo site_url("ma_activity/preview/".$row->activity_id); ?>" target="_blank">
    <button class="btn btn-outline">
    <i class="fa fa-eye" aria-hidden="true"></i>
    </button>
    </a>

  </div>
</div>
      <div class="clearfix"></div>
    <!-- Main Content -->
    <div class="container ">

    <main class="col-10 ">
        <?= $this->load->view('ma_activity/top_menu'); ?>
        <div class="page-body">
            <div class="page-content">
                <div class="form-box">
                    <?php if ($this->session->flashdata('success_msg')) { ?>
                        <div class="alert alert-success alert-dismissible show" role="alert">
                            <?php echo $this->session->flashdata('success_msg'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php } ?>
                    <?php if ($this->session->flashdata('warning_msg')) { ?>
                        <div class="alert alert-warning alert-dismissible show" role="alert">
                            <?php echo $this->session->flashdata('warning_msg'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php } ?>
                    <?php if ($this->session->flashdata('error_msg')) { ?>
                        <div class="alert alert-danger alert-dismissible show" role="alert">
                            <?php echo $this->session->flashdata('error_msg'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php } ?>

                    <form role="form" method="post" enctype="multipart/form-data"
                        action="<?php echo site_url("ma_activity/editActivity"); ?>">
                        <?php



                        $titledetails = json_decode($row->activity_title);
                        $English_title = $titledetails[0]->english;
                        $Arabic_title = $titledetails[0]->arabic;

                        $discription_details = json_decode($row->discription);
                        $discription_eng = $discription_details[0]->english;
                        $discription_arab = $discription_details[0]->arabic;

                        $addressArr = json_decode($row->address);
                        $addressArr = $addressArr;
                        $address_eng = $addressArr->english;
                        $address_arab = $addressArr->arabic;



                        // $cancellation_policy_details = json_decode($row->cancellation_policy);
                        // $cancellation_policy_eng =  $cancellation_policy_details[0]->english;
                        // $cancellation_policy_arab = $cancellation_policy_details[0]->arabic;
                        
                        // $terms_conditions = json_decode($row->terms_conditions);
                        // $terms_conditions_english =  $terms_conditions[0]->english;
                        // $terms_conditions_arab = $terms_conditions[0]->arabic;
                        
                        // $Insurancepolicy = json_decode($row->Insurancepolicy);
                        // $Insurancepolicy_english =  $Insurancepolicy[0]->english;
                        // $Insurancepolicy_arab = $Insurancepolicy[0]->arabic;
                        
                        // $Accessibility = json_decode($row->Accessibility);
                        // $Accessibility_english =  $Accessibility[0]->english;
                        // $Accessibility_arab = $Accessibility[0]->arabic;
                        
                        // $Bookingpolicy = json_decode($row->Bookingpolicy);
                        // $Bookingpolicy_english =  $Bookingpolicy[0]->english;
                        // $Bookingpolicy_arab = $Bookingpolicy[0]->arabic;
                        

                        ?>
                        <div class="row">
                            <div class="col-6">
                                <div class="mb-3">



                                    <div class="row">
                                        <div class="col">
                                            <?= $this->lang->line('title1') ?>
                                            <input type="text" name="title1" id="title1" class="form-control"
                                                placeholder="English" value="<?php echo $English_title ?>"
                                                data-validation="required">
                                            <?php echo form_error('title1', '<div class="error">', '</div>'); ?>
                                        </div>
                                        <!--<div class="col">-->
                                        <!--    <?= $this->lang->line('title2') ?>-->
                                        <!--    <input type="text" name="title2" id="title2" class="form-control" placeholder="<?= $this->lang->line('title') ?>" value="<?php echo $Arabic_title ?>" data-validation="required" >-->

                                        <!--</div>-->
                                    </div>


                                    <?php echo form_error('title2', '<div class="error">', '</div>'); ?>
                                </div>

                                <div class="mb-3">
                                    <label for="title1" class="form-label"><?= $this->lang->line('category') ?> </label>
                                    <select name="category" class="form-control"
                                        onchange="get_select_options('<?php echo site_url('ma_activity/get_options') ?>', this.value, 'divSubcategory', 'subcategory');"
                                        data-validation="required">
                                        <option value=""><?= $this->lang->line('category') ?></option>
                                        <?php foreach ($category as $raw) { ?>
                                            <option value="<?php echo $raw->activity_category_id; ?>" <?php if ($raw->activity_category_id == $row->activity_category_id) {
                                                   echo "selected";
                                               } ?>>
                                                <?php echo $raw->activity_category_name; ?>
                                            </option>
                                        <?php } ?>
                                    </select>


                                    <?php echo form_error('category', '<div class="error">', '</div>'); ?>
                                </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"><?= $this->lang->line('sub_category') ?>
                                    </label>
                                    <div id="divSubcategory">
                                        <select name="subcategory" class="form-control" id="subcategory" class="form-control"
                                            data-validation="required">
                                            <option value=""><?= $this->lang->line('sub_category') ?></option>
                                            <?php foreach ($subcategory as $raw) { ?>
                                                <option value="<?php echo $raw->activity_category_id; ?>" <?php if ($raw->activity_category_id == $row->activity_sub_category_id) {
                                                       echo "selected";
                                                   } ?>>
                                                    <?php echo $raw->activity_category_name; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>



                                <div class="mb-3">
                                    <label for="featured-image"
                                        class="form-label"><?= $this->lang->line('featured_image') ?></label>


                                    <?php $path = "../b2c/dev/uploads/activity/featured_img/";
                                    $path1 = str_replace("/ma_activity", "", "$path");
                                    ?>
                                    <img src="<?= base_url() ?>../b2c/dev/uploads/activity/featured_img/<?= $row->featured_image; ?>"
                                        width="100" height="100" alt="">

                                    <input type="hidden" name="image" value="<?php echo $row->featured_image; ?>">

                                    <input type="file" class="form-control" id="featured-image" name="userfile_feature"
                                        data-validation-allowing="jpg, jpeg, png">
                                </div>




                                <?php $selectedCountry = $row->country; ?>

                                <div class="mb-3">
                                    <label for="select" class="form-label"><?= $this->lang->line('country') ?></label>
                                    <select name="scountry" class="form-control" data-validation="required"
                                        onChange="get_select(this.value, '<?= base_url() ?>holiday_package/ajax_get_options/','City',)"
                                        ;>
                                        <option value=""><?= $this->lang->line('country') ?></option>
                                        <?php foreach ($cou as $raw) { ?>
                                            <option value="<?php echo $raw->co_id; ?>" <?php if ($selectedCountry == $raw->co_id) {
                                                  echo "selected";
                                              } ?>>
                                                <?php echo $raw->nicename; ?>
                                            </option>

                                            </option>
                                        <?php } ?>
                                    </select>

                                </div>



                                <div class="mb-3">
                                    <label for="select" class="form-label"><?= $this->lang->line('city') ?></label>

                                    <div id="divCity">
                                        <select name="city" class="form-control" data-validation="required">
                                            <option value=""><?= $this->lang->line('city') ?> </option>
                                            <?php foreach ($city as $raw) { ?>
                                                <option value="<?php echo $raw->ci_id; ?>" <?php if ($selectedCity == $raw->ci_id) {
                                                      echo "selected";
                                                  } ?>>
                                                    <?php echo $raw->name; ?>
                                                </option>

                                                </option>
                                            <?php } ?>

                                        </select>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="price" class="form-label"><?= $this->lang->line('location') ?></label>
                                    <div class="row">
                                        <div class="col">
                                            <input type="text" name="location" id="price" class="form-control"
                                                placeholder="Location"
                                                value="<?= set_value('Location') ? set_value('Location') : $row->location ?>"
                                                data-validation="required">
                                        </div>

                                    </div>
                                    <?php echo form_error('location', '<div class="error">', '</div>'); ?>
                                </div>

                                <div class="mb-3" style="display: flex; gap: 20px;">
                                    <!-- Activity Timings -->
                                    <div style="flex: 1;">
                                        <label for="name" class="form-label"><?= $this->lang->line('activity_timings') ?>
                                        </label>
                                        <select name="activity_time" id="activity_time" class="form-control form-control"
                                            data-validation="required" style="width: 100%;">
                                            <?php foreach ($activity_time_array as $mod) { ?>
                                                <option value="<?= $mod['id'] ?>" <?php if (set_value('activity_time') == $mod['id']) {
                                                    echo "selected";
                                                } ?>>
                                                    <?= $mod['type'] ?></option>
                                            <?php } ?>
                                        </select>
                                        <?php echo form_error('activity_time', '<div class="error">', '</div>'); ?>
                                    </div>

                                    <!-- Price Type -->
                                    <div style="flex: 1;">
                                        <label for="name"
                                            class="form-label"><?= $this->lang->line('price_type') ?></label>
                                        <select name="price_type" id="price_type" class="form-control form-control"
                                            data-validation="required" style="width: 100%;">
                                            <option value="0" <?php if ($row->price_type == "0") {
                                                echo 'selected';
                                            } ?>>
                                                <?= $this->lang->line('hourly') ?></option>
                                            <option value="1" <?php if ($row->price_type == "1") {
                                                echo 'selected';
                                            } ?>>
                                                <?= $this->lang->line('daily') ?></option>
                                        </select>
                                        <?php echo form_error('price_type', '<div class="error">', '</div>'); ?>
                                    </div>
                                </div>



                                <div class="row mb-3">


                                    <div class="col-md-6">
                                        <label for="price"
                                            class="form-label"><?= $this->lang->line('regular_price_in_amount') ?></label>
                                        <input type="number" name="price" id="price" class="form-control"
                                            placeholder="Price"
                                            value="<?= set_value('price') ? set_value('price') : $row->price ?>"
                                            data-validation="required">
                                        <?php echo form_error('price', '<div class="error">', '</div>'); ?>
                                    </div>
                                    <div class="row">
                                        <div class="col">
                                            <label for="price"
                                                class="form-label"><?= $this->lang->line('student_price_in_percentage') ?></label>
                                            <input type="number" name="student_price" id="student_price"
                                                class="form-control small-input" placeholder="Price"
                                                value="<?= set_value('student_price') ? set_value('student_price') : floatval($row->student_price) ?>"
                                                data-validation="required">%
                                            <?php echo form_error('student_price', '<div class="error">', '</div>'); ?>
                                        </div>
                                        <div class="col">
                                            <label for="price"
                                                class="form-label"><?= $this->lang->line('seniors_price_in') ?></label>
                                            <input type="number" name="senior_citizen_price" id="senior_citizen_price"
                                                class="form-control small-input" placeholder="Price"
                                                value="<?= set_value('senior_citizen_price') ? set_value('senior_citizen_price') : floatval($row->senior_citizen_price) ?>"
                                                data-validation="required">%
                                            <?php echo form_error('senior_citizen_price ', '<div class="error">', '</div>'); ?>
                                        </div>
                                        <div class="col">
                                            <label for="price"
                                                class="form-label"><?= $this->lang->line('special_needs_price_in_percentage') ?></label>
                                            <input type="number" name="special_needs_price" id="special_needs_price"
                                                class="form-control small-input" placeholder="Price"
                                                value="<?= set_value('special_needs_price') ? set_value('special_needs_price') : floatval($row->special_needs_price) ?>"
                                                data-validation="required">%
                                            <?php echo form_error('special_needs_price', '<div class="error">', '</div>'); ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="price" class="form-label"><?= $this->lang->line('child_price') ?></label>
                                    <div class="row">
                                        <div class="col">
                                            <input type="number" name="child_price" id="child_price"
                                                class="form-control" placeholder="Child price"
                                                value="<?= set_value('child_price') ? set_value('child_price') : $row->child_price ?>"
                                                data-validation="required">
                                        </div>

                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="price" class="form-label">Duration</label>
                                    <input type="text" name="duration" id="duration" class="form-control"
                                        placeholder="Duration"
                                        value=" <?= set_value('duration') ? set_value('duration') : $row->duration ?>"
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
                                                placeholder="English"
                                                value="<?= set_value('latitude') ? set_value('latitude') : $row->lattitude ?>"
                                                data-validation="required">
                                            <?php echo form_error('latitude', '<div class="error">', '</div>'); ?>
                                        </div>


                                        <div class="col">
                                            <label for="name" class="form-label">Longitude</label>
                                            <input type="text" name="longitude" id="longitude" class="form-control"
                                                placeholder="English"
                                                value="<?= set_value('longitude') ? set_value('longitude') : $row->longittude ?>"
                                                data-validation="required">
                                            <?php echo form_error('longitude', '<div class="error">', '</div>'); ?>
                                        </div>
                                    </div>

                                </div>
                                <div class="mb-3"><?php $features_json = $row->features_json;
                                $features_arr = json_decode($features_json, true);
                                ?>
                                    <label for="title1" class="form-label"><?= $this->lang->line('features') ?> </label>

                                    <div id="dynamic-form"> <button type="button" class="add-btn">+</button>

                                        <?php if ($features_arr) {
                                            foreach ($features_arr as $f) { ?>
                                                <div class="input-group">
                                                    <input type="text" name="features_eng[]" placeholder="Highlights"
                                                        class="form-control" value="<?= $f['english'] ?>"
                                                        data-validation="required">
                                                    <!--<input type="text" name="features_arab[]" placeholder="Enter text" class="form-control" value="<?= $f['arabic'] ?>" data-validation="required">-->
                                                    <button type="button" class="delete-btn">−</button>
                                                </div>

                                            <?php }
                                        } else { ?>
                                            <div class="input-group">
                                                <input type="text" name="features_eng[]" placeholder="Highlights"
                                                    class="form-control">
                                                <!--<input type="text" name="features_arab[]" placeholder="Enter text" class="form-control">-->
                                                <button type="button" class="delete-btn">−</button>
                                            </div>
                                        <?php } ?>

                                    </div>
                                </div>




                                <div class="mb-3">
                                    <label for="multiple-images" class="form-label ml-3">
                                        <?= $this->lang->line('multiple_images') ?></label>
                                    <?php
                                    $image = json_decode($row->multtiple_image, true);
                                    $img_count = count($image);
                                    if (is_array($image)) {
                                        for ($i = 0; $i < $img_count; $i++) { ?>
                                            <div class="image-container"
                                                style="position: relative; display: inline-block; margin-right: 10px;">
                                                <input class="form-control m-input" name="userfile_multti_<?= $i ?>" type="file">
                                                <img src="<?= base_url() ?>../b2c/dev/uploads/activity/multtiple_image/<?= $image[$i]; ?>"
                                                    width="100" height="100" alt="">
                                                <input type="hidden" name="multiimage_old[]" value="<?= $image[$i]; ?>">
                                                <!--<button type="button" class="btn btn-danger btn-sm delete-image" data-image="<?= $image[$i]; ?>" data-activate-id="<?= $row->activity_id; ?>" style="position: absolute; top: 5px; right: 5px;">-->
                                                <!--    <i class="fa fa-trash" aria-hidden="true"></i>-->
                                                <!--</button>-->
                                            </div>
                                        <?php }
                                    }
                                    ?>

                                    <!--<input type="file" class="form-control" id="multiple-images" name="userfile_multti[]" multiple accept="image/jpeg, image/png">-->
                                </div>

                                <div class="mb-3">
                                    <label for="price"
                                        class="form-label"><?= $this->lang->line('have_instructor') ?></label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="instructor" id="option1"
                                            value="1" <?php if ($row->instructor == '1') {
                                                echo 'checked';
                                            } ?>>
                                        <label class="form-check-label"
                                            for="option1"><?= $this->lang->line('yes') ?></label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="instructor" id="option2"
                                            value="0" <?php if ($row->instructor == '0') {
                                                echo 'checked';
                                            } ?>>
                                        <label class="form-check-label"
                                            for="option2"><?= $this->lang->line('no') ?></label>
                                    </div>


                                </div>
                                <div class="mb-3">
                                    <label for="price"
                                        class="form-label"><?= $this->lang->line('have_discount') ?></label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="discount_have" id="option1"
                                            value="1" onclick="toggleInput('show')" <?php if ($row->discount_have == '1') {
                                                echo 'checked';
                                            } ?>>
                                        <label class="form-check-label"
                                            for="option1"><?= $this->lang->line('yes') ?></label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="discount_have" id="option2"
                                            value="0" onclick="toggleInput('hide')" <?php if ($row->discount_have == '0') {
                                                echo 'checked';
                                            } ?>>
                                        <label class="form-check-label"
                                            for="option2"><?= $this->lang->line('no') ?></label>
                                    </div>


                                </div>
                                <div class="mb-3">
                                    <div id="textInputContainer" style="display: none; margin-top: 10px;">
                                        <label for="name"
                                            class="form-label"><?= $this->lang->line('discount_amount') ?></label>
                                        <input type="text" name="discount_amt" id="discount_amt" class="form-control"
                                            placeholder="Discount"
                                            value="<?= set_value('discount_amt') ? set_value('discount_amt') : $row->discount_amt ?>">
                                        <?php echo form_error('discount_amt', '<div class="error">', '</div>'); ?>
                                    </div>
                                </div>
                                <div class="mb-3">

                                    <label>Accessible For:</label>
                                    <?php
                                    foreach ($accessible_child_adult_array as $array) {
                                        if ($row->child_adult_accessible == $array['id'] || $row->child_adult_accessible == '3') {
                                            $checked = 'checked';
                                        } else {
                                            $checked = "";
                                        }
                                        if ($array['id'] != 3) {

                                            ?>


                                            <input type="checkbox" name="accessibility_child[]" id="accessibility_checkbox"
                                                <?= $checked ?>
                                                onClick="get_all_checked_values('<?= $row->activity_id ?>','<?= site_url('ma_activity/ajax_get_options') ?>',  'child_adult_edit');"
                                                value="<?= $array['id'] ?>"> <?= $array['type'] ?>
                                        <?php }
                                    }
                                    ?>


                                </div>
                                <div class="mb-3">
                                    <div id="div_child_adult_edit">
                                        <?php
                                        if ($row->child_adult_accessible == 3) { ?>
                                            <div class="row">
                                                <div class="col">
                                                    <label>Child Minimum Age:</label>
                                                    <input type="number" name="child_min_age"
                                                        class="form-control small-input"
                                                        value="<?= set_value('child_min_age') ? set_value('child_min_age') : $row->child_min_age ?>">
                                                </div>
                                                <div class="col">
                                                    <label>Adult Maximum Age:</label>
                                                    <input type="number" name="adult_max_age"
                                                        value="<?= set_value('adult_max_age') ? set_value('adult_max_age') : $row->adult_max_age ?>"
                                                        class="form-control small-input">

                                                </div>
                                            </div>
                                        <?php }
                                        if ($row->child_adult_accessible == 1) {

                                            ?>
                                            <div class="row">
                                                <div class="col">
                                                    <label>Adult Maximum Age:</label>
                                                    <input type="number" data-validation="required" name="adult_max_age"
                                                        id="adult_max_age" onkeyup="validateAge()"
                                                        value="<?= set_value('adult_max_age') ? set_value('adult_max_age') : $row->adult_max_age ?>"
                                                        class="form-control small-input">
                                                    <span id="adult-age-error" style="color: red;"></span>
                                                </div>
                                            </div>
                                        <?php }
                                        if ($row->child_adult_accessible == 2) {
                                            ?>
                                            <div class="row">
                                                <div class="col">
                                                    <label>Child Minimum Age:</label>
                                                    <input type="number" data-validation="required" name="child_min_age"
                                                        id="child_min_age" onkeyup="validateAge()"
                                                        value="<?= set_value('child_min_age') ? set_value('child_min_age') : $row->child_min_age ?>"
                                                        class="form-control small-input">
                                                    <span id="child-age-error" style="color: red;"></span>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="min_persons">Minimum Persons Required:</label>
                                    <input type="number" class="form-control small-input" id="minimum_persons"
                                        name="minimum_persons"
                                        value="<?= set_value('minimum_persons') ? set_value('minimum_persons') : $row->minimum_persons ?>"
                                        data-validation="required">
                                </div>


                                <div class="mb-3">
                                    <label for="price"
                                        class="form-label"><?= $this->lang->line('maximum_booking_count') ?></label>


                                    <input type="number" name="max_count" id="max_count" class="form-control"
                                        placeholder="<?= $this->lang->line('maximum_booking_count') ?>"
                                        value="<?php echo $row->max_count; ?>" data-validation="required">

                                    <?= form_error('max_count', '<div class="error">', '</div>'); ?>
                                </div>

                            </div>

                            <div class="mb-3">
                                <label for="title1" class="form-label"><?= $this->lang->line('address') ?></label>
                                <div class="row">
                                    <div class="col">
                                        <label for="title1"
                                            class="form-label"><?= $this->lang->line('address_eng') ?></label>
                                        <textarea class="form-control" name="address_eng" data-validation="required">
                                            <?= set_value('address_eng') ? set_value('address_eng') : $address_eng ?></textarea>
                                    </div>
                                    <!--<div class="col">-->
                                    <!-- <label for="title1" class="form-label"><?= $this->lang->line('address_arab') ?></label>-->
                                    <!--    <textarea class="form-control"name="address_arab" data-validation="required" >-->
                                    <!--        <?= set_value('address_arab') ? set_value('address_arab') : $address_arab ?></textarea>-->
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

                                        <textarea class="form-control" name="discription1"
                                            data-validation="required"><?= set_value('discription1') ? set_value('discription1') : $discription_eng ?></textarea>
                                    </div>


                                    <!--<div class="col">-->

                                    <!--   <label for="title1" class="form-label"><?= $this->lang->line('description_arab') ?></label>-->
                                    <!--    <textarea class="form-control"name="discription2" data-validation="required" ><?= set_value('discription1') ? set_value('discription1') : $discription_arab ?></textarea>-->
                                    <!--</div>-->
                                    <?php echo form_error('discription1', '<div class="error">', '</div>'); ?>
                                    <?php echo form_error('discription2', '<div class="error">', '</div>'); ?>

                                </div>
                            </div>
                            <!-- Buttons -->
                             <div class="d-flex justify-content-end gap-2 mb-3 ">
                                   <input type="hidden" name="row" class="form-control" id="activity_id"
                             value="<?= $row->activity_id ?>" />
                                    <a href="<?php echo site_url("ma_activity"); ?>"><button type="button" class="btn btn-outline-secondary">Cancel</button></a>
                                        <button type="submit" class="btn  btn-save oryx-primary"><?= $this->lang->line('save') ?></button>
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
    function toggleInput(action) {
        const textInputContainer = document.getElementById('textInputContainer');
        if (action === 'show') {
            textInputContainer.style.display = 'block';
        } else {
            textInputContainer.style.display = 'none';
        }
    }
    function get_all_checked_values(activity_id, passUrl, temp) {
        let selectedValues = [];

        $("#accessibility_checkbox:checked").each(function () {
            selectedValues.push($(this).val());
        });

        $.ajax({
            type: 'post',
            url: passUrl,
            dataType: "html",
            data: {
                'activity_id': activity_id,
                'selected_ids': selectedValues,
                'temp': temp
            },
            success: function (data) {
                $("#div_" + temp).html(data);
            }
        });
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
    $(document).ready(function () {
        var siteUrl = '<?php echo base_url(); ?>';
        $(document).on('click', '.delete-image', function () {
            var imageToDelete = $(this).data('image');
            var activateId = $(this).data('activate-id');

            // Remove the image container from DOM
            $(this).closest('.image-container').remove();

            // AJAX request to delete the image
            $.ajax({
                type: 'POST',
                url: siteUrl + 'ma_activity/removeActivity_img',
                dataType: "html",
                data: {
                    image: imageToDelete,
                    activate_id: activateId
                },
                success: function (response) {
                    //alert(response); // Use alert() to display response message
                    // Handle success response if needed
                },
                error: function (xhr, status, error) {
                    console.error(xhr, status, error); // Log error to console
                    // Handle error
                }
            });
        });
    });

    function get_select_byid(value, pri_id, passUrl, temp) {

        $.ajax({
            type: 'post',
            url: passUrl,
            dataType: "html",
            data: { 'by_id': value, 'pri_id': pri_id, 'temp': temp },
            success: function (data) {
                $("#div" + temp).html('');
                //alert('hello');
                $("#div_" + temp).html(data);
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
        let discription2 = document.getElementById('discription2').value.trim();
        if (discription2 === '') {
            isValid = false;
            displayError('discription2', 'Discription (Arabic) is required.');
        }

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
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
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
            var featuresEnglishPlaceholder = '<?= $this->lang->line('features_eng') ?>';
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
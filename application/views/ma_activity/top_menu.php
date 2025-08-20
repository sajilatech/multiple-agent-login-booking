<link href="<?= base_url('assets/css/top_menu.css') ?>" rel="stylesheet">
<style>
    .active {
    
    color: #8A1538  !important;
    font-weight: bold;
    border-radius: 4px;
}
</style>
<?php if (isset($activity_id)) {
  $id = $activity_id;
} else {
  $id = "";
} ?>

<ul class="nav nav-tabs" id="packageTabs" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link active" id="package-tab" data-bs-toggle="tab" data-bs-target="#package" type="button"
      role="tab"><?php
      if ($page == 'main') { ?>
        <a class="active">Activity Details</a>
      <?php } else { ?><a href="<?php echo site_url('ma_activity/view_edit_activity/' . $id); ?>">Activity Details</a>
      <?php } ?></button>
  </li>
  <li class="nav-item" role="presentation"><button class="nav-link"
      type="button"><?php if ($page == 'cancellation_policy') { ?><a class="active">Cancellation Policy</a>
      <?php } else { ?><a href="<?php echo site_url('ma_activity/cancellation_policy/' . $id); ?>">Cancellation
          Policy</a>
      <?php } ?></button></li>
  <li class="nav-item" role="presentation"><button class="nav-link" type="button">
      <?php if ($page == 'insurance_policy') { ?>
        <a class="active">Insurance Policy</a>
      <?php } else { ?><a href="<?php echo site_url('ma_activity/insurance_policy/' . $id); ?>">Insurance Policy</a>
      <?php } ?>
    </button></li>

  <li class="nav-item" role="presentation"><button class="nav-link" type="button">
      <?php if ($page == 'accessibility') { ?>
        <a class="active">Accessibility</a>
      <?php } else { ?>
    <li><a href="<?php echo site_url('ma_activity/accessibility/' . $id); ?>">Accessibility</a>
    <?php } ?>
    </button>
  </li>
  <li class="nav-item" role="presentation"><button class="nav-link" type="button">
      <?php if ($page == 'booking_policy') { ?>
        <a class="active">Booking Policy</a>
      <?php } else { ?>
        <a href="<?php echo site_url('ma_activity/booking_policy/' . $id); ?>">Booking Policy</a>
      <?php }
      ?>
    </button></li>
  <li class="nav-item" role="presentation"><button class="nav-link"
      type="button"><?php if ($page == 'terms_conditions') { ?>
        <a class="active">Terms & Conditions</a>
      <?php } else { ?>
        <a href="<?php echo site_url('ma_activity/terms_conditions/' . $id); ?>">Terms & Conditions</a>
      <?php } ?></button></li>
  <li class="ms-auto d-flex align-items-center">
    <!--  <button class="btn btn-sm" id="prevTab" title="Previous Tab">-->
    <!--  <i class="fa fa-chevron-left"></i>-->
    <!--</button>-->

    <!--<button class="btn btn-sm" id="nextTab" title="Next Tab">-->
    <!--  <i class="fa fa-chevron-right"></i>-->
    <!--</button>-->
  </li>
</ul>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Package</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="<?= base_url() ?>assets/v1/css/style.css?v=1.1" rel="stylesheet">
    <link href="<?= base_url() ?>assets/v1/css/dashboard.css?v=1.12" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    
    <!-- DataTables CSS -->
    <!-- Custom styles -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>plugins/datepicker/datepicker3.css">
    <link href="<?= base_url('assets/css/icon.css') ?>" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!---------------TinyMCE--------------------------------->

    <script src="<?= base_url() ?>assets/js/dist/libs/tinymce/tinymce.min.js?1668287865" defer></script>
    <script src="<?= base_url() ?>assets/js/textEditor.js" defer></script>
    <!-- Bootstrap date time picker -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>plugins/datetimepicker/bootstrap-datetimepicker.min.css">

    <!-----------------------------end----------------------->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Package</title>
    <!-- Dashboard CSS -->
    <link href="<?= base_url() ?>assets/dashboard/css/style.css?v=1.1.3" rel="stylesheet">
    <script>
        var SITEURL = '<?= site_url() ?>/';
        var BASEURL = '<?= base_url() ?>';
    </script>
    <style>
        /* Style for the select box */
        .selectbox {
            width: 150px;
            padding: 10px;
            font-size: 14px;
            color: #333;
            background-color: #f8f9fa;
            border: 1px solid #ccc;
            border-radius: 4px;
            appearance: none;
            cursor: pointer;
            outline: none;
            float: left;
        }

        .selectbox:hover {
            border-color: #007bff;
        }

        .selectbox option {
            padding: 10px;
            font-size: 14px;
            color: #333;
            background-color: #fff;
        }

        .selectbox:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }

        .selectbox option[selected] {
            background-color: #007bff;
            color: white;
        }
    </style>
    <!-- Optional: Chart.js for graphs -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <?php
    $restricted = restricted_regions();
    $accessed = access_regions();
    $agent_type_array = agent_type();
    $module_array = modules_listing();
    
    $language = $this->session->userdata('site_lang');
    $admin = $this->session->userdata('mazaya_in');
    $booking_restricted = $restricted['booking'][0];
    $modules_restricted = $restricted['modules'][0];
    //print_r($admin);
    ?>
    <header>
        <nav class="navbar navbar-expand-lg p-0">
            <div class="topmenu-wrap">
                <div class="container">
                    <ul class="social">
                        <li>
                            <a href="https://www.instagram.com/doryx.qa/" target="_blank">
                                <i class="fa-brands fa-instagram"></i>
                            </a>
                        </li>
                        <li>
                            <a href="https://www.facebook.com/people/Doryx-Tourism/pfbid0XYofKHZWPNAsrrAGDSeR4WxJ9pfh5zoXKUqFmGLXXdp9MLMVG9F1weY12UjagaR1l/"
                                target="_blank">
                                <i class="fa-brands fa-facebook"></i>
                            </a>
                        </li>
                        <li>
                            <a href="https://x.com/Doryx_qa" target="_blank">
                                <i class="fa-brands fa-x-twitter"></i>
                            </a>
                        </li>
                    </ul>

                    <ul class="top-menus">
                        <li class="nav-item dropdown"> 
                            <a class="nav-link dropdown-toggle show" href="#" role="button" data-bs-toggle="dropdown"
                                aria-expanded="true">
                                <?php 
                                $db_row=get_row_by_id('m_agent', array('agent_id'=>$adm['admin_id']), array('agent_profile_img'));
                               
                                if(!empty($db_row->agent_profile_img) && $db_row->agent_profile_img != 'NULL' ){
                                $profile_image=base_url().'../b2c/dev/uploads/profile/agent/'.$db_row->agent_profile_img;?>
                               <?=$adm['admin_name']?> <span><img src="<?=$profile_image?>" alt="" width="30px;" height="30px;"></span>
                              <?php }else{?>
                             <?=$adm['admin_name']?> <span><img src="<?= base_url() ?>assets/v1/media/User-b.svg" alt=""></span>
                            <?php   }?>
                            </a>
                            <ul class="dropdown-menu" data-bs-popper="static">
                                 <li><a class="dropdown-item" href="<?= base_url('agent_users/profile') ?>">Profile</a></li>
                                <li><a class="dropdown-item" href="<?= base_url('madmin/logout') ?>">Logout</a></li>
                                
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <span><img src="<?= base_url() ?>/assets/v1/media/Language.svg" alt=""></span>
                                ENG
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item text-uppercase" href="#">English</a></li>
                                <li><a class="dropdown-item text-uppercase" href="#">عربي</a></li>
                            </ul>
                        </li>
                        <!-- <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <i class="fa fa-bell" aria-hidden="true"></i> Bookings <span class="badge text-bg-secondary booking-count-lbl">0</span>                                
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item text-uppercase" href="#">See all bookings</a></li>
                            </ul>
                        </li> -->
                    </ul>
                </div>
            </div>
        </nav>

        <nav class="navbar navbar-expand-lg p-0 main-nav">
            <div class="clearfix"></div>
            <div class="container">
                <a class="navbar-brand p-0" href="<?= base_url('agent/dashboard') ?>">
                    <div class="logo"><img src="<?= base_url() ?>assets/dashboard/v1/media/logo.png" alt=""></div>
                </a>
                <button class="navbar-toggler" type="button">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav">

                        <li class="nav-item">
                            <a href="<?= base_url('agent/dashboard') ?>" class="nav-link <?php if ($title == 'Dashboard') {
                                  echo 'active';
                              } ?>">
                               <i class="fas fa-tachometer-alt"></i>
                                <?= $this->lang->line('dashboard') ?> <i
                                    class="lni lni-chevron-right"></i></a>
                        </li>
                        <?php if ($admin['admin_type'] != 'admin') {
                            if ($admin['admin_type'] != $restricted['usermanagement'][0] && $admin['admin_type'] != $restricted['usermanagement'][1]) { ?>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"
                                        href="#"><i class="fas fa-users"></i>&nbsp; &nbsp;&nbsp; Users</a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item"
                                                href="<?= site_url('agent_users/list'); ?>"><?= $this->lang->line('user_mangt') ?></a>
                                        </li>
                                    </ul>
                                </li>
                                <?php
                            }
                        }
                        foreach ($agent_type_array as $vendor_type) {
                            if ($admin['admin_type'] == $vendor_type['id']) {
                                $agent_row = get_row_by_id('m_agent', ['agent_id' => $admin['admin_id']], ['agent_access']);
                                $agent_access_arr = $agent_row ? json_decode($agent_row->agent_access, true) : [];
                                $agent_access_arr = is_array($agent_access_arr) ? $agent_access_arr : [];
                              //-----------------------ACTIVITY -------------------------> 
                                if (in_array($module_array[0]['type'], $agent_access_arr)) {
                                    if ($admin['admin_type'] != $modules_restricted) {
                                        ?>
                                        <!-- <li class="nav-item">
                                            <a class="nav-link" href="">
                                                <i class="lni lni-chevron-right"></i>
                                            </a>
                                        </li> -->
                                        <li class="nav-item dropdown">
                                            <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"
                                                href="#">
                                                <i class="fas fa-running"></i><?= $this->lang->line('activity') ?>
                                            </a>
                                            <ul class="dropdown-menu">
                                                 <?php if ($admin['admin_type'] != $booking_restricted) { ?>
                                                    <li><a class="dropdown-item" href="<?= site_url('ma_activity/bookings'); ?>">
                                                            <?= $this->lang->line('activity_booking') ?></a>
                                                    </li>
                                                    <li><a class="dropdown-item" href="<?= site_url('activity_category/category'); ?>">
                                                            <?= $this->lang->line('manage_categories') ?></a>
                                                    </li>
                                                <?php } ?>
                                                <li><a class="dropdown-item"
                                                        href="<?= site_url('ma_activity/index'); ?>"><?= $this->lang->line('activity_mangt') ?></a>
                                                </li>
                                               
                                            </ul>
                                        </li>
                                    <?php }// module restricted
                                }// in array 
                                //=================================================HOTEL ONBOARD--------------------------
                                if (in_array($module_array[2]['type'], $agent_access_arr)) {
                                    if ($admin['admin_type'] != $modules_restricted) {
                                        
                                        ?>
                                        <!-- <li class="nav-item">
                                            <a class="nav-link" href="">
                                                <i class="lni lni-chevron-right"></i>
                                            </a>
                                        </li> -->
                                        <li class="nav-item dropdown">
                                            <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"
                                                href="#">
                                                <i class="fas fa-hotel"></i><?= $this->lang->line('hotelonboard') ?>
                                            </a>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item"
                                                        href="<?=site_url('hotel_onboard/index')?>"><?= $this->lang->line('hotelonboard_mangt') ?></a>
                                                </li>
                                                <?php if ($admin['admin_type'] != $booking_restricted) { ?>
                                                    <li><a class="dropdown-item" href="<?= site_url('hotel_onboard/bookings'); ?>">
                                                            <?= $this->lang->line('hotelonboard_booking') ?></a>
                                                    </li>
                                                   
                                                <?php } ?>
                                            </ul>
                                        </li>
                                    <?php }
                                    }// in array
         //----------------------holiday---------------------------------------
         if (in_array($module_array[3]['type'], $agent_access_arr)) {
            if ($admin['admin_type'] != $modules_restricted) {
                
                ?>
                <!-- <li class="nav-item">
                    <a class="nav-link" href="">
                        <i class="lni lni-chevron-right"></i>
                    </a>
                </li> -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"
                        href="#">
                        <i class="fas fa-globe"></i><?= $this->lang->line('holiday_package') ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item"
                                href="<?=site_url('holiday_package/index')?>"><?= $this->lang->line('holiday_pck_mangt') ?></a>
                        </li>
                        <?php if ($admin['admin_type'] != $booking_restricted) { ?>
                            <li><a class="dropdown-item" href="<?= site_url('holiday_package/bookings'); ?>">
                                    <?= $this->lang->line('holiday_pck_booking') ?></a>
                            </li>
                           
                        <?php } ?>
                    </ul>
                </li>
            <?php }
            }// in array
                    //----------------------Transport---------------------------------------
         if (in_array($module_array[1]['type'], $agent_access_arr)) {
            if ($admin['admin_type'] != $modules_restricted) {
                
                ?>
                <!-- <li class="nav-item">
                    <a class="nav-link" href="">
                        <i class="lni lni-chevron-right"></i>
                    </a>
                </li> -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"
                        href="#">
                        <i class="fas fa-car"></i><?= $this->lang->line('transport') ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item"
                                href="<?=site_url('transport/index')?>"><?= $this->lang->line('vehicle_mangt') ?></a>
                        </li>
                        <?php if ($admin['admin_type'] != $booking_restricted) { ?>
                            <li><a class="dropdown-item" href="<?= site_url('transport/transportBooking'); ?>">
                                    <?= $this->lang->line('vehicle_booking') ?></a>
                            </li>
                           
                        <?php } ?>
                    </ul>
                </li>
            <?php }
            }// in array
            //----------------------------------Restaurant----------------------------------------------

                           if (in_array($module_array[5]['type'], $agent_access_arr)) {
            if ($admin['admin_type'] != $modules_restricted) {
                
                ?>
                <!-- <li class="nav-item">
                    <a class="nav-link" href="">
                        <i class="lni lni-chevron-right"></i>
                    </a>
                </li> -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"
                        href="#">
                        <i class="fas fa-globe"></i><?= $this->lang->line('restaurant') ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item"
                                href="<?=site_url('restaurant/index')?>"><?= $this->lang->line('restaurant_mangt') ?></a>
                        </li>
                        <?php if ($admin['admin_type'] != $booking_restricted) { ?>
                            <li><a class="dropdown-item" href="<?= site_url('restaurant/booking'); ?>">
                                    <?= $this->lang->line('restaurant_booking') ?></a>
                            </li>
                           
                        <?php } ?>
                    </ul>
                </li>
            <?php }
            }// in array
                      //----------------------------------coupon tax-------------------------------         
                                  
                                        ?>
                                        <li class="nav-item dropdown">
                                            <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"
                                                href="#">
                                                <i class="fas fa-ticket-alt"></i>&nbsp;&nbsp;Others
                                            </a>
                                            <ul class="dropdown-menu">
                                         <?php   if (in_array($module_array[5]['type'], $agent_access_arr)) {
                                              if ($admin['admin_type'] != 4) {?>
                                        <li class="dropdown-item">
                                            <a class="nav-link" href="<?= site_url('coupons/index'); ?>">
                                                 <?= $this->lang->line('coupons') ?>
                                            </a>
                                        </li>
                                        <?php } }?>


                                        <?php   if (in_array($module_array[6]['type'], $agent_access_arr)) {
                                              if ($admin['admin_type'] != 3) {?>
                                        <li class="dropdown-item">
                                            <a class="nav-link" href="<?= site_url('sales_reports/index'); ?>">
                                                Sales Report
                                            </a>
                                        </li>
                                        <?php } }?>
                                        <?php
                                            //if (!empty($module_array) && in_array($module_array[8]['type'], $agent_access_arr)) {
                                                if ($admin['admin_type'] != 3) {
                                            ?>
                                                    <li>
                                                        <a class="dropdown-item" href="<?= site_url('taxation/index'); ?>">
                                                        &nbsp;&nbsp;  Tax
                                                        </a>
                                                    </li>
                                            <?php
                                            // }
                                            }
                                            ?>
                                    </ul>
                                    </li>
                                       
                            
                           
                    </ul>
                </div>


<?php } // check vendor
} // foreach?>
                <!-- <div class="header-search">
                    <i class="fa-solid fa-xmark the-close"></i>
                    <i class="fa fa-search" aria-hidden="true"></i>
                    <input type="text" placeholder="Search for activities or transport..." autocomplete="off" />
                    <div id="search-results"></div>
                </div> -->
            </div>
        </nav>
    </header>
    <div class="ox-dashboard">
    <!-- Main Content -->
    <div class="container">
    <link href="<?=base_url('assets/css/pagination.css')?>" rel="stylesheet">
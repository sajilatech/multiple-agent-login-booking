<style>
  .nav-link.active {
    background-color: #343a40;
    color: white;
}

.nav-link.active i {
    color: white;
}

</style>
<?php  
   
    $restricted=restricted_regions();
    $accessed=access_regions();
    $agent_type_array=agent_type();
    $language = $this->session->userdata('site_lang');
    $admin=$this->session->userdata('mazaya_in'); 
    $booking_restricted=$restricted['booking'][0];
    $modules_restricted=$restricted['modules'][0];
    //print_r($admin);
    ?>
 <div class="row">
        <div class="col-2">
          <nav id="sidebar" class=" d-md-block  sidebar">
            <ul class="nav flex-column">
      
                <li class="nav-item">
                <a href="<?=base_url('madmin/dashboard')?>" <?php if($title=='Dashboard'){ echo 'class="active" '; }?>>
                  <i class="icons dashboard"></i><?=$this->lang->line('dashboard') ?>  <i class="lni lni-chevron-right"></i></a>
              </li>
           
          
         
  <?php  if($admin['admin_type']!='admin'){ 
                if($admin['admin_type'] != $restricted['usermanagement'][0] && $admin['admin_type'] != $restricted['usermanagement'][1]){?>
                    <li class="nav-item">
                    <a href="<?=site_url('agent_users/list');?>#submenu111" 
                    data-bs-toggle="collapse" 
                    class="<?= $title == 'User Management' ? 'active' : ''; ?>" 
                    aria-expanded="<?= $title == 'User Management' ? 'true' : 'false'; ?>">
                    <i class="fas fa-users"></i>&nbsp; &nbsp;&nbsp;<?=$this->lang->line('user_mangt') ?>
                        <i class="lni lni-chevron-right"></i>
                    </a>
                    <ul class="collapse list-unstyled <?= $title == 'User Management' ? 'show' : ''; ?>" id="submenu111">
                        <li class="nav-item">
                            <a class="nav-link" href="<?=site_url('agent_users/list');?>">
                                <?=$this->lang->line('user_mangt') ?>
                            </a>
                        </li>
                    </ul>
                    </li>
                   
            <?php  }// not 3 and not 4
            if(!empty($accessed['agent_company_access'])){ 
                
                     if($accessed['agent_company_access'][0] ==$admin['admin_type']){
                    ?>
                    <li class="nav-item">
                            <a class="nav-link" href="<?=site_url('agent_company/edit/'.$admin['admin_id']);?>">
                                <?=$this->lang->line('agent_company') ?>
                            </a>
                        </li> 
                    <?php 
                     }
                // }
            }
            
             ?>
            
                <!---------------------------------------Activity-------------------------------------->
   
          <?php  foreach($agent_type_array as $vendor_type){
               
                if ($admin['admin_type'] == $vendor_type['id']) {
                    
                $agent_row = get_row_by_id('m_agent', ['agent_id' => $admin['admin_id']], ['agent_access']);
                
                $agent_access_arr = $agent_row ? json_decode($agent_row->agent_access, true) : [];
                $agent_access_arr = is_array($agent_access_arr) ? $agent_access_arr : [];
                

                if (in_array('Activity', $agent_access_arr)) { 
                     if($admin['admin_type'] != $modules_restricted){
            ?>
        <li class="nav-item">
            <a href="<?=site_url('ma_activity/index');?>#submenu1" 
               data-bs-toggle="collapse" 
               class="<?= $title == 'Activity' ? 'active' : ''; ?>" 
               aria-expanded="<?= $title == 'Activity' ? 'true' : 'false'; ?>">
                <i class="fas fa-running"></i>&nbsp;&nbsp;&nbsp;<?=$this->lang->line('activity') ?>
                <i class="lni lni-chevron-right"></i>
            </a>
            <ul class="collapse list-unstyled <?= $title == 'Activity' ? 'show' : ''; ?>" id="submenu1">
                <li class="nav-item">
                    <a class="nav-link" href="<?=site_url('ma_activity/index');?>">
                        <?=$this->lang->line('activity_mangt') ?>
                    </a>
                </li>
                <?php if($admin['admin_type'] !=$booking_restricted){?>
                <li class="nav-item">
                    <a class="nav-link" href="<?=site_url('ma_activity/bookings');?>">
                        <?=$this->lang->line('activity_booking') ?>
                    </a>
                </li>
                <?php }?>
               
            </ul>
        </li>
<?php       } // not 4
    }  // in array
if (in_array('Hotel Onboarding', $agent_access_arr)) {
    if($admin['admin_type'] != $modules_restricted){
    ?>
             <li>
               <a href="<?=site_url('hotel_onboard/index');?>#submenu4" data-bs-toggle="collapse"
                 class="<?php echo $title == 'Hotel Onboarding' ? 'active' : ''; ?>"
                 aria-expanded="<?php echo $title == 'Hotel Onboarding' ? 'true' : 'false'; ?>">
                 <i class="fas fa-hotel"></i>&nbsp; &nbsp;&nbsp;<?=$this->lang->line('hotelonboard') ?>
                 <i class="lni lni-chevron-right"></i>
               </a>
               <ul class="collapse list-unstyled <?php echo $title == 'Hotel Onboarding' ? 'show' : ''; ?>" id="submenu4">
                   <li class="nav-item">
                       <a class="nav-link" href="<?=site_url('hotel_onboard/index');?>">
                           <?=$this->lang->line('hotelonboard_mangt') ?>
                       </a>
                   </li>
                   <?php if($admin['admin_type'] !=$booking_restricted){?>
                    <li class="nav-item">
                          <a class="nav-link" href="<?=site_url('hotel_onboard/hotelBooking');?>">
                          <?=$this->lang->line('hotelonboard_booking') ?>
                          </a>
                      </li>
                      <?php }?>
               </ul>
            </li>
          
  <?php }// not 4
  }// not array
    if (in_array('Holiday Packages', $agent_access_arr)) { 
        if($admin['admin_type'] != $modules_restricted){
        ?>
                <li>
                    <a href="<?= site_url('holiday_package/index'); ?>#submenu13" 
                       data-bs-toggle="collapse" 
                       class="<?= $title == 'Holiday Packages' ? 'active' : ''; ?>" 
                       aria-expanded="<?= $title == 'Holiday Packages' ? 'true' : 'false'; ?>">  
                        <i class="fas fa-globe"></i>&nbsp; &nbsp; &nbsp;<?=$this->lang->line('holiday_package') ?>
                        <i class="lni lni-chevron-right"></i>
                    </a>
                    <ul class="collapse list-unstyled <?= $title == 'Holiday Packages' ? 'show' : ''; ?>" id="submenu13">
                        <li class="nav-item">
                            <a class="nav-link" href="<?= site_url('holiday_package/index'); ?>">
                                <?=$this->lang->line('holiday_pck_mangt') ?>
                            </a>
                        </li>
                        
                        <?php if($admin['admin_type'] !=$booking_restricted){?>
                        
                        <li class="nav-item">
                            <a class="nav-link" href="<?= site_url('holiday_package/holidayBooking'); ?>">
                                <?=$this->lang->line('holiday_pck_booking') ?>
                            </a>
                        </li>
                        <?php }?>
                        <!--<li class="nav-item">-->
                        <!--    <a class="nav-link" href="<?= site_url('holiday_themes/index'); ?>">-->
                        <!--        <?=$this->lang->line('category') ?>-->
                        <!--    </a>-->
                        <!--</li>-->
                    </ul>
                </li>
        <?php }// not 4
            }// not in array
            if (in_array('Transport', $agent_access_arr)) { 
                if($admin['admin_type'] != $modules_restricted){
                ?>
                        <li>
                            <a href="<?=site_url('transport/index');?>#submenu14" 
                               data-bs-toggle="collapse" 
                               class="<?= $title == 'Transport' ? 'active' : ''; ?>"
                               aria-expanded="<?= $title == 'Transport' ? 'true' : 'false'; ?>"> 
                                <i class="fas fa-car"></i>&nbsp;&nbsp;&nbsp;<?=$this->lang->line('transport') ?> 
                                <i class="lni lni-chevron-right"></i>
                            </a>
                            <ul class="collapse list-unstyled <?= $title == 'Transport' ? 'show' : ''; ?>" id="submenu14">
                                <li class="nav-item">
                                    <a class="nav-link" href="<?=site_url('transport/index');?>">
                                        <?=$this->lang->line('vehicle_mangt') ?>
                                    </a>
                                </li>
                                <?php if($admin['admin_type'] !=$booking_restricted){?>
                                <li class="nav-item">
                                    <a class="nav-link" href="<?=site_url('transport/transportBooking');?>">
                                        <?=$this->lang->line('vehicle_booking') ?>
                                    </a>
                                </li>
                                <?php }?>
                                <!--<li class="nav-item">-->
                                <!--    <a class="nav-link" href="<?=site_url('main_item/category');?>">-->
                                <!--        <?=$this->lang->line('manage_categories') ?>-->
                                <!--    </a>-->
                                <!--</li>-->
                            </ul>
                        </li>
                <?php }// not 4
                }//not in array
                    
                    if (in_array('Restaurant', $agent_access_arr)) { 
                        if($admin['admin_type'] != $modules_restricted){
                        ?>
                                <li>
                                    <a href="<?= site_url('restaurant/index'); ?>#submenu77" 
                                       data-bs-toggle="collapse" 
                                       class="<?= $title == 'Restaurant' ? 'active' : ''; ?>" 
                                       aria-expanded="<?= $title == 'Restaurant' ? 'true' : 'false'; ?>">  
                                        <i class="fas fa-globe"></i>&nbsp; &nbsp; &nbsp;<?=$this->lang->line('restaurant') ?>
                                        <i class="lni lni-chevron-right"></i>
                                    </a>
                                    <ul class="collapse list-unstyled <?= $title == 'Restaurant' ? 'show' : ''; ?>" id="submenu77">
                                        <li class="nav-item">
                                            <a class="nav-link" href="<?= site_url('restaurant/index'); ?>">
                                                <?=$this->lang->line('restaurant_mangt') ?>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <!--<a class="nav-link" href="<?= site_url('restaurant/booking'); ?>">-->
                                                <?=$this->lang->line('restaurant_booking') ?>
                                            <!--</a>-->
                                        </li>
                                      
                                    </ul>
                                </li>
                        <?php }// not 4
                            } // not inarray
                            if (in_array('Coupons', $agent_access_arr)) { 
                                if($admin['admin_type'] != 4){

                                ?>
                                  <li class="nav-item">
                                                            <a href="<?=base_url('coupons/index')?>" <?php if($title=='Coupons'){ echo 'class="active" '; }?>>
                                                            <i class="fas fa-ticket-alt"></i>&nbsp; &nbsp;&nbsp; <?=$this->lang->line('coupons') ?>  </a>
                                                          </li>
                                                          <?php
                                }



                                                          
                                                        }// not in array
                                                        ?>


                                                        <li class="nav-item">
                                                            <a href="<?=base_url('reports/index')?>" <?php if($title=='Reports'){ echo 'class="active" '; }?>>
                                                            <i class="fas fa-ticket-alt"></i>&nbsp; &nbsp;&nbsp; <?=$this->lang->line('reports') ?> Reports </a>
                                                          </li>
                                                          <?php

                                                    }//type loop
        }// loop
    }//admin not if
                
  /*==========================ORYX ADMIN =====================================*/?>
  <?php $data['admin'] = $admin;
echo $this->load->view('layout/admin_sidebar_view', $data);?>
  
  

           <!--------------------------------------aDMIN ONLY END--------------------------------->
          
            </ul>

          </nav>
     
        </div>
        
      
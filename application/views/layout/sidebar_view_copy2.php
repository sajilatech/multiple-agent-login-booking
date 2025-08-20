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
   
      $language = $this->session->userdata('site_lang');
      $admin=$this->session->userdata('mazaya_in'); 
     
    ?>
 <div class="row">
        <div class="col-2">
          <nav id="sidebar" class=" d-md-block  sidebar">
            <ul class="nav flex-column">
      
                <li class="nav-item">
                <a href="<?=base_url('madmin/dashboard')?>" <?php if($title=='Dashboard'){ echo 'class="active" '; }?>>
                  <i class="icons dashboard"></i><?=$this->lang->line('dashboard') ?>  <i class="lni lni-chevron-right"></i></a>
              </li>
           
           <!---------------------------------------Activity-------------------------------------->
            <?php if($admin['admin_type']=='agent'){
              $agent_row=get_row_by_id('m_agent', array('agent_id'=>$admin['admin_id']), array('agent_access'));
              $agent_access_arr=json_decode($agent_row->agent_access,true);
              if (in_array('Activity', $agent_access_arr)) {
              ?>
              <li class="nav-item">
                <a href="<?=site_url('ma_activity/index');?>#submenu1" data-bs-toggle="collapse" class="<?php echo $title == 'Activity' ? 'active' : ''; ?>" 
                  aria-expanded="<?php echo $title == 'Activity' ? 'true' : 'false'; ?>">
                  <i class="fas fa-running"></i>&nbsp;&nbsp;&nbsp;<?=$this->lang->line('activity') ?>
                  <i class="lni lni-chevron-right"></i>
                </a>
                <ul class="collapse list-unstyled <?php echo $title == 'Activity' ? 'show' : ''; ?>" id="submenu1">
                   
                    <li class="nav-item">
                        <a class="nav-link" href="<?=site_url('ma_activity/index');?>" >
                        <?=$this->lang->line('activity_mangt') ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?=site_url('ma_activity/bookings');?>">
                        <?=$this->lang->line('activity_booking') ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?=site_url('activity_category/category');?>">
                        <?=$this->lang->line('manage_categories') ?>
                        </a>
                    </li>
                </ul>
            </li>
            <?php }?>
<?php }
else{?>
<li class="nav-item">
                <a href="<?=site_url('ma_activity/index');?>#submenu1" data-bs-toggle="collapse" class="<?php echo $title == 'Activity' ? 'active' : ''; ?>" 
                  aria-expanded="<?php echo $title == 'Activity' ? 'true' : 'false'; ?>">
                  <i class="fas fa-running"></i>&nbsp;&nbsp;&nbsp;<?=$this->lang->line('activity') ?>
                  <i class="lni lni-chevron-right"></i>
                </a>
                <ul class="collapse list-unstyled <?php echo $title == 'Activity' ? 'show' : ''; ?>" id="submenu1">
                   
                    <li class="nav-item">
                        <a class="nav-link" href="<?=site_url('ma_activity/index');?>" >
                        <?=$this->lang->line('activity_mangt') ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?=site_url('ma_activity/bookings');?>">
                        <?=$this->lang->line('activity_booking') ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?=site_url('activity_category/category');?>">
                        <?=$this->lang->line('manage_categories') ?>
                        </a>
                    </li>
                </ul>
            </li>
<?php }?>
 
                     <!---------------------------------------HOtel Onboard -------------------------------------->
  <?php   if($admin['admin_type']=='agent'){
        $agent_row=get_row_by_id('m_agent', array('agent_id'=>$admin['admin_id']), array('agent_access'));
  $agent_access_arr=json_decode($agent_row->agent_access,true);
  if (in_array('Activity', $agent_access_arr)) {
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
             </ul>
          </li>
        
<?php }}
else{?>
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

                  <li class="nav-item">
                        <a class="nav-link" href="<?=site_url('hotel_category/index');?>">
                        <?=$this->lang->line('manage_categories') ?>
                        </a>
                    </li>
              </ul>
          </li>
        
<?php }?>
<!---------------------------------Holiday Packages------------------------------->
<?php
if($admin['admin_type']=='agent'){
      $agent_row=get_row_by_id('m_agent', array('agent_id'=>$admin['admin_id']), array('agent_access'));
  $agent_access_arr=json_decode($agent_row->agent_access,true);
  if (in_array('Activity', $agent_access_arr)) {
?>
          <li>
            <a href="<?php echo site_url('holiday_package/index');?>#submenu13" data-bs-toggle="collapse" 
              class="<?php echo $title == 'Holiday Packages' ? 'active' : ''; ?>" 
              aria-expanded="<?php echo $title == 'Holiday Packages' ? 'true' : 'false'; ?>">  <i class="lni lni-chevron-right"></i>
              <i class="fas fa-globe"></i>&nbsp; &nbsp; &nbsp;<?=$this->lang->line('holiday_package') ?>
              <i class="lni lni-chevron-right"></i>
            </a>
            <ul class="collapse list-unstyled <?php echo $title == 'Holiday Packages' ? 'show' : ''; ?>" id="submenu13">
                <li class="nav-item">
                    <a class="nav-link" href="<?=site_url('holiday_package/index');?>">
                        <?=$this->lang->line('holiday_pck_mangt') ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?=site_url('holiday_package/holidayBooking');?>">
                        <?=$this->lang->line('holiday_pck_booking') ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?=site_url('holiday_themes/index');?>">
                        <?=$this->lang->line('category') ?>
                    </a>
                </li>
            </ul>
        </li>
<?php }}
else{?>
 <li>
            <a href="<?php echo site_url('holiday_package/index');?>#submenu13" data-bs-toggle="collapse" 
              class="<?php echo $title == 'Holiday Packages' ? 'active' : ''; ?>" 
              aria-expanded="<?php echo $title == 'Holiday Packages' ? 'true' : 'false'; ?>"> 
              <i class="fas fa-globe"></i>&nbsp; &nbsp; &nbsp;<?=$this->lang->line('holiday_package') ?>
              <i class="lni lni-chevron-right"></i>
            </a>
            <ul class="collapse list-unstyled <?php echo $title == 'Holiday Packages' ? 'show' : ''; ?>" id="submenu13">
                <li class="nav-item">
                    <a class="nav-link" href="<?=site_url('holiday_package/index');?>">
                        <?=$this->lang->line('holiday_pck_mangt') ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?=site_url('holiday_package/holidayBooking');?>">
                        <?=$this->lang->line('holiday_pck_booking') ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?=site_url('holiday_themes/index');?>">
                        <?=$this->lang->line('category') ?>
                    </a>
                </li>
            </ul>
        </li>
<?php }?>
<!--------------------------------------Transport----------------------------------------------------------------->
<?php 
if($admin['admin_type']=='agent'){
  $agent_row=get_row_by_id('m_agent', array('agent_id'=>$admin['admin_id']), array('agent_access'));
  $agent_access_arr=json_decode($agent_row->agent_access,true);
  if (in_array('Activity', $agent_access_arr)) {
?>

        <li>
            <a href="<?=site_url('transport/index');?>#submenu14" data-bs-toggle="collapse" class="<?php echo $title == 'Transport' ? 'active' : ''; ?>"
                aria-expanded="<?php echo $title == 'Transport' ? 'true' : 'false'; ?>"> 
                <i class="fas fa-car"></i>&nbsp;&nbsp;&nbsp;<?=$this->lang->line('transport') ?> <i class="lni lni-chevron-right"></i>
            </a>
            <ul class="collapse list-unstyled <?php echo $title == 'Transport' ? 'show' : ''; ?>" id="submenu14">
                <li class="nav-item">
                  <a class="nav-link" href="<?=site_url('transport/index');?>">
                      <?=$this->lang->line('vehicle_mangt') ?>
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="<?=site_url('transport/transportBooking');?>">
                      <?=$this->lang->line('vehicle_booking') ?>
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="<?=site_url('main_item/category');?>">
                      <?=$this->lang->line('manage_categories') ?>
                  </a>
                </li>
            </ul>
          </li>
<?php }}
else{?>
 <li>
            <a href="<?=site_url('transport/index');?>#submenu14" data-bs-toggle="collapse" class="<?php echo $title == 'Transport' ? 'active' : ''; ?>"
                aria-expanded="<?php echo $title == 'Transport' ? 'true' : 'false'; ?>">  <i class="lni lni-chevron-right"></i>
                <i class="fas fa-car"></i>&nbsp;&nbsp;&nbsp;<?=$this->lang->line('transport') ?>
            </a>
            <ul class="collapse list-unstyled <?php echo $title == 'Transport' ? 'show' : ''; ?>" id="submenu14">
                <li class="nav-item">
                  <a class="nav-link" href="<?=site_url('transport/index');?>">
                      <?=$this->lang->line('vehicle_mangt') ?>
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="<?=site_url('transport/transportBooking');?>">
                      <?=$this->lang->line('vehicle_booking') ?>
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="<?=site_url('main_item/category');?>">
                      <?=$this->lang->line('manage_categories') ?>
                  </a>
                </li>
            </ul>
          </li>
<?php }?>
<!-------------------------Advertisements-------------------------------------->
<li class="nav-item">
                        <a class="nav-link" href="<?=site_url('ads/index');?>" >
                        <i class="fa fa-bullhorn"></i> &nbsp; &nbsp;  <?=$this->lang->line('ads') ?>
                        </a>
                    </li>
<!---------------------------------------Famous Places End-------------------------------------->
<?php   if($admin['admin_type']=='admin'){?>
<li class="nav-item">
                        <a class="nav-link" href="<?=site_url('famous_place/index');?>" >
                        <i class="fas fa-landmark"></i> &nbsp;&nbsp;&nbsp; <?=$this->lang->line('famous_place') ?>
                        </a>
                    </li>
                     <li class="nav-item">
                        <a class="nav-link" href="<?=site_url('famous_place_type/index');?>" >
                        <i class="fa fa-camera"></i> &nbsp;&nbsp;&nbsp; <?=$this->lang->line('fplace_type') ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?=site_url('events/index');?>" >
                       <i class="fas fa-calendar-alt"></i> &nbsp;&nbsp;&nbsp; <?=$this->lang->line('events') ?>
                        </a>
                    </li>
<li class="nav-item">
                        <a class="nav-link" href="<?=site_url('event_category/index');?>" >
                        <i class="fa fa-camera"></i> &nbsp;&nbsp;&nbsp; <?=$this->lang->line('event_category') ?>
                        </a>
                    </li>
                    <?php }?>
             <!------------------------------ADMIN ONLY------------------------------------->
             <?php if($admin['admin_type']=='admin'){?>
                          <li class="nav-item">
                            <a href="<?=base_url('company/index')?>" <?php if($title=='Company'){ echo 'class="active" '; }?>>
                            <i class="fas fa-briefcase"></i>&nbsp; &nbsp;&nbsp; <?=$this->lang->line('company') ?>  </a>
                          </li>
                          <li class="nav-item">
                            <a href="<?=base_url('agent/index')?>" <?php if($title=='Agent'){ echo 'class="active" '; }?>>
                            <i class="fas fa-users"></i>&nbsp; &nbsp;&nbsp;<?=$this->lang->line('agent') ?>  </a>
                          </li>
                          <li class="nav-item">
                            <a href="<?=base_url('contacts/edit/1')?>" <?php if($title=='Contacts'){ echo 'class="active" '; }?>>
                            <i class="fas fa-phone"></i>&nbsp; &nbsp;&nbsp;Contact Form  </a>
                          </li>
                          <li class="nav-item">
                            <a href="<?=base_url('country/index/country')?>" <?php if($title=='Country'){ echo 'class="active" '; }?>>
                            <i class="fas fa-globe"></i>&nbsp; &nbsp;&nbsp;<?=$this->lang->line('country') ?> </a>
                          </li>
                          <li class="nav-item">
                            <a href="<?=base_url('country/index/state')?>" <?php if($title=='State'){ echo 'class="active" '; }?>>
                            <i class="fas fa-map-marker-alt"></i>&nbsp; &nbsp;&nbsp;<?=$this->lang->line('state') ?>  </a>
                          </li>
                          <li class="nav-item">
                            <a href="<?=base_url('country/index/city')?>" <?php if($title=='City'){ echo 'class="active" '; }?>>
                            <i class="fas fa-city"></i>&nbsp; &nbsp;&nbsp;<?=$this->lang->line('city') ?> </a>
                          </li>
                        
           <?php }?>
           <!--------------------------------------aDMIN ONLY END--------------------------------->
          
            </ul>

          </nav>
     
        </div>
        
      
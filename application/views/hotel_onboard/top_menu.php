<link href="<?=base_url('assets/css/top_menu.css')?>" rel="stylesheet">

<?php if(isset($hotel_onboarding_id)){
  $id=$hotel_onboarding_id;
}else{ $id="";}?>
<nav class="top-menu">
        <ul>
          <?php  
          if($page=='main'){?>
          <li><a  class="active">Hotel Onboarding Details</a></li>
     <?php     }
          else{?>
          <li><a href="<?php echo site_url('hotel_onboard/edit/'.$id);?>">Hotel Onboarding Details</a></li>
          <?php }?>

          
         
              <?php if($page=='reservation_policy'){?>
                <li><a  class="active">Reservation Policy</a></li> 
            <?php }
            else {?>
              <li><a href="<?php echo site_url('hotel_onboard/reservation_policy/'.$id);?>">Reservation Policy</a></li> 
             <?php }
                 if($page=='room_accessibility'){?>
             
            <li><a class="active">Room Accessibility</a></li>
            <?php }else{?>
               <li><a href="<?php echo site_url('hotel_onboard/room_accessibility/'.$id);?>">Room Accessibility</a></li>
            <?php }
            
            if($page=='property_accessibility'){?>
             
                <li><a class="active">Property Accessibility</a></li>
                <?php }else{?>
                   <li><a href="<?php echo site_url('hotel_onboard/property_accessibility/'.$id);?>">Property Accessibility</a></li>
                <?php }
                if($page=='clarifications'){?>
             
                    <li><a class="active">Clarifications</a></li>
                    <?php }else{?>
                      <li><a href="<?php echo site_url('hotel_onboard/clarifications/'.$id);?>">Clarifications</a></li>
                    <?php }
            ?>
             <?php if($page=='room'){?>
            <li><a   class="active">Rooms</a></li>
            <?php } else{?>
              <li><a href="<?php echo site_url('hotel_onboard/room_add/'.$id);?>" >Rooms</a></li>
              <?php }?>
        </ul>
    </nav>
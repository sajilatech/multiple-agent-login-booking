
<style>
.top-menu {
    background-color: rgba(138, 21, 56);
    overflow: hidden;
}

.top-menu ul {
    list-style-type: none;
    margin: 0;
    padding: 0;
    display: flex;
}

.top-menu li {
    flex: 1;
    text-align: center;
}

.top-menu li a {
    display: block;
    color: white;
    text-align: center;
    padding: 14px 16px;
    text-decoration: none;
    transition: background-color 0.3s ease;
}

.top-menu li a:hover {
    background-color:rgba(138, 21, 56);
}

/* Active menu item */
.top-menu li a.active {
    background-color: white; /* Green background for the active item */
    color:rgba(138, 21, 56);
}
</style>

<?php if(isset($hotel_onboarding_id)){
  $id=$hotel_onboarding_id;
}else{ $id="";}?>
<nav class="top-menu">
        <ul>
          <?php if($page=='main'){?>
          <li><a  class="active">Hotel Onboarding Details</a></li>
     <?php     }
          else{?>
          <li><a href="<?php echo site_url('hotel_onboard/edit/'.$id);?>" class="active">Hotel Onboarding Details</a></li>
          <?php }?>

          
          <?php if($page=='room'){?>
            <li><a   class="active">Rooms</a></li>
            <?php } else{?>
              <li><a href="<?php echo site_url('hotel_onboard/room_add/'.$id);?>" >Rooms</a></li>
              <?php }?>
              <?php if($page=='terms'){?>
                <!-- <li><a  class="active">Terms & Conditions</a></li> -->
            <?php }
            else {?>
             <!-- <li><a href="<?php echo site_url('hotel_onboard/terms_conditions/'.$id);?>">Terms & Conditions</a></li> -->
             <?php }
                 if($page=='cancelation'){?>
             ?>
            <li><a class="active">Cancellation Policy</a></li>
            <?php }else{?>
              <!-- <li><a href="<?php echo site_url('hotel_onboard/cancellation_policy/'.$id);?>">Cancellation Policy</a></li> -->
            <?php }?>
        </ul>
    </nav>
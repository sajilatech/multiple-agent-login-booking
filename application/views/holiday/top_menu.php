<link href="<?=base_url('assets/css/top_menu.css')?>" rel="stylesheet">

<?php if(isset($holiday_package_id)){
  $id=$holiday_package_id;
}else{ $id="";}?>
<nav class="top-menu">
        <ul>
          <?php  
          if($page=='main'){?>
          <li><a  class="active">Packages</a></li>
     <?php     }
          else{?>
          <li><a href="<?php echo site_url('holiday_package/editPackage/'.$id);?>">Packages</a></li>
          <?php }?>

          
         
              <?php if($page=='cancellationpolicy'){?>
                <li><a  class="active">Cancellation Policy</a></li> 
            <?php }
            else {?>
              <li><a href="<?php echo site_url('holiday_package/cancellationpolicy/'.$id);?>">Cancellation Policy</a></li> 
             <?php }
                 if($page=='insurancepolicy'){?>
             
            <li><a class="active">Insurance Policy</a></li>
            <?php }else{?>
               <li><a href="<?php echo site_url('holiday_package/insurancepolicy/'.$id);?>">Insurance Policy</a></li>
            <?php }
            
            if($page=='accessibility'){?>
             
                <li><a class="active">Accessibility</a></li>
                <?php }else{?>
                   <li><a href="<?=site_url('holiday_package/accessibility/'.$id);?>">Accessibility</a></li>
                <?php }
                if($page=='bookingpolicy'){?>
             
                    <li><a class="active">Booking Policy</a></li>
                    <?php }else{?>
                      <li><a href="<?=site_url('holiday_package/bookingpolicy/'.$id);?>">Booking Policy</a></li>
                    <?php }
            ?>
             <?php if($page=='guidelines'){?>
            <li><a   class="active">Guidelines</a></li>
            <?php } else{?>
              <li><a href="<?php echo site_url('holiday_package/guidelines/'.$id);?>" >Guidelines</a></li>
              <?php }?>

              <?php if($page=='activity'){?>
            <li><a   class="active">Package Activities</a></li>
            <?php } else{?>
              <li><a href="<?=site_url('holiday_package/edit_activity/'.$id);?>" >Package Activities</a></li>
              <?php }?>
        </ul>
    </nav>
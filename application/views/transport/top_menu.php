<link href="<?=base_url('assets/css/top_menu.css')?>" rel="stylesheet">

<?php if(isset($vehicle_id)){
  $id=$vehicle_id;
}else{ $id="";}?>
<nav class="top-menu">
        <ul>
          <?php  
          if($page=='main'){?>
          <li><a  class="active">Transport</a></li>
     <?php     }
          else{?>
          <li><a href="<?=site_url('transport/edit/'.$id);?>">Transport</a></li>
          <?php }?>

          
         
              <?php if($page=='cancellationpolicy'){?>
                <li><a  class="active">Cancellation Policy</a></li> 
            <?php }
            else {?>
              <li><a href="<?=site_url('transport/cancellationpolicy/'.$id);?>">Cancellation Policy</a></li> 
             <?php }
                 if($page=='insurancepolicy'){?>
             
            <li><a class="active">Insurance Policy</a></li>
            <?php }else{?>
               <li><a href="<?=site_url('transport/insurancepolicy/'.$id);?>">Insurance Policy</a></li>
            <?php }
            
            if($page=='accessibility'){?>
             
                <li><a class="active">Specifications</a></li>
                <?php }else{?>
                   <li><a href="<?=site_url('transport/specifications/'.$id);?>">Specifications</a></li>
                <?php }
                if($page=='bookingpolicy'){?>
             
                    <li><a class="active">Booking Policy</a></li>
                    <?php }else{?>
                      <li><a href="<?=site_url('transport/bookingpolicy/'.$id);?>">Booking Policy</a></li>
                    <?php }
            ?>
             <?php if($page=='guidelines'){?>
            <li><a   class="active">Guidelines</a></li>
            <?php } else{?>
              <li><a href="<?php echo site_url('transport/guidelines/'.$id);?>" >Guidelines</a></li>
              <?php }?>

            
        </ul>
    </nav>
<link href="<?=base_url('assets/css/top_menu.css')?>" rel="stylesheet">

<?php if(isset($restaurant_id)){
  $id=$restaurant_id;
}else{ $id="";}?>
<nav class="top-menu">
        <ul>
          <?php  
          if($page=='main'){?>
          <li><a  class="active">Restaurant</a></li>
     <?php     }
          else{?>
          <li><a href="<?=site_url('restaurant/edit/'.$id);?>">Restaurant</a></li>
          <?php }?>

          <?php  
          if($page=='branch'){?>
          <li><a  class="active">Branches</a></li>
     <?php     }
          else{?>
          <li><a href="<?=site_url('restaurant/branch/'.$id);?>">Branches</a></li>
          <?php }?>
         
            
        </ul>
    </nav>
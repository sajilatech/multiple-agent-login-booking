
  <?php if($temp=='activity' && $module=='1'){?>

     


        <select name="activity" id="activity_id"  class="form-control"   data-validation="required">
         <option value="">--select--</option>
          <option value="0">All Activity</option>
         <?php foreach($activity_rows as $rows){ 
            $name_arr=json_decode($rows->activity_title,true);
            $name_arr=$name_arr[0];
            ?>
            <option value="<?=$rows->activity_id ?>"><?=$name_arr['english']?></option>
          <?php } ?>
         </select>
         
    
 <?php }
 
 
 
 if($temp=='restaurant' && $module=='5'){?>

    <label for="title1" class="form-label"> Select Restaurants </label>


<select name="restaurants"  class="selectbox"  onchange="ajax_display(this.value,'<?=site_url('coupons/ajax_modules')?>','branches')" data-validation="required">
         <option value="">--select--</option>
         <?php foreach($restaurant_rows as $rows){
            $name_arr=json_decode($rows->res_name,true);
         
            ?>
          <option value="<?=$rows->res_id?>"><?= $name_arr['english']?></option>
        <?php } ?>
         </select>
         <div id="div_branches">
<div>
    
 <?php }
 if($temp=='branches'){?>
         <?php foreach($branch_rows as $rows){ ?>
            <input type="checkbox" name="branches[]" value="<?=$rows->res_branch_id ?>">
         <?php 
         $address_arr=json_decode($rows->res_branch_address);
         echo $address_arr[0]->english.' '.$rows->res_city.' '.$rows->res_country.'</p>';?>
        <?php } ?>
         
        
 <?php

 }?>
 

 <script>
  function ajax_display(id, url, div){ 
    $.ajax({
    type: 'POST',
    url: url,
    data: { 'by_id': id, 'mod': div },  
    dataType: "html",
    success: function(data) {
        $("#div_" + div).html(data);
    },
    error: function(xhr, status, error) {
        console.log("Error: " + error); 
    }
});
    }
  </script>
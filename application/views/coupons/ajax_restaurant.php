
 <?php if($mod=='restaurant' && $module=='5'){?>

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
 if($mod=='branches'){?>
         <?php foreach($branch_rows as $rows){ ?>
            <input type="checkbox" name="branches[]" value="<?=$rows->res_branch_id ?>">
         <?php 
         $address_arr=json_decode($rows->res_branch_address);
         echo $address_arr[0]->english.' '.$rows->res_city.' '.$rows->res_country.'</p>';?>
        <?php } ?>
         
        
 <?php

 }?>
 

 <script>
  function ajax_display(id, url, div){ alert(id);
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
 <?php 


 if($child_or_adult=='3'){
        $child_min_age = !empty($get_row) ? $get_row->child_min_age : "";
$adult_max_age = !empty($get_row) ? $get_row->adult_max_age : "";
        ?>
 
 <div class="row">
                        <div class="col">
    <label>Child Minimum Age:</label>
            <input type="number"  id="child_min_age" onkeyup="validateAge()" name="child_min_age"  value="<?=set_value('child_min_age') ? set_value('child_min_age'):$child_min_age ?>"   class="form-control small-input">
           <span id="child-age-error" style="color: red;"></span>
        </div>
         <div class="col">
            <label>Adult Maximum Age:</label>
            <input type="number"  name="adult_max_age" id="adult_max_age" onkeyup="validateAge()" value="<?=set_value('adult_max_age')? set_value('adult_max_age'): $adult_max_age ?>"class="form-control small-input">
    <span id="adult-age-error" style="color: red;"></span>
   </div>
   </div>
    <?php }
      else if($child_or_adult=='1'){
        $adult_max_age = !empty($get_row) ? $get_row->adult_max_age : "";
        ?>
       <div class="row">
      <div class="col">
            <label>Adult Maximum Age:</label>
            <input type="number"  name="adult_max_age" id="adult_max_age" onkeyup="validateAge()" value="<?=set_value('adult_max_age')? set_value('adult_max_age'): $adult_max_age ?>"class="form-control small-input">
  <span id="adult-age-error" style="color: red;"></span>
   </div>
   </div>
    
    <?php 
     }
    else if($child_or_adult=='2'){
         $child_min_age = !empty($get_row) ? $get_row->child_min_age : "";
     ?>
      <div class="row">
        <div class="col">
    <label>Child Minimum Age:</label>
            <input type="number"  name="child_min_age" id="child_min_age" onkeyup="validateAge()" value="<?=set_value('child_min_age') ? set_value('child_min_age'):$child_min_age ?>" class="form-control small-input">
        <span id="child-age-error" style="color: red;"></span>
        </div>
   </div>
   <?php }?>
   <span id="age-error" style="color: red;"></span>
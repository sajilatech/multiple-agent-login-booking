<?php 
if($by_id=='1'){

     foreach($days_array as $days){?>

        <input type="checkbox" checked  name="days_checked[]" class="form-label" value="<?=$days['id']?>"><?=$days['type']?>

<?php }

 } 

 if($by_id=='0'){
 foreach($days_array as $days){?>

<input type="checkbox"   class="form-label"  name="days_checked[]" value="<?=$days['id']?>"><?=$days['type']?>

<?php }  }
 ?>
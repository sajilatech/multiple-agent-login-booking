 <?php if(!empty($cities)){?>
    <select name="city" class="form-control" data-validation="required" >
         <option value=" ">---Select --</option>
                                     <?php foreach($cities as $row){?>
                                     <option value="<?=$row->ci_id?>"><?=$row->name?></option>
                                      <?php 
                                     }?>

                                    </select>
  
  <?php 
  }
  
  else{ echo "No Cities"; 
  }?>
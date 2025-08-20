 <?php if(!empty($cities)){?>
    <select name="scity" class="selectbox" data-validation="required" >
         <option value=" ">---Select --</option>
                                     <?php foreach($cities as $row){?>
                                     <option value="<?=$row->ci_id?>" <?php if(set_value('scity')==$row->ci_id){ echo 'selected';}?> ><?=$row->name?></option>
                                      <?php 
                                     }?>

                                    </select>
  
  <?php 
  }
  
  else{ echo "No Cities"; 
  }?>
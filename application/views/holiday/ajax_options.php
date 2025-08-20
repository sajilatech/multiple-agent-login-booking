  <?php 
 
  
  if(!empty($states)){?>
 
                                    
                                    
                                     
                                      <select name="state" class="selectbox" data-validation="required" onChange="get_select(this.value, '<?=base_url()?>holiday_package/ajax_get_options/','City');">
                                     <option value=" ">---Select --</option>
                                     <?php foreach($states as $row){?>
                                     <option value="<?=$row->id?>"><?=$row->name?></option>
                                      <?php 
                                     }?>

                                    </select>
                                
                                  <?php 
  }else{
 
 echo "No States";
  }
  

 
  ?>
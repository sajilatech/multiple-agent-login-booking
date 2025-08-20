    <?php  foreach ($payment_methods as $method) { 
        if($selected_type_id ==$method['id']){
            if(isset($method['sub_types'])){ ?>
            <div class="mb-3" >
             <div class="form-label"> Pay Type  </div>
                          
                          <select name="pay_type" class="form-select"  id="pay_type" >
                          <?php foreach ($method['sub_types'] as $sub_type) {?>
                            <option value="<?=$sub_type['id']?>"><?=$sub_type['type']?></option> 
                            <?php   }?>
                            </select>
            </div>
            </div>
           
            <?php
            }
            } 
            else{?>

          <?php   }
        }
        ?>

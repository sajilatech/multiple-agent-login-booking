<?php if(!empty($fuel_sub_type) || $fuel_sub_type=='0'){?>
<select name="fuel_sub_type" class="selectbox">
				 <option value="0">--Sub Type</option>
				 <?php foreach($fuel_sub_type as $raw){?> 
				 <option value="<?php echo $raw->id;?>"><?php echo $raw->type;?></option>
          <?php } ?>
			</select>
            <?php }?>

<select name="sstate" class="selectbox" onChange="selection(this.value,'<?=site_url('transport/selection')?>','txtmsg2','cityselection');">
				 <option value="0">select state</option>
				 <?php foreach($sta as $raw){?> 
				 <option value="<?php echo $raw->id;?>" ><?php echo $raw->name;?></option>
          <?php } ?>
			</select>

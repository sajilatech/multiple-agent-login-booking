<!--<div id="txtmsg1">           -->
<select name="sstate" id="sstate" class="selectbox" onChange="active(this.value,'<?=site_url('country/selection')?>','txtmsg2','cityselection');">
				 <option value="0">select state</option>
				 <?php foreach($sta as $raw){?> 
				 <option value="<?php echo $raw->id;?>"><?php echo $raw->name;?></option>
          <?php } ?>
			</select>
<!--</div>-->
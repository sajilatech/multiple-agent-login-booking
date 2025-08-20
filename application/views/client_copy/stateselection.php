<div id="txtmsg1">           
             <select name="cstate" class="form-control" onChange="active2(this.value);">
				 <option value="0">select state</option>
				 <?php foreach($sta ->result() as $raw){?> 
				 <option value="<?php echo $raw->id;?>"><?php echo $raw->name;?></option>
          <?php } ?>
            </select>
</div>
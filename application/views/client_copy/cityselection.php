<div id="txtmsg2">           
             <select name="ccity" class="form-control">
				 <option value="0">select city</option>
				 <?php foreach($cit ->result() as $raw){?> 
				 <option value="<?php echo $raw->id;?>"><?php echo $raw->name;?></option>
          <?php } ?>
            </select>
</div>
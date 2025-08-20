<!--<div id="txtmsg2">           -->
<select name="scity" id="scity" class="selectbox" >
				 <option value="0">select city</option>
				 <?php foreach($cit as $raw){?> 
				 <option value="<?php echo $raw->ci_id;?>"><?php echo $raw->name;?></option>
          <?php } ?>
            </select>
            <!--</div>-->
<select name="subcategory" id="subcategory" class="selectbox" data-validation="required" >
        <option value="">Select Category</option>
        <?php foreach($subcategory as $raw){?>
        <option value="<?php echo $raw->tv_category_id;?>">
        <?php echo $raw->tv_category_name;?></option>
            <?php } ?>
</select> 
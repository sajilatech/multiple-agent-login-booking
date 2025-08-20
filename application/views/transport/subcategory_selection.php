<?php if($mod=='subCategory'){ ?>
    <select name="subcategory" class="selectbox" data-validation="required" onChange="selection(this.value,'<?=site_url('transport/selection')?>','divsub_sub_category','sub_subCategory');" >
                <option value="">Select Category</option>
                <!-- ----Sub category----- -->
                <?php foreach($sub_category as $raw){?>
                <option value="<?php echo $raw->tv_category_id;?>">
                <?php echo $raw->tv_category_name;?></option>
                <?php } ?>
    </select>
            						
<?php }
if($mod=='sub_subCategory'){
?>
 <select name="sub_subcategory" class="selectbox" data-validation="required" >
                        <option value="">Select Modal</option>
                        <?php foreach($sub_sub_category as $raw){?>
            						<option value="<?php echo $raw->tv_category_id;?>">
            						<?php echo $raw->tv_category_name;?></option>
            					    <?php } ?>
 </select>
            						
<?php }?>
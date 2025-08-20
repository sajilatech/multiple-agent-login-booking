<!-- selectbox -->
<select name="subcategory" id="subcategory" class="form-control" data-validation="required" >
        <option value="">Select Category</option>
        <?php foreach($subcategory as $raw){?>
        <option value="<?=$raw->activity_category_id;?>" <?php if(set_value('subcategory')==$raw->activity_category_id){echo 'selected';}?>>
        <?php echo $raw->activity_category_name;?></option>
            <?php } ?>
</select> 
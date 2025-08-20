<?php if($have=='1'){?>
    <label for="price" class="form-label">Driver Price as per Price type</label>
    <input type="text" name="driver_amt" id="driver_amt" class="form-control" placeholder="Capacity"value=" <?=set_value('driver_amt'); ?>" data-validation="required" >
    <?php echo form_error('driver_amt', '<div class="error">', '</div>'); ?>   
<?php }?>
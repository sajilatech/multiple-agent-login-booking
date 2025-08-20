<?php if($have=='1'){?>
    <label for="name" class="form-label">Discount Amount</label>  
                          
    <input type="text" name="discount_amt" id="discount_amt" class="form-control" placeholder="Capacity"value=" <?=set_value('discount_amt') ? set_value('discount_amt') : $discount_amount->vehicle_discount_amt ?>"  >
    <?php echo form_error('discount_amt', '<div class="error">', '</div>'); ?>   
<?php }?>
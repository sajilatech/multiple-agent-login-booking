<div id="txtmsg2"> 
<?php foreach($co ->result() as $raw){
?>
<input type="text" name="code" class="form-control" value="<?php echo $raw->currency_code;?>" disabled>	 
<input type="hidden" name="cod" class="form-control" value="<?php echo $raw->currency_code;?>">	
<?php }?>
</div>
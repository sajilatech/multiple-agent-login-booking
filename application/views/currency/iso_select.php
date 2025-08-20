<div id="txtmsg1"> 
<?php foreach($iso ->result() as $raw){
?>
<input type="text" name="iso" class="form-control" value="<?php echo $raw->iso;?>" disabled>
<input type="hidden" name="is" class="form-control" value="<?php echo $raw->iso;?>">	 
<?php }?>
</div>
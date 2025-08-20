<div id="divproritysms"></div>
                                    <label for="title1" class="form-label"> Priority </label>
                       
                                        <input type="text" name="ad_priority" height="50px;" width="50px;" class="form-control" placeholder="Priority" value="<?=set_value('ad_priority'); ?>"  onkeyup="return checkPriority(this.value, '<?=$module?>','0')" >
                                        <?php echo form_error('ad_priority', '<div class="error">', '</div>'); ?>
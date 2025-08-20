<div class="page-content">
                                            <table  class="table table-striped table-bordered" >
                                    <thead>
                                    <tr>
                                                                                            <th><?=$this->lang->line('sl_no'); ?></th>
                                                                                            <th><?=$this->lang->line('title'); ?></th>
                                                                                            <th><?=$this->lang->line('module_name'); ?></th>
                                                                                            <th><?=$this->lang->line('priority'); ?></th>
                                                                                            <th><?=$this->lang->line('image'); ?></th>
                                                                                            <th><?=$this->lang->line('link'); ?></th>
                                                                                          
                                                                                            <th><?=$this->lang->line('status'); ?></th>
                                                                                            <th><?=$this->lang->line('actions'); ?></th>
                                    </tr>
                                    </thead>
                                    <tbody>
        
         
	                                <?php if(!empty($table_rows)){
															$i=1;
															foreach( $table_rows as $row){ 
														?>
															<tr>
															<td><?=$i;?></td>
															<td><?=$row->ad_title ?></td>
                                                            <td><?=$row->ad_module ?></td>
															<td><input type="text" value="<?=$row->ad_priority ?>" name="priority" id="priority" onkeyup="return checkPriority(this.value, '<?= htmlspecialchars($row->ad_module, ENT_QUOTES) ?>','<?=$row->ad_id?>')" width="50px" height="50px;"></td>
															<td>
                                                            
                                                            <img src="<?= base_url() ?><?=$image_path?><?=$row->ad_image?>" width="50" height="50" alt="" style="display: inline-block; margin-right: 5px;">
                                                            </div>
														</td>
                                                      
															<td><?=$row->ad_link ;?></td>
															
															<td><?php if($row->ad_status==1) { ?>
																<div class="btn btn-sm btn-success"><?=$this->lang->line('active'); ?></div>
																<?php } else { ?>
																<div class="btn btn-sm btn-danger"><?=$this->lang->line('inactive'); ?></div>
																<?php } ?>
															</td>
															<td>
															    <div class="dropdown">
                                                                    <button class="btn btn-green dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                                                    <?=$this->lang->line('actions'); ?>
                                                                    </button>
                                                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                                        	<?php if($row->ad_status==1) { ?>
                                                                      <li><a class="dropdown-item" href="<?php echo site_url("ads/status/".$row->ad_id."/1");?>"><?=$this->lang->line('deactivate'); ?></a></li>
                                                                      	<?php } else { ?>
                                                                      <li><a class="dropdown-item" href="<?php echo site_url("ads/status/".$row->ad_id."/0");?>"><?=$this->lang->line('activate'); ?></a></li>
                                                                      	<?php } ?>
                                                                      <li><a class="dropdown-item" href="<?=site_url('ads/edit')?>/<?=$row->ad_id?>"><?=$this->lang->line('edit'); ?></a></li>
                                                                      <li><a class="dropdown-item" onclick="return confirm('Are you sure to delete this row?')" href="<?=site_url('ads/drop')?>/<?=$row->ad_id?>"><?=$this->lang->line('drop'); ?></a></li>
                                                                    </ul>
                                                                  </div>
															</td>
															</tr>
															<?php $i++;}
															}else{
																echo "There is no data Found! ";
															}?>
                                                </tbody>
                                            </table> <div class="bottom-container">
  <div class="pagination" id="ajax_pg"><?php echo $links; ?></div></div>
                                                                                                    </div>
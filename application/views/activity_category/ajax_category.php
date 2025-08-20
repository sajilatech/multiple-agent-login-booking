 <table  class="table table-striped table-bordered" >
    <thead>
      <tr>
	  														<th><?=$this->lang->line('add_new'); ?></th>
															<th><?=$this->lang->line('category'); ?></th>
														
															<th><?=$this->lang->line('created_date'); ?></th>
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
															
														
															<td id="category_<?=$row->activity_category_id?>"><?=$row->activity_category_name?></td>
														
															<td><?=$row->activity_category_created_at ;?></td>
															
															<td><?php if($row->activity_category_status==1) { ?>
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
                                                <?php if($row->activity_category_status==1) { ?>
                                            <li><a class="dropdown-item"  href="<?php echo site_url("activity_category/status/".$row->activity_category_id."/1/category");?>"><?=$this->lang->line('deactivate'); ?></a></li>
                                              <?php }
                                             if($row->activity_category_status==0) {?>
                                            <li><a class="dropdown-item"  href="<?php echo site_url("activity_category/status/".$row->activity_category_id."/0/category");?>"><?=$this->lang->line('activate'); ?></a></li>
                                              <?php } ?>
                                            <li><a class="dropdown-item" href="<?php echo site_url("activity_category/edit_category/".$row->activity_category_id."/category");?>"><?=$this->lang->line('edit'); ?></a></li>
                                            <li><a class="dropdown-item" onclick="return confirm('Are you sure to delete this row?')" href="<?=site_url('activity_category/drop/'.$row->activity_category_id.'/category')?>" ><?=$this->lang->line('drop'); ?></a></li>
                                          </ul>
                                        </div>
															</td>
															</tr>
															<?php $i++;}
															}else{
																echo "There is no data Found! ";
															}?>
    </tbody>
  </table>
			 <div class="bottom-container">
  <div class="pagination" id="ajax_pg"><?php echo $links; ?></div></div>
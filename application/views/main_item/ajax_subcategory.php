   <table  class="table table-striped table-bordered" >
    <thead>
      <tr>
      <th><?=$this->lang->line('sl_no'); ?></th>
                                  <th>
                                <span class="category-heading"><?=$this->lang->line('category'); ?></span>
                                
                                <span class="subcategory-heading"><?=$this->lang->line('sub_category'); ?></span>
                            </th>
															<th><?=$this->lang->line('created_date'); ?></th>
															<th><?=$this->lang->line('booking_ref_id'); ?></th>
															<th><?=$this->lang->line('action'); ?></th>
      </tr>
    </thead>
    <tbody>
        
         
	 <?php if(!empty($table_rows)){
															$i=1;
															foreach( $table_rows as $row){ 
                                $condi=array('tv_category_id'=>$row->tv_category_parent_id);
                                $category_row=get_row_by_id('tv_category', $condi,array('tv_category_name'));
                              
														?>
															<tr>
															<td><?=$i;?></td>
															
													
                            <!-- sub category name -->
                            
                            <td id="subcategory_<?=$row->tv_category_id?>"> 
                              <span class="category-name"><?=$category_row->tv_category_name?></span>
                               <!-- Add spaces between the two values -->
                              <span class="subcategory-name"><?=$row->tv_category_name?></span>
                          </td>
                              
															<td><?=$row->tv_category_created_at ;?></td>
															
															<td><?php if($row->tv_category_status==1) { ?>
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
                                                <?php if($row->tv_category_status==1) { ?>
                                            <li><a class="dropdown-item"  href="<?php echo site_url("main_item/status/".$row->tv_category_id."/1/subcategory");?>"><?=$this->lang->line('deactivate'); ?></a></li>
                                              <?php } else { ?>
                                            <li><a class="dropdown-item"  href="<?php echo site_url("main_item/status/".$row->tv_category_id."/0/subcategory");?>"><?=$this->lang->line('activate'); ?></a></li>
                                              <?php } ?>
                                            <li><a class="dropdown-item"onclick="ajax_edit('<?=site_url('main_item/edit')?>','<?=$row->tv_category_id?>','subcategory');"><?=$this->lang->line('edit'); ?></a></li>
                                            <li><a class="dropdown-item" onclick="return confirm('Are you sure to delete this row?')" href="<?=site_url('main_item/drop/'.$row->tv_category_id.'/subcategory')?>"><?=$this->lang->line('drop'); ?></a></li>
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
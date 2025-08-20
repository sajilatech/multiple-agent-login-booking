     <div class="page-content">
                                            <table  class="table table-striped table-bordered" >
                                    <thead>
                                    <tr>
                                                                                            <th><?=$this->lang->line('sl_no'); ?></th>
                                                                                            <th><?=$this->lang->line('area'); ?></th>
                                                                                            <th><?=$this->lang->line('name'); ?></th>
                                                                                            <th><?=$this->lang->line('lattitude'); ?></th>
                                                                                            <th><?=$this->lang->line('longittude'); ?></th>
                                                                                            <th><?=$this->lang->line('image'); ?></th>
                                                                                            <th><?=$this->lang->line('status'); ?></th>
                                                                                            <th><?=$this->lang->line('actions'); ?></th>
                                    </tr>
                                    </thead>
                                    <tbody>
        
         
	                                <?php if(!empty($table_rows)){
															$i=1;
															foreach( $table_rows as $row){ 
															     $name_arr=json_decode($row->name,true);
                                                            $name_english=$name_arr[0]['english'];
                                                            $name_arab=$name_arr[0]['arabic'];
														?>
															<tr>
															<td><?=$i;?></td>
                                                            <td><?=$row->area?></td>
															<td><?=$name_english?></td>
															<td><?=$row->lat?></td>
															<td> <?=$row->lng?>	</td>
                                                        <td> <img src="<?=base_url()?>../b2c/dev/uploads/famous_place/<?=$row->img?>" height="50px;" width="50px;">
                                                    </td>
														
															
															<td><?php if($row->status==0) { ?>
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
                                                                        	<?php if($row->status==0) { ?>
                                                                      <li><a class="dropdown-item" href="<?php echo site_url("famous_place/status/".$row->id."/1");?>"><?=$this->lang->line('deactivate'); ?></a></li>
                                                                      	<?php } else { ?>
                                                                      <li><a class="dropdown-item" href="<?php echo site_url("famous_place/status/".$row->id."/0");?>"><?=$this->lang->line('activate'); ?></a></li>
                                                                      	<?php } ?>
                                                                      <li><a class="dropdown-item" href="<?=site_url('famous_place/edit')?>/<?=$row->id?>"><?=$this->lang->line('edit'); ?></a></li>
                                                                      <li><a class="dropdown-item" onclick="return confirm('Are you sure to delete this row?')" href="<?=site_url('famous_place/drop')?>/<?=$row->id?>"><?=$this->lang->line('drop'); ?></a></li>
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
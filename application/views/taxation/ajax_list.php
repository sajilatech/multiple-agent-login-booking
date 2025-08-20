  <div class="card ox-card">
                              <table  class="table table-bordered" >
                                    <thead>
                                    <tr>
                                                                                            <th><?=$this->lang->line('sl_no'); ?></th>
                                                                                            <th>Percentage</th>
                                                                                           <th><?=$this->lang->line('module_name'); ?></th>
                                                                                            <th><?=$this->lang->line('agent'); ?></th>
                                                                                           
                                                                                            <th><?=$this->lang->line('status'); ?></th>
                                                                                            <th><?=$this->lang->line('actions'); ?></th>
                                    </tr>
                                    </thead>
                                    <tbody>
        
         
	                                <?php if(!empty($table_rows)){
															$i=1;
															foreach( $table_rows as $row){ 
                                                                $condi=array('agent_id'=>$row->agent_id);
                                                                $row_agent=get_row_by_id('m_agent', $condi, array('agent_name'));
														?>
															<tr>
															<td><?=$i;?></td>
															<td><?php echo $row->percentage."%" ;?></td>
															<td><?php 
                                                                foreach($modules_listing_array as $module){
                                                                    if($module['id']==$row->modules){
                                                                        echo $module['type'];
                                                                    }
                                                                }?></td>
                                                            <td><?=$row_agent->agent_name?></td>
															
															
															<td><?php if($row->status==1) { ?>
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
                                                                        	<?php if($row->status==1) { ?>
                                                                      <li><a class="dropdown-item" href="<?php echo site_url("taxation/status/".$row->taxation_id."/1");?>"><?=$this->lang->line('deactivate'); ?></a></li>
                                                                      	<?php } else { ?>
                                                                      <li><a class="dropdown-item" href="<?php echo site_url("taxation/status/".$row->taxation_id."/0");?>"><?=$this->lang->line('activate'); ?></a></li>
                                                                      	<?php } ?>
                                                                      <li><a class="dropdown-item" href="<?=site_url('taxation/edit')?>/<?=$row->taxation_id?>"><?=$this->lang->line('edit'); ?></a></li>
                                                                      <li><a class="dropdown-item" onclick="return confirm('Are you sure to delete this row?')" href="<?=site_url('taxation/drop')?>/<?=$row->taxation_id?>"><?=$this->lang->line('drop'); ?></a></li>
                                                                    </ul>
                                                                  </div>
															</td>
															</tr>
															<?php $i++;}
															}else{
																echo "There is no data Found! ";
															}?>
                                                </tbody>
                                            </table>   <div class="bottom-container">
  <div class="pagination" id="ajax_pg"><?=$links; ?></div></div>
                                                                                                    </div>
                                                       
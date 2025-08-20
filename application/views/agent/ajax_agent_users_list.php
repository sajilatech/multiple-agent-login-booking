
                              <div class="card ox-card">
                              <table  class="table table-bordered" >
                                    <thead>
                                    <tr>
                                                                                            <th><?=$this->lang->line('sl_no'); ?></th>
                                                                                            <th><?=$this->lang->line('name'); ?></th>
                                                                                            <?php if($user_type!='admin'){?>
                                                                                            <th><?=$this->lang->line('usertype'); ?></th>
                                                                                            <?php }?>
                                                                                            <th><?=$this->lang->line('username'); ?></th>
                                                                                           
                                                                                            <th><?=$this->lang->line('accessibility'); ?></th>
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
															<td><?=$row->agent_name.", ".$row->agent_lastname?></td> 
                                                            <?php if($user_type!='admin'){?>
                                                                <td>
                                                                <?php 
                                                                foreach($agent_type_array as $type){
                                                                    if($type['id']== $row->agent_type){
                                                                                echo $type['type'];
                                                                    }
                                                                }
                                                            
                                                           
                                                                   ?></td><?php }?>
                                                                
															<td><?=$row->agent_username?></td>
														
                                                        <td> <?php 
                                                                $agent_access_arr = json_decode($row->agent_access, true);
                                                                
                                                                if (!is_array($agent_access_arr)) {
                                                                    $agent_access_arr = [];
                                                                }
                                                                
                                                                foreach ($agent_access_arr as $mod) {
                                                                    echo htmlspecialchars($mod) . '<br>';
                                                                }
                                                                ?>
                                                    </td>
															
															
															<td><?php if($row->agent_status==1) { ?>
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
                                                                        	<?php if($row->agent_status==1) { 
                                                                                 ?>
                                                                      <li>
                                                                        <?php if($user_type=='admin'){?>
                                                                           
                                                                            <a class="dropdown-item" href="<?=site_url("agent/status/".$row->agent_id."/1");?>"><?=$this->lang->line('deactivate'); ?></a>
                                                                            <?php }
                                                                            else{?>
                                                                         <a class="dropdown-item" href="<?=site_url("agent_users/status/".$row->agent_id."/1");?>"><?=$this->lang->line('deactivate'); ?></a>
                                                                                <?php }?>
                                                                    </li>
                                                                      	<?php } else { ?>
                                                                      <li>
                                                                      <?php if($user_type=='admin'){?>
                                                                        <a class="dropdown-item" href="<?=site_url("agent/status/".$row->agent_id."/0");?>"><?=$this->lang->line('activate'); ?></a>
                                                                        <?php }
                                                                        else{?>
                                                                         <a class="dropdown-item" href="<?=site_url("agent_users/status/".$row->agent_id."/0");?>"><?=$this->lang->line('activate'); ?></a>
                                                                        
                                                                      <?php   }?>
                                                                        </li>
                                                                      	<?php } ?>
                                                                      <li>
                                                                      <?php if($user_type=='admin'){?>
                                                                        <a class="dropdown-item" href="<?=site_url('agent/edit')?>/<?=$row->agent_id?>"><?=$this->lang->line('edit'); ?></a>
                                                                        <?php }else{?>
                                                                        
                                                                        <a class="dropdown-item" href="<?=site_url('agent_users/edit')?>/<?=$row->agent_id?>"><?=$this->lang->line('edit'); ?></a>    
                                                                        <?php }?>
                                                                    </li>
                                                                      <li>
                                                                      <?php if($user_type=='admin'){?>
                                                                        
                                                                        <a class="dropdown-item" onclick="return confirm('Are you sure to delete this row?')" href="<?=site_url('agent/drop')?>/<?=$row->agent_id?>"><?=$this->lang->line('drop'); ?></a>
                                                                       <?php }
                                                                        else{?>
                                                                        <a class="dropdown-item" onclick="return confirm('Are you sure to delete this row?')" href="<?=site_url('agent_users/drop')?>/<?=$row->agent_id?>"><?=$this->lang->line('drop'); ?></a>
                                                                            <?php }?>
                                                                        </li>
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
                                                   
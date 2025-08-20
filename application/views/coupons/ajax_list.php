 <div class="card ox-card">
                    <table  class="table table-bordered" >
                                    <thead>
                                    <tr>
                                        <th><?=$this->lang->line('sl_no'); ?></th>
                                        <th><?=$this->lang->line('coupon_code'); ?></th>
                                        <?php if($admin['admin_type']=='admin'){?>
                                        <th><?=$this->lang->line('agent'); ?></th>
                                        <?php }?>
                                        <th><?=$this->lang->line('module_name'); ?></th>
                                        <th><?=$this->lang->line('discount_type'); ?></th>
                                        <th><?=$this->lang->line('discount_value'); ?></th>
                                        <th><?=$this->lang->line('no_times_use'); ?></th>
                                        <th><?=$this->lang->line('limit'); ?></th>
                                        <th><?=$this->lang->line('end_date'); ?></th>
                                        <th><?=$this->lang->line('status'); ?></th>
                                        <th><?=$this->lang->line('actions'); ?></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($table_rows)) {
                                            $i = 1;

                                            foreach ($table_rows as $row) {
                                                $condi = array('coupon_id' => $row->coupon_id);
                                                $select = array('modules', 'discount_type', 'discount_value');
                                                $coupon_row = get_row_by_id('coupons', $condi, $select);

                                                if ($row->done_by == 0) {
                                                    $agent_name = 'Oryx Admin';
                                                } else {
                                                    $condi_agent = array('agent_id' => $row->done_by);
                                                    $agent_row = get_row_by_id('m_agent', $condi_agent, array('agent_name'));
                                                    $agent_name = $agent_row->agent_name;
                                                }

                                                ?>
                                                <tr>
                                                    <td><?=$i;?></td>
                                                    <td><?=$row->coupon_code ?></td>
                                                              <?php if($admin['admin_type']=='admin'){?>
                                                             <td><?= $agent_name ?></td>
                                                             <?php }?>

                                                            <td><?php 
                                                                foreach($modules_listing_array as $module){
                                                                    if($module['id']==$coupon_row->modules){
                                                                        echo $module['type'];
                                                                    }
                                                                }?></td>
                                                            <td><?php 
                                                            foreach($discount_type_array as $discount_type){
                                                                 if($discount_type['id']==$coupon_row->discount_type){
                                                                        echo $discount_type['type'];
                                                                    }
                                                                   
                                                            }?></td>
														
                                                            <td><?php  if($coupon_row->discount_type==2){
                                                                       
                                                                       $discount_value = number_format((float) $coupon_row->discount_value, 2, '.', '') . '%';
                                                                    }
                                                                    else{
                                                                         $discount_value=$coupon_row->discount_value;
                                                                    }
                                                           echo  $discount_value;?></td>
                                                            <td><?php if($row->no_times_use==1){ echo 'Yes';}else{ echo 'No';}?></td>
                                                            <td><?=$row->limit?></td>
                                                            <td><?=date('Y-m-d', strtotime($row->expiry_date))?></td>
                                                           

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
                                                                      <li><a class="dropdown-item" href="<?=site_url("coupons/status/".$row->coupon_code_id."/1");?>"><?=$this->lang->line('deactivate'); ?></a></li>
                                                                      	<?php } else { ?>
                                                                      <li><a class="dropdown-item" href="<?=site_url("coupons/status/".$row->coupon_code_id."/0");?>"><?=$this->lang->line('activate'); ?></a></li>
                                                                      	<?php } ?>
                                                                     <li><a class="dropdown-item" href="<?=site_url('coupons/edit')?>/<?=$row->coupon_code_id?>"><?=$this->lang->line('edit')?></a></li>
                                                                      <li><a class="dropdown-item" onclick="return confirm('Are you sure to delete this row?')" href="<?=site_url('coupons/drop')?>/<?=$row->coupon_code_id?>"><?=$this->lang->line('drop'); ?></a></li>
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
                                                    <div class="pagination" id="ajax_pg"><?=$links; ?></div>
                                                </div>         
                                            </div>
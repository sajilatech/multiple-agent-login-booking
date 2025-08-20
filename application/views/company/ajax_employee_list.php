  <div class="page-content">
                                            <table  class="table table-striped table-bordered" >
                                    <thead>
                                    <tr>
                                                                                            <th><?=$this->lang->line('sl_no'); ?></th>
                                                                                           
                                                                                            <th><?=$this->lang->line('name'); ?></th>
                                                                                             <th><?=$this->lang->line('company'); ?></th>
                                                                                            <th><?=$this->lang->line('address'); ?></th>
                                                                                            <th><?=$this->lang->line('postcode'); ?></th>
                                                                                            <th><?=$this->lang->line('phone'); ?></th>
                                                                                            
                                                                                            <th><?=$this->lang->line('status'); ?></th>
                                                                                            <th><?=$this->lang->line('actions'); ?></th>
                                    </tr>
                                    </thead>
                                    <tbody>
        
         
	                                <?php if(!empty($table_rows)){
															$i=1;
															foreach( $table_rows as $row){ 
															    $condi=array('comp_id'=>$row->comp_company_id);
															    $company_row=get_row_by_id('bv_company', $condi, array('comp_name'));
															    
														?>
															<tr>
															<td><?=$i;?></td>
															<td><?echo $row->comp_employee_firstname.','.$row->comp_employee_lastname 	?></td>
															<td><?=$company_row->comp_name?></td>
															<td><?=$row->comp_employee_address ?></td>
                                                            <td><?=$row->comp_employee_pincode?></td>
															<td>
                                                            <?=$row->comp_employee_phone?>
														</td>
                                                       
                                                    </td>
															
															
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
                                                                      <li><a class="dropdown-item" href="<?php echo site_url("company/employee_status/".$row->comp_employee_id."/1");?>"><?=$this->lang->line('deactivate'); ?></a></li>
                                                                      	<?php } else { ?>
                                                                      <li><a class="dropdown-item" href="<?php echo site_url("company/employee_status/".$row->comp_employee_id."/0");?>"><?=$this->lang->line('activate'); ?></a></li>
                                                                      	<?php } ?>
                                                                      <li><a class="dropdown-item" href="<?=site_url('company/edit_employees')?>/<?=$row->comp_employee_id?>"><?=$this->lang->line('edit'); ?></a></li>
                                                                      <li><a class="dropdown-item" onclick="return confirm('Are you sure to delete this row?')" href="<?=site_url('company/drop_employees')?>/<?=$row->comp_employee_id?>"><?=$this->lang->line('drop'); ?></a></li>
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
  <div class="pagination" id="ajax_pg"><?php echo $links; ?></div></div>
                                                                                                    </div>
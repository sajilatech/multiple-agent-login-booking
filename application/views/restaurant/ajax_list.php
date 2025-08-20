<div class="page-content">
                                            <table  class="table table-striped table-bordered" >
                                    <thead>
                                    <tr>
                                                                                            <th><?=$this->lang->line('sl_no'); ?></th>
                                                                                          
                                                                                            <th><?=$this->lang->line('name'); ?></th>
                                                                                            <th><?=$this->lang->line('cuisine'); ?></th>
                                                                                            <th><?=$this->lang->line('restaurant_type'); ?></th>
                                                                                            <th><?=$this->lang->line('image'); ?></th>
                                                                                            <th><?=$this->lang->line('status'); ?></th>
                                                                                            <th><?=$this->lang->line('actions'); ?></th>
                                    </tr>
                                    </thead>
                                    <tbody>
        
         
	                                <?php if(!empty($table_rows)){
															$i=1;
															foreach( $table_rows as $row){ 
															     $name_arr=json_decode($row->res_name,true);
                                                            $name_english=$name_arr['english'];
                                                            $name_arab=$name_arr['arabic'];
                                                            $condi=array('cuisine_id'=>$row->res_cuisine_id);
                                                            $select=array('cuisine_name');
                                                            $cusines_row=get_row_by_id('res_cuisines',$condi, $select);
                                                            $condi2=array('res_type_id'=>$row->res_type_id);
                                                            $select2=array('res_type_name');
                                                            $res_type_row=get_row_by_id('res_types',$condi2, $select2);
														?>
															<tr>
															<td><?=$i;?></td>
                                                           
															<td><?=$name_english?></td>
                                                            <td><?=$cusines_row->cuisine_name?></td>
															<td> <?=$res_type_row->res_type_name?>	</td>
                                                        <td> <img src="<?=base_url()?><?=$image_path?><?=$row->res_featured_image?>" height="50px;" width="50px;">
                                                    </td>
														
															
															<td><?php if($row->res_status==1) { ?>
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
                                                                        	<?php if($row->res_status==1) { ?>
                                                                      <li><a class="dropdown-item" href="<?php echo site_url("restaurant/status/".$row->res_id."/1");?>"><?=$this->lang->line('deactivate'); ?></a></li>
                                                                      	<?php } else { ?>
                                                                      <li><a class="dropdown-item" href="<?php echo site_url("restaurant/status/".$row->res_id."/0");?>"><?=$this->lang->line('activate'); ?></a></li>
                                                                      	<?php } ?>
                                                                      <li><a class="dropdown-item" href="<?=site_url('restaurant/edit')?>/<?=$row->res_id?>"><?=$this->lang->line('edit'); ?></a></li>
                                                                      <li><a class="dropdown-item" onclick="return confirm('Are you sure to delete this row?')" href="<?=site_url('restaurant/drop')?>/<?=$row->res_id?>"><?=$this->lang->line('drop'); ?></a></li>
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
                                                                                                    </div>
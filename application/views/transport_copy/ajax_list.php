<div class="page-content">
                                            <table  class="table table-striped table-bordered" >
                                    <thead>
                                    <tr>
                                                                                            <th>Sl.No.</th>
                                                                                            <th>Vehicle Name</th>
                                                                                            <th>Image</th>
                                                                                            <th>Description</th>
                                                                                            <th>Price</th>
                                                                                            <th>Type</th>
                                                                                            <th>Created Date</th>
                                                                                            <th>Status</th>
                                                                                            <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
        
         
	                                <?php if(!empty($table_rows)){
															$i=1;
															foreach( $table_rows as $row){ 
															$v_name_arr=json_decode($row->vehicle_name, true);
															
															$desc_arr=json_decode($row->vehicle_description,true);?>
															<tr>
															<td><?=$i;?></td>
															<td><?php 
                                                                $eng_name=$v_name_arr['english'];
                                                                $arab_name=$v_name_arr['arabic'] ;
                                                                if($language_active=='arabic'){
                                                                    echo $arab_name ;
                                                               
                                                                }else{  echo $eng_name;
                                                                }?></td>
															<td><img src="<?=base_url()?>../b2c/dev/uploads/transport/main/<?=$row->vehicle_image?>" width="50px" height="50px"></td>
															<td>
                                                                <?php  if($language_active=='arabic'){
                                                                        echo  $desc_arr['arabic'];}
                                                                            else{ echo $desc_arr['english'];
                                                                        }?>
														</td>
														</td>
															<td><?=$row->vehicle_normal_price?></td>
															<td><?=$row->vehicle_transport_type;?></td>
															<td><?=$row->vehicle_created_at ;?></td>
															
															<td><?php if($row->vehicle_status==1) { ?>
																<div class="btn btn-sm btn-success">Active</div>
																<?php } else { ?>
																<div class="btn btn-sm btn-danger">Inactive</div>
																<?php } ?>
															</td>
															<td>
															    <div class="dropdown">
                                                                    <button class="btn btn-green dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                                                      Actions
                                                                    </button>
                                                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                                        	<?php if($row->hotel_onboarding_status==1) { ?>
                                                                      <li><a class="dropdown-item" href="<?php echo site_url("transport/status/".$row->vehicle_id."/1");?>">Deactivate</a></li>
                                                                      	<?php } else { ?>
                                                                      <li><a class="dropdown-item" href="<?php echo site_url("transport/status/".$row->vehicle_id."/0");?>">Activate</a></li>
                                                                      	<?php } ?>
                                                                      <li><a class="dropdown-item" href="<?=site_url('hotel_onboard/edit')?>/<?=$row->vehicle_id?>">Edit</a></li>
                                                                      <li><a class="dropdown-item" onclick="return confirm('Are you sure to delete this row?')" href="<?=site_url('transport/drop')?>/<?=$row->vehicle_id?>">Drop</a></li>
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
                                                                                                    </div>
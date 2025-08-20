	<table class="table table-bordered table-striped">
													<thead>
														<tr>
															<th><?=$this->lang->line('sl_no'); ?></th>
															<th><?=$this->lang->line('booking_ref_id'); ?></th>
															<th><?=$this->lang->line('booking_date'); ?></th>
														
															<th><?=$this->lang->line('vehicle_name'); ?></th>
															<th><?=$this->lang->line('passenger_details'); ?> </th>
														
															<!--<th>Email</th>-->
															<th><?=$this->lang->line('contact_name'); ?> </th>
														
															<th><?=$this->lang->line('total_fare'); ?></th>
														
															<th><?=$this->lang->line('booking_status'); ?></th>
																<th><?=$this->lang->line('actions'); ?></th>
															
														</tr>
													</thead>
												<?php 
													$i=1;
													$total_price=0;
													$adult_price=0;
													$child_price=0;
													foreach($bookList as $row){ 
													  $participants_arr=json_decode($row->participant_details, true);
													?>
													<tr>
															<td><?=$i?></td>
															<td><a href="<?=base_url('transport/booking_detail/'.$row->booking_id)?>"><?=$row->Reservation_id?></a></td>
																<td><?=$row->booking_date?></td>
														
																<td><?php 	
																$vehicle_id=$row->vehicle_id;
															$v_row=get_row_by_id('vehicles', array('vehicle_id'=>$vehicle_id), array('vehicle_name','vehicle_normal_price'));
											
															$vehicle_name_arr=json_decode($v_row->vehicle_name,true);
														
															  if($language_active=='english'){
															      echo $vehicle_name_arr['english'];
															  }
															    if($language_active=='arabic'){
															        echo $vehicle_name_arr['arabic'];
															  }
															?></td>
															
															  <?php  
															
															 if(!empty($participants_arr)){
                                                                $count_parti=count($participants_arr['first_name']);
															  
    														    for($p=0; $p< $count_parti; $p++){?>
                                                                      <td><?php    echo $participants_arr['first_name'][$p].",".$participants_arr['last_name'][$p];?>
                                                                      <td><?php echo $participants_arr['mobile_number'][$p];?></td> 
                                                                        <!--<td><?php echo $participants_arr['email'][$p];?></td> -->
                                                             <?php   }  
                                        
                                                            }else{ echo "There is not participants Data found!"; }?></td>
													
                                            <td><?php echo $v_row->vehicle_normal_price; ?></td>
                                            <td> Booking Completed
                                            <?php $booking_status=$row->booking_status; 
                                            if($booking_status=='1'){
                                                echo "Under Processing";
                                                
                                            }
                                            else if($booking_status=='2'){
                                                echo "Booking Completed";
                                                
                                            }else if($booking_status=='3'){
                                                echo "Cancelled";
                                                
                                            }?>
                                            </td>
                                            <td>
                                                <div class="dropdown">
    										<button class="btn btn-green dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                            <?=$this->lang->line('actions'); ?>
    										</button>
										<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
										  <li><p><a href="<?php echo site_url('transport_actions/actions_update')."/".$row->booking_id."/accept";?>" class="btn btn-green">Accept</a></p>	</li>
										<li>
														 <button type="button" class="btn btn-green" data-toggle="modal" data-target="#myModal">
                                                            Cancel
                                                        </button>					
																		</li>
										</ul>
									  </div>
                                                
                                               </td>
															</tr>
												<?php	$i++; }?>
												</table>
												<div class="bottom-container">
  <div class="pagination" id="ajax_pg"><?php echo $links; ?></div></div>
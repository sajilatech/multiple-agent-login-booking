<div class="card ox-card">
											
												<table class="table table-bordered table-striped" id="example3">
													<thead>
														<tr>
															<th>Sl.No.</th>
															<th>Booking Reference Id</th>
															<th>Booking Date</th>
														
															<th>Package Name</th>
															<th>Passenger Name</th>
														
															<!--<th>Email</th>-->
															<th>Contact Number</th>
														
															<th>Child</th>
															
														
															<th>Total Fare</th>
														
															<th>Booking Status</th>
																<th>Actions</th>
															
														</tr>
													</thead>
												<?php 
													$i=1;
													$total_price=0;
													$adult_price=0;
													$child_price=0;
                                                    if(!empty($bookList)){
													foreach($bookList as $row){ 
													  $participants_arr=json_decode($row->participant_details, true);
                                                      $select_package=array('title','package_price');
                                                      $holiday_package_row=get_row_by_id('holiday_package', array('id'=>$row->holiday_id), $select_package);
													 
                                                      $holiday_pack_title_arr=json_decode($holiday_package_row->title, true);
                                                  
													?>
													<tr>
															<td><?=$i?></td>
															<td><?=$row->Reservation_id?></td>
																<td><?=$row->booking_date?></td>
														
																<td><?php $holiday_package_id=$row->holiday_id;
															
															    echo "English: ".$holiday_pack_title_arr['english'].'<p>';
																echo "Arab: ".$holiday_pack_title_arr['arabic'];
															?></td>
															
															  <?php  
															
															 if(!empty($participants_arr)){
                                                                $count_parti=count($participants_arr['first_name']);
															    $adult_price=$holiday_package_row->package_price * $count_parti;
    														    for($p=0; $p< $count_parti; $p++){?>
                                                                      <td><?php    echo $participants_arr['first_name'][$p].",".$participants_arr['last_name'][$p];?>
                                                                      <td><?php echo $participants_arr['mobile_number'][$p];?></td> 
                                                                        <!--<td><?php echo $participants_arr['email'][$p];?></td> -->
                                                             <?php   }  
                                        
                                                            }else{ echo "There is not participants Data found!"; }?></td>
														<td> <?php 
                                                            if(!empty($participants_arr['childfirst_name'])){
                                                                $count_child=count($participants_arr['childfirst_name']);
                                                                $child_price=$holiday_package_row->package_price * $count_child;
                                                                for($c=0; $c< $count_parti; $c++){
                                                                    echo $participants_arr['childfirst_name'][$c].",  ".$participants_arr['childlast_name'][$c];
                                                                  }
                                                            }else{ echo "There is not participants Data found!"; }?></td>
                                            <td><?php  $total_price=  $adult_price + $child_price; echo $total_price; ?></td>
                                            <td>
                                            <?php $booking_status=$row->booking_status; 
                                            
                                           foreach($booking_status_array as $b_status){ 
                                               if($booking_status == $b_status['id']){ echo $b_status['type'];}
                                           }?>
                                            </td>
                                            <td>
                                                <div class="dropdown">
    										<button class="btn btn-green dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
    										  Actions
    										</button>
										<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
										  <li><p>
										      
										      <a href="<?php echo site_url('holiday_package/actions_update')."/".$row->booking_id."/accept";?>" class="btn btn-green">Accept</a></p>
										      </li>
										<li>
														<a type="button" class="btn btn-green" data-toggle="modal" data-target="#myModal" data-bookid="<?= htmlspecialchars($row->booking_id); ?>">
    Cancel
</a>				
																		</li>
										</ul>
									  </div>
                                                
                                               </td>
															</tr>
												<?php	$i++; }
                                                }else{
                                                    echo "There is no booking found!";
                                                }?>
												</table>
											 <div class="bottom-container">-
                                                <div class="pagination" id="ajax_pg"><?php echo $links; ?></div></div>
                                        </div>

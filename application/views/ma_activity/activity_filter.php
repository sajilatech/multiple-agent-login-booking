<div class="page-content">
              <table id="data-tables" class="table table-striped table-bordered" >
    <thead>
      <tr>
      	                            <th>Sl.No.</th>
									<th>Title</th>
									<th>Discription</th>
									<th>Cancellation Policy</th>
									<th>Starting Date</th>
									<th>Ending Date</th>
                                    <th>Featured Image</th>
                                    <th>Multiple Images</th>
									<!-- <th>Location</th> -->
                                    <th>Price</th>
									<th>Status</th>
									<th></th>
									<!-- <th>Edit</th> -->
      </tr>
    </thead>
    <tbody>
        
         
    <?php
                                        $i=1;
                                        if($activity_list->num_rows()>0){  
                                        foreach($activity_list->result() as $row){  
                                        
                                            // $titledetails = json_decode($row->activity_title);
                                            // $English_title =  $titledetails[0]->english;
                                            // $Arabic_title =  $titledetails[0]->arabic;
                                            

                                            // $discription_details = json_decode($row->discription);
                                            // $discription_eng =  $discription_details[0]->english;
                                            // $discription_arab =  $discription_details[0]->arabic;

                                            // $cancellation_policy_details = json_decode($row->cancellation_policy);
                                            
                                            // $cancellation_policy_eng =  $cancellation_policy_details[0]->english;
                                            // $cancellation_policy_arab = $cancellation_policy_details[0]->arabic;


                                          if($row->activity_title == 'Array' || $row->activity_title == ''){
                                            $English_title =  '';
                                            $Arabic_title = ''; 
                                          }else{
                                            $titledetails = json_decode($row->activity_title);
                                            $English_title =  $titledetails[0]->english;
                                          
                                            $Arabic_title =  $titledetails[0]->arabic; 
                                          }
                                          
                                          if($row->discription == 'Array' || $row->discription == ''){
                                            $discription_eng =  '';
                                            $discription_arab =  '';
                                           
                                          }else{
                                            $discription_details = json_decode($row->discription);
                                            $discription_eng =  $discription_details[0]->english;
                                            $discription_arab =  $discription_details[0]->arabic;
                                            // $sub_total =  $checkindetails_price->HotelResult[0]->Rooms[0]->TotalFare;
                                            // $total=$price + $sub_total;
                                          }
                                          if($row->cancellation_policy == 'Array' || $row->cancellation_policy == ''){
                                            $cancellation_policy_eng =  '';
                                            $cancellation_policy_arab = ''; 
                                          }else{
                                            $cancellation_policy_details = json_decode($row->cancellation_policy);
                                            
                                            $cancellation_policy_eng =  $cancellation_policy_details[0]->english;
                                            $cancellation_policy_arab = $cancellation_policy_details[0]->arabic;
                                          }
                                                                                     
                                            ?>
								<tr>
                                    <td><?=$i?></td>
									<td><?=$English_title ?></td>
									<td><?=$discription_eng?></td>
									<td><?=$cancellation_policy_eng?></td>
                                   
									<td><?=$row->start_time?></td>
									<td><?=$row->end_time?></td>
                                    <!-- <td><?=$row->featured_image?></td>
                                    <td></td> -->

                                    <td>
                                        <?php if (!empty($row->featured_image)): ?>
                                            <img src="<?= base_url() ?>../b2c/uploads/activity/featured_img/<?= $row->featured_image; ?>" width="100" height="100" alt="">
                                        <?php else: ?>
                                            <!-- Add an empty td tag -->
                                        <?php endif; ?>
                                    </td>
                                    <td><? $mul = json_decode($row->multtiple_image, true); // Decode JSON as associative array
                                            if (is_array($mul)) {
                                                foreach ($mul as $image) { ?>
                                                    <img src="<?=base_url()?>../b2c/uploads/activity/multtiple_image/<?=$image;?>" width="100" height="100" alt="">
                                                <?php }
                                            }?>
                                    </td>



                                    <!-- <td><?=$row->country." ".$row->city?></td> -->
									<td><?=$row->price?></td>
									
									<!-- <td><?php //$path=base_url();
									//$path1=str_replace("/ma_currency","","$path");?> -->								 					 
			                    	<!--	 <img src="<?php echo $path1; ?><?php echo $row->flag;?>" width="50" height="50" alt=""></td>-->
                             
									<td>
										<?php if($row->status == 1) { ?>
										<button type="button" class="btn btn-sm btn-success">Active</button>
										<?php } else { ?>
										<button type="button" class="btn btn-sm btn-danger">Inactive</button>
										<?php } ?>
									</td>
									<td>
									    
									    <div class="dropdown">
                                            <button class="btn btn-green dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                              Actions
                                            </button>
                                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                              <li><a class="dropdown-item" href="<?php echo site_url("ma_activity/status/".$row->activity_id."/0");?>">Deactivate</a></li>
                                              <li><a class="dropdown-item" href="<?php echo site_url("ma_activity/status/".$row->activity_id."/1");?>">Activate</a></li>
                                              <li><a class="dropdown-item" href="<?=site_url('ma_activity/drop')?>/<?=$row->activity_id?>">Drop</a></li>
                                              <li><a class="dropdown-item" href="<?php echo site_url('ma_activity/view_edit_activity')."/".$row->activity_id;?>">Edit</a></li>
                                              <!-- Add more actions as needed -->
                                            </ul>
                                          </div>
									 
									 
									</td>
								</tr>
								<?php }
							} ?>
   
    </tbody>
  </table>

              </div>
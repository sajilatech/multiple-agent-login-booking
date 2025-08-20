 <table  class="table table-striped table-bordered" >
                                    <thead>
                                        <tr>
                                            <th>Sl.No.</th>
                                            <th>Booking Reference Id</th>
                                            <th>Booking Date</th>
                                            <th>Hotel</th>
                                            <th>Participants Name</th>
                                            <th>Mobile</th>
                                            <th>Email</th>
                                            <th>Child Name</th>
                                            <th>Total Price</th>
                                            <th>Booking Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $i=0;
                                    $participants_count=0;
                                    $total_price=0;
                                    $adult_price=0;
                                    $child_price=0;
                                    foreach($bookList as $row){ 
                                    ?>
                                        <tr>
                                            <td><?php echo $i+1;?></td>
                                            <td><a href="<?=base_url('hotel_onboard/booking_detail/'.$row->booking_id)?>"><?=$row->Reservation_id?></a></td>
                                            <td><?=$row->booking_date?></td>
                                        <td><?php  $condi=array('hotel_onboarding_id'=>$row->hotel_id);
                                            $activity_row = get_row_by_id('hotel_onboarding', $condi, array('hotel_onboarding_hotelname'));
                                           
                                            $activity_title_arr=json_decode($activity_row->hotel_onboarding_hotelname, true);
                                           if($language_active=='english'){
                                                 echo $activity_title_arr['english'];
                                                 
                                           }
                                            if($language_active=='arabic'){
                                                echo $activity_title_arr['arabic'];
                                            }
                                                 
                                                 ?>
                                       
                                     </td>
                                        <?php $room_price=0;
                                        $participants_arr=json_decode($row->participant_details, true); 
                                        if(!empty($participants_arr)){
                                            $count_parti=count($participants_arr['first_name']);
                                            $adult_price=$room_price * $count_parti;
                                       
                                        ?>
                                        <?php  for($p=0; $p< $count_parti; $p++){?>
                                        <td><?php  echo $participants_arr['first_name'][$p].",".$participants_arr['last_name'][$p];?></td>
                                        <td> <?php echo $participants_arr['mobile_number'][0];?></td>
                                        <td> <?php echo $participants_arr['email'][0];?></td>
                                        <?php } 
                                        
                                        }else{ echo "There is not participants Data found!"; }?>
                                        <td>
                                            <?php 
                                            if(!empty($participants_arr['childfirst_name'])){
                                                $count_child=count($participants_arr['childfirst_name']);
                                                $child_price=$child_price * $count_child;
                                                for($c=0; $c< $count_parti; $c++){
                                                    echo $participants_arr['childfirst_name'][$c].",  ".$participants_arr['childlast_name'][$c];
                                                  }
                                            }else{ echo "There is not participants Data found!"; }?>
                                        
                                        <?php  $total_price=  $adult_price + $child_price; ?></td>
                                        <td><?=$total_price;?></td>
                                        <td>
                                            <?php $booking_status=$row->booking_status; 
                                            
                                           foreach($booking_status_array as $b_status){ 
                                               if($booking_status == $b_status['id']){ echo $b_status['type'];}
                                           }?>
                                            </td>
                                        <td> <div class="dropdown">
    										<button class="btn btn-green dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
    										  Actions
    										</button>
										<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
										  <li><p>
										      
										      <a href="<?php echo site_url('hotel_onboard/actions_update')."/".$row->booking_id."/accept";?>" class="btn btn-green">Accept</a></p>
										      </li>
										<li>
														<a type="button" class="btn btn-green" data-toggle="modal" data-target="#myModal" data-bookid="<?= htmlspecialchars($row->booking_id); ?>">
    Cancel
</a>				
																		</li>
										</ul>
									  </div></td>
                                        <?php  $i++; } ?>	
                                    </tbody>
                                   
                                    
                                </table><div id="ajax_pg">
                                <?php echo $links; ?></div>
                            
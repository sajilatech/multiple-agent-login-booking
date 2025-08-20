<table  class="table table-striped table-bordered" >
                                    <thead>
                                        <tr>
                                            <th>Sl.No.</th>
                                            <th>Booking Reference Id</th>
                                            <th>Booking Date</th>
                                            <th>Activity</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Participants Name</th>
                                          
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
                                            <td><a href="<?=base_url('ma_activity/booking_detail/'.$row->booking_id)?>"><?=$row->Reservation_id?></a></td>
                                            <td><?=$row->booking_date?></td>
                                        <td><?php  $condi=array('activity_id'=>$row->activity_id);
                                            $activity_row = get_row_by_id('bv_activities', $condi, array('activity_title','price','child_price'));
                                            
                                            $activity_title_arr=json_decode($activity_row->activity_title, true);
                                           if($language_active=='english'){
                                                 echo $activity_title_arr[0]['english'];
                                                 
                                           }
                                            if($language_active=='arabic'){
                                                echo $activity_title_arr[0]['arabic'];
                                            }
                                                 
                                                 ?>
                                       
                                     </td>
                                      <td> <?php  $participants_arr=json_decode($row->participant_details, true); 
                                     
                                        if(!empty($participants_arr)){
                                            echo $participants_arr['mobile_number'][0];
                                            }?></td $participants_arr>
                                        <td> <?php 
                                        if(!empty($participants_arr)){
                                           echo  $participants_arr['email'][0];
                                            }
                                            ?></td>
                                     <td>
                                         <table>
                                             <tr>
                                                 <td>Name</td> 
                                                 </tr>
                                                  <?php 
                                       
                                        if(!empty($participants_arr)){
                                            $count_parti=count($participants_arr['first_name']);
                                            $adult_price=$activity_row->price * $count_parti;
                                       
                                          for($p=0; $p< $count_parti; $p++){?>
                                             <tr>
                                               
                                        <td><?=$participants_arr['first_name'][$p].",".$participants_arr['last_name'][$p];?></td>
                                       
                                        <?php } ?>  
                                             </tr>
                                           <?php  }else{ echo '<tr><td colspan="3">There is not participants Data found!</td> </tr>'; }?>
                                         </table>
                                     </td>
                                       
                                       
                                        <td>
                                            <?php 
                                            if(!empty($participants_arr['childfirst_name'])){
                                                $count_child=count($participants_arr['childfirst_name']);
                                                $child_price=$activity_row->child_price * $count_child;
                                                for($c=0; $c< $count_parti; $c++){
                                                    echo $participants_arr['childfirst_name'][$c].",  ".$participants_arr['childlast_name'][$c];
                                                  }
                                            }else{ echo "There is no Child  Data found!"; }?>
                                        
                                        <?php  $total_price=  $adult_price + $child_price; ?></td>
                                        <td><?=$total_price;?></td>
                                        <td>
                                            <?php $booking_status=$row->booking_status; 
                                           
                                           foreach($booking_status_array as $b_status){ 
                                               if($booking_status == $b_status['id']){ 
                                                   echo $b_status['type'];
                                                   
                                               }
                                           }?>
                                            </td>
                                        <td>  <?php if($booking_status ==1){?><div class="dropdown">
    										<button class="btn btn-green dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
    										  Actions
    										</button>
										<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
										  <li><p>
										      
										      <a href="<?php echo site_url('ma_activity/actions_update')."/".$row->booking_id."/accept";?>" class="btn btn-green">Accept</a></p>
										      </li>
                                                <?php if($booking_status !=3){?>	<li>
                                                		<a type="button" class="btn btn-green" data-toggle="modal" data-target="#myModal" data-bookid="<?= htmlspecialchars($row->booking_id); ?>">
                                                Cancel
                                                </a>	<?php }?>			
										</li>
										</ul>
									  </div>
									   <?php }
									  else{?>
									   <a  class="btn btn-white"><?php
									   if($booking_status=='2'){
									       echo 'Confirmed';
									   }
									    if($booking_status=='3'){
									       echo 'Cancelled';
									   }
									   ?></a>
									  <?php }?>
									  </td>
                                        <?php  $i++; } ?>	
                                    </tbody>
                                   
                                    
                                </table><div id="ajax_pg">
                                <?php echo $links; ?></div>
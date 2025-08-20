<main class="col-10 ">

          <div class="page-body">
  
              
              <div class="page-content">
        <!-- Detail Header -->
        <div class="detail-header">
        <div class="page-head">
        <h2 class="float-start">Booking Detail View</h2>
                  <div class="float-end"><a class="btns back-btn" href="<?=base_url('transport/transportBooking');?>"><i class="lni lni-arrow-left"></i>Back To Bookings</a></div>
       
              </div>
             
            <?php $participants_arr = json_decode($table_row->participant_details, true);

                if (is_array($participants_arr)) {
                    if (isset($participants_arr['first_name']) && is_array($participants_arr['first_name'])) {
                        $count_parti = count($participants_arr['first_name']);
                    } else {
                        $count_parti = 0; 
                    }
                
                    if (isset($participants_arr['childfirst_name']) && is_array($participants_arr['childfirst_name'])) {
                        $count_child = count($participants_arr['childfirst_name']);
                    } else {
                        $count_child = 0; 
                    }
                } else {
                    $count_parti = 0;
                    $count_child = 0;
                }


           
            $condi=array('vehicle_id'=>$table_row->vehicle_id);
            $select=array('vehicle_name','vehicle_normal_price','vehicle_description');
                $vehicle_row=get_row_by_id('vehicles', $condi, $select);
               
            ?>
            <p class="detail-meta">Booking Date: <?=$table_row->Created_date?></p>
            <p class="detail-meta">Booking Reference: <?=$table_row->Reservation_id?></p>
        </div>

        <!-- Detail Body -->
        <div class="detail-body">
            <!-- Participant Details -->
            <div class="detail-section">
                <h5>Participants Details</h5>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                           
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($participants_arr)){
                             $adult_price=$activity_row->price * $count_parti;
                            $p=0;
                            for($p=0; $p< $count_parti; $p++){?>
                        <tr>
                            <td><?=$participants_arr['first_name'][$p].', '.$parti['first_name']?></td>
                            <td><?=$participants_arr['email'][$p]?></td>
                            <td><?=$participants_arr['mobile_number'][$p]?></td>
                         
                        </tr>
                        <?php $p++; } }?>
                            </tbody>
                            <?php       if(!empty($participants_arr['childfirst_name'])){
                                 $child_price=$activity_row->child_price * $count_child;
                                ?>
                                <thead>
                        <tr>
                            <th colspan="3">Child Name</th>
                        </tr>
                    </thead>
                    <tbody>
                                <?php
                                      
                                                $c=0;?>
                        <tr>
                            <td colspan="3"><?php   for($c=0; $c< $count_parti; $c++){
                                                    echo $participants_arr['childfirst_name'][$c].",  ".$participants_arr['childlast_name'][$c];
                                              $c++;    }?></td>
                            </tr>
                       <?php }?>
                       <?php  $total_price=  $adult_price + $child_price; ?>
                       <td ><?php echo ' <b>Adult Price :</b>'.$adult_price;?></td>
                       <td ><?php echo ' <b>Child Price :</b>'.$child_price;?></td>
                                        <td><?php echo ' <b>Total Price :</b>'.$total_price;?></td>
                    </tbody>
                </table>
               
            </div>

            <!-- Activity Details -->
            <div class="detail-section">
                <h5>Vehicle Details</h5>
                <p><strong> Name:</strong> 
                    <?php $title_arr= json_decode($vehicle_row->vehicle_name,true);
                    $desc_arr= json_decode($vehicle_row->vehicle_description,true);
                    
                    echo '<p>English: '.$title_arr['english'].'</p>'.'<p> Arabic: '.$title_arr['arabic'].'</p>';
                    
                    ?></p>
                <p><strong>Description:</strong> <?php   echo '<p>English: '.$desc_arr['english'].'</p>'.'<p> Arabic: '.$desc_arr['arabic'].'</p>';?></p></p>
               
                </p>
            </div>
        </div>

        <!-- Detail Footer -->
        <div class="detail-footer">
            <!-- <button class="btn btn-primary">Confirm Booking</button> -->
            <!-- <a href=""><button class="btn btn-secondary">Back to Booking List</button></a> -->
            <!-- <a href="index.html" class="btn btn-link">Back to List</a> -->
        </div>

                
    </div></div>
              </div>
      </main>
    </div>
    

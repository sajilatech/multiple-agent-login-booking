<style>
    /* General Styles */
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f6f9;
}

/* Main Content */
main {
    padding: 20px;
}

/* Page Container */
.page-body {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
}

/* Page Header */
.detail-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 2px solid #ddd;
    padding-bottom: 15px;
    margin-bottom: 20px;
}

.detail-header h2 {
    margin: 0;
    font-size: 24px;
}

.back-btn {
    background: #007bff;
    color: white;
    padding: 8px 15px;
    text-decoration: none;
    border-radius: 5px;
    display: inline-block;
    font-size: 14px;
}

.back-btn:hover {
    background: #0056b3;
}

/* Detail Meta */
.detail-meta {
    font-size: 14px;
    color: #555;
    margin: 5px 0;
}

/* Detail Sections */
.detail-section {
    margin-bottom: 25px;
    padding: 15px;
    background: #fff;
    border-radius: 8px;
   
}

/* Section Headers */
.detail-section h5 {
    font-size: 18px;
    color: #333;
    border-bottom: 2px solid #ddd;
    padding-bottom: 8px;
    margin-bottom: 15px;
}

/* Table Styles */
.table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 5px;
    overflow: hidden;
}

.table th, .table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

.table th {
    background: rgba(138, 21, 56, 1);
    color: white;
}

.table tbody tr:nth-child(even) {
    background: #f9f9f9;
}

/* Footer Buttons */
.detail-footer {
    text-align: right;
    margin-top: 20px;
}

.detail-footer .btn {
    padding: 10px 15px;
    border: none;
    border-radius: 5px;
    font-size: 14px;
    cursor: pointer;
}

.detail-footer .btn-primary {
    background: rgba(138, 21, 56, 1);
    color: white;
}

.detail-footer .btn-secondary {
    background: rgba(138, 21, 56, 1);
    color: white;
}

.detail-footer .btn-primary:hover {
    background: #0056b3;
}

.detail-footer .btn-secondary:hover {
    background: #545b62;
}
.hotel-info ul {
    list-style: none;
    padding: 0;
}

.hotel-info ul li {
    display: flex;
    align-items: center;
    margin-bottom: 10px;
}

.hotel-info ul li i {
    margin-right: 10px;
    color: #007bff;
}
/* Responsive Styles */
@media (max-width: 768px) {
    .detail-header {
        flex-direction: column;
        align-items: flex-start;
    }

    .back-btn {
        margin-top: 10px;
    }

    .table th, .table td {
        padding: 8px;
    }
}
</style><main class="col-10 ">

          <div class="page-body">
  
              
              <div class="page-content">
        <!-- Detail Header -->
        <div class="detail-header">
        <div class="page-head">
        <h2 class="float-start">Booking Detail View</h2>
                  <div class="float-end"><a class="btns back-btn" href="<?=base_url('hotel_onboard/hotelBooking');?>"><i class="lni lni-arrow-left"></i>Back To Bookings</a></div>
       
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


           
            $condi=array('hotel_onboarding_id'=>$table_row->hotel_id);
            $select=array('hotel_onboarding_hotelname','hotel_stars ','hotel_onboarding_description');
                $vehicle_row=get_row_by_id('hotel_onboarding', $condi, $select);
               
            ?>
           
        </div>

        <!-- Detail Body -->
        <div class="detail-body">
             <p class="detail-meta">Booking Date: <?=$table_row->Created_date?></p>
            <p class="detail-meta">Booking Reference: <?=$table_row->Reservation_id?></p>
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
                <h8>Hotel Details</h8>
                <p><strong> Name:</strong> 
                    <?php 
                    $title_arr= json_decode($vehicle_row->hotel_onboarding_hotelname,true);
                    $desc_arr= json_decode($vehicle_row->hotel_onboarding_description ,true);
                   
                     if($language_active == 'english'){
                         $description=$desc_arr['english'];
                        echo '<p>English: '.$title_arr['english'].'</p>';
                    }else{
                        $description=$desc_arr['arabic'];
                        '<p> Arabic: '.$title_arr['arabic'].'</p>';
                    }
                    
                    ?></p>
                <p><strong>Description:</strong> <?=$description?></p></p>
               
                </p>
                
            </div>
             <div class="hotel-info">
            <h3>Hotel Features</h3>
            <ul>
                <li><i class="fas fa-wifi"></i> Free Wi-Fi</li>
                <li><i class="fas fa-swimming-pool"></i> Swimming Pool</li>
                <li><i class="fas fa-dumbbell"></i> Gym & Fitness Center</li>
                <li><i class="fas fa-concierge-bell"></i> 24/7 Room Service</li>
            </ul>
        </div>

        <!-- Hotel Location -->
        <div class="hotel-location">
            <h3>Location</h3>
            <p><i class="fas fa-map-marker-alt"></i> West Bay, Doha, Qatar</p>
           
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
    

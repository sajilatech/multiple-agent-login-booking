  <div class="page-content">
              <table  class="table table-striped table-bordered" >
    <thead>
      <tr>
	  														<th>Sl.No.</th>
															<th>Hotel Name</th>
															<th>Image</th>
															<th>Address</th>
															<th>Longitude</th>
															<th>Latitude</th>
															<th>Created Date</th>
															<th>Status</th>
															<!--<th>Action</th>-->
      </tr>
    </thead>
    <tbody>
        
         
	<?php if(!empty($table_rows)){
															$i=1;
															foreach( $table_rows as $row){ 
															$hotel_name_arr=json_decode($row->hotel_onboarding_hotelname, true);
															$longitude_lattitude_arr=json_decode($row->hotel_onboarding_latitude_longitude,true);
															$address_arr=json_decode($row->hotel_onboarding_address,true);?>
															<tr>
															<td><?=$i;?></td>
															<td><?php 
                                                                $eng_hotel=$hotel_name_arr['eng'];
                                                                $arab_hotel=$hotel_name_arr['arab'] ; echo $eng_hotel.'<br>'.$arab_hotel ;?></td>
															<td><img src="<?=base_url()?>../b2c/dev/uploads/hotel_onboard/main/<?=$row->hotel_onboarding_image?>" width="50px" height="50px"></td>
															<td><?php echo $address_arr['eng'];?><br><?php echo $address_arr['arab'];?>
														</td>
															<td><?php echo $longitude_lattitude_arr['logitude'];?></td>
															<td><?php echo $longitude_lattitude_arr['latitude'];?></td>
															<td><?=$row->created_at ;?></td>
															
															<td><?php if($row->hotel_onboarding_status==1) { ?>
																<div class="btn btn-sm btn-success">Active</div>
																<?php } else { ?>
																<div class="btn btn-sm btn-danger">Inactive</div>
																<?php } ?>
															</td>
															<!--<td>-->
															<!--    <div class="dropdown">-->
               <!--                                                     <button class="btn btn-green dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">-->
               <!--                                                       Actions-->
               <!--                                                     </button>-->
               <!--                                                     <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">-->
               <!--                                                         	<?php if($row->hotel_onboarding_status==1) { ?>-->
               <!--                                                       <li><a class="dropdown-item" href="<?php echo site_url("hotel_onboard/status/".$row->hotel_onboarding_id."/0");?>">Deactivate</a></li>-->
               <!--                                                       	<?php } else { ?>-->
               <!--                                                       <li><a class="dropdown-item" href="<?php echo site_url("hotel_onboard/status/".$row->hotel_onboarding_id."/1");?>">Activate</a></li>-->
               <!--                                                       	<?php } ?>-->
               <!--                                                       <li><a class="dropdown-item" href="<?=site_url('hotel_onboard/edit')?>/<?=$row->hotel_onboarding_id?>">Edit</a></li>-->
               <!--                                                       <li><a class="dropdown-item" onclick="return confirm('Are you sure to delete this row?')" href="<?=site_url('hotel_onboard/drop')?>/<?=$row->hotel_onboarding_id?>">Drop</a></li>-->
               <!--                                                     </ul>-->
               <!--                                                   </div>-->
															<!--</td>-->
															</tr>
															<?php $i++;}
															}else{
																echo "There is no data Found! ";
															}?>
    </tbody>
  </table>
														</div>
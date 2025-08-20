  <table id="data-tables" class="table table-striped table-bordered" >
                                        <thead>
                                          <tr>
                                    	  <th>Sl.No.</th>
                                    															<th>Package Title</th>
                                    															<th>Package Duration</th>
                                    															<th>Package Price(AED)</th>
                                    															<th>Package Date</th>
                                    															
                                    															<th>Status</th>
                                    															<th>Action</th>
                                          </tr>
                                        </thead>
                                        <tbody>
                                            
                                             
                                    	<?php
															$i=1;
															foreach( $packList as $row){?>
															<tr>
															<td><?=$i;?></td>
															<td><?php $array = json_decode($row->title, true);
                                              $eng_title=$array['eng'];
                                              $arab_title=$array['arab'] ; echo $eng_title.'<br>'.$arab_title ;?></td>
															<td><?=$row->day_duration?><?="D"?><?=$row->night_duration?><?="N"?></td>
															<td><?=$row->package_price;?></td>
															<td><?=$row->created_date ;?></td>
															
															<td><?php if($row->package_status==1) { ?>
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
                                                                        	<?php if($row->package_status==1) { ?>
                                                                      <li><a class="dropdown-item" href="<?php echo site_url("holiday_package/inactive/".$row->id."/0");?>">Deactivate</a></li>
                                                                      	<?php } else { ?>
                                                                      <li><a class="dropdown-item" href="<?php echo site_url("holiday_package/active/".$row->id."/1");?>">Activate</a></li>
                                                                      	<?php } ?>
                                                                      <li><a class="dropdown-item" href="<?=site_url('holiday_package/editPackage')?>/<?=$row->id?>">Edit</a></li>
                                                                      <li><a class="dropdown-item" onclick="return confirm('Are you sure to delete this package?')" href="<?=site_url('holiday_package/drop')?>/<?=$row->id?>">Drop</a></li>
                                                                      <!-- Add more actions as needed -->
                                                                    </ul>
                                                                  </div>
															</td>
															</tr>
															<?php $i++;}?>
    </tbody>
  </table>
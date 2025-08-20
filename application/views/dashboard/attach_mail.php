<table style="padding:20px 0;font-family:Arial,Helvetica,sans-serif;font-size:13px;color:#505050;" width="100%" cellspacing="0" cellpadding="0" border="0" align="center">
   <tbody>
      <tr>
         <td>
            <table style="width:600px;background-color:#ffffff;border:1px solid #cccccc; -webkit-border-radius: 10px;-moz-border-radius: 10px;border-radius: 10px;" width="600" cellspacing="0" cellpadding="0" border="0" align="center">
               <tbody>
                  <tr>
                     <td style="background-color:#7f7f7f;vertical-align:bottom;padding:0;margin:0;font-size:0;line-height:0" valign="bottom" align="center">
                     </td>
                  </tr>
                  <tr>
                     <td style="padding:10px 20px" align="center">
                        <table style="color:#505050;font-family:Arial,Helvetica,sans-serif;font-size:13px;width:100%;text-align:left" width="100%" cellspacing="0" cellpadding="0" border="0">
                           <tbody>
                              <tr>
                                 <td style="padding:3px 15px 12px 0;" width="73%">
                                    <table valign="top" style="font-family:Arial,Helvetica,sans-serif;font-size:13px;color:#505050;width:100%;text-align:left;vertical-align:top" width="100%" cellspacing="0" cellpadding="0" border="0" align="left">
                                       <tbody>
                                          <tr>
                                             <td style="width:90%;vertical-align:top" valign="top">
												<img src="<?php echo base_url("/uploads/logo/swingi-logo.png"); ?>" alt="" width="153">
                                             </td>
                                          </tr>
                                       </tbody>
                                    </table>
                                 </td>
                                 <td style="padding:20px 0 0 15px;vertical-align:top;text-align: right;" width="27%" valign="top">
                                    <h2 style="color:#0c86c5;font-size:28px;font-weight:bold;word-break:normal;white-space:normal">
                                       Itinerary
                                    </h2>
                                 </td>
                              </tr>
                           </tbody>
                        </table>
                        <table style="color:#505050;font-family:Arial,Helvetica,sans-serif;font-size:13px;margin:0;width:100%" width="100%" cellspacing="0" cellpadding="0" border="0">
                           <tbody>
                              <tr>
                                 <td colspan="2" style="background-color:#0c86c5;padding:0px;margin:0px;height:31px" height="31">
                                    
                                    
                                 </td>
                              </tr>
                              <tr>
                                 <td></td>
                                 <td ></td>
                              </tr>
                              <tr>
                              </tr>
                              <tr>
                                 <td colspan="2" style="padding:15px 15px 15px 15px; background-color: #edf6fb;">
                                    <table valign="top" style="color:#505050;font-family:Arial,Helvetica,sans-serif;font-size:13px;width:100%;text-align:left;vertical-align:top" width="100%" cellspacing="0" cellpadding="0" border="0" align="left">
                                       <tbody>
                                          <tr>
                                             <td width="52%">
                                                <table valign="top" style="color:#505050;font-family:Arial,Helvetica,sans-serif;font-size:13px;width:100%;text-align:left;vertical-align:top" width="100%" cellspacing="0" cellpadding="0" border="0" align="left">
                                                   <tbody>
                                                      <tr>
                                                         <td style="padding-right:6px;vertical-align:top" valign="top">Trip to
                                                         </td>
                                                         <td style="width: 10px;" valign="top"><span>:</span></td>
                                                         <td style="padding-right:6px;vertical-align:top;color:#000000;" valign="top"><span><strong><?=$booking_info->Origin.' - '.$booking_info->Destination?></strong></span></td>
                                                      </tr>
                                                      <tr>
                                                         <td style="padding-right:6px;vertical-align:top" valign="top">Passenger
                                                         </td>
                                                         <td style="width: 10px;" valign="top"><span>:</span></td>
                                                         <td style="padding-right:6px;vertical-align:top;color:#000000" valign="top">
                                                            <span><strong><?php echo $passenger_info[0]->last_name.'/'.$passenger_info[0]->first_name.' '.$passenger_info[0]->title; ?></strong></span>
                                                         </td>
                                                      </tr>
                                                   </tbody>
                                                </table>
                                             </td>
                                             <td style="padding-right:6px;vertical-align:top" valign="top">
                                                <table valign="top" style="color:#505050;font-family:Arial,Helvetica,sans-serif;font-size:13px;width:100%;text-align:left;vertical-align:top" width="100%" cellspacing="0" cellpadding="0" border="0" align="left">
                                                   <tbody>
                                                      <tr>
                                                         <td style="padding-right:6px;vertical-align:top" valign="top">Payment Reference
                                                         </td>
                                                         <td valign="top" style="color:#000000">: <span><strong><?php echo $booking_info->payment_id; ?></strong></span></td>
                                                      </tr>
                                                      <tr>
                                                         <td style="padding-right:6px;vertical-align:top" valign="top">Reservation Code
                                                         </td>
                                                         <td valign="top" style="color:#000000">: <span><strong><?php echo $booking_info->AirlinersRefNo; ?></strong></span></td>
                                                      </tr>
													  <tr>
                                                         <td style="padding-right:6px;vertical-align:top" valign="top">Airline Reservation Code
                                                         </td>
                                                         <td valign="top" style="color:#000000">: <span><strong><?php echo $booking_info->AirlineRefId; ?></strong></span></td>
                                                      </tr>
                                                   </tbody>
                                                </table>
                                             </td>
                                          </tr>
                                       </tbody>
                                    </table>
                                 </td>
                              </tr>
                           </tbody>
                        </table>                        
                        <table style="width:100%;padding:10px 9px;" width="100%" cellspacing="0" cellpadding="0" border="0" align="center">
                             <tbody>
							 <?php
							  //echo"<pre>";print_r($booking_info);die;
                              $Departure_LocationCode = explode(',',$booking_info->Departure_LocationCode);
                              $Arrival_LocationCode = explode(',',$booking_info->Arrival_LocationCode);
                              $MarketingAirline_Code = explode(',',$booking_info->OperatingAirline_Code);
                              $MarketingAirline_Name = explode(',',$booking_info->OperatingAirline_FlightNumber);
                              $FlightNumber = explode(',',$booking_info->FlightNumber);
                              $DepartureDateTime = explode(',',$booking_info->DepartureDateTime);
                              $ArrivalDateTime = explode(',',$booking_info->ArrivalDateTime);
                              $cabin = explode(',',$booking_info->Cabin);
                              $meals = explode(',',$booking_info->Meal);
                              $Total_Duration = explode(',',$booking_info->Duration);
                              $AirEquipType = explode(',',$booking_info->AirEquipType);
                              for($j=0;$j < count($Departure_LocationCode);$j++) {
								    if($cabin[$j]=="Y"){
										$class_new="Economy";
									}elseif($cabin[$j]=="S"){
										$class_new="Premium Economy";
									}elseif($cabin[$j]=="C"){
										$class_new="Business Class";
									}elseif($cabin[$j]=="F"){
										$class_new="First Class";
									}
        
							  $Airline_name = $this->Flights_Model->get_airline_name($MarketingAirline_Code[$j]);
                              $Ddatetime = preg_replace("/[T]/", " ", $DepartureDateTime[$j]);
                              list($DDate, $DTime) = explode(" ", $Ddatetime);
                              $Adatetime = preg_replace("/[T]/", " ", $ArrivalDateTime[$j]);
                              list($ADate, $ATime) = explode(" ", $Adatetime);
                              $Departure_CityName =  $this->Flights_Model->get_airport_cityname($Departure_LocationCode[$j]);
                              $Arrival_CityName =  $this->Flights_Model->get_airport_cityname($Arrival_LocationCode[$j]);
                            ?>   
						   
                              <tr>
                                 <td colspan="2" style="padding:0;margin:0;height:10px" height="10px">
                                 </td>
                              </tr>
                              <tr>
                                 <td style="text-align:left" width="7%" valign="top">
                                     <img src="<?php echo base_url();?>assets/airline_logo/<?php echo $MarketingAirline_Code[$j];?>@2x.png" width="100" height="" alt="<?php echo $MarketingAirline_Name[$j];?>" />
                                 </td>
                                 <td width="93%" valign="top">
								 
                                    <table valign="top" style="font-family:Arial,Helvetica,sans-serif;font-size:13px;color:#505050;width:100%;vertical-align:top;text-align:left" width="100%" cellspacing="0" cellpadding="0" border="0" align="left">
                                
									  <tbody>
                                          <tr>
                                             <td valign="top">
                                                <span style="font-weight:bold;text-transform:uppercase;color:#000000"><?=$Airline_name?> <?=$MarketingAirline_Code[$j]?></span>
                                                Flight Number <span style="color:#0c86c5;font-weight:bold"><?=$FlightNumber[$j]?></span><br>
                                               <span style="text-transform:uppercase"><strong>Confirmed</strong></span>
                                               
                                             </td>
                                             <td style="padding-left:10px" width="157px" valign="top" align="right">
                                                <span style="color: #000000">
												<?php $newDateString = date_format(date_create_from_format('Y-m-d', $DDate), 'd-M-Y');?>
                                                <strong><?php echo $newDateString;?></strong>
                                                </span>
                                             </td>
                                          </tr>
                                          <tr>
                                             <td colspan="2" style="padding-top:20px">
                                                <table style="font-family:Arial,Helvetica,sans-serif;font-size:13px;color:#505050;width:100%" width="100%" cellspacing="0" cellpadding="0" border="0">
                                                   <tbody>
                                                      <tr>
                                                         <td width="20%" valign="top">
                                                            <strong>Departure</strong>
                                                         </td>
                                                         <td width="80%" valign="top">
                                                            <span style="text-transform:uppercase">: <?php echo $Departure_CityName.'&nbsp;('.$Departure_LocationCode[$j].')'; ?></span>
                                                            <br>
                                                            <span style="color: #0c86c5">&nbsp; <strong><?php echo $DDate;?> <?php echo date('h:i A',strtotime($DTime)); ?></strong></span>                                                            
                                                            
                                                         </td>
                                                      </tr>
                                                      <tr>
                                                         <td colspan="2" height="20px">
                                                            <img src="spacer.gif"  width="1" height="20">
                                                         </td>
                                                      </tr>
                                                      <tr>
                                                         <td width="20%" valign="top">
                                                            <strong>Arrival</strong>
                                                         </td>
                                                         <td width="80%" valign="top">
                                                            <span style="text-transform:uppercase">: <?php echo $Arrival_CityName.'&nbsp;('.$Arrival_LocationCode[$j].')'; ?></span>
                                                            <br>
                                                            <span style="color: #0c86c5">&nbsp; <strong><?php echo $ADate;?>  <?php echo date('h:i A',strtotime($ATime)); ?></strong></span>
                                                            
                                                            
                                                         </td>
                                  </tr>
                                                   </tbody>
                                                </table>
                                             </td>
                                          </tr>
                                          <tr>
                                             <td colspan="2" height="20px">
                                                <img src="spacer.gif"  width="1" height="20">
                                             </td>
                                          </tr>
                                          <tr>
                                             <td colspan="2" style="color:#000000">
                                                <strong>Please verify flight times prior to departure</strong>
                                             </td>
                                          </tr>
                                          <tr>
                                             <td colspan="2" height="20px">
                                                <img src="spacer.gif"  width="1" height="20">
                                             </td>
                                          </tr>
                                          <tr>
                                             <td colspan="2">
                                                <table width="100%" cellspacing="0" cellpadding="0" border="0" align="center">
                                                   <tbody>
                                                      <tr>
                                                         <td style="width:50%;vertical-align:top" width="50%" valign="top">
                                                            <table style="font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#505050;line-height:18px;width:100%" width="100%" cellspacing="0" cellpadding="0" border="0" align="center">
                                                               <tbody>
                                                                  <tr>
                                                                     <td><span>        </span></td>
                                                                  </tr>
                                                                  <tr>
                                                                     <td style="vertical-align:top" valign="top">Class</td>
                                                                     <td style="vertical-align:bottom" valign="top"><span>: <strong><?=$class_new;?></strong></span></td>
                                                                  </tr>
                                                                  <tr>
                                                                     <td><span>  </span></td>
                                                                  </tr>
                                                                  <tr>
                                                                     <td style="vertical-align:top" valign="top">Meal</td>
                                                                     <td style="vertical-align:bottom" valign="top"><span>: <strong><?=$meals[$j];?></strong></span></td>
                                                                  </tr>
                                                                  <tr>
                                                                     <td><span>        </span></td>
                                                                  </tr>
                                                                  <tr>
                                                                     <td style="vertical-align:top" valign="top">Aircraft</td>
                                                                     <td style="vertical-align:bottom" valign="top"><span>: <strong><?=$AirEquipType[$j]?></strong></span></td>
                                                                  </tr>
                                                               </tbody>
                                                            </table>
                                                         </td>
                                                         <td style="width:50%;vertical-align:top" width="50%" valign="top">
                                                            <table style="font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#505050;line-height:18px;width:100%" width="100%" cellspacing="0" cellpadding="0" border="0" align="center">
                                                               <tbody>
                                                                  <tr>
                                                                     <td><span>
                                                                        </span>
                                                                     </td>
                                                                  </tr>
                                                                  <tr>
                                                                     <td style="vertical-align:top" valign="top">Duration</td>
                                                                     <td style="vertical-align:bottom" valign="top"><span>:<strong><?php echo sprintf("%02dh %02dm", floor($Total_Duration[$j]/60), $Total_Duration[$j]%60);?></strong></span></td>
                                                                  </tr>
                                                                  <tr>
                                                                     <td><span>
                                                                        </span>
                                                                     </td>
                                                                  </tr>
                                                                  
                                                               </tbody>
                                                            </table>
                                                         </td>
                                                      </tr>
                                                   </tbody>
                                                </table>
                                                <br>
                                             </td>
                                          </tr>
                                          <tr>
                                             <td colspan="2" height="10px">
                                                <img src="spacer.gif"  width="1" height="10">
                                             </td>
                                          </tr>
                                          
                                       </tbody>
									   
                                    </table>
                                 </td>
                              </tr>
                              <tr>
                                 <td colspan="2" style="padding:0;margin:0;height:10px" height="10">
                                 </td>
                              </tr>
                          
						   <?php } ?>
						  
										   </tbody>
						   <?php if($booking_info_r != '') {?>
						    <?php
                              $Departure_LocationCode = explode(',',$booking_info_r->Departure_LocationCode);
                              $Arrival_LocationCode = explode(',',$booking_info_r->Arrival_LocationCode);
                              $MarketingAirline_Code = explode(',',$booking_info_r->OperatingAirline_Code);
                              $MarketingAirline_Name = explode(',',$booking_info_r->OperatingAirline_FlightNumber);
                              $FlightNumber = explode(',',$booking_info_r->FlightNumber);
                              $DepartureDateTime = explode(',',$booking_info_r->DepartureDateTime);
                              $ArrivalDateTime = explode(',',$booking_info_r->ArrivalDateTime);
							  $cabin = explode(',',$booking_info_r->Cabin);
                              $meals = explode(',',$booking_info_r->Meal);
                              $Total_Duration = explode(',',$booking_info_r->Duration);
                              $AirEquipType = explode(',',$booking_info_r->AirEquipType);
                              for($j=0;$j < count($Departure_LocationCode);$j++) {
								   if($cabin[$j]=="Y"){
										$class_new="Economy";
									}elseif($cabin[$j]=="S"){
										$class_new="Premium Economy";
									}elseif($cabin[$j]=="C"){
										$class_new="Business Class";
									}elseif($cabin[$j]=="F"){
										$class_new="First Class";
									}
        
							  $Airline_name = $this->Flights_Model->get_airline_name($MarketingAirline_Code[$j]);
                              $Ddatetime = preg_replace("/[T]/", " ", $DepartureDateTime[$j]);
                              list($DDate, $DTime) = explode(" ", $Ddatetime);
                              $Adatetime = preg_replace("/[T]/", " ", $ArrivalDateTime[$j]);
                              list($ADate, $ATime) = explode(" ", $Adatetime);
                              $Departure_CityName =  $this->Flights_Model->get_airport_cityname($Departure_LocationCode[$j]);
                              $Arrival_CityName =  $this->Flights_Model->get_airport_cityname($Arrival_LocationCode[$j]);
                            ?>
							 <tbody>
                              <tr>
                                 <td colspan="2" style="padding:0;margin:0;height:10px" height="10px">
                                 </td>
                              </tr>
                              <tr>
                                 <td style="text-align:left" width="7%" valign="top">
                                     <img src="<?php echo base_url();?>assets/airline_logo/<?php echo $MarketingAirline_Code[$j];?>@2x.png" width="100" height="" alt="<?php echo $MarketingAirline_Name[$j];?>" />
                                 </td>
                                 <td width="93%" valign="top">
								 
                                    <table valign="top" style="font-family:Arial,Helvetica,sans-serif;font-size:13px;color:#505050;width:100%;vertical-align:top;text-align:left" width="100%" cellspacing="0" cellpadding="0" border="0" align="left">
                                
									  <tbody>
                                          <tr>
                                             <td valign="top">
                                                <span style="font-weight:bold;text-transform:uppercase;color:#000000"><?=$Airline_name?> <?=$MarketingAirline_Code[$j]?></span>
                                                Flight Number <span style="color:#0c86c5;font-weight:bold"><?=$FlightNumber[$j]?></span><br>
                                               <span style="text-transform:uppercase"><strong>Confirmed</strong></span>
                                               
                                             </td>
                                             <td style="padding-left:10px" width="157px" valign="top" align="right">
                                                <span style="color: #000000">
                                               <?php $newDateString = date_format(date_create_from_format('Y-m-d', $DDate), 'd-M-Y');?>
                                                <strong><?php echo $newDateString;?></strong>
                                                </span>
                                             </td>
                                          </tr>
                                          <tr>
                                             <td colspan="2" style="padding-top:20px">
                                                <table style="font-family:Arial,Helvetica,sans-serif;font-size:13px;color:#505050;width:100%" width="100%" cellspacing="0" cellpadding="0" border="0">
                                                   <tbody>
                                                      <tr>
                                                         <td width="20%" valign="top">
                                                            <strong>Departure</strong>
                                                         </td>
                                                         <td width="80%" valign="top">
                                                            <span style="text-transform:uppercase">: <?php echo $Departure_CityName.'&nbsp;('.$Departure_LocationCode[$j].')'; ?></span>
                                                            <br>
                                                            <span style="color: #0c86c5">&nbsp; <strong><?php echo $DDate;?> <?php echo date('h:i A',strtotime($DTime)); ?></strong></span>                                                            
                                                            
                                                         </td>
                                                      </tr>
                                                      <tr>
                                                         <td colspan="2" height="20px">
                                                            <img src="spacer.gif"  width="1" height="20">
                                                         </td>
                                                      </tr>
                                                      <tr>
                                                         <td width="20%" valign="top">
                                                            <strong>Arrival</strong>
                                                         </td>
                                                         <td width="80%" valign="top">
                                                            <span style="text-transform:uppercase">: <?php echo $Arrival_CityName.'&nbsp;('.$Arrival_LocationCode[$j].')'; ?></span>
                                                            <br>
                                                            <span style="color: #0c86c5">&nbsp; <strong><?php echo $ADate;?>  <?php echo date('h:i A',strtotime($ATime)); ?></strong></span>
                                                            
                                                            
                                                         </td>
                                  </tr>
                                                   </tbody>
                                                </table>
                                             </td>
                                          </tr>
                                          <tr>
                                             <td colspan="2" height="20px">
                                                <img src="spacer.gif"  width="1" height="20">
                                             </td>
                                          </tr>
                                          <tr>
                                             <td colspan="2" style="color:#000000">
                                                <strong>Please verify flight times prior to departure</strong>
                                             </td>
                                          </tr>
                                          <tr>
                                             <td colspan="2" height="20px">
                                                <img src="spacer.gif"  width="1" height="20">
                                             </td>
                                          </tr>
                                          <tr>
                                             <td colspan="2">
                                                <table width="100%" cellspacing="0" cellpadding="0" border="0" align="center">
                                                   <tbody>
                                                      <tr>
                                                         <td style="width:50%;vertical-align:top" width="50%" valign="top">
                                                            <table style="font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#505050;line-height:18px;width:100%" width="100%" cellspacing="0" cellpadding="0" border="0" align="center">
                                                               <tbody>
                                                                  <tr>
                                                                     <td><span>        </span></td>
                                                                  </tr>
                                                                  <tr>
                                                                     <td style="vertical-align:top" valign="top">Class</td>
                                                                     <td style="vertical-align:bottom" valign="top"><span>: <strong><?=$class_new;?></strong></span></td>
                                                                  </tr>
                                                                  <tr>
                                                                     <td><span>  </span></td>
                                                                  </tr>
                                                                  <tr>
                                                                     <td style="vertical-align:top" valign="top">Meal</td>
                                                                     <td style="vertical-align:bottom" valign="top"><span>: <strong><?=$meals[$j];?></strong></span></td>
                                                                  </tr>
                                                                  <tr>
                                                                     <td><span>        </span></td>
                                                                  </tr>
                                                                  <tr>
                                                                     <td style="vertical-align:top" valign="top">Aircraft</td>
                                                                     <td style="vertical-align:bottom" valign="top"><span>: <strong><?=$AirEquipType[$j]?></strong></span></td>
                                                                  </tr>
                                                               </tbody>
                                                            </table>
                                                         </td>
                                                         <td style="width:50%;vertical-align:top" width="50%" valign="top">
                                                            <table style="font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#505050;line-height:18px;width:100%" width="100%" cellspacing="0" cellpadding="0" border="0" align="center">
                                                               <tbody>
                                                                  <tr>
                                                                     <td><span>
                                                                        </span>
                                                                     </td>
                                                                  </tr>
                                                                  <tr>
                                                                     <td style="vertical-align:top" valign="top">Duration</td>
                                                                     <td style="vertical-align:bottom" valign="top"><span>:<strong><?php echo sprintf("%02dh %02dm", floor($Total_Duration[$j]/60), $Total_Duration[$j]%60);?></strong></span></td>
                                                                  </tr>
                                                                  <tr>
                                                                     <td><span>
                                                                        </span>
                                                                     </td>
                                                                  </tr>
                                                                  
                                                               </tbody>
                                                            </table>
                                                         </td>
                                                      </tr>
                                                   </tbody>
                                                </table>
                                                <br>
                                             </td>
                                          </tr>
                                          <tr>
                                             <td colspan="2" height="10px">
                                                <img src="spacer.gif"  width="1" height="10">
                                             </td>
                                          </tr>
                                          
                                       </tbody>
									   
                                    </table>
                                 </td>
                              </tr>
                              <tr>
                                 <td colspan="2" style="padding:0;margin:0;height:10px" height="10">
                                 </td>
                              </tr>
                           </tbody>
						   <?php } ?>
						   <?php } ?>
						    <tr>
                                             <td colspan="2">
                                                <table style="font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#505050;line-height:18px;width:100%" width="100%" cellspacing="0" cellpadding="0" border="0" align="center">
                                                   <tbody>
												   <?php for($k=0;$k <count($passenger_info);$k++)  {?>
                                                      <tr>
                                                         <td style="width:50%;vertical-align:top" width="50%">
                                                            <b><span><?php echo $passenger_info[$k]->title.' '.$passenger_info[$k]->first_name.' '.$passenger_info[$k]->last_name.' - '.$passenger_info[$k]->ticket_number;  ?></span></b><br>
                                                         </td>
                                                         <td style="width:50%;vertical-align:top" width="50%">
                                                            &nbsp;                                             
                                                         </td>
                                                      </tr>
												   <?php } ?>
												   <tr>
													 <td style="width:50%;vertical-align:top" width="50%">
														Seat(s)
														<span>
														<span>: Check-In Required</span>
														</span>
														<br>
													 </td>
													 <td style="width:50%;vertical-align:top" width="50%">
														&nbsp;                                             
													 </td>
													 </tr>
                                                   </tbody>
                                                </table>
                                             </td>
                                          </tr>
                        </table>
                        <table style="color:#505050;font-family:Arial,Helvetica,sans-serif;font-size:13px" width="100%" cellspacing="0" cellpadding="0" border="0" align="center">
                           <tbody>
                              <tr>
                                 <td align="left">
                                 </td>
                              </tr>
                              <tr>
                                 <td style="background-color:#ffffff;height:30px" height="30">&nbsp;</td>
                              </tr>
                           </tbody>
                        </table>
                     </td>
                  </tr>
                  <tr>
                     <td style="vertical-align:top;padding:0;margin:0;background-color:#7f7f7f;font-size:0;line-height:0" valign="top" align="center">
                     </td>
                  </tr>
               </tbody>
            </table>
            <br>
            <center style="font-family:Arial,Helvetica,sans-serif;font-size:11px;color:#333333">
               If you no longer wish to receive these emails please contact:
               <a href="mailto:confirmation@swingi.com" style="color:#333333" rel="noreferrer" target="_blank"><u>confirmation@swingi.com</u></a>.
            </center>
         </td>
      </tr>
   </tbody>
</table>
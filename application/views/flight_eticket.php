<main class="l-main">
    <div class="content-wrapper content-wrapper--with-bg">
        <div class="page-content">
            <div class="modal-body">
                <div class="f-quot-popup">
                    <div class="hl_details" id="htlDetailMainDiv" style="display: block;">
                        <table width="100%" border="0" align="center" cellpadding="0" cellspacing="0" style="font-family:Arial, Helvetica, sans-serif; font-size:12px; line-height:1.4; margin:0; padding:0;">
                            <tbody>
                            <tr>
                                <td>
                                    <table width="850" border="0" align="center" cellpadding="0" cellspacing="0">
                                        <tbody>
                                        <tr>
                                            <td>
                                                <table width="100%" border="0" align="center" cellpadding="0"
                                                       cellspacing="0" bgcolor="353435" style="background:#1f4573;">
                                                    <tbody></tbody>
                                                </table>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <table width="850" border="0" align="center" cellpadding="0"
                                                       cellspacing="0" style="border-bottom:1px solid #cccccc;">
                                                    <tbody>
                                                    <tr>
                                                        <td align="center">
                                                            <table width="850" border="0" cellpadding="0"
                                                                   cellspacing="0">
                                                                <tbody>
                                                                <tr>
                                                                    <td style="height:15px;"></td>
                                                                </tr>
                                                                  <tr>
                                                                    <td>
                                                                        <table width="100%" border="0" align="center"
                                                                               cellpadding="0" cellspacing="0">
                                                                            <tbody>
                                                                            <tr>
                                                                                <td align="left" valign="middle"
                                                                                    style="padding-left: 5px;"><img
                                                                                            src="<?=base_url()?>assets/img/logo.png"
                                                                                            alt=""
                                                                                            style="border:none;  max-height:80px; max-width:800px;">
                                                                                </td>
                                                                <tr>
                                                                    <td style="height:15px;"></td>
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
                                    <table width="850" border="0" align="center" cellpadding="0" cellspacing="0">
                                        <tbody>
                                        <tr>
                                            <td>
                                                <table width="850" border="0" align="center" cellpadding="0"
                                                       cellspacing="0">
                                                    <tbody>
                                                    <tr>
                                                        <td align="center">
                                                            <table width="850" border="0" cellpadding="0"
                                                                   cellspacing="0">
                                                                <tbody>
                                                                <tr>
                                                                    <td style="height:15px;"></td>
                                                                </tr>
																<tr>
                        <td><div class="spacer"></div></td>
                      </tr>
                      <tr>
                        <td><div align="center" class="farebreakup" style="font-size: 17px;"><b>E-ticket</b></div></td>
                      </tr>
                      <tr>
                        <td><div class="spacer"></div></td>
                      </tr>
                      <?php if(isset($error_message) && $error_message != '') { ?>
                      <tr>
                        <td class="inputtext">
                          <div class="spacer"></div>
                          <p style="color:#FF0000;"><?php echo str_replace('%20',' ',$error_message); ?>
                          </p>
                        </td>
                      </tr>
                      <?php } ?>
                      <tr>
                        <td class="inputtext"><p>Dear <b><?php echo $passenger_info[0]->title.' '.$passenger_info[0]->first_name.' '.$passenger_info[0]->last_name; ?></b>,
                          <div class="spacer"></div>
                          Your booking for Flight is <b><?php echo $booking_info->BookingStatus ; ?></b>. Your MazayaTrips Reference Number is <b><?php echo $booking_info->AirlinersRefNo; ?></b> Please use this reference number for all future communications with your booking agent. If you require any further assistance, please contact your booking agent.
                        </p></td>
                      </tr>
                      <tr>
                        <td><div class="spacer"></div></td>
                      </tr>
                      <tr>
                        <td height="40"><div style="width:44%;float:left;" class="bl_13b">Onward Flight</div>
                        <div style="width:44%;float:left;" class="bl_13b"> <span class="notice">PNR:&nbsp;</span><strong class="pnrr"><?php echo $booking_info->BookingRefId; ?></strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="notice">Booking Status:&nbsp;</span><strong class="pnrr"><?php echo $booking_info->BookingStatus; ?></strong></div></td>
                      </tr>
                                                                <tr>
                                                                    <td style="text-align:center;">
                                                                        <table width="100%" border="0" cellpadding="0"
                                                                               cellspacing="0">
                                                                            <tbody>
                                                                            <tr>
                                                                                <td bgcolor="#1f4573"
                                                                                    style="text-align:center; padding:10px 0px;">
                                                                                    <span style="font-size:12px; font-weight:bold; color:#fff;">Booking detail</span>
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>
                                                                                    <table width="100%" border="0"
                                                                                           cellpadding="0"
                                                                                           cellspacing="0"
                                                                                           style="border:1px solid #ccc; text-align:center;">
                                                                                        <tbody>
                                                                                        <tr>
                                                                                            <td height="30" width="140"
                                                                                                style="font-size:12px; font-weight:bold;">
                                                                                                Airline
                                                                                            </td>
                                                                                            <td height="30" width="170"
                                                                                                style="font-size:12px; font-weight:bold;">
                                                                                                Flight No
                                                                                            </td>
                                                                                            <td height="30" width="170"
                                                                                                style="font-size:12px; font-weight:bold;">
                                                                                               Departure Date &amp; Time
                                                                                            </td>
                                                                                            <td height="30"
                                                                                                style="font-size:12px; font-weight:bold;">
                                                                                                Arrival Date &amp; Time
                                                                                            </td>
                                                                                            <td height="30"
                                                                                                style="font-size:12px; font-weight:bold;">
                                                                                               From
                                                                                            </td>
																							<td height="30"
                                                                                                style="font-size:12px; font-weight:bold;">
                                                                                               To
                                                                                            </td>
                                                                                        </tr>
																						<?php
                              $Departure_LocationCode = explode(',',$booking_info->Departure_LocationCode);
                              $Arrival_LocationCode = explode(',',$booking_info->Arrival_LocationCode);
                              $MarketingAirline_Code = explode(',',$booking_info->OperatingAirline_Code);
                              $MarketingAirline_Name = explode(',',$booking_info->OperatingAirline_FlightNumber);
                              $FlightNumber = explode(',',$booking_info->FlightNumber);
                              $DepartureDateTime = explode(',',$booking_info->DepartureDateTime);
                              $ArrivalDateTime = explode(',',$booking_info->ArrivalDateTime);
                              for($j=0;$j < count($Departure_LocationCode);$j++) {
                              $Ddatetime = preg_replace("/[T]/", " ", $DepartureDateTime[$j]);
                              list($DDate, $DTime) = explode(" ", $Ddatetime);
                              $Adatetime = preg_replace("/[T]/", " ", $ArrivalDateTime[$j]);
                              list($ADate, $ATime) = explode(" ", $Adatetime);
                              $Departure_CityName =  $this->Flights_Model->get_airport_cityname($Departure_LocationCode[$j]);
                              $Arrival_CityName =  $this->Flights_Model->get_airport_cityname($Arrival_LocationCode[$j]);
                            ?>
							 <tr bgcolor="#f2f2f2" style="background:#f2f2f2;">
								<td height="30"
									style="font-size:12px;">
								  <img src="<?php echo base_url();?>assets/airline_logo/<?php echo $MarketingAirline_Code[$j];?>@2x.png" width="100" height="" alt="<?php echo $MarketingAirline_Name[$j];?>" />
								</td>
								<td height="30"
									style="font-size:12px;">
									<?php echo $MarketingAirline_Code[$j].' '.$FlightNumber[$j]; ?>
								</td>
								<td height="30"
									style="font-size:12px;">
									<?php echo $DDate;?> <?php echo date('h:i A',strtotime($DTime)); ?>

								</td>
								<td height="30"
									style="font-size:12px;">
								  <?php echo $ADate;?>  <?php echo date('h:i A',strtotime($ATime)); ?>
								</td>
								<td height="30"
									style="font-size:12px;">
								 <?php echo $Departure_CityName.'&nbsp;('.$Departure_LocationCode[$j].')'; ?>
								</td>
								<td height="30"
									style="font-size:12px;">
								<?php echo $Arrival_CityName.'&nbsp;('.$Arrival_LocationCode[$j].')'; ?>
								</td>
							</tr>
                            <?php } ?>
                                                                                       
                                                                                        </tbody>
                                                                                    </table>
                                                                                </td>
                                                                            </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="height:15px;"></td>
                                                                </tr>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <table width="850" border="0" align="center" cellpadding="0" cellspacing="0">
                                                    <tbody>
                                                    <tr>
                                                        <td align="center">
                                                            <table width="850" border="0" cellpadding="0" cellspacing="0">
                                                                <tbody>
                                                                <tr>
                                                                    <td style="height:15px;"></td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="text-align:center;">
                                                                        <table width="100%" border="0" cellpadding="0" cellspacing="0">
                                                                            <tbody>
                                                                            <tr>
                                                                                <td bgcolor="#1f4573" style="text-align:center; padding:10px 0px;">
                                                                                    <span style="font-size:12px; font-weight:bold; color:#fff;">Passenger detail</span>
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>
                                                                                    <table width="100%" border="0" cellpadding="0" cellspacing="0" style="border:1px solid #ccc; text-align:center;">
                                                                                        <tbody>
                                                                                        <tr>
                                                                                            <td height="30" width="140" style="font-size:12px; font-weight:bold;">
                                                                                                Name
                                                                                            </td>
                                                                                            <td height="30" width="170" style="font-size:12px; font-weight:bold;">
                                                                                                Type
                                                                                            </td>
                                                                                            <td height="30" width="170" style="font-size:12px; font-weight:bold;">
                                                                                                Ticket Number
                                                                                            </td>
                                                                                            <td height="30" style="font-size:12px; font-weight:bold;">
                                                                                               Booked Date
                                                                                            </td>
                                                                                           
                                                                                        </tr>
																			<tr bgcolor="#f2f2f2" style="background:#f2f2f2;">
																			 <?php for($k=0;$k <count($passenger_info);$k++)  {?>
                                                                                            <td height="30" style="font-size:12px;">
                                                                                               <?php echo $passenger_info[$k]->title.' '.$passenger_info[$k]->first_name.' '.$passenger_info[$k]->last_name; ?>
                                                                                            </td>
                                                                                            <td height="30" style="font-size:12px;">
                                                                                               <?php echo $passenger_info[$k]->passenger_type; ?>
                                                                                            </td>
                                                                                            <td height="30" style="font-size:12px;">
                                                                                           <?php echo $passenger_info[$k]->ticket_number.' '.$passenger_info[$k]->ticket_status;?>
                                                                                            </td>
                                                                                            <td height="30" style="font-size:12px;">
                                                                                              <?php echo $booking_info->Booking_Date;?>
                                                                                            </td>
                                                                                        </tr>                                                         
                          
																					<?php } ?>
                                                                                       
                                                                                      
                                                                                        </tbody>
                                                                                    </table>
                                                                                </td>
                                                                            </tr>
                                                                            </tbody>
                                                                        </table>
																		 <?php if($booking_info_r != '') {?>
                      <tr>
                        <td height="40"><div style="width:44%;float:left;" class="bl_13b">Return Flight</div>
                        <div style="width:44%;float:left;" class="bl_13b"> <span class="notice">PNR:&nbsp;</span><strong class="pnr"><?php echo $booking_info_r->BookingRefId; ?></strong></div></td>
                      </tr>
                      <tr>
                        <td colspan="10" valign="top">
						<table width="100%" border="0" cellpadding="0"
                                                                               cellspacing="0">
                                                                            <tbody>
                                                                            <tr>
                                                                                <td bgcolor="#1f4573"
                                                                                    style="text-align:center; padding:10px 0px;">
                                                                                    <span style="font-size:12px; font-weight:bold; color:#fff;">Booking detail</span>
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>
                                                                                    <table width="100%" border="0"
                                                                                           cellpadding="0"
                                                                                           cellspacing="0"
                                                                                           style="border:1px solid #ccc; text-align:center;">
                                                                                        <tbody>
                                                                                        <tr>
                                                                                            <td height="30" width="140"
                                                                                                style="font-size:12px; font-weight:bold;">
                                                                                                Airline
                                                                                            </td>
                                                                                            <td height="30" width="170"
                                                                                                style="font-size:12px; font-weight:bold;">
                                                                                                Flight No
                                                                                            </td>
                                                                                            <td height="30" width="170"
                                                                                                style="font-size:12px; font-weight:bold;">
                                                                                               Departure Date &amp; Time
                                                                                            </td>
                                                                                            <td height="30"
                                                                                                style="font-size:12px; font-weight:bold;">
                                                                                                Arrival Date &amp; Time
                                                                                            </td>
                                                                                            <td height="30"
                                                                                                style="font-size:12px; font-weight:bold;">
                                                                                               From
                                                                                            </td>
																							<td height="30"
                                                                                                style="font-size:12px; font-weight:bold;">
                                                                                               To
                                                                                            </td>
                                                                                        </tr>
																						 <?php
                              $Departure_LocationCode = explode(',',$booking_info_r->Departure_LocationCode);
                              $Arrival_LocationCode = explode(',',$booking_info_r->Arrival_LocationCode);
                              $MarketingAirline_Code = explode(',',$booking_info_r->OperatingAirline_Code);
                              $MarketingAirline_Name = explode(',',$booking_info_r->OperatingAirline_FlightNumber);
                              $FlightNumber = explode(',',$booking_info_r->FlightNumber);
                              $DepartureDateTime = explode(',',$booking_info_r->DepartureDateTime);
                              $ArrivalDateTime = explode(',',$booking_info_r->ArrivalDateTime);
                              for($j=0;$j < count($Departure_LocationCode);$j++) {
                              $Ddatetime = preg_replace("/[T]/", " ", $DepartureDateTime[$j]);
                              list($DDate, $DTime) = explode(" ", $Ddatetime);
                              $Adatetime = preg_replace("/[T]/", " ", $ArrivalDateTime[$j]);
                              list($ADate, $ATime) = explode(" ", $Adatetime);
                              $Departure_CityName =  $this->Flights_Model->get_airport_cityname($Departure_LocationCode[$j]);
                              $Arrival_CityName =  $this->Flights_Model->get_airport_cityname($Arrival_LocationCode[$j]);
                            ?>
                            
							<tr bgcolor="#f2f2f2" style="background:#f2f2f2;">
								<td height="30"
									style="font-size:12px;">
								  <img src="<?php echo base_url();?>assets/airline_logo/<?php echo $MarketingAirline_Code[$j];?>@2x.png" width="100" height="" alt="<?php echo $MarketingAirline_Name[$j];?>" />
								</td>
								<td height="30"
									style="font-size:12px;">
									<?php echo $MarketingAirline_Code[$j].' '.$FlightNumber[$j]; ?>
								</td>
								<td height="30"
									style="font-size:12px;">
									<?php echo $DDate;?> <?php echo date('h:i A',strtotime($DTime)); ?>

								</td>
								<td height="30"
									style="font-size:12px;">
								  <?php echo $ADate;?>  <?php echo date('h:i A',strtotime($ATime)); ?>
								</td>
								<td height="30"
									style="font-size:12px;">
								 <?php echo $Departure_CityName.'&nbsp;('.$Departure_LocationCode[$j].')'; ?>
								</td>
								<td height="30"
									style="font-size:12px;">
								<?php echo $Arrival_CityName.'&nbsp;('.$Arrival_LocationCode[$j].')'; ?>
								</td>
							</tr>
                            <?php } ?>
							 
                                                                                       
                                                                                        </tbody>
                                                                                    </table>
                                                                                </td>
                                                                            </tr>
                                                                            </tbody>
                                                                        </table>
																		<table width="100%" border="0" cellpadding="0" cellspacing="0">
                                                                            <tbody>
                                                                            <tr>
                                                                                <td bgcolor="#1f4573" style="text-align:center; padding:10px 0px;">
                                                                                    <span style="font-size:12px; font-weight:bold; color:#fff;">Passenger detail</span>
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>
                                                                                    <table width="100%" border="0" cellpadding="0" cellspacing="0" style="border:1px solid #ccc; text-align:center;">
                                                                                        <tbody>
                                                                                        <tr>
                                                                                            <td height="30" width="140" style="font-size:12px; font-weight:bold;">
                                                                                                Name
                                                                                            </td>
                                                                                            <td height="30" width="170" style="font-size:12px; font-weight:bold;">
                                                                                                Type
                                                                                            </td>
                                                                                            <td height="30" width="170" style="font-size:12px; font-weight:bold;">
                                                                                                Ticket Number
                                                                                            </td>
                                                                                            <td height="30" style="font-size:12px; font-weight:bold;">
                                                                                               Booked Date
                                                                                            </td>
                                                                                           
                                                                                        </tr>
																			<tr bgcolor="#f2f2f2" style="background:#f2f2f2;">
																			 <?php for($k=0;$k <count($passenger_info);$k++)  {?>
                                                                                            <td height="30" style="font-size:12px;">
                                                                                               <?php echo $passenger_info[$k]->title.' '.$passenger_info[$k]->first_name.' '.$passenger_info[$k]->last_name; ?>
                                                                                            </td>
                                                                                            <td height="30" style="font-size:12px;">
                                                                                               <?php echo $passenger_info[$k]->passenger_type; ?>
                                                                                            </td>
                                                                                            <td height="30" style="font-size:12px;">
                                                                                           <?php echo $passenger_info[$k]->ticket_number.' '.$passenger_info[$k]->ticket_status;?>
                                                                                            </td>
                                                                                            <td height="30" style="font-size:12px;">
                                                                                              <?php echo $booking_info_r->Booking_Date;?>
                                                                                            </td>
                                                                                        </tr>                                                         
                          
																					<?php } ?>
                                                                                       
                                                                                      
                                                                                        </tbody>
                                                                                    </table>
                                                                                </td>
                                                                            </tr>
                                                                            </tbody>
                                                                        </table>
                         
                        </td>
                      </tr>
                      <tr>
                        <td colspan="10" ><div class="spacer"></div></td>
                      </tr>
                      
                      <tr>
                        <td><div class="spacer"></div></td>
                      </tr>
                      <?php } ?>
					  
                      <tr>
                        <td><div class="spacer"></div></td>
                      </tr>
                     
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="height:15px;"></td>
                                                                </tr>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <table width="100%" border="0" cellpadding="0" cellspacing="0">
                                                    <tbody>
                                                    <tr>
                                                        <td>
                                                            <table width="100%" border="0" cellpadding="0" cellspacing="0">
                                                                <tbody>
                                                                <tr>
                                                                    <td align="left">
                                                                        <table width="100%" border="0" cellpadding="0" cellspacing="0" style="border:1px solid #ccc; margin-bottom:10px;">
                                                                            <tbody>
                                                                            <tr>
                                                                                <td>
                                                                                    <table width="100%" border="0" cellpadding="0" cellspacing="0">
                                                                                        <tbody>
                                                                                        <tr>
                                                                                            <td>
                                                                                                <table width="100%" border="0" cellpadding="0" cellspacing="0" bgcolor="#1f4573" style="background:#1f4573;">
                                                                                                    <tbody>
                                                                                                    <tr>
                                                                                                        <td bgcolor="#1f4573" style="text-align:left; padding:10px;">
                                                                                                            <span style="font-size:12px; font-weight:bold; color:#fff;">Transaction Details</span>
                                                                                                        </td>
                                                                                                    </tr>
                                                                                                    </tbody>
                                                                                                </table>
                                                                                            </td>
                                                                                        </tr>
                                                                                        </tbody>
                                                                                    </table>
                                                                                </td>
                                                                            </tr>
                                                                            
                                                                            <tr>
                                                                                <td width="100%">
                                                                                    <table width="100%" border="0" cellpadding="0" cellspacing="0">
                                                                                        <tbody>
																						<tr>
                        <td valign="top">
                          <table width="98%" border="0" cellpadding="2" cellspacing="0">
                            <tr bgcolor="#f5f9fc">
                              <td width="37%" align="left" height="22"><div class="hoteltext" align="left"><strong>Transaction </strong></div></td>
                              <td width="63%"><div class="hoteltext" align="left"><strong>Amount(<?php echo $booking_info->CurrencyCode;?>)</strong></div></td>
                            </tr>
                            <tr>
                              <td><div class="notice" align="left">Basic Air Fare</div></td>
                              <td><div class="normal" align="left">
                                <?php
                                echo $booking_info->BaseFare;
                                ?>
                              </div></td>
                            </tr>
                            <tr>
                              <td><div class="notice" align="left">Airline Taxes &amp; Surcharges </div></td>
                              <td><div class="normal" align="left">
                                <?php
                                echo $booking_info->Tax_Amount + $booking_info->Admin_Markup + $booking_info->Agent_Markup + $booking_info->Payment_Charge;
                                ?>
                              </div></td>
                            </tr>
                            <tr>
                              <td align="left"><div class="notice" align="left">Total Amount</div></td>
                              <td>
                                <div class="normal" align="left">
                                  <?php echo $booking_info->TotalFare; ?>
                                </div>
                              </td>
                            </tr>
                          </table>
                        </td>
                      </tr>
                                                                                        <tr>
                                                                                            <td>
                                <span class="pnrdetailss">*TSA (Transportation Security Administration) requires passengers to provide airlines with their date of birth and gender. Failure to do so, or providing the incorrect data may result in additional screening, increased check-in time, denial of boarding and/or booking cancellation. To comply with TSA Secure Flight requirements, Airliners requires all passengers date of birth and gender AT TIME OF BOOKING. For existing booking without secure flight data, date of birth and gender are required no later than 72 hours prior to departure.<br/>
                                *Please Confirm the Luggage allowance and fees/charges for this file Directly with the Carriers involved.<br/>
                                *Please Ensure Passenger’s Names Matches Exactly The Names On The Travel Documents And check Origin-Destination-Dates-Times-Stop Over's<br/>
                                *Carriage and other services provided by the carrier are subject to Conditions of carriage, which are hereby incorporated by reference
                                These conditions may be obtained from the issuing carrier.<br/>
                                Passengers on a journey involving an ultimate destination or a stop in a country other than the country of departure are advised that international treaties known as the montreal convention, or its predecessor, the warsaw convention, including its amendments the warsaw convention system may apply to the entire journey, including any portion thereof within a country. For such passengers, the applicable treaty, including special contracts of carriage embodied in any applicable tariffs governs and may limit the liability of the carrier. Check with your carrier for more information.</span>
                              </td>
                                                                                            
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
                                                        </td>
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
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>
<script src='<?php echo base_url(); ?>assets/js/jquery.min.js'></script>
<script src='<?php echo base_url(); ?>assets/js/bootstrap.min.js'></script>
<script src='<?php echo base_url(); ?>assets/js/main.js'></script>

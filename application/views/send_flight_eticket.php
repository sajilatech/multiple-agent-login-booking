<!--   Top destination content  -->
<div class="flightsContainer">
  <div class="container">
    <div class="row">
      <div class="busesCntr">
        <div class="container">
          <div class="row">
            <div class="col-md-12 bookedDetails">
              <table width="100%" border="0" align="center" cellpadding="0" cellspacing="0">
                <div style="clear:both;"></div>
                <tr>
                  <td width="979">
                    <table width="100%" align="center" border="0" cellpadding="0" cellspacing="0"  style="border:1px solid #CCCCCC;">
                      <tr>
                        <td><div class="spacer"></div></td>
                      </tr>
                      <tr>
                        <td><div align="center" class="farebreakup" style="font-size: 17px;"><b>E-ticket</b></div></td>
                      </tr>
                      <tr>
                        <td><div class="spacer"></div></td>
                      </tr>
                      <tr>
                        <td class="inputtext"><p style="margin-left:10px;">Dear <b><?php echo $passenger_info[0]->title.' '.$passenger_info[0]->first_name.' '.$passenger_info[0]->last_name; ?></b>,
                          <div class="spacer"></div>
                          Your booking for Flight is <b><?php echo $booking_info->BookingStatus ; ?></b>. Your MazayaTrips Reference Number is <b><?php echo $booking_info->AirlinersRefNo; ?></b> Please use this reference number for all future communications with your booking agent. If you require any further assistance, please contact your booking agent.
                        </p></td>
                      </tr>
                      <tr>
                        <td><div class="spacer"></div></td>
                      </tr>
                      <tr>
                        <td height="40"><div style="width:44%;float:left; margin-left:15px;" class="bl_13b">Onward Flight</div>
                          <div style="width:44%;float:left;" class="bl_13b"> <span class="notice">PNR:&nbsp;</span><strong class="pnrr"><?php echo $booking_info->BookingRefId; ?></strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="notice">Booking Status:&nbsp;</span><strong class="pnrr"><?php echo $booking_info->BookingStatus; ?></strong></div></td>
                        </tr>
                        <tr>
                          <td colspan="10" valign="top"><table border="1" width="98%" style="border:1px solid #B2B2B2;margin-left: 10px; border-collapse:collapse;" cellpadding="2" cellspacing="0">
                            <tr>
                              <td colspan="5" class="notice">Passenger Details</td>
                            </tr>
                            <tr>
                              <td width="32%" align="center" class="hoteltext"><b>Name</b></td>
                              <td width="15%" align="center" class="hoteltext"><b>Type</b></td>
                              <td width="33%" align="center" class="hoteltext"><b>Ticket Number</b></td>
                              <td width="20%" align="center" class="hoteltext"><b>Booked Date</b></td>
                            </tr>
                            <?php 
                            for($k=0;$k <count($passenger_info);$k++)  {?>
                              <tr>
                                <td align="center"class="normal"><?php echo $passenger_info[$k]->title.' '.$passenger_info[$k]->first_name.' '.$passenger_info[$k]->last_name; ?></td>
                                <td align="center" class="normal"><?php echo $passenger_info[$k]->passenger_type; ?></td>
                                <td align="center" class="normal"><?php echo $passenger_info[$k]->ticket_number;?></td>
                                <td align="center" class="normal"><?php echo $booking_info->Booking_Date;?></td>
                              </tr>
                            <?php } ?>
                          </table></td>
                        </tr>
                        <tr>
                          <td><div class="spacer"></div></td>
                        </tr>
                        <tr>
                          <td colspan="10" valign="top"><table style="border:1px solid #B2B2B2;margin-left:10px; border-collapse:collapse;" width="98%" cellpadding="3" cellspacing="0" border="1">
                            <tr>
                              <td align="center"><strong class="hoteltext">Airline</strong></td>
                              <td align="center"><strong class="hoteltext">Flight No</strong></td>
                              <td colspan="2" align="center"><strong class="hoteltext">Departure Date &amp; Time</strong></td>
                              <td colspan="2" align="center"><strong class="hoteltext">Arrival Date &amp; Time</strong></td>
                              <td align="center"><strong class="hoteltext">From</strong></td>
                              <td align="center"><strong class="hoteltext">To</strong></td>
                            </tr>
                            <?php         
                            $Departure_LocationCode = explode(',',$booking_info->Departure_LocationCode);
                            $Arrival_LocationCode = explode(',',$booking_info->Arrival_LocationCode);
                            $MarketingAirline_Code = explode(',',$booking_info->OperatingAirline_Code);
                            $MarketingAirline_Name = explode(',',$booking_info->OperatingAirline_FlightNumber);
                            $FlightNumber = explode(',',$booking_info->FlightNumber);
                            $DepartureDateTime = explode(',',$booking_info->DepartureDateTime);       
                            $ArrivalDateTime = explode(',',$booking_info->ArrivalDateTime);
                            ?>
                            <?php for($j=0;$j < count($Departure_LocationCode);$j++) { 
                              $Ddatetime = preg_replace("/[T]/", " ", $DepartureDateTime[$j]);
                              list($DDate, $DTime) = explode(" ", $Ddatetime);
                              $Adatetime = preg_replace("/[T]/", " ", $ArrivalDateTime[$j]);
                              list($ADate, $ATime) = explode(" ", $Adatetime);
                              $Departure_CityName =  $this->Flights_Model->get_airport_cityname($Departure_LocationCode[$j]);
                              $Arrival_CityName =  $this->Flights_Model->get_airport_cityname($Arrival_LocationCode[$j]);
                              ?>
                              <tr>
                                <td align="center"><img src="<?php echo base_url();?>public/airline_logo/<?php echo $MarketingAirline_Code[$j];?>@2x.png" width="100" height="" alt="<?php echo $MarketingAirline_Name[$j];?>" /></td>
                                <td width="15%"  class="normal" align="center"><?php echo $MarketingAirline_Code[$j].' '.$FlightNumber[$j]; ?></td>
                                <td width="15%" class="normal" align="center"><?php echo $DDate;?></td>
                                <td width="10%" class="normal" align="center"><?php echo date('h:i A',strtotime($DTime)); ?></td>
                                <td width="15%" class="normal" align="center"><?php echo $ADate;?></td>
                                <td width="10%" class="normal" align="center"><?php echo date('h:i A',strtotime($ATime)); ?></td>
                                <td width="15%" class="normal" align="center"><?php echo $Departure_CityName.'&nbsp;('.$Departure_LocationCode[$j].')'; ?></td>
                                <td width="15%" class="normal" align="center"><?php echo $Arrival_CityName.'&nbsp;('.$Arrival_LocationCode[$j].')'; ?></td>
                              </tr>
                            <?php } ?>
                          </table>
                        </td>
                      </tr>
                      <tr>
                        <td><div class="spacer"></div></td>
                      </tr>
                      <?php 
                      if($booking_info_r != '') {?>
                        <tr>
                          <td height="40"><div style="width:44%;float:left; margin-left:15px;" class="bl_13b">Return Flight</div>
                            <div style="width:44%;float:left;" class="bl_13b"> <span class="notice">PNR:&nbsp;</span><strong class="pnr"><?php echo $booking_info_r->BookingRefId; ?></strong></div></td>
                          </tr>
                          <tr>
                            <td colspan="10" valign="top"><table style="border:1px solid #B2B2B2;margin-left:10px; border-collapse:collapse;" width="98%" cellpadding="3" cellspacing="0" border="1">
                              <tr>
                                <td colspan="5" class="departing">Passenger Details</td>
                              </tr>
                              <tr>
                                <td  width="32%"><div align="center" class="hoteltext"><b>Name</b> </div></td>
                                <td  width="30%"><div align="center" class="hoteltext"><b>Type</b> </div></td>
                                <td  width="38%"><div align="center" class="hoteltext"><b>Ticket Number</b> </div></td>
                                <td width="20%" align="center" class="hoteltext"><b>Book Date</b></td>
                              </tr>
                              <?php 
                              for($k=0;$k <count($passenger_info);$k++)  {?>
                                <tr>
                                  <td align="center"class="normal"><?php echo $passenger_info[$k]->first_name.' '.$passenger_info[$k]->last_name; ?></td>
                                  <td align="center" class="normal"><?php echo $passenger_info[$k]->passenger_type; ?></td>
                                  <td align="center" class="normal"><?php echo $passenger_info[$k]->ticket_number;?></td>
                                  <td align="center" class="normal"><?php echo $booking_info_r->Booking_Date;?></td>
                                </tr>
                              <?php } ?>
                            </table></td>
                          </tr>
                          <tr>
                            <td colspan="10" ><div class="spacer"></div></td>
                          </tr>
                          <tr>
                            <td><table style="border:1px solid #B2B2B2;margin-left:10px; border-collapse:collapse;" width="98%" cellpadding="3" cellspacing="0" border="1">
                              <tr>
                                <td align="center"><strong class="hoteltext">Airline</strong></td>
                                <td align="center" class="hoteltext"><strong>Flight No</strong></td>
                                <td colspan="2" align="center" class="hoteltext"><strong>Departure Date &amp; Time</strong></td>
                                <td colspan="2" align="center" class="hoteltext"><strong>Arrival Date &amp; Time</strong></td>
                                <td align="center" class="hoteltext"><strong>From</strong></td>
                                <td align="center" class="hoteltext"><strong>To</strong></td>
                              </tr>
                              <?php         
                              $Departure_LocationCode = explode(',',$booking_info_r->Departure_LocationCode);
                              $Arrival_LocationCode = explode(',',$booking_info_r->Arrival_LocationCode);
                              $MarketingAirline_Code = explode(',',$booking_info_r->OperatingAirline_Code);
                              $MarketingAirline_Name = explode(',',$booking_info_r->OperatingAirline_FlightNumber);
                              $FlightNumber = explode(',',$booking_info_r->FlightNumber);
                              $DepartureDateTime = explode(',',$booking_info_r->DepartureDateTime);       
                              $ArrivalDateTime = explode(',',$booking_info_r->ArrivalDateTime);
                              ?>
                              <?php for($j=0;$j < count($Departure_LocationCode);$j++) { 
                                $Ddatetime = preg_replace("/[T]/", " ", $DepartureDateTime[$j]);
                                list($DDate, $DTime) = explode(" ", $Ddatetime);
                                $Adatetime = preg_replace("/[T]/", " ", $ArrivalDateTime[$j]);
                                list($ADate, $ATime) = explode(" ", $Adatetime);
                                $Departure_CityName =  $this->Flights_Model->get_airport_cityname($Departure_LocationCode[$j]);
                                $Arrival_CityName =  $this->Flights_Model->get_airport_cityname($Arrival_LocationCode[$j]);
                                ?>
                                <tr>
                                  <td align="center"><img src="<?php echo base_url();?>public/airline_logo/<?php echo $MarketingAirline_Code[$j];?>@2x.png" width="100" height="" alt="<?php echo $MarketingAirline_Name[$j];?>" /></td>
                                  <td width="15%"  class="normal" align="center"><?php echo $MarketingAirline_Code[$j].' '.$FlightNumber[$j]; ?></td>
                                  <td width="15%" class="normal" align="center"><?php echo $DDate;?></td>
                                  <td width="10%" class="normal" align="center"><?php echo date('H:i A',strtotime($DTime)); ?></td>
                                  <td width="15%" class="normal" align="center"><?php echo $ADate;?></td>
                                  <td width="10%" class="normal" align="center"><?php echo date('H:i A',strtotime($ATime)); ?></td>
                                  <td width="15%" class="normal" align="center"><?php echo $Departure_CityName.'&nbsp;('.$Departure_LocationCode[$j].')'; ?></td>
                                  <td width="15%" class="normal" align="center"><?php echo $Arrival_CityName.'&nbsp;('.$Arrival_LocationCode[$j].')'; ?></td>
                                </tr>
                              <?php } ?>
                            </table></td>
                          </tr>
                          <tr>
                            <td><div class="spacer"></div></td>
                          </tr>
                        <?php } ?>
                        <tr>
                          <td valign="top"><table  style="margin-left: 10px;" width="98%" border="0" cellpadding="2" cellspacing="0">
                            <tr bgcolor="#f5f9fc">
                              <td width="37%" align="left" height="22"><div class="hoteltext" align="left"><strong>Transaction </strong></div></td>
                              <td width="63%"><div class="hoteltext" align="left"><strong>Amount(<?php echo $booking_info->CurrencyCode;?>)</strong></div></td>
                            </tr>
                            <tr>
                              <td><div class="notice" align="left">Basic Air Fare </div></td>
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
                              <td><div class="normal" align="left">
                                <?php         
          //echo $booking_info->TotalFare + $booking_info->Admin_Markup + $booking_info->Agent_Markup + $booking_info->Payment_Charge;
                                echo $booking_info->TotalFare;        
                                ?>
                              </div></td>
                            </tr>
                          </table></td>
                        </tr>
                        <tr>
                          <td><div class="spacer"></div></td>
                        </tr>
                        <tr>
                          <td valign="top"><table style="margin-left: 10px;" width="98%" border="0" cellpadding="0" cellspacing="0">
                            <tr>
                              <td>Cancellation Charges  : &nbsp;&nbsp;&nbsp;&nbsp;<?php echo $booking_info->apicancellationamount.' + '.$booking_info->admincancellationamount; ?>   </td>
                            </tr>
                            <tr>
                              <td><span class="pnrdetailss">*&nbsp;TSA (Transportation Security Administration) requires passengers to provide airlines with their date of birth and gender. Failure to do so, or providing the incorrect data may result in additional screening, increased check-in time, denial of boarding and/or booking cancellation. To comply with TSA Secure Flight requirements, Airliners requires all passengers date of birth and gender AT TIME OF BOOKING. For existing booking without secure flight data, date of birth and gender are required no later than 72 hours prior to departure.<br/>
                                *Please Confirm the Luggage allowance and fees/charges for this file Directly with the Carriers involved.<br/>
                                *Please Ensure Passenger’s Names Matches Exactly The Names On The Travel Documents And check Origin-Destination-Dates-Times-Stop Over's<br/>
                                *Carriage and other services provided by the carrier are subject to Conditions of carriage, which are hereby incorporated by reference
                                These conditions may be obtained from the issuing carrier.<br/>
                              Passengers on a journey involving an ultimate destination or a stop in a country other than the country of departure are advised that international treaties known as the montreal convention, or its predecessor, the warsaw convention, including its amendments the warsaw convention system may apply to the entire journey, including any portion thereof within a country. For such passengers, the applicable treaty, including special contracts of carriage embodied in any applicable tariffs governs and may limit the liability of the carrier. Check with your carrier for more information.</span><br>
                            </td>
                          </tr>
                        </table></td>
                      </tr>
                      <tr>
                        <td><div class="spacer"></div></td>
                      </tr>
                      <tr>
                        <td colspan="10" align="center"><a href="javascript:void();" onclick="window.print();return false;" class="farebreakup"> Print Ticket</a> | <a href="<?php echo site_url();?>/home" class="farebreakup">Back To Home</a></td>
                      </tr>
                      <tr>
                        <td><div class="spacer"></div></td>
                      </tr>
                    </table></td>
                  </tr>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
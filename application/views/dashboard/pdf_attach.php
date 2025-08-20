<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Itinerary</title>
</head>

<body style="margin:0; padding:0; font-family:Arial, Helvetica, sans-serif; color:#333333; font-family:12px;">
<table width="750" border="0" cellpadding="0" cellspacing="0">
    <?php
	   $id=$this->uri->segment("3");
	   $pnr=$this->uri->segment("4");
	?> 
  <tr>
    <td style="border-bottom:1px solid #333333; padding-bottom:4px;"><p style="font-size: 17px; font-weight:bold;color: #333333;padding:0;margin:0;"><img src="<?php echo base_url("/uploads/logo/arrow.jpg"); ?>" alt="" valign="text-top" style="vertical-align:text-bottom;" />  <span style="font-size:12px; margin-left:10px;">TRIP TO </span> <span><?=$booking_info->Origin.' - '.$booking_info->Destination?></span></p></td>
  </tr>
  <tr>
    <td valign="top" height="5"></td>
  </tr>
  <tr>
    <td valign="top"><span style="font-size: 12px; padding:0; margin:0; margin-top:5px;margin-bottom:5px; padding-left: 0; text-align: left;">PREPARED FOR</span><br><span style="font-weight:bold; font-size:17px; padding:0; margin:0; margin-bottom:5px; padding-left: 0; text-align: left;"><?php echo $passenger_info[0]->last_name.'/'.$passenger_info[0]->first_name.' '.$passenger_info[0]->title; ?></span>
        
    </td>
    
  </tr>
  <tr>
    <td valign="top" height="10"></td>
  </tr>
  <tr>
    <td valign="top" style="border-bottom:1px solid #333333; padding-bottom:4px;"><table width="100%" border="0" cellspacing="0" cellpadding="0">
	
      <tr>
        <td><p style="font-size: 12px; padding:0; margin:0; margin-top:0;margin-bottom:4px;">RESERVATION CODE</p></td>
        <td valign="middle" width="10">:</td>
        <td><p style="font-size: 12px; padding:0; margin:0; margin-left:5px;"><?php echo $id;?></p></td>
      </tr>
      <tr>
        <td><p style="font-size: 12px; padding:0; margin:0; margin-top:0;margin-bottom:5px;">AIRLINE RESERVATION CODE </p></td>
        <td valign="middle" width="10">:</td>
        <td><p style="font-size: 12px; padding:0; margin:0; margin-left:5px;"><?php echo $booking_info->AirlineRefId;?></p></td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td valign="top" height="10"></td>
  </tr>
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
    <td valign="top"><p style="margin:0;padding:0;">
	 <img src="<?php echo base_url();?>assets/airline_logo/<?php echo $MarketingAirline_Code[$j];?>@2x.png" width="100" height="" alt="<?php echo $MarketingAirline_Name[$j];?>" />									
	<span style="font-size:16px;">DEPARTURE: </span><span style="font-size:15px; font-weight:bold;"><?php echo $Departure_CityName.'&nbsp;('.$Departure_LocationCode[$j].')'; ?> </span><span style="color:#888888; font-size:12px;">Please verify flight times prior to departure</span></p></td>
  </tr>
  <tr>
    <td valign="top" height="10"></td>
  </tr>
  <tr>
    <td valign="top"><table width="100%" border="0" cellspacing="1" cellpadding="0" style="font-size:11px;" bgcolor="#e7e7e9">
      <tr>
        <td width="20%" rowspan="2" valign="top" bgcolor="#e7e7e9"><table width="100%" border="0" cellspacing="0" cellpadding="5" style="font-size:13px;">
          <tr>
            <td style="font-size:14px;"><?php echo $Airline_name;?><br />
              <strong><?php echo $FlightNumber[$j];?></strong></td>
            </tr>
          <tr>
            <td style="font-size:10px;">Duration:<br />
              <span style="font-size:9px;"><?=sprintf("%02dh %02dm", floor($Total_Duration[$j]/60), $Total_Duration[$j]%60);?></span></td>
            </tr>
          <tr>
            <td style="font-size:10px;">Class:<br />
              <span style="font-size:9px;"><?php echo $class_new;?></span></td>
            </tr>
          <tr>
            <td style="font-size:10px;">Status:<br />
              <span style="font-size:9px;">Confirmed</span></td>
            </tr>
          </table></td>
        <td colspan="2" bgcolor="#FFFFFF" width="60%" height="20"><table width="100%" border="0" cellspacing="0" cellpadding="10">
          <tr>
            <td><span style="font-size:15px"><?php echo $Departure_LocationCode[$j];?></span></td>
            <td><span style="font-size: 15px; font-weight:bold;color: #333333;padding:0;margin:0;"><img src="<?php echo base_url("/uploads/logo/arrow.jpg"); ?>" alt="" /></span></td>
            <td><span style="font-size:15px"><?php echo $Arrival_LocationCode[$j];?></span></td>
          </tr>
        </table></td>
        <td rowspan="2" valign="top" bgcolor="#FFFFFF" width="20%"><table width="100%" border="0" cellspacing="0" cellpadding="5">
          <tr>
            <td valign="top" bgcolor="#FFFFFF"><table width="100%" border="0" cellspacing="0" cellpadding="7">
              <tr>
                <td valign="top">Aircraft:<br />
                  <span style="font-size:10px;"><?php echo $AirEquipType[$j];?></span>
                </td>
              </tr>

              <tr>
                <td valign="top">Meals:<br />
                  <span style="font-size:10px;"><?php echo $meals[$j];?></span></td>
              </tr>
            </table></td>
          </tr>
        </table></td>
      </tr>
      <tr>
        <td valign="top" bgcolor="#FFFFFF"><table width="100%" border="0" cellspacing="0" cellpadding="10">
          <tr>
            <td>Departing At:<br />
              <span style="font-size:10px;"><?php echo $DDate;?> <?php echo date('h:i A',strtotime($DTime)); ?></span></td>
          </tr>
          
        </table>          <p>&nbsp;</p></td>
        <td valign="top" bgcolor="#FFFFFF"><table width="100%" border="0" cellspacing="0" cellpadding="10">
          <tr>
            <td>Arriving At:<br />
              <span style="font-size:10px;"><?php echo $ADate;?>  <?php echo date('h:i A',strtotime($ATime)); ?>
                </span></td>
          </tr>
         
        </table></td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td valign="top">&nbsp;</td>
  </tr>
  <?php } ?>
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
							<tr>
    <td valign="top"><p style="margin:0;padding:0;">
	
												<img src="<?php echo base_url();?>assets/airline_logo/<?php echo $MarketingAirline_Code[$j];?>@2x.png" width="100" height="" alt="<?php echo $MarketingAirline_Name[$j];?>" />
										
	<span style="font-size:16px;">DEPARTURE: </span><span style="font-size:15px; font-weight:bold;"><?php echo $Departure_CityName.'&nbsp;('.$Departure_LocationCode[$j].')'; ?> </span><span style="color:#888888; font-size:12px;">Please verify flight times prior to departure</span></p></td>
  </tr>
  <tr>
    <td valign="top" height="10"></td>
  </tr>
  <tr>
    <td valign="top"><table width="100%" border="0" cellspacing="1" cellpadding="0" style="font-size:11px;" bgcolor="#e7e7e9">
      <tr>
        <td width="20%" rowspan="2" valign="top" bgcolor="#e7e7e9"><table width="100%" border="0" cellspacing="0" cellpadding="5" style="font-size:13px;">
          <tr>
            <td style="font-size:14px;"><?php echo $Airline_name;?><br />
              <strong><?php echo $FlightNumber[$j];?></strong></td>
            </tr>
          <tr>
            <td style="font-size:10px;">Duration:<br />
              <span style="font-size:9px;"><?=sprintf("%02dh %02dm", floor($Total_Duration[$j]/60), $Total_Duration[$j]%60);?></span></td>
            </tr>
          <tr>
            <td style="font-size:10px;">Class:<br />
              <span style="font-size:9px;"><?php echo $class_new;?></span></td>
            </tr>
          <tr>
            <td style="font-size:10px;">Status:<br />
              <span style="font-size:9px;">Confirmed</span></td>
            </tr>
          </table></td>
        <td colspan="2" bgcolor="#FFFFFF" width="60%" height="20"><table width="100%" border="0" cellspacing="0" cellpadding="10">
          <tr>
            <td><span style="font-size:15px"><?php echo $Departure_LocationCode[$j];?></span></td>
            <td><span style="font-size: 15px; font-weight:bold;color: #333333;padding:0;margin:0;"><img src="<?php echo base_url("/uploads/logo/arrow.jpg"); ?>" alt="" /></span></td>
            <td><span style="font-size:15px"><?php echo $Arrival_LocationCode[$j];?></span></td>
          </tr>
        </table></td>
        <td rowspan="2" valign="top" bgcolor="#FFFFFF" width="20%"><table width="100%" border="0" cellspacing="0" cellpadding="5">
          <tr>
            <td valign="top" bgcolor="#FFFFFF"><table width="100%" border="0" cellspacing="0" cellpadding="7">
              <tr>
                <td valign="top">Aircraft:<br />
                  <span style="font-size:10px;"><?php echo $AirEquipType[$j];?></span>
                </td>
              </tr>

              <tr>
                <td valign="top">Meals:<br />
                  <span style="font-size:10px;"><?php echo $meals[$j];?></span></td>
              </tr>
            </table></td>
          </tr>
        </table></td>
      </tr>
      <tr>
        <td valign="top" bgcolor="#FFFFFF"><table width="100%" border="0" cellspacing="0" cellpadding="10">
          <tr>
            <td>Departing At:<br />
              <span style="font-size:10px;"><?php echo $DDate;?> <?php echo date('h:i A',strtotime($DTime)); ?></span></td>
          </tr>
          
        </table>          <p>&nbsp;</p></td>
        <td valign="top" bgcolor="#FFFFFF"><table width="100%" border="0" cellspacing="0" cellpadding="10">
          <tr>
            <td>Arriving At:<br />
              <span style="font-size:10px;"><?php echo $ADate;?>  <?php echo date('h:i A',strtotime($ATime)); ?>
                </span></td>
          </tr>
         
        </table></td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td valign="top">&nbsp;</td>
  </tr>
  <?php } } ?>
  <tr>
    <td valign="top"><table width="100%" border="0" cellspacing="1" cellpadding="4" style="font-size:11px;" bgcolor="#e7e7e9">
      <tr>
            <td bgcolor="#e7e7e9"><span style="font-family:Arial;font-size: 10px; padding-left: 10px; padding-right: 10px;">Passenger Name:</span></td>            
            <td bgcolor="#e7e7e9" style="font-size: 10px; padding-left: 10px; padding-right: 10px;">Ticket Number:</td>
            <!--<td bgcolor="#e7e7e9">eTicket Receipt(s):</td>-->
        </tr>
		<?php for($k=0;$k <count($passenger_info);$k++)  {?>
      <tr>
        <td bgcolor="#FFFFFF" style="font-size: 10px; padding-left: 10px; padding-right: 10px;" height="20"><?php echo $passenger_info[$k]->title.' '.$passenger_info[$k]->first_name.' '.$passenger_info[$k]->last_name?></td>
        <td bgcolor="#FFFFFF" style="font-size: 10px; padding-left: 10px; padding-right: 10px;"><?php echo $passenger_info[$k]->ticket_number;?></td>
<!--<td bgcolor="#FFFFFF">176 36 9 5529 318</td>-->
      </tr>
	<?php } ?>
    </table></td>
  </tr>
  <tr>
    <td valign="top" style=" border-bottom: 3px double #333333; padding-top:0;"></td>
  </tr>
  <tr>
    <td height="50" valign="top" bgcolor="#efefef">&nbsp;</td>
  </tr>
</table>
</body>
</html>

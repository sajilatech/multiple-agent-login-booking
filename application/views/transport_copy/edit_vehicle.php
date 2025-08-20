
<main class="col-10 ">

          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start">Edit Vehicle</h2>
                  <div class="float-end"><a class="btns back-btn" href="<?php echo site_url('transport');?>"><i class="lni lni-arrow-left"></i>Back</a></div>
       
              </div>
              <?php 
					  if($this->session->flashdata('success_msg')){?>
					    <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  }
              
               if($this->session->flashdata('error_msg')){?>
                 <div style="color:red"><?php echo $this->session->flashdata('error_msg');?></div><?php  }
                  ?>

                  <?php $description_arr=json_decode($row->vehicle_description,true);
                        $name_arr=json_decode($row->vehicle_name,true);
                        
                         $specification_arr=json_decode($row->vehicle_specifications_json,true);
                        $guideline_arr=json_decode($row->vehicle_guideline_json,true);
                         $cancelpolicy_arr=json_decode($row->vehicle_cancellations_json,true);
                        $bookingpolicy_arr=json_decode($row->vehicle_bookingpolicy_json,true);
                        
                        $cancelpolicy_arr=$cancelpolicy_arr[0];
                        $bookingpolicy_arr=$bookingpolicy_arr[0];
                        $guideline_arr=$guideline_arr[0];
                        $specification_arr=$specification_arr[0];
                        
                    
                        
                        
                        
                        
                  
                  ?>
              <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url("transport/update");?>" class="form-horizontal">
                        <div class="page-content">
                            <div class="form-box">
                              <div class="row">
                                <div class="col-6">
                                <div class="mb-3">
                        <label for="title1" class="form-label"> Name </label>
                        <div class="row">
                            <div class="col">
                                <input type="text" name="vehicle_name_eng" id="vehicle_name_eng" class="form-control" placeholder="English"value="<?=set_value('vehicle_name_eng')? set_value('vehicle_name_eng'):$name_arr['english']?>" >
                                <?php echo form_error('vehicle_name_eng', '<div class="error">', '</div>'); ?>
                            </div>
                            <div class="col">
                                <input type="vehicle_name_arab" name="vehicle_name_arab" id="title_arab" class="form-control" placeholder="Arabic" value="<?=set_value('vehicle_name_arab')? set_value('vehicle_name_arab'):$name_arr['arabic']?>"  >
                               
                            </div>
                        </div>
                       
							        <?php echo form_error('vehicle_name_arab', '<div class="error">', '</div>'); ?>
                    </div>
                    <div class="mb-3">
                                    <label for="price" class="form-label">Transport Type</label>
                                    <select name="vehicle_transport_type" id="vehicle_transport_type" class="selectbox" data-validation="required" style="width: 200px;">
                                    <?php 
                                                foreach($transport_type as $mod){?>
                                                <option value="<?=$mod->transport_type_id?>" <?php if($row->vehicle_transport_type==$mod->transport_type_id){echo "selected";}?>><?=$mod->transport_type_name?></option>
                                            <?php  }?>
                                      </select>
                                    <?php echo form_error('vehicle_transport_type', '<div class="error">', '</div>'); ?>
                                </div>
                    <div class="mb-3">  
							  <label for="select" class="form-label">Vehicle Type</label>
							 <select name="category" class="selectbox" data-validation="required"  onChange="selection(this.value,'<?=site_url('transport/selection')?>','divsub_category','subCategory');"  >
            						<option value="">Select Type</option>
            						<?php foreach($category as $raw){?>
            						<option value="<?=$raw->tv_category_id;?>" <?php if($selectedCategory==$raw->tv_category_id){echo "selected";}?>>
            						<?=$raw->tv_category_name?></option>
            					    <?php } ?>
            						</select>    
							  
						</div>

            <div class="mb-3">
							  <label for="select" class="form-label">Vehicle Category</label>
                              <div id="divsub_category">
							 <select name="subcategory" class="selectbox" data-validation="required" >
            						<option value="">Select  Category</option>
            						<?php foreach($sub_category as $raw){?>
            						<option value="<?php echo $raw->tv_category_id;?>" <?php if($selectedSubcategory==$raw->tv_category_id){echo "selected";}?>>
            						<?=$raw->tv_category_name?></option>
            					    <?php } ?>
            						</select>   
                                    </div> 
							  
						</div>

                        <div class="mb-3">
                    <label for="select" class="form-label">Vehicle Modal</label>
                    <div id="divsub_sub_category">
                          <select name="sub_subcategory" class="selectbox" data-validation="required" >
                              <option value="">Select Modal</option>
                               <!-- ----Sub sub category----- -->
                              
            						<?php foreach($sub_sub_category as $raw){?>
            							<option value="<?php echo $raw->tv_category_id;?>" <?php if($selectedSubSubCategory==$raw->tv_category_id){echo "selected";}?>>
            						<?php echo $raw->tv_category_name;?></option>
            					    <?php } ?>
                            </select>    
                                    </div>
                </div>
                <div class="mb-3">
                                    <label for="price" class="form-label">Transmission Type</label>
                                    <select name="transmission_type" id="transmission_type" class="selectbox" data-validation="required" style="width: 200px;">
                                    <option value="">Select Transmission</option>
                                    <?php 
                                                foreach($transmission_type_arr as $mod){?>
                                                <option value="<?=$mod['id']?>" <?php if($row->vehicle_transmission_type==$mod['id']){echo "selected";}?>><?=$mod['type']?></option>
                                            <?php  }?>
                                      </select>
                                    <?php echo form_error('transmission_type', '<div class="error">', '</div>'); ?>
                                </div>
                                <div class="mb-3">
                                    <label for="price" class="form-label">Milage/Kiometers</label>
                                    <select name="milage_kilo" id="milage_kilo" class="selectbox" data-validation="required" style="width: 200px;">
                                    <option value="">--Select --</option>
                                    <?php 
                                                foreach($miage_or_kilometers_array as $mod){?>
                                                <option value="<?=$mod['id']?>" <?php if($row->vehicle_milage_kilometer ==$mod['id']){echo "selected";}?>><?=$mod['type']?></option>
                                            <?php  }?>
                                      </select>
                                    <?php echo form_error('milage_kilo', '<div class="error">', '</div>'); ?>
                                </div>
                                <div class="mb-3">
                                    <label for="price" class="form-label">Rating</label>
                                    <select name="rating" id="rating" class="selectbox" data-validation="required" style="width: 200px;">
                                        <option value="">--Select --</option>
                                        <?php 
                                        foreach ($rating_array as $mod) { 
                                            $selected = ($row->vehicle_rating == $mod['number']) ? 'selected' : ''; 

                                        ?>
                                            <option value="<?=$mod['number'] ?>" <?= $selected ?>>
                                                <?=$mod['number'] ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                    <?php echo form_error('rating', '<div class="error">', '</div>'); ?>
                                </div>
                                <div class="mb-3">
							      <label for="select" class="form-label">Country</label>
                                    <select name="price_type" class="selectbox" data-validation="required" onChange="selection(this.value,'<?=site_url('transport/selection')?>','txtmsg1','stateselection');">
                                            <option value="">Select Country</option>
                                            <?php foreach($country as $raw){?>
                                            <option value="<?=$raw->co_id;?>" <?php if($row->vehicle_country_id == $raw->co_id ){ echo 'selected';}?>>
                                            <?php echo $raw->nicename;?></option>
                                                <?php } ?>
            						</select>    
							  
						    </div>
					
							  <div class="mb-3">
									<label for="select" class="form-label">State</label>
							  
									<div id="txtmsg1">
                                    <select name="sstate" class="selectbox" onChange="selection(this.value,'<?=site_url('transport/selection')?>','txtmsg2','cityselection');">
                                            <option value="0">select state</option>
                                            <?php foreach($sta as $raw){?> 
                                            <option value="<?=$raw->id;?>" <?php if($selectedState == $raw->id ){ echo 'selected';}?>><?php echo $raw->name;?></option>
                                    <?php } ?>
                                        </select>
									 </div>
							  </div>
                              <div class="mb-3">
									<label for="select" class="form-label">City</label>
							  
									 <div id="txtmsg2">
                                     <select name="scity" class="selectbox" >
                                            <option value="0">select city</option>
                                            <?php foreach($cit as $raw){?> 
                                            <option value="<?php echo $raw->ci_id;?>" <?php if($selectedCity == $raw->ci_id ){ echo 'selected';}?>><?php echo $raw->name;?></option>
                                    <?php } ?>
                                        </select>
							  </div>
                                    </div>
                   
								  <div class="mb-3">
                                    <label for="name" class="form-label">Image</label>
									                  <input type="file" name="userfile" class="form-control">
                                    <img src="<?=base_url()?>../b2c/dev/uploads/transport/main/<?=$row->vehicle_image;?>" width="100" height="100" alt="">
                                    
                                    <input type="hidden" name="image" value="<?php echo $row->vehicle_image;?>">
                                  </div>
                                
                               
                          <div class="mb-3">
                                    <label for="name" class="form-label">Multiple Images</label>
									            <input type="file" name="userfile1[]" multiple="multiple" class="form-control" >
                              <?php 
                              $image = json_decode($row->vehicle_multi_image, true); 
                              $img_count=count($image);
                              if (is_array($image)) {
                                  for($i=0;$i<$img_count;$i++){ ?>
                                      <div class="image-container" style="position: relative; display: inline-block; margin-right: 10px;">
                                          <img src="<?=base_url()?>../b2c/dev/uploads/transport/multiple/<?=$image[$i];?>" width="100" height="100" alt="">
                                          <input type="hidden" name="multiimage_old[]" value="<?=$image[$i] ;?>">
                                          <button type="button" class="btn btn-danger btn-sm delete-image" data-image="<?=$image[$i];?>" data-activate-id="<?=$row->vehicle_id;?>" style="position: absolute; top: 5px; right: 5px;">
                                              <i class="fa fa-trash" aria-hidden="true"></i>
                                          </button>
                                      </div>
                                  <?php }
                              }
                              ?>
                          </div>

                          <!-----------------------------Features------------------------------>
                          <div class="mb-3"><?php $features_json = $row->vehicle_features_json;
                        $features_arr = json_decode($features_json, true); 
                        ?>
                        <label for="title1" class="form-label"><?=$this->lang->line('features') ?> </label>
                    
                        <div id="dynamic-form">  <button type="button" class="add-btn">+</button>
                            
                                    <?php if($features_arr){
                                    foreach($features_arr as $f){?>
                                    <div class="input-group" >
                                        <input type="text" name="features_eng[]" placeholder="Enter text" class="form-control" value="<?=$f['english']?>" data-validation="required">
                                        <input type="text" name="features_arab[]" placeholder="Enter text" class="form-control" value="<?=$f['arabic']?>" data-validation="required">
                                        <button type="button" class="delete-btn">−</button>
                                    </div>
                                        
                                     <?php } }
                                else{?>
                                    <div class="input-group" >
                                        <input type="text" name="features_eng[]" placeholder="Enter text" class="form-control">
                                        <input type="text" name="features_arab[]" placeholder="Enter text" class="form-control">
                                        <button type="button" class="delete-btn">−</button>
                                    </div>
                                <?php }?>
 
                         </div>
                     </div>
                     <!----------------------------end--------------------->

                          <div class="mb-3">	
                         
                          <label for="name" class="form-label">Seat Capacity</label>     
                            <input type="text" name="seat_capacity" id="seat_capacity" class="form-control" placeholder="Capacity" value="<?=set_value('seat_capacity')? set_value('seat_capacity'):$row->vehicle_seat_capacity?>" >
                            <?php echo form_error('seat_capacity', '<div class="error">', '</div>'); ?>   
                        </div> 
                        
                        <div class="mb-3">	
                         
                         <label for="name" class="form-label">Speed Per Hour</label>     
                           <input type="text" name="vehicle_speed" id="vehicle_speed" class="form-control" placeholder="Capacity" value="<?=set_value('vehicle_speed')? set_value('vehicle_speed'):$row->vehicle_speed?>" >
                           <?php echo form_error('vehicle_speed', '<div class="error">', '</div>'); ?>   
                       </div> 
                      
                            <div class="mb-3">
                            <div class="row">
                            <div class="col">
                                      <label for="name" class="form-label">Description English</label>
                                      <textarea  name="vehicle_description_eng" class="form-control" ><?=set_value('vehicle_description_eng')? set_value('vehicle_description_eng'):$description_arr['english']?></textarea>
									 
												<?php echo form_error('vehicle_description_eng', '<div class="error">', '</div>'); ?>
                                      </div>
                                  
                            <div class="col">
                                      <label for="name" class="form-label">Description Arabic</label>
                                      <textarea  name="vehicle_description_arab" class="form-control" ><?=set_value('vehicle_description_arab')? set_value('vehicle_description_arab'):$description_arr['arabic']?></textarea>
									 
												<?php echo form_error('vehicle_description_arab', '<div class="error">', '</div>'); ?>
                  
                                  </div>
                                      </div>

                          </div>

                          <!-- <div class="row mb-3">
                        <div class="col-md-3">
                            <label for="hourly_rate" class="form-label">Hourly Rate</label>
                            <input type="number" name="hourly_rate" id="hourly_rate" class="form-control" placeholder="Hourly Rate" value="<?=set_value('hourly_rate')? set_value('hourly_rate'):$row->vehicle_hourly_rate?>" data-validation="required">
                            <?php echo form_error('hourly_rate', '<div class="error">', '</div>'); ?>
                        </div>
                        <div class="col-md-3">
                            <label for="daily_rate" class="form-label">Daily Rate</label>
                            <input type="number" name="daily_rate" id="daily_rate" class="form-control" placeholder="Daily Rate" value="<?=set_value('daily_rate')? set_value('daily_rate'):$row->vechile_daily_rate?>" data-validation="required">
                            <?php echo form_error('daily_rate', '<div class="error">', '</div>'); ?>
                        </div>
                        <div class="col-md-3">
                            <label for="weekly_rate" class="form-label">Weekly Rate</label>
                            <input type="number" name="weekly_rate" id="weekly_rate" class="form-control" placeholder="Weekly Rate" value="<?=set_value('weekly_rate')? set_value('weekly_rate'):$row->vehicle_weekly_rate?>" data-validation="required">
                            <?php echo form_error('weekly_rate', '<div class="error">', '</div>'); ?>
                        </div>
                        <div class="col-md-3">
                            <label for="monthly_rate" class="form-label">Monthly Rate</label>
                            <input type="number" name="monthly_rate" id="monthly_rate" class="form-control" placeholder="Monthly Rate" value="<?=set_value('monthly_rate')? set_value('monthly_rate'):$row->vehicle_monthly_rate?>" data-validation="required">
                            <?php echo form_error('monthly_rate', '<div class="error">', '</div>'); ?>
                        </div>
                    </div> -->

                    <div class="mb-3">
							      <label for="select" class="form-label">Price Type</label>
                                    <select name="scountry" class="selectbox" data-validation="required" onChange="active(this.value,'<?=site_url('transport/price_type_selection')?>','divPrice');">
                                            <option value="">Select Price Type</option>
                                            <?php foreach($pricetype_array as $p){?>
                                            <option value="<?=$p['id'];?>" <?php if($row->vehicle_rate_type == $p['id']){ echo 'selected';}?>>
                                            <?=$p['type'];?></option>
                                                <?php } ?>
            						</select>    
							  
						    </div>
                            <div class="mb-3">
                                <div id="divPrice">
                                <label  class="form-label"><?=$price_type?> Amount</label>
                                <input type="text" name="price_amt" class="form-control" value="<?=set_value('price_amt') ? set_value('price_amt'): $row->vehicle_normal_price ?>">
                        <input type="hidden" name="price_type" value="<?=$row->vehicle_rate_type?>">
                                </div>
                            </div>


                                           <div class="row mb-3">
                                                <!-- <div class="col-md-6">
                                                    <label for="price" class="form-label">Regular Price</label>
                                                    <input type="number" name="price" id="price" class="form-control" placeholder="Price" value="<?=set_value('price')? set_value('price'):$row->vehicle_normal_price?>" data-validation="required">
                                                    <?php echo form_error('price', '<div class="error">', '</div>'); ?>
                                                </div> -->
                                                <div class="col-md-6">
                                                    <label for="price" class="form-label">Student Price</label>
                                                    <input type="number" name="student_price" id="student_price" class="form-control" placeholder="Price" value="<?=set_value('student_price')? set_value('student_price'):$row->vehicle_student_price?>" data-validation="required">
                                                    <?php echo form_error('student_price', '<div class="error">', '</div>'); ?>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="price" class="form-label">Seniors Price</label>
                                                    <input type="number" name="senior_citizen_price" id="senior_citizen_price " class="form-control" placeholder="Price" value="<?=set_value('senior_citizen_price')? set_value('senior_citizen_price'):$row->vehicle_seniors_price?>" data-validation="required">
                                                    <?php echo form_error('senior_citizen_price ', '<div class="error">', '</div>'); ?>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="price" class="form-label">Special Needs Price</label>
                                                    <input type="number" name="special_needs_price" id="special_needs_price" class="form-control" placeholder="Price" value="<?=set_value('special_needs_price')? set_value('special_needs_price'):$row->vehicle_special_price?>" data-validation="required">
                                                    <?php echo form_error('special_needs_price', '<div class="error">', '</div>'); ?>
                                                </div>
                                            </div>

                                            <div class="mb-3" style="display: flex; align-items: center; gap: 15px;">
<?php if ($row->freecancelation == '1') { 
    $fchecked = 'checked'; 
} else { 
    $fchecked = ''; 
}
?>
                                                <div>
                                                    <input type="checkbox" value="1" <?=$fchecked?> name="free_cancellation" id="free_cancellation">
                                                    

                                                    <label for="free_cancellation"  class="form-label">Free Cancellation</label>
                                                </div>
                                                <div> <?php if($row->vehicle_price_refundable =='1'){ $rchecked='checked';}else{ $rchecked='';}?>
                                                    <input type="checkbox" value="1"  <?=$rchecked?> name="refundable" id="refundable">
                                                   
                                                    <label for="refundable"  class="form-label">Refundable</label>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                    <label for="price" class="form-label">Have Driver</label>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="driver" id="option1" value="1"  onChange="active(this.value,'<?=site_url('transport/driver_price')?>','divdriverPrice');" <?php if($row->vehicle_driver == '1'){echo 'checked';}?> >
                                            <label class="form-check-label" for="option1">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="driver" id="option2"  onChange="active(this.value,'<?=site_url('transport/driver_price')?>','divdriverPrice');"  value="0" <?php if($row->vehicle_driver == '0'){echo 'checked';}?>>
                                            <label class="form-check-label" for="option2">No</label>
                                        </div>
                                       

                                </div>
                                <div class="mb-3"><div id="divdriverPrice">
                                <?php if($row->vehicle_driver=='1'){?>
                                    <label for="price" class="form-label">Driver Price as per Price type</label>
                                    <input type="text" name="driver_amt" id="driver_amt" class="form-control" placeholder="Capacity"value=" <?=set_value('driver_amt') ? set_value('driver_amt'): $row->vehicle_driver_rate ?>" data-validation="required" >
                                    <?php echo form_error('driver_amt', '<div class="error">', '</div>'); ?>   
                                <?php }?>
                                </div></div>
                                <div class="mb-3">
                                    <label for="price" class="form-label">Fuel Type</label>
                                    <select name="fuel_type" id="fuel_type" class="selectbox" data-validation="required" onChange="active(this.value,'<?=site_url('transport/category_selection')?>','divsub_type');">
                                    <?php 
                                                foreach($fuel_types as $r){?>
                                                <option value="<?=$r->id?>" <?php if($row->vehicle_fuel_type==$r->id){echo "selected";}?>><?=$r->type?></option>
                                            <?php  }?>
                                      </select>
                                    <?php echo form_error('fuel_type', '<div class="error">', '</div>'); ?>
                                </div>
                                <div id="divsub_type">
                                <div class="mb-3"  > <?php if($row->fuel_sub_type !='0'){?>
                                <select name="fuel_sub_type" id="fuel_sub_type" class="selectbox" >
                                   <?php
                                        foreach($fuel_sub_types as $sub_type){?>
                                        <option value="<?=$sub_type->id?>" <?php if($row->fuel_sub_type==$sub_type->id){echo "selected";}?> ><?=$sub_type->type?></option>
                                       <?php   }?>
                                        </select>
                                        <?php }?>  
                                </div>  </div>   
                                <div class="mb-3">
                                    <label for="price" class="form-label">Have Discount</label>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="discount_have" id="option1" value="1" onclick="toggleInput('show')" <?php if($row->vehicle_discount_have == '1'){echo 'checked';}?>>
                                            <label class="form-check-label" for="option1">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="discount_have" id="option2" value="0"  onclick="toggleInput('hide')" <?php if($row->vehicle_discount_have == '0'){echo 'checked';}?>>
                                            <label class="form-check-label" for="option2">No</label>
                                        </div>
                                       

                                </div>
                                <div class="mb-3">	
                            <div id="textInputContainer" >
                                <?php if($row->vehicle_driver =='1'){?>
                                    <label for="name" class="form-label">Discount Amount</label>     
                                    <input type="text" name="discount_amt" id="discount_amt" class="form-control" placeholder="Capacity"value="<?=set_value('discount_amt')? set_value('discount_amt'):$row->vehicle_discount_amt?>" >
                                    <?php echo form_error('discount_amt', '<div class="error">', '</div>'); ?>   
                                    <?php }?>
                                </div>
                        </div> 
                                <div class="mb-3">
                                    <label for="price" class="form-label">Maximum Booking Count</label>
                                   
                                            <input type="number" name="max_count" id="max_count" class="form-control" placeholder="Booking Count"  value="<?=set_value('max_count')? set_value('max_count'):$row->vehicle_count?>" data-validation="required" >
                                       
                                    <?php echo form_error('max_count', '<div class="error">', '</div>'); ?>
                                </div>
                                
                                      </div>
                                       <div class="col-6">


                                <div class="mb-3">
                                <label for="title1" class="form-label">Specifications</label>
                                <div class="row">
                            <div class="col">
                               
                                <textarea class="form-control"name="specifications_eng" data-validation="required" ><?=set_value('specifications_eng')? set_value('specifications_eng'):$specification_arr['english']?></textarea>
                            </div>
                            <div class="col">
                              
                                <textarea class="form-control"name="specifications_arab" data-validation="required" ><?=set_value('specifications_eng')? set_value('specifications_eng'):$specification_arr['arabic']?></textarea>
                            </div>

                        </div>
                                                </div>
                        <div class="mb-3">
                        <label for="title1" class="form-label">Guidelines</label>
                        <div class="row">
                            <div class="col">
                               
                                <textarea class="form-control"name="guidelines_eng" data-validation="required" ><?=set_value('guidelines_eng')? set_value('guidelines_eng'):$guideline_arr['english']?></textarea>
                            </div>
                            <div class="col">
                              
                                <textarea class="form-control"name="guidelines_arab" data-validation="required" ><?=set_value('guidelines_arab')? set_value('guidelines_arab'):$guideline_arr['arabic']?></textarea>
                            </div>

                        </div>
                        
                    </div>

                    <div class="mb-3">
                        <label for="title1" class="form-label">Booking Policy</label>
                        <div class="row">
                            <div class="col">
                               
                                <textarea class="form-control"name="bookingpolicy_eng" data-validation="required" ><?=set_value('bookingpolicy_eng')? set_value('bookingpolicy_eng'):$bookingpolicy_arr['english']?></textarea>
                            </div>
                            <div class="col">
                              
                                <textarea class="form-control"name="bookingpolicy_arab" data-validation="required" ><?=set_value('bookingpolicy_arab')? set_value('bookingpolicy_arab'):$bookingpolicy_arr['arabic']?></textarea>
                            </div>

                        </div>
                        
                    </div>
                        
                        <div class="mb-3">
                                <label for="title1" class="form-label">Cancellation Policy</label>
                                <div class="row">
                                    <div class="col">
                                    
                                        <textarea class="form-control"name="policy1" data-validation="required" ><?=set_value('policy1')? set_value('policy1'):$cancelpolicy_arr['english']?></textarea>
                                    </div>
                                    <div class="col">
                                    
                                        <textarea class="form-control"name="policy2" data-validation="required" ><?=set_value('policy2')? set_value('policy2'):$cancelpolicy_arr['arabic']?></textarea>
                                    </div>

                                </div>
                         </div> 
						  <div class="modal-footer">
              <input type="hidden" value="<?=$vehicle_id?>" name="pri_id">
								<button type="submit" class="submit-primary">Save</button>
							</div>
							</form>

              </div>
              </div></div>
      </main>
    </div>
   
    <script>

function toggleInput(action) {
    const textInputContainer = document.getElementById('textInputContainer');
    if (action === 'show') {
        textInputContainer.style.display = 'block';
    } else {
        textInputContainer.style.display = 'none';
    }
}
    function calc(){
		
        var Daydu = $('#day').val();
        var Nightdu = $('#night').val();
		if(Nightdu>Daydu)
		{
			alert("No.of Nights should be less than no.of Days");
			$("#night").val("0");
		}
		
		
        
    }
	function dateVal(){
		var packdate = $('#datepick').val();
        var expdate = $('#datepick1').val();
		
		if(packdate>=expdate)
		{
			alert("Package expiry date should be greater than package date");
			$("#datepick1").val("");
		}
		
		
        
    }

    
</script>
<script >
function selection(str,url,div,mod)
{
  
        $.ajax({

            url: url,
            type: "POST",
            data: {'by_id': str,'mod':mod},
            dataType: "html",
            success: function(response){ 
                $("#"+div).html(response);


            }
            
        });
  }
function active(str,url,div)
{
  
        $.ajax({

            url: url,
            type: "POST",
            data: {'by_id': str},
            dataType: "html",
            success: function(response){ 
                $("#"+div).html(response);


            }
            
        });
  }

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('dynamic-form');

    form.addEventListener('click', function(e) {
        if (e.target.classList.contains('add-btn')) {
            addInput();
        } else if (e.target.classList.contains('delete-btn')) {
            deleteInput(e.target);
        }
    });

    function addInput(button) {
        const inputGroup = document.createElement('div');
        inputGroup.className = 'input-group';
        inputGroup.innerHTML = `
           <input type="text" name="features_eng[]" placeholder="Enter text" class="form-control">
                                               <input type="text" name="features_arab[]" placeholder="Enter text" class="form-control">
                                                <button type="button" class="delete-btn">−</button>
        `;
        form.appendChild(inputGroup);
    }

    function deleteInput(button) {
        button.parentElement.remove();
    }

});</script>


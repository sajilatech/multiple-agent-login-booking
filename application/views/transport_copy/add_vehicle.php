
<main class="col-10 ">

          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start">Add Vehicle</h2>
                  <div class="float-end"><a class="btns back-btn" href="<?php echo site_url('transport');?>"><i class="lni lni-arrow-left"></i>Back</a></div>
       
              </div>
              <?php 
					  if($this->session->flashdata('success_msg')){?>
					    <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  }
              
               if($this->session->flashdata('error_msg')){?>
                 <div style="color:red"><?php echo $this->session->flashdata('error_msg');?></div><?php  }
                  ?>
              <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url("transport/insert");?>" class="form-horizontal">
                        <div class="page-content">
                            <div class="form-box">
                              <div class="row">
                                <div class="col-6">
                                <div class="mb-3">
                        <label for="title1" class="form-label"> Name </label>
                        <div class="row">
                            <div class="col">
                                <input type="text" name="vehicle_name_eng" id="vehicle_name_eng" class="form-control" placeholder="English"value=" <?=set_value('vehicle_name_eng'); ?>" >
                                <?php echo form_error('vehicle_name_eng', '<div class="error">', '</div>'); ?>
                            </div>
                            <div class="col">
                                <input type="vehicle_name_arab" name="vehicle_name_arab" id="title_arab" class="form-control" placeholder="Arabic" value="<?=set_value('vehicle_name_arab'); ?>"  >
                               
                            </div>
                        </div>
                       
							        <?php echo form_error('vehicle_name_arab', '<div class="error">', '</div>'); ?>
                    </div>
                          <div class="mb-3">
                                <label for="select" class="form-label">Transport Type</label>
                                <select name="vehicle_transport_type" id="vehicle_transport_type" class="selectbox" data-validation="required">
                                    <option value="">Select Transport</option>
                                    <?php 
                                                foreach($transport_type as $mod){?>
                                                <option value="<?=$mod->transport_type_id?>" <?php if(set_value('vehicle_transport_type')==$mod->transport_type_id){echo "selected";}?>><?=$mod->transport_type_name?></option>
                                        <?php  }?>
                                  </select>
                                <?php echo form_error('vehicle_transport_type', '<div class="error">', '</div>'); ?>
                              </div>
                              <div class="mb-3">
                                <label for="select" class="form-label">Vehicle Type</label>
                                <select name="category" class="selectbox" data-validation="required" onChange="selection(this.value,'<?=site_url('transport/selection')?>','divsub_category','subCategory');" >
                                        <option value="">Select Type</option>
                                        <!-- ----category----- -->
                                        <?php foreach($category as $raw){?>
                                        <option value="<?php echo $raw->tv_category_id;?>">
                                        <?php echo $raw->tv_category_name;?></option>
                                          <?php } ?>
                                  </select>    
                          
                              </div>

                <div class="mb-3">
                    <label for="select" class="form-label">Vehicle Category</label>
                    <div id="divsub_category">
                          <select name="subcategory" class="selectbox" data-validation="required" >
                              <option value="">Select Category</option>
                               <!-- ----Sub category----- -->
                              
                                                         </select>    </div>
                    
                </div>

                <div class="mb-3">
                    <label for="select" class="form-label">Vehicle Modal</label>
                    <div id="divsub_sub_category">
                          <select name="sub_subcategory" class="selectbox" data-validation="required" >
                              <option value="">Select Modal</option>
                               <!-- ----Sub sub category----- -->
                              
                            </select>    </div>
                    
                </div>  <div class="mb-3">
                                    <label for="price" class="form-label">Transmission Type</label>
                                    <select name="transmission_type" id="transmission_type" class="selectbox" data-validation="required" style="width: 200px;">
                                    <option value="">Select Transmission</option>
                                    <?php 
                                                foreach($transmission_type_arr as $mod){?>
                                                <option value="<?=$mod['id']?>" <?php if(set_value('transmission_type')==$mod['id']){echo "selected";}?>><?=$mod['type']?></option>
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
                                                <option value="<?=$mod['id']?>" <?php if(set_value('milage_kilo') ==$mod['id']){echo "selected";}?>><?=$mod['type']?></option>
                                            <?php  }?>
                                      </select>
                                    <?php echo form_error('milage_kilo', '<div class="error">', '</div>'); ?>
                                </div>
                                <div class="mb-3">
                                    <label for="price" class="form-label">Rating</label>
                                    <select name="rating" id="rating" class="selectbox" data-validation="required" style="width: 200px;">
                                    <option value="">--Select --</option>
                                    <?php 
                                                foreach($rating_array as $mod){?>
                                                <option value="<?=$mod['id']?>" <?php if(set_value('rating')==$mod['id']){echo "selected";}?>><?=$mod['number']?></option>
                                            <?php  }?>
                                      </select>
                                    <?php echo form_error('rating', '<div class="error">', '</div>'); ?>
                                </div>

                              
                            <div class="mb-3">
							      <label for="select" class="form-label">Country</label>
                                    <select name="scountry" class="selectbox" data-validation="required" onChange="selection(this.value,'<?=site_url('transport/selection')?>','txtmsg1','stateselection');">
                                            <option value="">Select Country</option>
                                            <?php foreach($country as $raw){?>
                                            <option value="<?php echo $raw->co_id;?>">
                                            <?php echo $raw->nicename;?></option>
                                                <?php } ?>
            						</select>    
							  
						    </div>
					  
							  <div class="mb-3">
									<label for="select" class="form-label">State</label>
							  
									<div id="txtmsg1">
									 <select name="sstate" class="selectbox" data-validation="required" >
									  <option value="0">Select State</option>
									 </select>
									 </div>
							  </div>
                              <div class="mb-3">
									<label for="select" class="form-label">City</label>
							  
									 <div id="txtmsg2">
									 <select name="scity" class="selectbox" data-validation="required">
								  <option value="0">Select City</option>
								  

								 </select>
							  </div>
                                    </div>
                   
								              <div class="mb-3">
                                    <label for="name" class="form-label">Image</label>
									                  <input type="file" name="userfile" class="form-control" >
                                  </div>
                                
                              
                          <div class="mb-3">
                                    <label for="name" class="form-label">Multiple Images</label>
									            <input type="file" name="userfile1[]" multiple="multiple" class="form-control" >
                                   
                          </div>
                        
                    

                      <!------------------features---------------->
                      <div class="mb-3">
                                  <label for="select" class="form-label"><?=$this->lang->line('features') ?></label>
                                     <div class="input-group" id="dynamic-form">
                                         
                                    
                                             <input type="text" name="features_eng[]" placeholder="Enter text"  class="form-control" data-validation="required" >
                                        <input type="text" name="features_arab[]" placeholder="<?=$this->lang->line('features') ?>"  class="form-control" data-validation="required" >
                                        <button type="button" class="add-btn">+</button>
                                       
                                    </div>
                                    </div>
 <!------------------features---------------->
                          <div class="mb-3">	
                         
                          <label for="name" class="form-label">Seat Capacity</label>   
                          
                          <select name="seat_capacity" class="selectbox" data-validation="required" >
                              <option value="">Select Seat Capacity</option>
                              <?php foreach($seat_capacity as $raw){?>
                              <option value="<?php echo $raw->vehicle_seatcapacity_id;?>">
                              <?php echo $raw->vehicle_seatcapacity_no;?>&nbsp; Seats</option>
                                <?php } ?>
            						</select>   
                          
                            <?php echo form_error('seat_capacity', '<div class="error">', '</div>'); ?>   
                        </div> 
                        <div class="mb-3">	
                         
                         <label for="name" class="form-label">Speed Per Hour</label>     
                           <input type="text" name="vehicle_speed" id="vehicle_speed" class="form-control" placeholder="Speed Per Hour" value="<?=set_value('vehicle_speed')?>" >
                           <?php echo form_error('vehicle_speed', '<div class="error">', '</div>'); ?>   
                       </div> 
                      
                      
                            <div class="mb-3">
                            <div class="row">
                            <div class="col">
                                      <label for="name" class="form-label">Description English</label>
                                      <textarea  name="vehicle_description_eng" class="form-control" ><?php echo set_value('vehicle_description_eng'); ?></textarea>
									 
												<?php echo form_error('vehicle_description_eng', '<div class="error">', '</div>'); ?>
                                      </div>
                                  
                            <div class="col">
                                      <label for="name" class="form-label">Description Arabic</label>
                                      <textarea  name="vehicle_description_arab" class="form-control" ><?php echo set_value('vehicle_description_arab'); ?></textarea>
									 
												<?php echo form_error('vehicle_description_arab', '<div class="error">', '</div>'); ?>
                  
                                  </div>
                                      </div>

                          </div>

                          <!-- <div class="row mb-3">
                            <div class="col-md-3">
                                <label for="hourly_rate" class="form-label">Hourly Rate</label>
                                <input type="number" name="hourly_rate" id="hourly_rate" class="form-control" placeholder="Hourly Rate" value="<?php echo set_value('hourly_rate'); ?>" data-validation="required">
                                <?php echo form_error('hourly_rate', '<div class="error">', '</div>'); ?>
                            </div>
                            <div class="col-md-3">
                                <label for="daily_rate" class="form-label">Daily Rate</label>
                                <input type="number" name="daily_rate" id="daily_rate" class="form-control" placeholder="Daily Rate" value="<?php echo set_value('daily_rate'); ?>" data-validation="required">
                                <?php echo form_error('daily_rate', '<div class="error">', '</div>'); ?>
                            </div>
                            <div class="col-md-3">
                                <label for="weekly_rate" class="form-label">Weekly Rate</label>
                                <input type="number" name="weekly_rate" id="weekly_rate" class="form-control" placeholder="Weekly Rate" value="<?php echo set_value('weekly_rate'); ?>" data-validation="required">
                                <?php echo form_error('weekly_rate', '<div class="error">', '</div>'); ?>
                            </div>
                            <div class="col-md-3">
                                <label for="monthly_rate" class="form-label">Monthly Rate</label>
                                <input type="number" name="monthly_rate" id="monthly_rate" class="form-control" placeholder="Monthly Rate" value="<?php echo set_value('monthly_rate'); ?>" data-validation="required">
                                <?php echo form_error('monthly_rate', '<div class="error">', '</div>'); ?>
                            </div>
                        </div> -->


                        <div class="row mb-3 align-items-center">
    <!-- Main Dropdown -->
    <div class="col-md-6">
        <label for="select" class="form-label">Price Type</label>
        <select name="price_type" class="form-select" data-validation="required" 
            onChange="ajax_price_type(this.value, '<?= site_url('transport/price_type_selection') ?>', 'divPrice', 'price');">
            <option value="">Select Price Type</option>
            <?php foreach ($pricetype_array as $p) { ?>
                <option value="<?= $p['id']; ?>"><?= $p['type']; ?></option>
            <?php } ?>
        </select>
    </div>

    <!-- Filtered Dropdown -->
    <div class="col-md-6" id="divtypeSelect">
       
</div>
            </div>

                            <div class="mb-3">
                                <div id="divPrice"></div>
                            </div>

                                           <div class="row mb-3">
                                                <!-- <div class="col-md-6">
                                                    <label for="price" class="form-label">Regular Price</label>
                                                    <input type="number" name="price" id="price" class="form-control" placeholder="Price" value="<?php echo set_value('price'); ?>" data-validation="required">
                                                    <?php echo form_error('price', '<div class="error">', '</div>'); ?>
                                                </div> -->
                                                <div class="col-md-6">
                                                    <label for="price" class="form-label">Student Price Discount in %</label>
                                                    <input type="number" name="student_price" id="student_price" class="form-control" placeholder="Price" value="<?php echo set_value('student_price'); ?>" data-validation="required">
                                                    <?php echo form_error('student_price', '<div class="error">', '</div>'); ?>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="price" class="form-label">Seniors Price Discount in %</label>
                                                    <input type="number" name="senior_citizen_price" id="senior_citizen_price " class="form-control" placeholder="Price" value="<?php echo set_value('senior_citizen_price '); ?>" data-validation="required">
                                                    <?php echo form_error('senior_citizen_price ', '<div class="error">', '</div>'); ?>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="price" class="form-label">Special Needs Price Discount in %</label>
                                                    <input type="number" name="special_needs_price" id="special_needs_price" class="form-control" placeholder="Price" value="<?php echo set_value('special_needs_price'); ?>" data-validation="required">
                                                    <?php echo form_error('special_needs_price', '<div class="error">', '</div>'); ?>
                                                </div>
                                            </div>
                                            <div class="mb-3" style="display: flex; align-items: center; gap: 15px;">
                                                <div>
                                                    <input type="checkbox" value="1" name="free_cancellation" id="free_cancellation">
                                                    <label for="free_cancellation" class="form-label">Free Cancellation</label>
                                                </div>
                                                <div>
                                                    <input type="checkbox" value="1" name="refundable" id="refundable">
                                                    <label for="refundable" class="form-label">Refundable</label>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                    <label for="price" class="form-label">Have Driver</label>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="driver" id="option1" value="1" onChange="active(this.value,'<?=site_url('transport/driver_price')?>','divdriverPrice', '');">
                                            <label class="form-check-label" for="option1">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="driver" id="option2" value="0" onChange="active(this.value,'<?=site_url('transport/driver_price')?>','divdriverPrice','');">
                                            <label class="form-check-label" for="option2">No</label>
                                        </div>
                                       

                                </div>
                                <div class="mb-3"><div id="divdriverPrice"></div></div>
                                <div class="mb-3">
                                    <label for="price" class="form-label">Fuel Type</label>
                                    <select name="fuel_type" id="fuel_type" class="selectbox" data-validation="required" onChange="active(this.value,'<?=site_url('transport/category_selection')?>','divsub_type');">
                                    <?php 
                                                foreach($fuel_types as $row){?>
                                                <option value="<?=$row->id?>" <?php if(set_value('fuel_type')==$row->id){echo "selected";}?>><?=$row->type?></option>
                                            <?php  }?>
                                      </select>
                                    <?php echo form_error('fuel_type', '<div class="error">', '</div>'); ?>
                                </div>
                                <div id="divsub_type"></div>

                                <div class="mb-3">
                                    <label for="price" class="form-label">Have Discount</label>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="discount_have" id="option1" value="1"onclick="toggleInput('show')" data-validation="required">
                                            <label class="form-check-label" for="option1">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="discount_have" id="option2" value="0" onclick="toggleInput('hide')" data-validation="required">
                                            <label class="form-check-label" for="option2">No</label>
                                        </div>
                                       

                                </div>
                                <div class="mb-3">	
                           <div id="textInputContainer" style="display: none; margin-top: 10px;">
                          <label for="name" class="form-label">Discount Amount</label>  
                          
                            <input type="text" name="discount_amt" id="discount_amt" class="form-control" placeholder="Capacity"value=" <?=set_value('discount_amt'); ?>" data-validation="required" >
                            <?php echo form_error('discount_amt', '<div class="error">', '</div>'); ?>   
                            </div>
                        </div> 
                                <div class="mb-3">
                                    <label for="price" class="form-label">Maximum Booking Count</label>
                                   
                                            <input type="number" name="max_count" id="max_count" class="form-control" placeholder="Booking Count"  value="<?php echo set_value('max_count'); ?>" data-validation="required" >
                                       
                                    <?php echo form_error('max_count', '<div class="error">', '</div>'); ?>
                                </div>
                                
                                      </div>
                                       <div class="col-6">


                                <div class="mb-3">
                                <label for="title1" class="form-label">Specifications</label>
                                <div class="row">
                            <div class="col">
                               
                                <textarea class="form-control"name="specifications_eng" data-validation="required" ><?php echo set_value('specifications_eng');?></textarea>
                            </div>
                            <div class="col">
                              
                                <textarea class="form-control"name="specifications_arab" data-validation="required" ><?php echo set_value('specifications_arab');?></textarea>
                            </div>

                        </div>
                                                </div>
                        <div class="mb-3">
                        <label for="title1" class="form-label">Guidelines</label>
                        <div class="row">
                            <div class="col">
                               
                                <textarea class="form-control"name="guidelines_eng" data-validation="required" ><?php echo set_value('guidelines_eng');?></textarea>
                            </div>
                            <div class="col">
                              
                                <textarea class="form-control"name="guidelines_arab" data-validation="required" ><?php echo set_value('guidelines_arab');?></textarea>
                            </div>

                        </div>
                        
                    </div>

                    <div class="mb-3">
                        <label for="title1" class="form-label">Booking Policy</label>
                        <div class="row">
                            <div class="col">
                               
                                <textarea class="form-control"name="bookingpolicy_eng" data-validation="required" ><?php echo set_value('bookingpolicy_eng');?></textarea>
                            </div>
                            <div class="col">
                              
                                <textarea class="form-control"name="bookingpolicy_arab" data-validation="required" ><?php echo set_value('bookingpolilcy_arab');?></textarea>
                            </div>

                        </div>
                        
                    </div>
                        
                        <div class="mb-3">
                                <label for="title1" class="form-label">Cancellation Policy</label>
                                <div class="row">
                                    <div class="col">
                                    
                                        <textarea class="form-control"name="policy1" data-validation="required" ><?php echo set_value('policy1');?></textarea>
                                    </div>
                                    <div class="col">
                                    
                                        <textarea class="form-control"name="policy2" data-validation="required" ><?php echo set_value('policy2');?></textarea>
                                    </div>

                                </div>
                         </div>
                                    
						  <div class="modal-footer">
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

function activity_button() {
    // Your JavaScript code here
    alert('Activity button clicked!');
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
    
    function ajax_price_type(str, url, div) {
    let selectedIds = [];
    
    if (str && !selectedIds.includes(str)) {
        selectedIds.push(str);
    }
    
    $.ajax({
        url: url,
        type: "POST",
        data: {'by_id': str, 'selected_ids': selectedIds},  
        dataType: "html",
        success: function(response) {
            $("#" + div).html(response);
            console.log("Selected IDs:", selectedIds);  
        },
        error: function(xhr, status, error) {
            console.error("AJAX error: " + status + ", " + error);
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



<main class="col-10 ">
<?php echo $this->load->view('hotel_onboard/top_menu');?>
          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start">Hotel Onboarding</h2>
                  <div class="float-end"><a class="btns back-btn" href="<?php echo site_url('hotel_onboard');?>"><i class="lni lni-arrow-left"></i>Back</a></div>
       
              </div>
              <?php 
					  if($this->session->flashdata('success_msg')){?>
					    <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  }
              
               if($this->session->flashdata('error_msg')){?>
                 <div style="color:red"><?php echo $this->session->flashdata('error_msg');?></div><?php  }
                  ?>
              <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url("hotel_onboard/insert");?>" class="form-horizontal">
                        <div class="page-content">
                            <div class="form-box">
                              <div class="row">
                                <div class="col-6">
                                <div class="mb-3">
                        <label for="title1" class="form-label">Hotel Name </label>
                        <div class="row">
                            <div class="col">
                                <input type="text" name="hotel_name_eng" id="hotel_name_eng" class="form-control" placeholder="English"value=" <?=set_value('hotel_name_eng'); ?>" >
                                <?php echo form_error('hotel_name_eng', '<div class="error">', '</div>'); ?>
                            </div>
                            <div class="col">
                                <input type="title_arab" name="hotel_name_arab" id="title_arab" class="form-control" placeholder="Arabic" value="<?=set_value('hotel_name_arab'); ?>"  >
                               
                            </div>
                        </div>
                       
							        <?php echo form_error('hotel_name_arab', '<div class="error">', '</div>'); ?>
                    </div>
                   
                    <div class="mb-3">
                                  <label for="select" class="form-label">Features</label>
                                     <div class="input-group" id="dynamic-form">
                                         
                                    
                                             <input type="text" name="features_eng[]" placeholder="Enter text"  class="form-control">
                                        <input type="text" name="features_arab[]" placeholder="Enter text"  class="form-control">
                                        <button type="button" class="add-btn">+</button>
                                       
                                    </div>
                                    </div>  
								  <div class="mb-3">
                                    <label for="name" class="form-label">Image</label>
									                  <input type="file" name="userfile" class="form-control">
                                 
                          </div>
                          <div class="mb-3">
                                    <label for="name" class="form-label">Multiple Images</label>
									            <input type="file" name="userfile1[]" multiple="multiple" class="form-control" >
                                   
                          </div>
                          <div class="mb-3">	
                          <div class="row">
                          <div class="col"> 
                          <label for="name" class="form-label">Latitude</label>     
                            <input type="text" name="latitude" id="latitude" class="form-control" placeholder="English"value=" <?=set_value('latitude'); ?>" >
                            <?php echo form_error('latitude', '<div class="error">', '</div>'); ?>   
               </div> 
                        
                      
                        <div class="col">  
                          <label for="name" class="form-label">Longitude</label>     
                            <input type="text" name="longitude" id="longitude" class="form-control" placeholder="English"value=" <?=set_value('longitude'); ?>" >
                            <?php echo form_error('longitude', '<div class="error">', '</div>'); ?>    
                        </div>
               </div>
               </div>
                            <div class="mb-3">
                            <div class="row">
                            <div class="col">
                                      <label for="name" class="form-label">Address English</label>
                                      <textarea  name="address_eng" class="form-control" ><?php echo set_value('address_eng'); ?></textarea>
									 
												<?php echo form_error('address_eng', '<div class="error">', '</div>'); ?>
                                      </div>
                                  
                            <div class="col">
                                      <label for="name" class="form-label">Address Arabic</label>
                                      <textarea  name="address_arab" class="form-control" ><?php echo set_value('address_arab'); ?></textarea>
									 
												<?php echo form_error('address_arab', '<div class="error">', '</div>'); ?>
                  
                                  </div>
                                      </div>

                          </div>
                          <div class="mb-3">
                          <label for="select" class="form-label">Country</label>
                          <select name="scountry" class="selectbox" data-validation="required" onChange="active(this.value,'<?=base_url('hotel_onboard/selection')?>','div_state','stateselection');">
                              <option value="">---Country---</option>
                              <?php foreach($country as $raw){?>
                              <option value="<?php echo $raw->co_id;?>">
                              <?php echo $raw->nicename;?></option>
                                <?php } ?>
                          </select>    
							  
						          </div>
					  
							  <div class="mb-3">
									<label for="select" class="form-label">State</label>
							  
									<div id="div_state">
									 <select name="sstate" class="selectbox" data-validation="required" >
									  <option value="0">---State----</option>
									 </select>
									 </div>
							  </div>
                      <div class="mb-3">
                                <label for="select" class="form-label">City</label>
                              
                                <div id="div_city">
                                    <select name="scity" class="selectbox" data-validation="required">
                                    <option value="">---City---</option>
                                  </select>
							                </div>
                    </div>
                          <div class="mb-3">
                                <label for="title1" class="form-label">Description</label>
                                <div class="row">
                                    <div class="col">
                                        <textarea class="form-control"name="discription_eng" data-validation="required"><?php echo set_value('discription_eng');?></textarea>
                                    </div>
                                    <div class="col">
                                    
                                        <textarea class="form-control"name="discription_arab" data-validation="required" ><?php echo set_value('discription_arab');?></textarea>
                                    </div>
                                    <?php echo form_error('discription_eng', '<div class="error">', '</div>'); ?>
                                    <?php echo form_error('discription_arab', '<div class="error">', '</div>'); ?>
                                </div>
                            </div>
                          <div class="mb-3">	
                        
                  <label for="name" class="form-label">Rating </label>     
                    <input type="text" name="HotelRating" id="HotelRating" class="form-control" placeholder="Map."value=" <?=set_value('Map'); ?>" >
                    <?php echo form_error('HotelRating', '<div class="error">', '</div>'); ?>   
             </div>  
                                      </div>
                                      <div class="col-6">
                                        <!---------------policies-------------------->
                                        <div class="mb-3">
                                <label for="title1" class="form-label"><?=$this->lang->line('reservation_policy') ?></label>
                                <div class="row">
                            <div class="col">
                               
                                <textarea class="form-control"name="reservationpolicy_eng" data-validation="required" ><?php echo set_value('reservationpolicy_eng');?></textarea>
                            </div>
                            <div class="col">
                              
                                <textarea class="form-control"name="reservationpolicy_arab" data-validation="required" ><?php echo set_value('reservationpolicy_arab');?></textarea>
                            </div>

                        </div>
                                                </div>
                        <div class="mb-3">
                        <label for="title1" class="form-label"><?=$this->lang->line('room_accessibility') ?></label>
                        <div class="row">
                            <div class="col">
                               
                                <textarea class="form-control"name="room_accessibility_eng" data-validation="required" ><?php echo set_value('room_accessibility_eng');?></textarea>
                            </div>
                            <div class="col">
                              
                                <textarea class="form-control"name="room_accessibility_arab" data-validation="required" ><?php echo set_value('room_accessibility_arab');?></textarea>
                            </div>

                        </div>
                        
                    </div>

                    <div class="mb-3">
                        <label for="title1" class="form-label"><?=$this->lang->line('property_accessibility') ?></label>
                        <div class="row">
                            <div class="col">
                               
                                <textarea class="form-control"name="propertyaccessibility_eng" data-validation="required" ><?php echo set_value('bookingpolicy_eng');?></textarea>
                            </div>
                            <div class="col">
                              
                                <textarea class="form-control"name="propertyaccessibility_arab" data-validation="required" ><?php echo set_value('bookingpolilcy_arab');?></textarea>
                            </div>

                        </div>
                        
                    </div>
                        
                        <div class="mb-3">
                                <label for="title1" class="form-label"><?=$this->lang->line('certifications') ?></label>
                                <div class="row">
                                    <div class="col">
                                    
                                        <textarea class="form-control"name="certifications_eng" data-validation="required" ><?php echo set_value('certifications_eng');?></textarea>
                                    </div>
                                    <div class="col">
                                    
                                        <textarea class="form-control"name="certifications_arab" data-validation="required" ><?php echo set_value('certifications_arab');?></textarea>
                                    </div>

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

    
</script>
<script >
 function active(str,url,div,mod)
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


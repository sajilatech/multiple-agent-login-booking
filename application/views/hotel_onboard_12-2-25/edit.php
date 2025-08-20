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
              <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url("hotel_onboard/update");?>" class="form-horizontal">
              <?php 	
                  $hotel_name_array=json_decode($row->hotel_onboarding_hotelname, true);
                 
                                $longitude_lattitude_arr=json_decode($row->hotel_onboarding_latitude_longitude,true);
                                $address_arr=json_decode($row->hotel_onboarding_address,true);
                                $description_arr=json_decode($row->hotel_onboarding_description,true);

                                $reservation_policy_arr=json_decode($row->hotel_onboarding_reservation_policy,true);
                                $certifications_arr=json_decode($row->hotel_onboarding_certifications,true);
                                $property_accessibility_arr=json_decode($row->hotel_onboarding_property_accessibility,true);
                                $room_accessibility_arr=json_decode($row->hotel_onboarding_room_accessibility,true);
                              
                                $features_arr=json_decode($row->hotel_features_json,true);
                                ?>          
              <div class="page-content">
                            <div class="form-box">
                              <div class="row">
                                <div class="col-6">
                                  <div class="mb-3">
                                    <label for="title1" class="form-label">Hotel Name </label>
                        
                                      <div class="row">
                                          <div class="col">
                                            <input type="text" name="hotel_name_eng" id="hotel_name_eng" class="form-control" placeholder="English" value="<?=set_value('hotel_name_eng')? set_value('hotel_name_eng'):$hotel_name_array['english']?>">

                                              <?php echo form_error('hotel_name_eng', '<div class="error">', '</div>'); ?>
                                          </div>
                                          <div class="col">
                                              <input type="title_arab" name="hotel_name_arab" id="title_arab" class="form-control" placeholder="Arabic" value="<?=set_value('hotel_name_arab')? set_value('hotel_name_arab'):$hotel_name_array['arabic']?>"  >
                                            
                                          </div>
                                      </div>
                        
                                  <?php echo form_error('hotel_name_arab', '<div class="error">', '</div>'); ?>
                                </div>
                            
                    
                            <div class="mb-3"> 
                                      <label for="title1" class="form-label">Features </label>
                                 
                                      <div id="dynamic-form">  <button type="button" class="add-btn">+</button>
                                            
                                            <?php   if($features_arr){
                                         foreach($features_arr as $f){?>
                                           <div class="input-group" >
                                               <input type="text" name="features_eng[]" placeholder="Enter text" class="form-control" value="<?=$f['english']?>">
                                               <input type="text" name="features_arab[]" placeholder="Enter text" class="form-control" value="<?=$f['arabic']?>">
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
                             
                                  <div class="mb-3">
                                    <label for="name" class="form-label">Image</label>
									                  <input type="file" name="userfile" class="form-control">
                                   <?php if(!empty($row->hotel_onboarding_image)){?>
                                    <img src="<?=base_url()?>../b2c/dev/uploads/hotel_onboard/main/<?=$row->hotel_onboarding_image?>" height="50px;" width="50px;">
                                    
                                    <input type="hidden" name="image" value="<?=$row->hotel_onboarding_image;?>">
                                  <?php }
                                  else{ echo "No Image Selected!";}?>
                                  </div>
                          <div class="mb-3">
                                <label for="name" class="form-label">Multiple Images</label>
									            <input type="file" name="userfile1[]" multiple="multiple" class="form-control" >
                              <div id="divImagemessage"></div>
                              <div id="divImage">
                            <?php 
$images = json_decode($row->hotel_onboarding_multiple_image, true);

if (is_array($images) && !empty($images)) {
    foreach ($images as $image) {
        if (!empty($image['image'])) { ?>
            <div class="image-container" style="position: relative; display: inline-block; margin-right: 10px;">
                <img src="<?= base_url() ?>../b2c/dev/uploads/hotel_onboard/main_multiple/<?= $image['image']; ?>" width="100" height="100" alt="">
                <input type="hidden" name="multiimage_old[]" value="<?= $image['id']; ?>">
                <a onclick="return deleteImage('<?= $row->hotel_onboarding_id; ?>', '<?= $image['id']; ?>', '<?= site_url('hotel_onboard/delete_single_image') ?>');">Delete</a>
            </div>
        <?php }
    }
} else {
    echo 'No Images Selected!';
}
?></div>
                          </div>
                              
                            
                          <div class="mb-3">	
                              <div class="row">
                                <div class="col"> 
                                  <label for="name" class="form-label">Latitude</label>     
                                  <input type="text" name="latitude" id="latitude" class="form-control" placeholder="English" value=" <?=set_value('latitude')? set_value('latitude'):$longitude_lattitude_arr['latitude']?>" >
                                  <?php echo form_error('latitude', '<div class="error">', '</div>'); ?>   
                              </div> 
                        
                      
                              <div class="col">  
                                <label for="name" class="form-label">Longitude</label>     
                                  <input type="text" name="longitude" id="longitude" class="form-control" placeholder="English" value="<?=set_value('longitude')? set_value('longitude'):$longitude_lattitude_arr['logitude']?>" >
                                  <?php echo form_error('longitude', '<div class="error">', '</div>'); ?>    
                              </div>
                            </div>
                          </div>
                            <div class="mb-3">
                                <div class="row">
                                    <div class="col">
                                              <label for="name" class="form-label">Address English</label>
                                              <textarea  name="address_eng" class="form-control" ><?=set_value('address_eng')? set_value('address_eng'):$address_arr['english']?>
                                            </textarea>
                          
                                                <?php echo form_error('address_eng', '<div class="error">', '</div>'); ?>
                                      </div>
                                          
                                    <div class="col">
                                              <label for="name" class="form-label">Address Arabic</label>
                                              <textarea  name="address_arab" class="form-control" >
                                              <?=set_value('address_arab')? set_value('address_arab'):$address_arr['arabic']?></textarea>
                                        <?php echo form_error('address_arab', '<div class="error">', '</div>'); ?>
                          
                                      </div>
                              </div>
                            </div>
                          <div class="mb-3">
                            <label for="select" class="form-label">Country</label>
                            <select name="scountry" class="selectbox" data-validation="required" onChange="active(this.value,'<?=base_url('hotel_onboard/selection')?>','div_state','stateselection');">
                                <option value="">---Country---</option>
                                <?php foreach($country as $raw){?>
                                <option value="<?php echo $raw->co_id;?>" <?php if($row->hotel_onboarding_country == $raw->co_id ){ echo 'selected';}?>>
                                <?php echo $raw->nicename;?></option>
                                  <?php } ?>
                            </select>    
							  
						              </div>
					  
                        <div class="mb-3">
                          <label for="select" class="form-label">State</label>
                        
                          <div id="div_state">
                          
                            <select name="sstate" class="selectbox" onChange="active(this.value,'<?=site_url('hotel_onboard/selection')?>','div_city','cityselection');">
                                  <option value="0">select state</option>
                                  <?php foreach($sta as $raw){?> 
                                  <option value="<?=$raw->id;?>" <?php if($selectedState == $raw->id ){ echo 'selected';}?> >
                                    <?=$raw->name;?></option>
                                    <?php } ?>
                                </select>
                          
                          </div>
                        </div>
                        <div class="mb-3">
                                <label for="select" class="form-label">City</label>
                              
                                <div id="div_city">
                                    <select name="scity" class="selectbox" data-validation="required">
                                      <option value="">---City---</option>
                                      <?php foreach($cit as $raw){?> 
                                      <option value="<?php echo $raw->ci_id;?>" <?php if($row->hotel_onboarding_city == $raw->ci_id ){ echo 'selected';}?>>
                                      <?php echo $raw->name;?></option>
                                      <?php } ?>
                                  </select>  
							                </div>
                      </div>
                      <div class="mb-3">
                            <label for="title1" class="form-label">Description</label>
                            <div class="row">
                                <div class="col">
                                    <textarea class="form-control"name="discription_eng" data-validation="required"><?=set_value('discription_eng')? set_value('discription_eng'):$description_arr['english']?></textarea>
                                </div>
                                <div class="col">
                                
                                    <textarea class="form-control"name="discription_arab" data-validation="required" ><?=set_value('discription_arab')? set_value('discription_arab'):$description_arr['arabic']?></textarea>
                                </div>
                                <?php echo form_error('discription_eng', '<div class="error">', '</div>'); ?>
                                <?php echo form_error('discription_arab', '<div class="error">', '</div>'); ?>
                            </div>
                        </div>
                           
                          <div class="mb-3">	
                        
                              <label for="name" class="form-label">Rating </label>     
                                <input type="text" name="HotelRating" id="HotelRating" class="form-control" placeholder="Rating."value=" <?=set_value('HotelRating')? set_value('HotelRating') : $row->hotel_onboarding_rating ?>" >
                                <?php echo form_error('HotelRating', '<div class="error">', '</div>'); ?>   
                            </div>

                    </div>
                    <div class="col-6">
                    <!---------------policies-------------------->
                                        <div class="mb-3">
                                <label for="title1" class="form-label"><?=$this->lang->line('reservation_policy') ?></label>
                                <div class="row">
                            <div class="col">
                               
                                <textarea class="form-control"name="reservationpolicy_eng" data-validation="required" >
                                <?=set_value('reservationpolicy_eng')? set_value('reservationpolicy_eng'):$reservation_policy_arr['english']?>
                              </textarea>
                            </div>
                            <div class="col">
                              
                                <textarea class="form-control"name="reservationpolicy_arab" data-validation="required" >
                                <?=set_value('reservationpolicy_arab')? set_value('reservationpolicy_arab'):$reservation_policy_arr['arabic']?>
                                  </textarea>
                            </div>

                        </div>
                                                </div>
                        <div class="mb-3">
                        <label for="title1" class="form-label"><?=$this->lang->line('room_accessibility') ?></label>
                        <div class="row">
                            <div class="col">
                               
                                <textarea class="form-control"name="room_accessibility_eng" data-validation="required" >
                                <?=set_value('room_accessibility_eng')? set_value('room_accessibility_eng'):$room_accessibility_arr['english']?></textarea>
                            </div>
                            <div class="col">
                              
                                <textarea class="form-control"name="room_accessibility_arab" data-validation="required" >
                                <?=set_value('room_accessibility_arab')? set_value('room_accessibility_arab'):$room_accessibility_arr['arabic']?>
                                  <?php echo set_value('room_accessibility_arab');?></textarea>
                            </div>

                        </div>
                        
                    </div>

                    <div class="mb-3">
                        <label for="title1" class="form-label"><?=$this->lang->line('property_accessibility') ?></label>
                        <div class="row">
                            <div class="col">
                               
                                <textarea class="form-control"name="propertyaccessibility_eng" data-validation="required" >
                                <?=set_value('propertyaccessibility_eng')? set_value('propertyaccessibility_eng'):$property_accessibility_arr['english']?></textarea>
                            </div>
                            <div class="col">
                              
                                <textarea class="form-control"name="propertyaccessibility_arab" data-validation="required" >
                                <?=set_value('propertyaccessibility_arab')? set_value('propertyaccessibility_arab'):$property_accessibility_arr['arabic']?></textarea>
                            </div>

                        </div>
                        
                    </div>
                        
                        <div class="mb-3">
                                <label for="title1" class="form-label"><?=$this->lang->line('certifications') ?></label>
                                <div class="row">
                                    <div class="col">
                                    
                                        <textarea class="form-control"name="certifications_eng" data-validation="required" >
                                        <?=set_value('certifications_eng')? set_value('certifications_eng'):$certifications_arr['english']?>
                                      </textarea>
                                    </div>
                                    <div class="col">
                                    
                                        <textarea class="form-control"name="certifications_arab" data-validation="required" >
                                        <?=set_value('certifications_arab')? set_value('certifications_arab'):$certifications_arr['arabic']?></textarea>
                                    </div>

                                </div>
                         </div>

                   
                              </div>
                          <div class="modal-footer">
                          <input type="hidden" name="multiimage_old[]" value="<?=$row->hotel_onboarding_multiple_image?>">
                          <input type="hidden" name="single_image_old" value="<?=$row->hotel_onboarding_image?>">
                        <input type="hidden" value="<?=$hotel_onboarding_id?>" name="pri_id">
                        <button type="submit" class="submit-primary">Save</button>
							</div>
           </div>
                                     
                                      
						 
							</form>
              </div> 
              </div>
              </div></div>
      </main>
    </div>
   
    <script>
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
function activity_button() {
   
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

    
    function deleteImage(hotel_id, image_id, url) {
    if (confirm("Are you sure you want to delete this image?")) { 
        $.ajax({
            url: url,
            type: "POST",
            data: { 'hotel_id': hotel_id, 'image_id': image_id },
            dataType: "json",
            success: function(response) { 
                $("#divImage").html(response);
              $("#divImagemessage").html("Image deleted successfully!");
            },
            error: function() {
                alert("Error deleting the image. Please try again.");
            }
        });
    }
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


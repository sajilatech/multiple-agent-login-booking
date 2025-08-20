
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
                                            <input type="text" name="hotel_name_eng" id="hotel_name_eng" class="form-control" placeholder="English"value=" <?=set_value('hotel_name_eng'); ?>" data-validation="required">
                                            <?php echo form_error('hotel_name_eng', '<div class="error">', '</div>'); ?>
                                        </div>
                                        <div class="col">
                                            <input type="title_arab" name="hotel_name_arab" id="title_arab" class="form-control" placeholder="Arabic" value="<?=set_value('hotel_name_arab'); ?>" data-validation="required" >
                                        
                                        </div>
                                    </div>
                                
                                                <?=form_error('hotel_name_arab', '<div class="error">', '</div>') ?>
                                </div>
                                <div class="mb-3">
                                <label for="title1" class="form-label">Star Category </label>
                                <input type="text" name="hotel_star" id="hotel_star" class="form-control" placeholder="Stars" value="<?=set_value('hotel_star'); ?>" data-validation="required"  >
               </div>

               <div class="mb-3">
                          <label for="select" class="form-label">Hotel Category</label>
                          <select name="category" class="selectbox" data-validation="required">
                              <option value="">---Select---</option>
                              <?php foreach($category as $cat){?>
                              <option value="<?=$cat->hotel_category_id ;?>">
                              <?=$cat->hotel_category_name ;?></option>
                                <?php } ?>
                          </select>    
							  
						          </div>
                    <div class="mb-3">
                                  <label for="select" class="form-label">Facilities</label>
                                     <div class="input-group" id="dynamic-form">
                                         
                                    
                                             <input type="text" name="features_eng[]" placeholder="Enter text"  class="form-control" data-validation="required">
                                        <input type="text" name="features_arab[]" placeholder="Enter text"  class="form-control" data-validation="required">
                                        <button type="button" class="add-btn">+</button>
                                       
                                    </div>
                                    </div>  
								  <div class="mb-3">
                                    <label for="name" class="form-label">Image</label>
									                  <input type="file" name="userfile" class="form-control">
                                 
                          </div>
                         
                          <div class="mb-3">	
                          <div class="row">
                          <div class="col"> 
                          <label for="name" class="form-label">Latitude</label>     
                            <input type="text" name="latitude" id="latitude" class="form-control" placeholder="English"value=" <?=set_value('latitude'); ?>" data-validation="required">
                            <?php echo form_error('latitude', '<div class="error">', '</div>'); ?>   
               </div> 
                        
                      
                        <div class="col">  
                          <label for="name" class="form-label">Longitude</label>     
                            <input type="text" name="longitude" id="longitude" class="form-control" placeholder="English"value=" <?=set_value('longitude'); ?>"data-validation="required" >
                            <?php echo form_error('longitude', '<div class="error">', '</div>'); ?>    
                        </div>
               </div>
               </div>
                           
                          <div class="mb-3">
                          <label for="select" class="form-label">Country</label>
                          <select name="scountry" class="selectbox" data-validation="required" onChange="active(this.value,'<?=base_url('hotel_onboard/selection')?>','div_city','cityselection');">
                              <option value="">---Country---</option>
                              <?php foreach($country as $raw){?>
                              <option value="<?=$raw->co_id;?>">
                              <?=$raw->nicename;?></option>
                                <?php } ?>
                          </select>    
							  
						          </div>
					  
							 
                      <div class="mb-3">
                                <label for="select" class="form-label">City</label>
                              
                                <div id="div_city">
                                    <select name="scity" class="selectbox" data-validation="required">
                                    <option value="">---City---</option>
                                  </select>
							                </div>
                    </div>
                         
                          
                       
                                      </div>
                                      <div class="col-6">
                                      <div class="mb-3">
                          <label for="select" class="form-label">Meals</label>
                          <select name="meals" class="selectbox" data-validation="required">
                              <option value="">---Select---</option>
                              <?php foreach($meals_type as $raw){?>
                              <option value="<?=$raw->hotel_meal_id;?>">
                              <?=$raw->hotel_meal_type_name ;?></option>
                                <?php } ?>
                          </select>    
							  
						          </div>
                                      <div class="mb-3">
                                        <label for="title1" class="form-label">Landmark </label>
                                    
                                                <input type="text" name="hotel_landmark" id="hotel_landmark" class="form-control" placeholder="English"value=" <?=set_value('hotel_landmark'); ?>" data-validation="required">
                                                <?php echo form_error('hotel_landmark', '<div class="error">', '</div>'); ?>
                                        
                                    
                                                    
                                    </div>
                                      <div class="mb-3">
                                        <label for="title1" class="form-label">Distance From Landmark </label>
                                    
                                                <input type="text" name="hotel_distance_landmark" id="hotel_distance_landmark" class="form-control" placeholder="English"value=" <?=set_value('hotel_distance_landmark'); ?>" data-validation="required">
                                                <?php echo form_error('hotel_distance_landmark', '<div class="error">', '</div>'); ?>
                                        
                                    
                                                    <?php echo form_error('hotel_distance_landmark', '<div class="error">', '</div>'); ?>
                                    </div>

                                      <div class="mb-3">
                                        <label for="title1" class="form-label">Distance From Doha </label>
                                    
                                                <input type="text" name="hotel_distance_doha" id="hotel_distance_doha" class="form-control" placeholder="English"value=" <?=set_value('hotel_distance_doha'); ?>" data-validation="required">
                                                <?php echo form_error('hotel_distance_doha', '<div class="error">', '</div>'); ?>
                                        
                                    
                                                  
                                    </div>
<!-------------------------Neighbourhood---------------------------------->
                                    <div class="mb-3">
                                  <label for="select" class="form-label">Neibourhood</label>
                                     <div class="input-group" id="dynamic-form-n">
                                         
                                    
                                             <input type="text" name="neibourhood_eng[]" placeholder="Enter English"  class="form-control" data-validation="required">
                                        <input type="text" name="neibourhood_arab[]" placeholder="Enter Arabic"  class="form-control" data-validation="required">
                                        <button type="button" class="add-btn-n">+</button>
                                       
                                    </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                    <label for="name" class="form-label">Multiple Images</label>
									            <input type="file" name="userfile1[]" multiple="multiple" class="form-control" >
                                   
                          </div>
								 
            <!-----------------------------policies-------------------->
                                     
            <div class="mb-3">	
                        
                        <label for="name" class="form-label">Rating </label>     
                          <input type="text" name="HotelRating" id="HotelRating" class="form-control" placeholder="Map."value=" <?=set_value('Map'); ?>" data-validation="required">
                          <?php echo form_error('HotelRating', '<div class="error">', '</div>'); ?>   
                   </div>  

                  
                        
                     

                         <div class="mb-3">
                                    <label for="price" class="form-label"><?=$this->lang->line('maximum_booking_count') ?></label>
                                   
                                            <input type="number" name="max_count" id="max_count" class="form-control" placeholder="<?=$this->lang->line('maximum_booking_count') ?>"  value="<?php echo set_value('max_count'); ?>" data-validation="required" >
                                       
                                    <?php echo form_error('max_count', '<div class="error">', '</div>'); ?>
                                </div>
                                
                              </div>
                              <div class="mb-3">
                            <div class="row">
                            <div class="col">
                                      <label for="name" class="form-label">Address English</label>
                                      <textarea  name="address_eng" class="form-control" data-validation="required"><?php echo set_value('address_eng'); ?></textarea>
									 
												<?php echo form_error('address_eng', '<div class="error">', '</div>'); ?>
                                      </div>
                                  
                            <div class="col">
                                      <label for="name" class="form-label">Address Arabic</label>
                                      <textarea  name="address_arab" class="form-control" data-validation="required"><?php echo set_value('address_arab'); ?></textarea>
									 
												<?php echo form_error('address_arab', '<div class="error">', '</div>'); ?>
                  
                                  </div>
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
/*------------------------Neighbourhood----------------------------*/
  document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('dynamic-form-n');

    form.addEventListener('click', function(e) {
        if (e.target.classList.contains('add-btn-n')) {
            addInputN();
        } else if (e.target.classList.contains('delete-btn-n')) {
            deleteInputN(e.target);
        }
    });

    function addInputN(button) {
        const inputGroup = document.createElement('div');
        inputGroup.className = 'input-group';
        inputGroup.innerHTML = `
           <input type="text" name="neighbourhood_eng[]" placeholder="Enter text" class="form-control" data-validation="required">
                                               <input type="text" name="neighbourhood_arab[]" placeholder="Enter text" class="form-control" data-validation="required">
                                                <button type="button" class="delete-btn-n">−</button>
        `;
        form.appendChild(inputGroup);
    }

    function deleteInputN(button) {
        button.parentElement.remove();
    }

});
  /*-----------------------features----------------------*/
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
           <input type="text" name="features_eng[]" placeholder="Enter text" class="form-control" data-validation="required">
                                               <input type="text" name="features_arab[]" placeholder="Enter text" class="form-control" data-validation="required">
                                                <button type="button" class="delete-btn">−</button>
        `;
        form.appendChild(inputGroup);
    }

    function deleteInput(button) {
        button.parentElement.remove();
    }

});</script>



<main class="col-10 ">
<style>
 /* Dropdown Button */
.dropbtn {
  background-color:  #e5e3e3;
  color: black;
  padding: 16px;
  font-size: 16px;
  border: none;
}

/* The container <div> - needed to position the dropdown content */
.dropdown {
  position: relative;
  display: inline-block;
}

/* Dropdown Content (Hidden by Default) */
.dropdown-content {
  display: none;
  position: absolute;
  background-color: #f1f1f1;
  min-width: 160px;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  z-index: 1;
}

/* Links inside the dropdown */
.dropdown-content a {
  color: black;
  padding: 12px 16px;
  text-decoration: none;
  display: block;
}

/* Change color of dropdown links on hover */
.dropdown-content a:hover {background-color: #ddd;}

/* Show the dropdown menu on hover */
.dropdown:hover .dropdown-content {display: block;}

/* Change the background color of the dropdown button when the dropdown content is shown */
.dropdown:hover .dropbtn {background-color:  #d5d4d4;} 

legend {
    font-weight: bold;
    font-size: 1.2em;
    color: #4CAF50;
}

/* Styling the labels and inputs */
label {
    display: block;
    margin: 10px 0 5px;
}

input
input {
    width: 100%;
    padding: 8px;
    margin: 5px 0 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    width:60%;
}
fieldset {
    border: 2px solid #d5d4d4; /* Green border */
    border-radius: 5px; /* Rounded corners */
    padding: 10px;
    margin: 20px 0;
}
</style>

<script src="//ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js">
    </script>


<?php 
$no_of_days=$package_row->day_duration;

$count=0;
if (!empty($activity_arr) && is_array($activity_arr)) { 
    $count = count($activity_arr);
    $initialCounterValue = $no_of_days + 1; 
}
else{
    $initialCounterValue = 1;
}

if (isset($package_id)) {
    $holiday_package_id = $package_id;
}
?>
<?=$this->load->view('holiday/top_menu');?>
          <div class="page-body">
  
              
               <div class="page-head">
                  <h2 class="float-start">Holiday Package Activities</h2>
                  <div class="float-end"><a class="btns back-btn" href="<?php echo site_url('holiday_package');?>"><i class="lni lni-arrow-left"></i>Back</a></div>
       
              </div>
              <?php 
					  if($this->session->flashdata('success_msg')){?>
					<div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  } ?>
					
              <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url("holiday_package/activity_update");?>"  class="form-horizontal">
                        <div class="page-content">
                            <div class="form-box">
                            
                            <div class="mb-3">
                            <!-- <button id="rowAdder" type="button" class="btn btn-dark">
                         <span class="bi bi-plus-square-dotted"></span> ADD 
                    </button> -->
                            <div id="newinput">
                            <div id="row">
                                <div class="row">
                               
                                 <?php 
                        
                                 if(!empty($no_of_days)){
                                for($i=0; $i<$no_of_days; $i++){ 

                                  
                                    if (isset($activity_arr[$i])) {
                                        $row = $activity_arr[$i];
                                    } else {
                                        $row = []; 
                                    }

                                    $holiday_activity_title = $row->holiday_activity_title ?? '';
                                    $hotel_name= $row->holiday_hotel_name ?? '';
                                    $holiday_hotel_star=$row->holiday_hotel_star ?? '';
                                    $holiday_hotel_location=$row->holiday_hotel_location ?? '';
                                    $holiday_hotel_address=$row->holiday_hotel_address ?? '';
                                    $holiday_activity_remarks=$row->holiday_activity_remarks ?? '';
                                    $holiday_activity_names=$row->holiday_activity_names ?? '';
                    if(!empty($row->holiday_activity_desc)){
                        $desc_arr = json_decode($row->holiday_activity_desc, true);
                    }
                                    $holiday_activity_desc_eng= $desc_arr['english'] ?? '';
                                    $holiday_activity_desc_arab= $desc_arr['arabic'] ?? '';
                                    ?>
                                 <div class="row">
                       
                          <fieldset>
                                <legend>Day<?=$i+1?></legend>
                                 <div class="row">
                                 <div class="col">
                            <label for="hotelName" class="form-label">Title</label>
                            <input type="text" class="form-control m-input" name="holiday_activity_title[]" value="<?=$holiday_activity_title?>" id="holiday_activity_title">
                        </div>
                        <div class="col">
                            <label for="hotelName" class="form-label">Hotel name</label>
                            <input type="text" class="form-control m-input" name="hotelName[]" value="<?=$hotel_name?>" >
                        </div>
                        <div class="col">
                            <label for="hotelStar" class="form-label">Hotel Star</label>
                            <input type="text" class="form-control m-input" name="hotelStar[]" value="<?=$holiday_hotel_star?>" >
                        </div>
                           <div class="col">
                            <label for="activity" class="form-label">Image</label>
                            <input class="form-control m-input" name="holiday_activity_image[]"  type="file">
                            <?php if(!empty($row->holiday_activity_image)){?>
                            <img src="<?=base_url()?>../b2c/dev/uploads/holiday/activities/<?=$row->holiday_activity_image?>" width="50px;" height="50px;">
                             <input type="hidden"  name="old_holiday_activity_image[]" value="<?=$row->holiday_activity_image?>">
                                <?php }?>
                            </div>
                        </div>
                        <div class="row">
                        <div class="col">
                            <label for="location" class="form-label">Location</label>
                            <input type="text" class="form-control m-input" name="location[]" value="<?=$holiday_hotel_location?>"  >
                        </div>
                         <div class="col">
                            <label for="location" class="form-label">Address</label>
                            <input type="text" class="form-control m-input" name="holiday_hotel_address[]" value="<?=$holiday_hotel_address?>"  >
                        </div>
                          <div class="col">
                            <label for="activity" class="form-label">Remarks</label>
                            <textarea class="form-control m-input" name="holiday_activity_remarks[]" id="holiday_activity_remarks"><?=$holiday_activity_remarks?></textarea>
                        </div>
                          </div>
                       
                            <div class="row">
                            <div class="col">
                                <label for="activity" class="form-label">Activity</label>
                                <textarea class="form-control m-input" name="activity[]" ><?=$holiday_activity_names?></textarea>
                            </div>
                                <div class="col">
           
                                        <label for="activity" class="form-label">Description English</label>
                                        <textarea class="form-control m-input" name="holiday_activity_desc_eng[]" ><?=$holiday_activity_desc_eng?></textarea>
                       
                                </div>
                                 <div class="col">
                                     
                                        <label for="activity" class="form-label">Description Arabic</label>
                                        <textarea class="form-control m-input" name="holiday_activity_desc_arab[]" ><?=$holiday_activity_desc_arab?></textarea>
                       
                                </div>
                            </div>
                                </fieldset>
                              
                             <?php   }
                               }
                               else{
                                echo 'There is no Activities!';
                               }?>
                        </div>
                    </div>
                              </div>
                   </div>
                   	 <div class="modal-footer">
                            <input type="hidden" value="<?=$holiday_package_id?>" name="pri_key">
								<button type="submit" class="submit-primary">Save</button>
								
									</form>	
							            </div>
                    
                </div>

							 
</div>
              </div>
              </div>
             
              </div>
      </main>
    </div>
   
    <script>
    function removeTinyMCE(selector) {
    if (tinymce.get(selector)) { 
        tinymce.get(selector).remove(); 
    }
}
$(document).ready(function() {
    $('form').submit(function(e) {
        var isValid = true;

        $('input[name="hotelName[]"]').each(function() {
            if ($(this).val() === '') {
                isValid = false;
                alert('Please fill out all hotel names.');
                return false; // Break the loop
            }
        });
        $('input[name="hotelStar[]"]').each(function() {
            if ($(this).val() === '') {
                isValid = false;
                alert('Please fill out all hotel Star.');
                return false; // Break the loop
            }
        });


        $('input[name="holiday_hotel_address[]"]').each(function() {
            if ($(this).val() === '') {
                isValid = false;
                alert('Please fill out all hotel Address.');
                return false; // Break the loop
            }
        });
        $('input[name="location[]"]').each(function() {
            if ($(this).val() === '') {
                isValid = false;
                alert('Please fill out all hotel Location.');
                return false; // Break the loop
            }
        });

        $('input[name="activity[]"]').each(function() {
            if ($(this).val() === '') {
                isValid = false;
                alert('Please fill out all hotel Activity.');
                return false; // Break the loop
            }
        });
        $('input[name="holiday_activity_remarks[]"]').each(function() {
            if ($(this).val() === '') {
                isValid = false;
                alert('Please fill out all hotel Remarks.');
                return false; // Break the loop
            }
        });

        $('input[name="holiday_activity_title[]"]').each(function() {
            if ($(this).val() === '') {
                isValid = false;
                alert('Please fill out all activity titles.');
                return false; 
            }
        });

        if (!isValid) {
            e.preventDefault(); 
        }
    });
});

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


        $(document).ready(function() {
         
          let counter = <?php echo $initialCounterValue; ?> ;
         
    $("#rowAdder").click(function () {
        let newRowAdd = `
<div class="row-group mb-3">
   <fieldset>
                                <legend>Day ${counter}</legend>
    <div class="row">
     <div class="col">
            <label for="hotelName" class="form-label">Title</label>
            <input type="text" class="form-control m-input" name="holiday_activity_title[]" value="" id="holiday_activity_title">
        </div>
        <div class="col">
            <label for="hotelName" class="form-label">Hotel name</label>
            <input type="text" class="form-control m-input" name="hotelName[]" value="" >
        </div>
        <div class="col">
            <label for="hotelStar" class="form-label">Hotel Star</label>
            <input type="text" class="form-control m-input" name="hotelStar[]" value="" >
        </div>
        <div class="col">
            <label for="activity" class="form-label">Image</label>
            <input class="form-control m-input" name="holiday_activity_image[]" type="file">
            <img src="<?=base_url()?>../b2c/dev/uploads/holiday/activities/" width="50px;" height="50px;">
            <input type="hidden" name="old_holiday_activity_image[]" value="">
        </div>
    </div>
    <div class="row">
        <div class="col">
            <label for="location" class="form-label">Location</label>
            <input type="text" class="form-control m-input" name="location[]" value="" >
        </div>
        <div class="col">
            <label for="location" class="form-label">Address</label>
            <input type="text" class="form-control m-input" name="holiday_hotel_address[]" value="" >
        </div>
        <div class="col">
            <label for="activity" class="form-label">Remarks</label>
            <textarea class="form-control m-input" name="holiday_activity_remarks[]" id="holiday_activity_remarks"></textarea>
        </div>
    </div>
   
    <div class="row">
    <div class="col">
            <label for="activity" class="form-label">Activity</label>
            <textarea class="form-control m-input" name="activity[]"></textarea>
        </div>
        <div class="col">
            <label for="activity" class="form-label">Description English</label>
            <textarea class="form-control m-input" name="holiday_activity_desc_eng[]"></textarea>
        </div>
        <div class="col">
            <label for="activity" class="form-label">Description Arabic</label>
            <textarea class="form-control m-input" name="holiday_activity_desc_arab[]"></textarea>
        </div>
    </div>
    <div class="col mt-2">
        <button class="btn btn-danger delete-row" type="button">
            <i class="bi bi-trash"></i> Delete
        </button>
    </div>
</div>
`;

$('#newinput').append(newRowAdd);
counter++;
    });
      // Delete row function
      $(document).on('click', '.delete-row', function () {
            $(this).closest('.row-group').remove();
        });
    });     



 function validateImageUploads() {
            const inputs = document.getElementsByName('holiday_activity_image[]');
            let validImagesCount = 0;

            for (let i = 0; i < inputs.length; i++) {
                if (inputs[i].files.length > 0) {
                    validImagesCount++;
                }
            }

            if (validImagesCount !== 2) {
                alert('Please upload exactly two images.');
                return false;
            }

            return true;
        }
    </script>

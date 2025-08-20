
<main class="col-10 ">

          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start"><?=$this->lang->line('add'); ?> <?=$this->lang->line('event'); ?></h2>
                  <div class="float-end"><a class="btns back-btn" href="<?php echo site_url("events");?>"><i class="lni lni-arrow-left"></i><?=$this->lang->line('back') ?></a></div>
       
              </div>
              <?php 
					  if($this->session->flashdata('success_msg')){?>
					    <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  }
              
               if($this->session->flashdata('error_msg')){?>
                 <div style="color:red"><?php echo $this->session->flashdata('error_msg');?></div><?php  }
                  ?>
              <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url("events/insert");?>" class="form-horizontal">
                        <div class="page-content">
                            <div class="form-box">
                              <div class="row">
                                <div class="col-6">
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Name </label>
                                    <div class="row">
                                        <div class="col">
                                            <input type="text" name="name_eng" id="name_eng" class="form-control" placeholder="English"value=" <?=set_value('name_eng'); ?>" data-validation="required" >
                                            <?php echo form_error('name_eng', '<div class="error">', '</div>'); ?>
                                        </div>
                                        <div class="col">
                                            <input type="name_arab" name="name_arab" id="title_arab" class="form-control" placeholder="Arabic" value="<?=set_value('name_arab'); ?>" data-validation="required" >
                                            <?php echo form_error('name_arab', '<div class="error">', '</div>'); ?>
                                        </div>
                                    </div>
                       
							        
                                </div>
                                
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Location </label>
                       
                                        <input type="text" name="location" id="location" class="form-control" placeholder="English"value=" <?=set_value('location') ?>" data-validation="required" >
                                        <?php echo form_error('location', '<div class="error">', '</div>'); ?>
                                </div>
                                
                                  <div class="mb-3">
                                    <label for="title1" class="form-label"> Coordinates </label>
                                    <div class="row">
                                        <div class="col">
                                            <input type="text" name="latti" id="latti" class="form-control" placeholder="Lattitude" value="<?=set_value('latti'); ?>" data-validation="required" >
                                            <?php echo form_error('latti', '<div class="error">', '</div>'); ?>
                                        </div>
                                        <div class="col">
                                            <input type="longi" name="longi" id="longi" class="form-control" placeholder="Longittude" value="<?=set_value('longi'); ?>" data-validation="required" >
                                            <?php echo form_error('longi', '<div class="error">', '</div>'); ?>
                                        </div>
                                    </div>
                       
							        
                                </div>
                                <div class="mb-3">
                                    
                                   
							      <label for="select" class="form-label">Type</label>
                                            <?php foreach($event_type as $raw){?>
                                            <input type="checkbox"  name="type[]" value="<?php echo $raw->event_type_name;?>"  ><?php echo $raw->event_type_name;?>
                                           
                                                <?php } ?>

						    </div>
                             
                           <div class="mb-3">
                                    
                                   
							      <label for="select" class="form-label">Category</label>
							     
                                   <select name="category" class="selectbox" data-validation="required">
                                         <option value="">Select Type</option>
                                            <?php foreach($event_category as $raw){?>
                                          
                                           <option value="<?=$raw->event_category_id?>">
                                            <?=$raw->event_category_name;?></option>
                                                <?php } ?>
            						</select>    
                                  
						    </div>

                                <div class="mb-3">
                                
                                        <label for="weblink" class="form-label me-3">Web Link</label>
                                        <input type="text" id="weblink" name="weblink" class="form-control" data-validation="required" >
                                        <?php echo form_error('weblink', '<div class="error">', '</div>'); ?>
                                   
                                </div>
                          
                      
                                <div class="mb-3">
                                    <label for="name"  class="form-label me-3"><?=$this->lang->line('image') ?></label>
									                  <input type="file" name="userfile" class="form-control"  data-validation="required">
                                  </div>
                               
                          <div class="mb-3">
                                <?php $selectedcountry= set_value('scountry') ? set_value('scountry') : '';?>
                                <label for="select" class="form-label">Country</label>
                                <select name="scountry" class="selectbox" data-validation="required" onChange="active(this.value,'<?=base_url('events/selection')?>','div_city','stateselection');">
                                    <option value="">---Country---</option>
                                    <?php foreach($country as $raw){?>
                                    <option value="<?php echo $raw->co_id;?>" <?php if($selectedcountry== $raw->co_id ){ echo 'selected';}?>>
                                    <?php echo $raw->nicename;?></option>
                                    <?php } ?>
                                </select>    
							  
						    </div>
                            <div class="mb-3">
                              
                                <label for="select" class="form-label">City</label>
                                <div id="div_city">
                                <select name="scity" class="selectbox" data-validation="required">
                                <option value="">---Select--</option>
                                   
                                </select>    
                                    </div>
						    </div>
                            
                                    
                                 
                                    
                          
                            <div class="mb-3">
                                   
                                    <div class="row">
                                        <div class="col">
                                            <input type="text" name="fdate" class="form-control datepicker" id="datepick"  placeholder="Start Date" data-validation="required">
                                            <?php echo form_error('fdate', '<div class="error">', '</div>'); ?>
                                        </div>
                                        <div class="col">
                                           <input type="text" name="tdate" class="form-control datepicker" placeholder="End Date" data-validation="required">
                                            <?php echo form_error('tdate', '<div class="error">', '</div>'); ?>
                                        </div>
                                    </div>
                       
							        
                                </div>
                          <div class="row mb-3">
                                
                                    <div class="col-md-6 d-flex align-items-center">
                                        <label for="price_type" class="form-label me-3">Time</label>
                                        <input type="time" id="time" name="time" class="form-control" data-validation="required">
                                        <?php echo form_error('time', '<div class="error">', '</div>'); ?>
                                    </div>
                                </div>
                              
                                <div class="mb-3">
                                    <label for="title1" class="form-label">  </label>
                                    <input type="radio" name="day_type" value="weekend"  data-validation="required">
                                        Weekend &nbsp; <input type="radio" name="day_type" value="not_weekend">
                                        Weekdays
                                   
                                        <?php echo form_error('day_type', '<div class="error">', '</div>'); ?>
                           
                                </div>
                          </div>
 <div class="mb-3">
                          
                                      <label for="name" class="form-label">Description English</label>
                                      <textarea  name="description_eng" class="form-control"  data-validation="required"><?php echo set_value('description_eng'); ?></textarea>
									 
												<?php echo form_error('description_eng', '<div class="error">', '</div>'); ?>
                                      </div>
                                  
                              <div class="mb-3">
                                      <label for="name" class="form-label">Description Arabic</label>
                                      <textarea  name="description_arab" class="form-control"  data-validation="required" ><?php echo set_value('description_arab'); ?></textarea>
									 
												<?php echo form_error('description_arab', '<div class="error">', '</div>'); ?>
                  
                                  </div>
                          <div class="modal-footer">
                          
								<button type="submit" class="submit-primary">Save</button>
							</div>
                                      </div>
                                     
                                    
						
							</form>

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
    function displayFileName() {
        const input = document.getElementById('userfile');
        const fileName = input.files[0]?.name || '';
        document.getElementById('file-name').textContent = fileName ? `Selected file: ${fileName}` : '';
    }

  
document.getElementById('timeForm').addEventListener('submit', function(event) {
        event.preventDefault();
        
        // Get the time value
        let timeValue = document.getElementById('time').value;

        // Append ":00" for seconds
        timeValue += ":00";
        
        console.log("Selected Time (HH:MM:SS):", timeValue);
        // You can use `timeValue` to send it to a server or display on the page
    });
</script>



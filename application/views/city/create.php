
<main class="col-10 ">

          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start">Add City</h2>
                  <div class="float-end"><a class="btns back-btn" href="<?php echo site_url('country/index/city');?>"><i class="lni lni-arrow-left"></i>Back</a></div>
       
              </div>
              <?php 
					  if($this->session->flashdata('success_msg')){?>
					    <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  }
              
               if($this->session->flashdata('error_msg')){?>
                 <div style="color:red"><?php echo $this->session->flashdata('error_msg');?></div><?php  }
                  ?>
              <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url("country/add");?>" class="form-horizontal" id="cityForm">
              <div id="message-box"></div>
              <div class="page-content">
        <div class="form-box">
            <div class="row">
                <div class="col-6">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="City Name" value="<?= set_value('name'); ?>">
                        <div class="error" id="name_error"></div> <!-- Error for name -->
                    </div>

                    <div class="mb-3">
                        <label for="country_id" class="form-label">Country</label>
                        <select name="country_id" id="country_id" class="form-control"  onChange="active(this.value,'<?=site_url('country/selection')?>','txtmsg1','stateselection');">
                            <option value="">Select Country</option>
                            <?php foreach($country as $row) { ?>
                                <option value="<?= $row->co_id ?>"><?= $row->name ?></option>
                            <?php } ?>
                        </select>
                        <div class="error" id="country_error"></div> <!-- Error for country -->
                    </div>     

                    <div class="mb-3">
									<label for="select" class="form-label">State</label>
							  
									<div id="txtmsg1">
									 <select name="sstate" class="selectbox" data-validation="required" >
									  <option value="0">Select State</option>
									 </select>
									 </div>
							  </div>
                </div>
 <div class="mb-3">
                                    <label for="name" class="form-label">Image</label>
									                  <input type="file" name="userfile" class="form-control">
                                  </div>
                <div class="modal-footer">
                    <input type="hidden" name="type" value="city">
                    <button type="submit" class="submit-primary btn btn-primary">Save</button>
                </div>
            </div>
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

  $(document).ready(function() {
    $('#cityForm').on('submit', function(e) {
        e.preventDefault();

        var formData = new FormData(this);

        $('#name_error').text('');
        $('#country_error').text('');
        $('#state_error').text('');
        $('#message-box').html('');

        $.ajax({
            url: "<?php echo site_url('country/add'); ?>", 
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function(response) {
                if (response.status == 'success') {
                    $('#message-box').html('<div class="alert alert-success">' + response.message + '</div>');
                    setTimeout(function() {
                        $('#message-box').fadeOut('slow', function() {
                            $(this).html('').show();  
                        });
                    }, 2000);
                } 
                else if (response.status == 'error') {
                    $('#message-box').html('<div class="alert alert-danger">' + response.message + '</div>');
                    setTimeout(function() {
                        $('#message-box').fadeOut('slow', function() {
                            $(this).html('').show();  
                        });
                    }, 2000);
                

                } else {
                    $('#message-box').html('<div class="alert alert-danger">Error adding city! Please check the form.</div>');
                    
                    if (response.errors.name) {
                        $('#name_error').text(response.errors.name);
                    }
                    if (response.errors.country_id) {
                        $('#country_error').text(response.errors.country_id);
                    }
                    if (response.errors.state_id) {
                        $('#state_error').text(response.errors.state_id);
                    }
                }
            },
            error: function(xhr, status, error) {
                $('#message-box').html('<div class="alert alert-danger">An error occurred while submitting the form. Please try again.</div>');
            }
        });
    });
});
        </script>
  




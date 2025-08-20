
<main class="col-10 ">

          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start">Add Country</h2>
                  <div class="float-end"><a class="btns back-btn" href="<?php echo site_url('country/index/country');?>"><i class="lni lni-arrow-left"></i>Back</a></div>
       
              </div>
              <div id="message-box"></div>
              <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url("country/update");?>" id="countryForm" class="form-horizontal">
                        <div class="page-content">
                            <div class="form-box">
                              <div class="row">
                                <div class="col-6">
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Name </label>
                       
                                        <input type="text" name="country_name" id="country_name" class="form-control" placeholder="English"value=" <?=set_value('country_name') ? set_value('country_name'): $row->name ?>" >
                                        <?php echo form_error('country_name', '<div class="error">', '</div>'); ?>
                                </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"> Nice name </label>
                       
                                        <input type="text" name="country_nicename" id="country_nicename" class="form-control" placeholder="English"value=" <?=set_value('country_nicename') ? set_value('country_nicename') : $row->nicename ?>" >
                                        <?php echo form_error('country_nicename', '<div class="error">', '</div>'); ?>
                                </div>
                                    </div>
                           

                          </div>

                            
                                      </div>
                                     
                                    
						  <div class="modal-footer">
                            <input type="hidden" name="id" value="<?=$table_row->co_id?>">
                            <input type="hidden" name="type" value="country">
								<button type="submit" class="submit-primary">Save</button>
							</div>
							</form>

              </div>
              </div></div>
      </main>
    </div>
  

    <script>
  $(document).ready(function() {
    $('#countryForm').on('submit', function(e) {
        e.preventDefault(); 

        var formData = new FormData(this); 

        // Clear previous error messages
        $('#country_name_error').text('');
        $('#country_nicename_error').text('');
        $('#message-box').html('');

        $.ajax({
            url: "<?php echo site_url('country/update'); ?>", 
            type: 'POST',
            data: formData,
            contentType: false, 
            processData: false, 
            dataType: 'json', 
            success: function(response) {
                $('#message-box').html('');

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
                } 
                else {
                    $('#message-box').html('<div class="alert alert-danger">Error adding country! Please correct the errors below.</div>');
                    
                    if (response.errors) {
                        if (response.errors.country_name) {
                            $('#country_name_error').text(response.errors.country_name);
                        }
                        if (response.errors.country_nicename) {
                            $('#country_nicename_error').text(response.errors.country_nicename);
                        }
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


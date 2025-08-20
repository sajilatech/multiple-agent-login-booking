
<main class="col-10 ">

          <div class="page-body">
  
              <div class="page-head">
                  <h2 class="float-start">Edit City</h2>
                  <div class="float-end"><a class="btns back-btn" href="<?php echo site_url('country/index/city');?>"><i class="lni lni-arrow-left"></i>Back</a></div>
       
              </div>
              <div id="message-box"></div>
              <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url("country/update");?>" class="form-horizontal" id="cityForm">
              <div id="message-box"></div>
              <div class="page-content">
        <div class="form-box">
            <div class="row">
                <div class="col-6">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="City Name" value="<?= set_value('name') ? set_value('name') : $row->name?>">
                        <div class="error" id="name_error"></div> 
                    </div>

                    <div class="mb-3">
    <label for="country_id" class="form-label">Country</label>
    <select name="country_id" id="country_id" class="form-control"  onChange="active(this.value,'<?=site_url('country/selection')?>','txtmsg1','stateselection');">
        <option value="">Select Country</option>
        <?php foreach($country as $r) { ?>
            <option value="<?= $r->co_id ?>" <?php if($selected_country == $r->co_id){ echo 'selected';}?>><?= $r->name ?></option>
        <?php } ?>
    </select>
    <div class="error" id="country_error"></div>
</div>

<div class="mb-3">
    <label for="state_id" class="form-label">State</label>
    <div id="txtmsg1">
    <select name="sstate" id="sstate" class="form-control">
        <option value="">Select State</option>
        <?php foreach($state as $r) { ?>
            <option value="<?= $r->id ?>" <?php if($selected_state == $r->id){ echo 'selected';}?>><?= $r->name ?></option>
        <?php } ?>
    </select>
        </div>
    <div class="error" id="state_id_error"></div>
</div>
  <div class="mb-3">
                                    <label for="name" class="form-label">Image</label>
									                  <input type="file" name="userfile" class="form-control">
									                  <?php if(!empty($row->images)){?>
                                    <img src="<?=base_url()?>../b2c/dev/uploads/city/<?=$row->images;?>" width="100" height="100" alt="">
                                    <?php }else {?>
                                      <img src="<?=base_url()?>../b2c/dev/uploads/city/default.jpg" width="100" height="100" alt="">
                                   <?php }?>
                                    
                                    <input type="hidden" name="image" value="<?php echo $row->images;?>">
                                  </div>

                </div>

                <div class="modal-footer">
                    <input type="hidden" name="type" value="city">
                    <input type="hidden" name="id" value="<?=$row->ci_id?>">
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
            success: function(resp){ 
                $("#"+div).html(resp);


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
            url: "<?php echo site_url('country/update'); ?>", 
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
  




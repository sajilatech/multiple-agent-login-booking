
<main class="col-10 ">
    <div class="page-body">
        <div class="page-head">
            <h2 class="float-start">Add State</h2>
            <div class="float-end"><a class="btns back-btn" href="<?php echo site_url('country/index/state');?>"><i class="lni lni-arrow-left"></i>Back</a></div>
        </div>

        <div id="message-box"></div> 

        <form role="form" method="post" id="stateForm" action="<?php echo site_url("country/update");?>" class="form-horizontal">
            <div class="page-content">
                <div class="form-box">
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-3">
                                <label for="title1" class="form-label"> Name </label>
                                <input type="text" name="name" id="name" class="form-control" placeholder="English" value="<?= set_value('name') ? set_value('name') : $row->name ?>">
                                <div class="error" id="name_error"></div> <!-- Error display for Name -->
                            </div>

                            <div class="mb-3">
                                <label for="country_id" class="form-label">Country</label>
                                <select name="country_id" id="country_id" class="form-control">
                                    <?php foreach($country as $r){ ?>
                                        <option value="<?= $r->co_id ?>" <?php if($r->co_id == $selected_country){ echo 'selected';}?>>
                                            <?= $r->name ?>
                                        </option>
                                    <?php } ?>
                                </select>
                                <div class="error" id="country_id_error"></div> 
                            </div>
                        </div>
                        
                        <div class="modal-footer">
                        <input type="hidden" name="id" value="<?=$row->id?>">
                            <input type="hidden" name="type" value="state">
                            <button type="submit" class="submit-primary">Save</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</main>
    </div>
    <script>
 
$(document).ready(function() {
    $('#stateForm').on('submit', function(e) {
        e.preventDefault();

        var formData = new FormData(this);

        $('#name_error').text('');
        $('#country_id_error').text('');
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
                } 
                else {
                    $('#message-box').html('<div class="alert alert-danger">Error adding state! Please correct the errors below.</div>');
                    
                    if (response.errors) {
                        if (response.errors.name) {
                            $('#name_error').text(response.errors.name);
                        }
                        if (response.errors.country_id) {
                            $('#country_id_error').text(response.errors.country_id);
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
  




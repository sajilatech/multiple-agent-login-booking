<div class="clearfix"></div>
<div class="ox-dashboard">

    <main class="col-12 ">
        <!-- Main Content -->
        <div class="container ">
            <div class="row align-items-center mb-3">
                <div class="col-md-6 d-flex align-items-center">
                    <div class="page-head mb-0">
                        <h2 class="mb-0">Add <?= ucfirst($user_type) ?></h2>
                    </div>
                </div>
                <div class="col-md-6 d-flex justify-content-end align-items-center">
                    <a href="<?php echo site_url('taxation'); ?>">
                        <button class="btn btn-outline">
                            <i class="fa fa-chevron-left"></i>
                        </button>
                    </a>
                </div>
            </div>
            <div class="clearfix"></div>

            <div class="page-body">
                <?php $this->load->view('layout/session_message'); ?>
                <form role="form" method="post" enctype="multipart/form-data"
                    action="<?= site_url("taxation/insert"); ?>" class="form-horizontal">
                    <div class="page-content">
                        <div class="form-box">
                            <div class="row">
                                <div class="col-6">
                                    <div class="mb-3">
                                        <label for="title1" class="form-label"> Percentage </label>

                                        <input type="text" name="percentage" id="percentage" class="form-control"
                                            placeholder="English" value=" <?= set_value('percentage'); ?>"
                                            data-validation="required">
                                        <?php echo form_error('percentage', '<div class="error">', '</div>'); ?>
                                    </div>

                                    <div class="mb-3">
                                        <label for="title1" class="form-label"> Select Modules </label>

                                        <select name="modules" class="form-control">
                                            <option value="">---Select--</option>
                                            <?php foreach ($modules_listing_array as $mod) { ?>
                                                <option value="<?= $mod['id'] ?>"><?= $mod['type'] ?></option>
                                            <?php } ?>
                                        </select>

                                        <?= form_error('modules', '<div class="error">', '</div>'); ?>
                                    </div>
                                    <div class="mb-3">
                                        <label for="title1" class="form-label"> Select Company </label>

                                        <select name="agent_id" class="form-control">
                                            <option value="">---Select--</option>
                                            <?php foreach ($agent_rows as $agent) { ?>
                                                <option value="<?= $agent->agent_id ?>"><?= $agent->agent_name ?></option>
                                            <?php } ?>
                                        </select>

                                        <?= form_error('agent_id', '<div class="error">', '</div>'); ?>
                                    </div>



                                </div>

                            </div>


                        </div>
                        <!-- Buttons -->
                        <div class="d-flex justify-content-end gap-2 mb-3 ">
                            <a href="<?php echo site_url("taxation"); ?>"><button type="button"
                                    class="btn btn-outline-secondary">Cancel</button></a>
                            <button type="submit" class="btn  btn-save oryx-primary">Save</button>
                        </div>
                </form>

            </div>
        </div>
    </main>
</div>

<script>
    function ajax_display(id, url, div) {
        $.ajax({
            type: 'POST',
            url: url,
            data: { 'by_id': id, 'mod': div },
            dataType: "html",
            success: function (data) {
                $("#div_" + div).html(data);
            },
            error: function (xhr, status, error) {
                console.log("Error: " + error);
            }
        });
    }
</script>
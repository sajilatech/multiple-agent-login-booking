<link href="<?= base_url('assets/css/pagination.css') ?>" rel="stylesheet">
<style>
    .form-box {
        background-color: #adb5bd;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .page-content {
        background-color: #f9f9f9;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }
</style>
<div class="ox-dashboard">
    <div class="container">
        <main class="col-12 ">
            <?= $this->load->view('activity_category/top_menu'); ?>
            <div class="page-body">

                <div class="page-head">
                    <h2 class="float-start"><?= $menu_name ?></h2>
                    <!-- <div class="float-end"><a class="btns back-btn" href="<?php echo site_url('hotel_onboard'); ?>"><i class="lni lni-arrow-left"></i>Back</a></div> -->

                </div>

                <form role="form" method="post" enctype="multipart/form-data" class="form-horizontal"
                    action="<?= site_url('activity_category/add') ?>">
                    <div class="page-content">
                        <div class="form-box container">
                            <h5 class="form-heading mb-4"><?php echo $this->lang->line('add_new'); ?>
                                <?php echo $this->lang->line('category'); ?>
                            </h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="category_name"
                                            class="form-label"><?php echo $this->lang->line('category'); ?></label>
                                        <input type="text" name="category_name" id="category_name" class="form-control"
                                            placeholder="English" value="<?= set_value('category_name'); ?>">
                                        <?= form_error('category_name', '<div  style="color: red;">', '</div>'); ?>
                                    </div>
                                    <div class="mb-3">
                                        <label for="userfile_feature" class="form-label">Banner</label>
                                        <input type="file" class="form-control" id="userfile_banner"
                                            name="userfile_banner" data-validation-allowing="<?= $allowed_types ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label for="userfile_feature" class="form-label">
                                            <?= $this->lang->line('featured_image') ?></label>
                                        <input type="file" class="form-control" id="featured_image"
                                            name="featured_image" data-validation-allowing="<?= $allowed_types ?>">
                                        <span id="featured_errorMsg" style="color: red;"></span>
                                    </div>

                                    <div class="mb-3">
                                        <label for="userfile_icon" class="form-label"><?= $this->lang->line('image') ?>
                                            icons
                                        </label>
                                        <input type="file" class="form-control" id="userfile_icon" name="userfile_icon"
                                            data-validation-allowing="<?= $allowed_icons ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label for="userfile_icon" class="form-label"><?= $this->lang->line('image') ?>
                                            icons
                                            Dark</label>
                                        <input type="file" class="form-control" id="userfile_icon2"
                                            name="userfile_icon2" data-validation-allowing="<?= $allowed_icons ?>">
                                    </div>

                                    <!-- Save Button -->
                                    <div class="mb-3">
                                        <input type="hidden" name="type" value="category">
                                        <button type="submit"
                                            class="submit-primary"><?= $this->lang->line('save'); ?></button>
                                        <!--onclick="my_submit('category')"-->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <div id="updateResult"></div>
                <?php
                if ($this->session->flashdata('success_msg')) { ?>
                    <div style="color:green"><?php echo $this->session->flashdata('success_msg'); ?></div><?php }

                if ($this->session->flashdata('error_msg')) { ?>
                    <div style="color:red"><?php echo $this->session->flashdata('error_msg'); ?></div><?php }
                ?>
                <div class="page-content" id="filter-table">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th><?= $this->lang->line('add_new'); ?></th>
                                <th><?= $this->lang->line('category'); ?></th>

                                <th><?= $this->lang->line('created_date'); ?></th>
                                <th><?= $this->lang->line('status'); ?></th>
                                <th><?= $this->lang->line('actions'); ?></th>
                            </tr>
                        </thead>
                        <tbody>


                            <?php if (!empty($table_rows)) {
                                $i = 1;
                                foreach ($table_rows as $row) {
                                    ?>
                                    <tr>
                                        <td><?= $i; ?></td>


                                        <td id="category_<?= $row->activity_category_id ?>"><?= $row->activity_category_name ?>
                                        </td>

                                        <td><?= $row->activity_category_created_at; ?></td>

                                        <td><?php if ($row->activity_category_status == 1) { ?>
                                                <div class="btn btn-sm btn-success"><?= $this->lang->line('active'); ?></div>
                                            <?php } else { ?>
                                                <div class="btn btn-sm btn-danger"><?= $this->lang->line('inactive'); ?></div>
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <button class="btn btn-green dropdown-toggle" type="button"
                                                    id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <?= $this->lang->line('actions'); ?>
                                                </button>
                                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                    <?php if ($row->activity_category_status == 1) { ?>
                                                        <li><a class="dropdown-item"
                                                                href="<?php echo site_url("activity_category/status/" . $row->activity_category_id . "/1/category"); ?>"><?= $this->lang->line('deactivate'); ?></a>
                                                        </li>
                                                    <?php }
                                                    if ($row->activity_category_status == 0) { ?>
                                                        <li><a class="dropdown-item"
                                                                href="<?php echo site_url("activity_category/status/" . $row->activity_category_id . "/0/category"); ?>"><?= $this->lang->line('activate'); ?></a>
                                                        </li>
                                                    <?php } ?>
                                                    <li><a class="dropdown-item"
                                                            href="<?php echo site_url("activity_category/edit_category/" . $row->activity_category_id . "/category"); ?>"><?= $this->lang->line('edit'); ?></a>
                                                    </li>
                                                    <li><a class="dropdown-item"
                                                            onclick="return confirm('Are you sure to delete this row?')"
                                                            href="<?= site_url('activity_category/drop/' . $row->activity_category_id . '/category') ?>"><?= $this->lang->line('drop'); ?></a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php $i++;
                                }
                            } else {
                                echo "There is no data Found! ";
                            } ?>
                        </tbody>
                    </table>
                    <div class="bottom-container">
                        <div class="pagination" id="ajax_pg"><?php echo $links; ?></div>
                    </div>
                </div>
        </main>
    </div>
</div>
<script>
    //   function validation(){ alert("validation");
    //       let featured_image = $("#featured_image").val();
    //       if (featured_image === "") {
    //             e.preventDefault(); 
    //             $("#featured_errorMsg").text("Image is required.");
    //             return false;
    //         } else {
    //             $("#featured_errorMsg").text(""); 
    //             return true
    //         }
    //   }

    function ajax_edit(url, id, type) {

        $.ajax({

            url: url,
            type: "POST",
            data: { 'pri_id': id, 'type': type },
            dataType: "html",
            success: function (response) {
                $("#" + type + "_" + id).html(response);

            }

        });

    }

    function updateRow(rowId) {
        var categoryName = $("#category_name_" + rowId).val();
        var categoryId = $("#pri_id_" + rowId).val();
        var type = $("#type_" + rowId).val();

        $.ajax({
            url: "<?= site_url('activity_category/update') ?>",
            type: "POST",
            data: {
                'type': type,
                'category_name': categoryName,
                'pri_id': categoryId
            },
            dataType: "json",
            success: function (response) {
                if (response.success) {
                    $("#updateResult").html(`<p>Row ${rowId} updated successfully!</p>`);
                    $("#" + type + "_" + categoryId).html(response.activity_category_name);

                } else {
                    $("#updateResult").html(`<p>Failed to update row ${rowId}: ${response.message}</p>`);
                }
            },
            error: function (xhr, status, error) {

                console.error("Row update failed: " + error);
                $("#updateResult").html(`<p>An error occurred while updating row ${rowId}. Please try again.</p>`);
            }
        });
    }


    $(document).ready(function () {
        paginate();

    });

    function paginate() {
        $(document).on('click', '#ajax_pg a', function (event) {

            event.preventDefault();
            var url = $(this).attr('href');
            $.ajax({
                type: 'get',
                url: url,
                dataType: "html",
                success: function (data) {

                    $("#filter-table").html(data);
                }
            });
        });
    }

</script>
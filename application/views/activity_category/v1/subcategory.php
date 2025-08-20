<style>
    .category-name {
        display: inline-block;
        margin-left: 80px;
    }

    .subcategory-name {
        display: inline-block;
        margin-left: 80px;
    }

    .category-heading,
    .subcategory-heading {
        display: inline-block;
        margin-left: 80px;
    }

    .separator {
        margin: 0 5px;
        /* Adjust spacing between the two headings */
    }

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
<link href="<?= base_url('assets/css/pagination.css') ?>" rel="stylesheet">
<div class="ox-dashboard">
    <div class="container">
    <main class="col-10 ">
        <?php echo $this->load->view('activity_category/top_menu'); ?>
        <div class="page-body">

            <div class="page-head">
                <h2 class="float-start"><?= $menu_name ?></h2>
                <!-- <div class="float-end"><a class="btns back-btn" href="<?php echo site_url('hotel_onboard'); ?>"><i class="lni lni-arrow-left"></i>Back</a></div> -->

            </div>

            <form role="form" method="post" enctype="multipart/form-data" class="form-horizontal">
                <div class="page-content">
                    <div class="form-box container">
                        <h5 class="form-heading mb-4"><?= $this->lang->line('add_new'); ?>
                            <?= $this->lang->line('sub_category'); ?></h5>
                        <div class="row">
                            <div class="col-md-6">
                                <!-- Category Selection -->


                                <div class="mb-3">
                                    <label for="title1" class="form-label"> <?= $this->lang->line('category'); ?>
                                    </label>
                                    <select name="category" id="category" class="selectbox" data-validation="required">
                                        <option value=""><?= $this->lang->line('category'); ?></option>
                                        <?php foreach ($category_rows as $raw) { ?>
                                            <option value="<?php echo $raw->activity_category_id; ?>">
                                                <?php echo $raw->activity_category_name; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                    <span id="categoryError" style="color: red;"></span>
                                    <?= form_error('category', '<div class="error">', '</div>'); ?>

                                </div>
                                <div class="mb-3">
                                    <label for="title1" class="form-label"><?= $this->lang->line('sub_category'); ?>
                                    </label>

                                    <input type="text" name="sub_category_name" id="sub_category_name"
                                        class="form-control" placeholder="English"
                                        value=" <?= set_value('sub_category_name'); ?>">
                                    <span id="subCategoryError" style="color: red;"></span>
                                    <?= form_error('sub_category_name', '<div class="error">', '</div>'); ?>

                                </div>

                                <!-- Save Button -->
                                <div class="mb-3">
                                    <button type="button" class="btn btn-primary"
                                        onclick="my_submit('subcategory')"><?= $this->lang->line('save'); ?></button>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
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
                            <th><?= $this->lang->line('sl_no'); ?></th>
                            <th>
                                <span class="category-heading"><?= $this->lang->line('category'); ?></span>

                                <span class="subcategory-heading"><?= $this->lang->line('category'); ?> </span>
                            </th>
                            <th><?= $this->lang->line('created_date'); ?></th>
                            <th><?= $this->lang->line('status'); ?></th>
                            <th><?= $this->lang->line('actions'); ?></th>
                        </tr>
                    </thead>
                    <tbody>


                        <?php if (!empty($table_rows)) {
                            $i = 1;
                            foreach ($table_rows as $row) {
                                $condi = array('activity_category_id' => $row->activity_category_parent_id);
                                $category_row = get_row_by_id('activity_category', $condi, array('activity_category_name'));

                                ?>
                                <tr>
                                    <td><?= $i; ?></td>


                                    <!-- sub category name -->

                                    <td id="subcategory_<?= $row->activity_category_id ?>">
                                        <span class="category-name"><?= $category_row->activity_category_name ?></span>
                                        <!-- Add spaces between the two values -->
                                        <span class="subcategory-name"><?= $row->activity_category_name ?></span>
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
                                            <button class="btn btn-green dropdown-toggle" type="button" id="dropdownMenuButton"
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                <?= $this->lang->line('actions'); ?>
                                            </button>
                                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <?php if ($row->activity_category_status == 1) { ?>
                                                    <li><a class="dropdown-item"
                                                            href="<?php echo site_url("activity_category/status/" . $row->activity_category_id . "/1/subcategory"); ?>"><?= $this->lang->line('deactivate'); ?></a>
                                                    </li>
                                                <?php } else { ?>
                                                    <li><a class="dropdown-item"
                                                            href="<?php echo site_url("activity_category/status/" . $row->activity_category_id . "/0/subcategory"); ?>"><?= $this->lang->line('active'); ?></a>
                                                    </li>
                                                <?php } ?>
                                                <li><a class="dropdown-item"
                                                        onclick="ajax_edit('<?= site_url('activity_category/edit') ?>','<?= $row->activity_category_id ?>','subcategory');"><?= $this->lang->line('edit'); ?></a>
                                                </li>
                                                <li><a class="dropdown-item"
                                                        onclick="return confirm('Are you sure to delete this row?')"
                                                        href="<?= site_url('activity_category/drop/' . $row->activity_category_id . '/subcategory') ?>"><?= $this->lang->line('drop'); ?></a>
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
    function my_submit(type) {
        var category = $("#category").val().trim();
        var sub_category = $("#sub_category_name").val().trim();
        var isValid = true; // Define isValid before using it

        // Clear previous error messages
        $("#categoryError").text("");
        $("#subCategoryError").text("");

        // Validation Logic
        if (category === "" && sub_category === "") {
            $("#categoryError").text("Category is required.");
            $("#subCategoryError").text("Sub Category is required.");
            isValid = false;
        }
        else if (category === "") {
            $("#categoryError").text("Category is required.");
            isValid = false;
        }
        else if (sub_category === "") {
            $("#subCategoryError").text("Sub Category is required.");
            isValid = false;
        }

        // If validation fails, stop execution
        if (!isValid) {
            return false;
        }

        // AJAX Call if validation passes
        $.ajax({
            url: "<?php echo site_url('activity_category/add'); ?>",
            type: "POST",
            data: {
                'category_id': category,
                'sub_category': sub_category,
                'type': type
            },
            dataType: "json",
            success: function (response) {
                $("#filter-table").html(response);
            },
            error: function (xhr, status, error) {
                console.error("AJAX Error:", error);
            }
        });
    }

    function ajax_edit(url, id, type) {

        $.ajax({

            url: url,
            type: "POST",
            data: { 'pri_id': id, 'type': type },
            dataType: "html",
            success: function (response) {
                $("#" + type + "_" + id).html(response);
                //  $("#category_"+id).html(response);

            }

        });

    }
    function updateRow(rowId) {
        var parent_id = $("#category_" + rowId).val();
        var sub_category_name = $("#sub_category_name_" + rowId).val();
        var type = $("#type_" + rowId).val();

        $.ajax({
            url: "<?= site_url('activity_category/update') ?>",
            type: "POST",
            data: {
                'type': type,
                'parent_id': parent_id,
                'sub_category_name': sub_category_name,
                'pri_id': rowId
            },
            dataType: "json",
            success: function (response) {
                if (response.success) {

                    $("#" + type + "_" + rowId).html(response.html);

                    //  $("#"+type+"_"+rowId).html(response.category_name);

                    $("#updateResult").html(`<p>Row ${rowId} updated successfully!</p>`);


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
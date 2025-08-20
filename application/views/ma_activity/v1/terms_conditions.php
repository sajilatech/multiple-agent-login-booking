<div class="ox-dashboard">
  <!-- Main Content -->
  <div class="container ">
    <div class="row align-items-center mb-3">
      <div class="col-md-6 d-flex align-items-center">
        <div class="page-head mb-0">
          <h2 class="mb-0"><?= $this->lang->line('activity') ?></h2>
        </div>
      </div>
      <div class="col-md-6 d-flex justify-content-end align-items-center">
        <a href="<?php echo site_url("ma_activity"); ?>">
          <button class="btn btn-outline">
            <i class="fa fa-chevron-left"></i>
          </button>
        </a>
      </div>
    </div>
    <div class="clearfix"></div>
    <!-- Main Content -->
    <div class="container ">
      <main class="col-10 ">
        <?= $this->load->view('ma_activity/top_menu'); ?>
        <div class="page-body">
          <?php
          if ($this->session->flashdata('success_msg')) { ?>
            <div style="color:green"><?= $this->session->flashdata('success_msg'); ?></div><?php }

          if ($this->session->flashdata('error_msg')) { ?>
            <div style="color:red"><?= $this->session->flashdata('error_msg'); ?></div><?php }
          ?>
          <form role="form" method="post" enctype="multipart/form-data"
            action="<?= site_url("ma_activity/add_policies"); ?>" class="form-horizontal">
            <div class="page-content">
              <div class="form-box">
                <div class="row">
                  <?php
                  if (!empty($row->terms_conditions) || $row->terms_conditions != NULL) {
                    $terms_arr = json_decode($row->terms_conditions, true);

                  }
                  $terms_arr = $terms_arr ?? [];

                  ?>
                  <div class="col-6">
                    <div class="mb-3">
                      <label for="title1" class="form-label"><?= $this->lang->line('terms_conditions') ?>English</label>


                      <textarea class="form-control" name="terms_eng" data-validation="required">
                                            <?php echo set_value('terms_eng'); ?>
                                            <?= set_value('terms_eng') ?: ($terms_arr['english'] ?? '') ?> 
                                        </textarea>
                    </div>
                    <?= form_error('terms_eng', '<div class="error">', '</div>'); ?>

                  </div>
                  <div class="col-6">
                    <div class="mb-3">
                      <label for="title1" class="form-label"><?= $this->lang->line('terms_conditions') ?>Arabic</label>
                      <textarea class="form-control" name="terms_arab" data-validation="required">
                                            <?= set_value('terms_arab') ?: ($terms_arr['arabic'] ?? '') ?>
                                        </textarea>
                    </div>
                    <?= form_error('terms_arab', '<div class="error">', '</div>'); ?>


                  </div>

                  <div class="d-flex justify-content-end gap-2 mb-3 ">
                    <input type="hidden" name="mod" value="<?= $page; ?>">
                    <input type="hidden" name="activity_id" value="<?= $activity_id ?>">
                    <!-- Buttons -->
                    <a href="<?php echo site_url("ma_activity"); ?>"><button type="button"
                        class="btn btn-outline-secondary">Cancel</button></a>
                    <button type="submit" class="btn  btn-save oryx-primary">Save</button>
                  </div>
          </form>

        </div>
      </main>
    </div>
  </div>
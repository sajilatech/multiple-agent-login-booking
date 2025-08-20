<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <div class="col-md-1">
            </div>
            <div class="col-md-10">
                <div class="nav-tabs-custom">
                    <ul class="nav nav-tabs">
                        <li ><a href="<?php echo site_url('maclient/add_client');?>" >Client Details</a></li>
                        <li ><a href="<?php echo site_url('maclient/add_cpref');?>">Preference</a></li>
                        <li class="active"><a href="<?php echo site_url('maclient/add_cdoc');?>" >Document</a></li>
                    </ul>
                    <div class="tab-content">
                        <div class="box-header"><h3 class="box-title">Document</h3></div>

                        <?php 
                         if($this->session->flashdata('success_msg')){?>
                        <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  } ?>

                        <form role="form" action="<?php echo site_url('maclient/add_cdoc')."/".$cid;?>" enctype="multipart/form-data" method="post">
                        <div class="box-body">
                          <div class="form-group">
                            <label for="exampleInputEmail1">Document Title</label>
                            <input type="text" name="cdoc_title" class="form-control">
                            </div>
                            

                            <div class="form-group">
                             <label for="exampleInputEmail1">Document File</label>
                             <input type="file" name="userfile">
                             </div>
                             </div>
                             <div class="box-footer">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                    </div>
                    <!-- /.tab-content -->
                </div>
                <!-- /.nav-tabs-custom -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </section>
</div>
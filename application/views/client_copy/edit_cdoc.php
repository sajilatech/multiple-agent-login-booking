<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <section class="content">
        <div class="row">
      <div class="col-md-1">
      </div>
      <div class="col-md-10">
        <div class="nav-tabs-custom">
          <ul class="nav nav-tabs" style="background: #9CB9E1;">
          <?php 
                      $cid=$this->uri->segment(3);
          ?>
          <li><a href="<?php echo site_url('maclient/search_client');?>">Search Client</a></li>
            <li class="active"><a href="<?php echo site_url('maclient/edit_client');?>" >Modify Profile</a></li>
            <li><a href="<?php echo site_url('maclient/client_login')."/".$cid;?>">Login History</a></li>
            <li><a href="<?php echo site_url('maclient/view_cenquiry');?>">Client Enquiry</a></li>
          </ul>
          <div class="tab-content">
            <div class="nav-tabs-custom" style="background: #C7D5E8;">
              <?php 
                      $cid=$this->uri->segment(3);
                     /** if ($cid=="")
                      {
                        $ci=$cl;
                      }
                      else
                      {
                        $ci=$cid;
                      }**/
                    ?>
                    <ul class="nav nav-tabs">
                        <li><a href="<?php echo site_url('maclient/edit_client')."/".$cid;?>" >Client Details</a></li>
                        <li><a href="<?php echo site_url('maclient/edit_cpref')."/".$cid;?>" >Preference</a></li>
                        <li class="active"><a href="<?php echo site_url('maclient/edit_cdoc')."/".$cid;?>" >Document</a></li>
                    </ul>
                    <div class="tab-content">  
                        <div class="box-header"><h3 class="box-title">Document</h3></div>

                        <?php 
                         if($this->session->flashdata('success_msg')){?>
                        <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  } ?>

                        <form role="form" action="<?php echo site_url('maclient/edit_cdoc')."/".$cid;?>" enctype="multipart/form-data" method="post">
                        <div class="box-body">
                        <?php foreach($clt ->result() as $raw){?>
                          <div class="form-group">
                            <label for="exampleInputEmail1">Document Title</label>
                            <input type="text" name="cdoc_title" class="form-control" value="<?php echo $raw->client_doc_tittle;?>">
                            </div>
                            

                            <div class="form-group">
                             <label for="exampleInputEmail1">Document File</label><br>
                             <?php $path=base_url();
     $path1=str_replace("/maclient","","$path"); ?>
     <img src="<?php echo $path1; ?>uploads/client/<?php echo $raw->client_doc_file;?>" width="100" height="100" alt="">
                             <input type="file" name="userfile">
                             </div>
                             </div>
                             <input type="hidden" name="cid" value="<?php echo $raw->client_id;?>">
                      <input type="hidden" name="image" value="<?php echo $raw->client_doc_file;?>">
                             <div class="box-footer">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                                <?php } ?>
                    </div>
                    <!-- /.tab-content -->
                </div>
                <!-- /.nav-tabs-custom -->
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
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Main content -->
  <section class="content">
    <!-- Small boxes (Stat box) -->
    <div class="row">
      <div class="col-md-12">
        <div class="nav-tabs-custom" style="background: #9CB9E1;">
          <ul class="nav nav-tabs">
            <li class="dropdown active"><a href="<?php echo site_url("maclient/feedback");?>">Customer Feedback </a></li>
          </ul>
          <div class="tab-content">
            <div class="box-header with-border">
              <h3 class="box-title">Customer Reviews</h3>
            </div>
            <!-- box header-->
            <div class="box-body ">
              <div class="col-md-2">
                <label for="exampleInputEmail1">Attended By (Employee Name)</label>
              </div>
              <div class="col-md-2">
                <label for="exampleInputEmail1">Month</label>
              </div>
              <div class="clearfix"></div>
              <div class="col-md-2">
                <select name="name" id="name" class="form-control" onChange="filtering();">
                  <option value="all">All</option>
                  <?php 
                    $nm=$this->admin_model->get_name("service_review");
                    foreach ($nm as $val) {
                  ?>
                      <option value="<?php echo $val->name; ?>"><?php echo $val->name; ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="col-md-2">
                <select name="month" id="month" class="form-control" onChange="filtering();">
                  <option value="01" <?php if(date('m')=="01"){ ?> selected <?php } ?> >January</option>
                  <option value="02" <?php if(date('m')=="02"){ ?> selected <?php } ?> >February</option>
                  <option value="03" <?php if(date('m')=="03"){ ?> selected <?php } ?> >March</option>
                  <option value="04" <?php if(date('m')=="04"){ ?> selected <?php } ?> >April</option>
                  <option value="05" <?php if(date('m')=="05"){ ?> selected <?php } ?> >May</option>
                  <option value="06" <?php if(date('m')=="06"){ ?> selected <?php } ?> >June</option>
                  <option value="07" <?php if(date('m')=="07"){ ?> selected <?php } ?> >July</option>
                  <option value="08" <?php if(date('m')=="08"){ ?> selected <?php } ?> >August</option>
                  <option value="09" <?php if(date('m')=="09"){ ?> selected <?php } ?> >September</option>
                  <option value="10" <?php if(date('m')=="10"){ ?> selected <?php } ?> >October</option>
                  <option value="11" <?php if(date('m')=="11"){ ?> selected <?php } ?> >November</option>
                  <option value="12" <?php if(date('m')=="12"){ ?> selected <?php } ?> >December</option>
                </select>
              </div>
              <div class="clearfix"></div>
              <br>
              <hr>
              <!-- filtering -->
              <div id="list">
                <table id="example2" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>SL No</th>
                      <th>Customer/Visitors Review</th>
                      <th>Employee Name</th>
                      <th>Remarks</th>
                      <th>Review Date</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $i=1;
                      foreach ($rvw->result() as $key){
                    ?>
                    <tr>
                      <td><?php echo $i++; ?></td>
                      <td><?php 
                        $sm = $key->smily;
                        if ($sm==0){
                          echo "Happy";
                        }elseif ($sm==1){
                          echo "Satisfactory";
                        }elseif ($sm==2){
                          echo "Very Poor";
                        }
                      ?></td>
                      <td><?php echo $key->name; ?></td>
                      <td><?php echo $key->comments; ?></td>
                      <td><?php echo date("d M Y H:i",strtotime($key->date)); ?></td>
                    </tr>
                  <?php } ?>
                  </tbody>
                </table>
              </div>
              <!-- list -->
            </div>
          </div>
          <!-- /.tab-content -->
        </div>
        <!-- /.nav-tabs-custom -->
      </div>
      <!--col-->
    </div>
    <!-- /.row -->
  </section>
  <!-- /.content -->
</div>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script>
  function filtering()
  {
    var name=$("#name").val();
    var month=$("#month").val();

    $.ajax({
      url: "<?php echo site_url('maclient/review_list');?>",
      type: "POST",
      data: {name: name, month: month},
      dataType: "json",
      success: function(response){
        $("#list").html('');
        $("#list").html(response);
      }
    });
  }
</script>
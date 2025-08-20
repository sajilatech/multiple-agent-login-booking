<style type="text/css">
  #main_scrl {
        height:100%;
 }
 #scrl_list {
        overflow-x:scroll;
        height:100%;
        width:100%;
        overflow:none;
 }
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Main content -->
  <section class="content">
    <!-- Small boxes (Stat box) -->
    <div class="row">
      <div class="col-md-12">
        <div class="nav-tabs-custom" style="background: #9CB9E1;">
          <ul class="nav nav-tabs">
            <li class="dropdown active"><a href="<?php echo site_url("ma_dashboard/status_list").'/'.$status;?>">VISA List</a></li>
          </ul>
          <div class="tab-content">
            <div class="box-header with-border">
              <h3 class="box-title">VISA List</h3>
            </div>
            <!-- box header-->
            <div class="box-body ">
              <div class="col-md-2">
                <label for="exampleInputEmail1">VISA Ref. No</label>
                <input type="text" class="form-control" name="visa_ref" id="visa_ref" placeholder="Enter Here" value="" onKeyup="filtering();">
              </div>
              <div class="col-md-2">
                <label for="exampleInputEmail1">Client Name</label>
                <input type="text" class="form-control" name="name" id="name" placeholder="Enter Here" value="" onKeyup="filtering();">
              </div>
              <div class="col-md-2">
                <label for="exampleInputEmail1">VISA Date</label>
                <input type="text" name="date_from" title="date_from" class="form-control" id="datepicker" value="" onChange="filtering();">
              </div>
              <div class="col-md-2">
                <label for="exampleInputEmail1">Applied Date</label>
                <input type="text" name="date_to" title="date_to" class="form-control" id="datepicker1" data-date-end-date="0d" value="" onChange="filtering();">
              </div>
              <div class="col-md-2">
                <label for="exampleInputEmail1">Payment Status</label>
                <select name="payment" id="payment" class="form-control" onChange="filtering();">
                  <option value="all">All</option>
                  <option value="paid">Paid</option>
                  <option value="refund">Refund</option>
                  <option value="refunded">Refunded</option>
                </select>
              </div>
              <div class="col-md-2">
                <label for="exampleInputEmail1">Passenger Name</label>
                <input type="text" class="form-control" name="pass_name" id="pass_name" placeholder="Enter Here" value="" onKeyup="filtering();">
              </div>
              <div class="col-md-2">
                <label for="exampleInputEmail1">Passport Number</label>
                <input type="text" class="form-control" name="pass_no" id="pass_no" placeholder="Enter Here" value="" onKeyup="filtering();">
              </div>
              <div class="col-md-2">
                <label for="exampleInputEmail1">Email Status</label>
                <select name="mail_sta" id="mail_sta" class="form-control" onChange="filtering();">
                  <option value="">--Select--</option>
                  <option value="sent">VISA Email Completed</option>
                  <option value="pend">VISA Email Pending</option>
                </select>
              </div>
              
              <div class="clearfix"></div>
              <br>
              <hr>
              <!-- filtering -->
              <div id="main_scrl">
                <div id="scrl_list">
                  <div id="list">
                    <table id="example2" class="table table-bordered table-striped">
                      <thead>
                        <tr>
                          <th>SL No</th>
                          <th>Process</th>
                          <th>Visa Ref No</th>
                          <th>Client Name</th>
                          <th>Applied VISA</th>
                          <th>VISA Expence (SAR)</th>
                          <th>No of Attachments</th>
                          <th>Email per Attachments</th>
                          <th>Passenger Name</th>
                          <th>Passport Number</th>
                          <th>Remarks</th>
                          <th>Travel Date</th>
                          <th>Applied Date</th>
                          <th>Request Sent To</th>
                        </tr>
                      </thead>
                      <tbody>
                      <?php 
                        $i=0;
                        foreach($list->result() as $ls)
                        {
                      ?>
                        <tr>
                          <td><?php echo ++$i;?></td>
                          <td>
                            <?php 
                              if($ls->process==1){
                            ?>
                                <button type="button" class="btn btn-block btn-info btn-sm">Request Sent</button>
                            <?php 
                              }else{
                                $v_id=$ls->id;
                                $visa_ref=$ls->visa_ref_no;
                            ?>
                                <button type="button" class="btn btn-block btn-success btn-sm" onClick="popup('<?php echo $v_id=$ls->id;?>','<?php echo $visa_ref=$ls->visa_ref_no;?>')">Process</button>
                            <?php 
                                }
                            ?>
                          </td>
                          <td><a href="<?php echo site_url("ma_visa_b2c/visa_details")."/".$ls->visa_order_id; ?>"><?php echo $ls->visa_ref_no;?></a></td>
                          <td>
                            <?php
                              $cid=$ls->user_id;
                              $con=array("client_id"=>$cid);
                              $obj=$this->admin_model_b2c->fetch2_db("m_client",$con);
                              foreach ($obj->result() as $key)
                              {
                                echo $key->client_fname." ".$key->client_lname;
                              }
                            ?>
                          </td>
                          <td>
                            <?php
                              $vid=$ls->visa_id;
                              $con2=array("id"=>$vid);
                              $obj2=$this->admin_model_b2c->fetch2_db("m_visa_type",$con2);
                              foreach ($obj2->result() as $key2)
                              {
                                echo $key2->visa_title_eng;
                              }
                            ?>
                          </td>
                          <td><?php echo $ls->booking_amount;?></td>
                          <?php
                            $id = $ls->visa_order_id;
                          ?>
                          <td>
                            <?php
                              $cond1="(visa_order_id='$id' AND docs_url!='')";
                              $val3=$this->admin_model_b2c->fetch2_db("m_visa_attachment_b2c",$cond1);
                              echo $val3->num_rows();
                            ?>
                          </td>
                          <td>
                            <?php
                              $cond2="(visa_order_id='$id' AND email_sent='1')";
                              $val4=$this->admin_model_b2c->fetch2_db("m_visa_attachment_b2c",$cond2);
                              echo $val4->num_rows();
                            ?>
                          </td>
                          <?php
                            $id = $ls->visa_order_id;
                            $cond=array("visa_order_id"=>$id);
                            $val=$this->admin_model_b2c->fetch3_db("m_visa_attachment_b2c",$cond,"name");
                          ?>
                          <td>
                            <?php
                              $name1="";
                              foreach ($val->result() as $value)
                              {
                                $name = $value->name;
                                if ($name=="")
                                {
                                  echo "";
                                }
                                else
                                {
                                  $name1[] = $name;
                                }
                              }
                              if ($name1!="")
                              {
                                echo implode(',', $name1);
                              }
                            ?>
                          </td>
                          <?php
                            $val1=$this->admin_model_b2c->fetch3_db("m_visa_attachment_b2c",$cond,"passport_no");
                          ?>
                          <td>
                            <?php
                              $no1="";
                              foreach ($val1->result() as $value1)
                              {
                                $no2 = $value1->passport_no;
                                if ($no2=="")
                                {
                                  echo "";
                                }
                                else
                                {
                                  $no1[] = $no2;
                                }
                              }
                              if ($no1!="")
                              {
                                echo implode(',', $no1);
                              }
                            ?>
                          </td>
                          <?php
                            $val2=$this->admin_model_b2c->fetch3_db("m_visa_attachment_b2c",$cond,"remarks");
                          ?>
                          <td>
                            <?php
                              $rem="";
                              foreach ($val2->result() as $value2)
                              {
                                $rem1 = $value2->remarks;
                                if ($rem1=="")
                                {
                                  echo "";
                                }
                                else
                                {
                                  $rem[] = $rem1;
                                }
                              }
                              if ($rem!="")
                              {
                                echo implode(',', $rem);
                              }
                            ?>
                          </td>
                          <td><?php echo $ls->visa_date; ?></td>
                          <td><?php echo $ls->created_at; ?></td>
                          <td>
                            <?php
                              $mngr_id=$ls->visa_mngr_id;
                              $con2=array("admin_id"=>$mngr_id);
                              $obj3=$this->admin_model_b2c->fetch2_db("m_admin",$con2);
                              foreach ($obj3->result() as $key3)
                              {
                                echo $key3->a_employee_name;
                              }
                            ?>
                          </td>
                        </tr>
                      <?php 
                        }
                      ?>
                      </tbody>
                    </table>
                  </div>
                  <!-- list -->
                </div>
              </div>
            </div>
            <!-- /.box-body 
            <div class="box-footer">
              <?php echo $links; ?>
            </div>
             box footer-->
          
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


<!-- popup -->
<link href="<?php echo base_url();?>dist/popup/popup.css" rel="stylesheet" type="text/css">
<script src="<?php echo base_url();?>dist/popup/popup.js" type="text/javascript"></script>

<!-- Visa Manager List -->
<div id="overlay4">
  <div id="hiddenTable" class="form_table">
    <a href="#" onclick="restore();">Close</a>
    <br><br><br>
    <!-- form start -->
    <form role="form" method="post" action="<?php echo site_url("ma_visa_b2c/visa_process");?>">
      <label>Select Visa Manager : </label>&emsp;&emsp;
      <select name="visa_mngr" id="visa_mngr">
        <option value="">--SELECT--</option>
        <?php
          $con = "(primaryrole_id=5 AND a_status=1)";
          $var=$this->admin_model_b2c->fetch2_db("m_admin",$con);
          foreach ($var->result() as $key) {
        ?>
            <option value="<?php echo $key->admin_id; ?>"><?php echo $key->a_employee_name." ( ".$key->a_company_name." )"; ?></option>
        <?php
          }
        ?>
      </select>
      <input type="hidden" id="first" name="first" class="form-control"/>
      <input type="hidden" id="second" name="second" class="form-control"/>
      <br><br><br>
      <button type="button" onClick="changewindowv()" class="btn btn-primary">Select & Close</button>
    </form>
  </div>
</div>

<script src="<?php echo base_url();?>dist/ajax/jquery-3_3_1.min.js" type="text/javascript"></script>
<script>
  function filtering()
  {
    var name=$("#name").val();
    date_visa=$("#datepicker").val();
    date_app=$("#datepicker1").val();
    payment=$("#payment").val();
    status="<?php echo $status; ?>";
    pass=$("#pass_name").val();
    passport=$("#pass_no").val();
    visa_ref=$("#visa_ref").val();
    mail=$("#mail_sta").val();
    //console.log(date_from);
    //alert(mail);

    $.ajax({
      url: "<?php echo site_url('ma_visa_b2c/visa_request_list');?>",
      type: "POST",
      data: {visa_ref: visa_ref,name: name,date_visa: date_visa,date_app: date_app,payment: payment,status: status,pass_name: pass,pass_no: passport,mail: mail},
      dataType: "json",
      success: function(response){
        $("#list").html('');
        $("#list").html(response);
      }
    });
  }
</script>

<script>
  function popup(first,second)
  {
    $("#first").val(first);
    $("#second").val(second);
    overlay4();
  }
  function changewindowv()
  {
    var mngr_id=$("#visa_mngr").val();
    visaid=$("#first").val();
    visa_ref=$("#second").val();

    $.ajax({
      url: "<?php echo site_url('ma_visa_b2c/visa_process');?>",
      type: "POST",
      data: {mngr_id: mngr_id,visaid: visaid,visa_ref: visa_ref},
      dataType: "json",
      success: function(response){
        alert("Email Sent successfully");
        restore();
        window.location.href = '<?php echo site_url("ma_visa_b2c/index");?>';
      }
    });
  }
</script>
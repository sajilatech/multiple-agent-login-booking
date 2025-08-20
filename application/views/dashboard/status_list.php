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
                <label for="exampleInputEmail1">SubAgent Name</label>
                <input type="text" class="form-control" name="name" id="name" placeholder="Enter Here" value="" onKeyup="filtering();">
              </div>
              <div class="col-md-2">
                <?php
                  $cu = $this->admin_model->fetch1_db("m_branch");
                ?>
                <label for="exampleInputEmail1">Branch</label>
                <select class="form-control" name="branch" id="branch" onChange="filtering();">
                  <option value="all">All</option>
                  <?php
                    foreach($cu->result() as $r)
                    {
                  ?>
                    <option value="<?php echo $r->branch_id; ?>" ><?php echo $r->branch_name; ?></option>
                  <?php 
                    } 
                  ?>
                </select>
              </div>
              <div class="col-md-2">
                <label for="exampleInputEmail1">VISA Date</label>
                <?php
                  if(date('d M Y', strtotime("-7 days"))< "17 Oct 2018")
                  {
                ?>
                  <input type="text" name="date_from" title="date_from" class="form-control" id="datepicker" data-date-start-date="17 Oct 2018" value="" onChange="filtering();">
                <?php
                  }
                  else
                  {
                ?>
                  <input type="text" name="date_from" title="date_from" class="form-control" id="datepicker" data-date-start-date="17 Oct 2018" value="" onChange="filtering();">
                <?php
                  }
                ?>
              </div>
              <div class="col-md-2">
                <label for="exampleInputEmail1">Applied Date</label>
                <input type="text" name="date_to" title="date_to" class="form-control" id="datepicker1" data-date-start-date="17 Oct 2018" data-date-end-date="0d" value="" onChange="filtering();">
              </div>
              <div class="col-md-2">
                <label for="exampleInputEmail1">Payment Status</label>
                <select name="payment" id="payment" class="form-control" onChange="filtering();">
                  <option value="all">All</option>
                  <option value="credit">Credit</option>
                  <option value="paid">Paid</option>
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
              <div class="col-md-2">
                <label for="exampleInputEmail1">Payment Method</label>
                <select name="method" id="method" class="form-control" onChange="filtering();">
                  <option value="all">All</option>
                  <option value="credit">Credit</option>
                  <option value="online">Online</option>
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
                          <th>Visa Ref No</th>
                          <th>Agent Name</th>
                          <th>B2B2B Agent Name</th>
                          <th>Applied VISA</th>
                          <th>VISA Expence (AED)</th>
                          <th>Payment Method</th>
                          <th>No of Attachments</th>
                          <th>Email per Attachments</th>
                          <th>Passenger Name</th>
                          <th>Passport Number</th>
                          <th>Remarks</th>
                          <th>Travel Date</th>
                          <th>Applied Date</th>
                          <th>Process</th>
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
                          <td><a href="<?php echo site_url("ma_visa/visa_request")."/".$ls->visa_order_id; ?>"><?php echo $ls->visa_ref_no;?></a></td>
                          <td>
                            <?php
                              $sid=$ls->subagent_id;
                              $con=array("subagent_id"=>$sid);
                              $obj=$this->admin_model->fetch2_db("m_subagent",$con);
                              foreach ($obj->result() as $key)
                              {
                                echo $key->subagent_name;
                              }
                            ?>
                          </td>
                          <td>
                            <?php
                              $bid=$ls->b2b2b_id;
                              $con1=array("subagent_id"=>$bid);
                              $obj1=$this->admin_model->fetch2_db("m_subagent",$con1);
                              foreach ($obj1->result() as $key1)
                              {
                                echo $key1->subagent_name;
                              }
                            ?>
                          </td>
                          <td>
                            <?php
                              $vid=$ls->visa_id;
                              $con2=array("id"=>$vid);
                              $obj2=$this->admin_model->fetch2_db("m_visa_type",$con2);
                              foreach ($obj2->result() as $key2)
                              {
                                echo $key2->visa_title_eng;
                              }
                            ?>
                          </td>
                          <td><?php echo $ls->bk_amt;?></td>
                          <td><?php echo $ls->payment_mode;?></td>
                          <?php
                            $id = $ls->visa_order_id;
                          ?>
                          <td>
                            <?php
                              $cond1="(visa_order_id='$id' AND docs_url!='')";
                              $val3=$this->admin_model->fetch2_db("m_visa_attachment",$cond1);
                              echo $val3->num_rows();
                            ?>
                          </td>
                          <td>
                            <?php
                              $cond2="(visa_order_id='$id' AND email_sent='1')";
                              $val4=$this->admin_model->fetch2_db("m_visa_attachment",$cond2);
                              echo $val4->num_rows();
                            ?>
                          </td>
                          <!--<td><?php echo $ls->payment_method; ?></td>-->
                          <?php
                            $id = $ls->visa_order_id;
                            $cond=array("visa_order_id"=>$id);
                            $val=$this->admin_model->fetch3_db("m_visa_attachment",$cond,"name");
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
                            $val1=$this->admin_model->fetch3_db("m_visa_attachment",$cond,"passport_no");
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
                            $val2=$this->admin_model->fetch3_db("m_visa_attachment",$cond,"remarks");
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
                              if($ls->process==1)
                              {
                            ?>
                              <button type="button" class="btn btn-block btn-error btn-sm">Request Sent</button>
                            <?php 
                              }
                              else
                              {
                            ?>
                              <a href="<?php echo site_url("ma_visa/visa_process/".$ls->visa_order_id."/1/".$ls->visa_ref_no."");?>"><button type="button" class="btn btn-block btn-success btn-sm">Process</button></a>
                            <?php 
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


<script src="<?php echo base_url();?>dist/ajax/jquery-3_3_1.min.js" type="text/javascript"></script>
<script>
  function filtering()
  {
    var name=$("#name").val();
    branch=$("#branch").val();
    date_visa=$("#datepicker").val();
    date_app=$("#datepicker1").val();
    payment=$("#payment").val();
    status="<?php echo $status; ?>";
    pass=$("#pass_name").val();
    passport=$("#pass_no").val();
    visa_ref=$("#visa_ref").val();
    mail=$("#mail_sta").val();
    method=$("#method").val();
    //console.log(date_from);
    
    $.ajax({
      url: "<?php echo site_url('ma_visa/visa_request_list');?>",
      type: "POST",
      data: {visa_ref: visa_ref,name: name,branch: branch,date_visa: date_visa,date_app: date_app,payment: payment,status: status,pass_name: pass,pass_no: passport,mail: mail,method: method},
      dataType: "json",
      success: function(response){
        $("#list").html('');
        $("#list").html(response);
      }
    });
  }
</script>
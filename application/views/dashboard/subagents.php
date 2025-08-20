<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <section class="content">
    <div class="row">
      <div class="col-md-12">
        <div class="nav-tabs-custom">
          <div class="tab-content">
            <div class="box-header">
              <h2 class="box-title">Subagent List</h2>
            </div> 
            <div class="box-body table-responsive">
              <table class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>Company Name</th>
                    <th>Account No</th>
                    <th>Branch</th>
                    <th>Agent Type</th>
                    <th>Reg.Date</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                    //$i=1;
                    foreach($sub ->result() as $raw)
                    {
                  ?>
                  <tr>
                    <!--<td><?php //echo $i;?></td>-->
                    <td><a href="<?php echo site_url('ma_subagent/edit_subagent')."/".$raw->subagent_id;?>"><?php echo $raw->subagent_name;?></a></td>                                   
                    <td><?php echo $raw->subagent_code;?></td>
                    <?php 
                      $branch=$raw->branch_id;
                      $con=array('branch_id'=>$branch);
                      $b=$this->admin_model->fetch2_db('m_branch',$con);
                    ?>
                    <td>
                      <?php
                        foreach($b->result() as $key)
                        {
                          echo $key->branch_name;
                        }
                      ?>
                     </td>
                    <td><?php echo $raw->subagent_type;?></td>
                    <td><?php echo $raw->date_operation;?></td>
                    <?php 
                      if($raw->sub_status == 1)
                      {
                    ?>
                    <td><a href="<?php echo site_url('ma_dashboard/sdeactive')."/".$raw->subagent_id;?>"><button class="btn btn-success " type="button" value="Active">Active</button></a></td>
                    <?php 
                      }
                      else
                      { 
                    ?>
                    <td><a href="<?php echo site_url('ma_dashboard/sactive')."/".$raw->subagent_id;?>"><button class="btn btn-danger" type="button" value="Deactive">Deactive</button></a></td>
                    <?php 
                      } 
                    ?>
                  </tr>
                  <?php   
                    } 
                  ?>
                </tbody>
              </table>
            </div>
            <div class="box-footer">
            <?php echo $links; ?>
          </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
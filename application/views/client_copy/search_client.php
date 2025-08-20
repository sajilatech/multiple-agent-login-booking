<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<section class="content">
		<div class="row">
    	<div class="col-md-8">
      		<div class="box box-primary">
            <div class="box-header">
                <h3 class="box-title">Search Client</h3>
            </div>
          	<form role="form" action="<?php echo site_url('ma_csearch/index');?>" method="post">
            <div class="box-body">
              <div class="col-md-5">
                <div class="form-group">
                  <label for="exampleInputEmail1">First Name</label>
                  <input type="text" name="cfname" class="form-control">
                </div>
              </div>
              <div class="col-md-5">
                <div class="form-group">
                  <label for="exampleInputEmail1">Last Name</label>
                  <input type="text" name="clname" class="form-control">
                </div>
              </div>
              <div class="col-md-5">
                <div class="form-group">
                  <label for="exampleInputEmail1">Address</label>
                  <input type="text" name="cadd1" class="form-control">
                </div>
              </div>
              <div class="col-md-5">
                <div class="form-group">
                  <label for="exampleInputEmail1">Postcode</label>
                  <input type="text" name="cpostcode" class="form-control">
                </div>
              </div>
              <div class="col-md-5">
                <div class="form-group">
                  <label for="exampleInputEmail1">Phone</label>
                  <input type="text" name="cmobile" class="form-control">
                </div>
              </div>
              <div class="col-md-5">
                <div class="form-group">
                  <label for="exampleInputEmail1">Username/Email</label>
                  <input type="text" name="cusername" class="form-control">
                </div>
              </div>
              <div class="col-md-5">
                <div class="form-group">
                  <label for="exampleInputEmail1">Registration Date</label>
                  <div class="input-group">                                   
                    <div class="input-group-addon">
                      <i class="fa fa-calendar"></i>
                    </div>
                    <input type="text" name="regdate" class="form-control pull-right" placeholder="yyyy-mm-dd" id="datepick">
                  </div>
                </div>
              </div>
              <div class="col-md-5">
                <div class="form-group">
                  <label for="exampleInputEmail1">Dob</label>
                  <div class="input-group">                                   
                    <div class="input-group-addon">
                      <i class="fa fa-calendar"></i>
                    </div>
                    <input type="text" name="cdob" class="form-control pull-right" placeholder="yyyy-mm-dd" id="datepick1">
                  </div>
                </div>
              </div>

              <div class="col-md-5">
                <div class="form-group">
                  <label for="exampleInputEmail1">Status</label>
                   <select name="cstatus"  class="form-control">
                    <option value="">Select All</option>
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                  </select>
                </div>
              </div>


            </div>              
          </div>
        </div>
        <div class="col-md-4">
          <div class="tab-content">
            <div class="box box-primary">
              <div class="box-body">
               <button class="btn-primary" type="submit" style="height: 25px; width:125px">Search</button><br><br>
               </form>
              
                <a href="<?php echo site_url('maclient/add_client');?>"><button class="btn-primary" type="button" style="height: 25px; width:125px">Add New Client</button></a><br><br>
                <a href="<?php echo site_url('maclient/view_expclient');?>"><button class="btn-primary" type="button" style="height: 25px; width:125px">Export All Clients</button></a><br><br>
              

              </div>
            </div>
          </div>
        </div>

    </div>
  </section>
</div>



                         
         
              		       

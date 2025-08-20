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
                        <li class="active"><a href="<?php echo site_url('maclient/edit_cpref')."/".$cid;?>" >Preference</a></li>
                        <li><a href="<?php echo site_url('maclient/edit_cdoc')."/".$cid;?>" >Document</a></li>
                    </ul>
                    <div class="tab-content">                   
                     <div class="box-header"><h3 class="box-title">Preference</h3></div>                   
                        <?php               
                         if($this->session->flashdata('success_msg')){?>
                        <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  } ?>

                        <form role="form" action="<?php echo site_url('maclient/edit_cpref')."/".$cid;?>" method="post">
                        <div class="box-body">
                         <?php foreach($clt ->result() as $raw){?>
                         <?php $p=$raw->client_prefseat ?>
                         
                         <?php $m=$raw->client_prefmeal ?>
                         <?php $c=$raw->client_prefcabin ?>
                         <?php $r=$raw->client_specialreqst?>

                         <?php $u=$raw->client_prefcurrency ?>

        
                          <div class="form-group">
                            <label for="exampleInputEmail1">Airline</label>
                            <select name="cairline" class="form-control">
                            <option value="">Select Airline</option>
                            </select>
                            </div>

                            <div class="form-group">
                       <label for="exampleInputEmail1">Prefered Seat</label>
                       <select name="cpref_seat" class="form-control">
                          <option value="">Select Seat</option>
                          
                        <option value="Aisel Seat"<?php if ($p == "Aisel Seat") { echo 'selected'; } ?> >Aisel Seat</option>
                        <option value="Window Seat"<?php if ($p == "Window Seat") { echo 'selected'; } ?> >Window Seat</option>
                        </select>
                        </div>
                           
                            <div class="form-group">
                             <label for="exampleInputEmail1">Prefered Meal</label>
                            <select name="cpref_meal" class="form-control">
                             <option value="">Select Meal</option>
                              <option value="Veg meal"<?php if ($m == "Veg meal") { echo 'selected'; } ?> >Veg meal</option>
                              <option value="PT-Low calorie"<?php if ($m == "PT-Low calorie") { echo 'selected'; } ?> >PT-Low calorie</option>
                              <option value="Hindu meal"<?php if ($m == "Hindu meal") { echo 'selected'; } ?> >Hindu meal</option>
                            <option value="Kosher"<?php if ($m == "Kosher") { echo 'selected'; } ?> >Kosher</option>
                               </select>
                            </div>

                            <div class="form-group">
                             <label for="exampleInputEmail1">Prefered Cabin</label>
                            <select name="cpref_cabin" class="form-control">
                             <option value="">Select Cabin</option>
                             <option value="First"<?php if ($c == "First") { echo 'selected'; } ?> >First</option>
                             <option value="Business"<?php if ($c == "Business") { echo 'selected'; } ?> >Business</option>
                             <option value="Economy"<?php if ($c == "Economy") { echo 'selected'; } ?> >Economy</option>
                             </select>
                            </div>

                            <div class="form-group">
                             <label for="exampleInputEmail1">Special Request</label>
                            <select name="crequest" class="form-control">
                             <option value="">Select Request</option>
                             <option value="Blind"<?php if ($r == "Blind") { echo 'selected'; } ?> >Blind</option>
                             <option value="Deaf"<?php if ($r == "Deaf") { echo 'selected'; } ?> >Deaf</option>
                             <option value="WheelChair"<?php if ($r == "WheelChair") { echo 'selected'; } ?> >WheelChair</option>
                            </select>
                            </div>

                            <div class="form-group">
                             <label for="exampleInputEmail1">Other Preference</label>
                             <input type="text" name="cother_pref" class="form-control" value="<?php echo $raw->client_otherpref;?>">
                             </div>


                            <div class="form-group">
                             <label for="exampleInputEmail1">Nearest Airport</label>
                             <input type="text" name="cnearest_airport" class="form-control" value="<?php echo $raw->client_nearstairport;?>">
                             </div>

                             <div class="form-group">
                             <label for="exampleInputEmail1">Most Flight To</label>
                             <input type="text" name="cflight_to" class="form-control" value="<?php echo $raw->client_mostflight_to;?>">
                             </div>

                             <div class="form-group">
                             <label for="exampleInputEmail1">Prefered Currency</label>
                            <select name="cpref_currency" class="form-control">
                             <option value="">Select Currency</option>
                             <option value="Indian Rupees"<?php if ($u == "Indian Rupees") { echo 'selected'; } ?> >Indian Rupees</option>
                             <option value="Riyals"<?php if ($u == "Riyals") { echo 'selected'; } ?> >Riyals(Saudi Arabia)</option>
                             
                            </select>
                            </div>

                            </div>
                            <div class="box-footer">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                          <?php } ?>
                         </form>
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
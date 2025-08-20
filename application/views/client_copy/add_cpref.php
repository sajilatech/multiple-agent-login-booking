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
                        <li class="active"><a href="<?php echo site_url('maclient/add_cpref');?>">Preference</a></li>
                        <li><a href="<?php echo site_url('maclient/add_cdoc');?>" >Document</a></li>
                    </ul>
                    <div class="tab-content">
                        <div class="box-header"><h3 class="box-title">Preference</h3></div>

                        <?php 
                         if($this->session->flashdata('success_msg')){?>
                        <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  } ?>

                        <form role="form" action="<?php echo site_url('maclient/add_cpref')."/".$res;?>" method="post">
                        <div class="box-body">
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
                             <option value="Aisel Seat">Aisel Seat</option>
                             <option value="Window Seat">Window Seat</option>
                            </select>
                            </div>

                            <div class="form-group">
                             <label for="exampleInputEmail1">Prefered Meal</label>
                            <select name="cpref_meal" class="form-control">
                             <option value="">Select Meal</option>
                             <option value="Veg meal">Veg meal</option>
                             <option value="PT-Low calorie">PT-Low calorie</option>
                             <option value="Hindu meal">Hindu meal</option>
                             <option value="Kosher">Kosher</option>
                            </select>
                            </div>

                            <div class="form-group">
                             <label for="exampleInputEmail1">Prefered Cabin</label>
                            <select name="cpref_cabin" class="form-control">
                             <option value="">Select Cabin</option>
                             <option value="First">First</option>
                             <option value="Business">Business</option>
                             <option value="Economy">Economy</option>
                            </select>
                            </div>

                            <div class="form-group">
                             <label for="exampleInputEmail1">Special Request</label>
                            <select name="crequest" class="form-control">
                             <option value="">Select Cabin</option>
                             <option value="blind">Blind</option>
                             <option value="deaf">Deaf</option>
                             <option value="wheelchair">WheelChair</option>
                            </select>
                            </div>

                            <div class="form-group">
                             <label for="exampleInputEmail1">Other Preference</label>
                             <input type="text" name="cother_pref" class="form-control">
                             </div>


                            <div class="form-group">
                             <label for="exampleInputEmail1">Nearest Airport</label>
                             <input type="text" name="cnearest_airport" class="form-control">
                             </div>

                             <div class="form-group">
                             <label for="exampleInputEmail1">Most Flight To</label>
                             <input type="text" name="cflight_to" class="form-control">
                             </div>

                             <div class="form-group">
                             <label for="exampleInputEmail1">Prefered Currency</label>
                            <select name="cpref_currency" class="form-control">
                             <option value="">Select Currency</option>
                             <option value="Indian Rupees">Indian Rupees</option>
                             <option value="Riyals">Riyals(Saudi Arabia)</option>
                            </select>
                            </div>

                            </div>
                            <div class="box-footer">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                         </form>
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
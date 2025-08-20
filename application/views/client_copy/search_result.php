
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="nav-tabs-custom">

                    
                         
                    <div class="tab-content">
                    <div class="box-header">
                       
                             <h2 class="box-title">B2C Search Result</h2>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="<?php echo site_url("maclient/search_client");?>"><button class="btn-primary" type="button">Search Again&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</button></a>&nbsp;&nbsp;
                            
                         </div> 

                            <div class="box-body table-responsive">
 							    <form action="<?php echo site_url('maclient/view_client');?>" method="post">
                                <?php if($clt->num_rows>0)
                                { ?>

                                    <table id="example1" class="table table-bordered table-striped">
                                     
                                         <thead>
                                        	<tr>
                                                <th>Client Name</th>
                                                <th>Email</th>
												<th>Phone/Mobile No.</th>
												<th>Reg.Date</th>
                                                <th>Address</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                         <tbody>
                                            <?php 
                                            //$i=1;
                                           
                                            foreach($clt ->result() as $raw){ ?>
                                            

                                            <tr>
                                                <!--<td><?php //echo $i;?></td>-->
                                                <td><a href="<?php echo site_url('maclient/edit_client')."/".$raw->client_id;?>"><?php echo $raw->salutation." ".$raw->client_fname." ".$raw->client_lname;?></a></td>                                   
                                                 <td><?php echo $raw->client_username;?></td>
                                                 <td><?php echo $raw->client_mobile_prefix.$raw->client_mobile;?></td>
												 <td><?php echo $raw->client_reg_date;?></td>
                                                <td><?php echo $raw->client_add1;?></td>
                                                
												<?php if($raw->client_status == 1){?>
												<td><a href="<?php echo site_url('maclient/cldeactive')."/".$raw->client_id;?>"><button class="btn btn-success " type="button" value="Active" >Active&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</button></a></td>
												<?php }else{ ?>
												<td><a href="<?php echo site_url('maclient/clactive')."/".$raw->client_id;?>"><button class="btn btn-danger" type="button" value="Deactive">Deactive&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</button></a></td>
												<?php } ?>
											</tr>
                                                <?php   } ?>

                                    </tbody>
                               </table>
                               <?php } else { ?>
                                <br><br><div style="font-size: 15px; color:red">No Record Exist</div>
                               
                              <?php }
                                ?>
                            </form>
                           </div>
                           </div>
                           </div>
                      
                    </div>
                </div>
        </section>
    </div>

                                                 
                                                 






<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <div class="col-md-1">
            </div>
            <div class="col-md-12">
                <div class="box">
                    <div class="box-header">
                             <h2 class="box-title">Client Search Result</h2>&nbsp;&nbsp;&nbsp;&nbsp;<a href="<?php echo site_url('maclient/download');?>"><button class="btn-primary  " type="button">Export</button></a>
                         </div>                                      
                            <div class="box-body table-responsive">
 							    <form action="<?php echo site_url('maclient/view_expclient');?>" method="post">
                                    <table id="example1" class="table table-bordered table-striped">
                                         <thead>
                                        	<tr>
                                                
                                                <th>Client Name</th>
                                                <th>Email</th>
                                                <th>Phone/Mobile No.</th>
                                              
                                                <th>Address</th>
                                                <th>Post Code</th>
                                                                             
                                                
                                            </tr>
                                        </thead>
                                         <tbody>
                                            <?php 
                                            //$i=1;
                                            foreach($clt ->result() as $raw){ ?>
                                            

                                            <tr>
                                                <!--<td><?php //echo $i;?></td>-->
                                                                                   
                                                 <td><?php echo $raw->client_fname;?></td>
                                                 <td><?php echo $raw->client_username;?></td>
                                                 <td><?php echo $raw->client_mobile;?></td>
                                                 
                                                 <td><?php echo $raw->client_add1;?></td>
                                                 <td><?php echo $raw->client_postcode;?></td>
                                                 
                                                
                                                </tr>
                                                <?php   } ?>

                                    </tbody>
                               </table>
                            </form>
                           </div>
                      </div>
                    </div>
                </div>
        </section>
    </div>

                                                 
                                                 





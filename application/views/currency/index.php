 <main class="col-10 ">
          <div class="page-body">
  
              <div class="page-head">
        <h2 class="float-start">Currency</h2>
                  <div class="float-end"><a class="btns" href="<?php echo site_url("ma_currency/view_add_currency");?>"><i class="lni lni-plus"></i>Add New</a></div>
       
              </div>
              
              <div class="top-filter">
              <div class="row">
                  
                   <?php if($this->session->flashdata('success_msg')){ ?>
				<div class="alert alert-success alert-dismissible show" role="alert">
					<?php echo $this->session->flashdata('success_msg');?>
					<button type="button" class="close" data-dismiss="alert" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<?php } ?>
				<?php if($this->session->flashdata('warning_msg')){ ?>
				<div class="alert alert-warning alert-dismissible show" role="alert">
					<?php echo $this->session->flashdata('warning_msg');?>
					<button type="button" class="close" data-dismiss="alert" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<?php } ?>
				<?php if($this->session->flashdata('error_msg')){ ?>
				<div class="alert alert-danger alert-dismissible show" role="alert">
					<?php echo $this->session->flashdata('error_msg');?>
					<button type="button" class="close" data-dismiss="alert" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<?php } ?>
                   
                   
                  </div>
              </div>
              
              <div class="page-content">
              <table id="data-tables" class="table table-striped table-bordered" >
    <thead>
      <tr>
      	<th>Sl.No.</th>
									<th>ISO</th>
									<th>Code</th>
									<th>Currency</th>
									<th>Country</th>
									<th>Location</th>
									<th>Flag</th>
									<th>Status</th>
									<th></th>
									<th>Edit</th>
      </tr>
    </thead>
    <tbody>
        
         
        <?php if(count($mod)) {
								foreach( $mod as $key => $row ) { ?>
								<tr>
									<td><?=$key+1?></td>
									<td><?=$row->iso?></td>
									<td><?=strtoupper($row->code)?></td>
									<td><?=ucwords($row->currency)?></td>
									<td><?=ucwords($row->country)?></td>
									<td><?=ucwords($row->location)?></td>
									<td><?php $path=base_url();
									$path1=str_replace("/ma_currency","","$path"); 
								
					 ?>
					 <img src="<?php echo $path1; ?><?php echo $row->flag;?>" width="50" height="50" alt=""></td>
                             
									<td>
										<?php if($row->active) { ?>
										<button type="button" class="btn btn-sm btn-success">Active</button>
										<?php } else { ?>
										<button type="button" class="btn btn-sm btn-danger">Inactive</button>
										<?php } ?>
									</td>
									<td>
									    
									    <div class="dropdown">
                                            <button class="btn btn-green dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                              Actions
                                            </button>
                                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                              <li><a class="dropdown-item" href="<?php echo site_url("ma_currency/status/".$row->id."/0");?>">Deactivate</a></li>
                                              <li><a class="dropdown-item" href="<?php echo site_url("ma_currency/status/".$row->id."/1");?>">Activate</a></li>
                                              <li><a class="dropdown-item" href="<?=site_url('ma_currency/drop')?>/<?=$row->id?>">Drop</a></li>
                                                <li><a class="dropdown-item" href="<?php echo site_url('ma_currency/view_edit_currency')."/".$row->id;?>">Edit</a></li>
                                              <!-- Add more actions as needed -->
                                            </ul>
                                          </div>
									 
									 
									</td>
								</tr>
								<?php }
							} ?>
   
    </tbody>
  </table>

              </div>
              </div>
      </main>
    </div>
<style>
	.form-control-sm { padding: .25rem .5rem; line-height: 1.5; }
	.success { color: green; font-size: 19px; font-weight: 400; }
	.failure { color: red; font-size: 19px; font-weight: 400; }
	.warning { color: orange; font-size: 19px; font-weight: 400; }
	.box-title { font-size: 20px; padding-top: 5px }
	.pagination { margin: 0 }
	.btn-group { width: 80px; }
</style>
<div class="content-wrapper">
	<section class="content">
		<div class="row">
			<div class="col-md-12">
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
				<div class="box box-primary">
					<div class="box-header with-border">
						<h1 class="box-title">Currency</h1>
						&emsp;&emsp;<a href="<?php echo site_url("ma_currency/view_add_currency");?>"><button type="button" class="btn btn-primary" >Add</button></a>
						<!-- <div class="pull-right">
							<a href="<?=site_url('ma_currency/create')?>" class="btn btn-primary"><i class="fa fa-plus" aria-hidden="true">&nbsp;</i> Add Promocode</a>
						</div> -->
					</div>
					<div id="newtable" style="padding: 10px">
						<table class="table table-bordered table-striped" id="example1">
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
										<div class="btn-group">
											<button type="button" class="btn btn-sm btn-primary">Action</button>
											<button type="button" class="btn btn-sm btn-primary dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
												<span class="caret"></span>
												<span class="sr-only">Toggle Dropdown</span>
											</button>
											<ul class="dropdown-menu" role="menu">
												<li>
													<?php if($row->active) { ?>
													<a href="<?php echo site_url("ma_currency/status/".$row->id."/0");?>">Deactivate</a>
													<?php } else { ?>
													<a href="<?php echo site_url("ma_currency/status/".$row->id."/1");?>">Activate</a>
													<?php } ?>
												</li>
												<li>
													<a href="<?=site_url('ma_currency/drop')?>/<?=$row->id?>">Drop</a>
												</li>
											</ul>
										</div>
									</td>
									<td>
									  <a href="<?php echo site_url('ma_currency/view_edit_currency')."/".$row->id;?>">Edit</a>
									</td>
								</tr>
								<?php }
							} ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</section>
</div>
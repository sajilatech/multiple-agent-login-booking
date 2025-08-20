
<div class="content-wrapper">
    <section class="content">
        <div class="row">
			<h3>&ensp;&ensp;Notifications</h3>
			<?php foreach($notdet->result() as $key){ ?>
			<div class="col-md-6">
				<div class="nav-tabs-custom">
					<div class="tab-content">
						<?php $id=$key->notice_id;?>
						<h4><?= ucfirst($key->notice_title); ?></h4>
						<p><?= ucfirst($key->notice_short_desc); ?></p>
						<p><a href="<?php echo site_url('madmin/notification_details')."/".$id;?>" >Read More</a></p>
					</div>
				</div>
			</div>
			<?php  } ?>
        </div>
    </section>
</div>

   

  
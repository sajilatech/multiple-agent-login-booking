
<div class="content-wrapper">
    <section class="content">
        <div class="row">
			<div class="col-md-12">
				<h3>Notifications</h3>
				<div class="nav-tabs-custom">
					<div class="tab-content">
					<?php if($notdet['notice_detailed_desc']==""){?>
						<p><?php echo $notdet['notice_short_desc'];?></p>
					<?php } else{?>
						<p><?php echo $notdet['notice_detailed_desc'];?></p>
					<?php }?>
                    </div>
                </div>
            </div>
        </div>
   </section>
</div>

   

  
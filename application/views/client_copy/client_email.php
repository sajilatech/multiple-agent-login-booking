<div class="content-wrapper">
  <section class="content">
    <div class="row">
    <div class="col-md-2">
    </div>
    <div class="col-md-8">
    <div class="nav-tabs-custom">
                <ul class="nav nav-tabs" style="background: #9CB9E1;">
                    <li class="active"><a href="<?php echo site_url('maclient/email');?>" >Send Email</a></li>
                    </ul>
      <?php 
      if($this->session->flashdata('success_msg')){?>
      <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  } ?>

      <form role="form" action="<?php echo site_url('maclient/email');?>" method="post">
        
        <div class="boxss">
        <div class="box-body">
          
        <div class="form-group">
          <label for="exampleInputEmail1">To</label><span style="color:#FF0000; font-size:12px;">*</span>
          <input type="text" name="to" class="form-control" data-validation="required" value="<?php echo set_value('to');?>"> 
          <?php if(form_error('to') != ""){?>
            <div style="color:red"><?php echo "Enter To address.";?></div>
          <?php } ?>
        </div>
         

             <div class="form-group">
          <label for="exampleInputEmail1">Cc</label>
          <input type="text" name="cc" class="form-control"  value="<?php echo set_value('cc');?>"> 
          
        </div>

        <div class="form-group">
          <label for="exampleInputEmail1">Bcc</label>
          <input type="text" name="bcc" class="form-control"  value="<?php echo set_value('bcc');?>"> 
        </div>

        <div class="form-group">
          <label for="exampleInputEmail1">From</label><span style="color:#FF0000; font-size:12px;">*</span>
          <input type="text" name="from" class="form-control" data-validation="required"  value="<?php echo set_value('from');?>"> 
          <?php if(form_error('from') != ""){?>
            <div style="color:red"><?php echo "Enter From address.";?></div>
          <?php } ?>
        </div>


        <div class="form-group">
          <label for="exampleInputEmail1">Subject</label><span style="color:#FF0000; font-size:12px;">*</span>
          <input type="text" name="subject" class="form-control" data-validation="required"  value="<?php echo set_value('subject');?>"> 
          <?php if(form_error('subject') != ""){?>
            <div style="color:red"><?php echo "Enter Subject.";?></div>
          <?php } ?>
        </div>


        <div class="form-group">
          <label for="exampleInputEmail1"></label>
        <textarea name="message" class="textarea" placeholder="Place some text here" style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;">
                 
        </textarea>
        </div>
       
                
        <div class="box-footer">
          <button type="submit" class="btn btn-primary">Send Mail</button>
          </div>
          </div>
      </form>
      </div>
      </div>
      </div>

   </section>
</div>



  
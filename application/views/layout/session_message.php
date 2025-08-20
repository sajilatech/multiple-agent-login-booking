<style>
.alert {
    margin: 15px 0;
    padding: 15px 20px;
    border-radius: 5px;
    font-size: 15px;
    position: relative;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
}

.alert-success {
    background-color: #d4edda;
    border-left: 5px solid #28a745;
    color: #155724;
}

.alert-warning {
    background-color: #fff3cd;
    border-left: 5px solid #ffc107;
    color: #856404;
}

.alert-danger {
    background-color: #f8d7da;
    border-left: 5px solid #dc3545;
    color: #721c24;
}
</style>
<?php if($this->session->flashdata('success_msg')): ?>
    <div class="alert alert-success">
        <?= $this->session->flashdata('success_msg'); ?>
    </div>
<?php endif; ?>

<?php if($this->session->flashdata('warning_msg')): ?>
    <div class="alert alert-warning">
        <?= $this->session->flashdata('warning_msg'); ?>
    </div>
<?php endif; ?>

<?php if($this->session->flashdata('error_msg')): ?>
    <div class="alert alert-danger">
        <?= $this->session->flashdata('error_msg'); ?>
    </div>
<?php endif; ?>
<?php 
					
                  
                   
                if(isset($error_msg)){?>
					    <div style="color:red"><?php?></div><?=$error_msg?> 
					    <?php }?>
				
				<script>
$(document).ready(function(){
    setTimeout(function(){
        $(".alert").fadeOut("slow");
    }, 1800); // 4 seconds
});
</script>

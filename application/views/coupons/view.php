
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
   
    <style>
       
        .back-btn {
            background-color: #06C698;
            color: #fff;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            transition: 0.3s;
        }
        .back-btn:hover {
            background-color: #048b79;
        }
        .form-box {
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .form-label {
            font-weight: 600;
            color: #333;
        }
       
        .badge {
            font-size: 14px;
            padding: 5px 10px;
            border-radius: 5px;
        }
        .badge-primary {
           
            color: #007bff;
        }
        .badge-success {
            background-color: #28a745;
            color: #fff;
        }
        .badge-danger {
            background-color: #dc3545;
            color: #fff;
        }
    </style>


    <main class="col-10 mx-auto">
        <div class="page-body">
            <div class="page-head">
                <h2><?=$title?></h2>
               
            </div>

            <?php if($this->session->flashdata('success_msg')) { ?>
                <div class="alert alert-success"><?php echo $this->session->flashdata('success_msg'); ?></div>
            <?php } ?>

            <?php if($this->session->flashdata('error_msg')) { ?>
                <div class="alert alert-danger"><?php echo $this->session->flashdata('error_msg'); ?></div>
            <?php } ?>

            <div class="page-content">
                
                <div class="form-box">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">No of Coupons</label>
                                <p class="badge badge-success">5</p>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Discount Type</label>
                                <p>
                                    <?php 
                                    foreach($modules_listing_array as $module){
                                        if($module['id']==$row->modules){
                                            echo "<span class='badge badge-primary'>".$module['type']."</span>";
                                        }
                                    }
                                    ?>
                                </p>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Discount Value</label>
                                <p class="badge badge-danger">
                                    <?php  
                                    if($row->discount_type == 2) {
                                        $discount_value = rtrim($row->discount_value, '0.').'%';
                                    } else {
                                        $discount_value = $row->discount_value;
                                    }
                                    echo $discount_value;
                                    ?>
                                </p>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Usage Limit</label>
                                <p><?=$row->usage_limit?></p>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <p><?=$row->description?></p>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Validity</label>
                                <div class="row">
                                    <div class="col"><b>Start:</b> <?=$row->start_date?></div>
                                    <div class="col"><b>Expiry:</b> <?=$row->expiry_date?></div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label"> Modules</label>
                                <p>
                                    <?php 
                                    foreach($modules_listing_array as $module){
                                        if($module['id']==$row->modules){
                                            echo "<span class='badge badge-primary'>".$module['type']."</span>";
                                        }
                                    }
                                    ?>
                                </p>
                            </div>

                            <div class="mb-3">
                                <div id="div_modules"></div>
                            </div>
                              <a class="btns back-btn" href="<?php echo site_url("coupons");?>">
                    <i class="lni lni-arrow-left"></i> <?=$this->lang->line('back') ?>
                </a>
                        </div>
                       
                    </div>
                </div> 
            </div> 
        </div> 
    </main>

<style>
    .form-box {
        max-width: 800px; 
        margin: auto;
    }
    
    .input-group {
        display: flex;
        flex-wrap: wrap;
        gap: 10px; /* Adds spacing between elements */
        margin-bottom: 10px;
    }

    .input-group input,
    .input-group select,
    .input-group textarea {
        width: 100%; /* Makes all fields full width */
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    select {
        appearance: none; /* Hides default dropdown arrow */
        background-color: #fff;
        cursor: pointer;
    }

    .add-btn, .remove-btn {
        padding: 8px 15px;
        font-size: 16px;
        border: none;
        background-color: #28a745;
        color: white;
        cursor: pointer;
        border-radius: 5px;
    }

    .remove-btn {
        background-color: #dc3545;
    }

    .add-btn:hover {
        background-color: #218838;
    }

    .remove-btn:hover {
        background-color: #c82333;
    }

    
        fieldset {
            border: 2px solid #474747 ;
            padding: 15px;
            width: 100%;
        }
        legend {
            font-weight: bold;
            color: #474747 ;
        }
    </style>
<main class="col-10 ">

<div class="page-body">
<?=$this->load->view('restaurant/top_menu')?>
    <div class="page-head">
        <h2 class="float-start"><?=$this->lang->line('add'); ?> <?=$this->lang->line('restaurant'); ?></h2>
        <div class="float-end"><a class="btns back-btn" href="<?=site_url("restaurant/edit/".$restaurant_id);?>"><i class="lni lni-arrow-left"></i><?=$this->lang->line('back') ?></a></div>

    </div> 
    <?php 
            if($this->session->flashdata('success_msg')){?>
              <div style="color:green"><?php echo $this->session->flashdata('success_msg');?></div><?php  }
    
     if($this->session->flashdata('error_msg')){?>
       <div style="color:red"><?=$this->session->flashdata('error_msg');?></div><?php  }
        ?>
    
              <div class="page-content">
     
    
    <div class="form-box">
    <div class="row">
    <form role="form" method="post" enctype="multipart/form-data" action="<?=site_url("restaurant/branch_insert");?>" class="form-horizontal">
            <fieldset>
                <legend>Branches</legend>
                <label class="form-label"><?= $this->lang->line('branches') ?></label>

                <div id="dynamic-form">
                    <?php 
                    if(!empty($branch_rows)){
                    $i=0;
                    foreach($branch_rows as $branch){ 
                        $branch_address_arr=json_decode($branch->res_branch_address);
                        $branch_add_eng=$branch_address_arr[$i]->english;
                        $branch_add_arab=$branch_address_arr[$i]->arabic;
              
                ?>
                        
                    
                    <div class="branch-group">
                        <div class="input-group branch-row">
                            <input type="text" name="branch_email[]" value="<?=$branch->res_branch_email?>" placeholder="<?= $this->lang->line('email') ?>" class="form-control" required>
                            <input type="text" name="branch_phone[]" value="<?=$branch->res_branch_phone?>" placeholder="<?= $this->lang->line('mobile') ?>" class="form-control" required>
                        </div>
                        <div class="input-group branch-row">
                            <input type="text" name="branch_lattitude[]" value="<?=$branch->res_branch_lattittude?>"placeholder="<?= $this->lang->line('latitude') ?>" class="form-control" required>
                            <input type="text" name="branch_longitude[]" value="<?=$branch->res_branch_longittude?>" placeholder="<?= $this->lang->line('longitude') ?>" class="form-control" required>
                        </div>
                        <div class="input-group branch-row">
                            <select name="scountry[]" class="selectbox"  onChange="active(this.value,'<?=base_url('hotel_onboard/selection')?>','div_city','cityselection');">
                                <option value="">--- Country ---</option>
                                <?php foreach ($country as $raw) { ?>
                                    <option value="<?= $raw->co_id ?>" <?php if($raw->co_id==$branch->res_country){ echo 'selected';}?>><?= $raw->nicename?></option>
                                <?php } ?>
                            </select>
                        <div id="div_city">
                            <select name="scity[]" class="selectbox">
                                <option value="">--- City ---</option>
                                <?php foreach ($cit as $raw) { ?>
                                    <option value="<?= $raw->ci_id?>" <?php if($raw->ci_id==$branch->res_city){ echo 'selected';}?>>
                                      <?php print_r($raw->ci_id."==".$branch->res_city);?></option>
                                <?php } ?>
                            </select></div>
                        </div>
                        <div class="input-group branch-row">
                            <textarea name="branch_address_eng[]" class="form-control" required placeholder="<?= $this->lang->line('address') ?> English">
                                <?=$branch_add_eng?>
                            </textarea>
                            <textarea name="branch_address_arab[]"  class="form-control" required placeholder="<?= $this->lang->line('address') ?> Arabic">
                            <?=$branch_add_arab?>
                            </textarea>
                        </div>
                      
                    </div>
                    <input type="hidden" name="pri_id[]" value="<?=$branch->res_branch_id?>">
                    <?php $i++;
                    
                    }
                    }
                    else{
                        echo "There is no branches Added";
                    }?>
                </div>
                <button type="button" class="add-btn">+</button>
            </fieldset>
            <div class="modal-footer">
                          <input type="hidden" name="restaurant_id" value="<?=$restaurant_id?>">
								<button type="submit" class="submit-primary">Save</button>
							</div>
        </form>
    </div>
</div>

              </div></div>
      </main>
    </div>
    
    <script>
  

function active(str,url,div,mod)
{
  
        $.ajax({

            url: url,
            type: "POST",
            data: {'by_id': str,'mod':mod},
            dataType: "html",
            success: function(response){ 
                $("#"+div).html(response);


            }
            
        });
  }
  
  document.addEventListener('DOMContentLoaded', function () {
    const formContainer = document.getElementById('dynamic-form'); 

    let emailPlaceholder = "<?= $this->lang->line('email') ?>";
    let mobilePlaceholder = "<?= $this->lang->line('mobile') ?>";
    let latitudePlaceholder = "<?= $this->lang->line('latitude') ?>";
    let longitudePlaceholder = "<?= $this->lang->line('longitude') ?>";
    let addressEngPlaceholder = "<?= $this->lang->line('address') ?> English";
    let addressArabPlaceholder = "<?= $this->lang->line('address') ?> Arabic";

    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('add-btn')) {
            addInput();
        } else if (e.target.classList.contains('remove-btn')) {
            removeBranch(e.target);
        }
    });

    function addInput() {
        const branchGroup = document.createElement('div');
        branchGroup.className = 'branch-group';

        let uniqueCityId = `div_city_${Date.now()}`;

        branchGroup.innerHTML = `
            <div class="input-group branch-row">
                <input type="text" name="branch_email[]" placeholder="${emailPlaceholder}" class="form-control" required>
                <input type="text" name="branch_phone[]" placeholder="${mobilePlaceholder}" class="form-control" required>
            </div>
            <div class="input-group branch-row">
                <input type="text" name="branch_lattitude[]" placeholder="${latitudePlaceholder}" class="form-control" required>
                <input type="text" name="branch_longitude[]" placeholder="${longitudePlaceholder}" class="form-control" required>
            </div>
            <div class="input-group branch-row">
                <select name="scountry[]" class="selectbox country-select" required>
                    <option value="">--- Country ---</option>
                    <?php foreach ($country as $raw) { ?>
                        <option value="<?= $raw->co_id; ?>"><?= $raw->nicename; ?></option>
                    <?php } ?>
                </select>

                <div id="${uniqueCityId}">
                    <select name="scity[]" class="selectbox city-select" required>
                        <option value="">--- City ---</option>
                        <?php foreach ($cit as $raw) { ?>
                            <option value="<?= $raw->ci_id; ?>"><?= $raw->name; ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <div class="input-group branch-row">
                <textarea name="branch_address_eng[]"   class="form-control" required placeholder="${addressEngPlaceholder}"></textarea>
                <textarea name="branch_address_arab[]" class="form-control" required placeholder="${addressArabPlaceholder}"></textarea>
            </div>
            <button type="button" class="remove-btn">-</button>
        `;

        formContainer.appendChild(branchGroup);

        branchGroup.querySelector('.country-select').addEventListener('change', function () {
            active(this.value, '<?=base_url('hotel_onboard/selection')?>', uniqueCityId, 'cityselection');
        });
    }

    function removeBranch(button) {
        let branchGroups = document.querySelectorAll('.branch-group');
        if (branchGroups.length > 1) {
            button.closest('.branch-group').remove();
        }
    }
});


</script>
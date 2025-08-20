<main class="col-10 ">
<?php echo $this->load->view('hotel_onboard/top_menu');?>
<script src="//ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

<?php 
$initialCounterValue = 3; 
?>

<div class="page-body">
    <div class="page-head">
        <h2 class="float-start">Hotel Onboarding Add Rooms</h2>
        <div class="float-end">
            <a class="btns back-btn" href="<?php echo site_url('hotel_onboard');?>">
                <i class="lni lni-arrow-left"></i>Back
            </a>
        </div>
    </div>

    <?php if($this->session->flashdata('success_msg')) { ?>
        <div style="color:green">
            <?php echo $this->session->flashdata('success_msg'); ?>
        </div>
    <?php } ?>

    <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url("hotel_onboard/room_insert"); ?>" class="form-horizontal">
        <div class="page-content">
            <div class="form-box">
                <div class="mb-3">
                    <button id="rowAdder" type="button" class="btn btn-dark">
                        <span class="bi bi-plus-square-dotted"></span> ADD
                    </button>

                    <div id="newinput">
                        <div id="row">
                            <?php if(!empty($rooms_rows)){
                                $room_image_arr=[];
                                $i=0;
                                    foreach($rooms_rows as $room){ 
                            ?>
                            <div class="row">
                                <div class="col">
                                    <label for="hotelName" class="form-label">Room</label>
                                    <input type="text" class="form-control m-input" name="room_name[]" value="<?= set_value('room_name[]')? set_value('room_name[]'): $room->ho_hotel_onb_room_name ?>">
                                </div>
                                <div class="col">
                                    <label for="hotelName" class="form-label">Type</label>
                                    <select class="selectbox" name="room_type[]">
                                        <?php if(!empty($room_types)) { ?>
                                            <option value="">Select Room Types</option>
                                            <?php foreach($room_types as $rtype) { ?>
                                                <option value="<?= htmlspecialchars($rtype->ho_roomtype_id) ?>"<?php  if($rtype->ho_roomtype_id==$room->ho_onb_room_type){ echo "selected";}?>>
                                                    <?= htmlspecialchars($rtype->ho_room_type_name) ?>
                                                </option>
                                            <?php } ?>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col">
                                    <label for="location" class="form-label">Image</label>
                                    <input class="form-control m-input" name="room_image[]" id="room_image" type="file">
                                    <img src="<?=base_url()?>../b2c/dev/uploads/hotel_onboard/rooms/<?=$room->ho_onb_image?>" width="80px;" height="80px;">
                                </div>
                                <div class="col">
                                    <label for="activity" class="form-label">Description</label>
                                    <textarea class="form-control m-input" name="ho_room_desc[]" ><?= set_value('ho_room_desc[]')? set_value('ho_room_desc[]'): $room->ho_onb_desc ?></textarea>
                                
                                </div>
                                <div class="col">
                                    <a onclick="delete_row('<?=$room->hotel_onb_room_pri_id ?>')">
                                    <button class="btn btn-danger delete-row" type="button">
                                        <i class="bi bi-trash"></i> Delete
                                    </button></a>
                                </div>
                                <input type="hidden" value="<?=$room->ho_onb_image?>" name="room_image_old[]">
                                <input type="hidden" value="<?=$room->hotel_onb_room_pri_id ?>" name="pri_id[]">
                            </div>
                          
                            <?php
                       
                        }}?>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    
                    <input type="hidden" value="<?=$hotel_onboarding_id?>" name="hotel_onboarding_id">
                  
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </div>
        </div>
    </form>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        let counter = <?php echo $initialCounterValue; ?>;
        const roomTypes = `<?php foreach($room_types as $rtype) { ?>
                                <option value="<?= htmlspecialchars($rtype->ho_roomtype_id) ?>">
                                    <?= htmlspecialchars($rtype->ho_room_type_name) ?>
                                </option>
                            <?php } ?>`;

        $("#rowAdder").click(function () {
            let newRowAdd = `
                <div class="row">
                    <div class="col">
                        <label for="hotelName" class="form-label">Room</label>
                        <input type="text" class="form-control m-input" name="room_name[]" >
                    </div>
                    <div class="col">
                        <label for="hotelName" class="form-label">Type</label>
                        <select class="selectbox" name="room_type[]">
                            ${roomTypes}
                        </select>
                    </div>
                    <div class="col">
                        <label for="location" class="form-label">Image</label>
                       <input class="form-control m-input" name="room_image[]" id="room_image" type="file">
                    </div>
                    <div class="col">
                        <label for="activity" class="form-label">Description</label>
                        <textarea class="form-control m-input" name="ho_room_desc[]" id="ho_room_desc"></textarea>
                    </div>
                    <div class="col">
                        <button class="btn btn-danger delete-row" type="button">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </div>
                </div>`;
            
            $('#newinput').append(newRowAdd);
            counter++;
        });

        // Delete row function
        $(document).on('click', '.delete-row', function () {
            $(this).closest('.row').remove();
        });
    });

  
</script>

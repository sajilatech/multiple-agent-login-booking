<?php 
                              $images = json_decode($row->hotel_onboarding_multiple_image , true); 
                          
                              if(!empty($images)){
                              $img_count=count($images);
                              if (is_array($images)) {
                                foreach($images as $image){ 
                                
                                 // for($i=0;$i<$img_count;$i++){ ?>
                                      <div class="image-container" style="position: relative; display: inline-block; margin-right: 10px;" >
                                          <img src="<?=base_url()?>../b2c/dev/uploads/hotel_onboard/main_multiple/<?=$image['image'];?>" width="100" height="100" alt="">
                                          <input type="hidden" name="multiimage_old[]" value="<?=$image['id'] ;?>">
                                          <a  onclick="return deleteImage('<?=$row->hotel_onboarding_id;?>','<?=$image['id'];?>','<?=site_url('hotel_onboard/delete_single_image')?>');">Delete
                                         
                                  </a>
                                      </div>
                                  <?php }
                              }
                            }
                            else { echo 'No Images Selected! ';}
                              ?>
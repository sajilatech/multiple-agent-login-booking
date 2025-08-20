<?php 
                                      $image_array = json_decode($images, true);
                                          $count=count($image_array);
                                          ?>
                                          <?php for($i=0;$i<$count;$i++){ ?>
                                          <img src="<?=base_url()?>../B2C/uploads/holiday/multiple/<?=$image_array[$i];?>" height="50px" width="50px">
                                         
                                          <a onClick="delete_image('<?=$id?>','<?=$image_array[$i];?>')"> <i class="fa fa-trash" aria-hidden="true"></i></a>

                                          <input type="hidden" name="image[]" value="<?php echo $images;?>"></div>
                                          <?php  }?>
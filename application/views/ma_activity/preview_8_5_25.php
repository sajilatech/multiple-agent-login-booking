<style>
    .small-input {
    width: 80px; 
}
</style>

<main class="col-10 ">
   
          <div class="page-body">
  
              <div class="page-head">
        <h2 class="float-start"><?=$this->lang->line('activity') ?></h2>
                 
       
              </div>
			
              
              <div class="page-content">
           <div class="form-box">
		 

           
               <?php 
               
               $titledetails = json_decode($row['activity_title']); 
                                    $English_title =  $titledetails[0]->english;
                                    $Arabic_title =  $titledetails[0]->arabic; 
                                 
                                    /*$discription_details = json_decode($row->discription);
                                    $discription_eng =  $discription_details[0]->english;
                                    $discription_arab =  $discription_details[0]->arabic;
                                    
                                    $addressArr = json_decode($row->address); 
                                    $addressArr=$addressArr;
                                    $address_eng =  $addressArr->english;
                                    $address_arab =  $addressArr->arabic;
                                    
                                    */
                                   print_r($Arabic_title);
                                    ?>
                                   
                                     <div class="row">
					<div class="col-6">
                    <div class="mb-3">
                
                            
                      
                        <div class="row">
                            <div class="col">
                               
                               <?php echo $English_title?>
                               
                            </div>
                            <div class="col">
                              
                               <?php echo $Arabic_title?>
                               
                            </div>
                        </div>
                        
                        </div>
                        </div>
                                    
                
                  

              </div>
              </div></div>
      </main> 
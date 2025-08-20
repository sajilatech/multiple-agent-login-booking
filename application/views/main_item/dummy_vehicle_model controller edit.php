 case 'vehicle_model':
                    $pri_id=$this->input->post('pri_id');
               
                    $condi=array('tv_category_id'=>$pri_id);
                    $select=array('tv_category_name','tv_category_parent_id');
                    $row=$this->model->get_row_by_id('tv_category', $select, $condi);
                   
                    $c=array('tv_category_id'=>$row->tv_category_parent_id);
                    
                    $sub_cate_row=$this->model->get_row_by_id('tv_category', $select, $c);
                    
                
                    $cat_condi=array('tv_category_delete'=>0, 'tv_category_status'=>1,'tv_category_type'=>'category');
                    $cat_select=array('tv_category_id','tv_category_name', 'tv_category_status','tv_category_parent_id','tv_category_created_at');
                    $category_rows=$this->model->get_all("tv_category",$cat_select, $cat_condi);

                    $sub_condi=array('tv_category_delete'=>0, 'tv_category_status'=>1,'tv_category_type'=>'subcategory');
                    $sub_select=array('tv_category_id','tv_category_name', 'tv_category_status','tv_category_parent_id','tv_category_created_at');
                    $sub_category_rows=$this->model->get_all("tv_category",$sub_select, $sub_condi);
                    $category_id=$sub_cate_row->tv_category_parent_id;
                  
                    $data['pri_id']=$pri_id;
                    $data['type']=$type;
                   
                    $response_model = '<input type="text" name="vehicle_name" id="vehicle_name_' . $pri_id . '" value="' . (set_value("vehicle_name") ? set_value("vehicle_name") : $row->tv_category_name) . '">';

                    $response_category = '<select name="category" id="category_' . $pri_id . '" class="selectbox" data-validation="required">
                    <option value="">Select Category</option>';

                                foreach ($category_rows as $raw) {
                                $selected = ($raw->tv_category_id == $category_id) ? 'selected' : ''; 
                                $response_category .= '<option value="' . $raw->tv_category_id . '" ' . $selected . '>' . $raw->tv_category_name . '</option>'; // Construct option
                                }

                        $response_category .= '</select>';
                               
                        
                        $response_sub = '<select name="subcategory" id="subcategory_' . $pri_id . '" class="selectbox" data-validation="required">
                        <option value="">Select Sub Category</option>';
    
                            foreach ($sub_category_rows as $raw) {
                                $selected = ($raw->tv_category_id == $row->tv_category_parent_id) ? 'selected' : ''; // Check if this option should be selected
                                $response_sub .= '<option value="' . $raw->tv_category_id . '" ' . $selected . '>' . $raw->tv_category_name . '</option>'; // Construct option
                            }
                            
                            $response_sub .= '</select>';

                            $response_btn = '
                            <input type="hidden" name="type" id="type_' . $pri_id . '" value="' . htmlspecialchars($type, ENT_QUOTES) . '">
                            <input type="hidden" name="pri_id" id="pri_id_' . $pri_id . '" value="' . htmlspecialchars($pri_id, ENT_QUOTES) . '">
                            <button type="button" onclick="updateRow(' . htmlspecialchars($pri_id, ENT_QUOTES) . ')">Go</button>';

                            $response_result_arr=array(
                                'category'=>$response_category,
                                'subcategory'=>$response_sub,
                                'model'=>$response_model,
                                'button'=>$response_btn
                            );
                           
                            echo json_encode(array(
                                'success' => true,
                               'response' => $response_result_arr
                            ));
                            

                   // echo $response;
                    break;

<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');



class famous_place extends CI_Controller 

{

		public $from;

		public $head;

		public $mailConfig;

        var $per_page=10;
        
        var $title;



	public function __construct()

	{

		parent::__construct();

       

        $this->load->model('common_model', 'model');

        $this->load->library('form_validation');

		$this->load->model('admin_model');

        $this->load->helper('pagination_helper');

        $this->load->helper('file_helper');

		$this->load->helper('url');

        $language = $this->session->userdata('site_lang') ?? 'english';

        $this->lang->load('sidemenu', $language);

        $this->lang->load('common', $language);

        $this->lang->load('activity', $language);
    
       $this->title='Famous Place';

      

    }



    function index(){ 

        if(!$this->session->userdata('mazaya_in'))

        {

            redirect('madmin/index','refresh');

        }

        $data['title']=$this->title;

        $admin=$this->session->userdata('mazaya_in');

         $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;

        $datas['adm']=$admin;

        $condi=array('delete'=>'0'); 

        $select = array(

            'id', 

            'area', 'name',

           'lat',

           'lng','img','type','amenities','status'

         

        ); 

      

        $row=$this->model->get_all_by_order('famous_place',$select, $condi,'id','DESC');

        $count=count($row);

        $datas['links']=get_pagination(base_url(). "famous_place/ajax_list/", $count, $this->per_page, 3);

        $get_pagination_result=$this->model->pagination_get_all('famous_place', $select, $condi, $this->per_page, $page,'id','DESC');

     

        $datas['table_rows']=$get_pagination_result;

        $this->load->view('layout/header_view',$datas);

        $this->load->view('layout/sidebar_view',$datas);

        $this->load->view('famous_place/index',$datas);

        $this->load->view('layout/footer_view');

    }

    

    function ajax_list(){

          if(!$this->session->userdata('mazaya_in'))

        {

            redirect('madmin/index','refresh');

        }

        $data['title']=$this->title;

        $admin=$this->session->userdata('mazaya_in');

         $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;

        $datas['adm']=$admin;

        $condi=array('delete'=>'0'); 

        $select = array(

            'id', 

            'area', 'name',

           'lat',

           'lng','img','type','amenities','status'

         

        ); 

      

        $row=$this->model->get_all_by_order('famous_place',$select, $condi,'id','DESC');

      

        $count=count($row);

        $datas['links']=get_pagination(base_url(). "famous_place/ajax_list/", $count, $this->per_page, 3);

        $get_pagination_result=$this->model->pagination_get_all('famous_place', $select, $condi, $this->per_page, $page,'id','DESC');

        $datas['table_rows']=$get_pagination_result;

      

        $this->load->view('famous_place/ajax_list',$datas);

       

    }

        

    



    function create(){



        if(!$this->session->userdata('mazaya_in'))

        {

            redirect('madmin/index','refresh');

        }

        $data['title']=$this->title;

        $admin=$this->session->userdata('mazaya_in');

        $datas['adm']=$admin;

        $condi=array('fplace_type_delete'=>0);  

        $select = array(

            'fplace_type_id', 

            'fplace_type_name'

        ); 

      

        $datas['type']=$this->model->get_all_by_order('fplace_type',$select, $condi,'fplace_type_id','ASC');

        $this->load->view('layout/header_view',$datas);

        $this->load->view('layout/sidebar_view',$datas);

        $this->load->view('famous_place/add',$data);

        $this->load->view('layout/footer_view');



    }



    function insert(){

       $this->form_validation->set_rules('name_eng', ' Name in English','trim|required|xss_clean');

     $this->form_validation->set_rules('name_arab', ' Name in Arabic','trim|required|xss_clean');

		$this->form_validation->set_rules('type', 'Type','trim|required|xss_clean');

		 $this->form_validation->set_rules('lng', 'Longittude','trim|required|xss_clean');

         $this->form_validation->set_rules('latti', 'Lattitude','trim|required|xss_clean');

         $condi=array('fplace_type_delete'=>0); 
         $data['title']=$this->title;
         $select = array(

             'fplace_type_id', 

             'fplace_type_name'

         ); 

        

         $datas['type']=$this->model->get_all_by_order('fplace_type',$select, $condi,'fplace_type_id','ASC');

         if($this->form_validation->run() == FALSE) { 

			$data['errors']=validation_errors();

			$this->load->view('layout/header_view',$datas);

			$this->load->view('layout/sidebar_view',$datas);

			$this->load->view('famous_place/add',$data);

			$this->load->view('layout/footer_view');

		}

		else { 

		      $tittle1=$this->input->post('name_eng');

            $tittle2=$this->input->post('name_arab');

            

            $titleData[]     =   array(

                'english'    => $tittle1,

                'arabic'    => $tittle2

            );

           $name_json    =   json_encode($titleData); 

            $discription1=$this->input->post('description_eng');

           $discription2=$this->input->post('description_arab');

           



                $discriptionData[]     =   array(

                    'english'    => $discription1,

                    'arabic'    => $discription2

                );

            $desc_json    =   json_encode($discriptionData);

            $features_eng = $this->input->post('features_eng');

            $features_arab = $this->input->post('features_arab');

            $features_arr = [];



         

            if (!empty($features_eng)) {

                $count = count($features_eng);

            

                for ($i = 0; $i < $count; $i++) {

                    $id = $i + 1;

                    $features_arr[] = array(

                      

                        'english' => $features_eng[$i],

                        'arabic' => $features_arab[$i]

                    );

                }

            $features_json=json_encode($features_arr);

          

            }

           



            if (!empty($_FILES['userfile']['name']) ) { 

                $allowed_types='jpg|JPG|JPEG|jpeg|gif|GIF|png|PNG';

                $ext=pathinfo($_FILES['userfile']['name'], PATHINFO_EXTENSION);

                $randomnumber = rand(123456,654321);

                $newfilename = $randomnumber . "." . $ext ;

                $foractual=$newfilename;

                $upload_result= handle_file_upload('userfile','../b2c/dev/uploads/famous_place/', $allowed_types,'',$newfilename);

                if(empty($upload_result['upload_data']['error'])){

                    

                }

                else{ 

                         $newfilename = $newfilename;

                     }

            

            }

            else{

               $newfilename = "default.jpg";

            }

            $lati=$this->input->post('latti');

          

            $fields=array(

                'name'=>trim($name_json),

                'area'=>trim($this->input->post('area')),

                'opening_time'=>$this->input->post('opening'),

                  'closing_time'=>$this->input->post('closing'),

                'lat'=>trim($lati),

                'lng'=>trim($this->input->post('lng')),

                'img'=>$newfilename,

               'type'=>$this->input->post('type'),

               'description'=>$desc_json,

                'amenities'=>$features_json,

                'created_at'=>date('Y-m-d h:i:s')

            );  

           

           $id= $this->model->insert_data('famous_place', $fields);

            if( $id ) {;

				$this->session->set_flashdata('success_msg', 'Entries created successfully.');

				redirect('famous_place/edit'."/".$id);

			} else {

				$this->session->set_flashdata('warning_msg', 'Something went wrong.');

				redirect('famous_place/create');

			}

        }

    }



   function edit($id){

    if(!$this->session->userdata('mazaya_in'))

    {

        redirect('madmin/index','refresh');

    }

    $data['title']=$this->title;

    $admin=$this->session->userdata('mazaya_in');

    $datas['adm']=$admin;

    $condi=array('fplace_type_delete'=>0); 

    $select = array(

        'fplace_type_id', 

        'fplace_type_name'

    ); 

   

    $datas['type']=$this->model->get_all_by_order('fplace_type',$select, $condi,'fplace_type_id','ASC');

    $condi=array('id'=>$id); 

    $select = array(

        'id',

        'area', 

        'name', 'description',

       'lat','opening_time','closing_time',

        'lng',

         'img','type','amenities'

    ); 

   

    $row=$this->model->get_row_by_id('famous_place',$select, $condi);

   // print_r($row);

    $data['row']=$row;

    $this->load->view('layout/header_view',$datas);

    $this->load->view('layout/sidebar_view',$datas);

    $this->load->view('famous_place/edit',$data);

    $this->load->view('layout/footer_view');



   }



   function update(){

    if(!$this->session->userdata('mazaya_in'))

    {

        redirect('madmin/index','refresh');

    }

    $data['title']=$this->title;

    $admin=$this->session->userdata('mazaya_in'); 

    $datas['adm']=$admin;

    $pri_id=$this->input->post('pri_id');

  

    $fpcondi=array('fplace_type_delete'=>0); 

    $fpselect = array(

        'fplace_type_id', 

        'fplace_type_name'

    ); 

   

    $datas['type']=$this->model->get_all_by_order('fplace_type',$fpselect, $fpcondi,'fplace_type_id','ASC');

    $condi=array('id'=>$pri_id); 

    $s = array(

        'area', 

        'name', 'opening_time','closing_time',

       'lat',

        'lng',

         'img','type','amenities'

    ); 

   

    $row=$this->model->get_row_by_id('famous_place',$s, $condi);

    $oldfile=$row->img;

    $data['row']=$row;

    $this->form_validation->set_rules('name_eng', ' Name in English','trim|required|xss_clean');

     $this->form_validation->set_rules('name_arab', ' Name in Arabic','trim|required|xss_clean');

    $this->form_validation->set_rules('type', 'Type','trim|required|xss_clean');

     $this->form_validation->set_rules('lng', 'Longittude','trim|required|xss_clean');

     $this->form_validation->set_rules('latti', 'Lattitude','trim|required|xss_clean');



     if($this->form_validation->run() == FALSE) { 

        $datas['errors']=validation_errors();

        $this->load->view('layout/header_view',$datas);

        $this->load->view('layout/sidebar_view',$datas);

        $this->load->view('famous_place/edit',$datas);

        $this->load->view('layout/footer_view');

    }

    else {   $tittle1=$this->input->post('name_eng');

            $tittle2=$this->input->post('name_arab');

            

            $titleData[]     =   array(

                'english'    => $tittle1,

                'arabic'    => $tittle2

            );

           $name_json    =   json_encode($titleData); 

            $discription1=$this->input->post('description_eng');

           $discription2=$this->input->post('description_arab');

           



                $discriptionData[]     =   array(

                    'english'    => $discription1,

                    'arabic'    => $discription2

                );

            $desc_json    =   json_encode($discriptionData);



            $features_eng = $this->input->post('features_eng');

            $features_arab = $this->input->post('features_arab');

            $features_arr = [];



         

            if (!empty($features_eng)) {

                $count = count($features_eng);

            

                for ($i = 0; $i < $count; $i++) {

                    $id = $i + 1;

                    $features_arr[] = array(

                      

                        'english' => $features_eng[$i],

                        'arabic' => $features_arab[$i]

                    );

                }

            $features_json=json_encode($features_arr);

          

            }



            if (!empty($_FILES['userfile']['name']) ) { 

                $file_path='../b2c/dev/uploads/famous_place/';

                $allowed_types='jpg|JPG|JPEG|jpeg|gif|GIF|png|PNG';

                $ext=pathinfo($_FILES['userfile']['name'], PATHINFO_EXTENSION);

                $randomnumber = rand(123456,654321);

                $newfilename = $randomnumber . "." . $ext ;

                $foractual=$newfilename;

                $upload_result= handle_file_upload('userfile',$file_path, $allowed_types,'',$newfilename);

                if(empty($upload_result['upload_data']['error'])){

                  

                   if (file_exists($file_path.$oldfile)) {

                    $delete_res=delete_file($file_path,$oldfile);

                 }

                }

                else{ 

                      // $newfilename = $oldfile;

                      $datas['error']=$upload_result['upload_data']['error'];

                        $this->load->view('layout/header_view',$datas);

                        $this->load->view('layout/sidebar_view',$datas);

                        $this->load->view('famous_place/edit',$datas);

                        $this->load->view('layout/footer_view');

                     }

            

            }

            else{

               $newfilename = $oldfile;

            }

            $lati=$this->input->post('latti');



        $fields=array(

             'name'=>$name_json,

                'area'=>trim($this->input->post('area')),

                'opening_time'=>$this->input->post('opening'),

                  'closing_time'=>$this->input->post('closing'),

                'lat'=>trim($lati),

                'lng'=>trim($this->input->post('lng')),

                'img'=>$newfilename,

               'type'=>$this->input->post('type'),

                'amenities'=>$features_json,

                'description'=>$desc_json,

                'updated_at'=>date('Y-m-d h:i:s')

        );  

       $result=$this->model->alter('famous_place', $condi, $fields);

        if( $result ) {

            $this->session->set_flashdata('success_msg', 'Entries updated successfully.');

            redirect('famous_place/edit'."/".$pri_id);

        } else {

            $this->session->set_flashdata('warning_msg', 'Something went wrong.');

            redirect('famous_place/edit'."/".$pri_id);

        }



    }



    

}



function status($id, $status){

    $condi=array('id'=>$id);

    if($status=='0'){

        $field=array('status'=>0);	

    }

    else{

        $field=array('status'=>1);		

       

    }

    $this->model->alter('famous_place',$condi ,$field);		

    redirect('famous_place');

    

}



 function drop($row='')

    {

        if(!$this->session->userdata('mazaya_in'))

        {

            redirect('madmin/index','refresh');

        }

        $admin=$this->session->userdata('mazaya_in');

        $datas['adm']=$admin;
        $data['title']=$this->title;
		$condi=array('id'=>$row);

		$data=array('delete'=>1);		

		$result=$this->model->alter('famous_place', $condi, $data);

		if($result) {

			$this->session->set_flashdata('success_msg', 'Deleted Successfully');

			redirect('famous_place');

		}else {

			$this->session->set_flashdata('warning_msg', 'Something went wrong.');

			redirect('famous_place');

		}

	}

	

	function search_list(){

    $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
    $data['title']=$this->title;
    if($_POST)

    {

        $name=$this->input->post('name');



    }

    else

    {

        $name="";

    }

    if($name=="")

    {

        

        $name=$this->session->userdata("name");

    }

    else

    {

        

        $this->session->set_userdata("name",$name);

       

    }

    

    

      $select2 = array(

        'id', 

        'area', 'name',

       'lat',

       'lng','img','type','amenities','status'

     

    ); 

    if($name!="" )

    {

         $con=array('delete'=>'0',

      'area LIKE' => '%' . $name . '%'



      );

    }

    else{

         $con=array('delete'=>'0'

      );

      

    }

     $list=$this->model->get_all('famous_place', $select2, $con);

    $count=count($list);

   

    $datas['links']=get_pagination(base_url(). "famous_place/search_list/", $count, $this->per_page, 3);

     $get_pagination_result=$this->model->pagination_get_all('famous_place', $select2, $con, $this->per_page, $page,'id','DESC');



    $datas['table_rows']=$get_pagination_result;

    $this->load->view('famous_place/ajax_list', $datas);

    



 }





}
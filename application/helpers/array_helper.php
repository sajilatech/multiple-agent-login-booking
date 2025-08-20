<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');


function agent_type() {
    $array=array(
        array(
            'id' => '1', //1-Admin, 2-Company/Agent, 3-Accountant, 4-Editor
            'type' => 'Admin', //Vendor admin
        ),
        array(

            'id' => '2',
            'type' => 'Sub Admin', // admin created agent
        ),
        array(

            'id' => '3',
            'type' => 'Editor',

        ),
        array(
            'id' => '4',
            'type' => 'Accountant'
        ),

    );
        return $array;
    }

    function restricted_regions() {
       
         $array=    array(

                'actions' => array('3'),
                'booking' => array('3'),
                'modules'=>array('4'),
                'usermanagement'=>array('3','4')
            
        );
        return $array;
    }

    function access_regions() {
       
        $array=    array(
               'agent_company_access'=>array('1'),
               'usermanagement'=>array('1','2')
           
       );
       return $array;
   }

function no_times_use(){

    

    $array=array(

                array(

                    'id' => '1',

                    'type' => 'One Time Use'

               

                ),

                array(

                    'id' => '2',

                    'type' => 'Common Use'

                )

        

        

        );

        return $array;



}



function accessible_child_adult(){

        $array=array(

            array(

            'id' => '1',

            'type' => 'Adult',

           

        ),

        array(

            'id' => '2',

            'type' => 'Child'

        ),

         array(

            'id' => '3',

            'type' => 'Both Adult & Child'

        )

        

        );

        return $array;

    }



    function discount_type(){

        $array=array(array(

            'id' => '1',

            'type' => 'Fixed',

           

        ),

        array(

            'id' => '2',

            'type' => 'Percentage'

        ));

        return $array;

    }

    

    function activity_time_array() {

        $array=array(

            array(

                'id' => '1',

                'type' => 'Morning',

               

            ),

            array(

                'id' => '2',

                'type' => 'Evening'

            ),

            array(

                'id' => '3',

                'type' => 'Night'

            )

        );

            return $array;

        }



        function module_array() {

            $array=array(

                array(

                    'id' => '1',

                    'type' => 'Activity', //1=Activity, 2=Transport, 3=Hotel Onboarding, ,4=Holiday Packages, 5=Restaurant

                   

                ),

                array(

                    'id' => '2',

                    'type' => 'Transport'

                ),

                array(

                    'id' => '3',

                    'type' => 'Hotel Onboarding'

                ),

                array(

                    'id' => '4',

                    'type' => 'Holiday Packages',

                ),

                array(

                    'id' => '5',

                    'type' => 'Restaurant'

                ),

                 array(

                    'id' => '6',

                    'type' => 'Coupons'

                )

                );

                return $array;

            }



        function payment_mode_array() {

            $array=array(

                array(

                    'id' => '1',

                    'type' => 'Online',

                    'sub_types' => array(

                        array(

                            'id' => '1',

                            'type' => 'Net Banking'

                        ),

                        array(

                            'id' => '2',

                            'type' => 'Card Payment'

                        )

                    )

                ),

                array(

                    'id' => '2',

                    'type' => 'Cash'

                )

            );

                return $array;

            }



           



            function days_array() {

                $array=array(

                    array(

                        'id' => '1',

                        'type' => 'Sunday',

                       

                    ),

                    array(

                        'id' => '2',

                        'type' => 'Monday'

                    ),

                    array(

                        'id' => '3',

                        'type' => 'Tuesday'

                          

                    ),

                    array(

                        'id' => '4',

                        'type' => 'Wedesday'

                          

                    ),

                    array(

                        'id' => '5',

                        'type' => 'Thursday'

                          

                    ),

                    array(

                        'id' => '6',

                        'type' => 'Friday'

                          

                    ),

                    array(

                        'id' => '7',

                        'type' => 'Saturday'

                          

                    )

                

                );

                

               

                    return $array;

                }

                

                

                function modules_listing() {

                        $array=array(

                            array(

                                'id' => '1',

                                'type' => 'Activity',

                               

                            ),

                            array(

                                'id' => '2',

                                'type' => 'Transport'

                            ),

                           

                            array(

                                'id' => '3',

                                'type' => 'Hotel Onboarding'

                            ),

                            array(

                                'id' => '4',

                                'type' => 'Holiday Packages',

                            ),

                            array(

                                'id' => '5',

                                'type' => 'Restaurant'

                            ),

                             array(

                    'id' => '6',

                    'type' => 'Coupons'

                )

                        );

                            return $array;

                        }



                function transmission_type() {

                    

                        $array=array(

                            array(

                                'id' => '1',

                                'type' => 'Automatic',

                               

                            ),

                            array(

                                'id' => '2',

                                'type' => 'Manual'

                            ),

                        );

                        return $array;

                    }

            function pack_type() {

                

                    $array=array(

                        array(

                            'id' => '1',

                            'type' => 'Customizable',

                        ),

                        array(

                            'id' => '2',

                            'type' => 'Group Package'

                        ),

                    );

                        return $array;

                    }



                    function fair_type() {

                

                        $array=array(

                            array(

                                'id' => '1',

                                'type' => 'Regular',

                            ),

                            array(

                                'id' => '2',

                                'type' => 'Student',

                            ),

                            array(

                                'id' => '3',

                                'type' => 'Senior Citizen',

                            ),

                            array(

                                'id' => '4',

                                'type' => 'Special Needs'

                            ),

                        );

                            return $array;

                        }



            function miage_or_kilometers() {

                        $array=array(

                            array(

                                'id' => '1',

                                'type' => 'Limited',

                               

                            ),

                            array(

                                'id' => '2',

                                'type' => 'Unlimited'

                            ),

                        );

                            return $array;

            }



            

            function rating_array() {

                

                            $array=array(

                                array(

                                    'id' => '1',

                                    'number' => '1',

                                ),

                                array(

                                    'id' => '2',

                                    'number' => '2',

                                ),

                                array(

                                    'id' => '3',

                                    'number' => '3',

                                ),

                                array(

                                    'id' => '4',

                                    'number' => '4',

                                ),

                                array(

                                    'id' => '5',

                                    'number' => '5'

                                ),

                            );

                                return $array;

                }



                function price_type() {

                    $array=array(

                            array(

                                'id' => 'hourly',

                                'type' => 'Hourly',

                               

                            ),

                            array(

                                'id' => 'daily',

                                'type' => 'Daily'

                            ),

                            array(

                                'id' => 'weekly',

                                'type' => 'Weekly'

                            ),

                            array(

                                'id' => 'monthly',

                                'type' => 'Monthly'

                            )

                        );

                        return $array;

                    }

                    

                     function booking_status() {

                        $array=array(

                            array(

                                'id' => '1',

                                'type' => 'Under Processing',

                               

                            ),

                            array(

                                'id' => '2',

                                'type' => 'Booking Confirmed'

                            ),

                           

                            array(

                                'id' => '3',

                                'type' => 'Cancelled'

                            ),

                           

                        

                        );

                        

                       

                            return $array;

                    }



                    function flight_array() {

                        $array = array(

                            array(

                                'id' => '1',

                                'type' => 'With Flight',

                                'sub_types' => array(

                                    array(

                                        'id' => 'round',

                                        'type' => 'Round Trip'

                                    ),

                                    array(

                                        'id' => 'oneway',

                                        'type' => 'One Way'

                                    )

                                )

                            ),

                            array(

                                'id' => '2',

                                'type' => 'Without Flight'

                            )

                        );

                        

                            return $array;

                        }



                            
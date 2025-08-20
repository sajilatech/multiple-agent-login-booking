<?php if (!function_exists('generate_otp')) {

    function generate_otp($length = 6) {

        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';

        $otp = '';

        for ($i = 0; $i < $length; $i++) {

            $otp .= $characters[rand(0, strlen($characters) - 1)];

        }

        return $otp;

    }

   

}


if (!function_exists('filter_out')) {
function filter_out($main_array, $secondary_array){
    $allowed_agents = array_filter($main_array, function ($a) use ($secondary_array) {
        return !in_array($a['id'], $secondary_array);
    });
}

if (!function_exists('get_main_agent_id')) {
    function get_main_agent_id() {
        $CI =& get_instance();
        $admin = $CI->session->userdata('mazaya_in');
        
        if (empty($admin)) return null;

            $agent_id = null;

        if ($admin['admin_type'] == 1) {
            $agent_id = $admin['admin_id'];
        } 
        else if ($admin['admin_type'] == 2) {
            $c = ['agent_id' => $admin['admin_id']];
            $s = ['agent_type', 'agent_parent_id'];
            $get_parent_row = get_row_by_id('m_agent', $c, $s);
            $agent_id = $get_parent_row->agent_parent_id ?? null;
        } 
        else if (in_array($admin['admin_type'], [3, 4])) {
            $c = ['agent_id' => $admin['admin_id']];
            $s = ['agent_type', 'agent_parent_id'];
            $get_parent_row = get_row_by_id('m_agent', $c, $s);
            
            if (!empty($get_parent_row) && $get_parent_row->agent_type != 1) {
                $c1 = ['agent_id' => $get_parent_row->agent_parent_id];
                $get_parent_parent_row = get_row_by_id('m_agent', $c1, ['agent_parent_id']);
                $agent_id = $get_parent_parent_row->agent_parent_id ?? null;
            }
        }

        return $agent_id;
    }
}

}?>
 <style>
 /* Dropdown Button */
.dropbtn {
  background-color:  #e5e3e3;
  color: black;
  padding: 16px;
  font-size: 16px;
  border: none;
}

/* The container <div> - needed to position the dropdown content */
.dropdown {
  position: relative;
  display: inline-block;
}

/* Dropdown Content (Hidden by Default) */
.dropdown-content {
  display: none;
  position: absolute;
  background-color: #f1f1f1;
  min-width: 160px;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  z-index: 1;
}

/* Links inside the dropdown */
.dropdown-content a {
  color: black;
  padding: 12px 16px;
  text-decoration: none;
  display: block;
}

/* Change color of dropdown links on hover */
.dropdown-content a:hover {background-color: #ddd;}

/* Show the dropdown menu on hover */
.dropdown:hover .dropdown-content {display: block;}

/* Change the background color of the dropdown button when the dropdown content is shown */
.dropdown:hover .dropbtn {background-color:  #d5d4d4;} 
</style>



<?php //$func_name=$this->uri->segment(2); print_r($func_name);?>
<div class="dropdown">
<button class="dropbtn" type="button">
<a href="<?php echo site_url("ma_logs/index");?>" class="btn bg-navy btn-flat margin" >Login History Log</a></button>
</div>


 <div class="dropdown">
  <button class="dropbtn">Administration Log</button>
  <div class="dropdown-content">
    <a href="<?php echo site_url("ma_logs/branch_log");?>">Branch Log</a>
    <a href="<?php echo site_url("ma_logs/staff_logs");?>">Staff Management Log</a>
  </div>
</div> 

<div class="dropdown">
<button class="dropbtn" type="button" >
<a href="<?php echo site_url("ma_logs/modification_log");?>"  class="btn bg-navy btn-flat margin">Bookings Log</a></button>
</div>









<style>
.top-menu {
    background-color: rgba(138, 21, 56);
    overflow: hidden;
}

.top-menu ul {
    list-style-type: none;
    margin: 0;
    padding: 0;
    display: flex;
}

.top-menu li {
    flex: 1;
    text-align: center;
}

.top-menu li a {
    display: block;
    color: white;
    text-align: center;
    padding: 14px 16px;
    text-decoration: none;
    transition: background-color 0.3s ease;
}

.top-menu li a:hover {
    background-color:rgba(138, 21, 56);
}

/* Active menu item */
.top-menu li a.active {
    background-color: white; /* Green background for the active item */
    color:rgba(138, 21, 56);
}
</style>


<nav class="top-menu">
        <ul>
       <?php 
          if($p=='category'){?>
          <li><a  class="active"><?php echo $this->lang->line('category'); ?></a></li>
     <?php     }
          else{?>
          <li><a href="<?php echo site_url('activity_category/category');?>" > <?php echo $this->lang->line('category'); ?></a></li>
          <?php }?>

          
          <?php if($p=='subcategory'){?>
            <li><a   class="active"> <?php echo $this->lang->line('sub_category'); ?></a></li>
            <?php } else{?>
              <li><a href="<?php echo site_url('activity_category/sub_category');?>" >  <?php echo $this->lang->line('sub_category'); ?></a></li>
              <?php }?>

              
            
        </ul>
    </nav>
<div class="open-nav-menu">
    <span></span>
</div>
<div class="menu-overlay">

</div>
<!-- navigation menu start -->
<nav class="nav-menu">
    <div class="close-nav-menu">
        <i class="fa-solid fa-xmark"></i>
    </div>

    <?php
    wp_nav_menu(array(
        'theme_location'    => 'primary-menu',
        'menu_id'           => 'primary-menu',
        'menu_class'        => 'menu',
    ));
    ?>

    <div class="sidebar-area">
        <?php
            if (is_active_sidebar('header-section')) {
                dynamic_sidebar('header-section');
        } ?>
    </div>
</nav>

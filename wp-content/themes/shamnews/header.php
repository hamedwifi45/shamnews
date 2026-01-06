<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head()?>
    <title><?php bloginfo('name') ?></title>
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg fixed-top" <?php if( is_admin_bar_showing()) {?> style="position: absolute; top: 32px;" <?php } ?>>
            <div class="container">
              <a class="navbar-brand" href="<?php echo get_home_url()?>"><?php bloginfo('name') ?></a>
              <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
              </button>
              <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <!-- <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                  <?php
                    $cat = get_categories();
                    foreach($cat as $category) {
                      ?>
                      <li class="nav-item">
                          <?php echo '<a class="nav-link" href="' . esc_url(get_category_link($category->term_id)) . '">' . esc_html( $category->name ) . '</a>' ?>
                      </li>
                    <?php } ?>
                </ul> -->
                <?php 
                wp_nav_menu( array( 
                  'theme_location' => 'my-custom-menu',
                  'container' => false,
                  'menu_class' => 'navbar-nav me-auto mb-2 mb-lg-0',
                ) );
                
                ?>
                <div class="login">
                  <?php if(is_user_logged_in()) : 
                      global $current_user;
                    ?>
                    <img src="<?php echo get_avatar_url($current_user->user_email); ?>" alt="<?php echo esc_attr($current_user->display_name); ?>" class="rounded-circle w-50 h-50" />
                    <div class="login-container mt-3" style="height: 150px; margin-right:10px;">
                    <p>
                      <?php echo ' مرحبا '. $current_user->display_name;?>
                      <a style="font-size: 0.875rem !important;" class="mt-2 btn w-100 button" href="<?php echo esc_url(admin_url('profile.php')) ;?>">الملف الشخصي</a>
                      <a style="font-size: 0.875rem !important;" class="mt-2 btn w-100 button" href="<?php echo esc_url(wp_logout_url(home_url()))?>">تسجيل الخروج</a>
                    </p>
                    </div>
                    <?php else :?>
                    <i class="fa-solid fa-user"></i>
                    <div class="login-container">
                        <a href="<?php echo esc_url(wp_login_url(home_url())) ?>" style="font-size: 0.875rem !important;" class="mt-2 btn w-100 button">تسجيل الدخول</a>


                        <a href="<?php echo esc_url(wp_registration_url(home_url())) ?>" style="font-size: 0.875rem !important;" class="mt-2 btn w-100 button">حساب جديد</a>
                    </div>
                    <?php endif; ?>
                </div>
                
                
                <?php get_search_form(); ?>
              </div>
            </div>
          </nav>
    </header>
    
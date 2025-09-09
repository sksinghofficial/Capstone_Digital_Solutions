<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header id="header" class="header bg-white py-1">
  <nav class="navbar navbar-expand-lg">
    <div class="container">

      <!-- Logo + Site Title -->
      <a class="navbar-brand d-flex align-items-center" href="<?php echo esc_url(home_url('/')); ?>">
        <?php if (has_custom_logo()) : ?>
          <?php the_custom_logo(); ?>
        <?php endif; ?>
        <span class="ms-2 site-title-text">
          <?php bloginfo('name'); ?>
        </span>
      </a>

      <!-- Mobile Toggle Button -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
              data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
              aria-expanded="false" aria-label="<?php esc_attr_e('Toggle navigation', 'capstone-digital'); ?>">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Dynamic Menu -->
      <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
        <?php
        wp_nav_menu(array(
          'theme_location' => 'primary-menu',
          'container'      => false,
          'menu_class'     => 'navbar-nav mb-2 mb-lg-0 fw-bold',
          'fallback_cb'    => '__return_false',
          'depth'          => 2,
          'walker'         => new WP_Bootstrap_Navwalker()
        ));
        ?>
      </div>
    </div>
  </nav>
</header>




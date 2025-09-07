<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header class="site-header">
  <div class="header-left">
    <h1 class="site-title">
      <a href="<?php echo home_url(); ?>"><?php bloginfo('name'); ?></a>
    </h1>
    <p class="site-description"><?php bloginfo('description'); ?></p>
  </div>

  <div class="header-right">
    <?php
      wp_nav_menu(array(
        'theme_location' => 'primary',
        'menu_class'     => 'header-menu',
      ));
    ?>
  </div>
</header>

<main class="site-main">

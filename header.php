<?php if (!defined('ABSPATH')) exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<header>
    <div class="logo">
      <span>PROHIREPRO</span>
    </div>
    <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false" aria-label="Toggle navigation">
      <span class="menu-toggle-bar"></span>
      <span class="menu-toggle-bar"></span>
      <span class="menu-toggle-bar"></span>
    </button>
    <nav class="site-nav" role="navigation" aria-label="<?php esc_attr_e('Header Menu', 'prohirepro'); ?>">
      <?php
      wp_nav_menu([
        'theme_location' => 'header_menu',
        'container'      => false,
        'menu_class'     => 'menu',
        'menu_id'        => 'primary-menu',
        'fallback_cb'    => false,
      ]);
      ?>
    </nav>
  </header>
<main class="site-main">

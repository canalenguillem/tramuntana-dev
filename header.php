<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="profile" href="https://gmpg.org/xfn/11">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header" id="site-header">
  <div class="container">
    <nav class="nav" aria-label="Navegación principal">

      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-logo" aria-label="Tramuntana — inicio">
        Tramun<span>tana</span>
      </a>

      <button class="nav-toggle" id="nav-toggle" aria-label="Abrir menú" aria-expanded="false" aria-controls="nav-links">
        <span></span><span></span><span></span>
      </button>

      <?php
      wp_nav_menu( [
        'theme_location' => 'primary',
        'container'      => false,
        'menu_class'     => 'nav-links',
        'menu_id'        => 'nav-links',
        'items_wrap'     => '<ul id="%1$s" class="%2$s" role="list">%3$s</ul>',
        'fallback_cb'    => 'tramuntana_nav_fallback',
      ] );
      ?>

    </nav>
  </div>
</header>

<!doctype html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <div id="top"></div>

  <header id="header" class="header_1">
    <div class="header_1__1">
      <h1><?php bloginfo( 'name' ); ?></h1>
      <p><?php bloginfo( 'description' ); ?></p>
    </div>
  </header>

  <?php //wp_nav_menu( array( 'theme_location' => 'primary' ) ); ?>
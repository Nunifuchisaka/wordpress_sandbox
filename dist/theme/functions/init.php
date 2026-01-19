<?php
add_action('init', function() {
  remove_action('wp_head', 'print_emoji_detection_script', 7);
  remove_action('admin_print_scripts', 'print_emoji_detection_script');
  remove_action('wp_print_styles', 'print_emoji_styles');
  remove_action('admin_print_styles', 'print_emoji_styles');
  remove_filter('the_content_feed', 'wp_staticize_emoji');
  remove_filter('comment_text_rss', 'wp_staticize_emoji');
  remove_filter('wp_mail', 'wp_staticize_emoji_for_email');

  if ( !is_admin() ) {
    $author = filter_input(INPUT_GET, 'author');
    if( $author || preg_match('#/author/.+#', $_SERVER['REQUEST_URI']) ){
      wp_redirect( home_url( '/404.php' ) );
      exit;
    }
  }

  // register_taxonomy('news_column', 'post', array(
  //   'label' => 'ニュース・コラム',
  //   'hierarchical' => true, // カテゴリ風（true）かタグ風（false）か
  //   'rewrite' => array('slug' => 'news-group'),
  //   'public' => true,
  //   'show_in_rest' => true
  // ));

  register_post_type('products', array(
    'label' => __('Products','sandbox'),
    'description' => __('Products Description','sandbox'),
    'public' => true,
    'has_archive' => true,
    'show_in_rest' => true,
    'rewrite' => array(
      'slug' => 'products',
      'with_front' => false
    ),
    'hierarchical' => false,
    'menu_position' => 5,
    'supports' => array('title','editor','thumbnail','custom-fields'),
  ));
  add_rewrite_rule(
    '^products/all/?$',
    'index.php?post_type=products&archive=all',
    'top'
  );
  add_rewrite_rule(
    '^products/all/page/([0-9]+)/?$',
    'index.php?post_type=products&archive=all&paged=$matches[1]',
    'top'
  );

}, 11, 0);
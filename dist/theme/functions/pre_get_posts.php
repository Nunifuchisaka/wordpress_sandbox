<?php
add_action('pre_get_posts', function($query) {
  if ( is_admin() || ! $query->is_main_query() ) return;

  // if ( is_page('news_column') ) {
  //   $query->set('post_type', 'post');
  //   $query->set('category__in', array(2, 3));
  //   // $query->set('posts_per_page', 10);
  // }

});
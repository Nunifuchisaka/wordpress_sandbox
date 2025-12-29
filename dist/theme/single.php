<?php get_header(); ?>

<?php if (have_posts()):
  while (have_posts()):
    the_post(); ?>
    <article class="article">
      <h1 class="h1">
        <a href="<?php the_permalink(); ?>">
          <?php the_title(); ?>
        </a>
      </h1>
      <div class="wp_content_1">
        <?php the_content(); ?>
      </div>

<?php
// --- テキスト (text) ---
$test_text = get_post_meta( get_the_ID(), 'ncf_test_text', true );
echo esc_html( $test_text );

// --- テキストエリア (textarea) ---
$test_area = get_post_meta( get_the_ID(), 'ncf_test_area', true );
echo nl2br( esc_html( $test_area ) );

// --- セレクト (select) ---
$test_select = get_post_meta( get_the_ID(), 'ncf_test_select', true );
echo esc_html( $test_select );

// --- 優先度 (Radio) (radio) ---
$choice_radio = get_post_meta( get_the_ID(), 'ncf_choice_radio', true );
echo esc_html( $choice_radio );

// --- 必要なもの (Checkbox) (checkbox) ---
$choice_check = get_post_meta( get_the_ID(), 'ncf_choice_check', true );
if ( ! empty( $choice_check ) && is_array( $choice_check ) ) {
  echo esc_html( implode(', ', $choice_check) );
}

// --- 複雑なリピーター (repeater) ---
$test_repeater_rows = get_post_meta( get_the_ID(), 'ncf_test_repeater', true );
if ( ! empty( $test_repeater_rows ) && is_array( $test_repeater_rows ) ) {
  foreach ( $test_repeater_rows as $row ) {
    // 名前
    echo esc_html( $row['sub_name'] ?? '' );
    echo '<br>';
    // 優先度 (Radio)
    echo esc_html( $row['choice_radio'] ?? '' );
    echo '<br>';
    // 必要なもの (Checkbox) (配列)
    $sub_vals = $row['choice_check'] ?? [];
    echo esc_html( implode(', ', $sub_vals) );
    echo '<br>';
  }
}

?>

    </article>
  <?php endwhile; endif; ?>

<?php get_footer();
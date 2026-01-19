<?php get_header(); ?>

<?php if (have_posts()):
  while (have_posts()):
    the_post(); ?>
    <article class="article_1">
      <header class="header_2">
        <h1>
          <?php the_title(); ?>
        </h1>
      </header>
      <div class="article_1__content wp_content_1">
        <?php the_content(); ?>
      </div>

      <?php
      // --- メイン画像 (Image) (image) ---
      $main_visual_id = get_post_meta(get_the_ID(), 'ncf_main_visual', true);
      if ($main_visual_id) {
        echo wp_get_attachment_image($main_visual_id, 'full');
      }

      // --- テキスト (text) ---
      $test_text = get_post_meta(get_the_ID(), 'ncf_test_text', true);
      echo esc_html($test_text);

      // --- テキストエリア (textarea) ---
      $test_area = get_post_meta(get_the_ID(), 'ncf_test_area', true);
      echo nl2br(esc_html($test_area));

      // --- セレクト (select) ---
      $test_select = get_post_meta(get_the_ID(), 'ncf_test_select', true);
      echo esc_html($test_select);

      // --- 優先度 (radio) ---
      $choice_radio = get_post_meta(get_the_ID(), 'ncf_choice_radio', true);
      echo esc_html($choice_radio);

      // --- オプション (checkbox) ---
      $choice_check = get_post_meta(get_the_ID(), 'ncf_choice_check', true);
      if (!empty($choice_check) && is_array($choice_check)) {
        echo esc_html(implode(', ', $choice_check));
      }

      // --- リピーター (画像もOK) (repeater) ---
      $test_repeater_rows = get_post_meta(get_the_ID(), 'ncf_test_repeater', true);
      if (!empty($test_repeater_rows) && is_array($test_repeater_rows)) {
        foreach ($test_repeater_rows as $row) {
          // 名前
          echo esc_html($row['sub_name'] ?? '');
          echo '<br>';
          // 顔写真 (画像ID)
          $img_id = $row['sub_img'] ?? 0;
          echo wp_get_attachment_image($img_id, 'medium');
          echo '<br>';
        }
      }

      ?>

    </article>
  <?php endwhile; endif; ?>

<?php get_footer();
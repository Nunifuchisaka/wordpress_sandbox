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
      // データを取得 (配列になっています)
      $members = get_post_meta(get_the_ID(), 'ncf_members', true);

      if (!empty($members) && is_array($members)) {
        echo '<ul class="staff-list">';

        foreach ($members as $member) {
          // データがない場合はスキップ
          if (empty($member['name']))
            continue;

          $name = esc_html($member['name']);
          $role = esc_html($member['role']);

          echo "<li>";
          echo "<strong>名前:</strong> {$name} <br>";
          echo "<span>役職: {$role}</span>";
          echo "</li>";
        }

        echo '</ul>';
      }
      ?>

      <?php
      // 価格を取得して表示
      $price = get_post_meta(get_the_ID(), 'ncf_price', true);
      if ($price) {
        echo '価格: ' . esc_html($price) . '円';
      }

      // 備考を表示
      $memo = get_post_meta(get_the_ID(), 'ncf_memo', true);
      echo nl2br(esc_html($memo));
      ?>
    </article>
  <?php endwhile; endif; ?>

<?php get_footer();
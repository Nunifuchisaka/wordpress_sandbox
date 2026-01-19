<?php get_header(); ?>

<?php if (have_posts()): ?>
  <ul class="list_1">
    <?php while (have_posts()):
      the_post(); ?>
      <li>
        <a href="<?php the_permalink(); ?>" target="_blank">
          <?php the_title(); ?>
        </a>
      </li>
    <?php endwhile; ?>
  </ul>
<?php endif; ?>

<?php get_footer();
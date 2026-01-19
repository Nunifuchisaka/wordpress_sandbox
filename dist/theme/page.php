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
    </article>
  <?php endwhile; endif; ?>

<?php get_footer();
<?php get_header(); ?>

<div class="page-container">
  <h1 class="page-title"><?php the_title(); ?></h1>
  <div class="page-content">
    <?php
      if (have_posts()) :
        while (have_posts()) : the_post();
          the_content();
        endwhile;
      endif;
    ?>
  </div>
</div>

<?php get_footer(); ?>

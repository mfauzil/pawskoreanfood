<?php get_header(); ?>

<main>
  <h2>Welcome to Paws Korean Food</h2>
  <p>Rasakan cita rasa Korea di setiap hidangan kami.</p>

  <section>
    <h3>Latest Posts</h3>
    <?php if (have_posts()) : ?>
      <?php while (have_posts()) : the_post(); ?>
        <article>
          <h4><?php the_title(); ?></h4>
          <div><?php the_excerpt(); ?></div>
          <a href="<?php the_permalink(); ?>">Read more</a>
        </article>
      <?php endwhile; ?>
    <?php else : ?>
      <p>No posts available.</p>
    <?php endif; ?>
  </section>
</main>

<?php get_footer(); ?>

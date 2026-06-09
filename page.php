<?php get_header(); ?>

<?php
$is_landing_page = is_page( array(
  'automatizacion-gabinetes-peritos',
  'gestion-documental-ia',
) );
?>

<main id="main" class="site-main<?php echo $is_landing_page ? ' landing-site-main' : ''; ?>">
  <div class="container<?php echo $is_landing_page ? ' landing-container' : ''; ?>" style="padding-block: var(--space-xl);">
    <?php while ( have_posts() ) : the_post(); ?>
      <article id="post-<?php the_ID(); ?>" <?php post_class( $is_landing_page ? 'landing-page' : '' ); ?>>
        <?php if ( ! $is_landing_page ) : ?>
          <h1><?php the_title(); ?></h1>
        <?php endif; ?>
        <div class="entry-content"><?php the_content(); ?></div>
      </article>
    <?php endwhile; ?>
  </div>
</main>

<?php get_footer(); ?>

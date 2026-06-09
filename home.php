<?php get_header(); ?>

<main id="main" class="site-main">

  <div class="blog-header">
    <div class="container">
      <span class="section-label">Blog</span>
      <h1 class="section-title">Ideas, casos y aprendizajes</h1>
      <p class="section-lead">Automatización, productos y lo que aprendemos construyendo.</p>
    </div>
  </div>

  <div class="container blog-content">

    <?php if ( have_posts() ) : ?>

      <div class="blog-grid">
        <?php while ( have_posts() ) : the_post(); ?>

          <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>

            <?php if ( has_post_thumbnail() ) : ?>
              <a href="<?php the_permalink(); ?>" class="post-card-img" aria-hidden="true" tabindex="-1">
                <?php the_post_thumbnail( 'large' ); ?>
              </a>
            <?php endif; ?>

            <div class="post-card-body">

              <div class="post-meta">
                <?php
                $cats = get_the_category();
                if ( $cats ) :
                  echo '<span class="post-cat">' . esc_html( $cats[0]->name ) . '</span>';
                endif;
                ?>
                <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>" class="post-date">
                  <?php echo esc_html( get_the_date( 'j M Y' ) ); ?>
                </time>
              </div>

              <h2 class="post-title">
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
              </h2>

              <p class="post-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>

              <a href="<?php the_permalink(); ?>" class="post-readmore" aria-label="<?php echo esc_attr( 'Leer: ' . get_the_title() ); ?>">
                Leer más
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
              </a>

            </div>
          </article>

        <?php endwhile; ?>
      </div>

      <div class="blog-pagination">
        <?php
        the_posts_pagination( [
          'mid_size'  => 2,
          'prev_text' => '← Anteriores',
          'next_text' => 'Siguientes →',
        ] );
        ?>
      </div>

    <?php else : ?>
      <p class="no-posts">Todavía no hay artículos publicados.</p>
    <?php endif; ?>

  </div>

</main>

<?php get_footer(); ?>

<?php
$blog_page_id = get_option( 'page_for_posts' );
$blog_url     = $blog_page_id ? get_permalink( $blog_page_id ) : home_url( '/blog/' );

$recent = new WP_Query( [
	'posts_per_page'      => 3,
	'post_status'         => 'publish',
	'ignore_sticky_posts' => true,
] );

if ( ! $recent->have_posts() ) {
	return;
}
?>

<section class="blog-preview" id="blog">
  <div class="container">

    <div class="blog-preview-header reveal">
      <div>
        <span class="section-label">Blog</span>
        <h2 class="section-title">Últimas ideas y aprendizajes</h2>
        <p class="section-lead">Lo que aprendemos construyendo, sin relleno.</p>
      </div>
      <a href="<?php echo esc_url( $blog_url ); ?>" class="btn btn-outline blog-preview-cta">
        Ver todos los artículos →
      </a>
    </div>

    <div class="blog-preview-grid">
      <?php $i = 1; while ( $recent->have_posts() ) : $recent->the_post(); ?>

        <article class="bpc reveal reveal-delay-<?php echo $i; ?>">

          <?php if ( has_post_thumbnail() ) : ?>
            <a href="<?php the_permalink(); ?>" class="bpc-img" aria-hidden="true" tabindex="-1">
              <?php the_post_thumbnail( 'medium_large' ); ?>
            </a>
          <?php endif; ?>

          <div class="bpc-body">
            <div class="bpc-meta">
              <?php $cats = get_the_category(); if ( $cats ) : ?>
                <span class="post-cat"><?php echo esc_html( $cats[0]->name ); ?></span>
              <?php endif; ?>
              <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>" class="post-date">
                <?php echo esc_html( get_the_date( 'j M Y' ) ); ?>
              </time>
            </div>

            <h3 class="bpc-title">
              <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </h3>

            <p class="bpc-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>

            <a href="<?php the_permalink(); ?>" class="post-readmore" aria-label="<?php echo esc_attr( 'Leer: ' . get_the_title() ); ?>">
              Leer más
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
          </div>

        </article>

      <?php $i++; endwhile; wp_reset_postdata(); ?>
    </div>

  </div>
</section>

<?php
/**
 * Front Page Template
 * @package AutoMotoNews_Future
 */

// Helper: render a post card with thumbnail, meta, and link
function amnf_render_card( $post_id, $size = 'amnf-card', $class = 'news-card' ) {
    $title     = get_the_title( $post_id );
    $permalink = get_permalink( $post_id );
    $excerpt   = wp_trim_words( get_the_excerpt( $post_id ), 18, '&hellip;' );
    $date      = get_the_date( 'M j, Y', $post_id );
    $cat       = get_the_category( $post_id );
    $cat_name  = $cat ? esc_html( $cat[0]->name ) : '';
    $cat_url   = $cat ? esc_url( get_category_link( $cat[0]->term_id ) ) : '#';
    $read_time = amnf_read_time( $post_id );

    // Thumbnail
    if ( has_post_thumbnail( $post_id ) ) {
        $thumb = get_the_post_thumbnail( $post_id, $size, array(
            'alt'     => esc_attr( $title ),
            'loading' => 'lazy',
            'class'   => 'card-img',
        ) );
    } else {
        // Gradient placeholder — no broken image
        $thumb = '<div class="card-img-placeholder" aria-hidden="true"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg></div>';
    }
    ?>
    <article class="<?php echo esc_attr( $class ); ?> glass" itemscope itemtype="https://schema.org/NewsArticle">
        <a href="<?php echo esc_url( $permalink ); ?>" class="card-img-link" tabindex="-1" aria-hidden="true"><?php echo $thumb; ?></a>
        <div class="card-body">
            <?php if ( $cat_name ) : ?>
            <a href="<?php echo $cat_url; ?>" class="cat-badge" aria-label="<?php printf( esc_attr__( 'Category: %s', 'automotonews-future' ), $cat_name ); ?>"><?php echo $cat_name; ?></a>
            <?php endif; ?>
            <h3 itemprop="headline"><a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $title ); ?></a></h3>
            <?php if ( $excerpt ) : ?><p class="card-excerpt" itemprop="description"><?php echo $excerpt; ?></p><?php endif; ?>
            <div class="card-meta">
                <time class="card-date" datetime="<?php echo esc_attr( get_the_date( 'c', $post_id ) ); ?>" itemprop="datePublished"><?php echo $date; ?></time>
                <span class="read-time" aria-label="<?php echo esc_attr( $read_time ); ?>"><?php echo esc_html( $read_time ); ?></span>
            </div>
        </div>
    </article>
    <?php
}

get_header();
?>

<main id="main-content" role="main">

  <!-- ── HERO ────────────────────────────────────────────────────────────── -->
  <section class="hero" aria-label="<?php esc_attr_e( 'Featured stories', 'automotonews-future' ); ?>">
    <div class="hero-content">
      <p class="eyebrow"><?php esc_html_e( 'Futuristic Automobile Portal', 'automotonews-future' ); ?></p>
      <h1><?php esc_html_e( 'Drive The Future Of Cars, Bikes, and EV Mobility', 'automotonews-future' ); ?></h1>
      <p class="hero-subtitle"><?php esc_html_e( 'Smart buying guides, lightning-fast news, real-world reviews, and deep comparisons for India.', 'automotonews-future' ); ?></p>
      <div class="hero-actions">
        <a class="btn btn-primary" href="#latest"><?php esc_html_e( 'Explore Latest', 'automotonews-future' ); ?></a>
        <a class="btn btn-outline" href="#compare"><?php esc_html_e( 'Compare Models', 'automotonews-future' ); ?></a>
      </div>
    </div>
    <div class="hero-card glass" aria-label="<?php esc_attr_e( 'Top stories', 'automotonews-future' ); ?>">
      <h2><?php esc_html_e( 'Top Stories', 'automotonews-future' ); ?></h2>
      <ul class="top-stories-list">
        <?php
        $hero_q = new WP_Query( array( 'posts_per_page' => 5, 'ignore_sticky_posts' => 1 ) );
        if ( $hero_q->have_posts() ) :
            while ( $hero_q->have_posts() ) : $hero_q->the_post(); ?>
            <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
            <?php endwhile; wp_reset_postdata();
        else : ?>
            <li><?php esc_html_e( 'Publish your first post to see top stories.', 'automotonews-future' ); ?></li>
        <?php endif; ?>
      </ul>
    </div>
  </section>

  <!-- ── BREAKING TICKER ──────────────────────────────────────────────────── -->
  <section id="latest" class="section" aria-label="<?php esc_attr_e( 'Breaking auto updates', 'automotonews-future' ); ?>">
    <div class="section-heading">
      <h2><?php esc_html_e( 'Breaking Auto Updates', 'automotonews-future' ); ?></h2>
      <p><?php esc_html_e( 'Fast highlights from the Indian automobile ecosystem.', 'automotonews-future' ); ?></p>
    </div>
    <div class="ticker" role="marquee" aria-live="polite" aria-label="<?php esc_attr_e( 'Latest news ticker', 'automotonews-future' ); ?>">
      <div class="ticker-track" id="tickerTrack">
        <?php
        $ticker_q = new WP_Query( array( 'posts_per_page' => 8, 'ignore_sticky_posts' => 1 ) );
        if ( $ticker_q->have_posts() ) :
            while ( $ticker_q->have_posts() ) : $ticker_q->the_post(); ?>
            <span class="ticker-item"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></span>
            <?php endwhile; wp_reset_postdata();
        else : ?>
            <span class="ticker-item"><?php esc_html_e( 'EV registrations continue to accelerate across major Indian cities.', 'automotonews-future' ); ?></span>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- ── EV SPOTLIGHT ─────────────────────────────────────────────────────── -->
  <section id="ev" class="section" aria-labelledby="ev-heading">
    <div class="section-heading">
      <h2 id="ev-heading"><?php esc_html_e( 'EV Spotlight', 'automotonews-future' ); ?></h2>
      <p><?php esc_html_e( 'Charging, battery health, range optimization, and latest EV launches.', 'automotonews-future' ); ?></p>
    </div>
    <div class="card-grid three">
      <?php
      $ev_q = new WP_Query( array( 'posts_per_page' => 3, 'category_name' => 'ev-news' ) );
      if ( $ev_q->have_posts() ) :
          while ( $ev_q->have_posts() ) : $ev_q->the_post(); amnf_render_card( get_the_ID() ); endwhile;
          wp_reset_postdata();
      else :
          $latest_q = new WP_Query( array( 'posts_per_page' => 3 ) );
          if ( $latest_q->have_posts() ) :
              while ( $latest_q->have_posts() ) : $latest_q->the_post(); amnf_render_card( get_the_ID() ); endwhile;
              wp_reset_postdata();
          else : for ( $i = 0; $i < 3; $i++ ) : ?>
              <article class="news-card glass placeholder-card" aria-hidden="true">
                <div class="card-img-placeholder"></div>
                <div class="card-body"><p><?php esc_html_e( 'Add posts in category "ev-news" to populate this section.', 'automotonews-future' ); ?></p></div>
              </article>
          <?php endfor; endif;
      endif; ?>
    </div>
  </section>

  <!-- ── CAR LAUNCHES & REVIEWS ────────────────────────────────────────────── -->
  <section id="cars" class="section" aria-labelledby="cars-heading">
    <div class="section-heading">
      <h2 id="cars-heading"><?php esc_html_e( 'Car Launches &amp; Reviews', 'automotonews-future' ); ?></h2>
      <p><?php esc_html_e( 'From daily city drives to premium SUVs, find what fits your lifestyle.', 'automotonews-future' ); ?></p>
    </div>
    <div class="dual-feature">
      <?php
      $cars_q = new WP_Query( array( 'posts_per_page' => 2, 'category_name' => 'car-news' ) );
      if ( $cars_q->have_posts() ) :
          while ( $cars_q->have_posts() ) : $cars_q->the_post(); amnf_render_card( get_the_ID(), 'amnf-feature', 'feature-card' ); endwhile;
          wp_reset_postdata();
      else :
          $latest_q2 = new WP_Query( array( 'posts_per_page' => 2 ) );
          if ( $latest_q2->have_posts() ) :
              while ( $latest_q2->have_posts() ) : $latest_q2->the_post(); amnf_render_card( get_the_ID(), 'amnf-feature', 'feature-card' ); endwhile;
              wp_reset_postdata();
          endif;
      endif; ?>
    </div>
  </section>

  <!-- ── BIKES & PERFORMANCE ──────────────────────────────────────────────── -->
  <section id="bikes" class="section" aria-labelledby="bikes-heading">
    <div class="section-heading">
      <h2 id="bikes-heading"><?php esc_html_e( 'Bikes &amp; Performance', 'automotonews-future' ); ?></h2>
      <p><?php esc_html_e( 'Commuter, sport, and electric two-wheelers with practical ownership insights.', 'automotonews-future' ); ?></p>
    </div>
    <div class="card-grid three">
      <?php
      $bike_q = new WP_Query( array( 'posts_per_page' => 3, 'category_name' => 'bike-news' ) );
      if ( $bike_q->have_posts() ) :
          while ( $bike_q->have_posts() ) : $bike_q->the_post(); amnf_render_card( get_the_ID() ); endwhile;
          wp_reset_postdata();
      else :
          $latest_q3 = new WP_Query( array( 'posts_per_page' => 3, 'offset' => 3 ) );
          if ( $latest_q3->have_posts() ) :
              while ( $latest_q3->have_posts() ) : $latest_q3->the_post(); amnf_render_card( get_the_ID() ); endwhile;
              wp_reset_postdata();
          endif;
      endif; ?>
    </div>
  </section>

  <!-- ── COMPARE TOOL ──────────────────────────────────────────────────────── -->
  <section id="compare" class="section" aria-labelledby="compare-heading">
    <div class="section-heading">
      <h2 id="compare-heading"><?php esc_html_e( 'Compare Before You Buy', 'automotonews-future' ); ?></h2>
      <p><?php esc_html_e( 'Select two models and check quick spec differences.', 'automotonews-future' ); ?></p>
    </div>
    <div class="compare-tool glass">
      <div class="compare-controls">
        <div class="compare-group">
          <label for="modelA"><?php esc_html_e( 'Model A', 'automotonews-future' ); ?></label>
          <select id="modelA" name="modelA" aria-label="<?php esc_attr_e( 'Select first vehicle', 'automotonews-future' ); ?>"></select>
        </div>
        <span class="compare-vs" aria-hidden="true">VS</span>
        <div class="compare-group">
          <label for="modelB"><?php esc_html_e( 'Model B', 'automotonews-future' ); ?></label>
          <select id="modelB" name="modelB" aria-label="<?php esc_attr_e( 'Select second vehicle', 'automotonews-future' ); ?>"></select>
        </div>
        <button id="compareButton" class="btn btn-primary" type="button"><?php esc_html_e( 'Compare', 'automotonews-future' ); ?></button>
      </div>
      <div id="compareResult" class="compare-result" role="region" aria-live="polite" aria-label="<?php esc_attr_e( 'Comparison results', 'automotonews-future' ); ?>">
        <p><?php esc_html_e( 'Pick two models to see price, range/mileage, and category.', 'automotonews-future' ); ?></p>
      </div>
    </div>
  </section>

  <!-- ── LATEST GUIDES ────────────────────────────────────────────────────── -->
  <section id="guides" class="section" aria-labelledby="guides-heading">
    <div class="section-heading">
      <h2 id="guides-heading"><?php esc_html_e( 'Latest Guides', 'automotonews-future' ); ?></h2>
      <p><?php esc_html_e( 'Actionable recommendations by budget and use case.', 'automotonews-future' ); ?></p>
    </div>
    <div class="card-grid four">
      <?php
      $guide_q = new WP_Query( array( 'posts_per_page' => 4, 'category_name' => 'buying-guide' ) );
      if ( $guide_q->have_posts() ) :
          while ( $guide_q->have_posts() ) : $guide_q->the_post(); ?>
          <article class="mini-card glass" itemscope itemtype="https://schema.org/Article">
            <?php if ( has_post_thumbnail() ) : ?>
              <a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
                <?php the_post_thumbnail( 'amnf-mini', array( 'alt' => get_the_title(), 'loading' => 'lazy', 'class' => 'card-img' ) ); ?>
              </a>
            <?php endif; ?>
            <div class="card-body">
              <h3 itemprop="headline"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
            </div>
          </article>
          <?php endwhile; wp_reset_postdata();
      else :
          $guide_labels = array( 'Best EV Under 15L', 'Top Family SUV Picks', 'Mileage Kings', 'Best City Bikes' );
          foreach ( $guide_labels as $label ) : ?>
          <article class="mini-card glass" aria-hidden="true">
            <div class="card-body"><h3><?php echo esc_html( $label ); ?></h3></div>
          </article>
          <?php endforeach;
      endif; ?>
    </div>
  </section>

</main>

<?php get_footer(); ?>

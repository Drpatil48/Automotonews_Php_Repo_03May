<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="IE=edge">

<?php
// ── SEO Meta ──────────────────────────────────────────────────────────────────
$amnf_description = '';
$amnf_og_title    = get_bloginfo( 'name' );
$amnf_og_image    = get_template_directory_uri() . '/assets/img/og-default.jpg';
$amnf_og_url      = home_url( $_SERVER['REQUEST_URI'] );

if ( is_singular() ) {
    global $post;
    setup_postdata( $post );
    $amnf_description = has_excerpt() ? wp_strip_all_tags( get_the_excerpt() ) : wp_trim_words( wp_strip_all_tags( get_the_content() ), 30 );
    $amnf_og_title    = get_the_title() . ' – ' . get_bloginfo( 'name' );
    $amnf_og_url      = get_permalink();
    if ( has_post_thumbnail() ) {
        $amnf_og_image = get_the_post_thumbnail_url( null, 'large' );
    }
} elseif ( is_category() ) {
    $amnf_description = category_description() ? wp_strip_all_tags( category_description() ) : single_cat_title( '', false ) . ' – ' . get_bloginfo( 'description' );
    $amnf_og_title    = single_cat_title( '', false ) . ' | ' . get_bloginfo( 'name' );
} elseif ( is_home() || is_front_page() ) {
    $amnf_description = get_bloginfo( 'description' );
}

if ( empty( $amnf_description ) ) {
    $amnf_description = get_bloginfo( 'description' );
}
$amnf_description = esc_attr( $amnf_description );
?>

<!-- SEO Meta Tags -->
<meta name="description" content="<?php echo $amnf_description; ?>">
<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
<link rel="canonical" href="<?php echo esc_url( $amnf_og_url ); ?>">

<!-- Open Graph / Social Sharing -->
<meta property="og:type" content="<?php echo is_singular() ? 'article' : 'website'; ?>">
<meta property="og:title" content="<?php echo esc_attr( $amnf_og_title ); ?>">
<meta property="og:description" content="<?php echo $amnf_description; ?>">
<meta property="og:url" content="<?php echo esc_url( $amnf_og_url ); ?>">
<meta property="og:image" content="<?php echo esc_url( $amnf_og_image ); ?>">
<meta property="og:site_name" content="<?php bloginfo( 'name' ); ?>">
<meta property="og:locale" content="mr_IN">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo esc_attr( $amnf_og_title ); ?>">
<meta name="twitter:description" content="<?php echo $amnf_description; ?>">
<meta name="twitter:image" content="<?php echo esc_url( $amnf_og_image ); ?>">

<!-- Schema.org: WebSite + SearchAction -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "name": "<?php echo esc_js( get_bloginfo( 'name' ) ); ?>",
  "url": "<?php echo esc_url( home_url( '/' ) ); ?>",
  "description": "<?php echo esc_js( get_bloginfo( 'description' ) ); ?>",
  "potentialAction": {
    "@type": "SearchAction",
    "target": {
      "@type": "EntryPoint",
      "urlTemplate": "<?php echo esc_url( home_url( '/?s={search_term_string}' ) ); ?>"
    },
    "query-input": "required name=search_term_string"
  }
}
</script>

<?php
// ── Article Schema (single posts only) ───────────────────────────────────────
if ( is_singular( 'post' ) ) {
    global $post;
    $schema_image = has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'large' ) : $amnf_og_image;
    ?>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "NewsArticle",
  "headline": "<?php echo esc_js( get_the_title() ); ?>",
  "description": "<?php echo esc_js( $amnf_description ); ?>",
  "image": ["<?php echo esc_url( $schema_image ); ?>"],
  "datePublished": "<?php echo get_the_date( 'c' ); ?>",
  "dateModified": "<?php echo get_the_modified_date( 'c' ); ?>",
  "author": {"@type": "Person", "name": "<?php echo esc_js( get_the_author() ); ?>"},
  "publisher": {
    "@type": "Organization",
    "name": "<?php echo esc_js( get_bloginfo( 'name' ) ); ?>",
    "url": "<?php echo esc_url( home_url( '/' ) ); ?>"
  },
  "mainEntityOfPage": {"@type": "WebPage", "@id": "<?php echo esc_url( get_permalink() ); ?>"}
}
</script>
<?php } ?>

<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Skip to main content (accessibility + Core Web Vitals) -->
<a class="skip-link screen-reader-text" href="#main-content"><?php esc_html_e( 'Skip to main content', 'automotonews-future' ); ?></a>

<!-- Sticky Social Bar -->
<aside class="social-bar" aria-label="<?php esc_attr_e( 'Social Media Links', 'automotonews-future' ); ?>">
    <a href="https://www.instagram.com/automotonews.in/" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="social-link instagram">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
    </a>
    <a href="https://www.facebook.com/automotonews.in" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="social-link facebook">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
    </a>
    <a href="https://www.youtube.com/@automotonews" target="_blank" rel="noopener noreferrer" aria-label="YouTube" class="social-link youtube">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.495 6.205a3.007 3.007 0 0 0-2.088-2.088c-1.87-.501-9.396-.501-9.396-.501s-7.507-.01-9.396.501A3.007 3.007 0 0 0 .527 6.205a31.247 31.247 0 0 0-.522 5.805 31.247 31.247 0 0 0 .522 5.783 3.007 3.007 0 0 0 2.088 2.088c1.868.502 9.396.502 9.396.502s7.506 0 9.396-.502a3.007 3.007 0 0 0 2.088-2.088 31.247 31.247 0 0 0 .5-5.783 31.247 31.247 0 0 0-.5-5.805zM9.609 15.601V8.408l6.264 3.602z"/></svg>
    </a>
    <a href="https://t.me/automotonews" target="_blank" rel="noopener noreferrer" aria-label="Telegram" class="social-link telegram">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg>
    </a>
    <a href="https://wa.me/919876543210" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" class="social-link whatsapp">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
    </a>
</aside>

<!-- Site Header -->
<header class="site-header" role="banner">
    <div class="site-shell header-inner">
        <!-- Brand / Logo -->
        <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> – <?php echo esc_attr( get_bloginfo( 'description' ) ); ?>">
            <?php if ( has_custom_logo() ) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <span class="brand-badge" aria-hidden="true">AMN</span>
                <span class="brand-name"><?php bloginfo( 'name' ); ?></span>
            <?php endif; ?>
        </a>

        <!-- Search Form -->
        <form class="header-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Site search', 'automotonews-future' ); ?>">
            <label class="screen-reader-text" for="header-search-input"><?php esc_html_e( 'Search', 'automotonews-future' ); ?></label>
            <input type="search" id="header-search-input" name="s" placeholder="<?php esc_attr_e( 'Search cars, bikes, EVs…', 'automotonews-future' ); ?>" value="<?php echo get_search_query(); ?>" autocomplete="off">
            <button type="submit" aria-label="<?php esc_attr_e( 'Submit search', 'automotonews-future' ); ?>">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
            </button>
        </form>

        <!-- Primary Navigation -->
        <nav class="site-nav" id="primary-navigation" aria-label="<?php esc_attr_e( 'Primary Navigation', 'automotonews-future' ); ?>">
            <?php
            if ( has_nav_menu( 'primary' ) ) {
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'menu_class'     => 'nav-menu',
                    'container'      => false,
                    'depth'          => 2,
                    'fallback_cb'    => false,
                ) );
            } else {
                // Fallback default links
                $nav_items = array(
                    __( 'Home', 'automotonews-future' )               => home_url( '/' ),
                    __( 'Electric Vehicles EVs', 'automotonews-future' ) => home_url( '/category/ev-news/' ),
                    __( 'Daily Update', 'automotonews-future' )       => home_url( '/category/daily-update/' ),
                    __( 'Car News', 'automotonews-future' )           => home_url( '/category/car-news/' ),
                    __( 'Sports Bikes', 'automotonews-future' )       => home_url( '/category/bike-news/' ),
                    __( 'Upcoming Cars', 'automotonews-future' )      => home_url( '/category/upcoming-cars/' ),
                );
                echo '<ul class="nav-menu">';
                foreach ( $nav_items as $label => $url ) {
                    printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
                }
                echo '</ul>';
            }
            ?>
        </nav>

        <!-- Mobile Menu Toggle -->
        <button class="menu-toggle" id="menu-toggle" aria-controls="primary-navigation" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'automotonews-future' ); ?>">
            <span class="hamburger-bar" aria-hidden="true"></span>
            <span class="hamburger-bar" aria-hidden="true"></span>
            <span class="hamburger-bar" aria-hidden="true"></span>
        </button>
    </div>
</header>

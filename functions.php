<?php
/**
 * AutoMotoNews Future — Theme Functions
 *
 * @package AutoMotoNews_Future
 * @version 2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ─── Theme Setup ─────────────────────────────────────────────────────────────
function amnf_setup() {
    // Language support
    load_theme_textdomain( 'automotonews-future', get_template_directory() . '/languages' );

    // HTML5 support
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

    // Title tag (required for SEO)
    add_theme_support( 'title-tag' );

    // Featured images — CRITICAL for card thumbnails
    add_theme_support( 'post-thumbnails' );

    // Custom image sizes
    add_image_size( 'amnf-card',      400, 240, true );  // News card thumbnail
    add_image_size( 'amnf-feature',   760, 430, true );  // Hero/feature card
    add_image_size( 'amnf-wide',     1120, 500, true );  // Full-width hero
    add_image_size( 'amnf-mini',      220, 140, true );  // Guide mini card

    // RSS feed links
    add_theme_support( 'automatic-feed-links' );

    // Wide/full block alignment
    add_theme_support( 'align-wide' );

    // Custom logo
    add_theme_support( 'custom-logo', array(
        'height'      => 50,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // Register nav menus
    register_nav_menus( array(
        'primary'  => __( 'Primary Navigation', 'automotonews-future' ),
        'footer'   => __( 'Footer Navigation', 'automotonews-future' ),
    ) );

    // Block editor color palette
    add_theme_support( 'editor-color-palette', array(
        array( 'name' => __( 'Accent Cyan', 'automotonews-future' ), 'slug' => 'accent', 'color' => '#14e3ff' ),
        array( 'name' => __( 'Racing Red', 'automotonews-future' ),  'slug' => 'red',    'color' => '#ff535b' ),
        array( 'name' => __( 'Dark BG', 'automotonews-future' ),     'slug' => 'bg',     'color' => '#090d14' ),
        array( 'name' => __( 'Text White', 'automotonews-future' ),  'slug' => 'text',   'color' => '#edf2ff' ),
    ) );
}
add_action( 'after_setup_theme', 'amnf_setup' );

// ─── Enqueue Scripts & Styles ─────────────────────────────────────────────────
function amnf_enqueue_assets() {
    $ver = '2.0.0';

    // Google Fonts: Oswald (headings/nav) + Inter (body)
    wp_enqueue_style(
        'amnf-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Oswald:ital,wght@0,400;0,600;0,700;1,700&display=swap',
        array(),
        null
    );

    // Main stylesheet
    wp_enqueue_style(
        'amnf-style',
        get_template_directory_uri() . '/assets/css/main.css',
        array( 'amnf-google-fonts' ),
        $ver
    );

    // Theme stylesheet (WordPress requirement)
    wp_enqueue_style( 'amnf-theme', get_stylesheet_uri(), array(), $ver );

    // Main JS (deferred)
    wp_enqueue_script(
        'amnf-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        $ver,
        true   // load in footer
    );

    // Pass data to JS
    wp_localize_script( 'amnf-main', 'amnfData', array(
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'amnf_nonce' ),
        'siteUrl' => get_site_url(),
    ) );

    // Comments reply script
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'amnf_enqueue_assets' );

// ─── Read Time Helper ─────────────────────────────────────────────────────────
function amnf_read_time( $post_id = null ) {
    $content    = get_post_field( 'post_content', $post_id );
    $word_count = str_word_count( wp_strip_all_tags( $content ) );
    $minutes    = max( 1, (int) ceil( $word_count / 200 ) );
    /* translators: %d: number of minutes */
    return sprintf( _n( '%d min read', '%d min read', $minutes, 'automotonews-future' ), $minutes );
}

// ─── Excerpt Length ───────────────────────────────────────────────────────────
function amnf_excerpt_length() { return 22; }
add_filter( 'excerpt_length', 'amnf_excerpt_length' );

function amnf_excerpt_more() { return '&hellip;'; }
add_filter( 'excerpt_more', 'amnf_excerpt_more' );

// ─── Sidebar ──────────────────────────────────────────────────────────────────
function amnf_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Main Sidebar', 'automotonews-future' ),
        'id'            => 'sidebar-main',
        'description'   => __( 'Widgets in this area appear on posts and pages.', 'automotonews-future' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s glass">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'amnf_widgets_init' );

// ─── Preconnect for Google Fonts ──────────────────────────────────────────────
function amnf_preconnect_fonts( $hints, $relation ) {
    if ( 'preconnect' === $relation ) {
        $hints[] = array( 'href' => 'https://fonts.googleapis.com' );
        $hints[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' => true );
    }
    return $hints;
}
add_filter( 'wp_resource_hints', 'amnf_preconnect_fonts', 10, 2 );

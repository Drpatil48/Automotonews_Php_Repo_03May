<!-- Footer -->
<footer class="site-footer" role="contentinfo">
    <div class="site-shell footer-inner">

        <!-- Footer Brand -->
        <div class="footer-brand">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand footer-brand-link" rel="home" aria-label="<?php bloginfo('name'); ?> Homepage">
                <span class="brand-badge" aria-hidden="true">AMN</span>
                <span class="brand-name"><?php bloginfo( 'name' ); ?></span>
            </a>
            <p class="footer-tagline"><?php bloginfo( 'description' ); ?></p>

            <!-- Footer Nav -->
            <nav class="footer-nav" aria-label="<?php esc_attr_e( 'Footer Navigation', 'automotonews-future' ); ?>">
                <?php
                if ( has_nav_menu( 'footer' ) ) {
                    wp_nav_menu( array(
                        'theme_location' => 'footer',
                        'container'      => false,
                        'menu_class'     => 'footer-nav-list',
                        'depth'          => 1,
                        'fallback_cb'    => false,
                    ) );
                } else {
                    $footer_links = array(
                        __( 'About Us', 'automotonews-future' )      => home_url( '/about-us/' ),
                        __( 'Privacy Policy', 'automotonews-future' ) => home_url( '/privacy-policy/' ),
                        __( 'Disclaimer', 'automotonews-future' )    => home_url( '/disclaimer/' ),
                        __( 'Contact', 'automotonews-future' )       => home_url( '/contact/' ),
                        __( 'Sitemap', 'automotonews-future' )       => home_url( '/sitemap_index.xml' ),
                    );
                    echo '<ul class="footer-nav-list">';
                    foreach ( $footer_links as $label => $url ) {
                        printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
                    }
                    echo '</ul>';
                }
                ?>
            </nav>
        </div>

        <!-- Newsletter Signup -->
        <div class="footer-newsletter">
            <h3><?php esc_html_e( 'Subscribe for Daily Auto Updates', 'automotonews-future' ); ?></h3>
            <p><?php esc_html_e( 'Get the latest EV news, car launches, and bike reviews straight to your inbox.', 'automotonews-future' ); ?></p>
            <form class="newsletter-form" aria-label="<?php esc_attr_e( 'Newsletter signup', 'automotonews-future' ); ?>">
                <div class="newsletter-row">
                    <label class="screen-reader-text" for="newsletter-email"><?php esc_html_e( 'Email address', 'automotonews-future' ); ?></label>
                    <input type="email" id="newsletter-email" name="email" placeholder="<?php esc_attr_e( 'Enter your email', 'automotonews-future' ); ?>" required autocomplete="email">
                    <button type="submit" class="btn btn-primary"><?php esc_html_e( 'Subscribe', 'automotonews-future' ); ?></button>
                </div>
                <p class="form-message" id="newsletter-msg" role="status" aria-live="polite"></p>
            </form>

            <!-- Social Links in Footer -->
            <div class="footer-social" aria-label="<?php esc_attr_e( 'Social media links', 'automotonews-future' ); ?>">
                <a href="https://www.instagram.com/automotonews.in/" target="_blank" rel="noopener noreferrer" aria-label="Follow on Instagram" class="social-chip">Instagram</a>
                <a href="https://www.facebook.com/automotonews.in" target="_blank" rel="noopener noreferrer" aria-label="Follow on Facebook" class="social-chip">Facebook</a>
                <a href="https://www.youtube.com/@automotonews" target="_blank" rel="noopener noreferrer" aria-label="Subscribe on YouTube" class="social-chip">YouTube</a>
                <a href="https://t.me/automotonews" target="_blank" rel="noopener noreferrer" aria-label="Join Telegram channel" class="social-chip">Telegram</a>
            </div>
        </div>

    </div>

    <!-- Copyright Bar -->
    <div class="copyright-bar">
        <div class="site-shell">
            <p>
                &copy; <?php echo date_i18n( 'Y' ); ?>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>.
                <?php esc_html_e( 'All rights reserved.', 'automotonews-future' ); ?>
                <?php esc_html_e( 'Content for informational purposes only.', 'automotonews-future' ); ?>
            </p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>

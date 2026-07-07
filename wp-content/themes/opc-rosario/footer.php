    </div>

    <footer id="colophon" class="site-footer">
        <div class="container footer-inner">
            <div class="footer-col footer-brand">
                <?php if (has_custom_logo()) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <span class="footer-site-title"><?php bloginfo('name'); ?></span>
                <?php endif; ?>
            </div>

            <div class="footer-col footer-contact">
                <a href="mailto:<?php echo esc_attr(get_theme_mod('opc_email', 'contacto@opcrosario.com.ar')); ?>">
                    <?php echo esc_html(get_theme_mod('opc_email', 'contacto@opcrosario.com.ar')); ?>
                </a>
                <address><?php echo esc_html(get_theme_mod('opc_address', 'Rosario, Santa Fe, Argentina')); ?></address>
            </div>

            <div class="footer-col footer-social">
                <nav class="social-nav" aria-label="Redes sociales footer">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'social',
                        'depth'          => 1,
                        'fallback_cb'    => 'opc_social_fallback',
                    ));
                    ?>
                </nav>
            </div>
        </div>
    </footer>
</div>

<?php wp_footer(); ?>
</body>
</html>

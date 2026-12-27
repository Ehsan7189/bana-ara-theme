<footer class="site-footer">
    <div class="container">
        <h3><?php bloginfo( 'name' ); ?></h3>
        <p><?php bloginfo( 'description' ); ?></p>
        <?php wp_nav_menu( array(
                'theme_location' => 'footer',
                'container'      => false,
                'fallback_cb'    => false,
        ) ); ?>
        <p>© <?php echo esc_html( wp_date( 'Y' ) ); ?></p>
    </div>
</footer>


<?php get_footer() ?>
</body>
</html>

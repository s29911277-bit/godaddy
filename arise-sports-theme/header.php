<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="Arise Sports Management — tournaments, events and sports operations in Bengaluru." />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700;800;900&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <header class="site-header">
        <a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Arise Sports home"><span>ARISE</span><small>SPORTS</small></a>
        <button class="menu-button" aria-label="Open menu" aria-expanded="false"><i></i><i></i></button>
        <nav aria-label="Main navigation">
            <?php
            if (has_nav_menu('primary')) {
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container' => false,
                    'menu_class' => 'nav-menu',
                    'fallback_cb' => false,
                    'depth' => 1,
                ));
            } else {
                ?>
                <a href="<?php echo esc_url(home_url('/#about')); ?>">About</a>
                <a href="<?php echo esc_url(home_url('/#services')); ?>">What we do</a>
                <a href="<?php echo esc_url(home_url('/#events')); ?>">Events</a>
<a href="<?php echo esc_url(home_url('/gallery/')); ?>">Gallery</a>
                <a href="<?php echo esc_url(home_url('/authors/')); ?>">Team</a>
                <a href="<?php echo esc_url(home_url('/#contact')); ?>" class="nav-cta">Partner with us <b>↗</b></a>
                <?php
            }
            ?>
        </nav>
    </header>

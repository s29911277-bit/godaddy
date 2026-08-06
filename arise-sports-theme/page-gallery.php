<?php
/*
Template Name: Gallery Page
*/
get_header();
?>

<link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/../gallery.css'); ?>" />

<main>
    <header>
        <a class="brand" href="<?php echo esc_url(home_url('/')); ?>">ARISE<small>SPORTS</small></a>
        <a href="<?php echo esc_url(home_url('/')); ?>">&larr; Back home</a>
    </header>
    <p class="tag">ARISE SPORTS / GALLERY</p>
    <h1>THE GAME,<br><em>CAPTURED.</em></h1>
    <p class="lead">A look at the passion, energy and people behind every Arise experience.</p>
    <section class="categories">
        <a href="<?php echo esc_url(home_url('/tournaments/')); ?>" class="category tournament"><span>01 / COMPETITION</span><h2>Tournaments</h2><b>Explore &rarr;</b></a>
        <a href="<?php echo esc_url(home_url('/corporate-events/')); ?>" class="category corporate"><span>02 / TEAM PLAY</span><h2>Corporate<br>events</h2><b>Explore &rarr;</b></a>
        <a href="<?php echo esc_url(home_url('/community-events/')); ?>" class="category community"><span>03 / TOGETHER</span><h2>Community<br>events</h2><b>Explore &rarr;</b></a>
        <a href="<?php echo esc_url(home_url('/football/')); ?>" class="category football"><span>04 / UNDER LIGHTS</span><h2>Football<br>nights</h2><b>Explore &rarr;</b></a>
        <a href="<?php echo esc_url(home_url('/cricket/')); ?>" class="category cricket"><span>05 / ON THE PITCH</span><h2>Cricket<br>days</h2><b>Explore &rarr;</b></a>
        <a href="<?php echo esc_url(home_url('/iapl/')); ?>" class="category iapl"><span>06 / FEATURED EVENT</span><h2>IAPL</h2><b>Explore &rarr;</b></a>
    </section>
</main>

<footer>&copy; 2025 ARISE SPORTS MANAGEMENT &middot; BENGALURU, INDIA</footer>

<?php get_footer(); ?>

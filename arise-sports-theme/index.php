<?php get_header(); ?>

<main id="home">
    <section class="hero">
        <div class="hero-copy reveal">
            <p class="eyebrow text-reveal delay-1"><span></span> Bengaluru · India</p>
            <h1 class="text-reveal delay-2">BEYOND<br><em>THE GAME.</em></h1>
            <p class="intro text-reveal delay-3">We create high-energy sporting experiences that bring players, fans and communities together.</p>
            <a class="button primary text-reveal delay-4" href="#contact">Let's make it happen <b>→</b></a>
        </div>
        <div class="hero-slider" aria-label="Arise Sports event highlights">
            <img class="hero-slide active" src="<?php echo esc_url(get_template_directory_uri() . '/../images/arise-trophy.jpeg'); ?>" alt="Arise Sports trophy celebration" />
            <img class="hero-slide" src="<?php echo esc_url(get_template_directory_uri() . '/../images/arise-team-day.jpeg'); ?>" alt="Arise Sports players together" />
            <img class="hero-slide" src="<?php echo esc_url(get_template_directory_uri() . '/../images/arise-team-highlight.jpg'); ?>" alt="Arise Sports full team photo" />
            <div class="slider-shade"></div>
            <div class="slider-status"><span class="current-slide">01</span><i></i><span>03</span></div>
        </div>
        <div class="scroll-note">SCROLL TO EXPLORE <span>↓</span></div>
    </section>

    <section class="statement reveal" id="about">
        <p class="section-tag text-reveal">01 / WHO WE ARE</p>
        <h2 class="text-reveal delay-1">SPORT HAS THE POWER<br>TO <span>MOVE</span> PEOPLE.</h2>
        <div class="statement-bottom text-reveal delay-2"><p>Arise Sports Management is a team of sports lovers, operators and event makers. From the first whistle to the final celebration, we make every moment count.</p><a href="#services" class="text-link">Discover our story <b>→</b></a></div>
    </section>

    <section class="services reveal" id="services">
        <div class="section-heading"><p class="section-tag text-reveal">02 / OUR PLAYBOOK</p><h2 class="text-reveal delay-1">BUILT FOR<br><span>THE ACTION.</span></h2></div>
        <div class="service-list">
            <article class="text-reveal delay-1">
                <span>01</span>
                <div>
                    <h3>Tournaments</h3>
                    <p><strong>End-to-End Competition Management</strong><br/>We take the chaos out of competition. From custom fixture generation and live scoring to referee coordination and seamless venue management, we deliver professional tournament experiences for every level of play. Whether it's a weekend league or a high-stakes championship, we ensure everything runs smoothly so players can focus strictly on the game.</p>
                    <p><strong>What we handle:</strong> Custom format brackets, live digital tracking, certified officiating, and venue booking.</p>
                </div>
                <b>↗</b>
            </article>
            <article class="text-reveal delay-2">
                <span>02</span>
                <div>
                    <h3>Sports Events</h3>
                    <p><strong>Unforgettable Fan & Community Experiences</strong><br/>Sport has the power to bring people together, and we build the stages where those connections happen. We design and execute high-energy sports events that capture the crowd's imagination. From corporate sports days and team-building tournaments to large-scale community festivals, we bring the atmosphere, production value, and energy that turn standard events into lasting memories.</p>
                    <p><strong>What we handle:</strong> Corporate sports engagement, community sports festivals, fan zones, and exhibition match production.</p>
                </div>
                <b>↗</b>
            </article>
            <article class="text-reveal delay-3">
                <span>03</span>
                <div>
                    <h3>Sports Operations</h3>
                    <p><strong>The Smart Planning, Logistics, and People Behind Game Day</strong><br/>Great sporting moments require ironclad planning behind the scenes. Our operational experts handle the heavy lifting that keeps game day flawless. We coordinate complex vendor logistics, manage equipment distribution, oversee on-ground staffing, and implement robust risk management protocols so that every whistle blows right on time.</p>
                    <p><strong>What we handle:</strong> Vendor management, on-site event staffing, equipment logistics, and safety coordination.</p>
                </div>
                <b>↗</b>
            </article>
        </div>
    </section>

    <section class="numbers">
        <div><strong>78<sup>+</sup></strong><span>Events & matches<br>delivered</span></div><div><strong>271<sup>+</sup></strong><span>Players & fans in<br>our community</span></div><div><strong>01</strong><span>Shared love for<br>the game</span></div>
    </section>

    <section class="featured reveal" id="events">
        <div class="featured-title"><p class="section-tag text-reveal">03 / ON THE FIELD</p><h2 class="text-reveal delay-1">MADE FOR<br><span>MEMORIES.</span></h2><p class="text-reveal delay-2">Every event is an opportunity to raise the bar.</p></div>
        <div class="event-card text-reveal delay-3"><div class="event-mark">A<br>S</div><p>UP NEXT</p><h3>ARISE<br>CHAMPIONSHIP</h3><span>Coming soon · Bengaluru</span><a href="#contact">Get involved <b>→</b></a></div>
    </section>

    <section class="gallery-preview reveal" id="gallery">
        <div><p class="section-tag text-reveal">04 / THE GALLERY</p><h2 class="text-reveal delay-1">THE MOMENTS<br>THAT <span>MATTER.</span></h2><p class="text-reveal delay-2">From powerful plays to proud podium finishes—see what happens when people come together through sport.</p><a class="button primary text-reveal delay-3" href="<?php echo esc_url(home_url('/gallery/')); ?>">Explore the gallery <b>→</b></a></div>
        <a class="gallery-tile tile-one text-reveal delay-1" href="<?php echo esc_url(home_url('/tournaments/')); ?>"><span>01</span><strong>Tournaments</strong><b>↗</b></a>
        <a class="gallery-tile tile-two text-reveal delay-2" href="<?php echo esc_url(home_url('/corporate-events/')); ?>"><span>02</span><strong>Corporate<br>events</strong><b>↗</b></a>
        <a class="gallery-tile tile-three text-reveal delay-3" href="<?php echo esc_url(home_url('/community-events/')); ?>"><span>03</span><strong>Community<br>events</strong><b>↗</b></a>
        <a class="gallery-tile tile-four text-reveal delay-4" href="<?php echo esc_url(home_url('/football/')); ?>"><span>04</span><strong>Football<br>nights</strong><b>↗</b></a>
        <a class="gallery-tile tile-five text-reveal delay-4" href="<?php echo esc_url(home_url('/cricket/')); ?>"><span>05</span><strong>Cricket<br>days</strong><b>↗</b></a>
    </section>

    <section class="contact" id="contact">
        <p class="section-tag text-reveal">05 / GET IN THE GAME</p>
        <h2 class="text-reveal delay-1">LET'S CREATE<br><span>SOMETHING EPIC.</span></h2>
        <a class="button light text-reveal delay-2" href="mailto:arisesportsbtg@gmail.com">arisesportsbtg@gmail.com <b>↗</b></a>
        <div class="contact-details text-reveal delay-3"><a href="tel:+919487322014">+91 94873 22014</a><span>Call us to plan your next event</span></div>
        <p style="margin-top:16px;color:#d8d3cd;line-height:1.8;max-width:620px;" class="text-reveal delay-4">Location: Near Kristu Jayanti University, Kothanur, Bengaluru.</p>
<a class="form-link text-reveal delay-4" href="https://docs.google.com/forms/d/e/1FAIpQLSfUAJPRJdCeRCZyOUXBnx9sqYDQzL9HmCWc3QRHV_ALawaV0w/viewform?usp=header" target="_blank" rel="noreferrer"><span>Prefer a quick form?</span> Submit an enquiry <b>↗</b></a>
        <div class="contact-footer"><span>Bengaluru, India</span><a href="https://instagram.com/arise_sportsmanagement" target="_blank" rel="noreferrer">Instagram ↗</a><a class="admin-link" href="<?php echo esc_url(admin_url()); ?>">Admin login</a><span>© 2025 Arise Sports</span></div>
    </section>
</main>

<?php get_footer(); ?>

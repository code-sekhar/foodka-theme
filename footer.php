  
   <?php

    if (!defined('ABSPATH')) {
        exit;
    }

    get_template_part('template-parts/global/footer-section');

 ?>

    <script src="<?php bloginfo("template_directory"); ?>/assets/js/certificates.js"></script>
    <script src="<?php bloginfo("template_directory"); ?>/assets/js/careers.js"></script>
    <script src="<?php bloginfo("template_directory"); ?>/assets/js/studio-portfolio.js"></script>
    <script src="<?php bloginfo("template_directory"); ?>/assets/js/course.js"></script>
    <script src="<?php bloginfo("template_directory"); ?>/assets/js/experiences.js"></script>
    <script src="<?php bloginfo("template_directory"); ?>/assets/js/media.js"></script>
    <script src="<?php bloginfo("template_directory"); ?>/assets/js/page-context.js"></script>
    <script src="<?php bloginfo("template_directory"); ?>/assets/js/forms.js"></script>
    <script src="<?php bloginfo("template_directory"); ?>/assets/js/home-intro.js"></script>
    <script src="<?php bloginfo("template_directory"); ?>/assets/js/app.js"></script>
    <script src="<?php bloginfo("template_directory"); ?>/assets/js/social.js"></script>
    <dialog id="site-search-dialog" class="site-search-dialog" aria-labelledby="site-search-title"><button type="button" id="close-site-search" class="photo-dialog-close">Close search</button>
        <h2 id="site-search-title">Search Foodka.</h2>
        <form action="/search" method="get" class="site-search-form" role="search"><label for="header-search-input">What are you looking for?</label>
            <div class="site-search-field"><input id="header-search-input" class="site-search-input" data-results="header-search-results" type="search" name="q" maxlength="120" placeholder="Stories, courses, services, careers…" autocomplete="off"><button class="btn" type="submit">Search</button></div>
        </form>
        <div id="header-search-results" class="site-search-results" aria-live="polite"></div>
    </dialog>
    <script src="<?php bloginfo("template_directory"); ?>/assets/js/search-core.js"></script>
    <script src="<?php bloginfo("template_directory"); ?>/assets/js/site-search.js"></script>
   <?php 
 wp_footer();

?>
</body>

</html>
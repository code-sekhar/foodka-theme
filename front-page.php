<?php 
$foodka = array('banner','youtube','social_media_count','discover_section','story','foodka_studio','stories_collaborations','foodka_academy','foodka_media','journal','find_foodka','foodka_universe','contact','faq');
get_header();
foreach ($foodka as $foodka_sections) {
	get_template_part('sections/'.esc_attr($foodka_sections));
}
get_footer();
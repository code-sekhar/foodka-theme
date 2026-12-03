<?php 
$foodka = array('banner','youtube','social_media_count','discover_section','story','foodka_studio','stories_collaborations','foodka_academy');
get_header();
foreach ($foodka as $foodka_sections) {
	get_template_part('sections/'.esc_attr($foodka_sections));
}
get_footer();
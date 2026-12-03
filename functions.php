<?php
function svp_scripts(){
    //stylesheet   
    wp_enqueue_style('main_style',get_stylesheet_uri());
    // wp_enqueue_style('bootstrap_file',get_template_directory_uri().'/css/bootstrap.min.css');
    // wp_enqueue_style('bootstrap_file',get_template_directory_uri().'/css/owl.carousel.css');
    // wp_enqueue_style('bootstrap_file',get_template_directory_uri().'/css/owl.carousel.css');
    // wp_enqueue_style('style_css',get_template_directory_uri().'/css/style.css');
    // wp_enqueue_style('responsive_file',get_template_directory_uri().'/css/responsive.css');
  
     
    //javascripts
   // wp_enqueue_script('jquery.min.js', get_template_directory_uri().'/js/jquery.min.js', array(), 'l.l',true);
    wp_enqueue_script('script.js',get_template_directory_uri().'/assets/js/script.js', array(), 'l.l',true);
   // wp_enqueue_script('owl',get_template_directory_uri().'/js/owl.carousel.min.js', array(), 'l.l',true);
       
    //attach with actions hook
}
add_action("wp_enqueue_scripts","svp_scripts");




?>
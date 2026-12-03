<?php

get_header();

?>
<div class="container">
	<div class="row secondery_container">
		<?php
		if(have_posts()):
		while(have_posts()):the_post();
			get_template_part('template-parts/content',get_post_format());
		endwhile;
        else :
            get_template_part( 'template-parts/page/content', 'none' );
        endif

		?>
		<?php wp_reset_postdata(); ?>
        <div class="main-content-area entry-content-page">
	    	<?Php wpautop(the_content());  ?>
		</div>
	</div>
</div>

<?php get_footer(); ?>
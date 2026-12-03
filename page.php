<?php
/*

This is sorghum Theme

*/
?>


<?php
get_header(); ?>




<div class="company-profile">
	<div class="row">
			<div class="col-12">
				<div class="page-banner">
				<?php
				
				echo get_the_post_thumbnail();
				
				?>
				</div>
				<div class="container">
					<div class="com-pro  banner-title">
						<h2><?php echo the_title(); ?></h2>
					</div>
				</div>
			</div>
		</div>
</div>
<div class="profile-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-12 col-sm-12">
                <div class="pro-main-cont">
                    <p>
                        <?php echo the_content(); ?>
                    </p>
                    
                </div>
            </div>
        </div>
    </div>
</div>



<?php
get_footer();

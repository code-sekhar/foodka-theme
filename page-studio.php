<?php
/** Template Name: Studio Page */
if (!defined('ABSPATH')) exit;
get_header();
?>
<main id="main">
<section class="page-hero dark">
<div>
<div class="eyebrow"><?php echo esc_html(foodka_studio_get('hero','eyebrow','Foodka Studio · Shoot. Story. Scale.')); ?></div>
<h1><?php foodka_studio_heading('hero', 'heading', 'Your brand.
Our lens.'); ?></h1>
<p><?php echo esc_html(foodka_studio_get('hero','description','Visual storytelling for brands to be seen. We bring creative direction, production, photography and digital-first content together — from the first idea to the final edit.')); ?></p>
<div class="actions"><a class="btn light" href="<?php echo esc_url(foodka_studio_get('hero','button_url_1','#studio-contact')); ?>"><?php echo esc_html(foodka_studio_get('hero','button_text_1','Discuss a project')); ?></a><a class="btn ghost" href="<?php echo esc_url(foodka_studio_get('hero','button_url_2','#work')); ?>"><?php echo esc_html(foodka_studio_get('hero','button_text_2','Explore our work')); ?></a></div>
</div>
<div class="studio-intro-embed"><video aria-label="<?php echo esc_attr(foodka_studio_get('hero','video_label','Foodka Studio introduction')); ?>" autoplay="" controls="" id="studio-intro-video" loop="" playsinline="" poster="<?php echo esc_url(foodka_studio_get('hero','poster',get_theme_file_uri('/assets/studio-intro-poster.jpg'))); ?>" preload="metadata"><source src="<?php echo esc_url(foodka_studio_get('hero','video',get_theme_file_uri('/media/studio-intro.mp4'))); ?>" type="video/mp4"/>Your browser does not support this video.</video>
<button class="btn light studio-sound-play" hidden="" id="studio-sound-play" type="button">Play introduction with sound</button>
<p class="studio-video-hint" id="studio-video-hint"><?php echo esc_html(foodka_studio_get('hero','video_hint','Sound is enabled. If autoplay is blocked, select Play introduction with sound.')); ?></p>
</div>
</section>
<section class="studio-social-strip" id="studio-social">
<div><span class="kicker"><?php echo esc_html(foodka_studio_get('social','kicker','BEHIND THE FILMS · ON INSTAGRAM')); ?></span><a href="<?php echo esc_url(foodka_studio_get('social','url','https://www.instagram.com/foodkastudio')); ?>" rel="noopener" target="_blank"><?php echo esc_html(foodka_studio_get('social','username','@foodkastudio')); ?></a></div>
<div><strong id="studio-follower-count"><?php echo esc_html(foodka_studio_get('social','followers','—')); ?></strong><span><?php echo esc_html(foodka_studio_get('social','followers_label','Instagram followers')); ?></span></div>
<p class="feed-note" id="studio-social-status"><?php echo esc_html(foodka_studio_get('social','description','Follower count updated manually.')); ?></p><a class="btn outline" href="<?php echo esc_url(foodka_studio_get('social','url','https://www.instagram.com/foodkastudio')); ?>" rel="noopener" target="_blank"><?php echo esc_html(foodka_studio_get('social','button_text','Follow Foodka Studio')); ?></a></section>
<section class="pad studio-positioning">
<div><span class="kicker"><?php echo esc_html(foodka_studio_get('introduction','kicker','A CREATIVE STUDIO. A COMMERCIAL MINDSET.')); ?></span>
<h2><?php foodka_studio_heading('introduction', 'heading', 'Cinematic craft.
Built for the real world.'); ?></h2>
</div>
<div>
<p><?php echo esc_html(foodka_studio_get('introduction','description_1','Born from Foodka’s food and hospitality storytelling, Foodka Studio creates visual identities and content that help brands connect with their audiences.')); ?></p>
<p><?php echo esc_html(foodka_studio_get('introduction','description_2','Our work brings together production craft and an understanding of how people discover, watch and share content across Instagram, YouTube and digital campaigns.')); ?></p>
<div aria-label="Industries we work with" class="studio-industry-tags"><?php foreach (preg_split('/\r\n|\r|\n/', (string) foodka_studio_get('introduction','industries','Restaurants & cafés
Hotels & resorts
Fashion & lifestyle
Real estate
Wellness & beauty
Automotive
FMCG
Startups & D2C')) as $industry): if(trim($industry)==='') continue; ?><span><?php echo esc_html(trim($industry)); ?></span><?php endforeach; ?></div>
</div>
</section>
<section class="pad studio-services" id="services">
<div class="section-top">
<div><span class="kicker"><?php echo esc_html(foodka_studio_get('services','kicker','WHAT WE CREATE')); ?></span>
<h2><?php foodka_studio_heading('services', 'heading', 'From a single frame
to a full campaign.'); ?></h2>
</div>
<p><?php echo esc_html(foodka_studio_get('services','description','Choose the production format around your story, audience and channel.')); ?></p>
</div>
<div class="studio-service-grid"><?php $items=foodka_studio_query('foodka_service','services',6); if($items->have_posts()): while($items->have_posts()): $items->the_post(); ?><article class="studio-service"><h3><?php echo esc_html(get_the_title()); ?></h3><p><?php echo esc_html(foodka_studio_content(get_the_ID())); ?></p><span><?php echo esc_html(foodka_studio_meta(get_the_ID(),'_foodka_service_tags')); ?></span></article><?php endwhile; else: ?>
<article class="studio-service">
<h3>Brand films &amp; campaigns</h3>
<p>Brand films, promotional videos and launch campaigns that give your story a clear visual identity.</p><span>Brand films · Promotional videos · Launch campaigns</span></article>
<article class="studio-service">
<h3>Reels &amp; social content</h3>
<p>Platform-conscious reels, shorts and digital ad films for everyday discovery and campaign moments.</p><span>Instagram Reels · YouTube Shorts · Digital ads</span></article>
<article class="studio-service">
<h3>Hospitality &amp; property films</h3>
<p>Show the experience of a place through its spaces, details and atmosphere, with drone shoots where the brief calls for them.</p><span>Hotels · Resorts · Property films · Drone shoots</span></article>
<article class="studio-service">
<h3>Product films &amp; photography</h3>
<p>Bring food, products and spaces into focus with considered lighting, composition and detail.</p><span>Food · Products · Brand photography</span></article>
<article class="studio-service">
<h3>Interviews &amp; podcasts</h3>
<p>Build a visual setting for people, ideas and conversations, from interviews to podcast shoots and corporate AVs.</p><span>Interviews · Podcasts · Corporate AVs</span></article>
<article class="studio-service">
<h3>Creative direction &amp; production</h3>
<p>Shape the concept, script and visual approach, then carry that thinking through production and the final edit.</p><span>Concept development · Scripts · Creative direction</span></article>
<?php endif; wp_reset_postdata(); ?></div>
</section>
<section class="pad studio-work" id="work">
<div class="section-top">
<div><span class="kicker"><?php echo esc_html(foodka_studio_get('films','kicker','SELECTED FILMS & REELS')); ?></span>
<h2><?php foodka_studio_heading('films', 'heading', 'Let the work
do the talking.'); ?></h2>
</div>
<p><?php echo esc_html(foodka_studio_get('films','description','A selection of Foodka Studio’s hospitality, food and beverage productions.')); ?></p>
</div>
<div aria-label="Filter Studio work" class="discovery-tabs studio-work-filters" role="group"><button aria-pressed="true" class="active" data-work-filter="all">All work</button><button aria-pressed="false" data-work-filter="hospitality">Hospitality & property</button><button aria-pressed="false" data-work-filter="food">Food & beverage</button></div>
<div aria-live="polite" class="studio-work-grid" id="studio-work-grid"><?php $items=foodka_studio_query('foodka_film','films',12); if($items->have_posts()): while($items->have_posts()): $items->the_post(); ?><?php $id=get_the_ID(); $url=foodka_studio_meta($id,'_foodka_film_video_url'); $terms=get_the_terms($id,'foodka_film_category'); $slugs=is_array($terms)?wp_list_pluck($terms,'slug'):array(); $image=get_the_post_thumbnail_url($id,'large'); if(!$image && preg_match('~(?:[?&]v=|youtu\.be/|/shorts/)([A-Za-z0-9_-]{11})~',$url,$m)) $image='https://i.ytimg.com/vi/'.$m[1].'/hqdefault.jpg'; ?>
<a class="studio-work-card" data-categories="<?php echo esc_attr(implode(' ',$slugs)); ?>" href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener"><div class="studio-work-image"><?php if($image): ?><img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy"><?php endif; ?><span class="play-badge" aria-hidden="true">▶</span></div><div class="studio-work-copy"><span class="kicker"><?php echo esc_html(foodka_studio_meta($id,'_foodka_film_kicker')); ?></span><h3><?php echo esc_html(get_the_title()); ?></h3><p><?php echo esc_html(foodka_studio_content($id)); ?></p><span class="text-link"><?php echo esc_html(foodka_studio_meta($id,'_foodka_film_link_text','Watch on YouTube')); ?></span></div></a><?php endwhile; else: ?>
<a class="studio-work-card" data-categories="hospitality" href="https://www.youtube.com/watch?v=A80hIywOVmo" rel="noopener" target="_blank">
<div class="studio-work-image"><img alt="La Bella — Foodka Studio brand film" loading="lazy" src="https://i.ytimg.com/vi/A80hIywOVmo/hqdefault.jpg"/><span aria-hidden="true" class="play-badge">▶</span></div>
<div class="studio-work-copy"><span class="kicker">Brand film</span>
<h3>La Bella</h3>
<p>A property story, told through its spaces and atmosphere.</p><span class="text-link">Watch on YouTube</span></div>
</a>
<a class="studio-work-card" data-categories="hospitality" href="https://www.youtube.com/watch?v=5oDnLJxmDug" rel="noopener" target="_blank">
<div class="studio-work-image"><img alt="7 Sea Hotels — Foodka Studio hospitality film" loading="lazy" src="https://i.ytimg.com/vi/5oDnLJxmDug/hqdefault.jpg"/><span aria-hidden="true" class="play-badge">▶</span></div>
<div class="studio-work-copy"><span class="kicker">Hospitality film</span>
<h3>7 Sea Hotels</h3>
<p>A cinematic introduction to a hospitality experience.</p><span class="text-link">Watch on YouTube</span></div>
</a>
<a class="studio-work-card" data-categories="food" href="https://www.youtube.com/watch?v=vR_eLnoCqzc" rel="noopener" target="_blank">
<div class="studio-work-image"><img alt="The cocktail, in focus — Foodka Studio social media reel" loading="lazy" src="https://i.ytimg.com/vi/vR_eLnoCqzc/hqdefault.jpg"/><span aria-hidden="true" class="play-badge">▶</span></div>
<div class="studio-work-copy"><span class="kicker">Social media reel</span>
<h3>The cocktail, in focus</h3>
<p>Movement, detail and a drink made for the screen.</p><span class="text-link">Watch on YouTube</span></div>
</a>
<a class="studio-work-card" data-categories="food" href="https://www.youtube.com/watch?v=7mDQw6giMNw" rel="noopener" target="_blank">
<div class="studio-work-image"><img alt="A closer look at sushi — Foodka Studio food reel" loading="lazy" src="https://i.ytimg.com/vi/7mDQw6giMNw/hqdefault.jpg"/><span aria-hidden="true" class="play-badge">▶</span></div>
<div class="studio-work-copy"><span class="kicker">Food reel</span>
<h3>A closer look at sushi</h3>
<p>Food-first visuals in a concise social format.</p><span class="text-link">Watch on YouTube</span></div>
</a>
<?php endif; wp_reset_postdata(); ?></div>
</section>
<section class="pad studio-photography" id="photography">
<div class="section-top">
<div><span class="kicker"><?php echo esc_html(foodka_studio_get('photography','kicker','STILL PHOTOGRAPHY')); ?></span>
<h2><?php foodka_studio_heading('photography', 'heading', 'Spaces with a story.'); ?></h2>
</div>
<p><?php echo esc_html(foodka_studio_get('photography','description','A closer look at our hospitality photography. Select a photograph to view it larger.')); ?></p>
</div>
<div class="studio-photo-grid"><?php $items=foodka_studio_query('foodka_photo','photography',6); if($items->have_posts()): while($items->have_posts()): $items->the_post(); ?><?php $id=get_the_ID(); $image=get_the_post_thumbnail_url($id,'full'); if(!$image) continue; ?><button class="studio-photo" type="button" data-photo="<?php echo esc_attr($items->current_post); ?>" data-image="<?php echo esc_url($image); ?>" aria-label="<?php echo esc_attr('View '.get_the_title()); ?>"><?php echo get_the_post_thumbnail($id,'large',array('alt'=>foodka_studio_image_alt($id,'_foodka_photo_alt'),'loading'=>'lazy')); ?><span><?php echo esc_html(get_the_title()); ?></span></button><?php endwhile; else: ?><button aria-label="View guest-room photography" class="studio-photo" data-photo="0"><img alt="A guest room with warm lighting, a double bed and an open bathroom doorway" loading="lazy" src="<?php echo esc_url(get_theme_file_uri('/assets/images/assets/studio-portfolioi/hospitality-1.jpg')); ?>"/><span>Guest-room photography</span></button>
<button aria-label="View amenities and details" class="studio-photo" data-photo="1"><img alt="Bathroom amenities and interior details in a hospitality property" loading="lazy" src="<?php echo esc_url(get_theme_file_uri('/assets/images/assets/studio-portfolioi/hospitality-2.jpg')); ?>"/><span>Amenities and details</span></button><button aria-label="View spaces and perspectives" class="studio-photo" data-photo="2"><img alt="A hotel corridor with warm lighting and green seating" loading="lazy" src="<?php echo esc_url(get_theme_file_uri('/assets/images/assets/studio-portfolioi/hospitality-3.jpg')); ?>"/><span>Spaces and perspectives</span></button>
<button aria-label="View restaurant interiors" class="studio-photo" data-photo="3"><img alt="Restaurant dining room with green chairs and patterned flooring" loading="lazy" src="<?php echo esc_url(get_theme_file_uri('/assets/images/assets/studio-portfolioi/hospitality-4.jpg')); ?>"/><span>Restaurant interiors</span></button><button aria-label="View rooms with a view" class="studio-photo" data-photo="4"><img alt="A hotel room and balcony overlooking surrounding buildings" loading="lazy" src="<?php echo esc_url(get_theme_file_uri('/assets/images/assets/studio-portfolioi/hospitality-5.jpg')); ?>"/><span>Rooms with a view</span></button>
<button aria-label="View the guest experience" class="studio-photo" data-photo="5"><img alt="A furnished guest room with a double bed, warm lighting and green cushions" loading="lazy" src="<?php echo esc_url(get_theme_file_uri('/assets/images/assets/studio-portfolioi/hospitality-6.jpg')); ?>"/><span>The guest experience</span></button>
<?php endif; wp_reset_postdata(); ?></div>
<dialog aria-labelledby="studio-photo-caption" class="studio-photo-dialog" id="studio-photo-dialog"><button autofocus="" class="photo-dialog-close" id="close-studio-photo">Close photograph</button><img alt="" id="studio-photo-large"/>
<p id="studio-photo-caption"></p>
</dialog>
</section>
<section class="pad studio-content-formats">
<div><span class="kicker"><?php echo esc_html(foodka_studio_get('content_formats','kicker','CONTENT THAT FITS YOUR CALENDAR')); ?></span>
<h2><?php foodka_studio_heading('content_formats', 'heading', 'A launch day.
A festive moment.
A month of stories.'); ?></h2>
<p><?php echo esc_html(foodka_studio_get('content_formats','description','Build a production plan around the moments your brand needs to show up. We work across one-off shoots, ongoing content and collaborative campaigns.')); ?></p><a class="btn light" href="<?php echo esc_url(foodka_studio_get('content_formats','button_url','#studio-contact')); ?>"><?php echo esc_html(foodka_studio_get('content_formats','button_text','Plan your content')); ?></a></div>
<div class="studio-format-list">
<article>
<h3><?php echo esc_html(foodka_studio_get('content_formats','title_1','Monthly content retainers')); ?></h3>
<p><?php echo esc_html(foodka_studio_get('content_formats','description_1','An ongoing production rhythm for your digital channels.')); ?></p>
</article>
<article>
<h3><?php echo esc_html(foodka_studio_get('content_formats','title_2','Campaign shoot days')); ?></h3>
<p><?php echo esc_html(foodka_studio_get('content_formats','description_2','Dedicated shoots built around a launch, collection or campaign brief.')); ?></p>
</article>
<article>
<h3><?php echo esc_html(foodka_studio_get('content_formats','title_3','Festive content production')); ?></h3>
<p><?php echo esc_html(foodka_studio_get('content_formats','description_3','Visual stories for seasonal launches and cultural moments.')); ?></p>
</article>
<article>
<h3><?php echo esc_html(foodka_studio_get('content_formats','title_4','YouTube episode production')); ?></h3>
<p><?php echo esc_html(foodka_studio_get('content_formats','description_4','Longer-form storytelling shaped for the channel.')); ?></p>
</article>
<article>
<h3><?php echo esc_html(foodka_studio_get('content_formats','title_5','Influencer collaborations')); ?></h3>
<p><?php echo esc_html(foodka_studio_get('content_formats','description_5','Creator-led content as part of your wider campaign.')); ?></p>
</article>
<article>
<h3><?php echo esc_html(foodka_studio_get('content_formats','title_6','Events & brand documentaries')); ?></h3>
<p><?php echo esc_html(foodka_studio_get('content_formats','description_6','Capture the occasion, the people and the story behind the brand.')); ?></p>
</article>
</div>
</section>
<section class="pad studio-client-section"><span class="kicker"><?php echo esc_html(foodka_studio_get('brands','kicker','BRANDS WE’VE WORKED WITH')); ?></span>
<h2><?php foodka_studio_heading('brands', 'heading', 'Different brands.
A shared belief in good stories.'); ?></h2>
<div aria-label="Selected Studio clients" class="brand-logo-wall studio-brand-logos"><?php $items=foodka_studio_query('foodka_studio_brand','brands',12); if($items->have_posts()): while($items->have_posts()): $items->the_post(); ?><?php $id=get_the_ID(); if(!has_post_thumbnail($id)) continue; ?><div><?php echo get_the_post_thumbnail($id,'medium',array('alt'=>foodka_studio_image_alt($id,'_foodka_studio_brand_alt'),'title'=>get_the_title(),'loading'=>'lazy','width'=>240,'height'=>120)); ?></div><?php endwhile; else: ?>
<div><img alt="Royal Bishnu" height="120" loading="lazy" src="<?php echo esc_url(get_theme_file_uri('/assets/images/assets/brand-royal-bishnu.png')); ?>" title="Royal Bishnu" width="240"/></div>
<div><img alt="Café By The Lane Metropolitan" height="120" loading="lazy" src="<?php echo esc_url(get_theme_file_uri('/assets/images/assets/brand-cafe-by-the-lane.png')); ?>" title="Café By The Lane Metropolitan" width="240"/></div>
<div><img alt="Plate on the Wheels" height="120" loading="lazy" src="<?php echo esc_url(get_theme_file_uri('/assets/images/assets/brand-plate-on-the-wheels.png')); ?>" title="Plate on the Wheels" width="240"/></div>
<div><img alt="Wormwood Synergy Hotels" height="120" loading="lazy" src="<?php echo esc_url(get_theme_file_uri('/assets/images/assets/brand-wormwood.png')); ?>" title="Wormwood Synergy Hotels" width="240"/></div>
<div><img alt="Eastern Staple" height="120" loading="lazy" src="<?php echo esc_url(get_theme_file_uri('/assets/images/assets/brand-eastern-staple.png')); ?>" title="Eastern Staple" width="240"/></div>
<div><img alt="বর্তমান" height="120" loading="lazy" src="<?php echo esc_url(get_theme_file_uri('/assets/images/assets/brand-bartaman.png')); ?>" title="বর্তমান" width="240"/></div>
<?php endif; wp_reset_postdata(); ?></div>
</section>
<section class="pad studio-process">
<div class="section-top">
<div><span class="kicker"><?php echo esc_html(foodka_studio_get('process','kicker','HOW WE WORK')); ?></span>
<h2><?php foodka_studio_heading('process', 'heading', 'One team.
From brief to final cut.'); ?></h2>
</div>
<p><?php echo esc_html(foodka_studio_get('process','description','Creative and commercial thinking stay connected throughout the production.')); ?></p>
</div>
<div class="studio-process-grid">
<article>
<h3><?php echo esc_html(foodka_studio_get('process','title_1','Understand')); ?></h3>
<p><?php echo esc_html(foodka_studio_get('process','description_1','Get to know the brand, the audience and what the content needs to achieve.')); ?></p>
</article>
<article>
<h3><?php echo esc_html(foodka_studio_get('process','title_2','Shape the story')); ?></h3>
<p><?php echo esc_html(foodka_studio_get('process','description_2','Develop the concept, script and creative direction around the brief.')); ?></p>
</article>
<article>
<h3><?php echo esc_html(foodka_studio_get('process','title_3','Create')); ?></h3>
<p><?php echo esc_html(foodka_studio_get('process','description_3','Bring the idea to life through filming, photography and production.')); ?></p>
</article>
<article>
<h3><?php echo esc_html(foodka_studio_get('process','title_4','Finish & deliver')); ?></h3>
<p><?php echo esc_html(foodka_studio_get('process','description_4','Refine the edit, sound and colour, with the final formats agreed around your channels.')); ?></p>
</article>
</div>
<div class="studio-production-notes">
<p><strong><?php echo esc_html(foodka_studio_get('process','note_title_1','Creative + commercial balance')); ?></strong><?php echo esc_html(foodka_studio_get('process','note_description_1','Beautiful visuals supported by an understanding of the campaign.')); ?></p>
<p><strong><?php echo esc_html(foodka_studio_get('process','note_title_2','Social-first thinking')); ?></strong><?php echo esc_html(foodka_studio_get('process','note_description_2','Content planned for Instagram, YouTube and digital advertising.')); ?></p>
<p><strong><?php echo esc_html(foodka_studio_get('process','note_title_3','Efficient execution')); ?></strong><?php echo esc_html(foodka_studio_get('process','note_description_3','A coordinated workflow with delivery timelines agreed for each brief.')); ?></p>
</div>
</section>
<section aria-labelledby="testimonials-heading" class="pad testimonials-section testimonials-studio" id="testimonials">
<div class="section-top">
<div><span class="kicker"><?php echo esc_html(foodka_studio_get('testimonials','kicker','FOODKA STUDIO · CLIENT PERSPECTIVES')); ?></span>
<h2 id="testimonials-heading"><?php foodka_studio_heading('testimonials', 'heading', 'Good stories start
with good partnerships.'); ?></h2>
</div>
<div class="testimonial-disclosure"><span class="sample-label"><?php echo esc_html(foodka_studio_get('testimonials','sample_label','Sample testimonials')); ?></span>
<p><?php echo esc_html(foodka_studio_get('testimonials','description','Illustrative quotes for this website prototype. These are not verified client reviews.')); ?></p>
</div>
</div>
<div class="testimonial-grid"><?php $items=foodka_studio_query('foodka_studio_review','testimonials',3); if($items->have_posts()): while($items->have_posts()): $items->the_post(); ?><?php $id=get_the_ID(); ?><figure class="testimonial-card"><span class="testimonial-quote-mark" aria-hidden="true">“</span><figcaption class="sample-label"><?php echo esc_html(foodka_studio_meta($id,'_foodka_studio_review_label','Illustrative example')); ?></figcaption><blockquote><p><?php echo esc_html(foodka_studio_content($id)); ?></p></blockquote><div class="testimonial-person"><span class="testimonial-avatar" aria-hidden="true"><?php echo esc_html(foodka_studio_meta($id,'_foodka_studio_review_initial',substr(get_the_title(),0,1))); ?></span><div><strong><?php echo esc_html(get_the_title()); ?></strong><span><?php echo esc_html(foodka_studio_meta($id,'_foodka_studio_review_role')); ?></span></div></div></figure><?php endwhile; else: ?>
<figure class="testimonial-card"><span aria-hidden="true" class="testimonial-quote-mark">“</span>
<figcaption class="sample-label">Illustrative example</figcaption>
<blockquote>
<p>They understood the feeling we wanted to create, and turned it into a film that felt unmistakably like our brand.</p>
</blockquote>
<div class="testimonial-person"><span aria-hidden="true" class="testimonial-avatar">H</span>
<div><strong>Sample hospitality client</strong><span>Brand film project</span></div>
</div>
</figure>
<figure class="testimonial-card"><span aria-hidden="true" class="testimonial-quote-mark">“</span>
<figcaption class="sample-label">Illustrative example</figcaption>
<blockquote>
<p>From the first conversation to the final edit, the process felt thoughtful, collaborative and focused on the story.</p>
</blockquote>
<div class="testimonial-person"><span aria-hidden="true" class="testimonial-avatar">B</span>
<div><strong>Sample brand marketing team</strong><span>Digital content project</span></div>
</div>
</figure>
<figure class="testimonial-card"><span aria-hidden="true" class="testimonial-quote-mark">“</span>
<figcaption class="sample-label">Illustrative example</figcaption>
<blockquote>
<p>The attention to texture, atmosphere and detail brought our food to life on screen.</p>
</blockquote>
<div class="testimonial-person"><span aria-hidden="true" class="testimonial-avatar">F</span>
<div><strong>Sample food &amp; beverage client</strong><span>Food cinematography project</span></div>
</div>
</figure>
<?php endif; wp_reset_postdata(); ?></div>
</section>
<section class="pad studio-contact" id="studio-contact">
<div><span class="kicker"><?php echo esc_html(foodka_studio_get('contact','kicker','GREAT BRANDS DESERVE GREAT STORYTELLING')); ?></span>
<h2><?php foodka_studio_heading('contact', 'heading', 'Let’s make your
next story happen.'); ?></h2>
<p><?php echo esc_html(foodka_studio_get('contact','description','Tell us about your brand, the audience you want to reach and the content you have in mind.')); ?></p><a class="btn" href="<?php echo esc_url('mailto:'.sanitize_email(foodka_studio_get('contact','email','foodkaseries@gmail.com')).'?subject='.rawurlencode(foodka_studio_get('contact','email_subject','Foodka Studio project enquiry'))); ?>"><?php echo esc_html(foodka_studio_get('contact','button_text','Discuss your project')); ?></a></div>
<div class="studio-contact-details">
<h3><?php echo esc_html(foodka_studio_get('contact','company_name','Foodka Studio')); ?></h3><a href="<?php echo esc_url('mailto:'.sanitize_email(foodka_studio_get('contact','email','foodkaseries@gmail.com'))); ?>"><?php echo esc_html(foodka_studio_get('contact','email','foodkaseries@gmail.com')); ?></a>
<div><a href="<?php echo esc_url('tel:'.preg_replace('/[^0-9+]/','',foodka_studio_get('contact','phone_1','+91 62906 15317'))); ?>"><?php echo esc_html(foodka_studio_get('contact','phone_1','+91 62906 15317')); ?></a><span> / </span><a href="<?php echo esc_url('tel:'.preg_replace('/[^0-9+]/','',foodka_studio_get('contact','phone_2','+91 70039 59082'))); ?>"><?php echo esc_html(foodka_studio_get('contact','phone_2','+91 70039 59082')); ?></a></div><address><?php echo nl2br(esc_html(foodka_studio_get('contact','address','Office #8, 5th Floor,
Regal House,
D2/2, Block EP & GP, Sector V,
Salt Lake City, Kolkata 700091,
West Bengal, India'))); ?></address>
<a class="text-link" href="<?php echo esc_url(foodka_studio_get('contact','instagram_url','https://www.instagram.com/foodkastudio')); ?>" rel="noopener" target="_blank"><?php echo esc_html(foodka_studio_get('contact','instagram_text','Find @foodkastudio on Instagram')); ?></a>
</div>
</section>
<section class="pad event-faq" id="foodka-page-context"><span class="kicker"><?php echo esc_html(foodka_studio_get('faq','kicker','Foodka Studio · Frequently asked questions')); ?></span>
<h2><?php foodka_studio_heading('faq', 'heading', 'Your project, a little clearer.'); ?></h2>
<?php $items=foodka_studio_query('foodka_studio_faq','faq',10); if($items->have_posts()): while($items->have_posts()): $items->the_post(); ?><details id="faq-<?php echo esc_attr($items->current_post+1); ?>"><summary><?php echo esc_html(get_the_title()); ?></summary><p><?php echo esc_html(foodka_studio_content(get_the_ID())); ?></p></details><?php endwhile; else: ?><details id="faq-1">
<summary>What is Foodka Studio?</summary>
<p>Foodka Studio is Foodka’s commercial production division, bringing storytelling, creative direction, filming, photography and digital content together for brand projects.</p>
</details><details id="faq-2">
<summary>Where is Foodka Studio located?</summary>
<p>Foodka Studio operates from Salt Lake City, Sector V, Kolkata, West Bengal, India. Find the full office address and exact Google Maps link in the website footer.</p>
</details><details id="faq-3">
<summary>What brand video services does Foodka Studio offer?</summary>
<p>Foodka Studio offers brand films, promotional videos, launch campaigns, digital ad films, social media reels, interviews, podcasts and corporate AVs. The format is selected around the project’s story, audience and channels.</p>
</details><details id="faq-4">
<summary>Does Foodka Studio provide food and product photography?</summary>
<p>Yes. Foodka Studio creates food, product and brand photography, with lighting, composition and detail planned around the brief. The Studio portfolio includes individual photography samples.</p>
</details><details id="faq-5">
<summary>Can Foodka Studio create hotel and hospitality films?</summary>
<p>Yes. Hospitality and property films are among the Studio’s services. They can show a property’s rooms, spaces, atmosphere and guest experience, with drone shoots considered where the brief calls for them.</p>
</details><details id="faq-6">
<summary>Which industries does Foodka Studio work with?</summary>
<p>The Studio’s portfolio covers restaurants and cafés, hotels and resorts, fashion and lifestyle, real estate, wellness and beauty, automotive, FMCG, startups and D2C brands.</p>
</details><details id="faq-7">
<summary>Can Foodka Studio create Instagram Reels and YouTube content?</summary>
<p>Yes. The Studio produces reels, shorts, digital ad films and YouTube content. Content formats and delivery requirements are agreed around the intended platforms and campaign.</p>
</details><details id="faq-8">
<summary>What does the Foodka Studio production process include?</summary>
<p>A project starts with the brand, audience and objective, followed by concept and planning, filming or photography, and finishing through editing, sound and colour. Scope and final deliverables are agreed with the team.</p>
</details><details id="faq-9">
<summary>Where can I see Foodka Studio’s work and client logos?</summary>
<p>The Studio page includes an introduction video, linked film samples, photography and selected client logos from the portfolio. Its sample testimonials are clearly labelled as illustrative, rather than verified client reviews.</p>
</details><details id="faq-10">
<summary>How do I request a Foodka Studio quote or discuss a shoot?</summary>
<p>Email foodkaseries@gmail.com or call +91 62906 15317 or +91 70039 59082. Share your brand, objective, preferred format, intended location and schedule. Pricing, turnaround and deliverables are confirmed for the individual brief.</p>
</details><?php endif; wp_reset_postdata(); ?>









</section>
</main>
<?php get_footer(); ?>
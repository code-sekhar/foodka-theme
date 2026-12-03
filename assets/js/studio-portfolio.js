const studioBrandLogos = [
    ['royal-bishnu', 'Royal Bishnu'],
    ['cafe-by-the-lane', 'Café By The Lane Metropolitan'],
    ['plate-on-the-wheels', 'Plate on the Wheels'],
    ['wormwood', 'Wormwood Synergy Hotels'],
    ['eastern-staple', 'Eastern Staple'],
    ['bartaman', 'বর্তমান']
];

function brandLogoCards(brands) {
    return brands.map(([file, name]) => `<div><img src="/assets/brand-${file}.png" alt="${name}" title="${name}" loading="lazy" width="240" height="120"></div>`).join('')
}
const studioWorkSamples = [{
        id: 'A80hIywOVmo',
        title: 'La Bella',
        format: 'Brand film',
        category: 'hospitality',
        copy: 'A property story, told through its spaces and atmosphere.'
    },
    {
        id: '5oDnLJxmDug',
        title: '7 Sea Hotels',
        format: 'Hospitality film',
        category: 'hospitality',
        copy: 'A cinematic introduction to a hospitality experience.'
    },
    {
        id: 'vR_eLnoCqzc',
        title: 'The cocktail, in focus',
        format: 'Social media reel',
        category: 'food',
        copy: 'Movement, detail and a drink made for the screen.'
    },
    {
        id: '7mDQw6giMNw',
        title: 'A closer look at sushi',
        format: 'Food reel',
        category: 'food',
        copy: 'Food-first visuals in a concise social format.'
    }
];
const studioPhotography = [
    ['Guest-room photography', 'A guest room with warm lighting, a double bed and an open bathroom doorway'],
    ['Amenities and details', 'Bathroom amenities and interior details in a hospitality property'],
    ['Spaces and perspectives', 'A hotel corridor with warm lighting and green seating'],
    ['Restaurant interiors', 'Restaurant dining room with green chairs and patterned flooring'],
    ['Rooms with a view', 'A hotel room and balcony overlooking surrounding buildings'],
    ['The guest experience', 'A furnished guest room with a double bed, warm lighting and green cushions']
];

function renderStudioPortfolio() {
    main.innerHTML = pageHero({
        label: 'Foodka Studio · Shoot. Story. Scale.',
        title: 'Your brand.<br>Our lens.',
        text: 'Visual storytelling for brands to be seen. We bring creative direction, production, photography and digital-first content together — from the first idea to the final edit.',
        image: 'studio.png',
        media: '<div class="studio-intro-embed"><video id="studio-intro-video" autoplay playsinline loop controls preload="metadata" poster="/assets/studio-intro-poster.jpg" aria-label="Foodka Studio introduction"><source src="/media/studio-intro.mp4" type="video/mp4">Your browser does not support this video.</video><button type="button" class="btn light studio-sound-play" id="studio-sound-play" hidden>Play introduction with sound</button><p class="studio-video-hint" id="studio-video-hint">Sound is enabled. If autoplay is blocked, select Play introduction with sound.</p></div>',
        theme: 'dark',
        actions: btn('Discuss a project', '#studio-contact', 'light') + btn('Explore our work', '#work', 'ghost')
    }) + `${studioSocialStrip()}
<section class="pad studio-positioning"><div><span class="kicker">A CREATIVE STUDIO. A COMMERCIAL MINDSET.</span><h2>Cinematic craft.<br>Built for the real world.</h2></div><div><p>Born from Foodka’s food and hospitality storytelling, Foodka Studio creates visual identities and content that help brands connect with their audiences.</p><p>Our work brings together production craft and an understanding of how people discover, watch and share content across Instagram, YouTube and digital campaigns.</p><div class="studio-industry-tags" aria-label="Industries we work with">${['Restaurants & cafés','Hotels & resorts','Fashion & lifestyle','Real estate','Wellness & beauty','Automotive','FMCG','Startups & D2C'].map(t=>`<span>${t}</span>`).join('')}</div></div></section>
<section class="pad studio-services" id="services"><div class="section-top"><div><span class="kicker">WHAT WE CREATE</span><h2>From a single frame<br>to a full campaign.</h2></div><p>Choose the production format around your story, audience and channel.</p></div><div class="studio-service-grid">${[
 ['Brand films & campaigns','Brand films, promotional videos and launch campaigns that give your story a clear visual identity.','Brand films · Promotional videos · Launch campaigns'],
 ['Reels & social content','Platform-conscious reels, shorts and digital ad films for everyday discovery and campaign moments.','Instagram Reels · YouTube Shorts · Digital ads'],
 ['Hospitality & property films','Show the experience of a place through its spaces, details and atmosphere, with drone shoots where the brief calls for them.','Hotels · Resorts · Property films · Drone shoots'],
 ['Product films & photography','Bring food, products and spaces into focus with considered lighting, composition and detail.','Food · Products · Brand photography'],
 ['Interviews & podcasts','Build a visual setting for people, ideas and conversations, from interviews to podcast shoots and corporate AVs.','Interviews · Podcasts · Corporate AVs'],
 ['Creative direction & production','Shape the concept, script and visual approach, then carry that thinking through production and the final edit.','Concept development · Scripts · Creative direction']
 ].map(i=>`<article class="studio-service"><h3>${i[0]}</h3><p>${i[1]}</p><span>${i[2]}</span></article>`).join('')}</div></section>
<section class="pad studio-work" id="work"><div class="section-top"><div><span class="kicker">SELECTED FILMS & REELS</span><h2>Let the work<br>do the talking.</h2></div><p>A selection of Foodka Studio’s hospitality, food and beverage productions.</p></div><div class="discovery-tabs studio-work-filters" role="group" aria-label="Filter Studio work"><button class="active" data-work-filter="all" aria-pressed="true">All work</button><button data-work-filter="hospitality" aria-pressed="false">Hospitality & property</button><button data-work-filter="food" aria-pressed="false">Food & beverage</button></div><div class="studio-work-grid" id="studio-work-grid" aria-live="polite"></div></section>
<section class="pad studio-photography" id="photography"><div class="section-top"><div><span class="kicker">STILL PHOTOGRAPHY</span><h2>Spaces with a story.</h2></div><p>A closer look at our hospitality photography. Select a photograph to view it larger.</p></div><div class="studio-photo-grid">${studioPhotography.map((p,i)=>`<button class="studio-photo" data-photo="${i}" aria-label="View ${p[0].toLowerCase()}"><img src="/assets/studio-portfolio/hospitality-${i+1}.jpg" alt="${p[1]}" loading="lazy"><span>${p[0]}</span></button>`).join('')}</div><dialog class="studio-photo-dialog" id="studio-photo-dialog" aria-labelledby="studio-photo-caption"><button class="photo-dialog-close" id="close-studio-photo" autofocus>Close photograph</button><img id="studio-photo-large" alt=""><p id="studio-photo-caption"></p></dialog></section>
<section class="pad studio-content-formats"><div><span class="kicker">CONTENT THAT FITS YOUR CALENDAR</span><h2>A launch day.<br>A festive moment.<br>A month of stories.</h2><p>Build a production plan around the moments your brand needs to show up. We work across one-off shoots, ongoing content and collaborative campaigns.</p><a class="btn light" href="#studio-contact">Plan your content</a></div><div class="studio-format-list">${[
 ['Monthly content retainers','An ongoing production rhythm for your digital channels.'],
 ['Campaign shoot days','Dedicated shoots built around a launch, collection or campaign brief.'],
 ['Festive content production','Visual stories for seasonal launches and cultural moments.'],
 ['YouTube episode production','Longer-form storytelling shaped for the channel.'],
 ['Influencer collaborations','Creator-led content as part of your wider campaign.'],
 ['Events & brand documentaries','Capture the occasion, the people and the story behind the brand.']
 ].map(p=>`<article><h3>${p[0]}</h3><p>${p[1]}</p></article>`).join('')}</div></section>
<section class="pad studio-client-section"><span class="kicker">BRANDS WE’VE WORKED WITH</span><h2>Different brands.<br>A shared belief in good stories.</h2><div class="brand-logo-wall studio-brand-logos" aria-label="Selected Studio clients">${brandLogoCards(studioBrandLogos)}</div></section>
<section class="pad studio-process"><div class="section-top"><div><span class="kicker">HOW WE WORK</span><h2>One team.<br>From brief to final cut.</h2></div><p>Creative and commercial thinking stay connected throughout the production.</p></div><div class="studio-process-grid">${[
 ['Understand','Get to know the brand, the audience and what the content needs to achieve.'],
 ['Shape the story','Develop the concept, script and creative direction around the brief.'],
 ['Create','Bring the idea to life through filming, photography and production.'],
 ['Finish & deliver','Refine the edit, sound and colour, with the final formats agreed around your channels.']
 ].map(p=>`<article><h3>${p[0]}</h3><p>${p[1]}</p></article>`).join('')}</div><div class="studio-production-notes"><p><strong>Creative + commercial balance</strong>Beautiful visuals supported by an understanding of the campaign.</p><p><strong>Social-first thinking</strong>Content planned for Instagram, YouTube and digital advertising.</p><p><strong>Efficient execution</strong>A coordinated workflow with delivery timelines agreed for each brief.</p></div></section>
${testimonials('studio')}
<section class="pad studio-contact" id="studio-contact"><div><span class="kicker">GREAT BRANDS DESERVE GREAT STORYTELLING</span><h2>Let’s make your<br>next story happen.</h2><p>Tell us about your brand, the audience you want to reach and the content you have in mind.</p><a class="btn" href="mailto:foodkaseries@gmail.com?subject=Foodka%20Studio%20project%20enquiry">Discuss your project</a></div><div class="studio-contact-details"><h3>Foodka Studio</h3><a href="mailto:foodkaseries@gmail.com">foodkaseries@gmail.com</a><div><a href="tel:+916290615317">+91 62906 15317</a><span> / </span><a href="tel:+917003959082">+91 70039 59082</a></div><address>Office #8, 5th Floor,<br>Regal House,<br>D2/2, Block EP &amp; GP, Sector V,<br>Salt Lake City, Kolkata 700091,<br>West Bengal, India</address><a class="text-link" href="https://www.instagram.com/foodkastudio" target="_blank" rel="noopener">Find @foodkastudio on Instagram</a></div></section>`;

    function renderWork(filter) {
        document.querySelector('#studio-work-grid').innerHTML = studioWorkSamples.filter(w => filter === 'all' || w.category === filter).map(w => `<a class="studio-work-card" href="https://www.youtube.com/watch?v=${w.id}" target="_blank" rel="noopener"><div class="studio-work-image"><img src="https://i.ytimg.com/vi/${w.id}/hqdefault.jpg" alt="${w.title} — Foodka Studio ${w.format.toLowerCase()}" loading="lazy"><span class="play-badge" aria-hidden="true">▶</span></div><div class="studio-work-copy"><span class="kicker">${w.format}</span><h3>${w.title}</h3><p>${w.copy}</p><span class="text-link">Watch on YouTube</span></div></a>`).join('');
    }
    document.querySelectorAll('[data-work-filter]').forEach(b => b.onclick = () => {
        document.querySelectorAll('[data-work-filter]').forEach(x => {
            x.classList.toggle('active', x === b);
            x.setAttribute('aria-pressed', String(x === b))
        });
        renderWork(b.dataset.workFilter)
    });
    renderWork('all');
    const dialog = document.querySelector('#studio-photo-dialog');
    document.querySelectorAll('[data-photo]').forEach(b => b.onclick = () => {
        const i = Number(b.dataset.photo);
        document.querySelector('#studio-photo-large').src = `/assets/studio-portfolio/hospitality-${i+1}.jpg`;
        document.querySelector('#studio-photo-large').alt = studioPhotography[i][1];
        document.querySelector('#studio-photo-caption').textContent = studioPhotography[i][0];
        dialog.showModal()
    });
    document.querySelector('#close-studio-photo').onclick = () => dialog.close();
    dialog.onclick = e => {
        if (e.target === dialog) dialog.close()
    };
}
function renderFoodkaEvents() {
    const photos = [
        ['2794', 'A colourful welcome at Arts Acre'],
        ['2779', 'Good company, familiar faces'],
        ['2810', 'A taste of the picnic'],
        ['2829', 'Around the community table'],
        ['2831', 'Food, conversation and connection'],
        ['2888', 'Shared moments in the winter sun']
    ];
    main.innerHTML = `<section class="picnic-hero"><img src="/assets/picnic-2026/2779.jpg" alt="Guests gathering at the Foodka Picnic 2026"><div class="picnic-shade"></div><div class="picnic-hero-copy"><span class="kicker">FOODKA EVENTS · FOOD BRINGS US TOGETHER</span><h1>Good food.<br>Shared experiences.</h1><p>Food, culture and community, brought to life. From intimate gatherings to bigger celebrations, Foodka Events creates space for discovery, conversation and good company.</p><div class="actions">${btn('Explore our events','#event-world','light')}${btn('Partner with us','#event-partnerships','ghost')}</div></div></section>
 <section class="pad" id="event-world"><div class="section-top"><div><span class="kicker">MANY WAYS TO COME TOGETHER</span><h2>More than a gathering.<br>A shared Foodka experience.</h2></div><p>Our events bring people and brands together through a shared love of food and culture.</p></div>${details([['Community & celebrations','Gatherings built around good food, familiar faces and new connections — including our annual Foodka Picnic.'],['Tastings & food discoveries','Formats for exploring regional flavours, meeting the people behind the food and discovering something new together.'],['Conversations & collaborations','Space for creators, food entrepreneurs and brands to share ideas, exchange perspectives and build meaningful connections.']])}</section>
 <section class="pad event-updates"><div class="section-top"><div><span class="kicker">WHAT’S NEXT</span><h2>More experiences.<br>More stories to share.</h2></div><p>Future Foodka events will appear here as they are announced, with dates, venues and participation details for each event.</p></div><p>Have an event idea or a partnership in mind? Start a conversation with the Foodka team.</p>${btn('Talk events with us','#event-partnerships','outline')}</section>
 <section class="pad event-archive-heading"><span class="kicker">FROM OUR EVENT PORTFOLIO · PAST EVENT</span><h2>Foodka Picnic 2026.</h2><p>Our annual, invite-only picnic is one part of the Foodka Events story. Take a look back at the 2026 edition.</p>${btn('Read the picnic story','#picnic-recap','outline')}</section>
 <section class="event-facts" aria-label="Picnic 2026 details"><div><span>THE 2026 EDITION</span><strong>4 January 2026</strong></div><div><span>THE SETTING</span><strong>Arts Acre, Newtown, Kolkata</strong></div><div><span>THE GATHERING</span><strong>Invite-only community event</strong></div></section>
 <section class="pad event-story" id="picnic-recap"><div><span class="kicker">THE PICNIC YOU’D WAIT FOR</span><h2>A new year.<br>An old-school adda.</h2></div><div><p>On the first Sunday of every year, the Foodka Picnic makes room for something simple: unhurried food, warm conversations and time together.</p><p>For the 2026 edition, Arts Acre in Newtown became a meeting place for partners, creators, media, friends and well-wishers. Inspired by Bengal’s adda culture, the day traded formal networking for shared plates, music and spontaneous conversations.</p><p><strong>The picnic is an invite-only gathering.</strong> Invitations are managed by the Foodka team; public tickets are not offered here.</p></div></section>
 <section class="pad picnic-highlights"><div class="section-top"><div><span class="kicker">ONE DAY. SO MANY LITTLE MOMENTS.</span><h2>That’s the picnic spirit.</h2></div><p>A celebration of food, culture and the relationships that make the Foodka community.</p></div>${details([['Flavours of Bengal','A curated Bengali spread by Eastern Staple, from familiar winter favourites to a generous communal lunch.'],['Music & local talent','Live music, cultural performances and emerging creatives brought the day to life, with a professional MC guiding the gathering.'],['Games & shared moments','Group activities, easy laughter and conversations that carried on long after the first plate.']])}<div class="picnic-menu"><span class="kicker">A FEW FAVOURITES FROM THE 2026 MENU</span><p>Koraishutir kochuri · Cholar daal · Phuchka · Ghooghni · Seasonal bhajabhuji · Aam kasundi chingri · Gur roshogolla</p><small>Menu highlights from the Picnic 2026 report. Food experience by Eastern Staple.</small></div></section>
 <section class="pad"><div class="section-top"><div><span class="kicker">THE 2026 PHOTO DIARY</span><h2>Wish you could<br>bottle the feeling.</h2></div></div><div class="picnic-gallery">${photos.map(([id,caption])=>`<figure><img src="/assets/picnic-2026/${id}.jpg" alt="${caption} at Foodka Picnic 2026" loading="lazy"><figcaption>${caption}</figcaption></figure>`).join('')}</div></section>
 <section class="pad picnic-film"><div><span class="kicker">RELIVE THE DAY</span><h2>A picnic.<br>A Foodka story.</h2><p>Food, familiar faces and a day in good company. Watch the Picnic 2026 film on Foodka’s YouTube channel.</p>${btn('Watch the picnic film','https://www.youtube.com/watch?v=1juv1YDPN7A','light')}</div><a class="picnic-film-image" href="https://www.youtube.com/watch?v=1juv1YDPN7A" target="_blank" rel="noopener" aria-label="Watch the Foodka Picnic 2026 film on YouTube"><img src="/assets/picnic-2026/2831.jpg" alt="Guests sharing a meal at the picnic" loading="lazy"><span class="play-badge" aria-hidden="true">▶</span></a></section>
 <section class="pad event-partners"><span class="kicker">PART OF THE 2026 CELEBRATION</span><h2>Good company, all around.</h2><p>Food experience powered by <strong>Eastern Staple</strong>.</p><div class="event-partner-names"><span>Dough As You Like</span><span>IFB Fresh Catch</span><span>ARC Pharma & Clinic</span><span>TraderG</span></div><p class="feed-note">Partners featured in the Picnic 2026 report.</p><h3>Beyond the picnic grounds.</h3><p>The event report features coverage in Indulge Express, Telegraph India and The New Indian Express, alongside community posts and organic stories across Foodka’s channels.</p></section>
 <section class="pad connect" id="event-partnerships"><div><span class="kicker">BUILD A SHARED EXPERIENCE</span><h2>Bring something<br>to the table.</h2><p>For event partnerships, food collaborations or media enquiries, tell us what you have in mind. We’d love to explore how your brand can be part of the Foodka community.</p></div><div class="connect-side">${btn('Discuss an event partnership','mailto:foodkaseries@gmail.com?subject=Foodka%20Events%20partnership')}<p>Each event has its own format and participation arrangements. The Foodka Picnic remains invite-only.</p></div></section>
 `;
}

function renderGlobalApp() {
    main.innerHTML = `${pageHero({label:'The Foodka Global App · Concept',title:'Your appetite.<br>A whole new world.',text:'Imagine your favourite Foodka discoveries, all in one place. Stories to watch, ideas to learn from and a community to feel part of. This is our vision for the Foodka Global App.',graphic:'FOOD.<br>PEOPLE.<br>POSSIBILITIES.',theme:'yellow',actions:btn('Explore the app preview','/portals/app')+btn('See the vision','#app-vision','outline')})}
<section class="pad event-story" id="app-vision"><div><span class="kicker">THE FOODKA WORLD, CONNECTED</span><h2>From “what’s next?”<br>to “let’s try it.”</h2></div><div><p>A great food story makes you curious. A useful lesson helps you take the next step. A shared experience turns a name on a screen into a familiar face.</p><p>The Foodka Global App concept brings these journeys together, so you can move naturally between watching, learning and discovering more of the Foodka universe.</p><span class="sample-label">In development as a concept</span><p>This website offers an interactive preview. A downloadable mobile app and account service are not currently available here.</p></div></section>
<section class="pad app-discover"><div class="section-top"><div><span class="kicker">THREE WAYS TO FOLLOW YOUR CURIOSITY</span><h2>What are you<br>hungry for?</h2></div><p>Explore these Foodka experiences on the website today.</p></div><div class="app-worlds"><a href="/series"><span class="app-number">01 / WATCH</span><img src="/assets/kolkata-episode.jpg" alt="A Foodka food story" loading="lazy"><h3>A story worth<br>stopping for.</h3><p>Catch the latest Foodka uploads and revisit the episodes audiences return to.</p><span class="text-link">Explore Foodka Series</span></a><a href="/academy"><span class="app-number">02 / LEARN</span><img src="/assets/journey.jpg" alt="Indrajit Lahiri on a food journey" loading="lazy"><h3>Your next idea<br>starts here.</h3><p>Explore the cloud kitchen masterclass, course modules and the sample learning journey.</p><span class="text-link">Discover the Academy</span></a><a href="/events"><span class="app-number">03 / EXPERIENCE</span><img src="/assets/picnic-2026/2829.jpg" alt="Conversation around the picnic table" loading="lazy"><h3>More than<br>a screen.</h3><p>Explore Foodka’s world of gatherings, food experiences and conversations, including the annual Picnic.</p><span class="text-link">Step inside Foodka Events</span></a></div></section>
<section class="pad app-roadmap"><span class="kicker">A GLIMPSE OF WHAT COULD COME NEXT</span><h2>Made for the<br>curious food lover.</h2>${details([['Your own discovery shelf','A proposed place to save favourite stories and return to the ideas that caught your attention.'],['Learning that travels with you','A proposed connection to Academy courses and learning progress, wherever curiosity takes you.'],['A closer community','A proposed way to find official Foodka updates and discover experiences, with participation rules made clear.']])}<p class="notice">These are proposed features, not a launch announcement. Availability, platforms and release timing have not been confirmed.</p></section>
${connect}`;
}

function renderFoodkaSeries() {
    main.innerHTML = pageHero({
        label: 'Foodka Series · Original food journeys',
        title: 'Every plate.<br>A story worth telling.',
        text: 'From Kolkata’s street corners to flavours beyond borders, follow Indrajit Lahiri in search of the people, places and traditions that make food unforgettable.',
        image: 'hero.png',
        theme: 'yellow',
        actions: btn('Watch the latest', '#latest-episodes') + btn('Audience favourites', '#popular-episodes', 'outline')
    }) + `<section class="pad series-intro"><span class="kicker">ROOTED IN BENGAL. ALWAYS CURIOUS.</span><h2>A familiar voice.<br>A fresh discovery.</h2><p>Rediscover a neighbourhood favourite. Follow a regional food trail. Meet someone keeping a culinary tradition alive. Foodka Series brings these stories to the screen, one plate and one conversation at a time.</p><div class="service-pills"><span>Street food</span><span>Bengali food traditions</span><span>Regional journeys</span><span>People & culture</span></div></section><section class="pad" id="latest-episodes"><div class="section-top"><div><span class="kicker">FRESH FROM THE OFFICIAL CHANNEL</span><h2>The latest discoveries.</h2></div><button class="btn outline" id="series-refresh">Refresh videos</button></div><p>The newest public uploads, including episodes and Shorts, from Foodka Series.</p><div class="journal-grid" id="series-latest"></div><p class="feed-note" id="series-latest-status" role="status">Checking YouTube’s public feed…</p></section><section class="pad series-popular" id="popular-episodes"><div class="section-top"><div><span class="kicker">THE STORIES YOU KEEP COMING BACK TO</span><h2>Most watched.<br>Much loved.</h2></div><a class="text-link" href="https://www.youtube.com/@FoodkaSeries/videos" target="_blank" rel="noopener">Explore the channel</a></div><p>Leading episodes in the channel’s public Popular videos list. Views are rounded as displayed by YouTube.</p><div class="journal-grid" id="series-popular"></div><p class="feed-note" id="series-popular-status" role="status">Checking the public Popular videos list…</p></section><section class="pad connect"><div><span class="kicker">THERE’S ALWAYS ANOTHER STORY</span><h2>Come hungry.<br>Stay curious.</h2><p>Subscribe to Foodka Series and follow the next journey on YouTube.</p></div>${btn('Visit Foodka on YouTube','https://www.youtube.com/@FoodkaSeries')}</section>`;
    const esc = s => String(s ? ? '').replace(/[&<>"']/g, c => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    }[c]));

    function draw(id, data) {
        document.querySelector('#series-' + id).innerHTML = data.items.map((v, i) => `<a class="journal-card" href="${esc(v.url)}" target="_blank" rel="noopener"><div class="journal-image"><img src="${esc(v.image)}" alt="" loading="lazy"><span class="series-video-label">${id==='popular'?'#'+(i+1)+' · '+esc(v.views):'Watch on YouTube'}</span></div><div class="journal-card-copy"><h3>${esc(v.title)}</h3>${v.publishedAt?`<time datetime="${esc(v.publishedAt)}">${new Date(v.publishedAt).toLocaleDateString('en-IN',{dateStyle:'medium',timeZone:'Asia/Kolkata'})}</time>`:''}<span class="text-link">Watch on YouTube</span></div></a>`).join('');
        document.querySelector('#series-' + id + '-status').textContent = (data.status === 'public' ? 'Public source checked' : 'Dated public snapshot') + ' · ' + new Date(data.checkedAt).toLocaleString('en-IN', {
            dateStyle: 'medium',
            timeStyle: 'short',
            timeZone: 'Asia/Kolkata'
        }) + ' IST · Automatic checks every 5 minutes; public sources may be delayed or unavailable.';
    }
    async function get(url) {
        const r = await fetch(url, {
            cache: 'no-store',
            signal: AbortSignal.timeout(13000)
        });
        if (!r.ok) throw Error('Unavailable');
        return r.json()
    }
    async function refresh() {
        const b = document.querySelector('#series-refresh');
        b.disabled = true;
        b.textContent = 'Checking YouTube…';
        await Promise.allSettled([get('/feeds/videos.json').then(d => draw('latest', d)), get('/feeds/popular.json').then(d => draw('popular', d))]);
        b.disabled = false;
        b.textContent = 'Refresh videos';
    }
    Promise.allSettled([get('/snapshot.json').then(s => draw('latest', {
        items: s.videos,
        status: 'snapshot',
        checkedAt: s.checkedAt
    })), get('/series-snapshot.json').then(d => draw('popular', d))]).then(refresh);
    document.querySelector('#series-refresh').onclick = refresh;
    setInterval(() => {
        if (!document.hidden) refresh()
    }, 300000);
}
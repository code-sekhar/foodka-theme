const main = document.querySelector('main');
const path = location.pathname.replace(/\/$/, '') || '/';
const btn = (label, url, kind = '') => `<a class="btn ${kind}" href="${url}">${label}</a>`;
const eyebrow = t => `<div class="eyebrow">${t}</div>`;
const connect = `<section class="pad connect" id="connect"><div>${eyebrow('Good things start with a conversation')}<h2>Let’s make<br>something matter.</h2><p>Have a story, a brand or a big idea? Find your place in the Foodka universe.</p></div><div class="connect-side"><a href="mailto:foodkaseries@gmail.com">foodkaseries@gmail.com</a><a href="tel:+916290615317">+91 62906 15317</a>${contactFormMarkup()}</div></section>`;
const worlds = [{
    name: 'Foodka Series',
    cat: 'Originals & storytelling',
    copy: 'People, places and the stories behind what we eat.',
    url: '/series',
    image: 'journey.jpg',
    style: 'dark big'
}, {
    name: 'Foodka Studio',
    cat: 'Film & production',
    copy: 'Cinematic craft for food, hospitality and lifestyle brands.',
    url: '/studio',
    image: 'studio.png',
    style: 'dark big'
}, {
    name: 'Foodka Academy',
    cat: 'Learn & build',
    copy: 'Turn your food ambition into a business.',
    url: '/academy',
    style: 'yellow',
    motif: 'Aa'
}, {
    name: 'Foodka Events',
    cat: 'Meet & experience',
    copy: 'Gatherings, food experiences and conversations that bring people together.',
    url: '/events',
    style: 'pale',
    motif: '✳'
}, {
    name: 'The Global App',
    cat: 'Discover & connect',
    copy: 'A proposed home for your next Foodka discovery.',
    url: '/app',
    style: 'orange',
    motif: 'F'
}];

function home() {
    main.innerHTML = `
<section class="cover-hero">
  <img class="cover-photo" src="/assets/studio.png" alt="Indrajit Lahiri on a Foodka journey">
  <div class="cover-shade"></div>
  <div class="cover-copy"><span class="kicker">FOOD. CULTURE. HUMAN CONNECTION.</span><h1>Good food.<br>Great stories.<br><span>A world to discover.</span></h1><p>From the streets of Bengal to stories beyond borders. Come hungry. Leave with a little more of the world.</p><div class="actions">${btn('Meet Foodka','#foodka-introduction','light')}${btn('Explore Foodka','#discover','ghost')}</div></div>
  <span class="cover-credit">INDRAJIT LAHIRI <span>Food storyteller. Always curious.</span></span>
</section>
<section class="pad foodka-introduction" id="foodka-introduction" aria-labelledby="foodka-introduction-title"><div class="intro-section-heading"><div><span class="kicker">THE FOODKA INTRODUCTION</span><h2 id="foodka-introduction-title">Meet Foodka.<br>One story at a time.</h2></div><div><p>Food, people and the stories that bring them together. Get to know Foodka with Indrajit Lahiri, starting with a taste of Kolkata.</p><a class="text-link" href="/series">Explore Foodka Series</a></div></div><div class="intro-film-frame"><iframe id="foodka-intro-player" src="https://www.youtube.com/embed/J0TpIrmHi-0?autoplay=1&amp;mute=0&amp;playsinline=1&amp;controls=1&amp;rel=0&amp;enablejsapi=1&amp;origin=${encodeURIComponent(location.origin)}" title="Foodka introduction — A taste of Kolkata with Indrajit Lahiri" allow="autoplay; encrypted-media; picture-in-picture; fullscreen" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe></div><div class="intro-film-actions"><button class="btn" type="button" id="foodka-intro-play">Play introduction with sound</button><a class="btn outline" href="https://www.youtube.com/watch?v=J0TpIrmHi-0" target="_blank" rel="noopener noreferrer">Watch on YouTube</a><p id="foodka-intro-status" role="status" aria-live="polite"></p></div></section>
<section class="audience-bar" aria-label="Foodka community"><div><span>A shared love of food.<br><strong>A growing world of Foodka.</strong></span></div><div><strong data-count="youtube">—</strong><span>YouTube subscribers</span></div><div><strong data-count="instagram">—</strong><span>Instagram followers</span></div><div><strong data-count="facebook">—</strong><span>Facebook followers</span></div></section>
<p class="count-note" id="community-summary">Checking public channel figures…</p>
<section class="pad discover-section" id="discover"><div class="section-top"><div><span class="kicker">FIND YOUR NEXT DISCOVERY</span><h2>Follow your appetite.</h2></div><p>Something to watch. Something to learn.<br>Something to create together.</p></div>
<div class="discovery-tabs" role="group" aria-label="Explore by interest">${['All discoveries','Stories & culture','Learn & grow','For brands'].map((t,i)=>`<button data-discover="${i}" class="${i===0?'active':''}" aria-pressed="${i===0}">${t}</button>`).join('')}</div>
<div class="editorial-grid" id="discovery-results" aria-live="polite"></div>
</section>
<section class="creator-section" id="story"><div class="creator-portrait"><img src="/assets/hero.png" alt="Indrajit Lahiri, the voice of Foodka" loading="lazy"><span class="portrait-note">Food is just<br>the beginning.</span></div><div class="creator-copy"><span class="kicker">THE PEOPLE BEHIND THE PLATE</span><h2>A familiar voice.<br>An endless curiosity.</h2><p>Foodka started in 2017 with a simple belief: food brings people together.</p><p>Conceived by Mir, voiced by Indrajit Lahiri and backed by Hungrybaaj Media, our journey began in Bengali food storytelling. Today, that curiosity reaches into films, learning and industry expertise.</p><p>A published author, public speaker and entrepreneur, Indrajit also writes about food and travel on Moha Mushkil.</p><div class="creator-links"><a class="text-link" href="https://www.indrajitlahiri.in" target="_blank" rel="noopener">Meet Indrajit</a><a class="text-link" href="https://moha-mushkil.com" target="_blank" rel="noopener">Read Moha Mushkil</a></div><div class="creator-sign">Indrajit Lahiri<span>THE VOICE BEHIND FOODKA</span></div><a class="text-link" href="https://foodkaseries.com" target="_blank" rel="noopener">Discover our story</a></div></section>
<section class="pad studio-feature"><div class="studio-intro"><span class="kicker">FOODKA STUDIO · FOR BRANDS</span><h2>Make your brand<br><span>part of the story.</span></h2><p>Films that make people feel something. Built on Foodka’s understanding of food, hospitality and the people who love them.</p><div class="service-pills"><span>Brand films</span><span>Digital films & reels</span><span>Hospitality</span><span>Food cinematics</span></div><div class="actions">${btn('Explore the Studio','/studio','light')}${btn('Let’s collaborate','mailto:foodkaseries@gmail.com','ghost')}</div></div><div class="studio-image"><img src="/assets/journey.jpg" alt="Indrajit Lahiri researching and documenting a food story" loading="lazy"><span>Curiosity meets craft.</span></div></section>
<section class="pad brand-collaborations" id="brand-collaborations"><div class="brand-collab-heading"><div><span class="kicker">BRANDS THAT HAVE SHARED OUR JOURNEY</span><h2>Good stories.<br>Great collaborations.</h2><p>From hospitality and food to lifestyle and beyond, we bring brands into stories people connect with.</p><a class="text-link" href="/studio#work">Explore our Studio work</a></div><div class="brand-collab-count"><strong>50<span>+</span></strong><span>BRAND COLLABORATIONS</span><p>Many brands.<br>One appetite for a good story.</p></div></div><div class="brand-logo-wall" aria-label="Selected brand collaborations">${brandLogoCards([['hyatt','Hyatt'],['itc','ITC Royal Bengal'],['park','The Park Hotels'],['tea','Tea Board'],['mayfair','Mayfair'],['jayshree','Jay Shree Tea'],...studioBrandLogos])}</div><div class="brand-collab-bottom"><p>A selection of collaborations across the Foodka journey.</p>${btn('Make your brand part of the story','/studio#studio-contact','outline')}</div></section>
<section class="pad academy-feature"><div class="academy-art"><span class="kicker">FOODKA ACADEMY</span><div class="academy-stack"><span>YOUR IDEA.</span><span>YOUR KITCHEN.</span><span>YOUR NEXT CHAPTER.</span></div><div class="academy-mini">FOOD KNOWLEDGE.<br>REAL-WORLD AMBITION.</div></div><div class="academy-copy"><span class="kicker">TURN CURIOSITY INTO CAPABILITY</span><h2>A food business<br>starts with an idea.<br><span>Yours.</span></h2><p>Explore food-business learning grounded in Foodka’s experience. Start with cloud kitchen resources, or try the sample learning journey.</p><div class="actions">${btn('Explore the Academy','/academy')}${btn('Try a sample lesson','/portals/academy','outline')}</div></div></section>
${mediaHomeSection()}
<section class="pad journal-section" id="journal"><div class="section-top"><div><span class="kicker">FROM INDRAJIT’S JOURNAL · MOHA MUSHKIL</span><h2>More places. More stories.</h2></div><a class="text-link" href="https://moha-mushkil.com" target="_blank" rel="noopener">Read the journal</a></div><div class="journal-grid" id="journal-items"><p>Loading the journal…</p></div><p class="feed-note" id="journal-freshness"></p></section>
<section class="pad social-section" id="community"><div class="section-top"><div><span class="kicker">THE CONVERSATION CONTINUES</span><h2>Find Foodka, everywhere.</h2></div><button class="btn outline" id="refresh-feeds">Refresh public updates</button></div><p class="social-intro">Stories, reels and conversations from our official channels. Figures are shown as reported by each platform and may be rounded.</p><div class="social-grid" id="social-channels"></div><p class="feed-note" id="refresh-status" role="status">Automatic checks use public pages and feeds. Results may be cached for up to five minutes. Journal updates are cached for up to 30 minutes.</p><div class="section-top videos-heading"><div><span class="kicker">FOODKA SERIES · YOUTUBE</span><h2>Fresh from the channel.</h2></div><a class="text-link" href="https://www.youtube.com/@FoodkaSeries/videos" target="_blank" rel="noopener">All YouTube uploads</a></div><div class="journal-grid" id="video-items"></div><p class="feed-note" id="video-freshness"></p><div class="public-posts"><h3>Across our social channels</h3><div id="social-posts"></div></div></section>
<section class="pad more-section" id="universe"><div class="section-top"><div><span class="kicker">THERE’S MORE TO FOODKA</span><h2>Keep exploring.</h2></div><a class="text-link" href="/ecosystem">See the full Foodka universe</a></div><div class="more-grid"><a class="more-card" href="/events"><span class="demo-tag">Foodka Events</span><h3>A seat at<br>the table.</h3><p>Food, culture and community.<br>Explore gatherings, experiences and the Picnic 2026 story.</p><span class="text-link">Discover Events</span></a><a class="more-card" href="/app"><span class="demo-tag">App concept</span><h3>A world of food.<br>In your pocket.</h3><p>A connected home for stories,<br>learning and experiences.</p><span class="text-link">Meet the Global App</span></a><a class="more-card archive-card" href="/media"><img src="/assets/archive-10.png" alt="Foodka press coverage archive" loading="lazy"><div><span class="kicker">IN THE SPOTLIGHT</span><h3>Beyond the screen.</h3><span class="text-link">Explore the media archive</span></div></a></div></section>
${connect}`;
    const discoveries = [{
        category: 1,
        tag: 'FOODKA SERIES',
        title: 'Kolkata, one bite at a time.',
        copy: 'Watch the street-food journey featured on Foodka.',
        image: 'kolkata-episode.jpg',
        url: 'https://www.youtube.com/watch?v=J0TpIrmHi-0',
        cta: 'Watch the episode',
        lead: true
    }, {
        category: 2,
        tag: 'FOODKA ACADEMY',
        title: 'A big idea for your small kitchen.',
        copy: 'Explore resources for your food-business journey.',
        image: 'journey.jpg',
        url: '/academy',
        cta: 'Start exploring'
    }, {
        category: 3,
        tag: 'FOODKA STUDIO',
        title: 'Stories with your brand at the heart.',
        copy: 'Discover Foodka’s film and production division.',
        image: 'studio.png',
        url: '/studio',
        cta: 'Meet the Studio'
    }, {
        category: 1,
        tag: 'FOODKA EVENTS',
        title: 'A winter table, a year of memories.',
        copy: 'Revisit Foodka Picnic 2026: an invite-only gathering of food, familiar faces and shared stories.',
        image: 'picnic-2026/2779.jpg',
        alt: 'Foodka Picnic 2026 gathering',
        url: '/events#picnic-recap',
        cta: 'Explore Foodka Events'
    }, {
        category: 2,
        tag: 'CLOUD KITCHEN MASTERCLASS',
        title: 'From your first menu to a business plan.',
        copy: 'Discover twelve modules on menus, costing, delivery operations and building a cloud kitchen.',
        image: 'fka-001-sample-certificate.jpg',
        alt: 'Foodka Academy sample course certificate',
        url: '/academy/cloud-kitchen-masterclass',
        cta: 'See the curriculum'
    }, {
        category: 3,
        tag: 'STUDIO PORTFOLIO',
        title: 'A closer look at the craft.',
        copy: 'Explore hospitality films, food reels and photography created for brands.',
        image: 'studio-portfolio/hospitality-1.jpg',
        alt: 'Foodka Studio hospitality photography',
        url: '/studio#work',
        cta: 'View selected work'
    }, {
        category: 1,
        tag: 'PRESS & MEDIA',
        title: 'The stories behind the storyteller.',
        copy: 'Find features, interviews and published work involving Foodka and Indrajit Lahiri.',
        image: 'archive-10.png',
        alt: 'A published feature in the Foodka media archive',
        url: '/media',
        cta: 'Browse the media archive'
    }, {
        category: 2,
        tag: 'FOODKA ACADEMY',
        title: 'Try a lesson. Take the next step.',
        copy: 'Preview the Cloud Kitchen Masterclass learning space, practical exercises and reference resources.',
        image: 'journey.jpg',
        alt: 'Indrajit Lahiri on a Foodka journey',
        url: '/portals/academy',
        cta: 'Preview the learning experience'
    }, {
        category: 3,
        tag: 'WORK WITH FOODKA',
        title: 'Make room for your next idea.',
        copy: 'Bring a campaign, a production brief or a partnership idea to the Foodka team.',
        image: 'story.png',
        alt: 'Foodka storytelling and collaboration',
        url: '/#connect',
        cta: 'Start a conversation'
    }];

    function renderDiscoveries(filter) {
        const cards = discoveries.filter(c => filter === 0 || c.category === filter);
        document.querySelector('#discovery-results').innerHTML = cards.map(c => `<a class="editorial-card ${c.lead?'lead':''}" href="${c.url}" ${c.url.startsWith('http')?'target="_blank" rel="noopener"':''}><div class="editorial-image"><img src="/assets/${c.image}" alt="${c.alt||(c.tag==='FOODKA SERIES'?'Kolkata street food episode with Indrajit Lahiri':'Indrajit Lahiri on the Foodka journey')}" loading="lazy">${c.lead?'<span class="play-badge" aria-hidden="true">▶</span>':''}</div><div class="editorial-copy"><span class="kicker">${c.tag}</span><h3>${c.title}</h3><p>${c.copy}</p><span class="text-link">${c.cta}</span></div></a>`).join('');
        document.querySelector('#discovery-results').classList.toggle('filtered', filter !== 0)
    }
    document.querySelectorAll('[data-discover]').forEach(b => b.onclick = () => {
        document.querySelectorAll('[data-discover]').forEach(x => {
            x.classList.toggle('active', x === b);
            x.setAttribute('aria-pressed', String(x === b))
        });
        renderDiscoveries(Number(b.dataset.discover))
    });
    renderDiscoveries(0);
}

function pageHero({
    label,
    title,
    text,
    image,
    graphic,
    media,
    actions = '',
    theme = '',
    demo = false
}) {
    return `<section class="page-hero ${theme}"><div>${demo?'<span class="demo-tag">Proposed experience · Prototype</span>':''}${eyebrow(label)}<h1>${title}</h1><p>${text}</p><div class="actions">${actions}</div></div>${media?media:image?`<img src="/assets/${image}" alt="Foodka’s Indrajit Lahiri">`:`<div class="graphic" aria-hidden="true">${graphic}</div>`}</section>`;
}

function details(items) {
    return `<div class="details-grid">${items.map(i=>`<article class="detail"><h3>${i[0]}</h3><p>${i[1]}</p></article>`).join('')}</div>`;
}
const testimonialSamples = {
    studio: [{
            quote: 'They understood the feeling we wanted to create, and turned it into a film that felt unmistakably like our brand.',
            name: 'Sample hospitality client',
            role: 'Brand film project',
            mark: 'H'
        },
        {
            quote: 'From the first conversation to the final edit, the process felt thoughtful, collaborative and focused on the story.',
            name: 'Sample brand marketing team',
            role: 'Digital content project',
            mark: 'B'
        },
        {
            quote: 'The attention to texture, atmosphere and detail brought our food to life on screen.',
            name: 'Sample food & beverage client',
            role: 'Food cinematography project',
            mark: 'F'
        }
    ],
    academy: [{
            quote: 'The lessons helped me turn a broad food-business idea into a clear first menu and a practical plan.',
            name: 'Sample aspiring entrepreneur',
            role: 'Cloud kitchen foundations',
            mark: 'A'
        },
        {
            quote: 'Breaking the journey into small steps made the idea of starting my own kitchen feel much more approachable.',
            name: 'Sample home chef',
            role: 'Food-business learning',
            mark: 'H'
        },
        {
            quote: 'I liked being able to revisit the ideas and think through how they could apply to my own food concept.',
            name: 'Sample independent learner',
            role: 'Self-paced learning',
            mark: 'L'
        }
    ]
};

function testimonials(kind) {
    const studio = kind === 'studio';
    return `<section class="pad testimonials-section ${studio?'testimonials-studio':'testimonials-academy'}" id="testimonials" aria-labelledby="testimonials-heading"><div class="section-top"><div><span class="kicker">${studio?'FOODKA STUDIO · CLIENT PERSPECTIVES':'FOODKA ACADEMY · LEARNER PERSPECTIVES'}</span><h2 id="testimonials-heading">${studio?'Good stories start<br>with good partnerships.':'A little learning.<br>A new perspective.'}</h2></div><div class="testimonial-disclosure"><span class="sample-label">Sample testimonials</span><p>Illustrative quotes for this website prototype. These are not verified ${studio?'client':'learner'} reviews.</p></div></div><div class="testimonial-grid">${testimonialSamples[kind].map(t=>`<figure class="testimonial-card"><span class="testimonial-quote-mark" aria-hidden="true">“</span><figcaption class="sample-label">Illustrative example</figcaption><blockquote><p>${t.quote}</p></blockquote><div class="testimonial-person"><span class="testimonial-avatar" aria-hidden="true">${t.mark}</span><div><strong>${t.name}</strong><span>${t.role}</span></div></div></figure>`).join('')}</div></section>`;
}

function studio() {
    renderStudioPortfolio();
}

function academy() {
    main.innerHTML = pageHero({
        label: 'Foodka Academy',
        title: 'Your next chapter<br>starts here.',
        text: 'Practical food-business learning, informed by Foodka’s experience on the ground. Explore resources for starting a cloud kitchen.',
        image: 'journey.jpg',
        theme: 'yellow',
        actions: btn('Explore learning demo', '/portals/academy') + btn('Visit current Academy', 'https://foodkaseries.com/academy/ck-l1', 'outline')
    }) + `${courseCard()}<section class="pad">${eyebrow('From curiosity to capability')}<h2>Build what you<br>believe in.</h2>${details([['Cloud kitchen foundations','Explore your food concept, audience and first menu.'],['Business thinking','Consider costs, positioning and customer discovery.'],['Learn at your pace','Preview a sample learning journey in the Academy LMS demo.']])}<p class="notice">The learning portal in this prototype uses illustrative lessons. For current resources and offers, visit the existing Foodka Academy.</p>${btn('Open Academy LMS demo','/portals/academy')}</section>${testimonials('academy')}${connect}`;
}

function series() {
    renderFoodkaSeries();
}

function events() {
    renderFoodkaEvents();
}

function app() {
    renderGlobalApp();
}
const modules = [{
    title: 'Find your food concept',
    text: 'Every food business starts with a clear idea.',
    points: ['Choose a dish or cuisine you understand well.', 'Describe the people you want to serve.', 'Write down what makes your idea distinctive.']
}, {
    title: 'Shape your first menu',
    text: 'A focused menu makes your concept easier to explain.',
    points: ['List three dishes that fit your concept.', 'Think about ingredients shared across dishes.', 'Consider how your food travels and is packaged.']
}, {
    title: 'Think through your costs',
    text: 'Know what goes into each order before deciding on a price.',
    points: ['List ingredients, packaging and delivery costs.', 'Include a share of operating costs.', 'Compare potential prices with your intended market.']
}, {
    title: 'Plan your first conversations',
    text: 'Early feedback can help you improve your idea.',
    points: ['Explain your idea to potential customers.', 'Ask what would make them try your food.', 'Record feedback and decide what to refine.']
}];

function academyPortal() {
    main.innerHTML = `<div class="portal-shell"><span class="demo-tag">Academy LMS · Demo</span>${eyebrow('academy.foodka.global · Proposed address')}<h1>Your learning space.</h1><p>Sample course: Cloud kitchen foundations</p><p class="notice">Illustrative lessons for this prototype. Progress stays in this browser. This is not a purchased course or an account.</p><div class="portal-toolbar"><strong id="progress-label"></strong><button class="btn outline" id="reset">Reset progress</button></div><div class="progress-track"><span id="progress"></span></div><div class="lessons"><div class="lesson-list"></div><article class="lesson-content" aria-live="polite"></article></div></div>`;
    let done = [];
    try {
        done = JSON.parse(localStorage.getItem('foodka-lessons') || '[]').filter(x => Number.isInteger(x) && x >= 0 && x < 4)
    } catch {}
    let selected = 0;

    function render() {
        document.querySelector('#progress-label').textContent = `${done.length} of 4 lessons complete`;
        document.querySelector('#progress').style.width = `${done.length/4*100}%`;
        document.querySelector('.lesson-list').innerHTML = modules.map((m, i) => `<button class="${selected===i?'active':''}" data-lesson="${i}">${done.includes(i)?'✓ ':''}${m.title}</button>`).join('');
        const m = modules[selected];
        document.querySelector('.lesson-content').innerHTML = `${eyebrow(`Sample lesson ${selected+1}`)}<h2>${m.title}</h2><p>${m.text}</p><ul>${m.points.map(p=>`<li>${p}</li>`).join('')}</ul><button class="btn" id="complete">${done.includes(selected)?'Continue to next lesson':'Mark complete'}</button>${done.length===4?'<p class="feedback">You’ve completed this sample learning journey.</p>':''}`;
        document.querySelectorAll('[data-lesson]').forEach(b => b.onclick = () => {
            selected = Number(b.dataset.lesson);
            render()
        });
        document.querySelector('#complete').onclick = () => {
            if (!done.includes(selected)) done.push(selected);
            try {
                localStorage.setItem('foodka-lessons', JSON.stringify(done))
            } catch {}
            selected = Math.min(selected + 1, 3);
            render()
        };
    }
    document.querySelector('#reset').onclick = () => {
        done = [];
        selected = 0;
        try {
            localStorage.removeItem('foodka-lessons')
        } catch {}
        render()
    };
    render();
}
const eventData = [{
    title: 'The Foodka community table',
    type: 'Community',
    text: 'An illustrative gathering around food and shared stories.'
}, {
    title: 'Regional flavours tasting',
    type: 'Tastings',
    text: 'An illustrative guided discovery of a regional menu.'
}, {
    title: 'Food founders conversation',
    type: 'Industry',
    text: 'An illustrative discussion for food entrepreneurs.'
}];

function eventsPortal() {
    main.innerHTML = `<div class="portal-shell"><span class="demo-tag">Events portal · Demo</span>${eyebrow('events.foodka.global · Proposed address')}<h1>Make room for<br>good company.</h1><p class="notice">Sample event listings only. Dates and prices are not set. Reservations here are simulations and no payment is collected.</p><div class="filters" aria-label="Filter event concepts">${['All','Community','Tastings','Industry'].map((f,i)=>`<button data-filter="${f}" class="${i===0?'active':''}" aria-pressed="${i===0}">${f}</button>`).join('')}</div><div id="events-list"></div><div id="booking"></div></div>`;
    const render = filter => {
        document.querySelector('#events-list').innerHTML = eventData.filter(e => filter === 'All' || e.type === filter).map(e => `<article class="event"><div class="event-mark" aria-hidden="true">FOOD<br>KA</div><div><small>${e.type} · Sample event</small><h3>${e.title}</h3><p>${e.text}</p><p>Date & venue to be announced</p></div><button class="btn outline" data-book="${eventData.indexOf(e)}">Preview reservation</button></article>`).join('');
        document.querySelectorAll('[data-book]').forEach(b => b.onclick = () => booking(eventData[Number(b.dataset.book)]))
    };

    function booking(e) {
        const target = document.querySelector('#booking');
        target.innerHTML = `<h2 style="font-size:44px">${e.title}</h2><form class="form" id="reservation"><p>Try the reservation flow with sample details. Nothing is sent or saved.</p><label>Name<input name="name" required autocomplete="off" placeholder="Sample name"></label><label>Email<input name="email" type="email" required autocomplete="off" placeholder="you@example.com"></label><label>Guests<select name="guests"><option>1</option><option>2</option><option>3</option><option>4</option></select></label><button class="btn">Simulate reservation</button><button type="button" class="btn outline" id="cancel">Cancel</button></form><p class="feedback" role="status" id="reservation-result"></p>`;
        target.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
        document.querySelector('#cancel').onclick = () => target.innerHTML = '';
        document.querySelector('#reservation').onsubmit = ev => {
            ev.preventDefault();
            document.querySelector('#reservation-result').textContent = 'Demo reservation complete. No booking was made, no ticket was issued and your details were not saved.';
            document.querySelector('#reservation').reset()
        }
    }
    document.querySelectorAll('[data-filter]').forEach(b => b.onclick = () => {
        document.querySelectorAll('[data-filter]').forEach(x => {
            x.classList.toggle('active', x === b);
            x.setAttribute('aria-pressed', String(x === b))
        });
        document.querySelector('#booking').innerHTML = '';
        render(b.dataset.filter)
    });
    render('All');
}

function appPortal() {
    main.innerHTML = `<div class="portal-shell"><span class="demo-tag">App portal · Demo</span>${eyebrow('app.foodka.global · Proposed address')}<h1>A little discovery.<br>A lot of Foodka.</h1><p>Choose what you’re hungry for. Preview the connected Foodka experience.</p><div class="filters" aria-label="Discover Foodka"><button class="active" aria-pressed="true" data-app="Watch">Watch</button><button aria-pressed="false" data-app="Learn">Learn</button><button aria-pressed="false" data-app="Experience">Experience</button></div><div id="app-feed"></div><p class="notice">This is an app landing and discovery prototype. Account sign-in and app downloads are not available.</p></div>`;

    function feed(type) {
        const data = {
            Watch: ['Foodka stories', 'People and places, one plate at a time.', 'Browse original stories', '/series', 'studio.png'],
            Learn: ['Foodka Academy', 'Take the first step toward your food-business idea.', 'Try a sample lesson', '/portals/academy', 'journey.jpg'],
            Experience: ['Foodka Events', 'Discover Foodka gatherings, food experiences and the annual Picnic.', 'Explore Foodka Events', '/events', 'story.png']
        }[type];
        document.querySelector('#app-feed').innerHTML = pageHero({
            label: type,
            title: data[0],
            text: data[1],
            image: data[4],
            actions: btn(data[2], data[3])
        }).replace('<h1>', '<h2>').replace('</h1>', '</h2>')
    }
    document.querySelectorAll('[data-app]').forEach(b => b.onclick = () => {
        document.querySelectorAll('[data-app]').forEach(x => {
            x.classList.toggle('active', x === b);
            x.setAttribute('aria-pressed', String(x === b))
        });
        feed(b.dataset.app)
    });
    feed('Watch');
}

function ecosystem() {
    const entries = [
        ['Foodka Global', 'www.foodka.global', 'Corporate brand and portfolio', '/'],
        ['Studio', 'www.foodka.global/studio', 'Commercial production services', '/studio'],
        ['Academy', 'www.foodka.global/academy', 'Education offerings', '/academy'],
        ['Academy LMS', 'academy.foodka.global', 'Learning and course delivery', '/portals/academy'],
        ['Events', 'www.foodka.global/events', 'Event portfolio', '/events'],
        ['Events portal', 'events.foodka.global', 'Registrations and ticketing', '/portals/events'],
        ['Foodka Series', 'www.foodka.global/series', 'Original content portfolio', '/series'],
        ['Global App', 'www.foodka.global/app', 'App information', '/app'],
        ['App portal', 'app.foodka.global', 'App landing and user access', '/portals/app']
    ];
    main.innerHTML = `<div class="portal-shell">${eyebrow('One brand. Connected experiences.')}<h1>The Foodka ecosystem.</h1><p>Explore the architecture from the supplied brief. These are proposed addresses; each link opens its corresponding prototype experience here.</p><table class="platforms"><thead><tr><th>Platform</th><th>Proposed address</th><th>Explore</th></tr></thead><tbody>${entries.map(e=>`<tr><td>${e[0]}<small>${e[2]}</small></td><td>${e[1]}</td><td><a class="text-link" href="${e[3]}">Open</a></td></tr>`).join('')}</tbody></table></div>`;
}
const routes = {
    '/': home,
    '/team-inbox': renderTeamInbox,
    '/academy/verify-certificate': renderCertificateVerification,
    '/careers': renderCareers,
    '/search': renderSearchPage,
    '/studio': studio,
    '/academy': academy,
    '/series': series,
    '/events': events,
    '/media': renderFoodkaMedia,
    '/app': app,
    '/portals/academy': cloudKitchenPortal,
    '/academy/cloud-kitchen-masterclass': cloudKitchenCourse,
    '/portals/events': eventsPortal,
    '/portals/app': appPortal,
    '/ecosystem': ecosystem
};
const renderedPage = (routes[path] || home)();
Promise.resolve(renderedPage).then(() => {
    appendPageContext();
    bindSubmissionForms();
    bindStudioVideo();
    bindHomeIntroduction();
});
document.querySelectorAll('nav a').forEach(a => {
    if (a.getAttribute('href') === path) a.setAttribute('aria-current', 'page')
});
document.querySelector('.menu').onclick = () => {
    const open = document.querySelector('nav').classList.toggle('open');
    document.querySelector('.menu').setAttribute('aria-expanded', String(open))
};
document.querySelectorAll('nav a').forEach(a => a.addEventListener('click', () => {
    document.querySelector('nav').classList.remove('open');
    document.querySelector('.menu').setAttribute('aria-expanded', 'false')
}));
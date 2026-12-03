const foodkaMediaItems = [{
    "publisher": "Times of India",
    "title": "Kolkata’s food culture",
    "category": "Culture",
    "url": "https://timesofindia.indiatimes.com/articleshow/129098060.cms?",
    "logo": "/assets/media/times-of-india.jpg"
}, {
    "publisher": "Campaign India",
    "title": "Food creators and visual storytelling",
    "category": "Opinion",
    "url": "https://www.campaignindia.in/article/indias-food-creators-are-quietly-redefining-how-we-eat-with-our-eyes/506622",
    "logo": "/assets/media/campaign.jpg"
}, {
    "publisher": "Free Press Journal",
    "title": "Algorithms and food criticism",
    "category": "Opinion",
    "url": "https://www.freepressjournal.in/amp/brandsutra/does-the-algorithm-deserve-to-be-indias-food-critic",
    "logo": "/assets/media/free-press-journal.jpg"
}, {
    "publisher": "Local Samosa",
    "title": "An Anglo-Indian Christmas",
    "category": "Culture",
    "url": "https://www.localsamosa.com/people-culture/anglo-indian-christmas-10943044",
    "logo": "/assets/media/local-samosa.jpg"
}, {
    "publisher": "BestForHim",
    "title": "The anthropology of taste",
    "category": "Opinion",
    "url": "https://bestforhim.com/the-anthropology-of-taste/",
    "logo": "/assets/media/best-for-him.jpg"
}, {
    "publisher": "The Daily Star",
    "title": "Tales of two foodies",
    "category": "Interviews",
    "url": "https://www.thedailystar.net/lifestyle/spotlight/news/tales-two-foodies-1632031",
    "logo": "/assets/media/daily-star.jpg"
}, {
    "publisher": "The Economic Times",
    "title": "Street food during Durga Puja",
    "category": "Culture",
    "url": "https://economictimes.indiatimes.com/magazines/panache/how-kolkatas-street-food-comes-alive-in-full-glory-during-durga-puja-celebrations/articleshow/66196849.cms",
    "logo": null
}, {
    "publisher": "Times of India",
    "title": "Kolkata’s street-food reputation",
    "category": "Culture",
    "url": "https://timesofindia.indiatimes.com/city/kolkata/kolkata-best-place-for-street-food-survey/articleshow/65087612.cms",
    "logo": "/assets/media/times-of-india.jpg"
}, {
    "publisher": "Local Samosa",
    "title": "Chinatown and its culture",
    "category": "Culture",
    "url": "https://www.localsamosa.com/people-culture/chinatown-and-its-culture-11110754",
    "logo": "/assets/media/local-samosa.jpg"
}, {
    "publisher": "BestForHim",
    "title": "Food, stories and the founder",
    "category": "Interviews",
    "url": "https://bestforhim.com/eating-with-heart-the-man-who-turns-food-into-stories/",
    "logo": "/assets/media/best-for-him.jpg"
}, {
    "publisher": "News18 Bangla",
    "title": "Introducing Ebong Indrajit",
    "category": "Interviews",
    "url": "https://bengali.news18.com/news/entertainment/famous-food-blogger-indrajit-lahiri-launches-new-podcast-show-ebong-indrajit-rds-1091037.html",
    "logo": null
}, {
    "publisher": "Kreative Mommy",
    "title": "Indrajit: blogger and photographer",
    "category": "Interviews",
    "url": "https://kreativemommy.com/creative-dads-indrajit-blogger-photographer/",
    "logo": null
}, {
    "publisher": "TV9 Bangla · YouTube",
    "title": "A conversation on the LPG crisis",
    "category": "News",
    "url": "https://youtu.be/H8JYciQ--Hg?si=9USdQrI9xuASS1i3",
    "logo": null
}, {
    "publisher": "Scroll.in",
    "title": "Kolkata’s meat-safety concerns",
    "category": "News",
    "url": "https://scroll.in/article/877770/as-kolkata-rotten-meat-scandal-creates-panic-whatsapp-messages-add-to-the-stink",
    "logo": null
}, {
    "publisher": "Medium",
    "title": "Food choices and the right to meat",
    "category": "News",
    "url": "https://medium.com/@WriteTania/indians-are-fighting-for-their-right-to-meat-and-kolkata-is-leading-the-movement-2f50e8fe6ba2",
    "logo": null
}, {
    "publisher": "The Quint",
    "title": "Community response at Majerhat",
    "category": "News",
    "url": "https://www.thequint.com/news/india/kolkata-news-majerhat-flyover-collapses-city-comes-together-for-help",
    "logo": null
}, {
    "publisher": "Indian Express Bangla",
    "title": "Food advertising and public debate",
    "category": "News",
    "url": "https://bengali.indianexpress.com/lifestyle/fortune-foods-ad-controversy-durgapuja-kolkata/",
    "logo": null
}, {
    "publisher": "Outlook Traveller",
    "title": "Eating through Durga Puja",
    "category": "Published work",
    "url": "https://www.outlooktraveller.com/experiences/food-and-drink/kolkata-durga-puja-food",
    "logo": null
}, {
    "publisher": "Outlook Traveller",
    "title": "Kolkata biryani and kathi rolls",
    "category": "Published work",
    "url": "https://www.outlooktraveller.com/experiences/food-and-drink/kolkata-biryani-kathi-rolls",
    "logo": null
}, {
    "publisher": "The Indian Express",
    "title": "Inside Chhota Bristol",
    "category": "Published work",
    "url": "https://indianexpress.com/article/lifestyle/food-wine/the-tipsy-men-only-cheap-as-sunshine-world-of-kolkatas-chhota-bristol-2785732/",
    "logo": null
}, {
    "publisher": "The Telegraph",
    "title": "Food cultures at the American Center",
    "category": "Published work",
    "url": "https://www.telegraphindia.com/culture/when-nbsp-burger-met-samosa-at-american-center/cid/1509007",
    "logo": null
}];
const mediaEscape = s => String(s).replace(/[&<>"']/g, c => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#39;'
}[c]));

function mediaCards(items) {
    return items.map(x => `<a class="media-card" href="${mediaEscape(x.url)}" target="_blank" rel="noopener"><div class="media-card-art">${x.logo?`<img src="${x.logo}" alt="${mediaEscape(x.publisher)}" loading="lazy" width="360" height="240">`:`<span>${mediaEscape(x.publisher)}</span>`}</div><div class="media-card-copy"><span class="kicker">${mediaEscape(x.category)}</span><h3>${mediaEscape(x.title)}</h3><p>${mediaEscape(x.publisher)}</p><span class="text-link">${x.url.includes('youtu.be')?'Watch the coverage':'Read at the source'}</span></div></a>`).join('')
}

function mediaHomeSection() {
    return `<section class="pad media-home" id="media"><div class="section-top"><div><span class="kicker">FOODKA IN THE MEDIA</span><h2>Stories beyond<br>our own screen.</h2></div><div><p>Food, culture and the conversations around them. Explore selected coverage and published perspectives from the Foodka journey.</p>${btn('Explore all media','/media','outline')}</div></div><div class="media-grid">${mediaCards([foodkaMediaItems[0],foodkaMediaItems[1],foodkaMediaItems[5]])}</div></section>`
}

function renderFoodkaMedia() {
    main.innerHTML = `<section class="page-hero yellow media-hero"><div>${eyebrow('Foodka in the media')}<h1>A story that<br>travels further.</h1><p>Foodka and Indrajit Lahiri in print, online and on air. Discover features, interviews, commentary and published work from across the journey.</p><div class="actions">${btn('Browse coverage','#media-coverage')}${btn('Media enquiries','#media-contact','outline')}</div></div><div class="media-hero-art"><span class="kicker">FOOD. CULTURE. CONVERSATION.</span><span class="media-hero-word">IN PRINT.<br>ON AIR.<br>IN FOCUS.</span><div class="media-publisher-strip"><span>Times of India</span><span>Campaign India</span><span>The Daily Star</span></div></div></section>
 <section class="pad" id="media-coverage"><div class="section-top"><div><span class="kicker">COVERAGE & PERSPECTIVES</span><h2>Follow the conversation.</h2></div><p>A curated archive from Foodka’s media collection. Articles and recordings open on the original publisher’s website.</p></div><div class="filters media-filters" role="group" aria-label="Filter media coverage">${['All','Culture','Interviews','Opinion','News','Published work'].map((c,i)=>`<button data-media-filter="${c}" class="${i===0?'active':''}" aria-pressed="${i===0}">${c}</button>`).join('')}</div><p id="media-results-count" class="feed-note" role="status"></p><div class="media-grid" id="media-results"></div></section>
 <section class="pad media-broadcast"><div class="section-top"><div><span class="kicker">ON AIR & ON SCREEN</span><h2>Different formats.<br>The same curiosity.</h2></div><p>Selected appearances listed in Foodka’s media archive.</p></div><div class="media-broadcast-grid"><article><span class="kicker">TELEVISION & STREAMING</span><h3>Conversations on screen.</h3><ul><li>News18 Bangla</li><li>Aakash Aath</li><li>Addatimes · Ghosh Babu’s Retirement</li></ul></article><article><span class="kicker">RADIO & AUDIO</span><h3>Stories on the airwaves.</h3><ul><li>FM 94.3 · Mixcloud</li><li>Jago FM 94.4 · Bangladesh</li><li>Air Gold FM 100.1 · US Consulate</li></ul></article><article><span class="kicker">BOOKS & PUBLISHED WORK</span><h3>Beyond the frame.</h3><p>Food Kahini sits alongside a collection of columns and articles, with links to published work in the archive above.</p></article></div></section>
 <section class="pad media-clippings"><div class="section-top"><div><span class="kicker">FROM THE SCRAPBOOK</span><h2>In print.<br>Across borders.</h2></div><p>Print and international clippings preserved in the original Foodka archive. Select a clipping to view it.</p></div><h3>Print coverage</h3><div class="media-clipping-grid">${[10,9,4,3,2,1,5,6,7,8].map(n=>clipping(n,false)).join('')}</div><h3>International mentions</h3><div class="media-clipping-grid">${[13,12,11].map(n=>clipping(n,true)).join('')}</div><p class="feed-note">Archive thumbnails are reproduced from Foodka’s original media collection. Some clippings may have limited resolution.</p></section>
 <section class="pad connect" id="media-contact"><div><span class="kicker">PRESS, INTERVIEWS & EDITORIAL ENQUIRIES</span><h2>Let’s keep<br>the conversation going.</h2><p>For interviews, commentary or media opportunities involving Foodka and Indrajit Lahiri, contact the Foodka team.</p></div><div class="connect-side"><a href="mailto:foodkaseries@gmail.com">foodkaseries@gmail.com</a>${btn('Send a media enquiry','mailto:foodkaseries@gmail.com?subject=Foodka%20media%20enquiry')}</div></section><p class="source-note">Selected from <a class="text-link" href="https://foodkaseries.com/media/" target="_blank" rel="noopener">Foodka’s original media archive</a>. This archive includes historical coverage; publisher access and availability may vary.</p><dialog class="studio-photo-dialog" id="media-clipping-dialog"><button class="photo-dialog-close" type="button">Close clipping</button><img alt=""><p></p></dialog>`;

    function render(category) {
        const items = foodkaMediaItems.filter(x => category === 'All' || x.category === category);
        document.querySelector('#media-results').innerHTML = mediaCards(items);
        document.querySelector('#media-results-count').textContent = items.length + ' ' + (items.length === 1 ? 'item' : 'items') + ' · ' + (category === 'All' ? 'All coverage' : category)
    }
    document.querySelectorAll('[data-media-filter]').forEach(b => b.onclick = () => {
        document.querySelectorAll('[data-media-filter]').forEach(x => {
            x.classList.toggle('active', x === b);
            x.setAttribute('aria-pressed', String(x === b))
        });
        render(b.dataset.mediaFilter)
    });
    render('All');
    const dialog = document.querySelector('#media-clipping-dialog');
    document.querySelectorAll('[data-clipping]').forEach(b => b.onclick = () => {
        dialog.querySelector('img').src = b.dataset.clipping;
        dialog.querySelector('img').alt = b.dataset.caption;
        dialog.querySelector('p').textContent = b.dataset.caption;
        dialog.showModal()
    });
    dialog.querySelector('button').onclick = () => dialog.close();
    dialog.onclick = e => {
        if (e.target === dialog) dialog.close()
    };
}

function clipping(n, international) {
    const url = `https://foodkaseries.com/wp-content/uploads/2024/05/${n}-300x300.png`;
    const caption = international ? 'International media clipping' : 'Print media clipping';
    return `<button class="media-clipping" data-clipping="${url}" data-caption="${caption}" aria-label="View ${caption.toLowerCase()}"><img src="${url}" alt="${caption}" loading="lazy" width="300" height="300"><span>View clipping</span></button>`
}
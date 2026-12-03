const careerRoles = [{
        id: 'video-editor',
        jobId: 'FKG-JOB-001',
        title: 'Video Editor',
        team: 'Creative',
        mode: 'Kolkata · Sample full-time role',
        intro: 'Turn food journeys and brand footage into stories people want to watch.',
        responsibilities: ['Edit episodes, brand films and short-form social content.', 'Build pace, sound and colour around the story.', 'Work with the creative team on feedback and delivery formats.'],
        skills: ['A portfolio of video editing work.', 'Confidence with an editing tool such as Premiere Pro or DaVinci Resolve.', 'An eye for detail, rhythm and visual storytelling.']
    },
    {
        id: 'content-writer',
        jobId: 'FKG-JOB-002',
        title: 'Content Writer',
        team: 'Creative',
        mode: 'Kolkata · Sample full-time role',
        intro: 'Find the words behind the food, the people and the places.',
        responsibilities: ['Research food, culture and travel stories.', 'Develop scripts, captions and editorial ideas.', 'Check sources and collaborate with the production team.'],
        skills: ['Writing samples in English or Bengali.', 'Curiosity about food and culture.', 'Clear storytelling and careful research habits.']
    },
    {
        id: 'social-media-executive',
        jobId: 'FKG-JOB-003',
        title: 'Social Media Executive',
        team: 'Social',
        mode: 'Kolkata · Sample full-time role',
        intro: 'Help the Foodka conversation travel across channels.',
        responsibilities: ['Plan content calendars and support publishing workflows.', 'Coordinate assets, captions and community responses.', 'Review platform insights and share practical observations.'],
        skills: ['Examples of social content or campaign work.', 'Familiarity with Instagram, YouTube and Facebook formats.', 'Strong organization and communication skills.']
    },
    {
        id: 'production-coordinator',
        jobId: 'FKG-JOB-004',
        title: 'Production Coordinator',
        team: 'Production',
        mode: 'Kolkata · Sample full-time role',
        intro: 'Bring the people, locations and details of a shoot together.',
        responsibilities: ['Help plan schedules, call sheets and shoot logistics.', 'Coordinate locations, crew and project requirements.', 'Track production details and keep the team informed.'],
        skills: ['Strong coordination and problem-solving skills.', 'Comfort working with changing production schedules.', 'Production experience or relevant project examples.']
    }
];
const careerEsc = s => String(s ? ? '').replace(/[&<>"']/g, c => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#39;'
}[c]));

function careerJobUrl(role) {
    return 'https://foodka-global-concept.bitanghosh.chatgpt.site/careers?job=' + encodeURIComponent(role.jobId) + '#job-' + role.jobId;
}

function careerShareLinks(role) {
    const url = careerJobUrl(role);
    const text = role.title + ' · ' + role.jobId + ' | Foodka Global — Sample vacancy. Confirm availability with Foodka.';
    return [{
        name: 'WhatsApp',
        url: 'https://wa.me/?text=' + encodeURIComponent(text + ' ' + url)
    }, {
        name: 'LinkedIn',
        url: 'https://www.linkedin.com/sharing/share-offsite/?url=' + encodeURIComponent(url)
    }, {
        name: 'Facebook',
        url: 'https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(url)
    }, {
        name: 'X',
        url: 'https://twitter.com/intent/tweet?text=' + encodeURIComponent(text) + '&url=' + encodeURIComponent(url)
    }];
}

function careerShareMarkup(role) {
    return `<div class="career-share"><p class="career-share-label">Share this sample vacancy</p><div class="career-share-options">${careerShareLinks(role).map(x=>`<a href="${careerEsc(x.url)}" target="_blank" rel="noopener noreferrer" aria-label="Share ${careerEsc(role.title)} on ${x.name} (opens a new tab)">${x.name}</a>`).join('')}<button type="button" data-copy-job="${role.id}">Copy link</button></div><p class="career-copy-status" role="status" aria-live="polite"></p></div>`;
}

function bindCareerShare(container) {
    container.querySelectorAll('[data-copy-job]').forEach(button => button.onclick = async () => {
        const role = careerRoles.find(r => r.id === button.dataset.copyJob);
        const status = button.closest('.career-share').querySelector('.career-copy-status');
        try {
            await navigator.clipboard.writeText(careerJobUrl(role));
            status.textContent = 'Job link copied.';
        } catch {
            status.innerHTML = '<label>Copy this job link<input type="text" readonly aria-label="Job link to copy" value="' + careerEsc(careerJobUrl(role)) + '"></label>';
            const input = status.querySelector('input');
            input.focus();
            input.select();
        }
    });
}

function careerApplicationLink(data) {
    const selected = careerRoles.find(r => r.id === data.role);
    const subject = (selected ? 'Sample vacancy enquiry: ' + selected.title : 'General career application') + (selected ? ' [' + selected.jobId + ']' : '') + ' | Foodka';
    const body = ['Hello Foodka team,', '', selected ? 'I am enquiring about the sample ' + selected.title + ' listing. Please confirm whether a current opportunity is available.' : 'I would like to introduce myself for future career opportunities.', '', 'Name: ' + data.name, 'Email: ' + data.email, 'Current city: ' + data.city, selected ? 'Job ID: ' + selected.jobId : '', 'Area of interest: ' + (selected ? .title || data.interest || 'General application'), data.portfolio ? 'Portfolio: ' + data.portfolio : '', data.cv ? 'CV / résumé link: ' + data.cv : '', '', 'About me:', data.message || '', '', data.cv ? 'My CV is linked above.' : 'I will attach my CV before sending.'].filter(x => x !== null).join('\n');
    return 'mailto:foodkaseries@gmail.com?subject=' + encodeURIComponent(subject) + '&body=' + encodeURIComponent(body);
}

function renderCareers() {
    main.innerHTML = pageHero({
        label: 'Careers at Foodka',
        title: 'Bring your craft.<br>Feed your curiosity.',
        text: 'Stories need curious people. Explore how your skills in content, production and community could become part of the Foodka journey.',
        image: 'journey.jpg',
        theme: 'yellow',
        actions: btn('Explore sample vacancies', '#openings') + btn('Introduce yourself', '#career-application', 'outline')
    }) + `<section class="pad career-intro"><div><span class="kicker">FOOD. CULTURE. CREATIVE WORK.</span><h2>Good stories<br>start with people.</h2></div><p>From an idea on a page to a film on a screen, Foodka’s work connects storytelling, production, learning and shared experiences. Bring us a point of view, examples of your work and the curiosity to keep learning.</p></section><section class="pad career-listings" id="openings"><div class="section-top"><div><span class="kicker">FIND YOUR KIND OF WORK</span><h2>Explore the possibilities.</h2></div><span class="sample-label">Demo vacancies</span></div><p class="career-disclosure"><strong>These are sample vacancies for this concept website.</strong> Titles, work arrangements and requirements are illustrative. They do not confirm that Foodka is hiring for these roles. Contact the team to check availability.</p><div class="filters" role="group" aria-label="Filter sample vacancies">${['All','Creative','Social','Production'].map((team,i)=>`<button data-career-team="${team}" class="${i===0?'active':''}" aria-pressed="${i===0}">${team}</button>`).join('')}</div><p id="career-role-count" class="feed-note" role="status"></p><div class="career-job-grid" id="career-jobs"></div></section><section class="pad career-application" id="career-application"><div><span class="kicker">SAY HELLO</span><h2>Your next chapter<br>could start here.</h2><p>Introduce yourself for a sample role or a future opportunity. Share your work and attach your CV for the Foodka team.</p><div class="career-email-note"><strong>Apply directly on the website.</strong><p>Your application and CV are saved in Foodka’s protected team inbox. Sample vacancies remain illustrative; contact the team to confirm availability. You can also email <a href="mailto:foodkaseries@gmail.com">foodkaseries@gmail.com</a>.</p></div></div><form id="career-form" class="career-form submission-form" data-submission="career" enctype="multipart/form-data"><label for="career-name">Full name<input id="career-name" name="name" required maxlength="100" autocomplete="name"></label><label for="career-email">Email address<input id="career-email" name="email" type="email" required maxlength="160" autocomplete="email"></label><label for="career-city">Current city<input id="career-city" name="city" required maxlength="100" autocomplete="address-level2"></label><label for="career-role">Role or area of interest<select id="career-role" name="role"><option value="general">General application / future opportunities</option>${careerRoles.map(r=>`<option value="${r.id}">${r.title} · ${r.jobId} · Sample vacancy</option>`).join('')}</select></label><label for="career-portfolio">Portfolio or LinkedIn URL <span>(optional)</span><input id="career-portfolio" name="portfolio" type="url" maxlength="300" placeholder="https://" autocomplete="url"></label><label for="career-attachment">Attach your CV <span>(optional · PDF or DOCX, up to 5 MB)</span><input id="career-attachment" name="attachment" type="file" accept=".pdf,.docx,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document"></label><label for="career-cv">Shareable CV / résumé URL <span>(optional)</span><input id="career-cv" name="cv" type="url" maxlength="300" placeholder="https://"></label><label for="career-message">Tell us about your work<textarea id="career-message" name="message" required minlength="10" rows="5" maxlength="4000" placeholder="Your skills, relevant experience and why you would like to work with Foodka."></textarea></label><p class="feed-note">Attach a CV or provide a shareable CV link. Attachments are private and accessible only through the team inbox.</p>${submissionPrivacy('career')}<button class="btn" type="submit">Submit application</button><div id="career-review" class="submission-result" role="status" aria-live="polite"></div><p><a class="text-link" href="mailto:foodkaseries@gmail.com?subject=Foodka%20career%20enquiry">Prefer to email directly?</a></p></form></section><dialog id="career-role-dialog" class="career-role-dialog"><button type="button" id="career-dialog-close" class="photo-dialog-close">Close role</button><div id="career-role-details"></div></dialog>`;

    function jobs(team) {
        const list = careerRoles.filter(r => team === 'All' || r.team === team);
        document.querySelector('#career-role-count').textContent = list.length + ' sample ' + (list.length === 1 ? 'vacancy' : 'vacancies');
        document.querySelector('#career-jobs').innerHTML = list.map(r => `<article class="career-job" id="job-${r.jobId}"><span class="sample-label">Sample vacancy</span><span class="kicker">${r.team}</span><h3>${r.title}</h3><p class="career-job-id">Job ID: <strong>${r.jobId}</strong></p><p>${r.intro}</p><p class="career-job-mode">${r.mode}</p><div class="actions"><button type="button" class="btn outline" data-role-details="${r.id}">View role</button><button type="button" class="btn" data-role-apply="${r.id}">Apply by email</button></div>${careerShareMarkup(r)}</article>`).join('');
        bindCareerShare(document.querySelector('#career-jobs'));
        document.querySelectorAll('[data-role-details]').forEach(b => b.onclick = () => openRole(b.dataset.roleDetails));
        document.querySelectorAll('[data-role-apply]').forEach(b => b.onclick = () => apply(b.dataset.roleApply));
    }
    const dialog = document.querySelector('#career-role-dialog');

    function apply(id) {
        if (dialog.open) dialog.close();
        document.querySelector('#career-role').value = id;
        document.querySelector('#career-review').innerHTML = '';
        document.querySelector('#career-application').scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
        document.querySelector('#career-name').focus({
            preventScroll: true
        });
    }

    function openRole(id) {
        const r = careerRoles.find(r => r.id === id);
        document.querySelector('#career-role-details').innerHTML = `<span class="sample-label">Sample vacancy · Availability unconfirmed</span><h2>${r.title}</h2><p class="career-job-id">Job ID: <strong>${r.jobId}</strong></p><p>${r.mode}</p><p>${r.intro}</p><h3>What the role could involve</h3><ul>${r.responsibilities.map(x=>`<li>${x}</li>`).join('')}</ul><h3>What you could bring</h3><ul>${r.skills.map(x=>`<li>${x}</li>`).join('')}</ul><button class="btn" id="career-dialog-apply">Apply for this role</button><p class="feed-note">This is an illustrative role description. Confirm an opening and its terms directly with Foodka.</p>${careerShareMarkup(r)}`;
        document.querySelector('#career-dialog-apply').onclick = () => apply(id);
        bindCareerShare(document.querySelector('#career-role-details'));
        dialog.showModal();
    }
    document.querySelector('#career-dialog-close').onclick = () => dialog.close();
    dialog.onclick = e => {
        if (e.target === dialog) dialog.close()
    };
    document.querySelectorAll('[data-career-team]').forEach(b => b.onclick = () => {
        document.querySelectorAll('[data-career-team]').forEach(x => {
            x.classList.toggle('active', x === b);
            x.setAttribute('aria-pressed', String(x === b))
        });
        jobs(b.dataset.careerTeam)
    });
    jobs('All');
    const sharedJob = careerRoles.find(r => r.jobId === new URLSearchParams(location.search).get('job'));
    if (sharedJob) {
        document.querySelector('#career-role').value = sharedJob.id;
        openRole(sharedJob.id);
    }

}

function renderSearchPage() {
    main.innerHTML = `<section class="portal-shell search-page"><span class="kicker">SEARCH FOODKA GLOBAL</span><h1>What are you<br>curious about?</h1><p>Find stories, services, courses, media coverage and career information across this website.</p><form action="/search" method="get" class="site-search-form" role="search"><label for="page-search-input">Search the website</label><div class="site-search-field"><input id="page-search-input" class="site-search-input" name="q" type="search" maxlength="120" placeholder="Try cloud kitchen, brand films or careers" data-results="page-search-results" autocomplete="off"><button class="btn" type="submit">Search</button></div></form><div id="page-search-results" class="site-search-results" aria-live="polite"></div></section>`;
}
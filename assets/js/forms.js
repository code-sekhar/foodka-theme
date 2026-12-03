const formEsc = value => String(value ? ? '').replace(/[&<>"']/g, c => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#39;'
}[c]));

function submissionPrivacy(kind) {
    return `<label class="submission-consent"><input type="checkbox" name="consent" value="yes" required><span>I agree to share my ${kind==='career'?'application and attached CV':'contact details and message'} with Foodka so the team can respond. Details are saved in Foodka’s protected inbox.</span></label><div class="form-trap" aria-hidden="true"><label>Leave this field empty<input name="website" tabindex="-1" autocomplete="off"></label></div>`;
}

function contactFormMarkup() {
    return `<form class="contact-form submission-form" id="contact-form" data-submission="contact"><h3>Tell us what’s on your mind.</h3><label for="contact-name">Full name<input id="contact-name" name="name" required minlength="2" maxlength="100" autocomplete="name"></label><label for="contact-email">Email address<input id="contact-email" name="email" type="email" required maxlength="254" autocomplete="email"></label><label for="contact-phone">Phone number <span>(optional)</span><input id="contact-phone" name="phone" type="tel" maxlength="40" autocomplete="tel"></label><label for="contact-company">Company or organisation <span>(optional)</span><input id="contact-company" name="company" maxlength="160" autocomplete="organization"></label><label for="contact-interest">What would you like to discuss?<select id="contact-interest" name="interest" required><option value="">Choose a topic</option>${['Studio / brand collaboration','Academy / learning','Events / partnerships','Media / press','General enquiry'].map(t=>`<option>${t}</option>`).join('')}</select></label><label for="contact-message">Your message<textarea id="contact-message" name="message" required minlength="10" maxlength="4000" rows="5"></textarea></label>${submissionPrivacy('contact')}<button class="btn" type="submit">Send enquiry</button><div class="submission-result" role="status" aria-live="polite"></div></form>`;
}

function bindSubmissionForms() {
    document.querySelectorAll('[data-submission]').forEach(form => {
        form.onsubmit = async e => {
            e.preventDefault();
            if (form.dataset.sending === 'true') return;
            const data = new FormData(form);
            if (form.dataset.submission === 'career') {
                const role = careerRoles.find(r => r.id === data.get('role'));
                data.set('jobId', role ? .jobId || '');
                const file = data.get('attachment');
                if (file ? .size > 5 * 1024 * 1024) {
                    form.querySelector('.submission-result').textContent = 'Your CV must be 5 MB or smaller.';
                    return;
                }
            }
            const result = form.querySelector('.submission-result'),
                button = form.querySelector('button[type="submit"]'),
                text = button.textContent;
            form.dataset.sending = 'true';
            button.disabled = true;
            button.textContent = 'Sending…';
            result.textContent = 'Saving your submission…';
            try {
                const r = await fetch('/submissions/' + form.dataset.submission, {
                    method: 'POST',
                    body: data,
                    signal: AbortSignal.timeout(45000)
                });
                const body = await r.json();
                if (!r.ok) throw Error(body.error || 'Unable to submit. Please try again.');
                result.innerHTML = `<div class="submission-success"><strong>${form.dataset.submission==='career'?'Application received.':'Thank you for getting in touch.'}</strong><p>${formEsc(body.message)}</p><p class="feed-note">Reference: ${formEsc(body.id)}</p></div>`;
                form.reset();
            } catch (error) {
                result.innerHTML = `<div class="submission-error"><strong>Your submission was not confirmed.</strong><p>${formEsc(error.name==='TimeoutError'?'The request timed out. Contact the team before retrying if you are unsure whether it arrived.':error.message)}</p><p>Your details remain in the form. You can also email <a href="mailto:foodkaseries@gmail.com">foodkaseries@gmail.com</a>.</p></div>`;
            } finally {
                form.dataset.sending = 'false';
                button.disabled = false;
                button.textContent = text;
            }
        };
    });
}

function bindStudioVideo() {
    const video = document.querySelector('#studio-intro-video');
    if (!video || typeof video.play !== 'function') return;
    const hint = document.querySelector('#studio-video-hint'),
        button = document.querySelector('#studio-sound-play');
    video.muted = false;
    video.defaultMuted = false;
    const playing = () => {
        button.hidden = true;
        hint.textContent = video.muted || video.volume === 0 ? 'Sound is off. Use the player controls to turn it on.' : 'Playing with sound. Use the player controls to adjust the volume.';
    };
    const start = () => {
        video.muted = false;
        if (video.volume === 0) video.volume = 1;
        const promise = video.play();
        if (promise) promise.then(playing).catch(() => {
            button.hidden = false;
            hint.textContent = 'Your browser requires a tap to play with sound. Select Play introduction with sound.';
        });
    };
    button.onclick = start;
    video.addEventListener('playing', playing);
    video.addEventListener('volumechange', () => {
        if (!video.paused) playing();
    });
    video.addEventListener('error', () => {
        button.hidden = true;
        hint.textContent = 'The video is temporarily unavailable. Please try again later.';
    });
    start();
}

function renderTeamInbox() {
    main.innerHTML = `<section class="portal-shell team-inbox"><span class="kicker">FOODKA · TEAM ACCESS</span><h1>Your conversations.<br>One protected inbox.</h1><p>Contact enquiries and career applications, including private CV attachments.</p><form id="inbox-login" class="contact-form"><label for="inbox-password">Team inbox password<input id="inbox-password" name="password" type="password" required autocomplete="current-password"></label><button class="btn" type="submit">Sign in to inbox</button></form><div id="inbox-message" role="status" aria-live="polite"></div><div id="inbox-workspace" hidden><div class="inbox-toolbar"><label for="inbox-kind">Show<select id="inbox-kind"><option value="">All submissions</option><option value="contact">Contact enquiries</option><option value="career">Career applications</option></select></label><button class="btn outline" id="inbox-refresh">Refresh inbox</button><button class="btn outline" id="inbox-logout">Sign out</button></div><details class="inbox-video-settings"><summary>Studio introduction video</summary><form id="inbox-video-form" class="contact-form"><label for="inbox-video-file">Replace the introduction <span>(MP4, up to 100 MB)</span><input id="inbox-video-file" type="file" accept="video/mp4,.mp4" required></label><p class="feed-note">This replaces the public Studio introduction. Choose the approved, web-optimized video.</p><button class="btn" type="submit">Upload Studio introduction</button><p id="inbox-video-status" role="status" aria-live="polite"></p></form></details><div id="inbox-items"></div><div class="actions"><button class="btn outline" id="inbox-previous">Previous page</button><button class="btn outline" id="inbox-next">Next page</button></div></div></section>`;
    let offset = 0,
        requestId = 0;
    const login = document.querySelector('#inbox-login'),
        workspace = document.querySelector('#inbox-workspace'),
        message = document.querySelector('#inbox-message');
    const api = async (url, options = {}) => {
        const r = await fetch(url, { ...options,
            cache: 'no-store',
            signal: AbortSignal.timeout(15000)
        });
        const b = await r.json();
        if (r.status === 401) {
            login.hidden = false;
            workspace.hidden = true;
            document.querySelector('#inbox-items').innerHTML = '';
        }
        if (!r.ok) throw Error(b.error || 'Inbox unavailable.');
        return b;
    };
    async function load() {
        const id = ++requestId;
        message.textContent = 'Loading inbox…';
        try {
            const b = await api('/submissions/inbox?offset=' + offset + '&kind=' + encodeURIComponent(document.querySelector('#inbox-kind').value));
            if (id !== requestId) return;
            login.hidden = true;
            workspace.hidden = false;
            message.textContent = b.items.length ? b.items.length + ' submissions on this page.' : 'No submissions yet.';
            document.querySelector('#inbox-items').innerHTML = b.items.map(item => `<article class="inbox-record"><div class="inbox-record-top"><span class="sample-label">${item.kind==='career'?'Career application':'Contact enquiry'} · ${formEsc(item.status)}</span><time>${formEsc(new Date(item.createdAt).toLocaleString('en-IN',{timeZone:'Asia/Kolkata'}))} IST</time></div><h2>${formEsc(item.name)}</h2><p><a href="mailto:${formEsc(item.email)}">${formEsc(item.email)}</a>${item.phone?' · '+formEsc(item.phone):''}</p><p>${item.kind==='career'?formEsc(item.title)+(item.jobId?' · '+formEsc(item.jobId):'')+' · '+formEsc(item.city):formEsc(item.interest)+(item.company?' · '+formEsc(item.company):'')}</p><p class="inbox-record-message">${formEsc(item.message)}</p>${item.portfolio?`<p><a target="_blank" rel="noopener noreferrer" href="${formEsc(item.portfolio)}">Open portfolio</a></p>`:''}${item.cvLink?`<p><a target="_blank" rel="noopener noreferrer" href="${formEsc(item.cvLink)}">Open CV link</a></p>`:''}${item.cv?`<p><a class="btn outline" href="${formEsc(item.cv.url)}">Download CV · ${formEsc(item.cv.name)}</a></p>`:''}<p class="feed-note">Reference: ${formEsc(item.id)}</p><button class="btn outline" data-inbox-id="${formEsc(item.id)}" data-inbox-status="${item.status==='new'?'read':'new'}">${item.status==='new'?'Mark as read':'Mark as new'}</button></article>`).join('');
            document.querySelector('#inbox-previous').disabled = offset === 0;
            document.querySelector('#inbox-next').disabled = !b.hasMore;
            document.querySelectorAll('[data-inbox-id]').forEach(button => button.onclick = async () => {
                button.disabled = true;
                try {
                    await api('/submissions/status', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            id: button.dataset.inboxId,
                            status: button.dataset.inboxStatus
                        })
                    });
                    load();
                } catch (e) {
                    message.textContent = e.message;
                    button.disabled = false;
                }
            });
        } catch (e) {
            message.textContent = e.message;
        }
    }
    login.onsubmit = async e => {
        e.preventDefault();
        const button = login.querySelector('button');
        button.disabled = true;
        try {
            await api('/submissions/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    password: document.querySelector('#inbox-password').value
                })
            });
            login.reset();
            load();
        } catch (error) {
            message.textContent = error.message;
        } finally {
            button.disabled = false;
        }
    };
    document.querySelector('#inbox-video-form').onsubmit = async e => {
        e.preventDefault();
        const form = e.currentTarget;
        const file = document.querySelector('#inbox-video-file').files[0];
        const status = document.querySelector('#inbox-video-status');
        if (!file || file.size > 100 * 1024 * 1024 || !file.name.toLowerCase().endsWith('.mp4')) {
            status.textContent = 'Choose an MP4 smaller than 100 MB.';
            return;
        }
        const button = form.querySelector('button');
        button.disabled = true;
        status.textContent = 'Uploading the Studio introduction…';
        try {
            const r = await fetch('/submissions/studio-video', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'video/mp4'
                },
                body: file,
                signal: AbortSignal.timeout(120000)
            });
            const b = await r.json();
            if (!r.ok) throw Error(b.error || 'Upload failed.');
            status.textContent = 'Studio introduction uploaded successfully.';
            form.reset();
        } catch (error) {
            status.textContent = error.message;
        } finally {
            button.disabled = false;
        }
    };
    document.querySelector('#inbox-kind').onchange = () => {
        offset = 0;
        load();
    };
    document.querySelector('#inbox-refresh').onclick = () => load();
    document.querySelector('#inbox-next').onclick = () => {
        offset += 50;
        load();
    };
    document.querySelector('#inbox-previous').onclick = () => {
        offset = Math.max(0, offset - 50);
        load();
    };
    document.querySelector('#inbox-logout').onclick = async () => {
        ++requestId;
        try {
            await api('/submissions/logout', {
                method: 'POST'
            });
            workspace.hidden = true;
            login.hidden = false;
            document.querySelector('#inbox-items').innerHTML = '';
            message.textContent = 'Signed out.';
        } catch (e) {
            message.textContent = e.message;
        }
    };
    load();
}
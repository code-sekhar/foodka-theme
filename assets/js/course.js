const courseEscape = s => String(s ? ? '').replace(/[&<>"']/g, c => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#39;'
}[c]));
let courseDataPromise;

function getCourseData() {
    return courseDataPromise ? ? = (async () => {
        for (let attempt = 0; attempt < 2; attempt++) {
            try {
                const r = await fetch('/data/cloud-kitchen-course.json', {
                    cache: 'no-cache',
                    signal: AbortSignal.timeout(12000)
                });
                if (!r.ok) throw Error('Course unavailable');
                return await r.json()
            } catch (e) {
                if (attempt === 1) {
                    courseDataPromise = null;
                    throw e
                }
            }
        }
    })();
}

function courseCard() {
    return `<section class="pad featured-course" id="courses"><div class="course-book" aria-hidden="true"><span class="kicker">FOODKA ACADEMY · FKA-001</span><strong>Cloud Kitchen<br>Masterclass</strong><p>Build and Run a Profitable<br>Delivery Business</p><span>BY INDRAJIT LAHIRI</span></div><div><span class="kicker">FEATURED COURSE · FOOD ENTREPRENEURSHIP</span><h2>Your kitchen idea.<br>A business plan to build on.</h2><p>Plan, launch, manage and grow a delivery-first food business in India. Learn with Indrajit Lahiri through 12 modules, practical exercises and a complete launch blueprint.</p><div class="course-facts"><span>12 modules</span><span>25–35 study hours</span><span>Self-paced · English</span><span>Completion certificate</span></div><div class="actions"><a class="btn" href="/academy/cloud-kitchen-masterclass">Explore the masterclass</a><a class="text-link" href="/academy/cloud-kitchen-masterclass#certificate">View sample certificate</a></div></div></section>`;
}

function courseCertificate() {
    return `<section class="pad certificate-section" id="certificate"><div class="section-top"><div><span class="kicker">RECOGNISE YOUR LEARNING</span><h2>A milestone worth keeping.</h2></div><span class="sample-label">Sample certificate</span></div><div class="certificate-layout"><a href="/assets/fka-001-sample-certificate.pdf?v=20261128qr" target="_blank" rel="noopener" aria-label="Open sample certificate PDF"><img src="/assets/fka-001-sample-certificate.jpg?v=20261128qr" alt="Sample Foodka Academy Certificate of Completion for Cloud Kitchen Masterclass, issued to Sample Participant and marked not valid" loading="lazy"></a><div><h3>Certificate of completion</h3><p>Participants who score at least <strong>21 out of 30 (70%)</strong> in the final assessment and submit <strong>The Cloud Kitchen Launch Blueprint</strong> may receive a certificate, subject to Foodka Academy review.</p><p class="course-note">This preview is not an issued certificate. Course completion does not constitute a government-approved qualification, professional licence or official food-safety certification.</p><a class="btn outline" href="/assets/fka-001-sample-certificate.pdf?v=20261128qr" download="Foodka-Academy-FKA-001-Sample-Certificate.pdf">Download sample PDF</a><a class="btn outline" href="/academy/verify-certificate">Verify a certificate</a><p class="course-note">Academy-issued certificates carry a unique participant certificate ID and a QR link to the server-side verification record. Scanning this sample opens a clearly marked sample record.</p></div></div></section>`;
}
async function cloudKitchenCourse() {
    const hasCourse = !!document.querySelector('#curriculum');
    if (!hasCourse) main.innerHTML = '<div class="portal-shell"><p role="status">Loading the Cloud Kitchen Masterclass…</p></div>';
    try {
        const c = await getCourseData();
        main.innerHTML = `<section class="page-hero yellow course-hero"><div><span class="kicker">FOODKA ACADEMY · ${c.code}</span><h1>Cloud Kitchen<br>Masterclass</h1><p class="course-subtitle">${c.subtitle}</p><p>A practical, document-based programme by Indrajit Lahiri. Turn a food-business idea into a researched, costed and operationally grounded launch plan.</p><div class="actions"><a class="btn" href="/portals/academy">Start learning</a><a class="btn outline" href="#curriculum">Explore the curriculum</a></div><a class="text-link" href="mailto:foodkaseries@gmail.com?subject=FKA-001%20course%20enquiry">Ask the Academy about enrolment</a></div><div class="course-book" aria-hidden="true"><span class="kicker">FOODKA ACADEMY · FIRST EDITION</span><strong>Cloud Kitchen<br>Masterclass</strong><p>Build and Run a Profitable<br>Delivery Business</p><span>INDRAJIT LAHIRI</span></div></section><div class="course-summary"><div><strong>12 modules</strong><span>From concept to launch plan</span></div><div><strong>25–35 hours</strong><span>Including exercises and capstone</span></div><div><strong>Self-paced</strong><span>English · Indian market</span></div><div><strong>Foundation–Intermediate</strong><span>Course FKA-001 · Version 1.0</span></div></div><section class="pad"><div class="section-top"><div><span class="kicker">WHO IT’S FOR</span><h2>A practical start.<br>A clearer way forward.</h2></div><p>For aspiring food entrepreneurs, home chefs, restaurant owners, hospitality students and operators improving a delivery business. No prior hospitality or finance training required.</p></div><div class="details-grid"><article class="detail"><h3>Validate the idea</h3><p>Understand the model, research the customer and assess your local opportunity.</p></article><article class="detail"><h3>Build the operating plan</h3><p>Connect your menu, kitchen, people, marketing and delivery channels.</p></article><article class="detail"><h3>Know the numbers</h3><p>Work through recipe costs, contribution, cash flow and break-even before committing.</p></article></div></section><section class="pad curriculum-section" id="curriculum"><div class="section-top"><div><span class="kicker">YOUR COURSE MAP</span><h2>Twelve modules.<br>One complete business plan.</h2></div><p>Each module combines core material, an Indian-market application, case studies, an exercise and a knowledge check.</p></div><div class="curriculum-list">${c.modules.map(m=>`<details><summary><span>Module ${m.number}</span><strong>${courseEscape(m.title)}</strong></summary><div class="curriculum-detail"><p>${courseEscape(m.overview)}</p><ul>${m.objectives.map(t=>`<li>${courseEscape(t)}</li>`).join('')}</ul><a class="text-link" href="/portals/academy?module=${m.number}">Open this module</a></div></details>`).join('')}</div></section><section class="pad capstone-intro"><div><span class="kicker">APPLY WHAT YOU LEARN</span><h2>Your Cloud Kitchen<br>Launch Blueprint.</h2><p>Bring the course together in a 5–8 page business plan, supported by calculation worksheets. Build a concept, customer and competitor analysis, a six-item costed menu, operations plan, six-month projections and a dated launch plan.</p><a class="btn" href="/portals/academy?activity=capstone">Explore the capstone</a></div><div class="capstone-facts"><strong>30-question assessment</strong><p>One mark per question. No negative marking. Pass threshold: 21 correct answers.</p><strong>12 reference appendices</strong><p>Templates, SOPs, formulas, a glossary, case studies, recipes and practical guidance.</p><a class="text-link" href="/portals/academy?activity=toolkit">Open the toolkit</a></div></section>${courseCertificate()}<section class="pad course-source-note"><span class="kicker">ABOUT THE COURSE MATERIAL</span><p>Adapted from the supplied <em>Cloud Kitchen Masterclass</em> companion guide by Indrajit Lahiri, First Edition, November 2026. Financial figures are illustrative. Regulatory material is dated November 2026 and must be checked against current official requirements before use.</p><p>The learning portal stores study progress and practice results in your browser. Formal assessment review, capstone submission and certificate issuance are handled by Foodka Academy.</p></section>${connect}`;
    } catch {
        if (hasCourse) return;
        main.innerHTML = '<div class="portal-shell"><h1>Course temporarily unavailable.</h1><p>Refresh to try again, or contact foodkaseries@gmail.com.</p><a class="btn" href="/academy">Return to Academy</a></div>';
    }
}

function courseBlocks(blocks) {
    let result = '',
        list = false;
    for (const b of blocks) {
        if (b.type !== 'list' && list) {
            result += '</ul>';
            list = false
        }
        if (b.type === 'list') {
            if (!list) {
                result += '<ul>';
                list = true
            }
            result += `<li>${courseEscape(b.text)}</li>`;
        } else if (b.type === 'heading') result += `<h3>${courseEscape(b.text)}</h3>`;
        else if (b.type === 'table') result += `<div class="course-table" role="region" aria-label="Course reference table" tabindex="0"><table><thead><tr>${(b.rows[0]||[]).map(t=>`<th scope="col">${courseEscape(t)}</th>`).join('')}</tr></thead><tbody>${b.rows.slice(1).map(row=>`<tr>${row.map(t=>`<td>${courseEscape(t)}</td>`).join('')}</tr>`).join('')}</tbody></table></div>`;
        else result += `<p>${courseEscape(b.text)}</p>`;
    }
    return result + (list ? '</ul>' : '');
}
async function cloudKitchenPortal() {
    main.innerHTML = '<div class="portal-shell"><p role="status">Opening your course…</p></div>';
    try {
        const c = await getCourseData();
        const key = 'foodka-fka001-study-v1';
        let state = {
            done: [],
            answers: {},
            capstone: ''
        };
        try {
            const s = JSON.parse(localStorage.getItem(key) || '{}');
            state.done = Array.isArray(s.done) ? [...new Set(s.done.filter(n => Number.isInteger(n) && n >= 1 && n <= 12))] : [];
            state.answers = s.answers && typeof s.answers === 'object' ? s.answers : {};
            state.capstone = typeof s.capstone === 'string' ? s.capstone : '';
        } catch {}
        const save = () => {
            try {
                localStorage.setItem(key, JSON.stringify(state))
            } catch {}
        };
        const query = new URLSearchParams(location.search);
        let selected = Number(query.get('module')) || 1;
        selected = Number.isInteger(selected) ? Math.min(12, Math.max(1, selected)) : 1;
        let activity = ['capstone', 'assessment', 'toolkit', 'certificate'].includes(query.get('activity')) ? query.get('activity') : 'module';
        let graded = false;
        main.innerHTML = `<div class="course-reader-shell"><div class="reader-heading"><a class="text-link" href="/academy/cloud-kitchen-masterclass">Course overview</a><span class="kicker">FOODKA ACADEMY · FKA-001</span><h1>Cloud Kitchen Masterclass</h1><p>Self-paced study · ${c.studyTime} · Indrajit Lahiri</p><p class="course-note">Study progress and practice results are stored only in this browser. No formal submission or certificate is issued here.</p><div class="reader-progress"><span id="course-progress-text"></span><button class="text-button" id="course-reset">Reset study progress</button></div><div class="progress-track"><span id="course-progress-bar"></span></div></div><div class="reader-layout"><details class="reader-nav" ${innerWidth>760?'open':''}><summary>Course contents and activities</summary><nav aria-label="Course contents" id="course-navigation"></nav></details><article class="reader-content" id="course-lesson"></article></div></div>`;
        const content = document.querySelector('#course-lesson');

        function progress() {
            document.querySelector('#course-progress-text').textContent = `${state.done.length} of 12 modules marked complete`;
            document.querySelector('#course-progress-bar').style.width = state.done.length / 12 * 100 + '%';
        }

        function navigation() {
            document.querySelector('#course-navigation').innerHTML = c.modules.map(m => `<button data-module="${m.number}" class="${activity==='module'&&selected===m.number?'active':''}" ${activity==='module'&&selected===m.number?'aria-current="step"':''}><small>${state.done.includes(m.number)?'✓ ':''}Module ${m.number}</small>${courseEscape(m.title)}</button>`).join('') + ['capstone', 'assessment', 'toolkit', 'certificate'].map(a => `<button data-activity="${a}" class="${activity===a?'active':''}">${{capstone:'Capstone project',assessment:'Practice assessment',toolkit:'Reference toolkit',certificate:'Sample certificate'}[a]}</button>`).join('');
            document.querySelectorAll('[data-module]').forEach(b => b.onclick = () => {
                activity = 'module';
                selected = Number(b.dataset.module);
                render(true)
            });
            document.querySelectorAll('[data-activity]').forEach(b => b.onclick = () => {
                activity = b.dataset.activity;
                render(true)
            });
        }

        function render(scroll = false) {
            progress();
            navigation();
            if (activity === 'module') {
                const m = c.modules[selected - 1];
                content.innerHTML = `<div class="lesson-title"><span class="kicker">MODULE ${m.number} OF 12</span><h2>${courseEscape(m.title)}</h2><p class="course-note">Source edition: November 2026. Verify current legal, tax and food-safety requirements before applying this material.</p></div><div class="lesson-prose">${courseBlocks(m.blocks)}</div><div class="lesson-end"><button class="btn" id="module-complete">${state.done.includes(selected)?'Continue to next module':'Mark module complete'}</button><a class="text-link" href="/academy/cloud-kitchen-masterclass#certificate">Certificate requirements</a></div>`;
                document.querySelector('#module-complete').onclick = () => {
                    if (!state.done.includes(selected)) state.done.push(selected);
                    save();
                    if (selected < 12) selected++;
                    else activity = 'capstone';
                    render(true)
                };
            } else if (activity === 'capstone') {
                content.innerHTML = `<span class="kicker">CAPSTONE PROJECT</span><h2>The Cloud Kitchen Launch Blueprint</h2><div class="lesson-prose">${courseBlocks(c.capstone)}</div><div class="capstone-draft"><h3>Prepare your plan</h3><p>Your draft stays in this browser. Saving or downloading does not submit it to the Academy.</p><label for="capstone-draft">Your business-plan draft</label><textarea id="capstone-draft" rows="12" placeholder="Start with your concept, target customer, menu and assumptions…">${courseEscape(state.capstone)}</textarea><div class="actions"><button class="btn" id="save-capstone">Save draft locally</button><button class="btn outline" id="download-capstone">Download draft</button></div><p class="feedback" id="draft-feedback" role="status"></p><a class="text-link" href="mailto:foodkaseries@gmail.com?subject=FKA-001%20capstone%20submission%20enquiry">Ask the Academy how to submit your capstone</a></div>`;
                document.querySelector('#save-capstone').onclick = () => {
                    state.capstone = document.querySelector('#capstone-draft').value;
                    save();
                    document.querySelector('#draft-feedback').textContent = 'Draft saved in this browser. It has not been submitted.'
                };
                document.querySelector('#download-capstone').onclick = () => {
                    state.capstone = document.querySelector('#capstone-draft').value;
                    save();
                    const blob = new Blob(['FKA-001 · Cloud Kitchen Launch Blueprint\nLocal learner draft · not submitted\n\n' + state.capstone], {
                        type: 'text/plain;charset=utf-8'
                    });
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = 'FKA-001-launch-blueprint-draft.txt';
                    a.click();
                    URL.revokeObjectURL(url)
                };
            } else if (activity === 'assessment') {
                content.innerHTML = `<span class="kicker">PRACTICE THE FINAL ASSESSMENT</span><h2>Check your understanding.</h2><p>30 questions · one mark each · no negative marking · 21 correct answers meets the 70% study threshold.</p><p class="course-note">This is a browser-based practice attempt. It does not issue a certificate. Regulatory questions reproduce the supplied November 2026 edition; check current rules before applying them.</p><form id="course-quiz">${c.assessment.map(q=>`<fieldset class="quiz-question"><legend>${q.number}. ${courseEscape(q.question)}</legend>${q.options.map((o,i)=>`<label><input type="radio" name="q${q.number}" value="${i}" ${Number(state.answers[q.number])===i&&state.answers[q.number]!==undefined?'checked':''}> <span>${courseEscape(o)}</span></label>`).join('')}${graded?`<div class="quiz-explanation"><strong>${Number(state.answers[q.number])===q.correct?'Correct.':'Correct answer: '+String.fromCharCode(65+q.correct)+'.'}</strong> ${courseEscape(q.explanation)}</div>`:''}</fieldset>`).join('')}<div class="actions"><button class="btn" type="submit">Check practice score</button><button class="btn outline" type="button" id="clear-practice">Clear practice answers</button></div></form><div id="quiz-result" class="feedback" role="status"></div>`;
                document.querySelector('#clear-practice').onclick = () => {
                    state.answers = {};
                    graded = false;
                    save();
                    render(true)
                };
                document.querySelector('#course-quiz').onchange = e => {
                    if (e.target.name ? .startsWith('q')) {
                        state.answers[e.target.name.slice(1)] = Number(e.target.value);
                        save()
                    }
                };
                document.querySelector('#course-quiz').onsubmit = e => {
                    e.preventDefault();
                    const unanswered = c.assessment.filter(q => state.answers[q.number] === undefined).length;
                    if (unanswered) {
                        document.querySelector('#quiz-result').textContent = `Answer all 30 questions before checking your score. ${unanswered} remaining.`;
                        document.querySelector('#quiz-result').scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                        return
                    }
                    graded = true;
                    const score = c.assessment.filter(q => Number(state.answers[q.number]) === q.correct).length;
                    render();
                    const target = document.querySelector('#quiz-result');
                    target.textContent = `Practice result: ${score}/30 (${Math.round(score/30*100)}%). ${score>=21?'You have met the assessment study threshold. Capstone submission and Academy review are still required for certificate consideration.':'Review the explanations and try again. The study threshold is 21/30.'} No certificate has been issued.`;
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                };
            } else if (activity === 'toolkit') {
                content.innerHTML = `<span class="kicker">YOUR REFERENCE LIBRARY</span><h2>Tools for the work ahead.</h2><p>Reference appendices from the supplied course guide. Adapt the templates to your own kitchen and verify dated regulatory material before use.</p><div class="toolkit-list">${c.resources.map(r=>`<details><summary>${courseEscape(r.title)}</summary><div class="lesson-prose">${courseBlocks(r.blocks)}</div></details>`).join('')}</div>`;
            } else content.innerHTML = courseCertificate();
            if (scroll) {
                if (innerWidth <= 760) document.querySelector('.reader-nav').open = false;
                content.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        }
        document.querySelector('#course-reset').onclick = () => {
            state.done = [];
            save();
            render()
        };
        render();
    } catch {
        main.innerHTML = '<div class="portal-shell"><h1>Course temporarily unavailable.</h1><a class="btn" href="/academy">Return to Academy</a></div>';
    }
}

function studioSocialStrip() {
    return `<section class="studio-social-strip" id="studio-social"><div><span class="kicker">BEHIND THE FILMS · ON INSTAGRAM</span><a href="https://www.instagram.com/foodkastudio" target="_blank" rel="noopener">@foodkastudio</a></div><div><strong id="studio-follower-count">—</strong><span>Instagram followers</span></div><p id="studio-social-status" class="feed-note">Checking public figures…</p><a class="btn outline" href="https://www.instagram.com/foodkastudio" target="_blank" rel="noopener">Follow Foodka Studio</a></section>`;
}
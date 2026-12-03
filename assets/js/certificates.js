const certificateEsc = s => String(s ? ? '').replace(/[&<>"']/g, c => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#39;'
}[c]));

function renderCertificateVerification() {
    main.innerHTML = `<section class="page-hero yellow"><div><span class="kicker">FOODKA ACADEMY · CERTIFICATE VERIFICATION</span><h1>A milestone.<br>A record you can check.</h1><p>Enter the unique ID printed on a Foodka Academy certificate, or scan its QR code to open this page with the ID filled in.</p><div class="actions">${btn('Explore the Academy','/academy','outline')}</div></div><div class="verification-intro-card"><span class="kicker">CHECK THE OFFICIAL RECORD</span><h2>Issued to a learner.<br>Verified by ID.</h2><p>Compare the participant name, course, completion date and certificate ID with the document you received.</p><p>A sample template or browser practice result is not an issued certificate.</p></div></section><section class="pad certificate-lookup"><form id="certificate-lookup-form"><label for="certificate-id">Certificate ID</label><div class="verification-input-row"><input id="certificate-id" name="id" required maxlength="64" autocomplete="off" autocapitalize="characters" spellcheck="false" placeholder="Enter the ID shown on the certificate"><button class="btn" type="submit">Verify certificate</button></div><p class="feed-note">Certificates are checked against Foodka Academy’s server-side register. IDs are not based on a browser’s saved study progress.</p></form><div id="certificate-result" aria-live="polite" role="status"></div><div class="verification-sample"><span class="sample-label">Try the sample</span><p>The preview certificate uses <strong>SAMPLE-FKA-001</strong>. Its QR code opens a sample record that does not certify a participant.</p><button class="btn outline" type="button" id="verify-sample-certificate">Check sample certificate</button></div></section>`;
    const input = document.querySelector('#certificate-id');
    const result = document.querySelector('#certificate-result');
    const button = document.querySelector('#certificate-lookup-form button');
    let current = 0;

    function display(record) {
        const states = {
            issued: ['Certificate verified', 'This ID matches an issued Foodka Academy certificate.'],
            revoked: ['Certificate revoked', 'This record has been revoked by Foodka Academy and should not be accepted as an active certificate.'],
            sample: ['Sample certificate — not valid', 'This is a demonstration record for Sample Participant. It is not an awarded qualification or proof of completion.']
        };
        const [heading, copy] = states[record.status] || ['Record unavailable', 'Please contact Foodka Academy.'];
        const date = value => value ? new Date(value.length === 10 ? value + 'T00:00:00Z' : value).toLocaleDateString('en-IN', {
            dateStyle: 'long',
            timeZone: 'Asia/Kolkata'
        }) : 'Not issued';
        result.innerHTML = `<article class="verification-record verification-${certificateEsc(record.status)}"><span class="verification-status">${certificateEsc(record.status==='issued'?'Issued record':record.status==='revoked'?'Revoked record':'Sample only')}</span><h2>${heading}</h2><p>${copy}</p><dl><div><dt>Participant</dt><dd>${certificateEsc(record.recipientName)}</dd></div><div><dt>Course</dt><dd>${certificateEsc(record.courseTitle)} · ${certificateEsc(record.courseCode)}</dd></div><div><dt>Certificate ID</dt><dd class="certificate-record-id">${certificateEsc(record.id)}</dd></div><div><dt>Completion date</dt><dd>${date(record.completedAt)}</dd></div><div><dt>Issued on</dt><dd>${date(record.issuedAt)}</dd></div>${record.revokedAt?`<div><dt>Revoked on</dt><dd>${date(record.revokedAt)}</dd></div>`:''}</dl><p class="feed-note">The record verifies Academy issuance only. It is not a government licence or food-safety certification. If a printed name or date differs from this record, contact <a href="mailto:foodkaseries@gmail.com">foodkaseries@gmail.com</a>.</p></article>`;
    }
    async function verify(id) {
        const key = ++current;
        id = String(id || '').trim().toUpperCase();
        input.value = id;
        if (!id) return;
        button.disabled = true;
        button.textContent = 'Checking record…';
        result.innerHTML = '<p>Checking the Academy register…</p>';
        try {
            const response = await fetch('/certificates/lookup?id=' + encodeURIComponent(id), {
                cache: 'no-store',
                signal: AbortSignal.timeout(12000)
            });
            const record = await response.json();
            if (key !== current) return;
            if (response.status === 404) {
                result.innerHTML = '<article class="verification-record verification-not-found"><h2>Certificate not found.</h2><p>No issued certificate matches this ID. Check the letters and numbers on your document, or contact Foodka Academy. A QR image alone is not proof of issuance.</p><a class="text-link" href="mailto:foodkaseries@gmail.com?subject=Certificate%20verification%20enquiry">Contact the Academy</a></article>';
            } else if (response.ok) display(record);
            else throw Error('Unavailable');
        } catch {
            if (key === current) result.innerHTML = '<article class="verification-record"><h2>Verification temporarily unavailable.</h2><p>The register could not be checked. This does not mean the certificate is valid or invalid. Try again, or email foodkaseries@gmail.com.</p></article>';
        } finally {
            if (key === current) {
                button.disabled = false;
                button.textContent = 'Verify certificate';
            }
        }
    }
    document.querySelector('#certificate-lookup-form').onsubmit = e => {
        e.preventDefault();
        const id = input.value.trim().toUpperCase();
        const url = new URL(location.href);
        url.searchParams.set('id', id);
        history.replaceState(null, '', url.pathname + url.search);
        verify(id)
    };
    document.querySelector('#verify-sample-certificate').onclick = () => {
        input.value = 'SAMPLE-FKA-001';
        document.querySelector('#certificate-lookup-form').requestSubmit()
    };
    const id = new URLSearchParams(location.search).get('id');
    if (id) verify(id);
}
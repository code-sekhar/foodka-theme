(() => {
    if (!document.querySelector('#social-channels')) {
        if (!document.querySelector('#studio-social')) return;
        const show = items => {
            const c = items.find(c => c.id === 'instagram-studio');
            if (!c) return;
            document.querySelector('#studio-follower-count').textContent = c.value;
            document.querySelector('#studio-social-status').textContent = (c.status === 'public' ? 'Public page checked' : 'Dated snapshot') + ' · ' + new Date(c.checkedAt).toLocaleString('en-IN', {
                dateStyle: 'medium',
                timeStyle: 'short',
                timeZone: 'Asia/Kolkata'
            }) + ' IST. Public checks may be restricted or delayed.';
        };
        const refresh = async () => {
            try {
                const s = await fetch('/snapshot.json', {
                    cache: 'no-store'
                }).then(r => r.json());
                show(s.channels)
            } catch {}
            try {
                const r = await fetch('/feeds/community.json', {
                    cache: 'no-store',
                    signal: AbortSignal.timeout(13000)
                });
                if (r.ok) show((await r.json()).channels)
            } catch {}
        };
        refresh();
        setInterval(() => {
            if (!document.hidden) refresh()
        }, 300000);
        return;
    }
    const escape = s => String(s ? ? '').replace(/[&<>"']/g, c => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    }[c]));
    const allowed = ['moha-mushkil.com', 'www.youtube.com', 'www.instagram.com', 'www.facebook.com', 'x.com', 'i.ytimg.com'];
    const safe = u => {
        try {
            const x = new URL(u, location.origin);
            return (x.origin === location.origin || x.protocol === 'https:' && allowed.includes(x.hostname)) ? escape(x.href) : '#'
        } catch {
            return '#'
        }
    };
    const stamp = d => new Date(d).toLocaleString('en-IN', {
        dateStyle: 'medium',
        timeStyle: 'short',
        timeZone: 'Asia/Kolkata'
    }) + ' IST';
    const date = d => new Date(d).toLocaleDateString('en-IN', {
        dateStyle: 'medium',
        timeZone: 'Asia/Kolkata'
    });
    let busy = false;
    let lastChannels = [];

    function channels(items) {
        lastChannels = items;
        for (const c of items) {
            document.querySelectorAll(`[data-count="${c.id}"]`).forEach(el => el.textContent = c.value)
        }
        document.querySelector('#social-channels').innerHTML = items.map(c => `<article class="social-channel"><span class="kicker">${escape(c.name)}</span><a class="channel-handle" href="${safe(c.url)}" target="_blank" rel="noopener">${escape(c.handle)}</a><strong class="channel-value">${escape(c.value)}</strong><span class="channel-label">${escape(c.label)}</span>${c.extra?`<span class="channel-extra">${escape(c.extra)}</span>`:''}<small class="channel-status ${c.status==='snapshot'?'snapshot':''}">${c.status==='snapshot'?'Dated snapshot':'Public page checked'}<br>${escape(stamp(c.checkedAt))}</small><a class="text-link" href="${safe(c.url)}" target="_blank" rel="noopener">Open ${escape(c.name)}</a></article>`).join('');
        const snapshots = items.filter(c => c.status === 'snapshot').length;
        document.querySelector('#community-summary').textContent = snapshots ? `${snapshots} channel${snapshots===1?'':'s'} showing dated snapshots. See each source and check time below.` : 'Public channel figures · Check times and source links below · Up to 5 minutes cached';
        document.querySelector('#social-posts').innerHTML = items.filter(c => c.posts ? .length).map(c => `<article class="post-group"><h4>${escape(c.name)}</h4>${c.posts.map(p=>`<a href="${safe(p.url)}" target="_blank" rel="noopener">${escape(p.title)}</a>`).join('')}<small>${c.postsStatus==='public'?'Public links checked':'Selected links, checked'} ${escape(stamp(c.postsCheckedAt||c.checkedAt))}</small></article>`).join('');
    }

    function feed(id, data, kind) {
        document.querySelector('#' + id).innerHTML = data.items.map(p => `<a class="journal-card" href="${safe(p.url)}" target="_blank" rel="noopener">${p.image?`<div class="journal-image"><img src="${safe(p.image)}" alt="" loading="lazy"></div>`:''}<div class="journal-card-copy"><span class="kicker">${kind==='journal'?'MOHA MUSHKIL · INDRAJIT LAHIRI':'FOODKA SERIES · YOUTUBE'}</span><h3>${escape(p.title)}</h3><time datetime="${escape(p.publishedAt)}">${escape(date(p.publishedAt))}</time><span class="text-link">${kind==='journal'?'Read the story':'Watch on YouTube'}</span></div></a>`).join('');
        document.querySelector('#' + (kind === 'journal' ? 'journal-freshness' : 'video-freshness')).textContent = `${data.status==='snapshot'?'Dated snapshot':'Public feed checked'} · ${stamp(data.checkedAt)} · ${kind==='journal'?'Up to 30 minutes cached':'Up to 5 minutes cached'}`;
    }
    async function get(path) {
        const r = await fetch(path, {
            cache: 'no-store',
            signal: AbortSignal.timeout(13000)
        });
        if (!r.ok) throw Error('Source unavailable');
        return r.json()
    }
    async function refresh() {
        if (busy) return;
        busy = true;
        const button = document.querySelector('#refresh-feeds');
        button.disabled = true;
        button.textContent = 'Checking sources…';
        const results = await Promise.allSettled([get('/feeds/community.json').then(d => channels(d.channels)), get('/feeds/journal.json').then(d => feed('journal-items', d, 'journal')), get('/feeds/videos.json').then(d => feed('video-items', d, 'videos'))]);
        const failed = results.some(r => r.status === 'rejected');
        document.querySelector('#refresh-status').textContent = failed ? 'Some public sources could not be checked. Dated snapshots remain visible. Try refreshing later.' : 'Public checks complete. Each figure and feed shows its own check time. Public pages may be rounded or delayed; dated snapshots appear if a source is unavailable. Checks use up to five minutes of cached data; journal up to 30 minutes.';
        button.disabled = false;
        button.textContent = 'Refresh public updates';
        busy = false;
    }
    (async () => {
        try {
            const s = await get('/snapshot.json');
            channels(s.channels);
            feed('journal-items', {
                items: s.journal,
                status: 'snapshot',
                checkedAt: s.checkedAt
            }, 'journal');
            feed('video-items', {
                items: s.videos,
                status: 'snapshot',
                checkedAt: s.checkedAt
            }, 'videos')
        } catch {}
        refresh()
    })();
    document.querySelector('#refresh-feeds').onclick = refresh;
    setInterval(() => {
        if (!document.hidden) refresh()
    }, 300000);
})();
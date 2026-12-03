(() => {
    const dialog = document.querySelector('#site-search-dialog');
    if (!dialog) return;
    const esc = s => String(s ? ? '').replace(/[&<>"']/g, c => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    }[c]));
    let index;
    const load = () => index ? ? = fetch('/search-index.json', {
        cache: 'no-cache'
    }).then(r => {
        if (!r.ok) throw Error('Search unavailable');
        return r.json()
    }).catch(e => {
        index = null;
        throw e
    });

    function snippet(item, query) {
        const text = item.text || '';
        const first = foodkaSearchNormalize(query).split(' ').find(w => text.toLowerCase().includes(w));
        const at = first ? text.toLowerCase().indexOf(first) : 0;
        const start = Math.max(0, at - 55);
        return (start ? '…' : '') + text.slice(start, start + 190) + (text.length > start + 190 ? '…' : '');
    }
    async function render(input) {
        const target = document.getElementById(input.dataset.results);
        const query = input.value.trim();
        if (!query) {
            target.innerHTML = '<p class="search-help">Try “cloud kitchen”, “brand films”, “Picnic” or “careers”. Search covers this website’s public pages, FAQs and course curriculum.</p>';
            return;
        }
        target.innerHTML = '<p role="status">Searching Foodka…</p>';
        try {
            const data = await load();
            if (query !== input.value.trim()) return;
            const results = searchFoodkaIndex(data.items, query);
            target.innerHTML = `<p class="search-result-count">${results.length?results.length+' '+(results.length===1?'result':'results'):'No matching results'} for <strong>${esc(query)}</strong></p>` + (results.length ? '<ol>' + results.map(r => `<li><a href="${esc(r.url)}"><span class="kicker">${esc(r.category)}</span><h3>${esc(r.title)}</h3><p>${esc(snippet(r,query))}</p></a></li>`).join('') + '</ol>' : '<p>Try a shorter phrase or another term. For help, <a class="text-link" href="mailto:foodkaseries@gmail.com">contact Foodka</a>.</p>');
        } catch {
            target.innerHTML = '<p>Search is temporarily unavailable. <a class="text-link" href="/ecosystem">Browse the Foodka sections</a> or try again.</p>';
        }
    }
    document.querySelectorAll('[data-open-search]').forEach(button => button.addEventListener('click', () => {
        document.querySelector('header nav') ? .classList.remove('open');
        document.querySelector('.menu') ? .setAttribute('aria-expanded', 'false');
        dialog.showModal();
        const input = dialog.querySelector('input');
        input.focus();
        render(input);
    }));
    document.querySelector('#close-site-search').onclick = () => dialog.close();
    dialog.addEventListener('click', e => {
        if (e.target === dialog) dialog.close()
    });
    document.querySelectorAll('.site-search-input').forEach(input => {
        let timer;
        input.addEventListener('input', () => {
            clearTimeout(timer);
            timer = setTimeout(() => render(input), 120)
        });
        input.closest('form').addEventListener('submit', e => {
            e.preventDefault();
            clearTimeout(timer);
            if (input.id === 'page-search-input') {
                const u = new URL(location.href);
                input.value.trim() ? u.searchParams.set('q', input.value.trim()) : u.searchParams.delete('q');
                history.replaceState(null, '', u.pathname + u.search + u.hash)
            }
            render(input)
        });
        if (input.id === 'page-search-input') {
            input.value = new URLSearchParams(location.search).get('q') ? .slice(0, 120) || '';
            render(input);
        }
    });
    dialog.querySelector('.site-search-results').addEventListener('click', e => {
        if (e.target.closest('a')) dialog.close()
    });
})();
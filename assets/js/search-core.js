function foodkaSearchNormalize(value) {
    return String(value || '').normalize('NFKD').replace(/[\u0300-\u036f]/g, '').toLowerCase().replace(/[^\p{L}\p{N}\s]/gu, ' ').replace(/\s+/g, ' ').trim();
}

function searchFoodkaIndex(items, query, limit = 12) {
    const q = foodkaSearchNormalize(query).slice(0, 120);
    if (!q) return [];
    const words = q.split(' ').slice(0, 8);
    return items.map((item, order) => {
        const title = foodkaSearchNormalize(item.title),
            text = foodkaSearchNormalize(item.text),
            haystack = title + ' ' + text + ' ' + foodkaSearchNormalize(item.category) + ' ' + foodkaSearchNormalize(item.keywords);
        if (!words.every(word => haystack.includes(word))) return null;
        let score = words.reduce((n, word) => n + (title.includes(word) ? 10 : 1), 0);
        if (title.includes(q)) score += 25;
        if (title.startsWith(q)) score += 10;
        if (item.kind === 'page') score += 5;
        return { ...item,
            score,
            order
        };
    }).filter(Boolean).sort((a, b) => b.score - a.score || a.order - b.order).slice(0, limit);
}
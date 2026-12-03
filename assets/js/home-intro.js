function bindHomeIntroduction() {
    if (typeof window === 'undefined') return;
    const frame = document.querySelector('#foodka-intro-player');
    if (!frame) return;
    const button = document.querySelector('#foodka-intro-play'),
        status = document.querySelector('#foodka-intro-status');
    let player, ready = false;
    const play = () => {
        if (!ready) {
            status.textContent = 'The introduction is loading. You can also watch it on YouTube.';
            return;
        }
        player.unMute();
        player.setVolume(100);
        player.playVideo();
    };
    button.onclick = play;
    const create = () => {
        if (player) return;
        player = new window.YT.Player('foodka-intro-player', {
            events: {
                onReady: event => {
                    ready = true;
                    player = event.target;
                    play();
                },
                onAutoplayBlocked: () => {
                    button.hidden = false;
                    status.textContent = '';
                },
                onStateChange: event => {
                    if (event.data === 1) {
                        button.hidden = true;
                        status.textContent = '';
                    } else if (event.data === 2) {
                        status.textContent = '';
                    } else if (event.data === 0) {
                        button.hidden = false;
                        button.textContent = 'Watch the introduction again';
                        status.textContent = '';
                    }
                },
                onError: () => {
                    button.hidden = true;
                    status.textContent = 'The embedded player is unavailable. Use Watch on YouTube to open the introduction.';
                }
            }
        });
    };
    if (window.YT ? .Player) create();
    else {
        const previous = window.onYouTubeIframeAPIReady;
        window.onYouTubeIframeAPIReady = () => {
            if (typeof previous === 'function') previous();
            create();
        };
        if (!document.querySelector('script[data-foodka-youtube-api]')) {
            const script = document.createElement('script');
            script.src = 'https://www.youtube.com/iframe_api';
            script.async = true;
            script.dataset.foodkaYoutubeApi = 'true';
            script.onerror = () => {
                status.textContent = 'The video player could not load. Use Watch on YouTube to open the introduction.';
                button.hidden = true;
            };
            document.head.appendChild(script);
        }
    }
}
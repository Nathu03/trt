/* TRT Tamil Olli: theme behaviour. No dependencies. */
(function () {
  'use strict';

  const $ = (selector, root = document) => root.querySelector(selector);
  const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));

  // Storage can throw in private windows or when cookies are blocked.
  const store = {
    get(key, fallback) {
      try {
        const value = JSON.parse(localStorage.getItem(key));
        return value === null ? fallback : value;
      } catch (e) {
        return fallback;
      }
    },
    set(key, value) {
      try {
        localStorage.setItem(key, JSON.stringify(value));
        return true;
      } catch (e) {
        return false;
      }
    },
  };

  const apiUrl = (path, params) => {
    // With plain permalinks the REST base already contains "?rest_route=".
    const base = window.TRT.rest + path;
    return params ? base + (base.includes('?') ? '&' : '?') + new URLSearchParams(params) : base;
  };

  let toastTimer;
  const toast = (text) => {
    const box = $('[data-toast]');
    box.textContent = text;
    box.classList.add('is-visible');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => box.classList.remove('is-visible'), 2600);
  };

  /* Dialogs: menu and search */
  $$('[data-open]').forEach((button) => {
    button.addEventListener('click', () => {
      const dialog = document.getElementById(button.dataset.open);
      dialog.showModal();
      const input = $('input', dialog);
      if (input) input.focus();
    });
  });
  $$('dialog').forEach((dialog) => {
    dialog.addEventListener('click', (event) => {
      if (event.target === dialog || event.target.closest('[data-close]')) dialog.close();
    });
  });

  /* Dark mode */
  const themeToggle = $('[data-theme-toggle]');
  const showTheme = () => themeToggle.setAttribute('aria-pressed', document.documentElement.dataset.theme === 'dark');
  themeToggle.addEventListener('click', () => {
    const theme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
    document.documentElement.dataset.theme = theme;
    try { localStorage.setItem('trt-theme', theme); } catch (e) { /* lasts for this page only */ }
    showTheme();
  });
  showTheme();

  /* Relative times for articles under a week old */
  $$('time[datetime]').forEach((element) => {
    const minutes = Math.floor((Date.now() - new Date(element.dateTime)) / 60000);
    if (!(minutes >= 0 && minutes < 7 * 24 * 60)) return;
    element.title = element.textContent;
    if (minutes < 1) element.textContent = 'இப்போது';
    else if (minutes < 60) element.textContent = `${minutes} நிமிடங்களுக்கு முன்`;
    else if (minutes < 24 * 60) element.textContent = `${Math.floor(minutes / 60)} மணி நேரத்திற்கு முன்`;
    else element.textContent = `${Math.floor(minutes / 1440)} நாட்களுக்கு முன்`;
  });

  /* Headline ticker */
  const ticker = $('[data-ticker]');
  const tickerPause = $('[data-ticker-pause]');
  if (ticker && tickerPause) {
    const items = $$('li', ticker);
    let index = 0;
    let paused = matchMedia('(prefers-reduced-motion: reduce)').matches;
    let hovering = false;
    const showPaused = () => {
      tickerPause.setAttribute('aria-pressed', paused);
      tickerPause.setAttribute('aria-label', paused ? 'தொடர்' : 'நிறுத்து');
    };
    tickerPause.addEventListener('click', () => { paused = !paused; showPaused(); });
    ticker.addEventListener('mouseenter', () => { hovering = true; });
    ticker.addEventListener('mouseleave', () => { hovering = false; });
    showPaused();
    setInterval(() => {
      if (paused || hovering || document.hidden || ticker.contains(document.activeElement)) return;
      items[index].hidden = true;
      index = (index + 1) % items.length;
      items[index].hidden = false;
    }, 5000);
  }

  /* Live search */
  const liveInput = $('#live-search');
  const liveResults = $('[data-live-results]');
  let searchTimer;
  let searchRequest;
  const message = (text) => {
    const p = document.createElement('p');
    p.textContent = text;
    liveResults.replaceChildren(p);
  };
  liveInput.addEventListener('input', () => {
    clearTimeout(searchTimer);
    if (searchRequest) searchRequest.abort();
    const term = liveInput.value.trim();
    if (term.length < 2) {
      liveResults.replaceChildren();
      return;
    }
    searchTimer = setTimeout(async () => {
      searchRequest = new AbortController();
      try {
        const response = await fetch(apiUrl('search', { s: term, per_page: 6, content: 0 }), { signal: searchRequest.signal });
        if (!response.ok) throw new Error(response.status);
        const data = await response.json();
        if (!data.items.length) {
          message('பொருத்தமான செய்திகள் இல்லை');
          return;
        }
        liveResults.replaceChildren(...data.items.map((item) => {
          const link = document.createElement('a');
          const image = document.createElement('img');
          const title = document.createElement('span');
          link.href = item.url;
          image.src = item.image_card;
          image.alt = '';
          title.textContent = item.title;
          link.append(image, title);
          return link;
        }));
      } catch (error) {
        if (error.name !== 'AbortError') message('உடனடித் தேடல் வேலை செய்யவில்லை. "தேடு" பொத்தானை அழுத்தவும்.');
      }
    }, 250);
  });

  /* Saved articles */
  const SAVED = 'trt-saved';
  const getSaved = () => {
    const saved = store.get(SAVED, []);
    return Array.isArray(saved) ? saved : [];
  };
  const showSaved = () => {
    const ids = getSaved().map((item) => item.id);
    $$('[data-save]').forEach((button) => {
      const saved = ids.includes(JSON.parse(button.dataset.save).id);
      button.setAttribute('aria-pressed', saved);
      const label = $('span', button);
      if (label) label.textContent = saved ? 'சேமிக்கப்பட்டது' : 'சேமி';
    });
    $$('[data-saved-count]').forEach((badge) => {
      badge.hidden = !ids.length;
      badge.textContent = ids.length;
    });
  };

  const savedList = $('[data-saved-list]');
  const renderSavedList = () => {
    if (!savedList) return;
    const saved = getSaved();
    $('[data-saved-empty]').hidden = saved.length > 0;
    savedList.replaceChildren(...saved.map((item) => {
      const card = document.createElement('article');
      card.className = 'card card-stack';
      card.innerHTML = '<a class="card-image" tabindex="-1" aria-hidden="true"><img alt="" width="640" height="360" loading="lazy"></a>'
        + '<div class="card-body"><span class="card-category"></span><h2 class="card-title"><a></a></h2>'
        + '<div class="card-meta"><button type="button" class="text-button">நீக்கு</button></div></div>';
      // Only same-site links are ever saved; ignore anything else found in storage.
      const url = new URL(item.url, location.href);
      const href = url.origin === location.origin ? url.href : '/';
      $('.card-image', card).href = href;
      $('.card-title a', card).href = href;
      $('.card-title a', card).textContent = item.title;
      $('img', card).src = item.image;
      $('.card-category', card).textContent = item.category;
      const remove = $('button', card);
      remove.setAttribute('aria-label', `நீக்கு: ${item.title}`);
      remove.addEventListener('click', () => {
        store.set(SAVED, getSaved().filter((other) => other.id !== item.id));
        showSaved();
        renderSavedList();
        toast('நீக்கப்பட்டது');
      });
      return card;
    }));
  };

  document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-save]');
    if (!button) return;
    const item = JSON.parse(button.dataset.save);
    const saved = getSaved();
    const exists = saved.some((other) => other.id === item.id);
    const next = exists ? saved.filter((other) => other.id !== item.id) : [item, ...saved].slice(0, 100);
    if (store.set(SAVED, next)) toast(exists ? 'நீக்கப்பட்டது' : 'சேமிக்கப்பட்டது');
    else toast('இந்த உலாவியில் சேமிக்க முடியவில்லை');
    showSaved();
  });
  addEventListener('storage', (event) => {
    if (event.key === SAVED) { showSaved(); renderSavedList(); }
  });
  showSaved();
  renderSavedList();

  /* Listen: read headlines or an article aloud with the device's Tamil voice */
  if ('speechSynthesis' in window) {
    const speech = window.speechSynthesis;
    let active = null;
    let run = 0;

    const stop = () => {
      run += 1;
      speech.cancel();
      if (!active) return;
      active.button.classList.remove('is-playing');
      const label = $('[data-label]', active.button);
      label.textContent = label.dataset.label;
      active = null;
    };

    // Voices load late in some browsers.
    const tamilVoice = () => new Promise((resolve) => {
      const find = () => speech.getVoices().find((voice) => /^ta\b/i.test(voice.lang.replace('_', '-')));
      if (speech.getVoices().length) { resolve(find()); return; }
      const timer = setTimeout(() => resolve(find()), 1500);
      speech.addEventListener('voiceschanged', () => { clearTimeout(timer); resolve(find()); }, { once: true });
    });

    const play = async (button, parts, onPart) => {
      stop();
      const current = run;
      const voice = await tamilVoice();
      if (current !== run) return;
      if (!voice) {
        toast('இந்தச் சாதனத்தில் தமிழ்க் குரல் இல்லை. சாதன அமைப்புகளில் அதை நிறுவவும்.');
        return;
      }
      active = { button };
      button.classList.add('is-playing');
      $('[data-label]', button).textContent = 'நிறுத்து';
      const next = (index) => {
        if (current !== run) return;
        if (index >= parts.length) { stop(); return; }
        if (onPart) onPart(index);
        const utterance = new SpeechSynthesisUtterance(parts[index]);
        utterance.voice = voice;
        utterance.lang = voice.lang;
        utterance.onend = () => next(index + 1);
        utterance.onerror = () => { if (current === run) stop(); };
        speech.speak(utterance);
      };
      next(0);
    };

    const strip = $('[data-listen-strip]');
    if (strip) {
      const titles = JSON.parse($('[data-headlines]', strip).textContent);
      strip.hidden = false;
      $('button', strip).addEventListener('click', (event) => {
        if (active) { stop(); return; }
        play(event.currentTarget, titles, (index) => { $('[data-listen-now]', strip).textContent = titles[index]; });
      });
    }

    const listenArticle = $('[data-listen-article]');
    if (listenArticle) {
      listenArticle.hidden = false;
      listenArticle.addEventListener('click', () => {
        if (active) { stop(); return; }
        // Sentence-sized parts: Chrome cuts off long utterances.
        const text = $$('h1, .standfirst, [data-article-body] :is(p, h2, h3, h4, li)', $('.article'))
          .filter((element) => !element.closest('form'))
          .map((element) => element.textContent.trim());
        play(listenArticle, text.flatMap((block) => block.split(/(?<=[.!?])\s+/)).filter(Boolean));
      });
    }
    addEventListener('pagehide', stop);
  }

  /* Article page */
  const article = $('[data-article-id]');
  if (!article) return;
  const body = $('[data-article-body]');

  // Count the read once per tab session.
  const viewKey = `trt-viewed-${article.dataset.articleId}`;
  let counted = false;
  try { counted = sessionStorage.getItem(viewKey); sessionStorage.setItem(viewKey, '1'); } catch (e) { /* the server also limits repeats */ }
  if (!counted) fetch(apiUrl(`view/${article.dataset.articleId}`), { method: 'POST', keepalive: true }).catch(() => {});

  // Reading progress
  const progress = $('[data-reading-progress]');
  const updateProgress = () => {
    const box = body.getBoundingClientRect();
    const read = (innerHeight - box.top) / box.height;
    progress.style.transform = `scaleX(${Math.min(1, Math.max(0, read))})`;
  };
  addEventListener('scroll', updateProgress, { passive: true });
  addEventListener('resize', updateProgress);
  updateProgress();

  // Text size
  const SIZE = 'trt-text-size';
  let size = Number(store.get(SIZE, 0)) || 0;
  const applySize = () => {
    size = Math.min(3, Math.max(-1, size));
    body.style.setProperty('--text-scale', 1 + size * 0.12);
    $('[data-text-size="-1"]').disabled = size === -1;
    $('[data-text-size="1"]').disabled = size === 3;
  };
  $$('[data-text-size]').forEach((button) => button.addEventListener('click', () => {
    size += Number(button.dataset.textSize);
    applySize();
    store.set(SIZE, size);
  }));
  applySize();

  // Sharing
  $('[data-copy-link]').addEventListener('click', async () => {
    try {
      await navigator.clipboard.writeText(location.href);
      toast('இணைப்பு நகலெடுக்கப்பட்டது');
    } catch (e) {
      prompt('இந்த இணைப்பை நகலெடுக்கவும்:', location.href);
    }
  });
  const nativeShare = $('[data-native-share]');
  if (navigator.share) {
    nativeShare.hidden = false;
    nativeShare.addEventListener('click', () => {
      navigator.share({ title: $('h1', article).textContent, url: location.href }).catch(() => {});
    });
  }
})();

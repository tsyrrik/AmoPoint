(function () {
  // Set window.AMOPOINT_TRACK_ENDPOINT before loading this file to send events to another host.
  const ENDPOINT = (window.AMOPOINT_TRACK_ENDPOINT) || '/api/track';

  function send() {
    const payload = {
      page_url:   location.href,
      referrer:   document.referrer || null,
      user_agent: navigator.userAgent,
      language:   navigator.language,
      screen:     window.screen ? (screen.width + 'x' + screen.height) : null,
    };

    const blob = new Blob([JSON.stringify(payload)], { type: 'application/json' });

    if (navigator.sendBeacon && navigator.sendBeacon(ENDPOINT, blob)) return;

    fetch(ENDPOINT, {
      method:    'POST',
      headers:   { 'Content-Type': 'application/json' },
      body:      JSON.stringify(payload),
      keepalive: true,
      mode:      'cors',
    }).catch(() => {});
  }

  if (document.readyState === 'complete' || document.readyState === 'interactive') {
    send();
  } else {
    document.addEventListener('DOMContentLoaded', send, { once: true });
  }
})();

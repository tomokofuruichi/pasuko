// 360px以下のレイアウト崩れ対策
// 参考記事：https://zenn.dev/tak_dcxi/articles/690caf6e9c4e26
!(function () {
  const viewport = document.querySelector('meta[name="viewport"]');

  function switchViewport() {
    const value =
      window.outerWidth > 360 ?
      "width=device-width,initial-scale=1" :
      "width=360";
    if (viewport.getAttribute("content") !== value) {
      viewport.setAttribute("content", value);
    }
  }
  addEventListener("resize", switchViewport, false);
  switchViewport();
})();

// スムーススクロール（ページ内リンク用）
document.addEventListener('DOMContentLoaded', () => {
  const links = document.querySelectorAll('a[href^="#"]');

  links.forEach(link => {
    link.addEventListener('click', (e) => {
      const href = link.getAttribute('href');

      // #のみの場合はページトップへ
      if (href === '#') {
        e.preventDefault();
        window.scrollTo({
          top: 0,
          behavior: 'smooth'
        });
        return;
      }

      // #付きの要素がある場合
      const target = document.querySelector(href);
      if (target) {
        e.preventDefault();
        const targetPosition = target.getBoundingClientRect().top + window.scrollY;
        window.scrollTo({
          top: targetPosition,
          behavior: 'smooth'
        });
      }
    });
  });
});

// 追従バナー：ヒーロー＋先頭CTAを通過後に表示、.p-closing が見えたら非表示（下にスクロールしても閉じたまま）
document.addEventListener('DOMContentLoaded', () => {
  const floatingBanner = document.querySelector('#js-floating-banner');
  const firstCta = document.querySelector('#cta-primary');
  const closing = document.querySelector('.p-closing');

  if (!floatingBanner || !firstCta || !closing) return;

  let ticking = false;

  function updateFloatingBanner() {
    ticking = false;
    const ctaRect = firstCta.getBoundingClientRect();
    const passedFirstCta = ctaRect.bottom < 0;

    const closingRect = closing.getBoundingClientRect();
    const closingInView = closingRect.top < window.innerHeight;

    const show = passedFirstCta && !closingInView;

    floatingBanner.classList.toggle('is-visible', show);
    floatingBanner.setAttribute('aria-hidden', show ? 'false' : 'true');
  }

  function onScrollOrResize() {
    if (!ticking) {
      ticking = true;
      requestAnimationFrame(updateFloatingBanner);
    }
  }

  updateFloatingBanner();
  window.addEventListener('scroll', onScrollOrResize, { passive: true });
  window.addEventListener('resize', onScrollOrResize, { passive: true });
});

// FAQ アコーディオン（スムーズ開閉・max-height トランジション）
document.addEventListener('DOMContentLoaded', () => {
  const items = document.querySelectorAll('.p-faq__item');
  if (!items.length) return;

  items.forEach((item) => {
    const trigger = item.querySelector('.p-faq__trigger');
    const panel = item.querySelector('.p-faq__panel');
    if (!trigger || !panel) return;

    panel.style.maxHeight = '0px';
    panel.setAttribute('aria-hidden', 'true');

    trigger.addEventListener('click', () => {
      const willOpen = !item.classList.contains('is-open');

      item.classList.toggle('is-open', willOpen);
      trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');

      if (willOpen) {
        panel.setAttribute('aria-hidden', 'false');
        panel.style.maxHeight = '0px';
        requestAnimationFrame(() => {
          panel.style.maxHeight = `${panel.scrollHeight}px`;
        });
      } else {
        panel.style.maxHeight = `${panel.scrollHeight}px`;
        requestAnimationFrame(() => {
          panel.style.maxHeight = '0px';
        });
        panel.addEventListener(
          'transitionend',
          function onTe(e) {
            if (e.propertyName !== 'max-height') return;
            if (item.classList.contains('is-open')) return;
            panel.setAttribute('aria-hidden', 'true');
          },
          { once: true }
        );
      }
    });
  });

  let resizeTimer;
  window.addEventListener('resize', () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(() => {
      document.querySelectorAll('.p-faq__item.is-open .p-faq__panel').forEach((p) => {
        p.style.maxHeight = `${p.scrollHeight}px`;
      });
    }, 100);
  });
});

// お問い合わせ：メールまたは電話のどちらか必須（送信前のクライアント側チェック）
document.addEventListener('DOMContentLoaded', () => {
  const form = document.querySelector('#contact-form');
  if (!form) return;

  const email = form.querySelector('#contact-email');
  const tel = form.querySelector('#contact-tel');
  const err = form.querySelector('#contact-error');
  const success = form.querySelector('#contact-success');
  if (!email || !tel || !err) return;

  const params = new URLSearchParams(window.location.search);
  const contact = params.get('contact');

  if (contact === 'ok') {
    form.classList.remove('is-error');
    form.classList.add('is-success');
    err.textContent = '';
    form.reset();
    const path = window.location.pathname;
    const hash = window.location.hash || '#contact-heading';
    window.history.replaceState(null, '', `${path}${hash}`);
  }

  if (contact === 'err') {
    form.classList.remove('is-success');
    form.classList.add('is-error');
    const reason = params.get('reason') || '';
    const messages = {
      required: 'メールアドレスまたは電話番号のどちらかを入力してください。',
      email: 'メールアドレスの形式をご確認ください。',
      tel: '電話番号の形式をご確認ください。',
      name: 'お名前が長すぎます。',
      send: '送信に失敗しました。時間をおいて再度お試しください。',
      config: 'フォームの設定が完了していません。管理者にお問い合わせください。',
    };
    err.textContent = messages[reason] || '送信できませんでした。入力内容をご確認ください。';
    const path = window.location.pathname;
    const hash = window.location.hash || '#contact-heading';
    window.history.replaceState(null, '', `${path}${hash}`);
  }

  form.addEventListener('submit', (e) => {
    form.classList.remove('is-error', 'is-success');
    err.textContent = '';

    const okEmail = email.value.trim().length > 0;
    const okTel = tel.value.trim().length > 0;
    if (okEmail || okTel) return;

    e.preventDefault();
    form.classList.add('is-error');
    err.textContent = 'メールアドレスまたは電話番号のどちらかを入力してください。';
  });
});
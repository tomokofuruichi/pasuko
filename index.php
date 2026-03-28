<?php
declare(strict_types=1);
session_start();
mb_internal_encoding('UTF-8');

if (empty($_SESSION['contact_csrf_token'])) {
    $_SESSION['contact_csrf_token'] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION['contact_csrf_token'];

$contactSuccess = !empty($_SESSION['contact_success']);
$contactGlobalError = (string) ($_SESSION['contact_global_error'] ?? '');
$fieldErrors = $_SESSION['contact_field_errors'] ?? [];
if (!is_array($fieldErrors)) {
    $fieldErrors = [];
}
$old = $_SESSION['contact_old_input'] ?? [];
if (!is_array($old)) {
    $old = [];
}

if ($contactSuccess) {
    unset($_SESSION['contact_success']);
}
unset($_SESSION['contact_global_error'], $_SESSION['contact_field_errors'], $_SESSION['contact_old_input']);

/**
 * @param array<string, string> $fieldErrors
 */
function contact_field_error(array $fieldErrors, string $key): string
{
    return isset($fieldErrors[$key]) ? (string) $fieldErrors[$key] : '';
}

function h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

$oldName = (string) ($old['name'] ?? '');
$oldEmail = (string) ($old['email'] ?? '');
$oldTel = (string) ($old['tel'] ?? '');

$errName = contact_field_error($fieldErrors, 'name');
$errEmail = contact_field_error($fieldErrors, 'email');
$errTel = contact_field_error($fieldErrors, 'tel');

$formClass = 'p-contact__form';
if ($contactSuccess) {
    $formClass .= ' is-success';
} elseif ($contactGlobalError !== '' || $fieldErrors !== []) {
    $formClass .= ' is-error';
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex">
  <title>株式会社パスコ｜採用情報</title>
  <meta name="description" content="株式会社パスコの採用ランディングページです。">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="./css/style.css">
</head>

<body>
  <div class="l-bg" aria-hidden="true"></div>

  <main class="l-main">
    <section class="p-hero" aria-labelledby="hero-title">
      <div class="p-hero__stack">
        <div class="p-hero__bg" aria-hidden="true">
          <img src="./img/hero_bg.webp" width="550" height="550" alt="" decoding="async">
        </div>
        <div class="p-hero__inner">
          <h1 class="p-hero__brand">
            <img class="p-hero__logo" src="./img/logo.webp" width="200" height="80" alt="パスコ株式会社" decoding="async">
          </h1>
          <h2 id="hero-title" class="p-hero__heading">
            <img class="p-hero__title-img" src="./img/hero_title.webp" width="340" height="200" alt="ただの好きで終わらせない"
              decoding="async">
          </h2>
          <p class="p-hero__lead">「メカが好き」「電車が好き」。<br>あなたの「好き」が、<br>一生モノの技術になります。</p>
        </div>
      </div>
      <div class="c-passion-marquee" aria-hidden="true">
        <div class="c-passion-marquee__viewport">
          <div class="c-passion-marquee__track">
            <div class="c-passion-marquee__chunk">
              <img class="c-passion-marquee__img" src="./img/follow-your-passion01.webp" width="200" height="80" alt=""
                decoding="async">
              <img class="c-passion-marquee__img" src="./img/follow-your-passion01.webp" width="200" height="80" alt=""
                decoding="async">
              <img class="c-passion-marquee__img" src="./img/follow-your-passion01.webp" width="200" height="80" alt=""
                decoding="async">
              <img class="c-passion-marquee__img" src="./img/follow-your-passion01.webp" width="200" height="80" alt=""
                decoding="async">
            </div>
            <div class="c-passion-marquee__chunk">
              <img class="c-passion-marquee__img" src="./img/follow-your-passion01.webp" width="200" height="80" alt=""
                decoding="async">
              <img class="c-passion-marquee__img" src="./img/follow-your-passion01.webp" width="200" height="80" alt=""
                decoding="async">
              <img class="c-passion-marquee__img" src="./img/follow-your-passion01.webp" width="200" height="80" alt=""
                decoding="async">
              <img class="c-passion-marquee__img" src="./img/follow-your-passion01.webp" width="200" height="80" alt=""
                decoding="async">
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- CTA -->
    <section class="p-cta" id="cta-primary" aria-labelledby="cta-heading">
      <div class="p-cta__inner">
        <div class="p-cta__badge">
          <img class="p-cta__badge-img" src="./img/cta01.webp" width="80" height="88" alt="" decoding="async">
        </div>
        <h2 id="cta-heading" class="p-cta__heading">その<span class="p-cta__accent">探求心</span>、活かしてみませんか。</h2>
        <a href="#contact-form" class="p-cta__btn">
          <span class="p-cta__btn-label">カジュアル面談を予約する</span>
          <span class="p-cta__btn-icon" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="16" viewBox="0 0 11 16" fill="none">
              <path d="M0.644135 0.764893L8.85622 7.68033L0.644135 14.5958" stroke="#fff" stroke-width="2" />
            </svg>
          </span>
        </a>
      </div>
    </section>
    <!-- ターゲット -->
    <section class="p-target" aria-labelledby="target-heading">
      <div class="p-target__stack">
        <div class="p-target__bg" aria-hidden="true">
          <img src="./img/target_bg01.webp" width="550" height="550" alt="" decoding="async">
        </div>
        <div class="p-target__inner">
          <h2 id="target-heading" class="p-target__heading">こんな<span>「想い」</span><br>を持っている方へ</h2>
          <ul class="p-target__list">
            <li class="p-target__item">
              <span class="p-target__icon" aria-hidden="true">
                <img class="p-target__icon-img" src="./img/target02.svg" width="18" height="18" alt="">
              </span>
              <p class="p-target__item-text">モノがどう動いているのか、その仕組みを知れば知るほど、ついワクワクしてしまう。</p>
            </li>
            <li class="p-target__item">
              <span class="p-target__icon" aria-hidden="true">
                <img class="p-target__icon-img" src="./img/target02.svg" width="18" height="18" alt="">
              </span>
              <p class="p-target__item-text">ひとつのモノの仕組みに向き合い、黙々と没頭する時間が好きだ。</p>
            </li>
            <li class="p-target__item">
              <span class="p-target__icon" aria-hidden="true">
                <img class="p-target__icon-img" src="./img/target02.svg" width="18" height="18" alt="">
              </span>
              <p class="p-target__item-text">「スケールが大きくて、なくならないモノに携わりたい」と密かに想いを抱いている。</p>
            </li>
            <li class="p-target__item">
              <span class="p-target__icon" aria-hidden="true">
                <img class="p-target__icon-img" src="./img/target02.svg" width="18" height="18" alt="">
              </span>
              <p class="p-target__item-text">変わりゆく世の中のインフラの最先端に関わりたい。</p>
            </li>
          </ul>
        </div>
      </div>
      <div class="p-target__bg-bottom" aria-hidden="true">
        <img src="./img/target_bg02.webp" width="550" height="550" alt="" decoding="async">
      </div>
    </section>
    <!-- Benefit -->
    <section class="p-benefits" aria-labelledby="benefits-heading">
      <div class="p-benefits__intro">
        <div class="p-benefits__bubble">
          <img class="p-benefits__bubble-shape" src="./img/benefits00.webp" width="335" height="240" alt=""
            decoding="async" aria-hidden="true">
          <div class="p-benefits__bubble-text">
            <p class="p-benefits__bubble-line">その<span class="p-benefits__bubble-u">「想い」</span><br><span
                class="p-benefits__bubble-u">活かせる環境</span><br>があります。</p>
          </div>
        </div>
        <div class="p-benefits__head">
          <h2 id="benefits-heading" class="p-benefits__title">
            <span class="p-benefits__title-accent">パスコの仲間</span><span class="p-benefits__title-part">になると</span>
          </h2>
        </div>
      </div>
      <div class="p-benefits__body">
        <div class="p-benefits__body-stack">
          <div class="p-benefits__pattern" aria-hidden="true">
            <img class="p-benefits__pattern-img" src="./img/benefits_bg.webp" width="550" height="800" alt=""
              decoding="async">
          </div>
          <div class="p-benefits__body-inner">
            <ul class="p-benefits__list">
              <li class="p-benefits__item">
                <div class="p-benefits__visual">
                  <img class="p-benefits__illust-img" src="./img/benefits01.webp" width="340" height="400"
                    alt="あなたが引いた線が、何万人もの生活を変えていく仕事の内容を示すイラスト" decoding="async">
                </div>
              </li>
              <li class="p-benefits__item">
                <div class="p-benefits__visual">
                  <img class="p-benefits__illust-img" src="./img/benefits02.webp" width="340" height="400"
                    alt="無理のないスケジュールでじっくり図面と向き合える働き方を示すイラスト" decoding="async">
                </div>
              </li>
              <li class="p-benefits__item">
                <div class="p-benefits__visual">
                  <img class="p-benefits__illust-img" src="./img/benefits03.webp" width="340" height="400"
                    alt="ベテラン職人の完全OJTで基礎からプロの技術を習得できることを示すイラスト" decoding="async">
                </div>
              </li>
              <li class="p-benefits__item">
                <div class="p-benefits__visual">
                  <img class="p-benefits__illust-img" src="./img/benefits04.webp" width="340" height="400"
                    alt="GWや正月など長期休暇で趣味の時間もたっぷり取れることを示すイラスト" decoding="async">
                </div>
              </li>
            </ul>
          </div>
        </div>
      </div>
      <div class="c-passion-marquee" aria-hidden="true">
        <div class="c-passion-marquee__viewport">
          <div class="c-passion-marquee__track">
            <div class="c-passion-marquee__chunk">
              <img class="c-passion-marquee__img" src="./img/follow-your-passion02.webp" width="200" height="80" alt=""
                decoding="async">
              <img class="c-passion-marquee__img" src="./img/follow-your-passion02.webp" width="200" height="80" alt=""
                decoding="async">
              <img class="c-passion-marquee__img" src="./img/follow-your-passion02.webp" width="200" height="80" alt=""
                decoding="async">
              <img class="c-passion-marquee__img" src="./img/follow-your-passion02.webp" width="200" height="80" alt=""
                decoding="async">
            </div>
            <div class="c-passion-marquee__chunk">
              <img class="c-passion-marquee__img" src="./img/follow-your-passion02.webp" width="200" height="80" alt=""
                decoding="async">
              <img class="c-passion-marquee__img" src="./img/follow-your-passion02.webp" width="200" height="80" alt=""
                decoding="async">
              <img class="c-passion-marquee__img" src="./img/follow-your-passion02.webp" width="200" height="80" alt=""
                decoding="async">
              <img class="c-passion-marquee__img" src="./img/follow-your-passion02.webp" width="200" height="80" alt=""
                decoding="async">
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- CTA -->
    <section class="p-cta" aria-labelledby="cta-heading-2">
      <div class="p-cta__inner">
        <div class="p-cta__badge">
          <img class="p-cta__badge-img" src="./img/cta01.webp" width="80" height="88" alt="" decoding="async">
        </div>
        <h2 id="cta-heading-2" class="p-cta__heading">その<span class="p-cta__accent">探求心</span>、活かしてみませんか。</h2>
        <a href="#contact-form" class="p-cta__btn">
          <span class="p-cta__btn-label">カジュアル面談を予約する</span>
          <span class="p-cta__btn-icon" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="16" viewBox="0 0 11 16" fill="none">
              <path d="M0.644135 0.764893L8.85622 7.68033L0.644135 14.5958" stroke="#fff" stroke-width="2" />
            </svg>
          </span>
        </a>
      </div>
    </section>
    <!-- VOICE -->
    <section class="p-voice" aria-labelledby="voice-heading">
      <div class="p-voice__bg" aria-hidden="true">
        <img class="p-voice__bg-img" src="./img/voice_bg.webp" width="550" height="400" alt="" decoding="async">
      </div>
      <div class="p-voice__inner">
        <div class="p-voice__header">
          <div class="p-voice__header-illust">
            <img class="p-voice__header-illust-img" src="./img/voice_img01.webp" width="120" height="100" alt=""
              decoding="async">
          </div>
          <div class="p-voice__header-titles">
            <img class="p-voice__header-title-img" src="./img/voice_title.webp" width="120" height="100" alt=""
              decoding="async">
            <h2 id="voice-heading" class="p-voice__heading">先輩社員の声</h2>
          </div>
        </div>
        <article class="p-voice__card">
          <div class="p-voice__title">
            <img class="p-voice__title-img" src="./img/voice01.webp" width="120" height="100" alt="" decoding="async">
          </div>
          <div class="p-voice__photo">
            <img class="p-voice__photo-img" src="./img/voice_img02.webp" width="200" height="200"
              alt="先輩社員インタビュー プロフィール写真" decoding="async">
          </div>
          <p class="p-voice__lead">『活字』の校正から、『図面』の設計へ。<br>似ているのは静かな没入感です。</p>
          <ul class="p-voice__tags">
            <li class="p-voice__tag">＃根っからの「電車好き」</li>
            <li class="p-voice__tag">＃好きなものを自分の手でカタチにしたい</li>
          </ul>
          <hr class="p-voice__rule">
          <div class="p-voice__block" aria-labelledby="voice-reason">
            <h3 id="voice-reason" class="p-voice__block-title">パスコを選んだ理由</h3>
            <p class="p-voice__body">
              「やっぱり、電車に関わる仕事がしたい」。その夢が諦めきれず、文系・完全未経験でしたがポリテクセンターで基礎を学び、未経験でも正社員として雇用いただけるパスコに入社しました。</p>
          </div>
          <div class="p-voice__block">
            <h3 id="voice-future" class="p-voice__block-title">今と未来</h3>
            <p class="p-voice__body p-voice__body--marked">
              <span
                class="p-voice__mark-line">もともと自分で手を動かすことが好きだったので、どんどん好きになりました。今では、図面の線の1本1本に意味を込め、正確に組み立てていく毎日に没頭しています。
            </p>
          </div>
        </article>
        <article class="p-voice__card">
          <div class="p-voice__title">
            <img class="p-voice__title-img" src="./img/voice02.webp" width="120" height="100" alt="" decoding="async">
          </div>
          <div class="p-voice__photo">
            <img class="p-voice__photo-img" src="./img/voice_img03.webp" width="200" height="200"
              alt="先輩社員インタビュー プロフィール写真" decoding="async">
          </div>
          <p class="p-voice__lead">自分が関わっていると自慢できるような形に残せる仕事がしたくて。「街を走る大きなモノ」を支える、やりがいのある仕事に出会いました。</p>
          <ul class="p-voice__tags">
            <li class="p-voice__tag">＃スケールの大きな仕事がしたい</li>
            <li class="p-voice__tag">＃どこでも通用する「自慢のスキル」</li>
          </ul>
          <hr class="p-voice__rule">
          <div class="p-voice__block" aria-labelledby="voice-reason-2">
            <h3 id="voice-reason-2" class="p-voice__block-title">パスコを選んだ理由</h3>
            <p class="p-voice__body">
              以前は販売員でした。「一生モノのスキルが欲しい」という想いと、どうせなら「社会を支える、形に残せるスケールの大きな仕事」に携わりたいと考え、未経験でも挑戦できるパスコを選びました。</p>
          </div>
          <div class="p-voice__block">
            <h3 id="voice-future-2" class="p-voice__block-title">今と未来</h3>
            <p class="p-voice__body p-voice__body--marked">
              <span
                class="p-voice__mark-line">自分が引いた線のパーツが、実際の大きな車両に組み込まれる。「世の中の役に立っている」という「ワクワク感」は格別です！未経験でも早い段階から実務に携われて、毎日新しい発見があり、自分の成長を肌で感じています。
            </p>
          </div>
        </article>
      </div>
    </section>
    <!-- FAQ -->
    <section class="p-faq" aria-labelledby="faq-heading">
      <div class="p-faq__inner">
        <div class="p-faq__header">
          <div class="p-faq__header-illust">
            <img class="p-faq__header-illust-img" src="./img/faq_img01.webp" width="120" height="100" alt=""
              decoding="async">
          </div>
          <div class="p-faq__header-titles">
            <img class="p-faq__header-title-img" src="./img/faq_title.webp" width="120" height="100" alt=""
              decoding="async">
            <h2 id="faq-heading" class="p-faq__heading">よくある質問</h2>
          </div>
        </div>
        <ul class="p-faq__list">
          <li class="p-faq__item">
            <button type="button" class="p-faq__trigger" aria-expanded="false" aria-controls="faq-panel-1"
              id="faq-trigger-1">
              <span class="p-faq__q-wrap">
                <span class="p-faq__q-graphic" aria-hidden="true">
                  <img class="p-faq__q-img" src="./img/faq_q.svg" width="23" height="18" alt="">
                </span>
                <span class="p-faq__q-text">完全未経験なのですが、<br>大丈夫でしょうか？</span>
              </span>
              <span class="p-faq__icon" aria-hidden="true">
                <img class="p-faq__icon-img p-faq__icon-img--plus" src="./img/faq_open.svg" width="20" height="20"
                  alt="">
                <img class="p-faq__icon-img p-faq__icon-img--minus" src="./img/faq_close.svg" width="20" height="20"
                  alt="">
              </span>
            </button>
            <div class="p-faq__panel" id="faq-panel-1" aria-hidden="true">
              <div class="p-faq__panel-inner">
                <div class="p-faq__answer">
                  <span class="p-faq__a-graphic" aria-hidden="true">
                    <img class="p-faq__a-img" src="./img/faq_a.svg" width="21" height="17" alt="">
                  </span>
                  <p class="p-faq__a-text">
                    学んでいなくても、機械の仕組みが理解できる方や好きな方ならOKです。もちろん高校の授業や職業訓練校で基礎知識を学んだ方も大歓迎です。<br>不安な点があれば面談で何でもご質問ください！</p>
                </div>
              </div>
            </div>
          </li>
          <li class="p-faq__item">
            <button type="button" class="p-faq__trigger" aria-expanded="false" aria-controls="faq-panel-2"
              id="faq-trigger-2">
              <span class="p-faq__q-wrap">
                <span class="p-faq__q-graphic" aria-hidden="true">
                  <img class="p-faq__q-img" src="./img/faq_q.svg" width="23" height="18" alt="">
                </span>
                <span class="p-faq__q-text">本当に正社員になれるのでしょうか？</span>
              </span>
              <span class="p-faq__icon" aria-hidden="true">
                <img class="p-faq__icon-img p-faq__icon-img--plus" src="./img/faq_open.svg" width="20" height="20"
                  alt="">
                <img class="p-faq__icon-img p-faq__icon-img--minus" src="./img/faq_close.svg" width="20" height="20"
                  alt="">
              </span>
            </button>
            <div class="p-faq__panel" id="faq-panel-2" aria-hidden="true">
              <div class="p-faq__panel-inner">
                <div class="p-faq__answer">
                  <span class="p-faq__a-graphic" aria-hidden="true">
                    <img class="p-faq__a-img" src="./img/faq_a.svg" width="21" height="17" alt="">
                  </span>
                  <p class="p-faq__a-text">はい！入社後は正社員からのスタートとなります。</p>
                </div>
              </div>
            </div>
          </li>
          <li class="p-faq__item">
            <button type="button" class="p-faq__trigger" aria-expanded="false" aria-controls="faq-panel-3"
              id="faq-trigger-3">
              <span class="p-faq__q-wrap">
                <span class="p-faq__q-graphic" aria-hidden="true">
                  <img class="p-faq__q-img" src="./img/faq_q.svg" width="23" height="18" alt="">
                </span>
                <span class="p-faq__q-text">入社後のOJTの流れについて<br>詳しく知りたいです。</span>
              </span>
              <span class="p-faq__icon" aria-hidden="true">
                <img class="p-faq__icon-img p-faq__icon-img--plus" src="./img/faq_open.svg" width="20" height="20"
                  alt="">
                <img class="p-faq__icon-img p-faq__icon-img--minus" src="./img/faq_close.svg" width="20" height="20"
                  alt="">
              </span>
            </button>
            <div class="p-faq__panel" id="faq-panel-3" aria-hidden="true">
              <div class="p-faq__panel-inner">
                <div class="p-faq__answer">
                  <span class="p-faq__a-graphic" aria-hidden="true">
                    <img class="p-faq__a-img" src="./img/faq_a.svg" width="21" height="17" alt="">
                  </span>
                  <p class="p-faq__a-text">
                    まずは先輩と１対１で業務に入り、部品などの図面からスタートになります。基礎から基本的な構造計算ができるようになるまでサポートさせていただきます。より詳しい内容についてはぜひ面談でお話させていただければと思います！
                  </p>
                </div>
              </div>
            </div>
          </li>
        </ul>
      </div>
      <div class="c-passion-marquee" aria-hidden="true">
        <div class="c-passion-marquee__viewport">
          <div class="c-passion-marquee__track">
            <div class="c-passion-marquee__chunk">
              <img class="c-passion-marquee__img" src="./img/follow-your-passion03.webp" width="200" height="80" alt=""
                decoding="async">
              <img class="c-passion-marquee__img" src="./img/follow-your-passion03.webp" width="200" height="80" alt=""
                decoding="async">
              <img class="c-passion-marquee__img" src="./img/follow-your-passion03.webp" width="200" height="80" alt=""
                decoding="async">
              <img class="c-passion-marquee__img" src="./img/follow-your-passion03.webp" width="200" height="80" alt=""
                decoding="async">
            </div>
            <div class="c-passion-marquee__chunk">
              <img class="c-passion-marquee__img" src="./img/follow-your-passion03.webp" width="200" height="80" alt=""
                decoding="async">
              <img class="c-passion-marquee__img" src="./img/follow-your-passion03.webp" width="200" height="80" alt=""
                decoding="async">
              <img class="c-passion-marquee__img" src="./img/follow-your-passion03.webp" width="200" height="80" alt=""
                decoding="async">
              <img class="c-passion-marquee__img" src="./img/follow-your-passion03.webp" width="200" height="80" alt=""
                decoding="async">
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- CLOSING -->
    <section class="p-closing" aria-labelledby="closing-heading">
      <div class="p-closing__bg">
        <img class="p-closing__bg-img" src="./img/closing_bg.webp" width="550" height="520" alt="" decoding="async">
      </div>
      <div class="p-closing__inner">
        <h2 id="closing-heading" class="p-closing__heading">
          <span class="p-closing__line"><span class="p-closing__mark">『実務未経験』</span>でもOK。</span>
          <span class="p-closing__line">必要なのは<span class="p-closing__mark">基礎知識</span>と、</span>
          <span class="p-closing__line"><span class="p-closing__mark">溢れる愛</span>だけ。</span>
        </h2>
      </div>
    </section>
    <!-- CTA -->
    <section class="p-cta p-cta--to-form" aria-labelledby="cta-heading-3">
      <div class="p-cta__inner">
        <div class="p-cta__badge">
          <img class="p-cta__badge-img" src="./img/cta01.webp" width="80" height="88" alt="" decoding="async">
        </div>
        <h2 id="cta-heading-3" class="p-cta__heading">その<span class="p-cta__accent">探求心</span>、活かしてみませんか。</h2>
        <a href="#contact-form" class="p-cta__btn">
          <span class="p-cta__btn-label">カジュアル面談は<br>以下のフォームから</span>
          <span class="p-cta__btn-icon p-cta__btn-icon--down" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="10" viewBox="0 0 16 10" fill="none">
              <path d="M1.5 2.5L8 8.5L14.5 2.5" stroke="#fff" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" />
            </svg>
          </span>
        </a>
      </div>
    </section>
    <!-- お問い合わせ -->
    <section class="p-contact" aria-labelledby="contact-heading">
      <div class="p-contact__inner">
        <h2 id="contact-heading" class="p-contact__title">お問い合わせフォーム</h2>
        <form class="<?= h($formClass) ?>" id="contact-form" action="contact-submit.php" method="post">
          <p class="p-contact__success" id="contact-success" role="status" aria-live="polite">送信できました。ありがとうございました。<br>内容を確認のうえ、ご入力いただいた連絡先へ返信いたします。今しばらくお待ちください。</p>
          <p class="p-contact__error" id="contact-error" role="alert" aria-live="polite"><?= $contactGlobalError !== '' ? h($contactGlobalError) : '' ?></p>
          <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
          <div class="p-contact__hp" aria-hidden="true">
            <label for="contact-website">ウェブサイト</label>
            <input type="text" name="website" id="contact-website" tabindex="-1" autocomplete="off" value="">
          </div>
          <div class="p-contact__field">
            <label class="p-contact__label" for="contact-name">お名前<span class="p-contact__req" aria-hidden="true">*</span></label>
            <input class="p-contact__input" type="text" id="contact-name" name="name" autocomplete="name" required maxlength="100" placeholder="山田 太郎" value="<?= h($oldName) ?>" <?= $errName !== '' ? 'aria-invalid="true" aria-describedby="contact-name-error"' : '' ?>>
            <?php if ($errName !== ''): ?>
              <p class="p-contact__field-error" id="contact-name-error" role="alert"><?= h($errName) ?></p>
            <?php endif; ?>
          </div>
          <div class="p-contact__divider" role="group" aria-label="メールまたは電話のいずれか必須">
            <span class="p-contact__divider-line" aria-hidden="true"></span>
            <p class="p-contact__divider-text"><span class="p-contact__divider-mark" aria-hidden="true">*</span>以下どちらか必須
            </p>
            <span class="p-contact__divider-line" aria-hidden="true"></span>
          </div>
          <div class="p-contact__field">
            <label class="p-contact__label" for="contact-email"><span class="p-contact__req"
                aria-hidden="true">*</span>メールアドレス</label>
            <input class="p-contact__input" type="email" id="contact-email" name="email" autocomplete="email"
              inputmode="email" maxlength="254" placeholder="example@example.com" value="<?= h($oldEmail) ?>" <?= $errEmail !== '' ? 'aria-invalid="true" aria-describedby="contact-email-error"' : '' ?>>
            <?php if ($errEmail !== ''): ?>
              <p class="p-contact__field-error" id="contact-email-error" role="alert"><?= h($errEmail) ?></p>
            <?php endif; ?>
          </div>
          <div class="p-contact__field">
            <label class="p-contact__label" for="contact-tel"><span class="p-contact__req"
                aria-hidden="true">*</span>電話番号</label>
            <input class="p-contact__input" type="tel" id="contact-tel" name="tel" autocomplete="tel" inputmode="tel" maxlength="22" placeholder="03-1234-5678" value="<?= h($oldTel) ?>" <?= $errTel !== '' ? 'aria-invalid="true" aria-describedby="contact-tel-error"' : '' ?>>
            <?php if ($errTel !== ''): ?>
              <p class="p-contact__field-error" id="contact-tel-error" role="alert"><?= h($errTel) ?></p>
            <?php endif; ?>
          </div>
          <button type="submit" class="p-contact__submit">送信する</button>
        </form>
      </div>
    </section>
  </main>

  <!-- 追従バナー（画面下端・ヒーロー＋先頭CTA通過後〜クロージング手前まで） -->
  <div class="c-floating-banner" id="js-floating-banner" aria-hidden="true">
    <div class="c-floating-banner__inner">
      <a href="#contact-form" class="c-floating-banner__link">
        <span class="c-floating-banner__body">
          <span class="c-floating-banner__sub">
            <img class="c-floating-banner__sub-mark" src="./img/left.svg" width="8" height="14" alt="" decoding="async"
              aria-hidden="true">
            <span class="c-floating-banner__sub-text">実務未経験<span class="c-floating-banner__sub-ok">OK</span></span>
            <img class="c-floating-banner__sub-mark" src="./img/right.svg" width="8" height="14" alt="" decoding="async"
              aria-hidden="true">
          </span>
          <span class="c-floating-banner__main">カジュアル面談を予約する</span>
        </span>
        <span class="c-floating-banner__icon" aria-hidden="true">
          <svg xmlns="http://www.w3.org/2000/svg" width="11" height="16" viewBox="0 0 11 16" fill="none">
            <path d="M0.644135 0.764893L8.85622 7.68033L0.644135 14.5958" stroke="#fff" stroke-width="2" />
          </svg>
        </span>
      </a>
    </div>
  </div>

</body>
<script src="./js/script.js"></script>

</html>
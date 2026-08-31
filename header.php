<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Fonts: woff2 with swap (Inter 400/500/700) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
  <?php wp_head(); ?>
</head>
<body class="app-page">
  <div class="app-header-spacer" aria-hidden="true"></div>
  <header class="app-header" id="header">
    <div class="app-header__inner">
      <div class="app-header__bar">
        <a class="app-header__logo" href="<?=esc_url(home_url('/'))?>" aria-label="МиграПро — на главную">

          <?php $logo_id = get_theme_mod('logo');
            if($logo_id) echo wp_get_attachment_image($logo_id,'full',['class'=>'app-header__logo-img','width'=>168,'height'=>34]);
            else echo '<img src="'.esc_url(get_theme_file_uri('assets/img/logo@2x.webp')).'" width="168" height="36" alt="МиграПро">'; 
          ?>
          
        </a>
        <div class="app-header__actions">
          <div class="app-header__messengers" aria-label="Мессенджеры">
            <a class="app-header__messenger" href="<?=esc_url(get_theme_mod('whatsup'))?>" target="_blank" rel="noopener" aria-label="WhatsApp">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M12.0273 0H11.9727C5.36035 0 0 5.36035 0 11.9727V12.0273C0 18.6397 5.36035 24 11.9727 24H12.0273C18.6397 24 24 18.6397 24 12.0273V11.9727C24 5.36035 18.6397 0 12.0273 0Z" fill="#40CD4A"/><path d="M14.3387 15.5101C11.2671 15.5101 8.76816 13.0103 8.76732 9.93868C8.76816 9.16007 9.40215 8.52692 10.1791 8.52692C10.259 8.52692 10.338 8.53364 10.4137 8.5471C10.5802 8.57484 10.7382 8.63118 10.8837 8.7161C10.9047 8.72872 10.919 8.7489 10.9224 8.77244L11.2469 10.8182C11.2511 10.8426 11.2436 10.8661 11.2276 10.8838C11.0485 11.0822 10.8198 11.2252 10.565 11.2966L10.4423 11.3311L10.4885 11.4497C10.9072 12.5158 11.7599 13.3676 12.8269 13.788L12.9454 13.8351L12.9799 13.7124C13.0514 13.4576 13.1943 13.2289 13.3928 13.0498C13.4071 13.0363 13.4264 13.0296 13.4457 13.0296C13.4499 13.0296 13.4541 13.0296 13.4592 13.0304L15.5049 13.355C15.5293 13.3592 15.5495 13.3727 15.5621 13.3937C15.6462 13.5391 15.7025 13.6981 15.7311 13.8645C15.7446 13.9385 15.7505 14.0167 15.7505 14.0983C15.7505 14.8761 15.1173 15.5092 14.3387 15.5101Z" fill="#FDFDFD"/><path d="M19.7858 11.3261C19.6202 9.45435 18.7625 7.71803 17.3709 6.43743C15.9709 5.14927 14.1547 4.43961 12.2553 4.43961C8.0864 4.43961 4.69447 7.83154 4.69447 12.0004C4.69447 13.3996 5.0804 14.7626 5.81109 15.9498L4.18155 19.557L9.39894 19.0012C10.3062 19.3729 11.2664 19.5612 12.2544 19.5612C12.5142 19.5612 12.7808 19.5478 13.0482 19.52C13.2836 19.4948 13.5216 19.4578 13.7553 19.4107C17.2465 18.7052 19.795 15.6068 19.8152 12.0408V12.0004C19.8152 11.7734 19.8051 11.5464 19.785 11.3261H19.7858ZM9.59991 17.4179L6.71332 17.7257L7.57517 15.8161L7.4028 15.5849C7.39019 15.5681 7.37758 15.5513 7.36328 15.5319C6.61494 14.4985 6.21974 13.2776 6.21974 12.0012C6.21974 8.67322 8.92723 5.96572 12.2553 5.96572C15.3731 5.96572 18.0158 8.39826 18.2706 11.5035C18.2841 11.67 18.2916 11.8373 18.2916 12.0021C18.2916 12.0492 18.2908 12.0954 18.2899 12.145C18.226 14.929 16.2812 17.2935 13.5602 17.8955C13.3526 17.9418 13.1398 17.9771 12.9279 17.9998C12.7076 18.025 12.4815 18.0376 12.2569 18.0376C11.4573 18.0376 10.6804 17.8829 9.94633 17.5768C9.86477 17.544 9.78488 17.5087 9.71005 17.4726L9.60075 17.4196L9.59991 17.4179Z" fill="#FDFDFD"/></svg>
            </a>
            <a class="app-header__messenger" href="<?=esc_url(get_theme_mod('tg'))?>" target="_blank" rel="noopener" aria-label="Telegram">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M12.0273 0H11.9727C5.36034 0 0 5.36035 0 11.9727V12.0273C0 18.6397 5.36034 24 11.9727 24H12.0273C18.6397 24 24 18.6397 24 12.0273V11.9727C24 5.36035 18.6397 0 12.0273 0Z" fill="#00B0F2"/><path d="M4.54537 11.591C4.57901 11.5741 4.61266 11.5582 4.64545 11.543C5.21554 11.279 5.79319 11.0318 6.37 10.7846C6.40112 10.7846 6.45323 10.7484 6.48266 10.7367C6.52723 10.7173 6.5718 10.6988 6.61636 10.6795L6.87282 10.5693C7.04435 10.4962 7.21503 10.423 7.38656 10.3499C7.72878 10.2036 8.071 10.0573 8.41322 9.91013C9.09766 9.61752 9.78296 9.32407 10.4674 9.03146C11.1518 8.73884 11.8371 8.44539 12.5216 8.15278C13.206 7.86017 13.8913 7.56672 14.5757 7.27411C15.2602 6.9815 15.9455 6.68804 16.6299 6.39543C16.7821 6.32985 16.9469 6.23231 17.11 6.20372C17.2471 6.17934 17.3807 6.13225 17.5186 6.10619C17.7801 6.05658 18.0686 6.0364 18.3191 6.14486C18.4057 6.1827 18.4856 6.23567 18.552 6.3021C18.8699 6.61657 18.8253 7.13285 18.758 7.57513C18.2897 10.6576 17.8213 13.741 17.3522 16.8235C17.2883 17.2464 17.2008 17.7106 16.867 17.978C16.5845 18.2041 16.1826 18.2294 15.8336 18.1335C15.4847 18.0368 15.1769 17.8342 14.8751 17.6349C13.6231 16.8058 12.3702 15.9768 11.1182 15.1477C10.8206 14.9509 10.4893 14.6936 10.4926 14.3363C10.4943 14.121 10.6229 13.9293 10.7541 13.7586C11.8422 12.3393 13.412 11.3639 14.5799 10.0102C14.7447 9.81932 14.8742 9.47458 14.648 9.36443C14.5135 9.29884 14.3588 9.38797 14.236 9.4729C12.6922 10.545 11.1493 11.6179 9.60554 12.6899C9.10188 13.0397 8.57384 13.3996 7.96675 13.4854C7.42357 13.5627 6.87703 13.4114 6.35151 13.2567C5.91091 13.1272 5.47114 12.9943 5.03306 12.8573C4.80015 12.785 4.55967 12.7068 4.37973 12.5428C4.19979 12.3788 4.09638 12.103 4.20485 11.8844C4.27296 11.7474 4.40497 11.6608 4.54371 11.5901L4.54537 11.591Z" fill="#FEFFFC"/></svg>
            </a>
          </div>
          <div class="app-header__contact" aria-label="Контакты">
            <a class="app-header__phone" href="tel:<?=esc_html(get_theme_mod('phone','+7 (495) 859-00-51'))?>"><?=esc_html(get_theme_mod('phone','+7 (495) 859-00-51'))?></a>
            <span class="app-header__hours"><?=esc_html(get_theme_mod('schedule', 'Пн–Пт: 09:00–18:00'))?></span>
          </div>
          <a class="ui-button ui-button--primary app-header__cta" href="#consult">Бесплатная консультация</a>
          <a class="ui-icon-button app-header__icon-btn app-header__icon-btn--phone" href="tel:+74958590051" aria-label="Позвонить +7 (495) 859-00-51">
            <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M25.6091 21.4238L20.5278 16.8038C20.2877 16.5855 19.9721 16.4691 19.6476 16.4791C19.3232 16.4891 19.0153 16.6248 18.7891 16.8576L15.7978 19.9338C15.0778 19.7963 13.6303 19.3451 12.1404 17.8588C10.6504 16.3676 10.1991 14.9163 10.0654 14.2013L13.1391 11.2088C13.3722 10.9827 13.5081 10.6749 13.5181 10.3503C13.5281 10.0258 13.4114 9.71015 13.1928 9.47008L8.5741 4.39008C8.3554 4.14928 8.05145 4.00322 7.72679 3.98291C7.40213 3.96261 7.08235 4.06966 6.83535 4.28133L4.12285 6.60758C3.90674 6.82448 3.77775 7.11316 3.76035 7.41883C3.7416 7.73133 3.3841 15.1338 9.1241 20.8763C14.1316 25.8826 20.4041 26.2488 22.1316 26.2488C22.3841 26.2488 22.5391 26.2413 22.5803 26.2388C22.8861 26.2217 23.1746 26.0922 23.3903 25.8751L25.7153 23.1613C25.9279 22.9151 26.0357 22.5956 26.0158 22.271C25.9961 21.9463 25.8501 21.6423 25.6091 21.4238Z" fill="#EAF1F6"/>
            </svg>
          </a>
          <button class="ui-icon-button app-header__icon-btn app-header__burger" type="button" aria-expanded="false" aria-controls="app-header-nav" aria-label="Открыть меню">
            <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
              <g clip-path="url(#clip0_2018_36)">
                <mask id="mask0_2018_36" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="-1" width="30" height="31">
                  <path d="M30 -0.015625H0V29.9844H30V-0.015625Z" fill="white"/>
                </mask>
                <g mask="url(#mask0_2018_36)">
                    <path d="M3.85742 7.85156H26.3574M3.85742 15.3516H26.3574M3.85742 22.8516H26.3574" stroke="#EAF1F6" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                </g>
              </g>
              <defs>
                <clipPath id="clip0_2018_36">
                  <rect width="30" height="30" fill="white"/>
                </clipPath>
              </defs>
            </svg>
          </button>
        </div>
      </div>
      <nav class="app-header__nav" id="app-header-nav" aria-label="Главное меню">

      <?php wp_nav_menu(['theme_location'=>'primary','container'=>false,'menu_class'=>'app-header__nav-list','walker'=>new MigraPro_Walker(),'fallback_cb'=>'migrapro_fallback_menu']); ?>  

        <div class="app-header__nav-meta">
          <span class="app-header__rating" aria-label="Рейтинг 4,8 из 5">
            <span class="app-header__rating-stars" aria-hidden="true">★★★★★</span>
            <span class="app-header__rating-text">4,8 на Яндекс.Картах и 2ГИС</span>
          </span>
          <a class="ui-button ui-button--primary app-header__nav-cta" href="#consult">Бесплатная консультация</a>
        </div>
      </nav>
    </div>
  </header>
  <main class="app-main" id="main">









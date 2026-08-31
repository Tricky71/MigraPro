<?php 
$fid = get_option('page_on_front');
$title = get_field('hero_title',$fid) ?: 'Миграционные услуги';
$subtitle = get_field('hero_subtitle',$fid);
$excerpt = get_field('hero_excerpt',$fid);
$img = get_field('hero_img',$fid);
$aside = get_field('hero_add',$fid);
$cards = get_field('hero_cards',$fid); 
?>

<section class="app-hero" aria-labelledby="hero-title">
  <div class="app-hero__inner container">
    <div class="app-hero__grid">
      <div class="app-hero__visual" aria-hidden="true">
        <picture>
          <source srcset="<?=$img['url']?>" type="image/webp">
          <img class="app-hero__image" src="<?=$img['url']?>" width="802" height="534" alt="<?=$img['alt']?>" loading="eager" decoding="async" fetchpriority="high">
        </picture>
      </div>
      <div class="app-hero__head">
        <h1 id="hero-title" class="app-hero__title"><?= str_replace('|', '<br>', esc_html($title)) ?></h1>
        <p class="app-hero__subtitle"><?= esc_html($excerpt) ?></p>
        <p class="app-hero__lead"><?= esc_html($subtitle) ?></p>
      </div>

      <?php if ($cards): ?>

      <div class="app-hero__cards">

      <?php foreach($cards as $card): ?>
      
        <article class="app-hero__card">
          <p class="app-hero__card-kicker"><?= esc_html($card['card_kicker']) ?></p>
          <h2 class="app-hero__card-title"><?= esc_html($card['card_title']) ?></h2>
          <p class="app-hero__card-text"><?= esc_html($card['card_text']) ?></p>
          <div class="app-hero__card-actions">

          <?php if(!empty($card['card_link']["card_link_text"])) :?> 
           
            <a class="app-hero__submenu-all" href="<?= esc_html($card['card_link']["card_link_url"]) ?>"><?= esc_html($card['card_link']["card_link_text"]) ?> 
              <span aria-hidden="true">
                <svg viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M10.8995 9.40078L10.8995 0.999993L2.3775 1.00011M10.8995 0.999993L0.999995 10.8995" stroke="" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </span>
            </a>

          <?endif?>

          <?php foreach($card['card_buttons'] as $button) :?>
            <?php if(!empty($button["button_text"])) :?>

            <a class="ui-button app-hero__btn app-hero__btn<?= $button['button_color'] == 'blue' ? '--primary' : '--ghost';?>" href="<?//= esc_url($button["button_url"]) ?>"><?= esc_html($button["button_text"]) ?></a>

            <?endif?>
          <?endforeach?>

          </div>
        </article>
      <?endforeach?>
      <?php if (!empty($aside['add_text_1']) || !empty($aside['add_text_2'])) :?>

        <article class="app-hero__aside" aria-label="Информация">
          <p class="app-hero__aside-line"><?= str_replace('|', '<br>', esc_html($aside['add_text_1'])) ?></p>
          <p class="app-hero__aside-line"><?= str_replace('|', '<br>', esc_html($aside['add_text_2'])) ?></p>
        </article>

      <?endif?>

      </div>

      <?endif?>

    </div>
  </div>
</section>
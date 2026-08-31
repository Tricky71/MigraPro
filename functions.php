<?php
add_theme_support('title-tag');
add_theme_support('post-thumbnails');
add_theme_support('html5',['script','style']);

function debug( $data ) {
	echo '<pre>', var_dump( $data ), '</pre>';
}

require get_template_directory() . '/inc/walker.php';

add_filter('acf/settings/save_json', fn()=>get_template_directory().'/acf-json');
add_filter('acf/settings/load_json', function($p){ $p[] = get_template_directory().'/acf-json'; return $p; });

function migrapro_assets(){
  $css = get_template_directory().'/assets/css/styles.css';
  $js  = get_template_directory().'/assets/js/script.js';
  wp_enqueue_style('migrapro-main', get_template_directory_uri().'/assets/css/styles.css', [], file_exists($css) ? filemtime($css) : '1.0');
  wp_enqueue_script('migrapro', get_template_directory_uri().'/assets/js/script.js', [], file_exists($js) ? filemtime($js) : '1.0', true);
}
add_action('wp_enqueue_scripts','migrapro_assets');

add_action('after_setup_theme', function(){
  register_nav_menus(['primary'=>__('Главное меню','migrapro')]);
});

function migrapro_fallback_menu(){
  echo '<ul class="app-header__nav-list">
    <li class="app-header__nav-item"><a class="app-header__nav-link" href="#services">Услуги</a></li>
    <li class="app-header__nav-item"><a class="app-header__nav-link" href="#employers">Работодателям</a></li>
    <li class="app-header__nav-item"><a class="app-header__nav-link" href="#about">О нас</a></li>
    <li class="app-header__nav-item"><a class="app-header__nav-link" href="#knowledge">База знаний</a></li>
    <li class="app-header__nav-item"><a class="app-header__nav-link" href="#reviews">Отзывы</a></li>
    <li class="app-header__nav-item"><a class="app-header__nav-link" href="#contacts">Контакты</a></li>
  </ul>';
}

add_action('customize_register', function($wp){
  $wp->add_section('migrapro_header',['title'=>'Шапка','priority'=>30]);
  $wp->add_setting('phone',['default'=>'+7 (495) 859-00-51','sanitize_callback'=>'sanitize_text_field']);
  $wp->add_control('phone',['section'=>'migrapro_header','label'=>'Телефон','type'=>'text']);
  $wp->add_setting('schedule',['default'=>'Пн–Пт: 09:00–18:00','sanitize_callback'=>'sanitize_text_field']);
  $wp->add_control('schedule',['section'=>'migrapro_header','label'=>'График','type'=>'text']);
  $wp->add_setting('whatsup',['default'=>'https://wa.me/74958590051','sanitize_callback'=>'esc_url_raw']);
  $wp->add_control('whatsup',['section'=>'migrapro_header','label'=>'WhatsUp','type'=>'text']);
  $wp->add_setting('tg',['default'=>'https://t.me/migrapro','sanitize_callback'=>'esc_url_raw']);
  $wp->add_control('tg',['section'=>'migrapro_header','label'=>'Telegram','type'=>'text']);
  $wp->add_setting('logo',['sanitize_callback'=>'absint']); 
  $wp->add_control(new WP_Customize_Image_Control($wp,'logo',[
    'section'=>'migrapro_header',
    'label'=>'Логотип (168×36, 2x 320×68)',
    'settings'=>'logo'
  ]));
  
});

add_action('init', function(){
  register_post_type('service',[
    'labels'=>['name'=>'Услуги','singular_name'=>'Услуга'],
    'public'=>true, 'has_archive'=>true, 'rewrite'=>['slug'=>'services'],
    'menu_icon'=>'dashicons-portfolio', 'supports'=>['title','editor','thumbnail','excerpt'],
    'show_in_nav_menus'=>true, 
  ]);
});

add_action('after_switch_theme', function(){
  flush_rewrite_rules();
});


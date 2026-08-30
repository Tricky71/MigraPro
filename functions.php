<?php
add_theme_support('title-tag');
add_theme_support('post-thumbnails');
add_theme_support('html5',['script','style']);

// register_nav_menus(['primary'=>__('Главное меню','migrapro')]);

function migrapro_assets(){ 
  wp_enqueue_style('migrapro', get_stylesheet_uri(), [], filemtime(get_template_directory().'/assets/css/styles.css'));
  wp_enqueue_style('migrapro-main', get_template_directory_uri().'/assets/css/styles.css', [], filemtime(...));
  wp_enqueue_script('migrapro', get_template_directory_uri().'/assets/js/script.js', [], filemtime(...), true);
}

add_action('wp_enqueue_scripts','migrapro_assets');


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


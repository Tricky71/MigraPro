<?php
add_theme_support('title-tag');
add_theme_support('post-thumbnails');
add_theme_support('html5',['script','style']);

register_nav_menus(['primary'=>__('Главное меню','migrapro')]);

function migrapro_assets(){ 
  wp_enqueue_style('migrapro', get_stylesheet_uri(), [], filemtime(get_template_directory().'/assets/css/styles.css'));
  wp_enqueue_style('migrapro-main', get_template_directory_uri().'/assets/css/styles.css', [], filemtime(...));
  wp_enqueue_script('migrapro', get_template_directory_uri().'/assets/js/script.js', [], filemtime(...), true);
}

add_action('wp_enqueue_scripts','migrapro_assets');
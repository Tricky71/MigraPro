<?php
class MigraPro_Walker extends Walker_Nav_Menu {
  private $curParentId = 0;

  function start_lvl(&$out,$depth=0,$args=null){
    $out .= '<div class="app-header__submenu" id="submenu-'.esc_attr($this->curParentId).'"><ul class="app-header__submenu-list">';
  }
  function end_lvl(&$out,$depth=0,$args=null){
    $out .= '</ul><a class="app-header__submenu-all" href="/services">Все услуги и цены <span aria-hidden="true"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M16.9807 15.481L16.9807 7.08019L8.45875 7.08031M16.9807 7.08019L7.08125 16.9797" stroke="#1A4FB0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a></div>';
  }
  function start_el(&$out,$item,$depth=0,$args=null,$id=0){
    $has_children = in_array('menu-item-has-children',$item->classes);
    if($depth === 0){
      if($has_children) $this->curParentId = $item->ID;
      $out .= '<li class="app-header__nav-item'.($has_children?' app-header__nav-item--has-sub':'').'" id="nav-'.esc_attr($item->ID).'">';
      $out .= '<a class="app-header__nav-link'.($has_children?' app-header__nav-link--with-chevron':'').'" href="'.esc_url($item->url).'"'.($has_children?' aria-haspopup="true" aria-expanded="false" aria-controls="submenu-'.$item->ID.'"':'').'>';
      $out .= esc_html($item->title);
      if($has_children) $out .= ' <svg class="app-header__nav-chevron" width="8" height="8" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M2 4L6 8L10 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>';
      $out .= '</a>';
    } else {
      $desc = '';
      // 1. excerpt из CPT service, если пункт меню ссылается на услугу
      if(!empty($item->object_id)){
        $post_type = get_post_type($item->object_id);
        if($item->object === 'service' || $post_type === 'service'){
          $excerpt = get_the_excerpt($item->object_id);
          if($excerpt) $desc = $excerpt;
          // fallback: если excerpt пустой — берем trimmed content
          if(!$desc){
            $post = get_post($item->object_id);
            if($post && !empty($post->post_content)){
              $desc = wp_trim_words(strip_tags($post->post_content), 12, '…');
            }
          }
        }
      }
      // 2. fallback: описание из меню
      if(!$desc && !empty($item->description)) $desc = $item->description;
      if(!$desc && !empty($item->attr_title)) $desc = $item->attr_title;
      $out .= '<li class="app-header__submenu-item">';
      $out .= '<a class="app-header__submenu-link" href="'.esc_url($item->url).'">';
      $out .= '<span class="app-header__submenu-title">'.esc_html($item->title).'</span>';
      if($desc) $out .= '<span class="app-header__submenu-desc">'.esc_html($desc).'</span>';
      $out .= '</a>';
    }
  }
  function end_el(&$out,$item,$depth=0,$args=null){ $out .= '</li>'; }
}

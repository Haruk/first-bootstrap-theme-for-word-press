<?php
function mzzzpz_enqueue_styles() {
    wp_enqueue_style('font-awesome', get_template_directory_uri() . '/css/font-awesome.css');
    wp_enqueue_style('bootstrap', get_template_directory_uri() . '/css/bootstrap.css');
    wp_enqueue_style('styles', get_template_directory_uri() . '/css/styles.css');
    wp_enqueue_style('favicon', get_template_directory_uri() . '/images/favicon.png', array(), null, 'all');

    wp_register_script('bootstrap', get_template_directory_uri() . '/js/bootstrap.bundle.min.js', array('jquery'), null, true);
    wp_register_script('script', get_template_directory_uri() . '/js/script.js', array('jquery'), null, true);  
    wp_enqueue_script('bootstrap');
    wp_enqueue_script('script');
}

add_action('wp_enqueue_scripts', 'mzzzpz_enqueue_styles');
add_action('widgets_init', 'mzzzpz_sidebars');

function mzzzpz_sidebars() {
    register_sidebar(array(
        'name' => 'Banner',
        'id' => 'banner', 
        'description' => 'Place your widges here',
        'before_widget' => '<div class="widget-wrapper">',
        'after_widget' => '</div>',
    ));
    register_sidebar(array(
        'name' => 'Info',
        'id' => 'info', 
        'description' => 'Place your widges here',
        'before_widget' => '<div class="widget-wrapper">',
        'after_widget' => '</div>',
    ));

    register_sidebar(array(
        'name' => 'Aktualności',
        'id' => 'news', 
        'description' => 'Place your widges here',
        'before_widget' => '<div class="widget-wrapper">',
        'after_widget' => '</div>',
    ));
    register_sidebar(array(
        'name' => 'Dokumenty',
        'id' => 'docs', 
        'description' => 'Place your widges here',
        'before_widget' => '<div class="widget-wrapper">',
        'after_widget' => '</div>',
    ));
    register_sidebar(array(
        'name' => 'Zarząd',
        'id' => 'head-ups', 
        'description' => 'Place your widges here',
        'before_widget' => '<div class="widget-wrapper">',
        'after_widget' => '</div>',
    ));
    register_sidebar(array(
        'name' => 'Stopka',
        'id' => 'footer', 
        'description' => 'Place your widges here',
        'before_widget' => '<div class="widget-wrapper">',
        'after_widget' => '</div>',
    ));
    register_sidebar(array(
        'name' => 'Aktualności - blogpost',
        'id' => 'news2', 
        'description' => 'Place your widges here',
        'before_widget' => '<div class="widget-wrapper">',
        'after_widget' => '</div>',
    ));
}



// bootstrap 5 wp_nav_menu walker
class bootstrap_5_wp_nav_menu_walker extends Walker_Nav_menu
{
  private $current_item;
  private $dropdown_menu_alignment_values = [
    'dropdown-menu-start',
    'dropdown-menu-end',
    'dropdown-menu-sm-start',
    'dropdown-menu-sm-end',
    'dropdown-menu-md-start',
    'dropdown-menu-md-end',
    'dropdown-menu-lg-start',
    'dropdown-menu-lg-end',
    'dropdown-menu-xl-start',
    'dropdown-menu-xl-end',
    'dropdown-menu-xxl-start',
    'dropdown-menu-xxl-end'
  ];

  function start_lvl(&$output, $depth = 0, $args = null)
  {
    $dropdown_menu_class[] = '';
    foreach($this->current_item->classes as $class) {
      if(in_array($class, $this->dropdown_menu_alignment_values)) {
        $dropdown_menu_class[] = $class;
      }
    }
    $indent = str_repeat("\t", $depth);
    $submenu = ($depth > 0) ? ' sub-menu' : '';
    $output .= "\n$indent<ul class=\"dropdown-menu$submenu " . esc_attr(implode(" ",$dropdown_menu_class)) . " depth_$depth\">\n";
  }

  function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
  {
    $this->current_item = $item;

    $indent = ($depth) ? str_repeat("\t", $depth) : '';

    $li_attributes = '';
    $class_names = $value = '';

    $classes = empty($item->classes) ? array() : (array) $item->classes;

    $classes[] = ($args->walker->has_children) ? 'dropdown' : '';
    $classes[] = 'nav-item';
    $classes[] = 'nav-item-' . $item->ID;
    if ($depth && $args->walker->has_children) {
      $classes[] = 'dropdown-menu dropdown-menu-end';
    }

    $class_names =  join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args));
    $class_names = ' class="' . esc_attr($class_names) . '"';

    $id = apply_filters('nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args);
    $id = strlen($id) ? ' id="' . esc_attr($id) . '"' : '';

    $output .= $indent . '<li ' . $id . $value . $class_names . $li_attributes . '>';

    $attributes = !empty($item->attr_title) ? ' title="' . esc_attr($item->attr_title) . '"' : '';
    $attributes .= !empty($item->target) ? ' target="' . esc_attr($item->target) . '"' : '';
    $attributes .= !empty($item->xfn) ? ' rel="' . esc_attr($item->xfn) . '"' : '';
    $attributes .= !empty($item->url) ? ' href="' . esc_attr($item->url) . '"' : '';

    $active_class = ($item->current || $item->current_item_ancestor || in_array("current_page_parent", $item->classes, true) || in_array("current-post-ancestor", $item->classes, true)) ? 'active' : '';
    $nav_link_class = ( $depth > 0 ) ? 'dropdown-item ' : 'nav-link ';
    $attributes .= ( $args->walker->has_children ) ? ' class="'. $nav_link_class . $active_class . ' dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"' : ' class="'. $nav_link_class . $active_class . '"';

    $item_output = $args->before;
    $item_output .= '<a' . $attributes . '>';
    $item_output .= $args->link_before . apply_filters('the_title', $item->title, $item->ID) . $args->link_after;
    $item_output .= '</a>';
    $item_output .= $args->after;

    $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
  }
}


// Rejestracja menu
register_nav_menus( array(
    'main_menu' => __( 'Main Menu', 'mzzzpz' ),
    'footer_menu' => __( 'Footer Menu', 'mzzzpz'),

) );

// Dodawanie breadcrumbs

function my_bootstrap_breadcrumbs() {


    echo '<nav aria-label="breadcrumb">';
    echo '<ol class="breadcrumb">';

    // Strona główna
    echo '<li class="breadcrumb-item"><a href="' . home_url() . '">Strona główna</a></li>';

    if (is_category() || is_single()) {
        // kategoria wpisu
        $categories = get_the_category();
        if ($categories) {
            $cat = $categories[0];
            echo '<li class="breadcrumb-item"><a href="' . get_category_link($cat->term_id) . '">' . $cat->name . '</a></li>';
        }

        // tytuł wpisu
        if (is_single()) {
            echo '<li class="breadcrumb-item active" aria-current="page">' . get_the_title() . '</li>';
        }
    } elseif (is_page()) {
        global $post;
        if ($post->post_parent) {
            // jeśli strona ma rodzica
            $parent = get_post($post->post_parent);
            echo '<li class="breadcrumb-item"><a href="' . get_permalink($parent->ID) . '">' . get_the_title($parent->ID) . '</a></li>';
        }
        // aktualna strona
        echo '<li class="breadcrumb-item active" aria-current="page">' . get_the_title() . '</li>';
    } elseif (is_archive()) {
        echo '<li class="breadcrumb-item active" aria-current="page">' . post_type_archive_title('', false) . '</li>';
    } elseif (is_search()) {
        echo '<li class="breadcrumb-item active" aria-current="page">Wyniki wyszukiwania dla: ' . get_search_query() . '</li>';
    }

    echo '</ol>';
    echo '</nav>';
}
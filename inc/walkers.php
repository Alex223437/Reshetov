<?php

/**
 * Custom Menu Walkers
 */

// 1. Desktop Main Menu Walker
class Reshetov_BEM_Walker extends Walker_Nav_Menu {
    
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        
        $classes = empty($item->classes) ? [] : (array) $item->classes;
        $classes[] = 'nav-list__item'; 

        if (in_array('current-menu-item', $classes)) {
            $classes[] = 'nav-list__item--active';
        }

        $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args, $depth));
        $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';

        $output .= '<li' . $class_names . '>';

        $atts = [
            'href'   => $item->url,
            'class'  => 'nav-list__link',
            'target' => $item->target ? $item->target : '',
            'rel'    => $item->xfn ? $item->xfn : '',
            'aria-current' => $item->current ? 'page' : '',
        ];

        $attributes = '';
        foreach ($atts as $attr => $value) {
            if (!empty($value)) {
                $attributes .= ' ' . $attr . '="' . $value . '"';
            }
        }

        $item_output = $args->before;
        $item_output .= '<a' . $attributes . '>';
        $item_output .= $args->link_before . apply_filters('the_title', $item->title, $item->ID) . $args->link_after;
        $item_output .= '</a>';
        $item_output .= $args->after;

        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }
}

// 2. Footer Menu Walker (No LI, just Links)
class Reshetov_Footer_Walker extends Walker_Nav_Menu {
    
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
      
        if (rtrim($item->url, '/') === rtrim(home_url(), '/')) {
            return;
        }

        $attributes  = ' href="' . esc_url($item->url) . '"';
        
        $item_output = '<a' . $attributes . '>';
        $item_output .= apply_filters('the_title', $item->title, $item->ID);
        $item_output .= '</a> ';

        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }

    function end_el(&$output, $item, $depth = 0, $args = null) {
        return; 
    }
}

// 3. Mobile Menu Walker
class Reshetov_Mobile_Walker extends Walker_Nav_Menu {
    
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        
        $classes = empty($item->classes) ? [] : (array) $item->classes;
        $classes[] = 'mobile-nav-list__item'; 

        if (in_array('current-menu-item', $classes)) {
            $classes[] = 'mobile-nav-list__item--active';
        }

        $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args, $depth));
        $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';

        $output .= '<li' . $class_names . '>';

        $atts = [
            'href'   => $item->url,
            'class'  => 'mobile-nav-list__link',
            'target' => $item->target ? $item->target : '',
            'rel'    => $item->xfn ? $item->xfn : '',
        ];

        $attributes = '';
        foreach ($atts as $attr => $value) {
            if (!empty($value)) {
                $attributes .= ' ' . $attr . '="' . $value . '"';
            }
        }

        $item_output = $args->before;
        $item_output .= '<a' . $attributes . '>';
        $item_output .= $args->link_before . apply_filters('the_title', $item->title, $item->ID) . $args->link_after;
        $item_output .= '</a>';
        $item_output .= $args->after;

        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }
}
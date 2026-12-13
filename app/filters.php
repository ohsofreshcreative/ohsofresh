<?php

/**
 * Theme filters.
 */

namespace App;

/**
 * Add "… Continued" to the excerpt.
 *
 * @return string
 */
add_filter('excerpt_more', function () {
    return sprintf(' &hellip; <a href="%s">%s</a>', get_permalink(), __('Continued', 'sage'));
});


add_action('pre_get_posts', function ($q) {
  if (is_admin() || !$q->is_main_query()) {
    return;
  }
  if ($q->is_search()) {
    if (!empty($_GET['post_type']) && $_GET['post_type'] === 'produkty') {
      $q->set('post_type', 'produkty');
    }
  }

	if ($q->is_category()) {
		if ($q->is_category('baza-pojec')) {
			$q->set('posts_per_page', -1);
			$q->set('orderby', 'title');
			$q->set('order', 'ASC');
			return;
		}

		$q->set('posts_per_page', 15);
	}
});


/*--- BREACRUMB SEPARATOR ---*/
add_filter( 'woocommerce_breadcrumb_defaults', function ( $defaults ) {
    // Opakowujemy separator w element <span> z własną klasą CSS.
    $defaults['delimiter'] = '<span class="__separator">•</span>';
    return $defaults;
} );



/**
 * Override WooCommerce Coming Soon template
 */
add_filter('woocommerce_coming_soon_template', function ($template) {
    $custom_template = get_theme_file_path('resources/views/patterns/coming-soon.php');
    
    if (file_exists($custom_template)) {
        return $custom_template;
    }
    
    return $template;
});

/*--- ACF: PRZYCISK „EDYTUJ SEKCJĘ” (otwiera wysuwany panel z polami bloku) ---*/

// Ikona ołówka na pasku narzędzi nad blokiem.
add_filter('gettext_acf', function ($translated, $text) {
    return $text === 'Edit Block' ? 'Edytuj sekcję' : $translated;
}, 10, 2);

// Przycisk w panelu bocznym.
add_filter('acf/blocks/default_expanded_editor_button_text', fn () => 'Edytuj sekcję');

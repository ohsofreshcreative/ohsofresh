<?php

/*--- CPT - Produkty ---*/

add_action('init', function () {
	register_post_type('works', [
		'label'         => 'Realizacje',
		'labels'        => [
			'name'               => 'Realizacje',
			'singular_name'      => 'Realizacja',
			'menu_name'          => 'Realizacje',
			'all_items'          => 'Wszystkie realizacje',
			'add_new'            => 'Dodaj nową',
			'add_new_item'       => 'Dodaj nową realizację',
			'edit_item'          => 'Edytuj realizację',
			'new_item'           => 'Nowa realizacja',
			'view_item'          => 'Zobacz realizację',
			'view_items'         => 'Zobacz realizacje',
			'search_items'       => 'Szukaj realizacji',
			'not_found'          => 'Nie znaleziono realizacji',
			'not_found_in_trash' => 'Brak realizacji w koszu',
			'parent_item_colon'  => 'Realizacja nadrzędna:',
		],
		'public'        => true,
		'hierarchical'  => true,
		// listą realizacji jest zwykła strona o adresie /realizacje/ (blok Works)
		'has_archive'   => false,
		'menu_icon'     => 'dashicons-cart',
		'menu_position' => 20,
		'supports'      => ['title', 'editor', 'thumbnail', 'excerpt', 'page-attributes'],
		'show_in_rest'  => true,
		'rewrite'       => ['slug' => 'realizacje', 'with_front' => false],
	]);

	// bez tej reguły /realizacje/page/2/ byłoby szukane jako realizacja o adresie „page”
	add_rewrite_rule('^realizacje/page/([0-9]+)/?$', 'index.php?pagename=realizacje&paged=$matches[1]', 'top');
});

/*--- Przekierowanie starego adresu listy realizacji ---*/

add_action('template_redirect', function () {
	// dopóki strona ma stary adres, nie ma 404 i nic nie przekierowujemy
	if (! is_404()) {
		return;
	}

	$uri = wp_unslash($_SERVER['REQUEST_URI'] ?? '');
	if (preg_match('#^/realizacje1(?=[/?]|$)/?(.*)$#', $uri, $matches)) {
		wp_safe_redirect(home_url('/realizacje/' . $matches[1]), 301);
		exit;
	}
}, 1);

/*--- Przypięte realizacje ---*/

// wartość to numer pozycji (1, 2, 3...), brak wartości = nieprzypięta
const WORKS_PINNED_META = '_works_pinned';

// Najpierw przypięte według numeru, potem reszta. Przy równych numerach decyduje Realizacje → Kolejność.
add_filter('posts_orderby', function ($orderby, $query) {
	$requested = $query->get('orderby');
	if ($query->get('post_type') !== 'works' || ! is_array($requested) || ! isset($requested['menu_order'])) {
		return $orderby;
	}

	global $wpdb;
	$pinned = $wpdb->prepare(
		"COALESCE((SELECT MIN(CAST(pinned.meta_value AS UNSIGNED)) FROM {$wpdb->postmeta} pinned WHERE pinned.post_id = {$wpdb->posts}.ID AND pinned.meta_key = %s), 999999) ASC",
		WORKS_PINNED_META
	);

	return $orderby ? "{$pinned}, {$orderby}" : $pinned;
}, 10, 2);

add_filter('manage_works_posts_columns', function ($columns) {
	$columns['works_pinned'] = 'Przypięte';

	return $columns;
});

add_action('manage_works_posts_custom_column', function ($column, $post_id) {
	if ($column !== 'works_pinned') {
		return;
	}

	$pinned = (int) get_post_meta($post_id, WORKS_PINNED_META, true);

	if (! current_user_can('edit_others_posts') || ! current_user_can('edit_post', $post_id)) {
		echo $pinned ? esc_html('Przypięta: ' . $pinned) : '—';
		return;
	}

	$url = wp_nonce_url(admin_url('admin-post.php?action=toggle_works_pinned&post=' . $post_id), 'toggle_works_pinned_' . $post_id);
	echo '<div class="works-pinned">';

	if ($pinned) {
		printf(
			'<input type="number" class="works-pinned-position" min="1" max="999" step="1" value="%1$d" data-saved="%1$d" data-id="%2$d" data-nonce="%3$s" aria-label="Kolejność przypiętej realizacji" title="Kolejność">',
			$pinned,
			$post_id,
			esc_attr(wp_create_nonce('works_pinned_position_' . $post_id))
		);
	}

	printf(
		'<a href="%s" class="works-pinned-toggle%s"><span class="dashicons dashicons-%s" aria-hidden="true"></span>%s</a>',
		esc_url($url),
		$pinned ? ' is-pinned' : '',
		$pinned ? 'no-alt' : 'admin-post',
		$pinned ? 'Odepnij' : 'Przypnij'
	);

	echo '<span class="works-pinned-status" role="status"></span></div>';
}, 10, 2);

add_action('admin_post_toggle_works_pinned', function () {
	$post_id = absint($_GET['post'] ?? 0);
	check_admin_referer('toggle_works_pinned_' . $post_id);

	if (get_post_type($post_id) !== 'works' || ! current_user_can('edit_others_posts') || ! current_user_can('edit_post', $post_id)) {
		wp_die('Nie masz uprawnień do przypinania realizacji.', '', ['response' => 403]);
	}

	if (get_post_meta($post_id, WORKS_PINNED_META, true)) {
		delete_post_meta($post_id, WORKS_PINNED_META);
	} else {
		// nowo przypięta trafia na koniec przypiętych
		global $wpdb;
		$last = (int) $wpdb->get_var($wpdb->prepare(
			"SELECT MAX(CAST(meta_value AS UNSIGNED)) FROM {$wpdb->postmeta} WHERE meta_key = %s",
			WORKS_PINNED_META
		));
		update_post_meta($post_id, WORKS_PINNED_META, min($last + 1, 999));
	}

	// slidery są na wielu stronach, a zmiana samego meta nie czyści cache LiteSpeed
	do_action('litespeed_purge_all');

	wp_safe_redirect(wp_get_referer() ?: admin_url('edit.php?post_type=works'));
	exit;
});

add_action('wp_ajax_works_pinned_position', function () {
	$post_id = absint($_POST['post'] ?? 0);
	check_ajax_referer('works_pinned_position_' . $post_id);

	if (get_post_type($post_id) !== 'works' || ! current_user_can('edit_others_posts') || ! current_user_can('edit_post', $post_id)) {
		wp_send_json_error(null, 403);
	}

	$position = absint($_POST['position'] ?? 0);
	if ($position < 1 || $position > 999 || ! get_post_meta($post_id, WORKS_PINNED_META, true)) {
		wp_send_json_error(null, 400);
	}

	update_post_meta($post_id, WORKS_PINNED_META, $position);
	do_action('litespeed_purge_all');
	wp_send_json_success();
});

add_action('admin_enqueue_scripts', function () {
	if (get_current_screen()?->id !== 'edit-works') {
		return;
	}

	wp_add_inline_style('common', <<<'CSS'
.column-works_pinned { width: 170px; }
.works-pinned { display: flex; flex-wrap: wrap; align-items: center; gap: 4px 8px; }
.works-pinned .works-pinned-position {
  width: 36px; height: 28px; min-height: 28px; margin: 0; padding: 0;
  border: 1px solid #c3c4c7; border-radius: 6px; background: #fff;
  font-size: 13px; font-weight: 600; line-height: 26px; text-align: center;
  appearance: textfield; -moz-appearance: textfield;
}
.works-pinned-position::-webkit-inner-spin-button,
.works-pinned-position::-webkit-outer-spin-button { margin: 0; -webkit-appearance: none; }
.works-pinned-toggle {
  display: inline-flex; align-items: center; gap: 4px; height: 28px;
  color: #646970; font-size: 13px; line-height: 1; text-decoration: none;
}
.works-pinned-toggle .dashicons { width: 16px; height: 16px; font-size: 16px; }
.works-pinned-toggle:hover, .works-pinned-toggle:focus { color: #2271b1; }
.works-pinned-toggle.is-pinned:hover, .works-pinned-toggle.is-pinned:focus { color: #b32d2e; }
.works-pinned-status { flex-basis: 100%; color: #646970; font-size: 12px; }
.works-pinned-status:empty { display: none; }
CSS
	);

	wp_enqueue_script('jquery');
	wp_add_inline_script('jquery', <<<'JS'
jQuery(function ($) {
  $(document).on('keydown', '.works-pinned-position', function (event) {
    // Enter zapisuje numer zamiast wysyłać formularz całej listy
    if (event.key === 'Enter') {
      event.preventDefault();
      this.blur();
    }
  });

  $(document).on('change', '.works-pinned-position', function () {
    const input = this;
    const status = $(input).siblings('.works-pinned-status');

    if (!input.value || !input.checkValidity()) {
      input.value = input.dataset.saved;
      status.text('Wpisz liczbę od 1 do 999');
      return;
    }

    const position = input.value;
    input.disabled = true;
    status.text('Zapisuję…');
    $.post(window.ajaxurl, {
      action: 'works_pinned_position',
      post: input.dataset.id,
      position,
      _ajax_nonce: input.dataset.nonce,
    }).done(() => {
      input.dataset.saved = position;
      status.text('Zapisano');
    }).fail(() => {
      input.value = input.dataset.saved;
      status.text('Nie udało się zapisać');
    }).always(() => {
      input.disabled = false;
    });
  });
});
JS
	);
});

/*--- Kolejność realizacji ---*/

add_action('admin_menu', function () {
	add_submenu_page('edit.php?post_type=works', 'Kolejność realizacji', 'Kolejność', 'edit_others_posts', 'works-order', function () {
		$items = get_posts([
			'post_type' => 'works',
			'post_status' => 'publish',
			'posts_per_page' => -1,
			'orderby' => ['menu_order' => 'ASC', 'date' => 'DESC', 'ID' => 'DESC'],
			'suppress_filters' => false, // przypięte na górze, tak jak na stronie
		]);
		?>
		<div class="wrap">
			<h1>Kolejność realizacji</h1>
			<p>Przeciągnij opublikowane realizacje za uchwyt, a następnie zapisz kolejność. Blok Works wyświetli je w takim samym porządku. Przypięte realizacje są zawsze przed pozostałymi, a ich kolejność ustawisz numerem na liście „Wszystkie realizacje”.</p>
			<?php if (isset($_GET['saved'])) : ?>
				<div class="notice notice-success is-dismissible"><p>Kolejność została zapisana.</p></div>
			<?php endif; ?>
			<form id="works-order-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
				<input type="hidden" name="action" value="save_works_order">
				<input type="hidden" name="works_order" value="<?php echo esc_attr(wp_json_encode(wp_list_pluck($items, 'ID'))); ?>">
				<?php wp_nonce_field('save_works_order'); ?>
				<ul id="works-order-list">
					<?php foreach ($items as $item) : ?>
						<li class="card" style="display: flex; align-items: center; gap: 8px; max-width: 400px; min-width: 0; margin-top: 6px; padding: 8px 12px;" data-id="<?php echo esc_attr($item->ID); ?>">
							<span class="works-order-handle dashicons dashicons-menu" aria-hidden="true" style="cursor: grab;"></span>
							<strong><?php echo esc_html($item->post_title ?: '(bez tytułu)'); ?></strong>
							<?php if ($pinned = (int) get_post_meta($item->ID, WORKS_PINNED_META, true)) : ?>
								<span>(przypięta: <?php echo esc_html($pinned); ?>)</span>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
				<p id="works-order-status" role="status" aria-live="polite"></p>
				<?php if ($items) { submit_button('Zapisz kolejność'); } ?>
			</form>
		</div>
		<?php
	});
});

add_action('admin_enqueue_scripts', function () {
	if (get_current_screen()?->id !== 'works_page_works-order') {
		return;
	}

	wp_enqueue_script('jquery-ui-sortable');
	wp_add_inline_script('jquery-ui-sortable', <<<'JS'
jQuery(function ($) {
  const list = $('#works-order-list');
  const changed = () => {
    $('#works-order-status').text('Kolejność zmieniona. Kliknij „Zapisz kolejność”.');
  };

  list.sortable({
    items: '> li',
    handle: '.works-order-handle',
    axis: 'y',
    update: changed,
  });

  $('#works-order-form').on('submit', function () {
    const ids = list.children('li').map(function () {
      return Number(this.dataset.id);
    }).get();
    $(this).find('[name="works_order"]').val(JSON.stringify(ids));
  });
});
JS
	);
});

add_action('admin_post_save_works_order', function () {
	if (! current_user_can('edit_others_posts')) {
		wp_die('Nie masz uprawnień do zmiany kolejności realizacji.', '', ['response' => 403]);
	}

	check_admin_referer('save_works_order');
	$raw = $_POST['works_order'] ?? '';
	$ids = is_string($raw) ? json_decode(wp_unslash($raw), true) : null;
	if (! is_array($ids) || ! array_is_list($ids) || count($ids) !== count(array_unique($ids, SORT_REGULAR))) {
		wp_die('Nieprawidłowa lista realizacji.', '', ['response' => 400]);
	}

	foreach ($ids as $id) {
		if (! is_int($id) || get_post_type($id) !== 'works' || get_post_status($id) !== 'publish' || ! current_user_can('edit_post', $id)) {
			wp_die('Lista realizacji zmieniła się lub nie masz uprawnień do jej edycji. Odśwież listę i spróbuj ponownie.', '', ['response' => 400]);
		}
	}

	foreach ($ids as $position => $id) {
		$result = wp_update_post(['ID' => $id, 'menu_order' => $position + 1], true);
		if (is_wp_error($result)) {
			wp_die('Nie udało się zapisać całej kolejności. Odśwież listę i spróbuj ponownie.', '', ['response' => 500]);
		}
	}

	wp_safe_redirect(admin_url('edit.php?post_type=works&page=works-order&saved=1'));
	exit;
});

add_action('pre_get_posts', function ($query) {
	if (! is_admin() || ! $query->is_main_query() || $query->get('post_type') !== 'works' || $query->get('orderby')) {
		return;
	}

	$query->set('orderby', ['menu_order' => 'ASC', 'date' => 'DESC', 'ID' => 'DESC']);
});

add_action('init', function () {
	register_taxonomy('offer_category', ['works'], [
		'label'        => 'Kategorie realizacji',
		'labels'       => [
			'name'              => 'Kategorie realizacji',
			'singular_name'     => 'Kategoria realizacji',
			'search_items'      => 'Szukaj kategorii',
			'all_items'         => 'Wszystkie kategorie',
			'parent_item'       => 'Kategoria nadrzędna',
			'parent_item_colon' => 'Kategoria nadrzędna:',
			'edit_item'         => 'Edytuj kategorię',
			'update_item'       => 'Aktualizuj kategorię',
			'add_new_item'      => 'Dodaj nową kategorię',
			'new_item_name'     => 'Nazwa nowej kategorii',
			'menu_name'         => 'Kategorie',
		],
		'hierarchical' => true,
		'public'       => true,
		'show_in_rest' => true,
		'rewrite'      => ['slug' => 'kategoria-oferty', 'with_front' => false],
	]);
});

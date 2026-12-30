<?php

namespace App\Blocks;

use App\Support\SectionClasses;
use Log1x\AcfComposer\Block;
use StoutLogic\AcfBuilder\FieldsBuilder;

class CaseBlock extends Block
{
	public $name = 'Case';
	public $description = 'Opis realizacji z dużymi zdjęciami';
	public $slug = 'case';
	public $category = 'formatting';
	public $icon = 'media-text';
	public $keywords = ['case', 'projekt', 'realizacja', 'zdjęcie'];
	public $mode = 'edit';
	public $supports = [
		'align' => false,
		'mode' => true,
		'jsx' => true,
		'anchor' => true,
		'customClassName' => true,
	];

	public function fields()
	{
		$case = new FieldsBuilder('case');

		$case
			->setLocation('block', '==', 'acf/case')

			/*--- ELEMENTY ---*/

			->addTab('Elementy', ['placement' => 'top'])
			->addGroup('g_case', ['label' => ''])
			->addText('header', [
				'label' => 'Nagłówek',
			])
			->addWysiwyg('text', [
				'label' => 'Treść',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => true,
			])
			->addText('header1', [
				'label' => 'Nagłówek',
			])
			->addWysiwyg('text1', [
				'label' => 'Treść',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => true,
			])
			->addText('header2', [
				'label' => 'Nagłówek',
			])
			->addWysiwyg('text2', [
				'label' => 'Treść',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => true,
			])
			->addSelect('color', [
				'label' => 'Kolor nagłówka',
				'choices' => [
					'yellow' => 'Żółty',
					'orange' => 'Pomarańczowy',
					'jasmine' => 'Jaśminowy',
					'purple' => 'Fioletowy',
					'dark-purple' => 'Ciemnofioletowy',
					'blue' => 'Niebieski',
				],
				'default_value' => 'yellow',
				'ui' => 0,
				'allow_null' => 0,
			])
			->addImage('scroll', [
				'label' => 'Przewijana strona – komputer',
				'instructions' => 'Zrzut całej strony głównej od góry do stopki (WebP lub JPG, szerokość ok. 1600 px, wysokość do 16000 px). Pokaże się jako animacja nad obrazami.',
				'return_format' => 'array',
				'preview_size' => 'thumbnail',
			])
			->addImage('scroll_mobile', [
				'label' => 'Przewijana strona – telefon',
				'instructions' => 'Opcjonalny zrzut całej wersji mobilnej (szerokość ok. 460 px). Działa razem z wersją na komputer.',
				'return_format' => 'array',
				'preview_size' => 'thumbnail',
			])
			->addFile('scroll_video', [
				'label' => 'Przewijana strona – nagranie, komputer',
				'instructions' => 'Opcjonalne wideo MP4 z żywymi animacjami strony (proporcje 16:10, bez dźwięku). Zastępuje przewijany zrzut, który zostaje obrazem startowym – dodaj też zrzut.',
				'return_format' => 'array',
				'mime_types' => 'mp4,webm',
			])
			->addFile('scroll_mobile_video', [
				'label' => 'Przewijana strona – nagranie, telefon',
				'instructions' => 'Opcjonalne wideo MP4 wersji mobilnej (proporcje 390:844), tej samej długości co wersja na komputer. Dodaj też zrzut.',
				'return_format' => 'array',
				'mime_types' => 'mp4,webm',
			])
			->addImage('image', [
				'label' => 'Obraz',
				'return_format' => 'array',
				'preview_size' => 'thumbnail',
			])
			->addImage('image2', [
				'label' => 'Obraz dodatkowy',
				'return_format' => 'array',
				'preview_size' => 'thumbnail',
			])
			->endGroup()

			/*--- USTAWIENIA BLOKU ---*/

			->addTab('Ustawienia bloku', ['placement' => 'top'])
			->addText('section_id', [
				'label' => 'ID',
			])
			->addText('section_class', [
				'label' => 'Dodatkowe klasy CSS',
			])
			->addTrueFalse('flip', [
				'label' => 'Odwrotna kolejność',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addTrueFalse('wide', [
				'label' => 'Szeroka kolumna',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addTrueFalse('nomt', [
				'label' => 'Usunięcie marginesu górnego',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addTrueFalse('gap', [
				'label' => 'Większy odstęp',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addSelect('background', [
				'label' => 'Kolor tła',
				'choices' => SectionClasses::backgroundChoices(),
				'default_value' => 'none',
				'ui' => 0,
				'allow_null' => 0,
			]);

		return $case;
	}

	public function with(): array
	{
		$case = get_field('g_case') ?: [];
		$header_classes = [
			'yellow' => 'yellow-stroke',
			'orange' => 'orange-stroke',
			'jasmine' => 'jasmine-stroke',
			'purple' => 'purple-stroke',
			'dark-purple' => 'darkpurple-stroke',
			'blue' => 'blue-stroke',
		];

		$fields = [
			'g_case' => $case,
			'header_class' => $header_classes[$case['color'] ?? 'yellow'] ?? 'yellow-stroke',
			'sections' => $this->sections($case),
			'scroll' => $this->fullImage($case['scroll'] ?? null),
			'scroll_mobile' => $this->fullImage($case['scroll_mobile'] ?? null),
			// w transformacjach cyfrowych ekrany są wizualizacjami (poufność klienta)
			'confidential' => has_term('transformacja-cyfrowa', 'offer_category', get_the_ID()),
			'contact_url' => ($contact = get_page_by_path('kontakt')) ? get_permalink($contact) : home_url('/kontakt/'),
			'section_id' => get_field('section_id'),
			'section_class' => get_field('section_class'),
			'flip' => (bool) get_field('flip'),
			'wide' => (bool) get_field('wide'),
			'nomt' => (bool) get_field('nomt'),
			'gap' => (bool) get_field('gap'),
			'background' => get_field('background') ?: get_field('default_block_background', 'option') ?: 'none',
		];

		$fields['sectionClass'] = SectionClasses::fromMap($fields, [
			'flip' => 'order-flip',
			'wide' => 'wide',
			'nomt' => '!mt-0',
			'gap' => 'wider-gap',
		]);

		return $fields;
	}

	/**
	 * Oryginalny plik obrazu. WordPress zmniejsza zdjęcia wyższe niż 2560 px,
	 * więc długi zrzut strony w wersji „-scaled” byłby nieczytelny.
	 */
	private function fullImage($image): ?array
	{
		if (empty($image['ID']) || empty($image['url'])) {
			return null;
		}

		$image['url'] = wp_get_original_image_url($image['ID']) ?: $image['url'];

		return $image;
	}

	/**
	 * Treść jako lista części [header, text] do kolumn „Wyzwanie” / „Rozwiązanie”.
	 * Osobne pola header1/text1, header2/text2 mają pierwszeństwo; w przeciwnym razie
	 * jedno pole WYSIWYG jest dzielone na nagłówkach <h3>.
	 */
	private function sections(array $case): array
	{
		$sections = [];

		foreach ([1, 2] as $i) {
			if (!empty($case["header{$i}"]) || !empty($case["text{$i}"])) {
				$sections[] = ['header' => $case["header{$i}"] ?? '', 'text' => $case["text{$i}"] ?? ''];
			}
		}

		$text = (string) ($case['text'] ?? '');
		if (trim(wp_strip_all_tags($text)) === '') {
			return $sections;
		}

		$parts = preg_split('/<h3[^>]*>(.*?)<\/h3>/is', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
		$isEmpty = fn (string $html) => trim(str_replace('&nbsp;', '', wp_strip_all_tags($html))) === '';

		if (!$isEmpty($parts[0])) {
			$sections[] = ['header' => '', 'text' => $parts[0]];
		}

		for ($i = 1; $i < count($parts); $i += 2) {
			$body = $parts[$i + 1] ?? '';
			/* puste akapity z edytora na końcu treści */
			$body = preg_replace('/(<p>(&nbsp;|\s)*<\/p>\s*)+$/i', '', $body);
			$sections[] = ['header' => wp_strip_all_tags($parts[$i]), 'text' => $isEmpty($body) ? '' : $this->highlightEffect($body)];
		}

		return $sections;
	}
	/**
	 * Akapit zaczynający się od „Efekt:” dostaje klasę __effect (wyróżnienie w case.scss).
	 */
	private function highlightEffect(string $html): string
	{
		return preg_replace('/<p>\s*Efekt:\s*/u', '<p class="__effect"><strong>Efekt:</strong> ', $html);
	}
}

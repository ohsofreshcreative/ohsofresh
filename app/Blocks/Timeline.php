<?php

namespace App\Blocks;

use App\Support\SectionClasses;
use Log1x\AcfComposer\Block;
use StoutLogic\AcfBuilder\FieldsBuilder;

class Timeline extends Block
{
	public $name = 'Oś czasu';
	public $description = 'Kolejne kroki na pionowej osi wypełniającej się przy przewijaniu';
	public $slug = 'timeline';
	public $category = 'formatting';
	public $icon = 'backup';
	public $keywords = ['oś czasu', 'proces', 'kroki', 'etapy'];
	public $mode = 'edit';
	public $supports = [
		'align' => false,
		'mode' => true,
		'jsx' => true,
	];

	public function fields()
	{
		$timeline = new FieldsBuilder('timeline');

		$timeline
			->setLocation('block', '==', 'acf/timeline')

			/*--- TREŚCI ---*/

			->addTab('Treści', ['placement' => 'top'])
			->addGroup('g_timeline', ['label' => ''])
			->addText('subheader', ['label' => 'Nadtytuł'])
			->addText('header', ['label' => 'Nagłówek'])
			->addWysiwyg('text', [
				'label' => 'Treść',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => true,
			])
			->endGroup()

			/*--- KROKI ---*/

			->addTab('Kroki', ['placement' => 'top'])
			->addRepeater('r_timeline', [
				'label' => 'Kroki',
				'layout' => 'table',
				'min' => 1,
				'button_label' => 'Dodaj krok',
			])
			->addImage('icon', [
				'label' => 'Ikona',
				'return_format' => 'array',
				'preview_size' => 'thumbnail',
			])
			->addText('header', ['label' => 'Nagłówek'])
			->addWysiwyg('text', [
				'label' => 'Treść',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => true,
			])
			->addSelect('color', [
				'label' => 'Kolor kroku',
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
			->addTrueFalse('featured', [
				'label' => 'Wyróżniony',
				'instructions' => 'Ramka i kropka w gradiencie marki.',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->endRepeater()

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

		return $timeline;
	}

	public function with(): array
	{
		$fields = [
			'g_timeline' => get_field('g_timeline') ?: [],
			'r_timeline' => get_field('r_timeline') ?: [],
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

		$fields['lineColors'] = self::lineColors($fields['r_timeline']);

		return $fields;
	}

	// linia przechodzi przez kolory kolejnych kroków; gradient wymaga co najmniej dwóch
	public static function lineColors(array $items): string
	{
		$colors = array_map(
			fn ($item) => ($item['color'] ?? '') === 'blue' ? 'var(--brand-second)' : 'var(--brand-' . (($item['color'] ?? '') ?: 'yellow') . ')',
			$items
		);

		return implode(', ', count($colors) === 1 ? [$colors[0], $colors[0]] : $colors);
	}
}

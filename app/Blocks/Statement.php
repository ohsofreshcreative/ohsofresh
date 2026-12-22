<?php

namespace App\Blocks;

use App\Support\SectionClasses;
use Log1x\AcfComposer\Block;
use StoutLogic\AcfBuilder\FieldsBuilder;

class Statement extends Block
{
	public $name = 'Hasło ze szkłem';
	public $description = 'Hasło z przyciskiem i punktami na zdjęciu, na którym mieni się szkło';
	public $slug = 'statement';
	public $category = 'formatting';
	public $icon = 'cover-image';
	public $keywords = ['hasło', 'nagłówek', 'zdjęcie', 'tło'];
	public $mode = 'edit';
	public $supports = [
		'align' => false,
		'mode' => true,
		'jsx' => true,
	];

	public function fields()
	{
		$statement = new FieldsBuilder('statement');

		$statement
			->setLocation('block', '==', 'acf/statement')
			/*--- TREŚĆ ---*/
			->addTab('Treści', ['placement' => 'top'])
			->addGroup('g_statement', ['label' => ''])
			->addImage('image', [
				'label' => 'Zdjęcie w tle',
				'instructions' => 'Ruch szkła jest dopasowany do zdjęcia z laptopem (to samo co na podstronie transformacji). Przy innym zdjęciu włącz „Bez efektu szkła” w ustawieniach bloku.',
				'return_format' => 'array',
				'preview_size' => 'medium',
			])
			->addText('subheader', ['label' => 'Nadtytuł'])
			->addText('header', ['label' => 'Nagłówek'])
			->addText('header_accent', [
				'label' => 'Druga linia nagłówka',
				'instructions' => 'Wyświetla się w nowej linii.',
			])
			->addWysiwyg('text', [
				'label' => 'Treść',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => true,
			])
			->addLink('button', [
				'label' => 'Przycisk',
				'return_format' => 'array',
			])
			->endGroup()

			/*--- PUNKTY ---*/
			->addTab('Punkty', ['placement' => 'top'])
			->addRepeater('r_statement', [
				'label' => 'Punkty pod linią',
				'layout' => 'table',
				'max' => 4,
				'button_label' => 'Dodaj punkt',
			])
			->addText('header', [
				'label' => 'Problem (przed)',
				'instructions' => 'Wyświetla się małym, przekreślonym tekstem.',
			])
			->addText('note', [
				'label' => 'Korzyść (po)',
				'instructions' => 'Wyświetla się jako nagłówek punktu.',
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
			->addTrueFalse('noglass', [
				'label' => 'Bez efektu szkła',
				'instructions' => 'Samo zdjęcie, bez animacji. Włącz przy zdjęciu innym niż laptop.',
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

		return $statement;
	}

	public function with(): array
	{
		$fields = [
			'g_statement' => get_field('g_statement'),
			'r_statement' => get_field('r_statement'),

			'section_id' => get_field('section_id'),
			'section_class' => get_field('section_class'),

			'flip' => (bool) get_field('flip'),
			'wide' => (bool) get_field('wide'),
			'nomt' => (bool) get_field('nomt'),
			'gap' => (bool) get_field('gap'),
			'noglass' => (bool) get_field('noglass'),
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
}

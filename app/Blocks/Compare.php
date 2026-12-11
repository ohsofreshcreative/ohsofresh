<?php

namespace App\Blocks;

use App\Support\SectionClasses;
use Log1x\AcfComposer\Block;
use StoutLogic\AcfBuilder\FieldsBuilder;

class Compare extends Block
{
	public $name = 'Porównanie przed / po';
	public $description = 'Porównanie obszarów: minusy (przed) i plusy (po)';
	public $slug = 'compare';
	public $category = 'formatting';
	public $icon = 'image-flip-horizontal';
	public $keywords = ['porównanie', 'przed', 'po', 'plusy', 'minusy'];
	public $mode = 'edit';
	public $supports = [
		'align' => false,
		'mode' => true,
		'jsx' => true,
	];

	public function fields()
	{
		$compare = new FieldsBuilder('compare');

		$compare
			->setLocation('block', '==', 'acf/compare')
			/*--- TREŚĆ ---*/
			->addTab('Treści', ['placement' => 'top'])
			->addGroup('g_compare', ['label' => ''])
			->addText('subheader', ['label' => 'Nadtytuł'])
			->addText('header', ['label' => 'Nagłówek'])
			->addWysiwyg('text', [
				'label' => 'Treść',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => true,
			])
			->addText('label_minus', [
				'label' => 'Etykieta kolumny minusów',
				'default_value' => 'Bez zmian',
			])
			->addText('label_plus', [
				'label' => 'Etykieta kolumny plusów',
				'default_value' => 'Po transformacji',
			])
			->endGroup()

			/*--- PORÓWNANIE ---*/
			->addTab('Porównanie', ['placement' => 'top'])
			->addRepeater('r_compare', [
				'label' => 'Obszary',
				'layout' => 'table',
				'min' => 1,
				'button_label' => 'Dodaj obszar',
			])
			->addText('header', ['label' => 'Obszar'])
			->addWysiwyg('minus', [
				'label' => 'Minus (przed)',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => true,
			])
			->addWysiwyg('plus', [
				'label' => 'Plus (po)',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => true,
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

		return $compare;
	}

	public function with(): array
	{
		$fields = [
			'g_compare' => get_field('g_compare'),
			'r_compare' => get_field('r_compare'),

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
}

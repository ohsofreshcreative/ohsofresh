<?php

namespace App\Blocks;

use App\Support\SectionClasses;
use Log1x\AcfComposer\Block;
use StoutLogic\AcfBuilder\FieldsBuilder;

class MatchBlock extends Block
{
	public $name = 'Dopasowanie';
	public $description = 'Wybór sytuacji klienta i dopasowany etap współpracy';
	public $slug = 'match';
	public $category = 'formatting';
	public $icon = 'yes-alt';
	public $keywords = ['dopasowanie', 'wybór', 'sytuacja', 'oferta'];
	public $mode = 'edit';
	public $supports = [
		'align' => false,
		'mode' => true,
		'jsx' => true,
	];

	public function fields()
	{
		$match = new FieldsBuilder('match');

		$match
			->setLocation('block', '==', 'acf/match')
			/*--- TREŚĆ ---*/
			->addTab('Treści', ['placement' => 'top'])
			->addGroup('g_match', ['label' => ''])
			->addText('subheader', ['label' => 'Nadtytuł'])
			->addText('header', ['label' => 'Nagłówek'])
			->addText('header_accent', [
				'label' => 'Wyróżniony fragment nagłówka',
				'instructions' => 'Wyświetla się w nowej linii, w kolorze marki.',
			])
			->addWysiwyg('text', [
				'label' => 'Treść',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => true,
			])
			->addText('question', ['label' => 'Pytanie nad listą'])
			->addText('match_label', ['label' => 'Nadtytuł karty dopasowania'])
			->addText('keep_label', ['label' => 'Nagłówek „co zyskujesz”'])
			->addText('note', [
				'label' => 'Notka pod przyciskiem',
				'instructions' => 'Wyświetla się pod przyciskiem w każdej sytuacji.',
				'default_value' => '30 minut · Bez zobowiązań · Konkretne wskazówki na start',
			])
			->endGroup()

			/*--- SYTUACJE ---*/
			->addTab('Sytuacje', ['placement' => 'top'])
			->addRepeater('r_match', [
				'label' => 'Sytuacje',
				'layout' => 'block',
				'min' => 1,
				'max' => 5,
				'button_label' => 'Dodaj sytuację',
			])
			->addText('header', ['label' => 'Cytat (sytuacja klienta)'])
			->addText('title', ['label' => 'Dopasowany etap'])
			->addWysiwyg('text', [
				'label' => 'Treść',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => true,
			])
			->addWysiwyg('keep', [
				'label' => 'Co zyskujesz',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => true,
			])
			->addLink('button', [
				'label' => 'Przycisk',
				'return_format' => 'array',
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

		return $match;
	}

	public function with(): array
	{
		$fields = [
			'g_match' => get_field('g_match'),
			'r_match' => get_field('r_match'),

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

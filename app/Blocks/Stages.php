<?php

namespace App\Blocks;

use App\Support\SectionClasses;
use Log1x\AcfComposer\Block;
use StoutLogic\AcfBuilder\FieldsBuilder;

class Stages extends Block
{
	public $name = 'Etapy współpracy';
	public $description = 'Przełączane etapy współpracy z kartą celu';
	public $slug = 'stages';
	public $category = 'formatting';
	public $icon = 'editor-ol';
	public $keywords = ['etapy', 'współpraca', 'oferta', 'proces'];
	public $mode = 'edit';
	public $supports = [
		'align' => false,
		'mode' => true,
		'jsx' => true,
	];

	public function fields()
	{
		$stages = new FieldsBuilder('stages');

		$stages
			->setLocation('block', '==', 'acf/stages')
			/*--- TREŚĆ ---*/
			->addTab('Treści', ['placement' => 'top'])
			->addGroup('g_stages', ['label' => ''])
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
			->endGroup()

			/*--- ETAPY ---*/
			->addTab('Etapy', ['placement' => 'top'])
			->addRepeater('r_stages', [
				'label' => 'Etapy',
				'layout' => 'table',
				'min' => 1,
				'max' => 4,
				'button_label' => 'Dodaj etap',
			])
			->addImage('image', [
				'label' => 'Obraz',
				'return_format' => 'array',
				'preview_size' => 'medium',
			])
			->addText('label', ['label' => 'Etykieta (np. Zacznij tutaj)'])
			->addText('header', ['label' => 'Nazwa etapu'])
			->addText('timing', ['label' => 'Czas i forma (np. ok. 4 tygodnie · diagnoza)'])
			->addWysiwyg('text', [
				'label' => 'Treść',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => true,
			])
			->addWysiwyg('keep', [
				'label' => 'Co dostajesz',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => true,
			])
			->addText('depth', ['label' => 'Opis głębokości (np. Pierwszy odczyt liczb)'])
			->addLink('button', [
				'label' => 'Przycisk',
				'return_format' => 'array',
			])
			->endRepeater()

			/*--- CEL ---*/
			->addTab('Cel współpracy', ['placement' => 'top'])
			->addGroup('g_destination', ['label' => ''])
			->addImage('image', [
				'label' => 'Obraz',
				'return_format' => 'array',
				'preview_size' => 'medium',
			])
			->addText('subheader', ['label' => 'Nadtytuł'])
			->addText('header', ['label' => 'Nagłówek'])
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

		return $stages;
	}

	public function with(): array
	{
		$fields = [
			'g_stages' => get_field('g_stages'),
			'r_stages' => get_field('r_stages'),
			'g_destination' => get_field('g_destination'),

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

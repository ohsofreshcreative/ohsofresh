<?php

namespace App\Blocks;

use App\Support\SectionClasses;
use Log1x\AcfComposer\Block;
use StoutLogic\AcfBuilder\FieldsBuilder;

class Vision extends Block
{
	public $name = 'Misja i wizja';
	public $description = 'Dwa panele (misja i wizja) oraz pasek z korzyściami dla klienta';
	public $slug = 'vision';
	public $category = 'formatting';
	public $icon = 'flag';
	public $keywords = ['misja', 'wizja', 'korzyści', 'o nas'];
	public $mode = 'edit';
	public $supports = [
		'align' => false,
		'mode' => true,
		'jsx' => true,
	];

	public function fields()
	{
		$vision = new FieldsBuilder('vision');

		$vision
			->setLocation('block', '==', 'acf/vision')
			/*--- TREŚĆ ---*/
			->addTab('Treści', ['placement' => 'top'])
			->addGroup('g_vision', ['label' => ''])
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
			->addText('gains_header', [
				'label' => 'Nagłówek paska korzyści',
				'instructions' => 'Np. „Co zyskujesz”.',
			])
			->endGroup()

			/*--- PANELE ---*/
			->addTab('Panele', ['placement' => 'top'])
			->addRepeater('r_vision', [
				'label' => 'Panele',
				'instructions' => 'Pierwszy panel jest ciemny, drugi w gradiencie marki.',
				'layout' => 'table',
				'min' => 1,
				'max' => 2,
				'button_label' => 'Dodaj panel',
			])
			->addText('label', [
				'label' => 'Etykieta',
				'instructions' => 'Np. „Misja”.',
			])
			->addText('header', ['label' => 'Nagłówek'])
			->addWysiwyg('text', [
				'label' => 'Treść',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => true,
			])
			->addImage('image', [
				'label' => 'Zdjęcie w rogu',
				'instructions' => 'Opcjonalne. Kwadratowe zdjęcie twarzy w kółku na górnym rogu panelu (pierwszy panel: lewy róg, drugi: prawy).',
				'return_format' => 'array',
				'preview_size' => 'thumbnail',
			])
			->addText('image_name', [
				'label' => 'Imię i nazwisko wokół zdjęcia',
				'instructions' => 'Obracający się napis dookoła zdjęcia. Puste pole = bez napisu.',
			])
			->endRepeater()

			/*--- KORZYŚCI ---*/
			->addTab('Korzyści', ['placement' => 'top'])
			->addRepeater('r_gains', [
				'label' => 'Korzyści',
				'layout' => 'table',
				'button_label' => 'Dodaj korzyść',
			])
			->addText('header', ['label' => 'Nagłówek'])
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

		return $vision;
	}

	public function with(): array
	{
		$fields = [
			'g_vision' => get_field('g_vision'),
			'r_vision' => get_field('r_vision'),
			'r_gains' => get_field('r_gains'),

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

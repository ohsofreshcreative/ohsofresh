<?php

namespace App\Blocks;

use App\Support\SectionClasses;
use Log1x\AcfComposer\Block;
use StoutLogic\AcfBuilder\FieldsBuilder;

class Goals extends Block
{
	public $name = 'Cele biznesowe';
	public $description = 'Panele z grafikami: cel klienta i usługa, która do niego prowadzi';
	public $slug = 'goals';
	public $category = 'formatting';
	public $icon = 'columns';
	public $keywords = ['cele', 'usługi', 'panele', 'biznes'];
	public $mode = 'edit';
	public $supports = [
		'align' => false,
		'mode' => true,
		'jsx' => true,
	];

	public function fields()
	{
		$goals = new FieldsBuilder('goals');

		$goals
			->setLocation('block', '==', 'acf/goals')
			/*--- TREŚĆ ---*/
			->addTab('Treści', ['placement' => 'top'])
			->addGroup('g_goals', ['label' => ''])
			->addText('subheader', ['label' => 'Nadtytuł'])
			->addText('header', ['label' => 'Nagłówek'])
			->addWysiwyg('text', [
				'label' => 'Treść',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => true,
			])
			->endGroup()

			/*--- CELE ---*/
			->addTab('Cele', ['placement' => 'top'])
			->addRepeater('r_goals', [
				'label' => 'Cele',
				'layout' => 'block',
				'min' => 2,
				'max' => 4,
				'button_label' => 'Dodaj cel',
			])
			->addImage('image', [
				'label' => 'Grafika',
				'return_format' => 'array',
				'preview_size' => 'medium',
			])
			->addText('header', ['label' => 'Nagłówek'])
			->addLink('link', [
				'label' => 'Link',
				'instructions' => 'Cały panel jest klikalny.',
				'return_format' => 'array',
				'required' => 1,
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

		return $goals;
	}

	public function with(): array
	{
		$fields = [
			'g_goals' => get_field('g_goals'),
			'r_goals' => get_field('r_goals'),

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

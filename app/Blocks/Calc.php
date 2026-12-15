<?php

namespace App\Blocks;

use App\Support\SectionClasses;
use Log1x\AcfComposer\Block;
use StoutLogic\AcfBuilder\FieldsBuilder;

class Calc extends Block
{
	/** Tygodnie pracy w roku po odjęciu urlopu. */
	private const WEEKS = 48;

	/** Godziny pracy w tygodniu na pełnym etacie. */
	private const FULL_TIME = 40;

	/** Najmniejsza oszczędność (w etatach), przy której wdrożenie ma sens. */
	private const MIN_SAVING = 0.5;

	public $name = 'Kalkulator strat';
	public $description = 'Suwaki, które liczą roczny koszt ręcznej pracy';
	public $slug = 'calc';
	public $category = 'formatting';
	public $icon = 'calculator';
	public $keywords = ['kalkulator', 'koszt', 'suwak', 'straty'];
	public $mode = 'edit';
	public $supports = [
		'align' => false,
		'mode' => true,
		'jsx' => true,
	];

	public function fields()
	{
		$calc = new FieldsBuilder('calc');

		$calc
			->setLocation('block', '==', 'acf/calc')
			/*--- TREŚĆ ---*/
			->addTab('Treści', ['placement' => 'top'])
			->addGroup('g_calc', ['label' => ''])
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
			->addLink('button', [
				'label' => 'Przycisk',
				'return_format' => 'array',
			])
			->endGroup()

			/*--- KALKULATOR ---*/
			->addTab('Kalkulator', ['placement' => 'top'])
			->addGroup('g_defaults', [
				'label' => 'Wartości początkowe',
				'layout' => 'table',
			])
			->addNumber('people', ['label' => 'Liczba osób', 'default_value' => 3, 'min' => 1, 'max' => 20])
			->addNumber('hours', ['label' => 'Godziny tygodniowo', 'default_value' => 10, 'min' => 1, 'max' => 40])
			->addNumber('rate', ['label' => 'Koszt godziny (zł)', 'default_value' => 60, 'min' => 30, 'max' => 200, 'step' => 5])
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

		return $calc;
	}

	public function with(): array
	{
		$sliders = $this->sliders((array) get_field('g_defaults'));
		[$people, $hours, $rate] = array_column($sliders, 'value');

		$fields = [
			'g_calc' => get_field('g_calc'),
			'sliders' => $sliders,
			'weeks' => self::WEEKS,
			'fullTime' => self::FULL_TIME,
			'minSaving' => self::MIN_SAVING,
			'yearlyCost' => $people * $hours * $rate * self::WEEKS,
			'jobs' => $people * $hours / self::FULL_TIME,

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
	 * Suwaki kalkulatora w kolejności: osoby, godziny, stawka.
	 *
	 * @return array<int, array<string, int|string>>
	 */
	private function sliders(array $defaults): array
	{
		$sliders = [
			['name' => 'people', 'label' => 'Ile osób ręcznie przepisuje dane?', 'unit' => 'os.', 'min' => 1, 'max' => 20, 'step' => 1, 'value' => 3],
			['name' => 'hours', 'label' => 'Ile godzin tygodniowo zajmuje to jednej osobie?', 'unit' => 'h', 'min' => 1, 'max' => 40, 'step' => 1, 'value' => 10],
			['name' => 'rate', 'label' => 'Ile kosztuje Cię godzina jej pracy?', 'unit' => 'zł', 'min' => 30, 'max' => 200, 'step' => 5, 'value' => 60],
		];

		return array_map(static function (array $slider) use ($defaults): array {
			$value = (int) ($defaults[$slider['name']] ?? 0) ?: $slider['value'];
			$slider['value'] = max($slider['min'], min($slider['max'], $value));

			return $slider;
		}, $sliders);
	}
}

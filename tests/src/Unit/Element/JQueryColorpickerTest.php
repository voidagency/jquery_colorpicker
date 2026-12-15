<?php

namespace Drupal\Tests\jquery_colorpicker\Unit\Element;

use Drupal\colorapi\Service\ColorapiService;
use Drupal\Core\DependencyInjection\ContainerBuilder;
use Drupal\Core\Extension\ExtensionPathResolver;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Tests\UnitTestCase;
use Drupal\jquery_colorpicker\Element\JQueryColorpickerElement;

/**
 * @coversDefaultClass \Drupal\jquery_colorpicker\Element\JQueryColorpickerElement
 * @group jquery_colorpicker
 */
class JQueryColorpickerTest extends UnitTestCase {

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();

    $container = new ContainerBuilder();
    $container->set('colorapi.service', new ColorapiService());
    $path_resolver = $this->createMock(ExtensionPathResolver::class);
    $path_resolver->method('getPath')
      ->with('module', 'vactory_jquerycolorpicker_css_fix')
      ->willReturn('profiles/contrib/vactory_starter_kit/modules/vactory_jquerycolorpicker_css_fix');
    $container->set('extension.path.resolver', $path_resolver);
    \Drupal::setContainer($container);
  }

  /**
   * @covers ::valueCallback
   *
   * @dataProvider providerTestValueCallback
   */
  public function testValueCallback($expected, $input) {
    $element = [];
    $form_state = $this->prophesize(FormStateInterface::class)->reveal();
    $this->assertSame($expected, JQueryColorpickerElement::valueCallback($element, $input, $form_state));
  }

  /**
   * Data provider for testValueCallback()
   */
  public static function providerTestValueCallback() {
    $data = [];

    $data[] = [NULL, FALSE];
    $data[] = [NULL, ['test']];
    $test = new \stdClass();
    $test->color = 'test';
    $data[] = [NULL, $test];
    $test->color = '123456';
    $data[] = [NULL, $test];
    $data[] = ['#123456', '#123456'];
    $data[] = [NULL, '1'];

    return $data;
  }

  /**
   * @covers ::valueCallback
   */
  public function testValidateElementEmpty() {
    $element = ['#value' => ''];
    $form_state = $this->prophesize(FormStateInterface::class)->reveal();
    $this->assertSame(NULL, JQueryColorpickerElement::validateElement($element, $form_state));
  }

  /**
   * @covers ::processElement
   *
   * @dataProvider providerTestProcessElementBackground
   */
  public function testProcessElementBackground($background, $expected_file) {
    $element = ['#parents' => ['field_color']];
    if ($background !== NULL) {
      $element['#jquery_colorpicker_background'] = $background;
    }
    $form_state = $this->prophesize(FormStateInterface::class)->reveal();
    $complete_form = [];
    $element = JQueryColorpickerElement::processElement($element, $form_state, $complete_form);

    $settings = $element['#attached']['drupalSettings']['jqueryColorpicker']['elements'][$element['#id']];
    // The images of vactory_jquerycolorpicker_css_fix live under assets/.
    $this->assertSame('/profiles/contrib/vactory_starter_kit/modules/vactory_jquerycolorpicker_css_fix/assets/images/colorpicker/' . $expected_file, $settings['background']);
  }

  /**
   * Data provider for testProcessElementBackground()
   */
  public static function providerTestProcessElementBackground() {
    return [
      'default' => [NULL, 'select.png'],
      'empty' => ['', 'select.png'],
      'select.png' => ['select.png', 'select.png'],
      'select2.png' => ['select2.png', 'select2.png'],
      'unknown falls back' => ['../../evil.png', 'select.png'],
    ];
  }

}

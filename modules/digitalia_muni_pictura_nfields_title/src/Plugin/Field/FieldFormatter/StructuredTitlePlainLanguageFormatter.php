<?php

declare(strict_types=1);

namespace Drupal\digitalia_muni_pictura_nfields_title\Plugin\Field\FieldFormatter;

use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Field\FormatterBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Render\Markup;
use Drupal\digitalia_muni_pictura_nfields_title\Plugin\Field\FieldType\StructuredTitleItem;

/**
 * Plugin implementation of the 'digitalia_muni_pictura_nfields_title_display' formatter.
 *
 * @FieldFormatter(
 *   id = "digitalia_muni_pictura_nfields_title_plain_language",
 *   label = @Translation("Plain single language"),
 *   field_types = {"digitalia_muni_pictura_nfields_title"},
 * )
 */
final class StructuredTitlePlainLanguageFormatter extends FormatterBase {

  /**
   * {@inheritdoc}
   */
  public function viewElements(FieldItemListInterface $items, $langcode): array {
    $element = [];

    // Only for interface languages
    $lang_mapping = [
      "en" => "eng",
      "cs" => "ces",
    ];

    $title = $items[0]->title;

    foreach ($items as $delta => $item) {
      if ($item->title && $item->language === $lang_mapping[$langcode]) {
        $title = $item->title;
        break;
      }
    }

    $build['display_value'] = [
      '#type' => 'markup',
      '#markup' => $title,
    ];

    $element[0] = $build;

    return $element;
  }

}

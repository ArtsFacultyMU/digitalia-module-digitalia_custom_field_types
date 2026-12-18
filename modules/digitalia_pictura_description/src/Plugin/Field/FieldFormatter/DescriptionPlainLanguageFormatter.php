<?php

declare(strict_types=1);

namespace Drupal\digitalia_pictura_description\Plugin\Field\FieldFormatter;

use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Field\FormatterBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Render\Markup;
use Drupal\digitalia_pictura_description\Plugin\Field\FieldType\DescriptionItem;

/**
 * Plugin implementation of the 'digitalia_muni_pictura_nfields_title_display' formatter.
 *
 * @FieldFormatter(
 *   id = "digitalia_pictura_description_plain_language",
 *   label = @Translation("Plain single language"),
 *   field_types = {"digitalia_pictura_description"},
 * )
 */
final class DescriptionPlainLanguageFormatter extends FormatterBase {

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

    $description = $items[0]->description;

    foreach ($items as $delta => $item) {
      if ($item->description && $item->language === $lang_mapping[$langcode]) {
        $description = $item->description;
        break;
      }
    }

    $build['display_value'] = [
      '#type' => 'markup',
      '#markup' => $description,
    ];

    $element[0] = $build;

    return $element;
  }

}

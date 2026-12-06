<?php

declare(strict_types=1);

namespace Drupal\digitalia_field_biography\Plugin\Field\FieldFormatter;

use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Field\FormatterBase;
use Drupal\digitalia_field_biography\Plugin\Field\FieldType\BiographyItem;

/**
 * Plugin implementation of the 'digitalia_field_biography_default' formatter.
 *
 * @FieldFormatter(
 *   id = "digitalia_field_biography_default",
 *   label = @Translation("Default"),
 *   field_types = {"digitalia_field_biography"},
 * )
 */
final class BiographyDefaultFormatter extends FormatterBase {

  /**
   * {@inheritdoc}
   */
  public function viewElements(FieldItemListInterface $items, $langcode): array {
    $element = [];

    foreach ($items as $delta => $item) {

      if ($item->type) {
        $allowed_values = BiographyItem::allowedTypeValues();
        $element[$delta]['type'] = [
          '#type' => 'item',
          '#title' => $this->t('Type'),
          '#markup' => $allowed_values[$item->type],
        ];
      }

      if ($item->text) {
        $element[$delta]['text'] = [
          '#type' => 'item',
          '#title' => $this->t('Text'),
          '#markup' => $item->text,
        ];
      }

      if ($item->language) {
        $allowed_values = BiographyItem::allowedLanguageValues();
        $element[$delta]['language'] = [
          '#type' => 'item',
          '#title' => $this->t('Language'),
          '#markup' => $allowed_values[$item->language],
        ];
      }

    }

    return $element;
  }

}

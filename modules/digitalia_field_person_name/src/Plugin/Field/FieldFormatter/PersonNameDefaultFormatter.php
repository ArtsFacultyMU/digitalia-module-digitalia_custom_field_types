<?php

declare(strict_types=1);

namespace Drupal\digitalia_field_person_name\Plugin\Field\FieldFormatter;

use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Field\FormatterBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\digitalia_field_person_name\Plugin\Field\FieldType\PersonNameItem;

/**
 * Plugin implementation of the 'digitalia_field_person_name_default' formatter.
 *
 * @FieldFormatter(
 *   id = "digitalia_field_person_name_default",
 *   label = @Translation("Default"),
 *   field_types = {"digitalia_field_person_name"},
 * )
 */
final class PersonNameDefaultFormatter extends FormatterBase {

  /**
   * {@inheritdoc}
   */
  public static function defaultSettings(): array {
    return ['foo' => 'bar'] + parent::defaultSettings();
  }

  /**
   * {@inheritdoc}
   */
  public function settingsForm(array $form, FormStateInterface $form_state): array {
    $element['foo'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Foo'),
      '#default_value' => $this->getSetting('foo'),
    ];
    return $element;
  }

  /**
   * {@inheritdoc}
   */
  public function settingsSummary(): array {
    return [
      $this->t('Foo: @foo', ['@foo' => $this->getSetting('foo')]),
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function viewElements(FieldItemListInterface $items, $langcode): array {
    $element = [];

    foreach ($items as $delta => $item) {
      $parts = [];

      if ($item->category) {
        $allowed_values = PersonNameItem::allowedCategoryValues();
        $parts['category'] = $allowed_values[$item->category];
      }

      if ($item->given_name) {
        $parts['given_name'] = $item->given_name;
      }

      if ($item->nobiliary_particle) {
        $parts['nobiliary_particle'] = $item->nobiliary_particle;
      }

      if ($item->family_name) {
        $parts['family_name'] = $item->family_name;
      }

      if ($item->specification) {
        $parts['specification'] = $item->specification;
      }

      if ($item->characteristics) {
        $allowed_values = PersonNameItem::allowedCharacteristicsValues();
        $parts['characteristics'] = $allowed_values[$item->characteristics];
      }

      if ($item->type) {
        $allowed_values = PersonNameItem::allowedTypeValues();
        $parts['type'] = $allowed_values[$item->type];
      }

      if ($item->source) {
        $parts['source'] = $item->source;
      }

      if ($item->note) {
        $parts['note'] = $item->note;
      }

      if (!$parts) {
        continue;
      }

      $element[$delta] = [
        '#type' => 'container',
        '#attributes' => [
          'class' => [
            'container-inline',
            'digitalia-field-person-name-formatter',
          ],
        ],
      ];

      $is_first = TRUE;
      foreach ($parts as $key => $value) {
        $element[$delta][$key] = [
          '#markup' => $value,
          '#prefix' => ($is_first ? '' : '<span class="delimiter">, </span>') . '<span class="' . $key . '">',
          '#suffix' => '</span>',
        ];
        $is_first = FALSE;
      }
    }

    return $element;
  }

}

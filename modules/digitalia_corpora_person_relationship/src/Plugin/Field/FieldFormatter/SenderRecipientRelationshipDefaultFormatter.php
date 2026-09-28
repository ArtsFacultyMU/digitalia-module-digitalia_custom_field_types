<?php

declare(strict_types=1);

namespace Drupal\digitalia_corpora_person_relationship\Plugin\Field\FieldFormatter;

use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Field\FormatterBase;
use Drupal\digitalia_corpora_person_relationship\Plugin\Field\FieldType\SenderRecipientRelationshipItem;

/**
 * Plugin implementation of the 'digitalia_corpora_person_relationship_default' formatter.
 *
 * @FieldFormatter(
 *   id = "digitalia_corpora_person_relationship_default",
 *   label = @Translation("Default"),
 *   field_types = {"digitalia_corpora_person_relationship"},
 * )
 */
final class SenderRecipientRelationshipDefaultFormatter extends FormatterBase {

  /**
   * {@inheritdoc}
   */
  public function viewElements(FieldItemListInterface $items, $langcode): array {
    $element = [];

    foreach ($items as $delta => $item) {

      if ($item->relationship_type) {
        $allowed_values = SenderRecipientRelationshipItem::allowedRelationshipTypeValues();
        $element[$delta]['relationship_type'] = [
          '#type' => 'item',
          '#title' => $this->t('Relationship type'),
          '#markup' => $allowed_values[$item->relationship_type],
        ];
      }

      if ($item->relationship) {
        $allowed_values = SenderRecipientRelationshipItem::allowedRelationshipValues();
        $element[$delta]['relationship'] = [
          '#type' => 'item',
          '#title' => $this->t('Relationship'),
          '#markup' => $allowed_values[$item->relationship],
        ];
      }

      if ($item->relationship_validity) {
        $allowed_values = SenderRecipientRelationshipItem::allowedRelationshipValidityValues();
        $element[$delta]['relationship_validity'] = [
          '#type' => 'item',
          '#title' => $this->t('Relationship validity'),
          '#markup' => $allowed_values[$item->relationship_validity],
        ];
      }

    }

    return $element;
  }

}

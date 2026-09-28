<?php

declare(strict_types=1);

namespace Drupal\digitalia_corpora_person_relationship\Plugin\Field\FieldWidget;

use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Field\WidgetBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\digitalia_corpora_person_relationship\Plugin\Field\FieldType\SenderRecipientRelationshipItem;
use Symfony\Component\Validator\ConstraintViolationInterface;

/**
 * Defines the 'digitalia_corpora_person_relationship' field widget.
 *
 * @FieldWidget(
 *   id = "digitalia_corpora_person_relationship",
 *   label = @Translation("Sender recipient relationship"),
 *   field_types = {"digitalia_corpora_person_relationship"},
 * )
 */
final class SenderRecipientRelationshipWidget extends WidgetBase {

  /**
   * {@inheritdoc}
   */
  public function formElement(FieldItemListInterface $items, $delta, array $element, array &$form, FormStateInterface $form_state): array {

    $element['relationship_type'] = [
      '#type' => 'select',
      '#title' => $this->t('Relationship type'),
      '#options' => ['' => $this->t('- None -')] + SenderRecipientRelationshipItem::allowedRelationshipTypeValues(),
      '#default_value' => $items[$delta]->relationship_type ?? NULL,
    ];

    $element['relationship'] = [
      '#type' => 'select',
      '#title' => $this->t('Relationship'),
      '#options' => ['' => $this->t('- None -')] + SenderRecipientRelationshipItem::allowedRelationshipValues(),
      '#default_value' => $items[$delta]->relationship ?? NULL,
    ];

    $element['relationship_validity'] = [
      '#type' => 'select',
      '#title' => $this->t('Relationship validity'),
      '#options' => ['' => $this->t('- None -')] + SenderRecipientRelationshipItem::allowedRelationshipValidityValues(),
      '#default_value' => $items[$delta]->relationship_validity ?? NULL,
    ];

    $element['#theme_wrappers'] = ['container', 'form_element'];
    $element['#attributes']['class'][] = 'container-inline';
    $element['#attributes']['class'][] = 'digitalia-corpora-person-relationship-elements';
    $element['#attached']['library'][] = 'digitalia_corpora_person_relationship/digitalia_corpora_person_relationship';

    return $element;
  }

  /**
   * {@inheritdoc}
   */
  public function errorElement(array $element, ConstraintViolationInterface $error, array $form, FormStateInterface $form_state): array|bool {
    $element = parent::errorElement($element, $error, $form, $form_state);
    if ($element === FALSE) {
      return FALSE;
    }
    $error_property = explode('.', $error->getPropertyPath())[1];
    return $element[$error_property];
  }

  /**
   * {@inheritdoc}
   */
  public function massageFormValues(array $values, array $form, FormStateInterface $form_state): array {
    foreach ($values as $delta => $value) {
      if ($value['relationship_type'] === '') {
        $values[$delta]['relationship_type'] = NULL;
      }
      if ($value['relationship'] === '') {
        $values[$delta]['relationship'] = NULL;
      }
      if ($value['relationship_validity'] === '') {
        $values[$delta]['relationship_validity'] = NULL;
      }
    }
    return $values;
  }

}

<?php

declare(strict_types=1);

namespace Drupal\digitalia_field_work_institution\Plugin\Field\FieldWidget;

use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Field\WidgetBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\digitalia_field_work_institution\Plugin\Field\FieldType\WorkInInstitutionItem;
use Symfony\Component\Validator\ConstraintViolationInterface;

/**
 * Defines the 'digitalia_field_work_institution' field widget.
 *
 * @FieldWidget(
 *   id = "digitalia_field_work_institution",
 *   label = @Translation("Work in institution"),
 *   field_types = {"digitalia_field_work_institution"},
 * )
 */
final class WorkInInstitutionWidget extends WidgetBase {

  /**
   * {@inheritdoc}
   */
  public function formElement(FieldItemListInterface $items, $delta, array $element, array &$form, FormStateInterface $form_state): array {

    $element['institution'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Institution'),
      '#default_value' => $items[$delta]->institution ?? NULL,
      '#size' => 20,
    ];

    $element['timespan'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Timespan'),
      '#default_value' => $items[$delta]->timespan ?? NULL,
      '#size' => 20,
    ];

    $element['position'] = [
      '#type' => 'select',
      '#title' => $this->t('Position'),
      '#options' => ['' => $this->t('- None -')] + WorkInInstitutionItem::allowedPositionValues(),
      '#default_value' => $items[$delta]->position ?? NULL,
    ];

    $element['#theme_wrappers'] = ['container', 'form_element'];
    $element['#attributes']['class'][] = 'container-inline';
    $element['#attributes']['class'][] = 'digitalia-field-work-institution-elements';
    $element['#attached']['library'][] = 'digitalia_field_work_institution/digitalia_field_work_institution';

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
      if ($value['institution'] === '') {
        $values[$delta]['institution'] = NULL;
      }
      if ($value['timespan'] === '') {
        $values[$delta]['timespan'] = NULL;
      }
      if ($value['position'] === '') {
        $values[$delta]['position'] = NULL;
      }
    }
    return $values;
  }

}

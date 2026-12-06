<?php

declare(strict_types=1);

namespace Drupal\digitalia_field_studies\Plugin\Field\FieldWidget;

use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Field\WidgetBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\digitalia_field_studies\Plugin\Field\FieldType\StudiesItem;
use Symfony\Component\Validator\ConstraintViolationInterface;

/**
 * Defines the 'digitalia_field_studies' field widget.
 *
 * @FieldWidget(
 *   id = "digitalia_field_studies",
 *   label = @Translation("Studies"),
 *   field_types = {"digitalia_field_studies"},
 * )
 */
final class StudiesWidget extends WidgetBase {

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

    $element['specialization'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Specialization'),
      '#default_value' => $items[$delta]->specialization ?? NULL,
      '#size' => 20,
    ];

    $element['academic_degree'] = [
      '#type' => 'select',
      '#title' => $this->t('Academic degree'),
      '#options' => ['' => $this->t('- None -')] + StudiesItem::allowedAcademicDegreeValues(),
      '#default_value' => $items[$delta]->academic_degree ?? NULL,
    ];

    $element['#theme_wrappers'] = ['container', 'form_element'];
    $element['#attributes']['class'][] = 'container-inline';
    $element['#attributes']['class'][] = 'digitalia-field-studies-elements';
    $element['#attached']['library'][] = 'digitalia_field_studies/digitalia_field_studies';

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
      if ($value['specialization'] === '') {
        $values[$delta]['specialization'] = NULL;
      }
      if ($value['academic_degree'] === '') {
        $values[$delta]['academic_degree'] = NULL;
      }
    }
    return $values;
  }

}

<?php

declare(strict_types=1);

namespace Drupal\digitalia_field_work_institution\Plugin\Field\FieldType;

use Drupal\Component\Utility\Random;
use Drupal\Core\Field\FieldDefinitionInterface;
use Drupal\Core\Field\FieldItemBase;
use Drupal\Core\Field\FieldStorageDefinitionInterface;
use Drupal\Core\TypedData\DataDefinition;

/**
 * Defines the 'digitalia_field_work_institution' field type.
 *
 * @FieldType(
 *   id = "digitalia_field_work_institution",
 *   label = @Translation("Work in institution"),
 *   description = @Translation("Some description."),
 *   default_widget = "digitalia_field_work_institution",
 *   default_formatter = "digitalia_field_work_institution_default",
 * )
 */
final class WorkInInstitutionItem extends FieldItemBase {

  /**
   * {@inheritdoc}
   */
  public function isEmpty(): bool {
    return $this->institution === NULL && $this->timespan === NULL && $this->position === NULL;
  }

  /**
   * {@inheritdoc}
   */
  public static function propertyDefinitions(FieldStorageDefinitionInterface $field_definition): array {

    $properties['institution'] = DataDefinition::create('string')
      ->setLabel(t('Institution'));
    $properties['timespan'] = DataDefinition::create('string')
      ->setLabel(t('Timespan'));
    $properties['position'] = DataDefinition::create('string')
      ->setLabel(t('Position'));

    return $properties;
  }

  /**
   * {@inheritdoc}
   */
  public function getConstraints(): array {
    $constraints = parent::getConstraints();

    $options['position']['AllowedValues'] = array_keys(WorkInInstitutionItem::allowedPositionValues());

    $constraint_manager = \Drupal::typedDataManager()->getValidationConstraintManager();
    $constraints[] = $constraint_manager->create('ComplexData', $options);
    // @todo Add more constraints here.
    return $constraints;
  }

  /**
   * {@inheritdoc}
   */
  public static function schema(FieldStorageDefinitionInterface $field_definition): array {

    $columns = [
      'institution' => [
        'type' => 'varchar',
        'length' => 255,
      ],
      'timespan' => [
        'type' => 'varchar',
        'length' => 255,
      ],
      'position' => [
        'type' => 'varchar',
        'length' => 255,
      ],
    ];

    $schema = [
      'columns' => $columns,
      // @DCG Add indexes here if necessary.
    ];

    return $schema;
  }

  /**
   * {@inheritdoc}
   */
  public static function generateSampleValue(FieldDefinitionInterface $field_definition): array {

    $random = new Random();

    $values['institution'] = $random->word(mt_rand(1, 255));

    $values['timespan'] = $random->word(mt_rand(1, 255));

    $values['position'] = array_rand(self::allowedPositionValues());

    return $values;
  }

  /**
   * Returns allowed values for 'position' sub-field.
   */
  public static function allowedPositionValues(): array {
    // @todo Update allowed values.
    return [
      'alpha' => t('Alpha'),
      'beta' => t('Beta'),
      'gamma' => t('Gamma'),
    ];
  }

}

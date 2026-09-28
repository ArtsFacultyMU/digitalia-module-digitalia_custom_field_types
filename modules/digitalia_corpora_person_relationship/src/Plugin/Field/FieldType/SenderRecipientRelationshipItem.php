<?php

declare(strict_types=1);

namespace Drupal\digitalia_corpora_person_relationship\Plugin\Field\FieldType;

use Drupal\Component\Utility\Random;
use Drupal\Core\Field\FieldDefinitionInterface;
use Drupal\Core\Field\FieldItemBase;
use Drupal\Core\Field\FieldStorageDefinitionInterface;
use Drupal\Core\TypedData\DataDefinition;

/**
 * Defines the 'digitalia_corpora_person_relationship' field type.
 *
 * @FieldType(
 *   id = "digitalia_corpora_person_relationship",
 *   label = @Translation("Sender recipient relationship"),
 *   description = @Translation("Some description."),
 *   default_widget = "digitalia_corpora_person_relationship",
 *   default_formatter = "digitalia_corpora_person_relationship_default",
 * )
 */
final class SenderRecipientRelationshipItem extends FieldItemBase {

  /**
   * {@inheritdoc}
   */
  public function isEmpty(): bool {
    return $this->relationship_type === NULL && $this->relationship === NULL && $this->relationship_validity === NULL;
  }

  /**
   * {@inheritdoc}
   */
  public static function propertyDefinitions(FieldStorageDefinitionInterface $field_definition): array {

    $properties['relationship_type'] = DataDefinition::create('string')
      ->setLabel(t('Relationship type'));
    $properties['relationship'] = DataDefinition::create('string')
      ->setLabel(t('Relationship'));
    $properties['relationship_validity'] = DataDefinition::create('string')
      ->setLabel(t('Relationship validity'));

    return $properties;
  }

  /**
   * {@inheritdoc}
   */
  public function getConstraints(): array {
    $constraints = parent::getConstraints();

    $options['relationship_type']['AllowedValues'] = array_keys(SenderRecipientRelationshipItem::allowedRelationshipTypeValues());

    $options['relationship']['AllowedValues'] = array_keys(SenderRecipientRelationshipItem::allowedRelationshipValues());

    $options['relationship_validity']['AllowedValues'] = array_keys(SenderRecipientRelationshipItem::allowedRelationshipValidityValues());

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
      'relationship_type' => [
        'type' => 'varchar',
        'length' => 255,
      ],
      'relationship' => [
        'type' => 'varchar',
        'length' => 255,
      ],
      'relationship_validity' => [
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

    $values['relationship_type'] = array_rand(self::allowedRelationshipTypeValues());

    $values['relationship'] = array_rand(self::allowedRelationshipValues());

    $values['relationship_validity'] = array_rand(self::allowedRelationshipValidityValues());

    return $values;
  }

  /**
   * Returns allowed values for 'relationship_type' sub-field.
   */
  public static function allowedRelationshipTypeValues(): array {
    // @todo Update allowed values.
    return [
      'alpha' => t('Alpha'),
      'beta' => t('Beta'),
      'gamma' => t('Gamma'),
    ];
  }

  /**
   * Returns allowed values for 'relationship' sub-field.
   */
  public static function allowedRelationshipValues(): array {
    // @todo Update allowed values.
    return [
      'alpha' => t('Alpha'),
      'beta' => t('Beta'),
      'gamma' => t('Gamma'),
    ];
  }

  /**
   * Returns allowed values for 'relationship_validity' sub-field.
   */
  public static function allowedRelationshipValidityValues(): array {
    // @todo Update allowed values.
    return [
      'alpha' => t('Alpha'),
      'beta' => t('Beta'),
      'gamma' => t('Gamma'),
    ];
  }

}

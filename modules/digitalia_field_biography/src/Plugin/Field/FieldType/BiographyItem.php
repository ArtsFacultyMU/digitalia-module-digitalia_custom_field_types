<?php

declare(strict_types=1);

namespace Drupal\digitalia_field_biography\Plugin\Field\FieldType;

use Drupal\Component\Utility\Random;
use Drupal\Core\Field\FieldDefinitionInterface;
use Drupal\Core\Field\FieldItemBase;
use Drupal\Core\Field\FieldStorageDefinitionInterface;
use Drupal\Core\TypedData\DataDefinition;

/**
 * Defines the 'digitalia_field_biography' field type.
 *
 * @FieldType(
 *   id = "digitalia_field_biography",
 *   label = @Translation("Biography"),
 *   description = @Translation("Some description."),
 *   default_widget = "digitalia_field_biography",
 *   default_formatter = "digitalia_field_biography_default",
 * )
 */
final class BiographyItem extends FieldItemBase {

  /**
   * {@inheritdoc}
   */
  public function isEmpty(): bool {
    return $this->type === NULL && $this->text === NULL && $this->language === NULL;
  }

  /**
   * {@inheritdoc}
   */
  public static function propertyDefinitions(FieldStorageDefinitionInterface $field_definition): array {

    $properties['type'] = DataDefinition::create('string')
      ->setLabel(t('Type'));
    $properties['text'] = DataDefinition::create('string')
      ->setLabel(t('Text'));
    $properties['language'] = DataDefinition::create('string')
      ->setLabel(t('Language'));

    return $properties;
  }

  /**
   * {@inheritdoc}
   */
  public function getConstraints(): array {
    $constraints = parent::getConstraints();

    $options['type']['AllowedValues'] = array_keys(BiographyItem::allowedTypeValues());

    $options['language']['AllowedValues'] = array_keys(BiographyItem::allowedLanguageValues());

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
      'type' => [
        'type' => 'varchar',
        'length' => 255,
      ],
      'text' => [
        'type' => 'text',
        'size' => 'big',
      ],
      'language' => [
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

    $values['type'] = array_rand(self::allowedTypeValues());

    $values['text'] = $random->paragraphs(5);

    $values['language'] = array_rand(self::allowedLanguageValues());

    return $values;
  }

  /**
   * Returns allowed values for 'type' sub-field.
   */
  public static function allowedTypeValues(): array {
    // @todo Update allowed values.
    return [
      'education' => t('education'),
      'career' => t('career'),
      'professional activities' => t('professional activities'),
      '(political) persecution' => t('(political) persecution'),
      'exile' => t('exile'),
    ];
  }

  /**
   * Returns allowed values for 'language' sub-field.
   */
  public static function allowedLanguageValues(): array {
    // @todo Update allowed values.
    return [
      'sk' => t('Slovak'),
      'cz' => t('Czech'),
    ];
  }

}

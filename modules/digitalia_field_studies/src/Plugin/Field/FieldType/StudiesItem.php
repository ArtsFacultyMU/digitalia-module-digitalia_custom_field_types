<?php

declare(strict_types=1);

namespace Drupal\digitalia_field_studies\Plugin\Field\FieldType;

use Drupal\Component\Utility\Random;
use Drupal\Core\Field\FieldDefinitionInterface;
use Drupal\Core\Field\FieldItemBase;
use Drupal\Core\Field\FieldStorageDefinitionInterface;
use Drupal\Core\TypedData\DataDefinition;

/**
 * Defines the 'digitalia_field_studies' field type.
 *
 * @FieldType(
 *   id = "digitalia_field_studies",
 *   label = @Translation("Studies"),
 *   description = @Translation("Some description."),
 *   default_widget = "digitalia_field_studies",
 *   default_formatter = "digitalia_field_studies_default",
 * )
 */
final class StudiesItem extends FieldItemBase {

  /**
   * {@inheritdoc}
   */
  public function isEmpty(): bool {
    return $this->institution === NULL && $this->timespan === NULL && $this->specialization === NULL && $this->academic_degree === NULL;
  }

  /**
   * {@inheritdoc}
   */
  public static function propertyDefinitions(FieldStorageDefinitionInterface $field_definition): array {

    $properties['institution'] = DataDefinition::create('string')
      ->setLabel(t('Institution'));
    $properties['timespan'] = DataDefinition::create('string')
      ->setLabel(t('Timespan'));
    $properties['specialization'] = DataDefinition::create('string')
      ->setLabel(t('Specialization'));
    $properties['academic_degree'] = DataDefinition::create('string')
      ->setLabel(t('Academic degree'));

    return $properties;
  }

  /**
   * {@inheritdoc}
   */
  public function getConstraints(): array {
    $constraints = parent::getConstraints();

    $options['academic_degree']['AllowedValues'] = array_keys(StudiesItem::allowedAcademicDegreeValues());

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
      'specialization' => [
        'type' => 'varchar',
        'length' => 255,
      ],
      'academic_degree' => [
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

    $values['specialization'] = $random->word(mt_rand(1, 255));

    $values['academic_degree'] = array_rand(self::allowedAcademicDegreeValues());

    return $values;
  }

  /**
   * Returns allowed values for 'academic_degree' sub-field.
   */
  public static function allowedAcademicDegreeValues(): array {
    // @todo Update allowed values.
    return [
      'Bachelor' => t('Bachelor'),
      'CSc.' => t('CSc.'),
      'Honorary Doctor' => t('Honorary Doctor'),
      'doc.' => t('doc.'),
      'Docteur ès lettres (PhDr.)' => t('Docteur ès lettres (PhDr.)'),
      'Doctor' => t('Doctor'),
      'Doctor of Laws' => t('Doctor of Laws'),
      'Dr.' => t('Dr.'),
      'DrSc.' => t('DrSc.'),
      'Ing.' => t('Ing.'),
      'JUDr.' => t('JUDr.'),
      'Licentiate' => t('Licentiate'),
      'MA' => t('MA'),
      'Magister Aggregatus' => t('Magister Aggregatus'),
      'Magister' => t('Magister'),
      'Magister in Artibus' => t('Magister in Artibus'),
      'Mgr.' => t('Mgr.'),
      'Extraordinary Professor' => t('Extraordinary Professor'),
      'Master' => t('Master'),
      'MUDr.' => t('MUDr.'),
      'novice' => t('novice'),
      'Ph.D.' => t('Ph.D.'),
      'PhDr.' => t('PhDr.'),
      'Phil. Dr.' => t('Phil. Dr.'),
      'Prof.' => t('Prof.'),
      'RNDr.' => t('RNDr.'),
      'RSDr.' => t('RSDr.'),
      'RTDr.' => t('RTDr.'),
      'private associate professor' => t('private associate professor'),
      'Th.D.' => t('Th.D.'),
      'ThDr.' => t('ThDr.'),
      'Theol. Dr.' => t('Theol. Dr.'),
      'research fellow' => t('research fellow')
    ];
  }

}

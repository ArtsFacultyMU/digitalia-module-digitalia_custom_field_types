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
      'adjunct-assistant' => t('adjunct-assistant'),
      'administrative worker' => t('administrative worker'),
      'administrator' => t('administrator'),
      'advocate' => t('advocate'),
      'trainee advocate' => t('trainee advocate'),
      'analyst' => t('analyst'),
      'archbishop' => t('archbishop'),
      'archivist' => t('archivist'),
      'assistant' => t('assistant'),
      'assistant director' => t('assistant director'),
      'assistant' => t('assistant'),
      'aspirant (doctoral candidate)' => t('aspirant (doctoral candidate)'),
      'excavator operator' => t('excavator operator'),
      'bank clerk' => t('bank clerk'),
      'bibliographer' => t('bibliographer'),
      'bishop' => t('bishop'),
      'master of ceremonies' => t('master of ceremonies'),
      'ecclesiastical censor' => t('ecclesiastical censor'),
      'pump operator' => t('pump operator'),
      'member' => t('member'),
      'city councillor' => t('city councillor'),
      'member of the presidium' => t('member of the presidium'),
      'member of the editorial staff' => t('member of the editorial staff'),
      'member of the editorial board' => t('member of the editorial board'),
      'member of the order' => t('member of the order'),
      'member of the inner council' => t('member of the inner council'),
      'member of the management' => t('member of the management'),
      'committee member' => t('committee member'),
      'database administrator' => t('database administrator'),
      'dean' => t('dean'),
      'worker' => t('worker'),
      'demonstrator' => t('demonstrator'),
      'diplomat' => t('diplomat'),
      'diplomatic representative' => t('diplomatic representative'),
      'private tutor' => t('private tutor'),
      'cathedral dean' => t('cathedral dean'),
      'dramaturge' => t('dramaturge'),
      'clergyman' => t('clergyman'),
      'pastor' => t('pastor'),
      'court councillor' => t('court councillor'),
      'professor emeritus' => t('professor emeritus'),
      'emeritus' => t('emeritus'),
      'Protestant pastor' => t('Protestant pastor'),
      'exhorter' => t('exhorter'),
      'external aspirant (doctoral candidate)' => t('external aspirant (doctoral candidate)'),
      'external lecturer' => t('external lecturer'),
      'external head' => t('external head'),
      'external worker' => t('external worker'),
      'printing-house overseer' => t('printing-house overseer'),
      'parish priest' => t('parish priest'),
      'priest of the student parish' => t('priest of the student parish'),
      'parish priest' => t('parish priest'),
      'prefect general' => t('prefect general'),
      'director general' => t('director general'),
      'vicar general' => t('vicar general'),
      'governor' => t('governor'),
      'firefighter' => t('firefighter'),
      'chief preacher' => t('chief preacher'),
      'chief designer' => t('chief designer'),
      'visiting associate professor' => t('visiting associate professor'),
      'visiting professor' => t('visiting professor'),
      'visiting lecturer' => t('visiting lecturer'),
      'music critic' => t('music critic'),
      'inspector' => t('inspector'),
      'lecturer of Slavonic studies' => t('lecturer of Slavonic studies'),
      'full-time aspirant (doctoral candidate)' => t('full-time aspirant (doctoral candidate)'),
      'engineer' => t('engineer'),
      'stage technician' => t('stage technician'),
      'chancellor' => t('chancellor'),
      'canon' => t('canon'),
      'chapter dean' => t('chapter dean'),
      'chaplain' => t('chaplain'),
      'catechist' => t('catechist'),
      'preacher' => t('preacher'),
      'clinical psychologist' => t('clinical psychologist'),
      'priest' => t('priest'),
      'librarian' => t('librarian'),
      'collector' => t('collector'),
      'articled clerk' => t('articled clerk'),
      'consultor' => t('consultor'),
      'curate' => t('curate'),
      'workplace coordinator' => t('workplace coordinator'),
      'proofreader' => t('proofreader'),
      'boiler operator' => t('boiler operator'),
      'regional secretary' => t('regional secretary'),
      'royal protomedicus' => t('royal protomedicus'),
      'royal secretary' => t('royal secretary'),
      'cultural attaché' => t('cultural attaché'),
      'culture editor' => t('culture editor'),
      'Latin Patriarch of Alexandria' => t('Latin Patriarch of Alexandria'),
      'physician' => t('physician'),
      'lector' => t('lector'),
      'literary critic' => t('literary critic'),
      'owner' => t('owner'),
      'mathematician' => t('mathematician'),
      'town treasurer' => t('town treasurer'),
      'town physician' => t('town physician'),
      'prime minister' => t('prime minister'),
      'minister' => t('minister'),
      'vice-chairman' => t('vice-chairman'),
      'deputy judge' => t('deputy judge'),
      'monk' => t('monk'),
      'fitter' => t('fitter'),
      'Moravian provincial inspector' => t('Moravian provincial inspector'),
      'deputy director' => t('deputy director'),
      'night watchman' => t('night watchman'),
      'notary' => t('notary'),
      'novice master' => t('novice master'),
      'merchant' => t('merchant'),
      'district physician' => t('district physician'),
      'assistant professor' => t('assistant professor'),
      'specialist documentalist' => t('specialist documentalist'),
      'specialist physician' => t('specialist physician'),
      'specialist' => t('specialist'),
      'departmental councillor' => t('departmental councillor'),
      'altarist' => t('altarist'),
      'abbot' => t('abbot'),
      'organiser' => t('organiser'),
      'personal physician' => t('personal physician'),
      'papal inquisitor' => t('papal inquisitor'),
      'parliamentary rapporteur' => t('parliamentary rapporteur'),
      'educator' => t('educator'),
      'scribe' => t('scribe'),
      'company sociologist' => t('company sociologist'),
      'deputy chairman' => t('deputy chairman'),
      'helper' => t('helper'),
      'auxiliary worker' => t('auxiliary worker'),
      'auxiliary teacher' => t('auxiliary teacher'),
      'member of parliament' => t('member of parliament'),
      'general practitioner' => t('general practitioner'),
      'intern' => t('intern'),
      'trainee lawyer' => t('trainee lawyer'),
      'lawyer' => t('lawyer'),
      'preceptor' => t('preceptor'),
      'prefect' => t('prefect'),
      'prefect of studies' => t('prefect of studies'),
      'president' => t('president'),
      'chief physician' => t('chief physician'),
      'provost' => t('provost'),
      'shop assistant' => t('shop assistant'),
      'vice-dean' => t('vice-dean'),
      'professor' => t('professor'),
      'professor of sociology' => t('professor of sociology'),
      'programmer' => t('programmer'),
      'pro-rector' => t('pro-rector'),
      'pro-rector of the seminary' => t('pro-rector of the seminary'),
      'protonotary' => t('protonotary'),
      'provincial' => t('provincial'),
      'industrial psychologist' => t('industrial psychologist'),
      'first prelate' => t('first prelate'),
      'head' => t('head'),
      'chairman' => t('chairman'),
      'translator' => t('translator'),
      'prior' => t('prior'),
      'lay assessor' => t('lay assessor'),
      'psychologist' => t('psychologist'),
      'psychotherapist' => t('psychotherapist'),
      'publicist' => t('publicist'),
      'press editor' => t('press editor'),
      'administrative officer' => t('administrative officer'),
      'regent' => t('regent'),
      'rector' => t('rector'),
      'rector of the college' => t('rector of the college'),
      'rector of the church' => t('rector of the church'),
      'seminary rector' => t('seminary rector'),
      'seminary rector' => t('seminary rector'),
      'research professor' => t('research professor'),
      'resident coordinator' => t('resident coordinator'),
      'director (performing arts and media)' => t('director (performing arts and media)'),
      "professor at a religious order's school" => t("professor at a religious order's school"),
      'director (management)' => t('director (management)'),
      'director of a main school' => t('director of a main school'),
      'driver' => t('driver'),
      'senior documentalist' => t('senior documentalist'),
      'section director' => t('section director'),
      'secretary' => t('secretary'),
      'junior hospital doctor' => t('junior hospital doctor'),
      'seminary professor' => t('seminary professor'),
      'senator' => t('senator'),
      'senior research fellow' => t('senior research fellow'),
      'storekeeper' => t('storekeeper'),
      'sociologist' => t('sociologist'),
      'judge' => t('judge'),
      'private associate professor' => t('private associate professor'),
      'private scholar' => t('private scholar'),
      'turner-grinder' => t('turner-grinder'),
      'spiritual director' => t('spiritual director'),
      'collaborator' => t('collaborator'),
      'manager' => t('manager'),
      'state secretary' => t('state secretary'),
      'trainee' => t('trainee'),
      'scholarship holder' => t('scholarship holder'),
      'machine fitter' => t('machine fitter'),
      'secondary school teacher' => t('secondary school teacher'),
      'study prefect' => t('study prefect'),
      'superintendent' => t('superintendent'),
      'supply teacher' => t('supply teacher'),
      'editor-in-chief' => t('editor-in-chief'),
      'secretary' => t('secretary'),
      'technical director' => t('technical director'),
      'technician' => t('technician'),
      'technologist' => t('technologist'),
      'theological adviser' => t('theological adviser'),
      'printer' => t('printer'),
      'press attaché' => t('press attaché'),
      'weaver' => t('weaver'),
      'stoker' => t('stoker'),
      'teacher' => t('teacher'),
      'art critic' => t('art critic'),
      'artistic adviser' => t('artistic adviser'),
      'university chancellor' => t('university chancellor'),
      'official' => t('official'),
      'intelligence service officer' => t('intelligence service officer'),
      'central secretary' => t('central secretary'),
      'research aspirant (doctoral candidate)' => t('research aspirant (doctoral candidate)'),
      'researcher' => t('researcher'),
      'scientific secretary' => t('scientific secretary'),
      'head' => t('head'),
      'head of department' => t('head of department'),
      'head of the culture section' => t('head of the culture section'),
      'head of division' => t('head of division'),
      'head of propaganda and agitation, Central Committee of the Communist Party of Czechoslovakia' => t('head of propaganda and agitation, Central Committee of the Communist Party of Czechoslovakia'),
      'team leader' => t('team leader'),
      'leading scientific researcher' => t('leading scientific researcher'),
      'leading research worker' => t('leading research worker'),
      'vice-director' => t('vice-director'),
      'vice-president' => t('vice-president'),
      'seminary vice-rector' => t('seminary vice-rector'),
      'vice-superior' => t('vice-superior'),
      'vicar' => t('vicar'),
      'visiting fellow' => t('visiting fellow'),
      'visiting scholar' => t('visiting scholar'),
      'government official' => t('government official'),
      'military physician' => t('military physician'),
      'military attaché to the minister' => t('military attaché to the minister'),
      'porter' => t('porter'),
      'senior councillor' => t('senior councillor'),
      'book manufacturer' => t('book manufacturer'),
      'tutor' => t('tutor'),
      'envoy' => t('envoy'),
      'art critic' => t('art critic'),
      'locksmith' => t('locksmith'),
      'deputy' => t('deputy'),
      'deputy to the director' => t('deputy to the director'),
      'government representative' => t('government representative'),
      'provincial secretary' => t('provincial secretary'),
      'confessor' => t('confessor'),
    ];
  }
}

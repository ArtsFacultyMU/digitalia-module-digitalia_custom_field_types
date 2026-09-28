# Digitalia Custom Field Types Module

This module contains custom field types generated using `drush generate field`. Each type is made up of a number of subfields.These subfields are used across Digitalia MUNI ARTS platforms.

Each subfield is stored in a submodule and can be enabled individually.

Componants that are shared amongst subfields are contained in this parent module. Add the parent to dependencies if used in the submodule.


## Creating new field

First, create the submodule with `drush generate module`. In the interactive prompt, set the package to `digitalia_custom_field_types`. The script does not always place the new module in the correct directory (digitalia_custom_field_types/modules), if neccessary, move it there.

Then, navigate into the submodule root directory, and run `drush generate field` from there. When prompted for the module machine name, simply confirm the default value, which should match the machine name of the submodule you just created.


## Editor

Adds a simple editor to a text subfield.

Attach the library to the Widget
```
$element['#attached']['library'][] = 'digitalia_custom_field_types/editor';
```
and add the class 'quill-editor-inicialized' to the text fields you wish to use the editor on
```
      '#attributes' => [
        'class' => ['digitalia-editor', 'quill-editor-initialized'],
      ],
```

## Display details

CSS for a custom Display field formatter that uses a details element with an info icon. 

## Allowed language values

Returns allowed values for 'language' sub-field. ISO639-2.

In field type definition file add
```
use Drupal\digitalia_custom_field_types\Plugin\Field\FieldType\AllowedLanguageValuesTrait;
```

Inside class extending FieldItemBase add
```
use AllowedLanguageValuesTrait;
```

# Translations

Import individually as
```
drush locale:import cs modules/custom/digitalia-module-custom_field_types/translations/digitalia_custom_field_types-1.0.cs.po

drush locale:import cs modules/custom/digitalia-module-custom_field_types/modules/digitalia_pictura_relation/translations/digitalia_pictura_relation-1.0.cs.po
```
or 
```
drush locale:update
```

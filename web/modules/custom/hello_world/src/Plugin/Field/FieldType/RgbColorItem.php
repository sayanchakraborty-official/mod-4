<?php

namespace Drupal\hello_world\Plugin\Field\FieldType;

use Drupal\Core\Field\Attribute\FieldType;
use Drupal\Core\Field\FieldItemBase;
use Drupal\Core\Field\FieldStorageDefinitionInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\Core\TypedData\DataDefinition;

/**
 * Defines the 'rgb_color' field type.
 */
#[FieldType(
    id: 'rgb_color',
    label: new TranslatableMarkup('RGB color'),
    description: new TranslatableMarkup('Stores an RGB color as a hexadecimal value.'),
    default_widget: 'rgb_hex_widget',
    default_formatter: 'rgb_code_formatter',
)]
class RgbColorItem extends FieldItemBase {

    /**
     * Defines the high-level properties of the field data.
     * 
     * This informs Drupal's Typed Data API what kind of data is contained 
     * within the field properties (e.g., strings, integers, objects).
     */
    public static function propertyDefinitions(FieldStorageDefinitionInterface $field_definition) {
        $properties = [];

        // Define 'value' as a string property representing the color hex code.
        $properties['value'] = DataDefinition::create('string')
            ->setLabel(new TranslatableMarkup('Color'));

        return $properties;
    }

    /**
     * Defines the database schema for the field storage.
     * 
     * This tells Drupal how to create the table structure in the SQL database
     * for this specific field type.
     */
    public static function schema(FieldStorageDefinitionInterface $field_definition) {
        return [
            // 'columns' defines the individual database columns for the field.
            'columns' => [
                'value' => [
                    'type' => 'varchar',
                    'length' => 7, // Fits a standard hex code (e.g., #FFFFFF)
                    'not_null' => FALSE,
                ],
            ],
        ];
    }

    /**
     * Determines if the field is considered empty.
     * 
     * This is critical for Drupal to know whether to ignore validation, 
     * skip saving a delta row, or treat the user's submission as null.
     */
    public function isEmpty() {
        // Fetch the value using the internal magical getter.
        $value = $this->get('value')->getValue();

        // Return true if the value is null or contains an empty string.
        return $value === NULL || $value === '';
    }
}

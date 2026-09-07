<?php

namespace Drupal\hello_world\Plugin\Field\FieldFormatter;

use Drupal\Core\Field\Attribute\FieldFormatter;
use Drupal\Core\Field\FormatterBase;
use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;

/**
 * Plugin implementation of the 'rgb_code_formatter' formatter.
 * 
 * This formatter displays the raw text value of the RGB color
 * as safe, unformatted plain text.
 */
#[FieldFormatter(
    id: 'rgb_code_formatter',
    label: new TranslatableMarkup('RGB Color Code'),
    field_types: ['rgb_color'],
)]
class RgbCodeFormatter extends FormatterBase {

    /**
     * {@inheritdoc}
     */
    public function viewElements(FieldItemListInterface $items, $langcode) {
        $element = [];

        // Loop through each field value to build the render array.
        foreach ($items as $delta => $item) {
            // Render the color string safely using #plain_text to prevent XSS.
            $element[$delta] = [
                '#plain_text' => $item->value
            ];
        }

        return $element;
    }
}

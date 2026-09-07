<?php

namespace Drupal\hello_world\Plugin\Field\FieldFormatter;

use Drupal\Core\Field\Attribute\FieldFormatter;
use Drupal\Core\Field\FormatterBase;
use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;

/**
 * Plugin implementation of the 'rgb_background_formatter' formatter.
 * 
 * This formatter renders a simple color block with the hex or RGB string
 * used as the inline CSS background color.
 */
#[FieldFormatter(
    id: 'rgb_background_formatter',
    label: new TranslatableMarkup('RGB Background Color'),
    field_types: ['rgb_color'],
)]
class RgbBackgroundFormatter extends FormatterBase {

    /**
     * {@inheritdoc}
     */
    public function viewElements(FieldItemListInterface $items, $langcode) {
        $element = [];

        // Loop through each field item to build the render array.
        foreach ($items as $delta => $item) {
            // Extract the raw color string value (e.g., '#ffffff' or 'rgb(255,255,255)').
            $color = $item->value;

            // Define the visual color block markup for this delta.
            $element[$delta] = [
                '#type' => 'html_tag',
                '#tag' => 'div',
                '#value' => $color,
                '#attributes' => [
                    'style' => 'background-color: ' . $color . ';',
                ],
            ];
        }

        return $element;
    }
}

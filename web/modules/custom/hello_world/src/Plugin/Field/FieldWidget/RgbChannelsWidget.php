<?php

namespace Drupal\hello_world\Plugin\Field\FieldWidget;

use Drupal\Core\Field\Attribute\FieldWidget;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Field\WidgetBase;
use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;

/**
 * Plugin implementation of the 'rgb_channels_widget' widget.
 * 
 * Provides an RGB channel input form by exposing individual numeric inputs 
 * for Red, Green, and Blue channels.
 */
#[FieldWidget(
    id: 'rgb_channels_widget',
    label: new TranslatableMarkup('RGB Channel'),
    field_types: ['rgb_color'],
)]
class RgbChannelsWidget extends WidgetBase {

    /**
     * {@inheritdoc}
     */
    public function formElement(
        FieldItemListInterface $items,
        $delta,
        array $element,
        array &$form,
        FormStateInterface $form_state
    ) {
        $r = $g = $b = '';
        
        // If a value already exists, extract the raw HEX channels into decimal integers.
        if (!empty($items[$delta]->value)) {
            $hex = ltrim($items[$delta]->value, '#');
            $r = hexdec(substr($hex, 0, 2));
            $g = hexdec(substr($hex, 2, 2));
            $b = hexdec(substr($hex, 4, 2));
        }

        // Define the numeric input field for the Red channel.
        $element['r'] = [
            '#type' => 'number',
            '#title' => $this->t('Red'),
            '#default_value' => $r,
            '#min' => 0,
            '#max' => 255,
        ];

        // Define the numeric input field for the Green channel.
        $element['g'] = [
            '#type' => 'number',
            '#title' => $this->t('Green'),
            '#default_value' => $g,
            '#min' => 0,
            '#max' => 255,
        ];

        // Define the numeric input field for the Blue channel.
        $element['b'] = [
            '#type' => 'number',
            '#title' => $this->t('Blue'),
            '#default_value' => $b,
            '#min' => 0,
            '#max' => 255,
        ];

        return $element;
    }

    /**
     * {@inheritdoc}
     */
    public function massageFormValues(array $values, array $form, FormStateInterface $form_state) {
        foreach ($values as &$value) {
            // Recombine the separate R, G, and B numeric elements into a single HEX color string.
            $value['value'] = sprintf(
                '#%02X%02X%02X',
                $value['r'],
                $value['g'],
                $value['b']
            );

            // Clean up the temporary array keys so they don't try to save to the schema.
            unset($value['r'], $value['g'], $value['b']);
        }

        return $values;
    }
}

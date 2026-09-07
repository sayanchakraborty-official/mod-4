<?php

namespace Drupal\hello_world\Plugin\Field\FieldWidget;

use Drupal\Core\Field\Attribute\FieldWidget;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Field\WidgetBase;
use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;

/**
 * Plugin implementation of the 'rgb_color_picker' widget.
 * 
 * Provides an HTML5 native color picker element for choosing 
 * and saving hexadecimal RGB color values.
 */
#[FieldWidget(
    id: 'rgb_color_picker',
    label: new TranslatableMarkup('RGB Color Picker'),
    field_types: ['rgb_color'],
)]
class RgbColorPickerWidget extends WidgetBase {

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
        // Define a native color input element, defaulting to black if no value is set.
        $element['value'] = [
            '#type' => 'color',
            '#title' => $this->t('Color Picker'),
            '#default_value' => $items[$delta]->value ?? '#000000',
        ];

        return $element;
    }
}

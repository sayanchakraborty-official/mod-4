<?php

namespace Drupal\hello_world\Plugin\Field\FieldWidget;

use Drupal\Core\Field\Attribute\FieldWidget;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Field\WidgetBase;
use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Override;

/**
 * Plugin implementation of the 'rgb_hex_widget' widget.
 * 
 * Provides a simple textfield element for users to manually enter 
 * hexadecimal RGB color strings.
 */
#[FieldWidget(
    id: 'rgb_hex_widget',
    label: new TranslatableMarkup("RGB HEX"),
    field_types: ['rgb_color'],
)]
class RgbHexWidget extends WidgetBase {

    /**
     * {@inheritdoc}
     */
    #[Override]
    public function formElement(
        FieldItemListInterface $items,
        $delta,
        array $element,
        array &$form,
        FormStateInterface $form_state
    ) {
        // Define a textfield element configured for brief HEX color strings.
        $element['value'] = [
            '#type' => 'textfield',
            '#title' => $this->t('HEX Color'),
            '#default_value' => $items[$delta]->value ?? '',
            '#placeholder' => '#FF5733',
            '#maxlength' => 7,
        ];

        return $element;
    }
}

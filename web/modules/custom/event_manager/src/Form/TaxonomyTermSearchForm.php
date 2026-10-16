<?php

declare(strict_types=1);

namespace Drupal\event_manager\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;

/**
 * Provides a Event Manager form.
 *
 * Takes the Term name as Input and shows the term info
 * and list of Nodes uses this term.
 */
final class TaxonomyTermSearchForm extends FormBase {

  /**
   * Inject the entity type manager.
   */
  public function __construct(protected EntityTypeManagerInterface $entityTypeManager) {
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'event_manager_taxonomy_term_search_form';
  }

  /**
   * {@inheritdoc}
   *
   * Take the taxonomy term name as input
   * rebuilds the form with the node and term info.
   */
  public function buildForm(array $form, FormStateInterface $form_state): array {

    // Add the taxonomy term search field.
    $form['term_name'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Taxonomy term name'),
      '#required' => TRUE,
    ];

    $form['actions'] = [
      '#type' => 'actions',
      'submit' => [
        '#type' => 'submit',
        '#value' => $this->t('Search'),
      ],
    ];

    // Get the previous search results.
    $term_id = $form_state->get('term_id');
    $node_ids = $form_state->get('node_ids');

    if ($term_id !== NULL) {

      // Load the selected taxonomy term.
      $term = $this->entityTypeManager
        ->getStorage('taxonomy_term')
        ->load($term_id);

      if ($term) {

        // Display taxonomy term information.
        $form['result'] = [
          '#type' => 'container',
          '#attribute' => [
            '#class' => ['taxonomy-search-results'],
          ],
        ];

        $form['result']['term_id'] = [
          '#marup' => '<p><strong>' . $this->t('Term ID :') . '</strong>' . $term->id() . '</p>',
        ];

        $form['result']['term_uuid'] = [
          '#markup' => '<p><strong>' . $this->t('Term UUID :') . '</strong>' . $term->uuid() . '</p>',
        ];

        $form['result']['node_titles'] = [
          '#markup' => '<p><strong>' . $this->t('Nodes using this term id :') . '</strong>' . $term->id() . '</p>',
        ];

        // Check if any nodes use this taxonomy term.
        if (empty($node_ids)) {
          $form['results']['no_nodes'] = [
            '#markup' => '<p>' .
              $this->t('No nodes use this taxonomy term.') .
              '</p>',
          ];
        } else {

          // Load nodes associated with the term.
          $nodes = $this->entityTypeManager
            ->getStorage('node')
            ->loadMultiple($node_ids);

          $items = [];

          // Build the result for each node.
          foreach ($nodes as $node) {
            $items[] = [
              '#type' => 'container',
              'title' => [
                '#markup' => '<p><strong>' .
                  $this->t('Node Title:') .
                  '</strong> ' .
                  $node->label() .
                  '</p>',
              ],
              'url' => [
                '#type' => 'inline_template',
                '#template' => '<p><strong>{{ prefix }}</strong> {{ link }}</p>',
                '#context' => [
                  'prefix' => $this->t('Node URL:'),
                  'link' => [
                    '#type' => 'link',
                    '#title' => $node->toUrl()->toString(),
                    '#url' => $node->toUrl(),
                  ],
                ],
              ],
            ];
          }

          // Display the matching nodes as a list.
          $form['result']['nodes'] = [
            '#theme' => 'item_list',
            '#items' => $items,
          ];
        }
      }
    }

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void {

    // Get and clean the submitted term name.
    $term_name = $form_state->getValue('term_name');
    $term_name = trim($term_name);

    // Find taxonomy terms with the submitted name.
    $terms = $this->entityTypeManager
      ->getStorage('taxonomy_term')
      ->loadByProperties([
        'name' => $term_name,
      ]);

    $term = NULL;

    // Find the exact matching taxonomy term.
    foreach ($terms as $candidate) {
      if ($candidate->label() === $term_name) {
        $term = $candidate;
        break;
      }
    }

    // Show an error if the term was not found.
    if ($term === NULL) {
      $this->messenger()->addError('Taxonomy term not found.');
      return;
    }

    // Find nodes that use this taxonomy term.
    $nids = $this->entityTypeManager
      ->getStorage('node')
      ->getQuery()
      ->condition('field_event_type.target_id', $term->id())
      ->accessCheck(TRUE)
      ->execute();

    // Store the results and rebuild the form.
    $form_state->set('term_id', $term->id());
    $form_state->set('node_ids', $nids);
    $form_state->setRebuild();
  }

}

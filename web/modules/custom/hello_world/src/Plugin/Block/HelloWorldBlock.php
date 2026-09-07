<?php

namespace Drupal\hello_world\Plugin\Block;

use Drupal\Core\Block\Attribute\Block;
use Drupal\Core\Block\BlockBase;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Override;

/**
 * Provides a 'Custom Welcome Block' that greets the user by their highest role.
 * 
 * Uses PHP 8 Attributes for block definition and implements 
 * ContainerFactoryPluginInterface to securely inject the current user service.
 */
#[Block(
    id: 'custom_welcome_block',
    admin_label: new TranslatableMarkup('Custom Welcome Block'),
)]
class HelloWorldBlock extends BlockBase implements ContainerFactoryPluginInterface {

    /**
     * The current logged-in user account.
     *
     * @var \Drupal\Core\Session\AccountInterface
     */
    protected AccountInterface $currentUser;

    /**
     * Constructs a HelloWorldBlock object.
     *
     * @param array $configuration
     *   A configuration array containing information about the plugin instance.
     * @param string $plugin_id
     *   The plugin ID for the plugin instance.
     * @param mixed $plugin_definition
     *   The plugin implementation definition.
     * @param \Drupal\Core\Session\AccountInterface $currentUser
     *   The current user proxy service.
     */
    public function __construct(
        array $configuration,
        $plugin_id,
        $plugin_definition,
        AccountInterface $currentUser
    ) {
        // Pass base configuration parameters to the parent BlockBase class.
        parent::__construct(
            $configuration,
            $plugin_id,
            $plugin_definition
        );

        // Store the injected current user service.
        $this->currentUser = $currentUser;
    }

    /**
     * {@inheritdoc}
     * 
     * Uses Dependency Injection to instantiate this plugin with the container.
     */
    #[Override]
    public static function create(
        ContainerInterface $container,
        array $configuration,
        $plugin_id,
        $plugin_definition
    ) {
        return new static(
            $configuration,
            $plugin_id,
            $plugin_definition,
            // Grab the 'current_user' service from the Drupal service container.
            $container->get('current_user')
        );
    }

    /**
     * {@inheritdoc}
     * 
     * Builds and returns the renderable array for the custom welcome block.
     */
    #[Override]
    public function build() {
        // Filter out base roles to pinpoint custom/specialized user roles.
        $roles = array_diff(
            $this->currentUser->getRoles(),
            ['authenticated', 'anonymous']
        );

        // Retrieve the first custom role from the filtered array.
        $role = reset($roles);

        // Fallback to a generic term if the user only has base roles.
        if (!$role) {
            $role = 'User';
        }

        // Return the render array with translatable markup and cache tags.
        return [
            // Display the dynamic greeting safely using placeholders.
            '#markup' => $this->t('Welcome @role', [
                '@role' => $role,
            ]),
            // Ensure the cache varies dynamically whenever the user's roles change.
            '#cache' => [
                'contexts' => ['user.roles'],
            ],
        ];
    }
}

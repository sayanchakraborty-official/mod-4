<?php
namespace Drupal\hello_world\Plugin\Block;

use Drupal\Core\Block\Attribute\Block;
use Drupal\Core\Block\BlockBase;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Override;

#[Block(
    id: 'custom_welcome_block',
    admin_label: new TranslatableMarkup('Custom Welcome Block'),
)]
class HelloWorldBlock extends BlockBase implements ContainerFactoryPluginInterface {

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
     *   The current user.
     */
    public function __construct(
        array $configuration,
        $plugin_id,
        $plugin_definition,
        AccountInterface $currentUser
    ) {
        parent::__construct(
            $configuration,
            $plugin_id,
            $plugin_definition
        );

        $this->currentUser = $currentUser;
    }

    /**
     * {@inheritdoc}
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
            $container->get('current_user')
        );
    }

    /**
     * {@inheritdoc}
     */
    #[Override]
    public function build() {
        $roles = array_diff(
            $this->currentUser->getRoles(),
            ['authenticated', 'anonymous']
        );

        $role = reset($roles);

        if (!$role) {
            $role = 'User';
        }

        return [
            '#markup' => $this->t('Welcome @role', [
                '@role' => $role,
            ]),
            '#cache' => [
                'contexts' => ['user.roles'],
            ],
        ];
    }
}

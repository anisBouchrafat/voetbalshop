<?php

namespace Drupal\voetbalshop_extras\Plugin\Block;

use Drupal\commerce_cart\CartProviderInterface;
use Drupal\Core\Block\Attribute\Block;
use Drupal\Core\Block\BlockBase;
use Drupal\Core\Cache\Cache;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Toont hoeveel er nog nodig is voor gratis verzending.
 */
#[Block(
  id: 'voetbalshop_free_shipping',
  admin_label: new TranslatableMarkup('Gratis verzending'),
)]
class FreeShippingBlock extends BlockBase implements ContainerFactoryPluginInterface {

  public function __construct(
    array $configuration,
    $plugin_id,
    $plugin_definition,
    protected CartProviderInterface $cartProvider,
    protected ConfigFactoryInterface $configFactory,
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
  }

  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition): static {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('commerce_cart.cart_provider'),
      $container->get('config.factory'),
    );
  }

  public function build(): array {
    $threshold = (float) $this->configFactory
      ->get('voetbalshop_extras.settings')
      ->get('free_shipping_threshold');

    $total = 0.0;
    $tags = [];
    foreach ($this->cartProvider->getCarts() as $cart) {
      $price = $cart->getTotalPrice();
      if ($price) {
        $total += (float) $price->getNumber();
      }
      $tags = Cache::mergeTags($tags, $cart->getCacheTags());
    }

    if ($total >= $threshold) {
      $message = $this->t('Je bestelling komt in aanmerking voor gratis verzending!');
    }
    else {
      $message = $this->t('Nog @bedrag € bestellen voor gratis verzending.', [
        '@bedrag' => number_format($threshold - $total, 2, ',', '.'),
      ]);
    }

    return [
      '#markup' => '<p class="free-shipping">' . $message . '</p>',
      '#cache' => [
        'contexts' => ['cart'],
        'tags' => Cache::mergeTags($tags, ['config:voetbalshop_extras.settings']),
      ],
    ];
  }

}

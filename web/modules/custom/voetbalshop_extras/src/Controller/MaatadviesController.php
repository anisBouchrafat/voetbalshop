<?php

namespace Drupal\voetbalshop_extras\Controller;

use Drupal\Core\Controller\ControllerBase;

/**
 * Toont een maattabel voor voetbalshirts.
 */
class MaatadviesController extends ControllerBase {

  public function page(): array {
    $header = ['Maat', 'Borstomtrek (cm)', 'Lengte (cm)'];
    $rows = [
      ['XS', '86 - 91', '160 - 168'],
      ['S', '91 - 97', '168 - 175'],
      ['M', '97 - 104', '175 - 182'],
      ['L', '104 - 112', '182 - 189'],
      ['XL', '112 - 120', '189 - 196'],
    ];

    return [
      'intro' => [
        '#markup' => '<p>' . $this->t('Kies je maat aan de hand van je borstomtrek en lengte. Twijfel je tussen twee maten, neem dan de grootste.') . '</p>',
      ],
      'table' => [
        '#type' => 'table',
        '#header' => $header,
        '#rows' => $rows,
      ],
    ];
  }

}

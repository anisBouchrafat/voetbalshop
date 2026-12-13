<?php

namespace Drupal\voetbalshop_extras\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Instellingen voor de Voetbalshop Extras module.
 */
class SettingsForm extends ConfigFormBase {

  protected function getEditableConfigNames(): array {
    return ['voetbalshop_extras.settings'];
  }

  public function getFormId(): string {
    return 'voetbalshop_extras_settings';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $config = $this->config('voetbalshop_extras.settings');

    $form['free_shipping_threshold'] = [
      '#type' => 'number',
      '#title' => $this->t('Drempel voor gratis verzending (EUR)'),
      '#default_value' => $config->get('free_shipping_threshold'),
      '#min' => 0,
      '#step' => 0.01,
      '#required' => TRUE,
    ];

    return parent::buildForm($form, $form_state);
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $this->config('voetbalshop_extras.settings')
      ->set('free_shipping_threshold', (float) $form_state->getValue('free_shipping_threshold'))
      ->save();
    parent::submitForm($form, $form_state);
  }

}

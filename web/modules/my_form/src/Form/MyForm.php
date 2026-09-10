<?php

namespace Drupal\my_form\Form;

/**
 * @file
 * Contains \Drupal\my_form\Form\MyForm.
 */

// Import necessary Drupal core dependencies.
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Component\Utility\EmailValidatorInterface;

/**
 * Provides a basic sample form with customized email and phone validation.
 */
class MyForm extends FormBase {

  /**
   * Validation rule for Indian mobile numbers.
   */
  private const PHONE_PATTERN = '/^(\+91[\-\s]?)??(91)?\d{9}$/';

  /**
   * The allowed top-level domain extension.
   */
  private const ALLOWED_EXTENSION = 'com';

  /**
   * Restricted consumer email providers.
   */
  private const BLOCKED_PUBLIC_DOMAINS = [
    'gmail.com',
    'yahoo.com',
    'outlook.com',
    'hotmail.com',
    'aol.com',
    'icloud.com',
  ];

  /**
   * The email validator service interface.
   *
   * @var \Drupal\Component\Utility\EmailValidatorInterface
   */
  protected EmailValidatorInterface $emailValidator;

  /**
   * Constructs a new MyForm object.
   *
   * With autowire: true enabled in services.yml, Drupal automatically passes
   * the 'email.validator' service here based on the typehint interface.
   *
   * @param \Drupal\Component\Utility\EmailValidatorInterface $email_validator
   *   The email validator service interface.
   */
  public function __construct(EmailValidatorInterface $email_validator) {
    $this->emailValidator = $email_validator;
  }

  /**
   * Returns a unique string identifying the form.
   *
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'myform_basic_form';
  }

  /**
   * Form constructor. Defines the structure and fields of the form.
   *
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state): array {

    // Text field for full name.
    $form['name'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Enter Full name'),
      '#size' => 50,
      '#required' => TRUE,
    ];

    // Email field with browser-level verification capability.
    $form['email'] = [
      '#type' => 'email',
      '#title' => $this->t('Enter your email'),
      '#size' => 100,
      '#required' => TRUE,
    ];

    // Radio buttons selecting gender categories.
    $form['gender'] = [
      '#type' => 'radios',
      '#title' => $this->t('Select your gender'),
      '#options' => [
        'Male' => $this->t('Male'),
        'Female' => $this->t('Female'),
        'Others' => $this->t('Others'),
      ],
    ];

    // Telephone input tracking Indian mobile number patterns .
    $form['phone_number'] = [
      '#type' => 'tel',
      '#title' => $this->t('Phone Number'),
      '#pattern' => '^(\+91[\-\s]?)??(91)?\d{9}$',
      '#required' => TRUE,
    ];

    // Form submission action button wrapper.
    $form['actions']['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Submit'),
    ];

    return $form;
  }

  /**
   * Form validation handler. Evaluates input validity before submission.
   *
   * {@inheritdoc}
   */
  public function validateForm(array &$form, FormStateInterface $form_state): void {

    // 1. PHONE NUMBER VALIDATION.
    $phone = trim($form_state->getValue('phone_number'));

    if (empty($phone)) {
      $form_state->setErrorByName(
        'phone_number',
        $this->t('Phone Number cannot be empty.')
      );
      return;
    }

    // Evaluate Indian mobile requirements using class regex pattern constant.
    if (!preg_match(self::PHONE_PATTERN, $phone)) {
      $form_state->setErrorByName(
        'phone_number',
        $this->t('Please enter a valid 10-digit Indian mobile number.')
      );
      return;
    }

    // 2. EMAIL VALIDATION.
    $email = trim($form_state->getValue('email'));

    if (empty($email)) {
      $form_state->setErrorByName(
        'email',
        $this->t('Email cannot be empty.')
      );
      return;
    }

    // Evaluate structural syntax utilizing the autowired
    // email validator service.
    if (!$this->emailValidator->isValid($email)) {
      $form_state->setErrorByName(
        'email',
        $this->t('Email ID is not in a valid format.')
      );
      return;
    }

    // Extract domain string segment out of the raw email input.
    $parts = explode('@', $email);
    $domain = strtolower(end($parts));

    // Extract top-level domain extension.
    $domain_parts = explode('.', $domain);
    $extension = strtolower(end($domain_parts));

    // Throw validation error if the extension does not match the extension constant.
    if ($extension !== self::ALLOWED_EXTENSION) {
      $form_state->setErrorByName(
        'email',
        $this->t('Only email addresses ending with .com are allowed.')
      );
      return;
    }

    // Restrict public domain usage using class array constant.
    if (in_array($domain, self::BLOCKED_PUBLIC_DOMAINS, TRUE)) {
      $form_state->setErrorByName(
        'email',
        $this->t(
          'Public email domains like Gmail, Yahoo, or Outlook are not permitted. Please use your corporate email.'
        )
      );
      return;
    }
  }

  /**
   * Form submission handler. Executes actions once inputs pass validation.
   *
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void {

    // Retrieve sanitised value dataset array map.
    $data = $form_state->getValues();

    // Print a temporary success banner notification containing
    // placeholder metadata variables.
    $this->messenger()->addMessage(
      $this->t(
        'Form is working, your data are: Name: @name, Email: @email, Contact: @phone',
        [
          '@name' => $data['name'],
          '@email' => $data['email'],
          '@phone' => $data['phone_number'],
        ]
      )
    );
  }

}

<?php

/**
 * @file
 * A basic form.
 */

namespace Drupal\my_form\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Component\Utility\EmailValidatorInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Override;

class MyForm extends FormBase {

    /**
     * The email validator service.
     *
     * @var \Drupal\Component\Utility\EmailValidatorInterface
     */
    protected EmailValidatorInterface $emailValidator;

    /**
     * Constructs the form.
     *
     * @param \Drupal\Component\Utility\EmailValidatorInterface $email_validator
     *   The email validator service.
     */
    public function __construct(
        EmailValidatorInterface $email_validator
    ) {
        $this->emailValidator = $email_validator;
    }

    /**
     * {@inheritdoc}
     */
    #[Override]
    public static function create(ContainerInterface $container): static {
        return new static(
            $container->get('email.validator')
        );
    }

    /**
     * {@inheritdoc}
     */
    #[Override]
    public function getFormId(): string {
        return 'myform_basic_form';
    }

    /**
     * {@inheritdoc}
     */
    #[Override]
    public function buildForm(
        array $form,
        FormStateInterface $form_state
    ): array {

        $form['name'] = [
            '#type' => 'textfield',
            '#title' => $this->t('Enter Full name'),
            '#size' => 50,
            '#required' => TRUE,
        ];

        $form['email'] = [
            '#type' => 'email',
            '#title' => $this->t('Enter your email'),
            '#size' => 100,
            '#required' => TRUE,
        ];

        $form['gender'] = [
            '#type' => 'radios',
            '#title' => $this->t('Select your gender'),
            '#options' => [
                'Male' => $this->t('Male'),
                'Female' => $this->t('Female'),
                'Others' => $this->t('Others'),
            ],
        ];

        $form['phone_number'] = [
            '#type' => 'tel',
            '#title' => $this->t('Phone Number'),
            '#pattern' => '^(\+91[\-\s]?)?[0]?(91)?[6789]\d{9}$',
            '#required' => TRUE,
        ];

        $form['actions']['submit'] = [
            '#type' => 'submit',
            '#value' => $this->t('Submit'),
        ];

        return $form;
    }

    /**
     * {@inheritdoc}
     */
    #[Override]
    public function validateForm(
        array &$form,
        FormStateInterface $form_state
    ): void {

        // 1. PHONE NUMBER VALIDATION.
        $phone = trim($form_state->getValue('phone_number'));

        if (empty($phone)) {
            $form_state->setErrorByName(
                'phone_number',
                $this->t('Phone Number cannot be empty.')
            );

            return;
        }

        $pattern = '/^(\+91[\-\s]?)?[0]?(91)?[6789]\d{9}$/';

        if (!preg_match($pattern, $phone)) {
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

        // Use the injected service instead of \Drupal::service().
        if (!$this->emailValidator->isValid($email)) {
            $form_state->setErrorByName(
                'email',
                $this->t('Email ID is not in a valid format.')
            );

            return;
        }

        // Get domain.
        $parts = explode('@', $email);
        $domain = strtolower(end($parts));

        // Only .com domains.
        $domain_parts = explode('.', $domain);
        $extension = strtolower(end($domain_parts));

        if ($extension !== 'com') {
            $form_state->setErrorByName(
                'email',
                $this->t('Only email addresses ending with .com are allowed.')
            );

            return;
        }

        // Public email providers are not allowed.
        $public_domains = [
            'gmail.com',
            'yahoo.com',
            'outlook.com',
            'hotmail.com',
            'aol.com',
            'icloud.com',
        ];

        if (in_array($domain, $public_domains, TRUE)) {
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
     * {@inheritdoc}
     */
    #[Override]
    public function submitForm(
        array &$form,
        FormStateInterface $form_state
    ): void {

        $data = $form_state->getValues();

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

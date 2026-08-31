<?php

/**
 * @file
 * Interface for Print Service
 */

namespace Drupal\hello_world\Service;

interface PrintServiceInterface{
    /**
     * Returns a personalized greeting message.
     *
     * @param string $name
     *   The name to include in the greeting.
     *
     * @return string
     *   The greeting string.
     */
    public function hello(string $name): string;
}

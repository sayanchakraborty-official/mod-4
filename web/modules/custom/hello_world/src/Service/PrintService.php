<?php

namespace Drupal\hello_world\Service;
/**
 * Provides greeting and string formatting functionalities.
 */
class PrintService implements PrintServiceInterface {

    /**
     * Generates a personalized greeting message.
     *
     * @param string $name
     *   The name of the individual.
     *
     * @return string
     *   The formatted greeting string.
     */
    public function hello(string $name): string {
        return "Hello, $name !!";
    }
}

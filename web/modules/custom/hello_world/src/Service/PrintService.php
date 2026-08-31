<?php
namespace Drupal\hello_world\Service;

class PrintService implements PrintServiceInterface{
    public function hello(string $name): string{
        return "Hello, $name !!";
    }
}
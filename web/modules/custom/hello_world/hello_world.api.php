<?php

/**
 * @file
 * This file show how to implement the hello_world_message_alter Hook.
 */

/**
 * Functions that allow other modules to interact with the Hello World module.
 */

/**
 * Hooks Implementation of alter message.
 *
 * @param string &$message
 *   The $message is passed by reference.
 */
function hook_hello_world_message_alter(string &$message) {
  // Example message.
  $message = "Your new message";
}

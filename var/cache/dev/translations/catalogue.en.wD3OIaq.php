<?php

use Symfony\Component\Translation\MessageCatalogue;

$catalogue = new MessageCatalogue('en', array (
  'auth' => 
  array (
    'token_required' => 'Token is required',
    'token_invalid' => 'Invalid or expired token',
    'token_forbidden' => 'You do not have permission to perform this action',
  ),
  'token' => 
  array (
    'token_created' => 'Token created successfully',
    'token_create_error' => 'Error creating token',
    'token_found' => 'Token retrieved successfully',
    'token_not_found' => 'Token not found',
    'token_user_error' => 'Error finding token',
    'token_updated' => 'Token updated successfully',
    'token_update_error' => 'Error updating token',
  ),
  'user' => 
  array (
    'created' => 'User created successfully',
    'create_error' => 'Error creating user',
    'already_exists' => 'User already exists',
    'password_too_short' => 'Password must be at least 8 characters',
    'password_weak' => 'Password must include uppercase letters and numbers',
    'device_required' => 'Device is required',
    'firstname_required' => 'First name is required',
    'lastname_required' => 'Last name is required',
    'telefono_required' => 'Phone number is required',
    'user_found' => 'User retrieved successfully',
    'user_not_found' => 'User not found',
    'find_user_error' => 'Error finding user',
    'usuario_invalid_email' => 'Invalid email address',
  ),
));


return $catalogue;

<?php

use Symfony\Component\Translation\MessageCatalogue;

$catalogue = new MessageCatalogue('es', array (
  'auth' => 
  array (
    'token_required' => 'El token es requerido',
    'token_invalid' => 'Token inválido o expirado',
    'token_forbidden' => 'No tienes permisos para realizar esta acción',
    'invalid_credentials' => 'Contraseña incorrecta',
    'auth_error' => 'Error en la autenticación',
  ),
  'token' => 
  array (
    'token_created' => 'Token creado correctamente',
    'token_create_error' => 'Error al crear token',
    'token_found' => 'Token obtenido correctamente',
    'token_not_found' => 'Token no encontrado',
    'token_user_error' => 'Error al buscar token',
    'token_updated' => 'Token actualizado correctamente',
    'token_update_error' => 'Error al actualizar token',
  ),
  'user' => 
  array (
    'created' => 'Usuario creado correctamente',
    'create_error' => 'Error al crear usuario',
    'already_exists' => 'El usuario ya existe',
    'password_too_short' => 'La contraseña debe tener mínimo 8 caracteres',
    'password_weak' => 'La contraseña debe incluir mayúsculas y números',
    'device_required' => 'El dispositivo es requerido',
    'firstname_required' => 'El nombre es requerido',
    'lastname_required' => 'El apellido es requerido',
    'telefono_required' => 'El teléfono es requerido',
    'user_found' => 'Usuario obtenido correctamente',
    'user_not_found' => 'Usuario no encontrado',
    'find_user_error' => 'Error al buscar usuario',
    'usuario_invalid_email' => 'El correo electrónico no es válido',
  ),
));

$catalogueEn = new MessageCatalogue('en', array (
  'auth' => 
  array (
    'token_required' => 'Token is required',
    'token_invalid' => 'Invalid or expired token',
    'token_forbidden' => 'You do not have permission to perform this action',
    'invalid_credentials' => 'Incorrect password',
    'auth_error' => 'Authentication error',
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
$catalogue->addFallbackCatalogue($catalogueEn);

return $catalogue;

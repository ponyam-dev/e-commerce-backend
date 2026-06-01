<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class RegisterRequest extends FormRequest
{
  /**
   * Authorize request
   */
  public function authorize(): bool
  {
    return true;
  }

  /**
   * Validation rules
   */
  public function rules(): array
  {
    return [
      'name' => ['required', 'string', 'max:255'],
      'email' => ['required', 'email', 'max:255', 'unique:users,email'],
      'password' => ['required', 'string', 'min:8', 'confirmed'],
    ];
  }

  /**
   * Custom messages
   */
  public function messages(): array
  {
    return [
      'name.required' => 'Name is required',
      'email.required' => 'Email is required',
      'email.email' => 'Invalid email format',
      'email.unique' => 'Email already exists',
      'password.required' => 'Password is required',
      'password.min' => 'Password must be at least 8 characters',
      'password.confirmed' => 'Password confirmation does not match',
    ];
  }

  /**
   * Custom API validation response
   */
  protected function failedValidation(Validator $validator)
  {
    throw new HttpResponseException(
      response()->json([
        'success' => false,
        'message' => 'Validation Error',
        'errors' => $validator->errors()
      ], 422)
    );
  }




}

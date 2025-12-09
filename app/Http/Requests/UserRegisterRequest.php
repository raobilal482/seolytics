<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule as ValidationRule;

class UserRegisterRequest extends FormRequest
{
  /**
   * Determine if the user is authorized to make this request.
   */
  public function authorize(): bool
  {
    return true;
  }

  /**
   * Get the validation rules that apply to the request.
   *
   * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
   */
  public function rules(): array
  {
    $rules = [
      'register_type' => 'required',
      'email' => [
        'required',
        ValidationRule::unique('users')->ignore($this->input('user_id'), 'id'),
    ],
      'first_name' => 'required|max:50',
      'last_name' => 'required|max:50',
      'identity_number' => 'required|max:15',
      'identity_file' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
      'phone_number' => 'required|max:50',
      'whatsaap' => 'required|max:50',
      'password' => 'required|confirmed|min:8',

    ];
    return $rules;
  }

  // public function messages()
  // {
  //   return [
  //     'identify_file1.max' => 'The file you are attempting to upload exceeds our size limitation of 12 Megabytes.',
  //     'identify_file2.max' => 'The file you are attempting to upload exceeds our size limitation of 12 Megabytes.',
  //     'identify_file3.max' => 'The file you are attempting to upload exceeds our size limitation of 12 Megabytes.',
  //   ];
  // }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TicketRequest extends FormRequest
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
    return [
      'ticket_image' => 'required|array|min:1',
      'ticket_image.*' => 'mimes:jpg,jpeg,png',
      'subject' => 'required',
      'ticket_type_id' => 'required',
      'description' => 'required',

    ];
  }
  public function messages()
  {
    return [
      'subject.required' => 'Please enter ticket subject',
      'ticket_type_id.required' => 'Please select ticket type',
      'description' => 'Please provide detail description about ticket'
    ];
  }
}

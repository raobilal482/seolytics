<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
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
      $rules = [];

      if ($this->has('links_file')) {
          $rules['links_file'] = 'required|array|min:1';
          $rules['links_file.*'] = 'mimes:pdf';
      }

      return $rules;
    }
    // public function messages()
    // {
    //     return [
    //         'links_file.required' => 'Please upload pdf file',
    //         'links_file.mimes' => 'Please upload pdf file',
    //     ];
    // }
}

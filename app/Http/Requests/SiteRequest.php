<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SiteRequest extends FormRequest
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
      // 'title' => 'required',
      // 'articles' => 'required',
      'domain_article_link' => 'required|url',
      'order_completion_days' => 'required|integer',
      'price_with_articles' => 'required|numeric',
      'price_without_articles' => 'required|numeric',
      'language_id' => 'required|exists:types,id',
      'category_id' => 'required|exists:types,id',
      'site_ownership_type_id' => 'required|exists:types,id',
      'site_type_id' => 'required|exists:types,id',
      'moz_da' => 'nullable|numeric|between:0,100',
      'semrush_as' => 'nullable|numeric|between:0,100',
      'semrush_trafic' => 'nullable|numeric',
      'ahref_dr' => 'nullable|numeric|between:0,100',
      'ahref_trafic' => 'nullable|numeric',
      'ahref_reffering_domain' => 'nullable|numeric',
      'ahref_linked_domains' => 'nullable|numeric',
      'ownership_code' => 'nullable|text',
    ];
  }
}

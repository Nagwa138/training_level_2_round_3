<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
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
            'title_ar' => ['required' , 'min:4' , 'max:20' ,
//                'unique:products,title_ar,' . $this->route()->parameter('product')
            ],
            'title_en' => 'required',
            'description_ar' => 'required',
            'description_en' => 'required',
            'price' => 'required',
            'discount' => ['required', 'numeric', 'min:5'],
            'quantity' => 'required',
            'status' => ['required', 'in:active,inactive'],
            'categories' => ['required', 'array' , 'min:2'],
            'categories.*' => ['numeric', 'exists:categories,id'],
            'image' => ['nullable', 'image', 'mimes:jpg,png', 'max:10000']
        ];
    }

    public function messages(): array
    {
        return [
//            'title_ar.min' => 'رجاءا اكتب العنوان علي الاقل مكون من 4 احرف'
        ];
    }
}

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
            //
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',          
            'company'=>'required|string|max:255',
            'detail' => 'nullable|string',
            'files' => 'nullable|array|max:3', // Giới hạn tối đa 3 file
            'files.*' => 'image|mimes:jpeg,png,jpg|max:1024', // Giới hạn dung lượng 1MB
          
        ];
    }
    public function messages()
    {
        return [
            'name.required' => 'Tên sản phẩm không được để trống!',
            'price.required' => 'Giá sản phẩm không được để trống!',
            'company.required' => 'Tên CT không được để trống!',
            'files.max' => 'Chỉ được tải lên tối đa 3 hình ảnh!',
            'files.*.image' => 'Tệp tải lên phải là hình ảnh!',
            'files.*.mimes' => 'Ảnh chỉ được định dạng jpeg, png, jpg!',
            'files.*.max' => 'Ảnh không được vượt quá 2MB!',
        ];
    }
}

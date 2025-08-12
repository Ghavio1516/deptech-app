<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array {
        return [
            'first_name' => 'required|string|max:100',
            'last_name'  => 'nullable|string|max:100',
            'phone'      => 'nullable|string|max:30',
            'nis'        => 'required|string|max:50|unique:students,nis',
            'address'    => 'nullable|string',
            'gender'     => 'required|in:L,P',
            'photo'      => 'nullable|image|max:2048',
        ];
    }
}
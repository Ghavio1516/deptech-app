<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStudentRequest extends FormRequest
{
    /**
     * 
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * 
     *
     * @return array
     */
    public function rules()
    {
        return [
            'first_name' => 'required|string|max:100',
            'last_name'  => 'nullable|string|max:100',
            'phone'      => 'nullable|string|max:30',
            'nis'        => 'required|string|max:50|unique:students,nis,' . $this->student->id, 
            'address'    => 'nullable|string',
            'gender'     => 'required|in:L,P',
            'photo'      => 'nullable|image|max:2048',
        ];
    }
}

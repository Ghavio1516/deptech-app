<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStudentRequest extends FormRequest
{
    /**
     * Tentukan apakah pengguna memiliki izin untuk membuat permintaan ini.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Tentukan aturan validasi untuk permintaan ini.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'first_name' => 'required|string|max:100',
            'last_name'  => 'nullable|string|max:100',
            'phone'      => 'nullable|string|max:30',
            'nis'        => 'required|string|max:50|unique:students,nis,' . $this->student->id, // pastikan 'nis' unik kecuali untuk siswa yang sedang diupdate
            'address'    => 'nullable|string',
            'gender'     => 'required|in:L,P',
            'photo'      => 'nullable|image|max:2048', // validasi foto (jika ada)
        ];
    }
}

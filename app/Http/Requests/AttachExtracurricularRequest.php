<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class AttachExtracurricularRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array {
        return [
            'extracurricular_id' => 'required|exists:extracurriculars,id',
            'start_year' => 'required|digits:4|integer|min:1970|max:'.(date('Y')+1),
        ];
    }
}
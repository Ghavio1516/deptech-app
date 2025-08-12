<?php
namespace App\Http\Controllers;
use App\Models\Student;
use App\Models\Extracurricular;
use App\Http\Requests\AttachExtracurricularRequest;

class StudentExtracurricularController extends Controller
{
    public function create(Student $student){
        $extras = Extracurricular::orderBy('name')->get();
        return view('students.extras', compact('student','extras'));
    }
    public function store(AttachExtracurricularRequest $request, Student $student){
        $student->extracurriculars()->syncWithoutDetaching([
            $request->extracurricular_id => ['start_year' => $request->start_year]
        ]);
        return back()->with('status','Ekstrakurikuler ditambahkan');
    }
    public function destroy(Student $student, Extracurricular $extracurricular){
        $student->extracurriculars()->detach($extracurricular->id);
        return back()->with('status','Ekstrakurikuler dihapus dari siswa');
    }
}
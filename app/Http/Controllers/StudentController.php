<?php
namespace App\Http\Controllers;
use App\Models\Student;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function index() {
        $students = Student::with('extracurriculars')->latest()->paginate(10);
        return view('students.index', compact('students'));
    }
    public function create() { return view('students.create'); }
    public function store(StoreStudentRequest $request) {
        $data = $request->validated();
        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('students','public');
        }
        Student::create($data);
        return redirect()->route('students.index')->with('status','Siswa ditambah');
    }
    public function edit(Student $student) { return view('students.edit', compact('student')); }
    public function update(UpdateStudentRequest $request, Student $student) {
        $data = $request->validated();
        if ($request->hasFile('photo')) {
            if ($student->photo_path) Storage::disk('public')->delete($student->photo_path);
            $data['photo_path'] = $request->file('photo')->store('students','public');
        }
        $student->update($data);
        return redirect()->route('students.index')->with('status','Siswa diupdate');
    }
    public function destroy(Student $student) {
        if ($student->photo_path) Storage::disk('public')->delete($student->photo_path);
        $student->delete();
        return back()->with('status','Siswa dihapus');
    }
    public function show(Student $student) {
        $student->load('extracurriculars');
        return view('students.show', compact('student'));
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::query();

        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('score', 'like', "%{$search}%");
        }

        $students = $query->paginate(8)->appends($request->query());

        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'score' => 'required|integer|min:0|max:100',
        ]);
        Student::create($data);
        return redirect()->route('students.index')->with('success', '学生添加成功！');
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'score' => 'required|integer|min:0|max:100',
        ]);
        $student->update($data);
        return redirect()->route('students.index')->with('success', '学生信息更新成功！');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', '学生已删除！');
    }
}

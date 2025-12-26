<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'email' => 'required|email|unique:students',
            'cne' => 'required|unique:students',
            'filiere' => 'required',
            'date_naissance' => 'required|date'
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')
                         ->with('success', 'Étudiant ajouté avec succès');
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'cne' => 'required|unique:students,cne,' . $student->id,
            'filiere' => 'required',
            'date_naissance' => 'required|date'
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')
                         ->with('success', 'Étudiant modifié avec succès');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')
                         ->with('success', 'Étudiant supprimé');
    }
}

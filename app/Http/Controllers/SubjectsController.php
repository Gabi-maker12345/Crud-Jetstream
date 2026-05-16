<?php

namespace App\Http\Controllers;
use App\Models\SubjectsModel;

use Illuminate\Http\Request;

class SubjectsController extends Controller
{
   public function index()
    {
        $subjects = \App\Models\SubjectsModel::all();
        return view('admin.subjects', compact('subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'SubjectName' => 'required|string|max:255',
        ]);

        SubjectsModel::create($request->all());

        return redirect()->route('subjects.index')->with('success', 'Matéria criada com sucesso.');
    }

    public function show($id)
    {
        $subject = SubjectsModel::findOrFail($id);
        return view('subjects.show', compact('subject'));
    }

    public function edit($id)
    {
        $subject = SubjectsModel::findOrFail($id);
        return view('subjects.edit', compact('subject'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'SubjectName' => 'required|string|max:255',
        ]);

        $subject = SubjectsModel::findOrFail($id);
        $subject->update($request->all());

        return redirect()->route('subjects.index')->with('success', 'Matéria atualizada com sucesso.');
    }

    public function destroy($id)
    {
        $subject = SubjectsModel::findOrFail($id);
        $subject->delete();

        return redirect()->route('subjects.index')->with('success', 'Matéria deletada com sucesso.');
    }
}

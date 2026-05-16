<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function index()
    {
        return view('user.index', [
            'users' => User::where('role', 'user')->get(),
            'admins' => User::where('role', 'admin')->get(),
            'adminLogado' => auth()->user()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'location' => 'required|string',
            'number' => 'required|string',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'location' => $request->location,
            'number' => $request->number,
            'is_admin' => $request->has('is_admin') ? 1 : 0,
            'role' => $request->has('is_admin') ? 'admin' : 'user',
        ]);

        return redirect()->back()->with('success', 'Usuário cadastrado com sucesso!');
    }

    public function destroy($id)
    {
        User::destroy($id);
        return redirect()->back()->with('success', 'Removido com sucesso!');
    }

    public function update(Request $request, $id)
    {
        $user = \App\Models\User::findOrFail($id);

        if ($id == auth()->id() && !$request->has('is_admin')) {
            return redirect()->back()->with('error', 'Você não pode remover seus próprios privilégios de administrador.');
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->location = $request->location;
        $user->number = $request->number;

        $user->is_admin = $request->has('is_admin') ? 1 : 0;

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return redirect()->back()->with('success', 'Usuário atualizado com sucesso!');
    }

    public function show() 
    {
        $trash = User::onlyTrashed()->get();
        return view('deleteds', compact('trash'));
    }

    public function restore($id)
    {
        User::withTrashed()->find($id)->restore();
        return redirect()->back()->with('success', 'Restaurado com sucesso!');
    }

    public function forceDelete($id)
    {
        User::withTrashed()->find($id)->forceDelete();
        return redirect()->back()->with('success', 'Excluído permanentemente!');
    }

    public function enroll(Request $request)
    {
        auth()->user()->subjects()->sync($request->subjects);
        
        return redirect()->back()->with('success', 'Inscrições atualizadas com sucesso!');
    }

}

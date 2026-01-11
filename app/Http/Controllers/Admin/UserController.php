<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Lista todos os usuários para o painel admin
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Recupera todos os usuários ordenados por nome
        $users = User::orderBy('name')->get();

        // Retorna a view única de gerenciamento de usuários
        return view('admin.users', compact('users'));
    }

    /**
     * Cria um novo usuário (admin ou vendedor)
     * Recebe os dados do formulário via POST
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        // Validação dos campos
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:admin,vendedor',
            'active'   => 'sometimes|boolean',
        ]);

        // Cria o usuário
        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            'active'   => $request->has('active') ? true : false,
        ]);

        return redirect()
            ->route('admin.users')
            ->with('success', 'Usuário criado com sucesso.');
    }

    /**
     * Atualiza um usuário existente
     *
     * @param Request $request
     * @param User $user
     * @return RedirectResponse
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        // Validação dos campos
        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:users,email,' . $user->getKey(),
            'role'   => 'required|in:admin,vendedor',
            'active' => 'sometimes|boolean',
        ]);

        // Atualiza os dados do usuário
        $user->update([
            'name'   => $request->name,
            'email'  => $request->email,
            'role'   => $request->role,
            'active' => $request->has('active') ? true : false,
        ]);

        return redirect()
            ->route('admin.users')
            ->with('success', 'Usuário atualizado com sucesso.');
    }

    /**
     * Exclui um usuário
     *
     * @param User $user
     * @return RedirectResponse
     */
    public function destroy(User $user): RedirectResponse
    {
        $currentUserId = Auth::id();
        $userId = $user->getKey(); // usa getKey() para evitar problemas de Intelephense

        // Evita que o admin logado se exclua
        if ($currentUserId === $userId) {
            return redirect()
                ->route('admin.users')
                ->with('error', 'Você não pode excluir o seu próprio usuário.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users')
            ->with('success', 'Usuário removido com sucesso.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Movement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

class LibraryController extends Controller
{
    private function dataView(?int $userId): array
    {
        if ($userId) {
            $userSelect = User::query()->find($userId);
        } else {
            $userSelect = null;
        }

        $lends = Movement::query()
            ->with('user')
            ->where('type', 'prestamo')
            ->latest('date')
            ->get();

        $returns = Movement::query()
            ->with('user')
            ->where('type', 'devolucion')
            ->latest('date')
            ->get();

        return ['userSelect' => $userSelect, 'lends' => $lends, 'returns' => $returns];
    }

    public function index(Request $request): View
    {
        $userId = $request->integer('user_id');
        $data = $this->dataView($userId);

        return view('library', $data);
    }

    public function process(Request $request): RedirectResponse
    {
        $request->merge([
            'name' => trim((string) $request->input('name')),
            'password' => trim((string) $request->input('password')),
            'book' => trim((string) $request->input('book')),
        ]);

        $data = $request->validate(
            [
                'name' => ['required', 'string'],
                'password' => ['required', 'string'],
                'book' => ['required', 'string'],
                'action' => ['required', 'in:prestamo,devolucion'],
            ],
            [
                'name.required' => 'El nombre es obligatorio',
                'password.required' => 'El PIN es obligatorio',
                'book.required' => 'El libro es obligatorio',
                'action.required' => 'Es obligatorio indicar una accion',
                'action.in' => 'La accion no es valida',
            ]
        );

        $user = User::query()->where('name', $data['name'])->first();

        if (!$user) {
            return back()
                ->withInput()
                ->withErrors(['name' => 'El usuario es incorrecto o no existe.']);
        }

        if ($user->password !== $data['password']) {
            return back()
                ->withInput()
                ->withErrors(['password' => 'El PIN es erroneo.']);
        }

        if ($data['action'] === 'devolucion' && $user->lends <= 0) {
            return back()
                ->withInput()
                ->withErrors(['action' => 'No se puede devolver un libro si el usuario no tiene libros prestados.']);
        }

        if ($data['action'] === 'prestamo') {
            $user->increment('lends');
            $message = 'Prestamo registrado.';
        } else {
            $user->decrement('lends');
            $message = 'Devolucion registrada.';
        }

        Movement::query()->create([
            'usuario_id' => $user->id,
            'type' => $data['action'],
            'book' => $data['book'],
            'date' => now(),
        ]);

        return redirect()
            ->route('library.index', ['user_id' => $user->id])
            ->with('success', $message);
    }
}

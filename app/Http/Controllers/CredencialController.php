<?php

namespace App\Http\Controllers;

use App\Models\Credencial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class CredencialController extends Controller
{
    public function create()
    {
        return view('requerimentos.pedidocredencial');
    }

    public function index()
    {
        $pedidos = auth()->user()->credenciais()->latest()->get();

        return view('requerimentos.index', compact('pedidos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'diretor' => 'required|string|max:255',
            'idade' => 'required|integer|min:16',
            'data_emissao' => 'required|date',
            'local_recolha' => 'required|string|max:255',
            'motivo' => 'required|string|max:255',
            'comprovativo_inscricao' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        // Contacto e habilitações pertencem ao perfil do estudante (tabela users)
        // e o PDF lê-os de $pedido->user; não fazem parte do pedido.

        // Upload do ficheiro
        $path = $request->file('comprovativo_inscricao')->store('credenciais/comprovativos', 'public');

        Credencial::create([
            'user_id' => auth()->id(),
            'diretor' => $request->diretor,
            'idade' => $request->idade,
            'data_emissao_bi' => $request->data_emissao,
            'local_recolha' => $request->local_recolha,
            'motivo' => $request->motivo,
            'comprovativo_inscricao_path' => $path,
        ]);

        return redirect()->route('dashboard')->with('status', 'Pedido enviado com sucesso!');
    }

    public function listEstudantes()
    {
        // Procura utilizadores que tenham pelo menos um pedido de credencial
        $estudantes = \App\Models\User::has('credenciais')
            ->withCount(['credenciais as pedidos_pendentes' => function ($query) {
                $query->where('status', 'pendente');
            }])
            ->with(['credenciais'])
            ->get()
            // Quem fez o pedido mais recente aparece primeiro (os pendentes ficam no topo).
            ->sortByDesc(fn ($estudante) => $estudante->credenciais->max('created_at'))
            ->values();

        return view('requerimentos.estudantes', compact('estudantes'));
    }

    public function updateStatus(Request $request, $id)
    {
        $pedido = Credencial::findOrFail($id);
        $pedido->update(['status' => $request->status]);

        return back()->with('status', 'Estado do pedido atualizado com sucesso!');
    }


    public function downloadPDF($id)
    {
        $pedido = Credencial::with('user')->findOrFail($id);

        // Configura o PDF com a view que criaremos abaixo
        $pdf = Pdf::loadView('pdf.credencial', compact('pedido'));

        // Faz o download direto ou abre no navegador (stream)
        return $pdf->stream('Credencial_' . $pedido->user->name . '.pdf');
    }
}

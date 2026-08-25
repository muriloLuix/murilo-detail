<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class ContatoController extends Controller
{
    public function index(): View
    {
        return view('contato');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nome' => ['required', 'string', 'max:120'],
            'telefone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email:rfc,dns', 'max:160'],
            'assunto' => ['nullable', 'string', 'max:120'],
            'mensagem' => ['required', 'string', 'max:2000'],
        ]);

        // Sempre registra para não depender de infra de e-mail.
        Log::info('Contato recebido (site)', $data + ['ip' => $request->ip()]);

        // Se houver e-mail configurado, tenta enviar (falhas não quebram o fluxo).
        try {
            $to = config('mail.from.address');
            if (is_string($to) && $to !== '') {
                // Campos nullable: quando não enviados, a chave nem existe em $data
                // (Request::validate() só inclui o que veio na requisição).
                $subject = ($data['assunto'] ?? null) ?: 'Novo contato pelo site';

                Mail::raw(
                    "Nome: {$data['nome']}\n".
                    'Telefone: '.(($data['telefone'] ?? null) ?: '-')."\n".
                    'Email: '.(($data['email'] ?? null) ?: '-')."\n\n".
                    "Mensagem:\n{$data['mensagem']}\n",
                    fn ($message) => $message->to($to)->subject($subject),
                );
            }
        } catch (Throwable $e) {
            Log::warning('Falha ao enviar e-mail de contato', [
                'error' => $e->getMessage(),
            ]);
        }

        return back()->with('contato_ok', true);
    }
}

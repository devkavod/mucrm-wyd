<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\web\user\handlers;

use MUCRM\engine\support\auth\auth;
use MUCRM\engine\support\{rate_limiter, request, responder};
use MUCRM\http\handler;
use MUCRM\modules\account\models\ticket;

class ticket_handler extends handler
{
    protected string $layout = "_layouts.app";

    public function index()
    {
        $tickets_open = auth()->tickets()
            ->where('status', 'open')
            ->order_by('updated_at', 'DESC')
            ->with_count('messages')
            ->get();

        $tickets_answered = auth()->tickets()
            ->where('status', 'answered')
            ->order_by('updated_at', 'DESC')
            ->with_count('messages')
            ->get();

        $tickets_closed = auth()->tickets()
            ->where('status', 'closed')
            ->order_by('updated_at', 'DESC')
            ->with_count('messages')
            ->get();

        return $this->view("user.ticket.index", compact('tickets_open', 'tickets_answered', 'tickets_closed'))->title('Criar Novo Chamado');
    }

    public function create()
    {
        return $this->view("user.ticket.create")->title('Criar Novo Chamado');
    }

    public function store(request $req, responder $res)
    {
        $rateLimiter = new rate_limiter();

        $key = 'ticket_attempts:' . $req->ip();

        if ($rateLimiter->too_many_attempts($key, 1)) {
            $segundos = $rateLimiter->available_in($key);

            $tempoMsg = $segundos >= 60 ? floor($segundos / 60) . " " . 'minutos' : $segundos . " " . 'segundos';

            return $res->error('Tente novamente em ' . $tempoMsg . '.')->back();
        }

        $req->check([
            'department' => 'required|string|in:financial,technical,bugs,complaints',
            'subject'    => 'required|string|max:150',
            'message'    => 'required|string|max:5000',
        ]);

        $file_name = null;
        if ($req->has_file('file')) {
            $file = $req->file('file');

            if (!$file->is_valid_size(2)) {
                return $res->error('Arquivo muito grande!')->back();
            }

            if (!$file->is_valid_mime()) {
                return $res->error('Arquivo inválido!')->back();
            }

            $newName = uniqid() . '.' . $file->get_client_original_extension();
            $file->store_as_webp('platform.tickets', $newName, 600, 600);
            $file_name = $newName;
        }

        $ticket = ticket::create([
            'memb___id'  => auth::user()->memb___id,
            'subject'    => $req->subject,
            'department' => $req->department,
            'status'     => 'open',
            'image'      => $file_name,
        ]);

        $ticket->messages()->create([
            'sender_id'   => auth::user()->memb___id,
            'sender_type' => 'player',
            'message'     => nl2br($req->message),
        ]);

        $rateLimiter->hit($key, 10);

        return $res->success('Ticket criado com sucesso!')->back('user.ticket.index');
    }

    public function show(request $req, responder $res, ticket $ticket)
    {
        if ($ticket->memb___id !== auth::user()->memb___id) {
            return $res->error('Ticket não encontrado!')->to('user.ticket.index');
        }

        $messages = $ticket->messages()->order_by('created_at', 'ASC')->get();

        return $this->view("user.ticket.show", compact('ticket', 'messages'))->title($ticket->subject);
    }

    public function reply(request $req, responder $res, ticket $ticket)
    {
        if ($ticket->memb___id !== auth::user()->memb___id) {
            return $res->error('Ticket não encontrado!')->to('user.tickets.index');
        }

        if ($ticket->status == 'closed') {
            return $res->error('Este ticket foi encerrado.')->back('user.tickets.show', ['ticket' => $ticket->id]);
        }

        $rateLimiter = new rate_limiter();

        $key = "reply_ticket_attempts:" . $ticket->id . ":" . $req->ip();

        if ($rateLimiter->too_many_attempts($key, 1)) {
            $segundos = $rateLimiter->available_in($key);
            $tempoMsg = $segundos >= 60 ? floor($segundos / 60) . " " . 'minutos' : $segundos . " " . 'segundos';

            return $res->error('Tente novamente em ' . $tempoMsg . '.')->back();
        }

        $req->check([
            'message' => 'required|string|max:5000',
        ], [
            'message.required' => 'Mensagem é obrigatória',
            'message.string'   => 'Mensagem deve ser texto',
            'message.max'      => 'Mensagem deve ter no máximo 5000 caracteres',
        ]);

        $ticket->messages()->create([
            'sender_id'   => auth::user()->memb___id,
            'sender_type' => 'player',
            'message'     => nl2br($req->message),
        ]);

        $rateLimiter->hit($key, 10);

        return $res->success('Ticket respondido com sucesso!')->back('user.tickets.show', ['ticket' => $ticket->id]);
    }
}

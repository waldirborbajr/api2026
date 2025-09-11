<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrdemDeServicoRetirada extends Mailable
{
    use Queueable, SerializesModels;

    private $os;
    private $nome;
    private $tecnico;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(String $os, String $nome, String $tecnico)
    {
        $this->os = $os;
        $this->nome = $nome;
        $this->tecnico = $tecnico;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('mail.RetiradaAssinatura')->subject("Posicionamento sobre a Ordem de Serviço " . $this->os)
            ->with([
                'nome' => $this->nome,
                'os' => $this->os,
                'tecnico' => $this->tecnico
            ]);
    }
}

<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotificarGerentes extends Mailable
{
    use Queueable, SerializesModels;

    private $os;
    private $loja;
    private $atendente;
    private $nomeCliente;
    private $historyWithSerial;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(array $os, string $loja, string $atendente, string $nomeCliente, array $historyWithSerial = [])
    {
        $this->os = $os;
        $this->loja = $loja;
        $this->atendente = $atendente;
        $this->nomeCliente = $nomeCliente;
        $this->historyWithSerial = $historyWithSerial;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {

        $subject = count($this->historyWithSerial) == 1 && count($this->os) == 1 ? "ALERTA DESATIVADO: Cliente com mais de uma ordem de serviço - " : "ALERTA: Cliente com mais de uma ordem de serviço - ";

        return $this->view('mail.notificar_gerentes')
            ->subject($subject . $this->nomeCliente)
            ->with([
                'os' => $this->os,
                'loja' => $this->loja,
                'atendente' => $this->atendente,
                'nomeCliente' => $this->nomeCliente,
                'historyWithSerial' => $this->historyWithSerial,
            ]);
    }
}

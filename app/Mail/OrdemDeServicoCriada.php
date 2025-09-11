<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrdemDeServicoCriada extends Mailable
{
    use Queueable, SerializesModels;

    private $os;
    private $nome;
    private $tecnico;
    private $qrCode;
    private $urlConsultaOs;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(String $os, String $nomeCliente, String $nomeAtendente, object $qrCode, String $urlConsultaOs)
    {
        $this->os = $os;
        $this->nomeCliente = $nomeCliente;
        $this->nomeAtendente = $nomeAtendente;
        $this->qrCode = $qrCode;
        $this->urlConsultaOs = $urlConsultaOs;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('mail.ordem_de_servico_criada')->subject("Ordem de Serviço " . $this->os .  "- Omni Informática")
            ->with([
                'nomeCliente' => $this->nomeCliente,
                'os' => $this->os,
                'nomeAtendente' => $this->nomeAtendente,
                'qrCode' => $this->qrCode,
                'urlConsultaOs' => $this->urlConsultaOs,
            ]);
    }
}

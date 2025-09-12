@extends('mail.base_mail')
@section('assunto')
    Retirada do produto
@endsection
@section('conteudo')
<p class="title" style="color:rgba(0,0,0,0.87);font-size:20px">
    Prezado(a) {{ $nome }},
</p>
<p>Foi um prazer atende-lo(a).</p>
<p>Sabemos como seu Apple é importante para você.</p>
<p>Nossa equipe se esforçou ao máximo para agilizar a conclusão do serviço e temos a satisfação de informar que seu dispositivo já se encontra disponível para a retirada.</p>
<p>Informamos também que a Apple poderá lhe encaminhar um e-mail para a avaliação dos trabalhos técnicos e de atendimento da OMNI Informática.</p>
<p>Esperamos que você tenha ficado muito satisfeito(a) com nossos serviços!</p>
<p>Pedimos a gentileza do preenchimento da pesquisa de satisfação de nossa empresa, pois sua avaliação é muito importante para nós.</p>
<p>Lembramos que a pesquisa é referente apenas à OMNI Informática.</p>
<p>Comentários e críticas sobre os produtos e procedimentos da Apple devem ser direcionados ao:  www.apple.com/feedback</p>
<p>Agradecemos por escolher a Omni Informática como a sua autorizada Apple.</p>
<p>Estamos à disposição para quaisquer dúvidas e esclarecimentos.</p>
@include('mail.assinatura', ['tecnico' => $tecnico ])
@endsection
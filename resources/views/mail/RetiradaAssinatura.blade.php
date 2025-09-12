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
<p>Nossa equipe se esforçou ao máximo para agilizar a conclusão do serviço.</p>
<p>Informamos também que a Apple poderá lhe encaminhar um e-mail para a avaliação dos trabalhos técnicos e de atendimento da OMNI Informática.</p>
<p>Esperamos que você tenha ficado muito satisfeito(a) com nossos serviços!</p>
<p>Pedimos a gentileza do preenchimento da pesquisa de satisfação de nossa empresa, pois sua avaliação é muito importante para nós.</p>
<p>Lembramos que a pesquisa é referente apenas à OMNI Informática.</p>
<p>Comentários e críticas sobre os produtos e procedimentos da Apple devem ser direcionados ao:  www.apple.com/feedback</p>
<p>Agradecemos por escolher a Omni Informática como a sua autorizada Apple.</p>
<p>Estamos à disposição para quaisquer dúvidas e esclarecimentos.</p>
<br>
<p>Atenciosamente,</p>
<p>{{ $tecnico }}</p> 
<p> OMNI INFORMÁTICA | Service Provider/ ATC / Reseller Apple</p>
<p style="font-size: 14px; margin: 0;">Av. Cândido de Abreu, 526   Loja 7    Curitiba/PR   CEP: 80.530-905  Tel.: +55 41 3888-7679 </p>
<p style="font-size: 14px; margin: 0;">Av. Ayrton Senna da Silva, 500 Loja 2 Londrina/PR  CEP: 86.050-460  Tel.: +55 43 3027-7679</p>
<p style="font-size: 14px; margin: 0;">Av. Amintas Barros, 3700 Loja 1B       Natal/RN       CEP: 59.075-810  Tel.: +55 84 3025-7679</p>
<p style="font-size: 14px; margin: 0;">Av. Conselheiro Rosa e Silva, 1206     Recife/PE      CEP: 52.050-345  Tel.: +55 81 3877-7679</p>
<p style="font-size: 14px; margin: 0;">Av Hermes Fontes, 1695 Lojas 4 e 5     Aracaju/SE      CEP: 49.050-000  Tel.: +55 79 3877-7679</p>
<p style="font-size: 14px; margin: 2;"><a href="www.omniinformatica.com.br">www.omniinformatica.com.br</a></p>
<p style="font-size: 14px; margin: 2;">Instagram: omni_informatica</p>
<p style="font-size: 14px; margin: 2;">Facebook : omniinformatica</p>
@endsection
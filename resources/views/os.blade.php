<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">


    <style>
        body {
            font-family: 'Roboto', sans-serif;
        }

        .wrapper {
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: center;
        }

        .ordem {
            width: 900px;
            box-shadow: 0 2px 6px #999
        }

        .cliente {
            margin: 8px;
        }

        .produto-os {
            margin: 8px;
        }

        .problema-relatado {
            margin: 8px;
        }

        .produtos-item {
            margin: 8px;
        }

        .observacoes {
            margin: 8px;
        }

        .termos {
            margin: 8px;
        }

        .assinatura {
            margin: 8px;
        }
    </style>

</head>


<body>
    <div class="wrapper">
        <div class="ordem">
            <div class="header">

                <table style="width: 100%">
                    <tr>
                        <th>
                            <img src="{{ public_path() . '/images/logo_premium.jpeg' }}" alt="Logo Omni">
                        </th>
                        <th align="left" class="institucional">
                            <p style="font-size: 16px;">OMNI INFORMÁTICA LTDA - CNPJ: 81.655.441/0001-23 <br>
                                Insc. Estadual: 101.972.58-51 <br>
                                Avenida Cândido de Abreu, 526 Loja 7 - Centro Cívico - <br> 80530-905 - Curitiba - PR
                                <br>
                                Fone: (41) 3888-7679 - Site: omniinformatica.com.br / <br> Email:
                                omni@omniinformatica.com.br<br>
                            </p>
                        </th>
                    </tr>
                </table>
            </div>
            <div class="cliente">
                <table style="width: 100%">
                    <tr>
                        <th colspan="1">
                            <div
                                style="padding-top: 10px;padding-bottom: 10px;background-color: #19177e; width: 100%;text-align: center">
                                <h1
                                    style="color: #f2eaea; font-size: 24px;font-weight: 200;margin: 0;line-height: 64px;font-family: arial;">
                                    <h3 style="color: #FFF; margin-top: 8px; margin-bottom: 8px;">ORDEM DE SERVIÇO N.
                                        {{ $OS->ID_OS }}</h3>
                                </h1>
                            </div>
                        </th>
                    </tr>
                    <tr>
                        <td>
                            <table class="table_form" style="width: 100%">
                                <tr class="no-space">
                                    <td colspan="2">
                                        <strong style="font-size: 16px;">Status:</strong>
                                        <span style="font-size: 16px;">{{ $OS->DESCRICAO }}</span>
                                    </td>
                                    <td>
                                        <strong style="font-size: 16px;">Data:</strong>
                                        <span style="font-size: 16px;">{{ $OS->DT_OS }} - {{ $OS->HR_OS }}</span>
                                    </td>
                                </tr>
                                <tr class="no-space">
                                    <td>
                                        <strong style="font-size: 16px;">Nome:</strong>
                                        <span style="font-size: 16px;">{{ $CLIENTE->NOME }}</span>
                                    </td>
                                    <td>
                                        <strong style="font-size: 16px;">Email:</strong>
                                        <span style="font-size: 16px;">{{ $CLIENTE->EMAIL_CONT }}</span>
                                    </td>
                                    <td>
                                        <strong style="font-size: 16px;">Cpf / Cnpj:</strong>
                                        <span
                                            style="font-size: 16px;">{{ isset($CLIENTE->DOCUMENTO->CPF) ? $CLIENTE->DOCUMENTO->CPF : $CLIENTE->DOCUMENTO->CNPJ }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <strong style="font-size: 16px;">Tel. Comercial:</strong>
                                        <span style="font-size: 16px;">{{ $CLIENTE->DDD_COMER }}
                                            {{ $CLIENTE->FONE_COMER }}</span>
                                    </td>
                                    <td>
                                        <strong style="font-size: 16px;">Tel. Residencial:</strong>
                                        <span style="font-size: 16px;">{{ $CLIENTE->DDD_RESID }}
                                            {{ $CLIENTE->FONE_RESID }}</span>
                                    </td>
                                    <td>
                                        <strong style="font-size: 16px;">Tel. Celular:</strong>
                                        <span style="font-size: 16px;">{{ $CLIENTE->DDD_CELUL }}
                                            {{ $CLIENTE->FONE_CELUL }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <strong style="font-size: 16px;">Rua:</strong>
                                        <span style="font-size: 16px;">{{ $CLIENTE->END_LOGRAD }},
                                            {{ $CLIENTE->END_NUMERO }}</span>
                                    </td>
                                    <td>
                                        <strong style="font-size: 16px;">Complemento: </strong>
                                        <span style="font-size: 16px;">{{ $CLIENTE->END_COMPLE }}</span>
                                    </td>
                                    <td>
                                        <strong style="font-size: 16px;">Bairro: </strong>
                                        <span style="font-size: 16px;">{{ $CLIENTE->END_BAIRRO }}</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </div>
            <hr>
            <div class="produto-os">
                <table border="0" width="100%">
                    <tr>
                        <th><span style="font-size: 16px;">Produto</span></th>
                        <th><span style="font-size: 16px;">Modelo</span></th>
                        <th><span style="font-size: 16px;">Serial</span></th>
                        <th><span style="font-size: 16px;">Acessórios</span></th>
                        <th><span style="font-size: 16px;">Prisma</span></th>
                    </tr>
                    <tr>
                        <td align="center"><span style="font-size: 16px;">{{ $OS->OBJETO }}</span></td>
                        <td align="center"><span style="font-size: 16px;">{{ $OS->IDENT1 }}</span></td>
                        <td align="center"><span style="font-size: 16px;">{{ $OS->IDENT2 }}</span></td>
                        <td align="center"><span style="font-size: 16px;">{{ $OS->IDENT3 }}</span></td>
                        <td align="center"><span style="font-size: 16px;">{{ $OS->IDENT4 }}</span></td>
                    </tr>
                </table>
            </div>
            <hr>
            <div class="problema-relatado">
                <table>
                    <tr>
                        <td colspan="6"><strong style="font-size: 16px;">Problema relatado: </strong><span
                                style="font-size: 16px;">{{ $OS->DEFEITO }}</span>
                    </tr>
                </table>
            </div>
            <hr>
            <div class="produtos-item">
                <p><strong style="font-size: 16px; margin: 0;">Peças, Servicos e Produtos</strong></p>
                <table border="0" width="100%" class="table_form">
                    <tr>
                        <td><span style="font-size: 14px;">CÓDIGO</span></td>
                        <td widtd=""><span style="font-size: 14px;">DESCRIÇÂO</span></td>
                        <td widtd="70" align="right"><span style="font-size: 14px;">VALOR UNITÁRIO</span></td>
                        <td widtd="70" align="right"><span style="font-size: 14px;">QTD</span></td>
                        <td widtd="70" align="right"><span style="font-size: 14px;">VALOR TOTAL</span></td>
                        <td widtd="90" align="right"><span style="font-size: 14px;">TÉCNICO</span></td>
                    </tr>
                    <tr>
                        <td colspan="100">
                            <hr>
                        </td>
                    </tr>
                    @foreach ($OS->ITEMS as $item)
                        <tr>
                            <td><span style="font-size: 14px;">{{ $item['ID_IDENTIFICADOR'] }}</span></td>
                            <td> <span style="font-size: 14px;">{{ $item['DESCRICAO'] }}</span></td>
                            <td align="right"><span style="font-size: 14px;">@money_format($item['VLR_UNIT'])</span></td>
                            <td align="right"><span style="font-size: 14px;">{{ intval($item['QTD_ITEM']) }}</span>
                            </td>
                            <td align="right"><span style="font-size: 14px;">@money_format($item['VLR_TOTAL'])</span></td>
                            <td align="right"><span style="font-size: 14px;">{{ $item['FUNCIONARIO']->NOME }}</span>
                            </td>
                        </tr>
                    @endforeach
                    <tr>
                        <hr>
                    </tr>
                    <tr>
                        <td colspan="6" style="text-align:right;"> <strong style="font-size: 16px;">Valor total:
                                @money_format($OS->VLR_TOTAL)</strong> </td>
                    </tr>
                </table>
            </div>
            <div class="observacoes">
                <table style="border-collapse: collapse; border: 1px solid black; width: 100%">
                    <tr>
                        <td style="padding-left: 4px;">
                            <strong style="font-size: 14px;">Observações: </strong>
                            <span id="os_observacoes" style="font-size: 10px;"">@bind_html($OS->OBSERVACAO)</span>
                        </td>
                    </tr>
                </table>
            </div>
            <div class="termos">
                <table width="100%">
                    <tr>
                        <td>
                            <small>
                                <strong style="font-size: 14px;">
                                    1 - Não nos responsabilizamos pelo estado e duração da bateria de equipamentos
                                    deixados. <br />
                                    2 - Caso seja aprovado o reparo, após 60 dias da data da finalização do mesmo, V.Sa.
                                    será advertido(a), e após 90 dias, o equipamento poderá ser vendido pelo valor do
                                    conserto e será perdido o direito a retirada.<br />
                                    3 - A garantia de um ano do equipamento está vinculada a integridade física do
                                    mesmo, não haverá garantia para: Marcas de violação, danos acidentais ou mau
                                    uso.<br />
                                    4 - Aparelhos/peças em sistema de trocas Apple, quando aprovados pelo cliente e no
                                    caso de aparelho, herdam a garantia anterior ou 90 dias a partir da data de
                                    ativação. Vêm sem acessórios e em embalagem de transporte. As peças tem garantia de
                                    90 dias. Apos troca as peças danificadas serão enviadas para Apple.<br />
                                    5 - Os equipamentos serão entregues somente com a apresentação deste recibo
                                    (original), e com a nota fiscal eletrônica de compra.<br />
                                    6 - Para orçamentos não aprovados, será cobrada uma hora técnica. (MacBooks R$
                                    150,00 / MacPro e iMacs R$ 190,00 / iDevices R$ 90,00)
                                    7 - Não nos responsabilizamos por dados ou programas instalados no
                                    equipamento.<br />
                                    8 - Problemas resolvidos com formatação ou reinstalação, será cobrado: MacBooks = R$
                                    290,00 / MacPros e iMacs = R$ 390,00 / iDevices = R$ 150,00 (SEM PRÉVIA
                                    AUTORIZAÇÃO)<br />
                                    9 - Verifique o status da sua Ordem de Serviço através do site:
                                    www.omniinformatica.com.br <br />
                                </strong>
                            </small>
                        </td>
                    </tr>
                </table>
            </div>
            <p>
            <h3>
                <center><strong>DECLARO QUE CONCORDO COM TODAS AS CONDIÇÕES DESCRITAS ACIMA.</strong></center>
            </h3>
            </p>
            {{-- <div class="assinatura">
                <table border="0" width="100%">
                    <tr>
                        <td width="100%">
                            <strong style="font-size: 14px; margin: 1px;">Atendido por:</strong> <span style="font-size: 14px; margin: 1px;">{{ $OS->VENDEDOR }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <strong style="font-size: 14px; margin: 1px;">Técnico responsável: </strong> <span style="font-size: 14px; margin: 1px;">{{ $OS->NOME_TECNICO_RESP }}</span>
                        </td>
                    </tr>
                    <p><h3> <center><strong>DECLARO QUE CONCORDO COM TODAS AS CONDIÇÕES DESCRITAS ACIMA.</strong></center></h3></p> 
                    <tr>
                        <td align="center" width="100%"><img class="assinatura-img" src="{{ $ASSINATURA  ?? ""}}" alt="Assinatura" style="width: 300px; height: auto;"></td>
                    </tr>
                    <tr>
                        <td align="center" width="100%"><br />_________________________________________________</td>
                    </tr>
                    <tr class="texto-assinatura">
                        <td align="center" width="100%"> <span style="font-size: 14px;">Assinatura do Cliente</span></td>
                    </tr>
                </table>
            </div> --}}
        </div>
    </div>
</body>

</html>

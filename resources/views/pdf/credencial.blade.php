<!DOCTYPE html>
<html lang="pt-pt">

<head>
    <meta charset="utf-8">
    <style>
        /* Configurações de Página para PDF */
        @page {
            margin: 2.5cm 2cm;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            line-height: 1.5;
            color: #000;
            font-size: 12pt;
            margin: 0;
            padding: 0;
        }

        .header-logo {
            width: 80px;
        }

        .header-center {
            text-align: center;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        /* Linha preta apenas na parte superior, separando logos/direção do endereço */
        .header-table tr:first-child td {
            border-bottom: 2px solid #000;
            padding-bottom: 12px;
        }

        .address-footer {
            text-align: center;
            font-size: 8pt;
            padding-top: 4px;
            font-family: Arial, sans-serif;
            color: #333;
        }

        .header-center p {
            margin: 0;
            font-size: 14pt;
            text-transform: uppercase;
        }

        .content {
            margin-top: 30px;
            /* Garante que todo o conteúdo do bloco seja justificado */
            text-align: justify;
        }

        .address-block {
            margin-bottom: 40px;
            text-align: left;
        }

        .address-block p {
            margin: 0;
            font-weight: bold;
        }

        .ref-block {
            text-align: right;
            margin-bottom: 20px;
            font-size: 11pt;
        }

        .title {
            text-align: center;
            font-weight: bold;
            font-size: 14pt;
            margin: 40px 0;
            letter-spacing: 2px;
        }

        .text-body {
            text-align: justify;
            /* Garante o alinhamento em ambos os lados */
            margin-bottom: 20px;
            hyphens: auto;
            /* Opcional: melhora a justificação quebrando palavras se necessário */
        }

        .footer {
            margin-top: 80px;
            text-align: center;
        }

        .date-line {
            margin-bottom: 40px;
        }

        .signature-area {
            margin-top: 60px;
        }

        .signature-line {
            border-top: 1px solid #000;
            width: 300px;
            margin: 0 auto 5px auto;
        }

        .director-name {
            font-weight: bold;
            margin: 0;
        }

        .director-title {
            font-size: 10pt;
            margin: 0;
            font-style: italic;
        }

        .contact-info {
            margin-top: 50px;
            font-size: 9pt;
            /* border-top: 1px solid #ccc; */
            padding-top: 5px;
            text-align: left;
        }
    </style>
</head>

<body>

    <table class="header-table">
        <tr>
            <td class="header-logo">
                <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('img/upm_logo_dark.PNG'))) }}" style="width: 70px;">
            </td>
            <td class="header-center">
                <p><strong>Direcção</strong></p>
            </td>
            <td class="header-logo" style="text-align: right;">
                <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('img/fet_logo_dark.PNG'))) }}" style="width: 70px;">
            </td>
        </tr>
        <tr>
            <td colspan="3" class="address-footer">
                Campus de Lhanguene, Av. de Trabalho 2482, Tel: (+258) 822414880 / 860628899, Maputo - Moçambique
            </td>
        </tr>
    </table>

    <div class="content">
        <div class="address-block">
            <p>À</p>
            <p>{{ mb_strtoupper($pedido->local_recolha) }}</p>
        </div>

        <div class="ref-block">
            N/Refª _______/FET/UPM/{{ date('Y') }}
        </div>

        <div class="title">CREDENCIAL</div>

        <div class="text-body">
            Para os devidos efeitos, a Direcção da Faculdade de Engenharias e Tecnologias (FET), da Universidade Pedagógica de Maputo, vem por meio desta informar que o Sr. <strong>{{ $pedido->user->name }}</strong> é estudante do 4º ano do curso de <strong>{{ $pedido->user->curso }}</strong>, com habilitações Literarias em <strong>{{ $pedido->user->habilitacoes }}</strong>.
        </div>

        <div class="text-body">
            Dada a importância da componente prática em sua formação, passamos a presente credencial para a realização de: <strong>{{ $pedido->motivo }}</strong>, considerando a vossa política e disponibilidade.
        </div>

        <div class="text-body">
            Sem mais do momento, endereçamos as nossas cordiais saudações.
        </div>
    </div>

    <div class="footer">
        <div class="date-line">
            Maputo, {{ date('d') }} de {{ \Carbon\Carbon::now()->translatedFormat('F') }} de {{ date('Y') }}
        </div>

        <div class="signature-area">
            <p>O Director da Faculdade</p>
            <div style="height: 40px;"></div>
            <div class="signature-line"></div>
            <p class="director-name">Prof. Doutor Manuel Joaquim Silva de Oliveira</p>
            <p class="director-title">(Assistente Universitário)</p>
        </div>
    </div>

    <div class="contact-info">
        Contacto: {{ $pedido->user->contacto }}
    </div>

</body>

</html>
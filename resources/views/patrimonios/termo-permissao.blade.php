<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Termo de Permissão de Uso - Patrimônio {{ $patrimonio->numero }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
            font-size: 12px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }
        
        .prefeitura {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .secretaria {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .coordenadoria {
            font-size: 12px;
            margin-bottom: 10px;
        }
        
        .contato {
            font-size: 10px;
            color: #666;
        }
        
        .titulo-documento {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin: 20px 0;
            text-decoration: underline;
        }
        
        .conteudo {
            text-align: justify;
        }
        
        .clausulas {
            margin: 15px 0;
        }
        
        .clausula {
            margin-bottom: 10px;
            text-align: justify;
        }
        
        .clausula-numero {
            font-weight: bold;
        }
        
        .tabela-equipamento {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            font-size: 11px;
        }
        
        .tabela-equipamento th,
        .tabela-equipamento td {
            border: 1px solid #333;
            padding: 6px;
            text-align: left;
        }
        
        .tabela-equipamento th {
            background-color: #f0f0f0;
            font-weight: bold;
            width: 30%;
        }
        
        .assinatura {
            text-align: center;
            margin-top: 50px;
        }
        
        .linha-assinatura {
            border-top: 1px solid #333;
            margin: 40px 0 5px 0;
            width: 60%;
            margin-left: auto;
            margin-right: auto;
        }
        
        .data-local {
            text-align: right;
            margin-top: 30px;
            font-size: 11px;
        }
        
        .permissionario {
            margin-bottom: 15px;
        }
        
        .destaque {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="prefeitura">PREFEITURA MUNICIPAL DE PONTA GROSSA</div>
        <div class="secretaria">Secretaria Municipal de Educação</div>
        <div class="coordenadoria">Coordenadoria de Tecnologia da Informação</div>
        <div class="contato">
            Rua Valério Ronchi, 55 – Uvaranas – Ponta Grossa/Pr - Tel.: 42 3220-1010 – ramal 3003 – luizcarlos-sme@pontagrossa.pr.gov.br
        </div>
    </div>

    <div class="titulo-documento">
        TERMO DE PERMISSÃO DE USO Nº ___/{{ $ano }}
    </div>

    <div class="conteudo">
        <p>
            <strong>PERMITENTE:</strong> Município de Ponta Grossa - Paraná – Secretaria Municipal da Educação
        </p>

        <div class="permissionario">
            <p>
                Eu, <span class="destaque">{{ $patrimonio->proprietarioAtual->nome ?? 'NOME DO SERVIDOR' }}</span>, 
                Servidor(a) municipal, Matrícula funcional n.º <span class="destaque">{{ $patrimonio->proprietarioAtual->matricula ?? 'MATRÍCULA' }}</span> 
                - lotado na unidade escolar: <span class="destaque">{{ $patrimonio->proprietarioAtual->lotacao ?? 'LOTAÇÃO DO PROPRIETÁRIO' }}</span>.
            </p>
        </div>

        <p>
            DECLARO ter recebido nessa data, gratuitamente e a título de permissão de uso, o
            equipamento abaixo identificado, pertencente ao Município de Ponta Grossa-PR, 
            em perfeito estado de funcionamento, com a finalidade exclusiva de utilizá-lo para atividades
            pedagógicas, gestão de ensino e afins, sob pena de desvio de finalidade.
        </p>

        <p>Estou ciente que:</p>

        <div class="clausulas">
            <div class="clausula">
                <span class="clausula-numero">1.</span> Devo zelar pela conservação adequada do equipamento, sendo vedada sua cessão
                ou locação a terceiro, ou para uso pessoal;
            </div>

            <div class="clausula">
                <span class="clausula-numero">2.</span> Não descumprir a Lei Federal nº 9609/1998, que dispõe sobre a proteção da
                propriedade intelectual de programa de computador e prevê punições para os
                casos do uso de Softwares não licenciados;
            </div>

            <div class="clausula">
                <span class="clausula-numero">3.</span> Quando convocado (a), devo apresentar de imediato o equipamento à Unidade
                Escolar a qual sou vinculado (a) ou à autoridade requisitante;
            </div>

            <div class="clausula">
                <span class="clausula-numero">4.</span> Em caso de furto, roubo ou extravio, devo comunicar imediatamente a Unidade
                Escolar, fazendo acompanhar, Boletim de Ocorrência, para fins de apuração do
                ocorrido e verificação de responsabilidade;
            </div>

            <div class="clausula">
                <span class="clausula-numero">5.</span> Em caso de dano parcial ou total, de defeitos ou problemas de funcionamento no
                equipamento, devo comunicar formalmente a direção da Unidade Escolar a qual
                estou lotado (a) para adoção das medidas e encaminhamentos necessários;
            </div>

            <div class="clausula">
                <span class="clausula-numero">6.</span> Observar as disposições do Decreto nº 20.962/2022 e alterações posteriores.
            </div>
        </div>

        <table class="tabela-equipamento">
            <tr>
                <th>Objeto:</th>
                <td>
                    @if($patrimonio->tipo == 'notebook')
                    Notebook, acompanhado de mochila para transporte, mouse, mouse-pad e carregador
                    @else
                    {{ $patrimonio->categoria_display ?? $patrimonio->categoria }} - {{ $patrimonio->marca_modelo }}
                    @endif
                </td>
            </tr>
            <tr>
                <th>Marca/Modelo:</th>
                <td>{{ $patrimonio->marca_modelo }}</td>
            </tr>
            <tr>
                <th>Nº do Patrimônio:</th>
                <td>{{ $patrimonio->numero }}</td>
            </tr>
            @if($patrimonio->tipo == 'notebook' && $patrimonio->service_tag)
            <tr>
                <th>Service Tag:</th>
                <td>{{ $patrimonio->service_tag }}</td>
            </tr>
            @endif
        </table>

        <div class="data-local">
            Ponta Grossa - PR, {{ $data_emissao }}
        </div>

        <div class="assinatura">
            <div class="linha-assinatura"></div>
            <strong>{{ $patrimonio->proprietarioAtual->nome ?? 'NOME DO SERVIDOR' }}</strong><br>
            Permissionário
        </div>
    </div>
</body>
</html>
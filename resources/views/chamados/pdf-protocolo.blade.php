<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Protocolo de Abertura de Chamado</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        
        .secretaria {
            font-size: 14px;
            font-weight: bold;
        }
        
        .coordenadoria {
            font-size: 12px;
            margin-bottom: 10px;
        }
        
        .protocolo-title {
            font-size: 14px;
            font-weight: bold;
            margin: 15px 0;
        }
        
        .dados-chamado {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        
        .dados-chamado td {
            padding: 8px;
            border: 1px solid #ddd;
            vertical-align: top;
        }
        
        .dados-chamado .label {
            font-weight: bold;
            background-color: #f5f5f5;
            width: 20%;
        }
        
        .defeito-box {
            border: 1px solid #ddd;
            padding: 10px;
            min-height: 80px;
            margin: 10px 0;
        }
        
        .equipamentos {
            margin: 15px 0;
        }
        
        .equipamentos-title {
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .checkbox-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .checkbox-item {
            display: flex;
            align-items: center;
            margin-right: 15px;
        }
        
        .checkbox-box {
            width: 12px;
            height: 12px;
            border: 1px solid #333;
            margin-right: 5px;
            display: inline-block;
        }
        
        .assinatura {
            margin-top: 40px;
            border-top: 1px solid #333;
            padding-top: 10px;
            text-align: center;
        }
        
        .page-break {
            page-break-after: always;
        }
        
        .footer {
            margin-top: 30px;
            font-size: 10px;
            color: #666;
            text-align: center;
        }
    </style>
</head>
<body>
    <!-- Primeira via -->
    <div class="header">
        <div class="secretaria">Secretaria Municipal de Educação</div>
        <div class="coordenadoria">Coordenadoria de Tecnologia da Informação</div>
    </div>
    
    <div class="protocolo-title">
        Protocolo – Solicitação de manutenção notebook professor Nº {{ $numeroProtocolo }}
    </div>
    
    <table class="dados-chamado">
        <tr>
            <td class="label">Nome:</td>
            <td>{{ $chamado->proprietario->nome ?? 'N/A' }}</td>
            <td class="label">Contato:</td>
            <!-- CORREÇÃO AQUI: Usar telefone do chamado em vez do telefone do proprietário -->
            <td>{{ $chamado->telefone ?? ($chamado->proprietario->telefone ?? 'N/A') }}</td>
        </tr>
        <tr>
            <td class="label">Escola:</td>
            <td>{{ $chamado->proprietario->lotacao ?? ($chamado->proprietario->endereco ?? 'N/A') }}</td>
            <td class="label">Data da solicitação:</td>
            <td>{{ $dataSolicitacao }}</td>
        </tr>
        <tr>
            <td class="label">Patrimônio:</td>
            <td>{{ $chamado->patrimonio_numero }}</td>
            <td class="label">ST:</td>
            <td>{{ $chamado->patrimonio->service_tag ?? 'N/A' }}</td>
        </tr>
        <!-- NOVAS LINHAS ADICIONADAS -->
        <tr>
            <td class="label">Categoria:</td>
            <td>{{ $chamado->patrimonio->categoria ?? 'N/A' }}</td>
            <td class="label">Marca/Modelo:</td>
            <td>{{ $chamado->patrimonio->marca_modelo ?? 'N/A' }}</td>
        </tr>
    </table>
    
    <div class="label">Defeito:</div>
    <div class="defeito-box">
        {{ $chamado->titulo }}
        @if($chamado->descricao)
            <br><br>
            {{ $chamado->descricao }}
        @endif
    </div>
    
    <div class="equipamentos">
        <div class="equipamentos-title">Deixado:</div>
        <div class="checkbox-list">
            <div class="checkbox-item">
                <span class="checkbox-box"></span> Notebook
            </div>
            <div class="checkbox-item">
                <span class="checkbox-box"></span> Mouse
            </div>
            <div class="checkbox-item">
                <span class="checkbox-box"></span> Mochila
            </div>
            <div class="checkbox-item">
                <span class="checkbox-box"></span> Mouse Pad
            </div>
            <div class="checkbox-item">
                <span class="checkbox-box"></span> Carregador
            </div>
        </div>
    </div>
    
    <div class="assinatura">
        ___________________________________________<br>
        Assinatura do Solicitante
    </div>
    
    <div class="footer">
        Protocolo gerado em {{ $dataSolicitacao }} - Sistema CodiAssets
    </div>

    <!-- Segunda via (cópia) -->
    <div class="page-break"></div>
    
    <div class="header">
        <div class="secretaria">Secretaria Municipal de Educação</div>
        <div class="coordenadoria">Coordenadoria de Tecnologia da Informação</div>
    </div>
    
    <div class="protocolo-title">
        Protocolo – Solicitação de manutenção notebook professor Nº {{ $numeroProtocolo }}
    </div>
    
    <table class="dados-chamado">
        <tr>
            <td class="label">Nome:</td>
            <td>{{ $chamado->proprietario->nome ?? 'N/A' }}</td>
            <td class="label">Contato:</td>
            <!-- CORREÇÃO AQUI: Usar telefone do chamado em vez do telefone do proprietário -->
            <td>{{ $chamado->telefone ?? ($chamado->proprietario->telefone ?? 'N/A') }}</td>
        </tr>
        <tr>
            <td class="label">Escola:</td>
            <td>{{ $chamado->proprietario->lotacao ?? ($chamado->proprietario->endereco ?? 'N/A') }}</td>
            <td class="label">Data da solicitação:</td>
            <td>{{ $dataSolicitacao }}</td>
        </tr>
        <tr>
            <td class="label">Patrimônio:</td>
            <td>{{ $chamado->patrimonio_numero }}</td>
            <td class="label">ST:</td>
            <td>{{ $chamado->patrimonio->service_tag ?? 'N/A' }}</td>
        </tr>
        <!-- NOVAS LINHAS ADICIONADAS -->
        <tr>
            <td class="label">Categoria:</td>
            <td>{{ $chamado->patrimonio->categoria ?? 'N/A' }}</td>
            <td class="label">Marca/Modelo:</td>
            <td>{{ $chamado->patrimonio->marca_modelo ?? 'N/A' }}</td>
        </tr>
    </table>
    
    <div class="label">Defeito:</div>
    <div class="defeito-box">
        {{ $chamado->titulo }}
        @if($chamado->descricao)
            <br><br>
            {{ $chamado->descricao }}
        @endif
    </div>
    
    <div class="equipamentos">
        <div class="equipamentos-title">Deixado:</div>
        <div class="checkbox-list">
            <div class="checkbox-item">
                <span class="checkbox-box"></span> Notebook
            </div>
            <div class="checkbox-item">
                <span class="checkbox-box"></span> Mouse
            </div>
            <div class="checkbox-item">
                <span class="checkbox-box"></span> Mochila
            </div>
            <div class="checkbox-item">
                <span class="checkbox-box"></span> Mouse Pad
            </div>
            <div class="checkbox-item">
                <span class="checkbox-box"></span> Carregador
            </div>
        </div>
    </div>
    
    <div class="assinatura">
        ___________________________________________<br>
        Assinatura do Solicitante
    </div>
    
    <div class="footer">
        CÓPIA - Protocolo gerado em {{ $dataSolicitacao }} - Sistema CodiAssets
    </div>
</body>
</html>
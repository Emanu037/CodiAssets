@extends('layouts.app')

@section('title', 'Cadastrar ' . ($tipo == 'professor' ? 'Professor' : 'Unidade de Ensino'))

@section('content')
<style>
    :root {
        --gray-50: #f9fafb;
        --gray-100: #f3f4f6;
        --gray-200: #e5e7eb;
        --gray-300: #d1d5db;
        --gray-400: #9ca3af;
        --gray-500: #6b7280;
        --gray-600: #4b5563;
        --gray-700: #374151;
        --gray-800: #1f2937;
        --gray-900: #111827;
        --accent-color: #10b981;
        --warning-color: #f59e0b;
        --danger-color: #ef4444;
        --success-color: #10b981;
        --card-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        --hover-shadow: 0 4px 15px rgba(0, 0, 0, 0.12);
    }
    
    .page-header {
        background-color: white;
        border-radius: 10px;
        padding: 1.5rem 2rem;
        margin-bottom: 2rem;
        box-shadow: var(--card-shadow);
        border-left: 4px solid var(--success-color);
        border: 1px solid var(--gray-200);
    }
    
    .page-title {
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: var(--gray-800);
    }
    
    .page-subtitle {
        color: var(--gray-500);
        font-size: 1rem;
    }
    
    .card-main {
        border: none;
        border-radius: 10px;
        box-shadow: var(--card-shadow);
        transition: all 0.3s ease;
        overflow: hidden;
        border: 1px solid var(--gray-200);
    }
    
    .card-main:hover {
        box-shadow: var(--hover-shadow);
    }
    
    .card-header-custom {
        background-color: var(--gray-50);
        border-bottom: 1px solid var(--gray-200);
        padding: 1.25rem 1.5rem;
        color: var(--gray-800);
    }
    
    .form-label {
        font-weight: 500;
        color: var(--gray-700);
        margin-bottom: 0.5rem;
    }
    
    .form-control-custom, .form-select-custom {
        border-radius: 6px;
        border: 1px solid var(--gray-300);
        padding: 0.75rem 1rem;
        background-color: white;
        transition: all 0.2s;
        font-size: 0.95rem;
        color: var(--gray-800);
    }
    
    .form-control-custom:focus, .form-select-custom:focus {
        border-color: var(--gray-500);
        box-shadow: 0 0 0 0.2rem rgba(107, 114, 128, 0.15);
        background-color: #fff;
    }
    
    .btn-success-custom {
        background-color: var(--success-color);
        border: none;
        border-radius: 6px;
        padding: 0.75rem 1.5rem;
        font-weight: 500;
        transition: all 0.3s;
        color: white;
    }
    
    .btn-success-custom:hover {
        background-color: #0da271;
        transform: translateY(-1px);
        color: white;
    }
    
    .btn-outline-secondary-custom {
        border: 1px solid var(--gray-400);
        border-radius: 6px;
        padding: 0.75rem 1.5rem;
        font-weight: 500;
        transition: all 0.3s;
        color: var(--gray-600);
        background-color: transparent;
    }
    
    .btn-outline-secondary-custom:hover {
        background-color: var(--gray-600);
        color: white;
        transform: translateY(-1px);
        border-color: var(--gray-600);
    }
    
    .form-section {
        background: white;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid var(--gray-100);
    }
    
    .form-section-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--gray-800);
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid var(--gray-200);
    }
    
    .required-field::after {
        content: " *";
        color: var(--danger-color);
    }
    
    .form-help-text {
        font-size: 0.875rem;
        color: var(--gray-500);
        margin-top: 0.25rem;
    }
    
    .is-invalid {
        border-color: var(--danger-color) !important;
        box-shadow: 0 0 0 0.2rem rgba(239, 68, 68, 0.15) !important;
    }
    
    .invalid-feedback {
        color: var(--danger-color);
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }
    
    @media (max-width: 768px) {
        .page-header {
            padding: 1rem;
        }
        
        .form-section {
            padding: 1rem;
        }
        
        .btn-success-custom, .btn-outline-secondary-custom {
            width: 100%;
            margin-bottom: 0.5rem;
        }
    }
</style>

<div class="container-fluid py-4">
    <!-- Cabeçalho da Página -->
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="page-title">
                    <i class="bi bi-plus-circle me-2"></i>
                    Cadastrar Proprietário
                </h1>
                <p class="page-subtitle mb-0">
                    Preencha os dados abaixo para cadastrar um novo proprietário
                </p>
            </div>
        </div>
    </div>

    <!-- Formulário -->
    <div class="card card-main">
        <div class="card-header card-header-custom">
            <h5 class="mb-0 fw-medium">
                <i class="bi bi-person-plus me-2"></i>
                Dados do proprietário
            </h5>
        </div>
        
        <div class="card-body">
            <form method="POST" action="{{ route('proprietarios.store') }}">
                @csrf
                <input type="hidden" name="tipo" value="{{ $tipo }}">
                
                <div class="form-section">
                    <h6 class="form-section-title">
                        <i class="bi bi-info-circle me-2"></i>
                        Informações Básicas
                    </h6>
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="nome" class="form-label required-field">Nome Completo</label>
                            <input type="text" class="form-control form-control-custom" id="nome" name="nome" 
                                   placeholder="Digite o nome completo" required>
                            <div class="form-help-text">
                                {{ $tipo == 'professor' ? 'Nome completo do professor' : 'Nome completo da unidade' }}
                            </div>
                        </div>
                    </div>
                    
                    @if($tipo == 'professor')
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="matricula" class="form-label required-field">Matrícula</label>
                                <input type="text" class="form-control form-control-custom" id="matricula" name="matricula" 
                                       placeholder="Número da matrícula" required>
                                <div class="form-help-text">
                                    Número de matrícula do professor
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="lotacao" class="form-label required-field">Lotação</label>
                                <input type="text" class="form-control form-control-custom" id="lotacao" name="lotacao" 
                                       list="lotacaoOptions" autocomplete="on" 
                                       placeholder="Selecione ou digite a lotação" required>
                                <datalist id="lotacaoOptions">
                                    <!-- Escolas -->
                                    <option value="Escola Adelaide Thome Chamma">
                                    <option value="Escola Adelino Machado Deoliveira">
                                    <option value="Escola Agenoridas Stadler">
                                    <option value="Escola Alda Dos Santos Rebonato">
                                    <option value="Escola Aldo Bonde">
                                    <option value="Escola Amadeu Puppi">
                                    <option value="Escola Ana De Barros Holzmann">
                                    <option value="Escola Aristeu Costa Pinto">
                                    <option value="Escola Armida Frare Gracia">
                                    <option value="Escola Braulina Carneiro De Quadros">
                                    <option value="Escola Carlos Ribeiro De Macedo">
                                    <option value="Escola Catarina Miro">
                                    <option value="Escola Claudio Goncalves Guimaraes">
                                    <option value="Escola Claudio Mascarenhas">
                                    <option value="Escola Cristiane Levandowski">
                                    <option value="Escola Cyrillo Domingos Ricci">
                                    <option value="Escola Cyro Martins">
                                    <option value="Escola Deodoro Alves Quintiliano">
                                    <option value="Escola Dercia Do Carmo Noviski">
                                    <option value="Escola Djalma De Almeida Cesar">
                                    <option value="Escola Eclea Passos Dos Horn">
                                    <option value="Escola Edgar Sponholz">
                                    <option value="Escola Egdar Zanoni">
                                    <option value="Escola Elias Zulian">
                                    <option value="Escola Eloy Avrechak">
                                    <option value="Escola Elyseu De Campos Mello">
                                    <option value="Escola Ernesto Guimaraes Vilela">
                                    <option value="Escola Eurico Batista Rosas">
                                    <option value="Escola Faris Antonio Michaele">
                                    <option value="Escola Felicio Francisquini">
                                    <option value="Escola Fioravante Slaviero">
                                    <option value="Escola Flavio Carvalho Guimaraes">
                                    <option value="Escola Frederico Constant Degraf">
                                    <option value="Escola Fulton Vitel Borges De Macedo">
                                    <option value="Escola Glacy Camargo Secco">
                                    <option value="Escola Guaracy Parana Vieira">
                                    <option value="Escola Guitil Federmann">
                                    <option value="Escola Haydee Ferreira De Oliveira">
                                    <option value="Escola Heitor Ditzel">
                                    <option value="Escola Humberto Cordeiro">
                                    <option value="Escola Idalia Goes">                                   
                                    <option value="Escola Ivon Zardo">                                    
                                    <option value="Escola Jorge Dechandt">                                   
                                    <option value="Escola Jose Bonifacio Guimarães Vilela">
                                    <option value="Escola Jose Bugatti">
                                    <option value="Escola Jose Hoffmann">
                                    <option value="Escola Jose Pinto Rosas">                                   
                                    <option value="Escola Judith Macedo Silveira">                                  
                                    <option value="Escola Kamal Tebcherani">
                                    <option value="Escola Kazuko Inoue">                                                                     
                                    <option value="Escola Leopoldo Pinto Rosas">                                 
                                    <option value="Escola Loise Foltran De Lara">
                                    <option value="Escola Lucia Pacher">
                                    <option value="Escola Ludovico Antonio Egg">                                  
                                    <option value="Escola Manoel Vicente Bittencourt">
                                    <option value="Escola Maria Antonia Andrade">
                                    <option value="Escola Maria Coutim Riesemberg">                                  
                                    <option value="Escola Maria Elvira Justus Schimidt">
                                    <option value="Escola Maria Eulina Scheena">                                   
                                    <option value="Escola Maria Laura Pereira">                                  
                                    <option value="Escola Maria Vitoria Braga Ramos">                                   
                                    <option value="Escola Mario Braga Ramos">                                    
                                    <option value="Escola Marly Cecilia C. Chiafitela">
                                    <option value="Escola Marta Filipowski De Lima">                                    
                                    <option value="Escola Minervina Scudlareck">
                                    <option value="Escola Nelson Pereira Jorge">
                                    <option value="Escola Orival Carneiro Martins">
                                    <option value="Escola Osni Vilaca Mongruel">
                                    <option value="Escola Otacilia Hasselmann Oliveira">
                                    <option value="Escola Othon Mader">
                                    <option value="Escola Pascoalino Proviserio">
                                    <option value="Escola Paulo Grott">
                                    <option value="Escola Placido Cardon">
                                    <option value="Escola Plauto Miro Guimaraes">
                                    <option value="Escola Protazio Schiffer">
                                    <option value="Escola Raul Pinheiro Machado">
                                    <option value="Escola Rubens Edgar Furstemberg">
                                    <option value="Escola Ruth Holzmann Ribas">
                                    <option value="Escola Sao Jorge">
                                    <option value="Escola Sebastiao Santos E Silva">
                                    <option value="Escola Shirley Aggi Moura">
                                    <option value="Escola Theodoro Batista Rosas">
                                    <option value="Escola Zahira Catta Pretta Mello">
                                    <option value="Escola Zair Santos Nascimento">
                                    <option value="Escola Zanoni Rogoski">
                                    <option value="Escola Zeneida Schinirmann">
                                    <option value="Escola Zila Bernadete Bach">
                                    
                                    <!-- CMEIs -->
                                    <option value="CMEI Alair Stel De Camargo">
                                    <option value="CMEI Ana Neri Centro De Educ. Infantil">
                                    <option value="CMEI Anísio Teixeira">
                                    <option value="CMEI Antonio Nunes Cottar">
                                    <option value="CMEI Augusto Canto">
                                    <option value="CMEI Bernadete De Fátima Goytacaz Dos Santos">
                                    <option value="CMEI Candida Leonor Miranda">
                                    <option value="CMEI Celina Correia Ganzert">
                                    <option value="CMEI Cleris Roseana Ribas Joslin">
                                    <option value="CMEI Darcy Ribeiro">
                                    <option value="CMEI Dinailce Candido">
                                    <option value="CMEI Edelzira Silveira">
                                    <option value="CMEI Elisiane Do Rocio Hilegenberg Manys">
                                    <option value="CMEI Eloi Freitas De Oliveira">
                                    <option value="CMEI Ezequiel Belchior">
                                    <option value="CMEI Fabiane Hernandez Barbosa">
                                    <option value="CMEI Francisca Isabel De Oliveira Maluf">
                                    <option value="CMEI Gabriel Bacila">
                                    <option value="CMEI Geraldo Woiciechowski">
                                    <option value="CMEI Gisele Maria Zander">
                                    <option value="CMEI Guilherme Heller Bauer">
                                    <option value="CMEI Hayde Ercília Larocca">
                                    <option value="CMEI Helena Parigout De Souza Cruz">
                                    <option value="CMEI Henrique Ribeiro de Lima">
                                    <option value="CMEI Iracema Machado Silva">
                                    <option value="CMEI Isaak Alfred Schilklaper">
                                    <option value="CMEI Itamara Aparecida Alves de Almeida">
                                    <option value="CMEI Izaura Maia Wolochate">
                                    <option value="CMEI Janice Gonçalves Oliveira">
                                    <option value="CMEI João Haddad">
                                    <option value="CMEI João Vitor Maciel Lepinski">
                                    <option value="CMEI José Santana">
                                    <option value="CMEI Joselfredo Cercal De Oliveira">
                                    <option value="CMEI Julieta Koppen">
                                    <option value="CMEI Leonides Degraf">
                                    <option value="CMEI Leopoldo Lopes Sobrinho">
                                    <option value="CMEI Lindamara Paciesny">
                                    <option value="CMEI Livio Bosetti">
                                    <option value="CMEI Luis Pereira Cardoso">
                                    <option value="CMEI Luiz Gonzaga Pinto">
                                    <option value="CMEI Maria da Conceição Diniz Cunha">
                                    <option value="CMEI Maria Da Graça Franke Minini">
                                    <option value="CMEI Maria Imaculada">
                                    <option value="CMEI Maria Sirlei Machado">
                                    <option value="CMEI Maricy Cardoso Teixeira Pinto">
                                    <option value="CMEI Marjorie Bitencourt Emilio Mendes">
                                    <option value="CMEI Marlene Perez">
                                    <option value="CMEI Martinho Lutero">
                                    <option value="CMEI Miguel Abrão Ajuz Neto">
                                    <option value="CMEI Miguel Arão Ribas Dropa">
                                    <option value="CMEI Nassima Sallum">
                                    <option value="CMEI Odette Cominato">
                                    <option value="CMEI Odette Maria Brauner">
                                    <option value="CMEI Odysseia De Oliveira Hilgenberg">
                                    <option value="CMEI Oraci Pedrozo Chiconato">
                                    <option value="CMEI Paulo Cunha Nascimento">
                                    <option value="CMEI Paulo Freire">
                                    <option value="CMEI Petronio Fernal">
                                    <option value="CMEI Romeu De Almeida Ribas">
                                    <option value="CMEI Rosicler Guzzoni">
                                    <option value="CMEI Salete do Rocio Dimbarre">
                                    <option value="CMEI Samuel Machado Bark">
                                    <option value="CMEI Sophia Adamowicz">
                                    <option value="CMEI Tarcila Maria Martins Pizyblski">
                                    <option value="CMEI Therezinha De Lourdes Nadal">
                                    <option value="CMEI Valdevino Lopes">
                                    <option value="CMEI Vanda Taques de Almeida">
                                    <option value="CMEI Vanessa Kubaski Maciel">
                                    <option value="CMEI Vivaldo Sasse">
                                    <option value="CMEI Vovo Arinda Borato">
                                    <option value="CMEI Walter Elias">
                                </datalist>
                                <div class="form-help-text">
                                    Selecione uma das opções ou digite o nome da lotação
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="situacao" class="form-label required-field">Situação</label>
                                <select class="form-select form-select-custom" id="situacao" name="situacao" required>
                                    <option value="">Selecione a situação...</option>
                                    <option value="ativo">Ativo</option>
                                    <option value="inativo">Inativo</option>
                                </select>
                                <div class="form-help-text">
                                    Status atual do professor no sistema
                                </div>
                            </div>
                        </div>
                        
                    @else
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tipo_estabelecimento" class="form-label required-field">Categoria</label>
                                <select class="form-select form-select-custom" id="tipo_estabelecimento" name="tipo_estabelecimento" required>
                                    <option value="">Selecione o tipo...</option>
                                    <option value="apae">APAE</option>
                                    <option value="cmei">CMEI</option>
                                    <option value="escola">Escola</option>
                                    <option value="externo">Externo</option>
                                    <option value="appdf">APPDF</option>
                                    <option value="aproaut">APROAUT</option>
                                    <option value="sme">SME</option>
                                    <option value="caic">CAIC</option>
                                </select>
                                <div class="form-help-text">
                                    Categoria da unidade 
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="ramal" class="form-label required-field">Ramal</label>
                                <input type="text" class="form-control form-control-custom" id="ramal" name="ramal" 
                                       placeholder="Número do ramal" required>
                                <div class="form-help-text">
                                    Telefone/ramal para contato
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="endereco" class="form-label required-field">Endereço</label>
                                <input type="text" class="form-control form-control-custom" id="endereco" name="endereco" 
                                       placeholder="Digite o endereço completo" required>
                                <div class="form-help-text">
                                    Endereço completo da unidade
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="email" class="form-label required-field">E-mail</label>
                                <input type="email" class="form-control form-control-custom" id="email" name="email" 
                                       placeholder="email@exemplo.com" required>
                                <div class="form-help-text">
                                    E-mail institucional para contato
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
                
                <!-- Botões de Ação -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('proprietarios.index', ['tipo' => $tipo]) }}" class="btn btn-outline-secondary-custom">
                                <i class="bi bi-x-circle me-1"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-success-custom">
                                <i class="bi bi-check-circle me-1"></i> Cadastrar 
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Foco automático no primeiro campo
        document.getElementById('nome').focus();
        
        // Validação em tempo real para campos obrigatórios
        const requiredFields = document.querySelectorAll('[required]');
        requiredFields.forEach(field => {
            field.addEventListener('blur', function() {
                if (!this.value) {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                }
            });
        });
        
        // Melhorar a experiência do datalist
        const lotacaoInput = document.getElementById('lotacao');
        if (lotacaoInput) {
            lotacaoInput.addEventListener('input', function() {
                if (this.value) {
                    this.classList.remove('is-invalid');
                }
            });
        }
    });
</script>
@endsection
@extends('layouts.app')

@section('title', 'Editar Chamado')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-transparent">
                <h4 class="mb-0 text-dark">
                    <i class="bi bi-pencil"></i>
                    Editar Chamado
                </h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('chamados.update', $chamado->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="patrimonio_numero" class="form-label text-dark">
                                <i class="bi bi-hash"></i> Número do Patrimônio
                            </label>
                            <input type="text" class="form-control" id="patrimonio_numero" 
                                   name="patrimonio_numero" value="{{ $chamado->patrimonio_numero }}" 
                                   required readonly>
                            <small class="form-text text-muted">Número do patrimônio não pode ser alterado.</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="proprietario_id" class="form-label text-dark">
                                <i class="bi bi-person"></i> Proprietário
                            </label>
                            <select class="form-select" id="proprietario_id" name="proprietario_id" required>
                                <option value="">Selecione o proprietário...</option>
                                @foreach($proprietarios as $proprietario)
                                    <option value="{{ $proprietario->id }}" 
                                        {{ $chamado->proprietario_id == $proprietario->id ? 'selected' : '' }}
                                        data-telefone="{{ $proprietario->telefone ?? '' }}">
                                        {{ $proprietario->nome }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- NOVO CAMPO: TELEFONE PARA CONTATO -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="telefone" class="form-label text-dark">
                                <i class="bi bi-telephone"></i> Telefone para Contato *
                            </label>
                            <input type="text" class="form-control" id="telefone" name="telefone" 
                                   value="{{ old('telefone', $chamado->telefone) }}"
                                   placeholder="(00) 00000-0000" 
                                   required
                                   maxlength="20">
                            <small class="form-text text-muted">Telefone da pessoa que está solicitando o chamado.</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label d-block">&nbsp;</label>
                            <div class="form-check mt-2">
                                
                            </div>
                            
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="titulo" class="form-label text-dark">
                            <i class="bi bi-card-heading"></i> Título do Chamado
                        </label>
                        <input type="text" class="form-control" id="titulo" name="titulo" 
                               value="{{ $chamado->titulo }}" required maxlength="255"
                               placeholder="Digite um título descritivo para o chamado">
                    </div>

                    <div class="mb-3">
                        <label for="descricao" class="form-label text-dark">
                            <i class="bi bi-text-paragraph"></i> Descrição Detalhada
                        </label>
                        <textarea class="form-control" id="descricao" name="descricao" 
                                  rows="5" required
                                  placeholder="Descreva detalhadamente o problema ou solicitação...">{{ $chamado->descricao }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label text-dark">
                                <i class="bi bi-info-circle"></i> Status
                            </label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="ABERTO" {{ $chamado->status == 'ABERTO' ? 'selected' : '' }}>Aberto</option>
                                <option value="EM_ANDAMENTO" {{ $chamado->status == 'EM_ANDAMENTO' ? 'selected' : '' }}>Em Andamento</option>
                                <option value="AGUARDANDO_RETORNO" {{ $chamado->status == 'AGUARDANDO_RETORNO' ? 'selected' : '' }}>Aguardando Retorno</option>
                                <option value="RESOLVIDO" {{ $chamado->status == 'RESOLVIDO' ? 'selected' : '' }}>Resolvido</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="data_abertura" class="form-label text-dark">
                                <i class="bi bi-calendar"></i> Data de Abertura
                            </label>
                            <input type="datetime-local" class="form-control" id="data_abertura" 
                                   name="data_abertura" value="{{ \Carbon\Carbon::parse($chamado->data_abertura)->format('Y-m-d\TH:i') }}" 
                                   required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="data_fechamento" class="form-label text-dark">
                                <i class="bi bi-calendar-check"></i> Data de Fechamento
                            </label>
                            <input type="datetime-local" class="form-control" id="data_fechamento" 
                                   name="data_fechamento" 
                                   value="{{ $chamado->data_fechamento ? \Carbon\Carbon::parse($chamado->data_fechamento)->format('Y-m-d\TH:i') : '' }}"
                                   placeholder="Deixe em branco se ainda não foi fechado">
                            <small class="form-text text-muted">Preencha apenas quando o chamado for resolvido.</small>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('chamados.index') }}" class="btn btn-secondary me-md-2">
                            <i class="bi bi-arrow-left"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle"></i> Atualizar Chamado
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusSelect = document.getElementById('status');
    const dataFechamento = document.getElementById('data_fechamento');
    const proprietarioSelect = document.getElementById('proprietario_id');
    const telefoneInput = document.getElementById('telefone');
    const usarTelefoneCheckbox = document.getElementById('usar_telefone_proprietario');
    
    // Função para formatar telefone
    function formatarTelefone(telefone) {
        if (!telefone) return '';
        
        // Remove tudo que não é número
        const numeros = telefone.replace(/\D/g, '');
        
        // Formatação básica para telefones brasileiros
        if (numeros.length === 11) {
            return numeros.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
        } else if (numeros.length === 10) {
            return numeros.replace(/(\d{2})(\d{4})(\d{4})/, '($1) $2-$3');
        } else {
            return telefone; // Retorna como está se não for um formato conhecido
        }
    }

    // Função para atualizar telefone baseado no proprietário selecionado
    function atualizarTelefoneProprietario() {
        const proprietarioSelecionado = proprietarioSelect.options[proprietarioSelect.selectedIndex];
        const telefoneProprietario = proprietarioSelecionado.getAttribute('data-telefone');
        
        if (usarTelefoneCheckbox.checked && telefoneProprietario) {
            telefoneInput.value = formatarTelefone(telefoneProprietario);
        }
    }

    // Event listener para o checkbox de usar telefone do proprietário
    if (usarTelefoneCheckbox) {
        usarTelefoneCheckbox.addEventListener('change', function() {
            if (this.checked) {
                atualizarTelefoneProprietario();
            }
        });
    }

    // Event listener para mudança no select de proprietário
    if (proprietarioSelect) {
        proprietarioSelect.addEventListener('change', function() {
            if (usarTelefoneCheckbox.checked) {
                atualizarTelefoneProprietario();
            }
        });
    }

    // Event listener para formatação automática do telefone
    if (telefoneInput) {
        telefoneInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            
            if (value.length <= 11) {
                if (value.length <= 2) {
                    e.target.value = value;
                } else if (value.length <= 6) {
                    e.target.value = '(' + value.substring(0, 2) + ') ' + value.substring(2);
                } else if (value.length <= 10) {
                    e.target.value = '(' + value.substring(0, 2) + ') ' + value.substring(2, 6) + '-' + value.substring(6);
                } else {
                    e.target.value = '(' + value.substring(0, 2) + ') ' + value.substring(2, 7) + '-' + value.substring(7, 11);
                }
            }
        });

        // Formatar telefone inicial se existir
        if (telefoneInput.value) {
            telefoneInput.value = formatarTelefone(telefoneInput.value);
        }
    }

    // Função para atualizar a data de fechamento baseada no status
    function updateDataFechamento() {
        if (statusSelect.value === 'RESOLVIDO' && !dataFechamento.value) {
            // Se status for RESOLVIDO e data_fechamento estiver vazia, preenche com data/hora atual
            dataFechamento.value = new Date().toISOString().slice(0, 16);
        } else if (statusSelect.value !== 'RESOLVIDO' && dataFechamento.value) {
            // Se status não for RESOLVIDO mas há data de fechamento, pergunta se quer limpar
            if (confirm('O status não é "RESOLVIDO", mas há uma data de fechamento. Deseja limpar a data de fechamento?')) {
                dataFechamento.value = '';
            }
        }
    }
    
    // Event listener para mudanças no status
    statusSelect.addEventListener('change', updateDataFechamento);
    
    // Validação do formulário
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        // Validação do telefone
        if (!telefoneInput.value.trim()) {
            e.preventDefault();
            alert('Por favor, informe um telefone para contato.');
            telefoneInput.focus();
            return false;
        }

        // Validação do status e data de fechamento
        if (statusSelect.value === 'RESOLVIDO' && !dataFechamento.value) {
            e.preventDefault();
            alert('Para chamados com status "RESOLVIDO", é necessário informar a data de fechamento.');
            dataFechamento.focus();
            return false;
        }
        
        if (dataFechamento.value && statusSelect.value !== 'RESOLVIDO') {
            if (!confirm('Há uma data de fechamento informada, mas o status não é "RESOLVIDO". Deseja continuar?')) {
                e.preventDefault();
                return false;
            }
        }
    });

    // Atualizar telefone do proprietário selecionado inicialmente
    setTimeout(() => {
        if (proprietarioSelect.value && usarTelefoneCheckbox.checked) {
            atualizarTelefoneProprietario();
        }
    }, 100);
});
</script>

<style>
    .form-label {
        font-weight: 500;
    }
    .card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }
    .card-header {
        border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        border-radius: 10px 10px 0 0 !important;
    }
    .btn {
        border-radius: 5px;
    }
    .form-text {
        font-size: 0.875rem;
    }
</style>
@endsection
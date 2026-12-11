# Gestão de Ativos - Sistema de Gestão de Ativos de TI

## Sobre o Projeto

O **Gestão de Ativos** é um sistema web desenvolvido para auxiliar nas atividades diárias da equipe da Coordenação de Inovação Tecnológica e Suporte (CODITEC), da Secretaria Municipal de Educação de Ponta Grossa.

O sistema tem como objetivo centralizar as informações dos ativos de TI, melhorar o controle e a rastreabilidade dos equipamentos, facilitar a abertura e o acompanhamento de chamados técnicos e manter um histórico de movimentações e atendimentos.

A aplicação será utilizada internamente pela equipe técnica, com acesso restrito por login e senha para administradores.

## Objetivos do Sistema

- Centralizar as informações dos ativos de TI.
- Melhorar o controle e a rastreabilidade dos equipamentos.
- Facilitar a abertura e o acompanhamento de chamados técnicos.
- Agilizar o processo de atendimento e suporte.
- Manter um histórico completo de movimentações e atendimentos.

## Funcionalidades

### Gestão de Equipamentos
- Cadastrar, editar e excluir equipamentos.
- Registrar informações como número de patrimônio e chaves de ativação.
- Armazenar informações de contas vinculadas aos notebooks de professores.
- Consultar o histórico de uso, movimentações e chamados relacionados aos equipamentos.

### Gestão de Proprietários
- Cadastrar, editar e excluir proprietários, como professores e unidades escolares.
- Registrar e acompanhar o status dos professores (ativo, inativo, em licença, entre outros).

### Chamados Técnicos
- Registrar, editar e excluir chamados de suporte.
- Acompanhar o status dos chamados (aberto, em andamento e fechado).
- Atribuir responsáveis pelos atendimentos.
- Consultar o histórico de atendimento.

### Pesquisas e Filtros
- Realizar buscas por nome.
- Pesquisar por matrícula.
- Filtrar por unidade escolar.
- Consultar por status do equipamento.
- Buscar pelo número de patrimônio.

## Integrantes

- Emanuelle de Avila – RA: 2509814
- João Pedro de Oliveira Moraes – RA: 2524155
- Maria Clara Thomaz Carneiro – RA: 2524171

## Tecnologias Utilizadas

- **Linguagem de Programação:** PHP 8.2.3
- **Framework:** Laravel 10.15.0
- **Banco de Dados:** MySQL 8.0.33
- **Servidor Web:** Apache 2.4.54
- **Ambiente de Desenvolvimento:** Visual Studio Code 1.83.1
- **Interface:** HTML5, CSS3 e JavaScript ES6
- **Gerenciador de Dependências:** Composer 2.6.1
- **Ambiente Local:** XAMPP 8.2.0

## Requisitos do Sistema

### Hardware
- Navegador web moderno (Chrome, Firefox, Safari, Edge).
- Computador com conexão à rede local.

### Software
- **PHP 8.0 ou superior**
- **Apache Web Server**
- **MySQL 5.7 ou superior**
- **Laragon** (recomendado) OU **XAMPP**

---

## Instalação e Configuração

### Passo 1: Instalar o Servidor Local

#### Opção A: Laragon (Recomendado)
1. Baixe o Laragon em: https://laragon.org/
2. Execute o instalador e siga as instruções de instalação.
3. Laragon vem com PHP, Apache e MySQL pré-configurados.

#### Opção B: XAMPP
1. Baixe o XAMPP em: https://www.apachefriends.org/
2. Execute o instalador e siga as instruções de instalação.
3. Selecione para instalar Apache, MySQL e PHP.

### Passo 2: Copiar o Projeto

#### Se estiver usando Laragon:
1. Copie a pasta `gestao_ativos` para a pasta `C:\laragon\www\`
   - Resultado: `C:\laragon\www\gestao_ativos`

#### Se estiver usando XAMPP:
1. Copie a pasta `gestao_ativos` para a pasta `C:\xampp\htdocs\`
   - Resultado: `C:\xampp\htdocs\gestao_ativos`

### Passo 3: Importar o Banco de Dados

1. **Inicie o Laragon ou XAMPP**
   - Laragon: Clique no botão "Start All".
   - XAMPP: Inicie Apache e MySQL através do painel de controle.

2. **Abra o phpMyAdmin**
   - Laragon: Clique em "Database" → "phpMyAdmin".
   - XAMPP: Abra o navegador e acesse `http://localhost/phpmyadmin`.

3. **Importe o arquivo SQL**
   - Clique em "Novo" ou "Create".
   - Procure pelo arquivo `database/gestao_ativos.sql` localizado na pasta do projeto.
   - Clique em "Importar" ou "Upload".
   - Aguarde a conclusão da importação.

4. **Verifique se as tabelas foram criadas**
   - No painel lateral do phpMyAdmin, você verá o banco de dados `gestao_ativos` com todas as tabelas.

### Passo 4: Acessar o Sistema

1. **Certifique-se que Laragon/XAMPP está ativo**
   - Apache deve estar em execução (luz verde).
   - MySQL deve estar em execução (luz verde).

2. **Abra o navegador web** e acesse:
   ```text
   http://localhost/gestao_ativos/public/admin/login
   ```

3. **Faça login:**
   - Defina um usuário e senha no banco de dados.
   - `gestao_ativos` > `admins` > Inserir novo registro na tabela.
   - Faça login com as credenciais criadas.

4. **Bem-vindo ao sistema!**
   - Após login bem-sucedido, você terá acesso ao painel administrativo.

---

## Solução de Problemas

### Erro 404 - Página não encontrada
- Verifique se o Apache está ativo.
- Confirme que a pasta está no local correto (`www` ou `htdocs`).
- Verifique o URL: `http://localhost/gestao_ativos/public/admin/login`.

### Erro ao importar banco de dados
- Certifique-se de que o MySQL está ativo.
- Verifique se o arquivo `gestao_ativos.sql` existe na pasta `database`.
- Tente importar novamente ou contate o suporte.

### Erro de conexão com banco de dados
- Verifique se o MySQL está em execução.
- Confirme as credenciais do banco de dados no arquivo `.env`.
- Reinicie os serviços (Apache e MySQL).

### Credenciais não funcionam
- Verifique se o banco de dados foi importado corretamente.
- Confirme que digitou a matrícula e senha corretamente.
- Tente fazer login novamente.

---

## Estrutura do Projeto

```text
gestao_ativos/
├── app/                 # Código da aplicação
│   ├── Http/            # Controllers e Middleware
│   ├── Models/          # Modelos de dados
│   └── Providers/       # Provedores de serviço
├── database/            # Banco de dados
│   ├── gestao_ativos.sql    # Script SQL para importação
│   ├── migrations/      # Migrações do banco
│   └── seeders/         # Populadores de dados
├── public/              # Pasta pública (acesso web)
│   └── index.php        # Arquivo de entrada
├── resources/           # Recursos (CSS, JS, views)
├── routes/              # Rotas da aplicação
├── storage/             # Armazenamento de arquivos
└── tests/               # Testes da aplicação
```

---

## Suporte Técnico

Para dúvidas ou problemas:
1. Verifique este README.
2. Consulte a documentação do Laragon/XAMPP.
3. Verifique os logs na pasta `storage/logs`.

---

**Última atualização:** Dezembro de 2025

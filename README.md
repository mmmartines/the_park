# The Park - Gerenciamento de Vendas de Ingressos

Este é um sistema de gerenciamento para parques de diversões desenvolvido em PHP, focado no controle de brinquedos, venda de ingressos, pacotes e gestão de usuários (clientes e administradores). O projeto utiliza uma arquitetura baseada em DAOs (Data Access Objects) e Controllers para organizar a lógica de negócio e o acesso aos dados.

## 🚀 Tecnologias Utilizadas

*   **Backend:** PHP 7+ (com PDO para conexão segura com banco de dados)
*   **Banco de Dados:** MySQL
*   **Frontend:**
    *   HTML5 e CSS3
    *   JavaScript / jQuery
    *   jQuery Mask (para máscaras de entrada)
    *   jQuery Validate (para validação de formulários)
    *   jQuery UI (para componentes de interface)

## 📋 Funcionalidades

O sistema possui diferentes níveis de acesso:

### 🛠️ Área Administrativa (ADM)
*   **Gestão de Administradores:** Cadastro, consulta, edição e desativação de perfis administrativos.
*   **Controle de Brinquedos:** Gerenciamento das atrações do parque, incluindo capacidade e vínculo com tipos de ingressos.
*   **Gestão de Ingressos e Pacotes:** Definição de preços e tipos de produtos disponíveis para venda.
*   **Câmbio:** Atualização de taxas de câmbio (Dólar, Peso, Euro) para vendas internacionais.
*   **Relatórios:** Emissão de relatórios de vendas de ingressos e pacotes.

### 👤 Área do Cliente
*   **Cadastro e Login:** Sistema de autenticação para clientes.
*   **Consulta de Atrações:** Visualização dos brinquedos disponíveis.
*   **Compra:** Realização de compras de ingressos e pacotes (simulado).
*   **Perfil:** Gestão dos dados cadastrais.

### 🌐 Visitante
*   **Consulta:** Visualização das atrações e preços de ingressos/pacotes sem necessidade de login.

## 📂 Estrutura do Projeto

O projeto está organizado em módulos:

*   `ADM/`: Lógica e telas do administrador.
*   `Brinquedo/`: Gestão das atrações.
*   `Cambio/`: Controle de taxas monetárias.
*   `Cliente/`: Lógica e telas do portal do cliente.
*   `Ingresso/`: Gestão de tipos de ingressos.
*   `Pacote/`: Gestão de pacotes promocionais.
*   `Venda/`: Processamento de vendas e geração de relatórios.
*   `css/` & `js/`: Arquivos de estilo e scripts.
*   `sql/`: Script de criação do banco de dados (`parque.sql`).
*   `php/`: Configurações globais como conexão e verificação de sessão.

## 🔧 Como Executar

### Pré-requisitos
*   Servidor Web (Apache) - Recomendado: **XAMPP**, **WampServer** ou **Laragon**.
*   PHP 7.0 ou superior.
*   MySQL.

### Instalação
1.  Clone o repositório para a pasta `htdocs` (XAMPP) ou `www` (Wamp).
2.  Importe o banco de dados:
    *   Abra o **phpMyAdmin**.
    *   Crie um banco de dados chamado `dbParque`.
    *   Importe o arquivo localizado em `sql/parque.sql`.
3.  Configure a conexão:
    *   Abra o arquivo `php/ControllerConexao.php`.
    *   Ajuste as variáveis `$user` e `$senha` de acordo com suas credenciais locais do MySQL.
4.  Acesse no navegador:
    *   `http://localhost/PFC/ADM/telaLoginADM.php` para acesso administrativo.
    *   `http://localhost/PFC/Cliente/telaLogin.php` para acesso do cliente.

### Credenciais de Teste (Padrão)
*   **Admin:** `admin@gmail.com` / `admin123`
*   **Cliente:** `usuario@hotmail.com` / `usuario123`

---
### ✒️ Autores
*   **Matheus Martines**
*   **Neusa Pereira**

*Projeto desenvolvido como Trabalho de Conclusão de Curso (TCC).*

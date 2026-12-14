# Catalogo-3D
Catálogo Web para exibição de produtos 3D

## Tecnologias Utilizadas
* **Front-end:** HTML5, CSS3 e JavaScript
* **Back-end:** PHP
* **Banco de Dados:** MySQL
* **Ambiente Local:** XAMPP (Apache + MySQL + phpMyAdmin)


---

## Passo a Passo para Instalação Local (XAMPP)

Siga este guia simples para rodar o projeto no seu computador:

### Passo 1: Instalar e Iniciar o XAMPP
1. Baixe e instale o **XAMPP** (caso ainda não tenha instalado).
2. Abra o painel de controle (**XAMPP Control Panel**).
3. Clique no botão **Start** na linha do **Apache**.
4. Clique no botão **Start** na linha do **MySQL**.
   *(Ambos devem ficar com o nome destacado em verde).*

### Passo 2: Colocar os Arquivos na Pasta do Servidor
1. Copie a pasta completa deste projeto (`catalogo-3d`).
2. Abra o explorador de arquivos do Windows e vá até a pasta onde o XAMPP foi instalado (geralmente em `C:\xampp\htdocs\`).
3. Cole a pasta `catalogo-3d` dentro de `htdocs`.
   * *Nota:* Certifique-se de que exista uma pasta vazia chamada `uploads` dentro de `C:\xampp\htdocs\catalogo-3d\uploads`.

### Passo 3: Criar o Banco de Dados no phpMyAdmin
1. Abra o navegador (Chrome, Edge, etc.) e acesse: `http://localhost/phpmyadmin`
2. No menu superior, clique na aba **Importar** (ou *Import*).
3. Clique no botão **Escolher arquivo** e selecione o arquivo `banco.sql` que está dentro da pasta do projeto (`C:\xampp\htdocs\catalogo-3d\banco.sql`).
4. Role até o final da página e clique no botão **Importar** (ou *Executar*).
5. Pronto! O banco `catalogo_3d` e as tabelas `usuarios` e `produtos` serão criados automaticamente.

### Passo 4: Acessar e Testar a Aplicação
1. **Página Pública (Vitrine):**
   Acesse no navegador: `http://localhost/catalogo-3d/index.html`
   * Aqui você verá os produtos cadastrados e poderá testar o filtro por categorias.
2. **Área Administrativa (Cadastro):**
   Clique em **Área do Administrador** no canto superior direito (ou acesse `http://localhost/catalogo-3d/login.html`).
   * **Usuário:** `admin`
   * **Senha:** `123456`
3. Após entrar, preencha a categoria, a descrição, o valor e escolha uma foto do seu computador para cadastrar um novo produto 3D. Volte à vitrine pública para vê-lo publicado!

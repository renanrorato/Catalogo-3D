document.addEventListener("DOMContentLoaded", async () => {
    const formLogin = document.getElementById("form-login");
    const formProduto = document.getElementById("form-produto");
    const btnLogout = document.getElementById("btn-logout");

    // 1. Se estivermos na página admin.html, verifica se o usuário realmente está logado
    if (formProduto) {
        const resp = await fetch("api/verificar_sessao.php");
        const status = await resp.json();
        if (!status.logado) {
            // Se não estiver logado, expulsa de volta para a tela de login
            window.location.href = "login.html";
            return;
        }
    }

    // 2. Lógica do Formulário de Login (login.html)
    if (formLogin) {
        formLogin.addEventListener("submit", async (e) => {
            e.preventDefault(); // Evita que a página recarregue
            const usuario = document.getElementById("usuario").value;
            const senha = document.getElementById("senha").value;
            const msgBox = document.getElementById("msg-login");

            const resposta = await fetch("api/login.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ usuario, senha })
            });

            const resultado = await resposta.json();

            if (resultado.sucesso) {
                // Redireciona para o painel administrativo
                window.location.href = "admin.html";
            } else {
                msgBox.textContent = resultado.mensagem;
                msgBox.className = "mensagem erro";
            }
        });
    }

    // 3. Lógica do Formulário de Cadastro de Produto (admin.html)
    if (formProduto) {
        formProduto.addEventListener("submit", async (e) => {
            e.preventDefault();
            const msgBox = document.getElementById("msg-cadastro");
            
            // FormData empacota automaticamente os textos e o arquivo de imagem
            const dadosFormulario = new FormData(formProduto);

            const resposta = await fetch("api/salvar_produto.php", {
                method: "POST",
                body: dadosFormulario
            });

            const resultado = await resposta.json();

            if (resultado.sucesso) {
                msgBox.textContent = resultado.mensagem;
                msgBox.className = "mensagem sucesso";
                formProduto.reset(); // Limpa os campos para o próximo cadastro
            } else {
                msgBox.textContent = resultado.mensagem;
                msgBox.className = "mensagem erro";
            }
        });
    }

    // 4. Lógica do Botão Sair (Logout)
    if (btnLogout) {
        btnLogout.addEventListener("click", async () => {
            await fetch("api/logout.php");
            window.location.href = "login.html";
        });
    }
});
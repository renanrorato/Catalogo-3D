// Aguarda a página carregar completamente
document.addEventListener("DOMContentLoaded", () => {
    const selectFiltro = document.getElementById("filtro-categoria");
    const containerProdutos = document.getElementById("lista-produtos");
    let categoriasCarregadas = false;

    // Função que busca os produtos no back-end (PHP + MySQL)
    async function carregarProdutos(categoriaSelecionada = "Todas") {
        try {
            // Faz a requisição passando a categoria escolhida na URL
            const resposta = await fetch(`api/listar_produtos.php?categoria=${encodeURIComponent(categoriaSelecionada)}`);
            const dados = await resposta.json();

            // Preenche o select de categorias apenas na primeira vez que a página abre
            if (!categoriasCarregadas && dados.categorias) {
                dados.categorias.forEach(cat => {
                    const opcao = document.createElement("option");
                    opcao.value = cat;
                    opcao.textContent = cat;
                    selectFiltro.appendChild(opcao);
                });
                categoriasCarregadas = true;
            }

            // Limpa a tela antes de desenhar os cards
            containerProdutos.innerHTML = "";

            if (dados.produtos.length === 0) {
                containerProdutos.innerHTML = "<p>Nenhum produto encontrado nesta categoria.</p>";
                return;
            }

            // Cria um card HTML para cada produto retornado do banco
            dados.produtos.forEach(produto => {
                // Formata o valor numérico para o padrão brasileiro (R$ 0,00)
                const valorFormatado = parseFloat(produto.valor).toLocaleString('pt-BR', {
                    style: 'currency',
                    currency: 'BRL'
                });

                const card = document.createElement("div");
                card.className = "card-produto";
                card.innerHTML = `
                    <img src="${produto.imagem}" alt="${produto.categoria}">
                    <div class="card-info">
                        <span class="badge-categoria">${produto.categoria}</span>
                        <p class="card-descricao">${produto.descricao}</p>
                        <div class="card-valor">${valorFormatado}</div>
                    </div>
                `;
                containerProdutos.appendChild(card);
            });

        } catch (erro) {
            console.error("Erro ao carregar produtos:", erro);
            containerProdutos.innerHTML = "<p>Erro ao conectar com o servidor. Verifique se o XAMPP está ativo.</p>";
        }
    }

    // Escuta quando o usuário muda a opção no filtro
    selectFiltro.addEventListener("change", (evento) => {
        carregarProdutos(evento.target.value);
    });

    // Carrega todos os produtos assim que a página abre ("Todas" já vem selecionado)
    carregarProdutos("Todas");
});
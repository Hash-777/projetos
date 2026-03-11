// Função para adicionar um produto ao carrinho
function addToCart(productName, productPrice) {
    // Obtém o carrinho do localStorage ou cria um array vazio se não existir
    let cart = JSON.parse(localStorage.getItem('cart')) || [];

    // Adiciona um novo item ao carrinho
    cart.push({ name: productName, price: productPrice });

    // Atualiza o localStorage com o novo carrinho
    localStorage.setItem('cart', JSON.stringify(cart));
}


// Função que executa quando a página carrega
window.onload = function() {
    // Obtém o carrinho salvo no localStorage ou cria um array vazio
    let cart = JSON.parse(localStorage.getItem('cart')) || [];

    // Seleciona o container onde os itens serão exibidos
    const cartItemsContainer = document.getElementById('cart-items');
    
    // Verifica se o carrinho está vazio e exibe uma mensagem caso esteja
    if (cart.length === 0) {
        cartItemsContainer.innerHTML = '<p>O carrinho está vazio.</p>';
    } else {
        // Percorre cada item do carrinho e exibe na página
        cart.forEach(item => {
            const itemElement = document.createElement('p');
            itemElement.textContent = `${item.name} - R$ ${item.price}`;
            cartItemsContainer.appendChild(itemElement);
        });
    }


    // Adiciona evento ao botão "Limpar Carrinho"
    document.getElementById('clear-cart').addEventListener('click', function() {
        // Remove o carrinho do localStorage
        localStorage.removeItem('cart');
        
        // Atualiza a interface para mostrar que o carrinho está vazio
        cartItemsContainer.innerHTML = '<p>O carrinho está vazio.</p>';
    });


    // Adiciona evento ao botão "Finalizar Compra"
    document.getElementById('checkout').addEventListener('click', function() {
        // Se o carrinho estiver vazio, exibe um alerta
        if (cart.length === 0) {
            alert('Seu carrinho está vazio!');
        } else {
            // Exibe uma mensagem de sucesso e limpa o carrinho
            alert('Compra finalizada com sucesso!');
            localStorage.removeItem('cart');
            cartItemsContainer.innerHTML = '<p>O carrinho está vazio.</p>';
        }
    });
};

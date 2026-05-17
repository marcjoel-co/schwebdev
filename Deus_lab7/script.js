const inventoryManager = {
    products: [
        { id: 1, name: 'Laptop', price: 999.99, stock: 10 },
        { id: 2, name: 'Smartphone', price: 499.99, stock: 20 },
        { id: 3, name: 'Headphones', price: 199.99, stock: 15 },
        { id: 4, name: 'Monitor', price: 250.00, stock: 8 },
        { id: 5, name: 'Keyboard', price: 45.50, stock: 0 }
    ],

    addProduct: function(name, price, stock) {
        const newProduct = {
            id: this.products.length + 1,
            name: name,
            price: parseFloat(price), 
            stock: parseInt(stock, 10)
        };

        this.products.push(newProduct);
        
        this.renderTable();
    },

    renderTable: function() {
        const tableBody = document.getElementById('tableBody');
        tableBody.innerHTML = ''; 

   
        this.products.forEach(item => {
            const stockDisplay = item.stock > 0 ? item.stock : 'Out of Stock';
            const stockClass = item.stock === 0 ? 'out-of-stock' : '';
            
            const row = `
                <tr>
                    <td>${item.id}</td>
                    <td>${item.name}</td>
                    <td>$${item.price.toFixed(2)}</td>
                    <td class="${stockClass}">${stockDisplay}</td>
                </tr>
            `;
            tableBody.innerHTML += row;
        });
    }
};


inventoryManager.renderTable();

const form = document.getElementById('productForm');
form.addEventListener('submit', function(event) {
    event.preventDefault(); 

    const nameInput = document.getElementById('name').value;
    const priceInput = document.getElementById('price').value;
    const stockInput = document.getElementById('stock').value;

    inventoryManager.addProduct(nameInput, priceInput, stockInput);

    form.reset();
});
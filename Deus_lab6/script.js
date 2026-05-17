
let inventory = [
    { id: 1, name: 'Laptop', price: 999.99, stock: 10 },
    { id: 2, name: 'Smartphone', price: 499.99, stock: 20 },
    { id: 3, name: 'Headphones', price: 199.99, stock: 15 }
];

function renderTable() {
    const tableBody = document.getElementById('tableBody');
    tableBody.innerHTML = '';

    
    
    inventory.forEach( item => {
        const stockDisplay = item.stock > 0 ? item.stock : 'Out of Stock';
        const stockClass = item.stock === 0 ? 'out-of-stock' : '';
        const row = `
        <tr>
            <td>${item.id}</td>
            <td>${item.name}</td>
            <td>${item.price}</td>
            <td class="${stockClass}">${stockDisplay}</td>
        </tr>
        `;
        tableBody.innerHTML += row;
    });
}

renderTable();

const form = document.getElementById('productForm');
form.addEventListener('submit', function(event){
    event.preventDefault();

    const name = document.getElementById('name').value;

    const price = parseFloat(document.getElementById('price').value);
    const stock = parseInt(document.getElementById('stock').value, 10); 
    const newItem = {
        id: inventory.length + 1,
        name: name,
        price: price,
        stock: stock
    };

    inventory.push(newItem);
    renderTable();
    form.reset();
})
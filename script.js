const search = document.getElementById('search');
const category = document.getElementById('category');
const compatibleOnly = document.getElementById('compatible-only');
const sort = document.getElementById('sort');
const container = document.getElementById('products');
const products = Array.from(container.children);

function showProducts() {
    const keyword = search.value.toLowerCase();
    let count = 0;

    products.sort(function(a, b) {
        if (sort.value === 'low') return Number(a.dataset.price) - Number(b.dataset.price);
        if (sort.value === 'high') return Number(b.dataset.price) - Number(a.dataset.price);
        return Number(a.dataset.id) - Number(b.dataset.id);
    });

    for (const product of products) {
        const matchesName = product.dataset.name.toLowerCase().includes(keyword);
        const matchesCategory = category.value === '' || product.dataset.category === category.value;
        const matchesBuild = !compatibleOnly.checked || product.dataset.compatible === 'yes';
        product.hidden = !(matchesName && matchesCategory && matchesBuild);
        if (!product.hidden) count++;
        container.appendChild(product);
    }
    document.getElementById('no-results').hidden = count !== 0;
    document.getElementById('result-count').textContent = count + (count === 1 ? ' product' : ' products');
    for (const link of document.querySelectorAll('.category-link')) {
        const value = new URL(link.href).searchParams.get('category') || '';
        link.classList.toggle('active', value === category.value);
    }
}

search.addEventListener('input', showProducts);
category.addEventListener('change', showProducts);
sort.addEventListener('change', showProducts);
compatibleOnly.addEventListener('change', showProducts);
showProducts();

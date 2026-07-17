const productUrl = './data/products.json';

const elements = {
  search: document.getElementById('product-search'),
  category: document.getElementById('category-filter'),
  grid: document.getElementById('product-grid'),
  loading: document.getElementById('product-loading'),
};

let products = [];

function createProductCard(product) {
  const card = document.createElement('article');
  card.className = 'product-card';
  card.innerHTML = `
    <h3>${product.name}</h3>
    <div class="tag">${product.category}</div>
    <p>${product.description}</p>
    <p><strong>Price:</strong> ${product.price}</p>
  `;
  return card;
}

function populateCategoryOptions(items) {
  const categories = ['all', ...new Set(items.map((item) => item.category))];
  elements.category.innerHTML = categories
    .map((category) => `
      <option value="${category}">${category === 'all' ? 'All categories' : category}</option>
    `)
    .join('');
}

function renderProducts(list) {
  if (!list.length) {
    elements.grid.innerHTML = '<p>No matching products were found.</p>';
    return;
  }

  elements.grid.innerHTML = '';
  list.forEach((product) => {
    elements.grid.appendChild(createProductCard(product));
  });
}

function filterProducts() {
  const query = elements.search.value.trim().toLowerCase();
  const category = elements.category.value;

  const filtered = products.filter((product) => {
    const matchesQuery = [product.name, product.description, product.tags.join(' ')].join(' ').toLowerCase().includes(query);
    const matchesCategory = category === 'all' || product.category === category;
    return matchesQuery && matchesCategory;
  });

  renderProducts(filtered);
}

async function loadProducts() {
  try {
    const response = await fetch(productUrl);
    if (!response.ok) {
      throw new Error(`Failed to load products: ${response.status}`);
    }

    products = await response.json();
    populateCategoryOptions(products);
    renderProducts(products);
    elements.loading.style.display = 'none';
  } catch (error) {
    elements.loading.textContent = 'Unable to load products. Please try again later.';
    console.error(error);
  }
}

if (elements.search && elements.category) {
  elements.search.addEventListener('input', filterProducts);
  elements.category.addEventListener('change', filterProducts);
}

loadProducts();

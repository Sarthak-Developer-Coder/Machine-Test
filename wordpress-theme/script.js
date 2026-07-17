const productUrl = (typeof nexoraData !== 'undefined' && nexoraData.restUrl)
  ? nexoraData.restUrl
  : './data/products.json';

const elements = {
  search: document.getElementById('product-search'),
  category: document.getElementById('category-filter'),
  grid: document.querySelector('.product-grid') || document.getElementById('product-grid'),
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
  if (!elements.grid) {
    return;
  }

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
    const text = [product.name, product.description, product.tags.join(' ')].join(' ').toLowerCase();
    const matchesQuery = text.includes(query);
    const matchesCategory = category === 'all' || product.category === category;
    return matchesQuery && matchesCategory;
  });

  renderProducts(filtered);
}

async function fetchProductData() {
  try {
    const response = await fetch(productUrl);
    if (!response.ok) {
      throw new Error('Unable to fetch product data');
    }

    products = await response.json();
    populateCategoryOptions(products);
    renderProducts(products);
    if (elements.loading) {
      elements.loading.style.display = 'none';
    }
  } catch (error) {
    if (elements.loading) {
      elements.loading.textContent = 'Unable to load products. Please try again later.';
    }
    console.error(error);
  }
}

if (elements.search && elements.category) {
  elements.search.addEventListener('input', filterProducts);
  elements.category.addEventListener('change', filterProducts);
}

fetchProductData();

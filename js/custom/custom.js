'use strict';

const API_BASE = 'http://localhost:85/wordpress/wp-json/brandon/v1/';
const loadMoreButton = document.querySelector('.category__load-more');
const CASHED_KEY = 'categories_key';
let currentPage = 1;
let currentCategory = 'all'

async function fetchAndRender(endpoint, listSelector, templateId, renderCallback, getParams) {
  const list = document.querySelector(listSelector);
  const template = document.querySelector(templateId);

  if(!template) return;

  if(endpoint === 'categories' && localStorage.getItem(CASHED_KEY)) {
    const categories = JSON.parse(localStorage.getItem(CASHED_KEY));
    renderCategories(list, template, categories);

    return;
  }

  try {
    const response = await fetch(`${API_BASE}${endpoint}?${getParams}`);

    if(!response.ok) {
      throw new Error(`HTTP ${response.status}`);
    }

    const { items, pages, current_page } = await response.json();

    if(endpoint == 'portfolio') {
      current_page >= pages ? loadMoreButton.style.display = 'none' : loadMoreButton.style.display = 'block';
    } else {
      localStorage.setItem(CASHED_KEY, JSON.stringify(items))
    }

    const fragment = document.createDocumentFragment();

    items.forEach((item) => {
      const clone = template.content.cloneNode(true);
      renderCallback(clone, item);
      fragment.appendChild(clone);
    })

    list.appendChild(fragment);
  } catch(error) {
    console.error(`Ошибка загрузки ${endpoint}:`, error);
  }
}

function renderCategory(clone, item) {
  const li = clone.querySelector('li');

  if(!li) return;
  li.textContent = item.name;
  li.setAttribute('data-slug', item.slug);
  li.setAttribute('data-filter', `${item.slug}`);
}

function renderPortfolio(clone, item) {
  const link = clone.querySelector('.card');
  if(!link) return;

  link.setAttribute('href', item.permalink);
  link.setAttribute('class', `single_item link ${item.tags[0]?.slug} col-md-4 col-sm-6 wow fadeInUp`)
  const image = link.querySelector('img');

  if(item.thumbnail) {
    image.setAttribute('src', item.thumbnail);
  } else {
    image.setAttribute('src', 'http://localhost:85/wordpress/wp-content/uploads/2026/03/no_photo.png');
  }

  image.setAttribute('alt', item.title)
}

function renderCategories(list, template, items) {
  const fragment = document.createDocumentFragment();
  items.forEach((item) => {
    const clone = template.content.cloneNode(true);
    renderCategory(clone, item);
    fragment.appendChild(clone);
  });
  list.appendChild(fragment);
}

function updatePage() {
  currentPage++;

  if(currentCategory === 'all') {
    fetchAndRender('portfolio', '.portfolio-list', '#portfolio-card', renderPortfolio, `per_page=6&page=${currentPage}`);
  } else {
    fetchAndRender('portfolio', '.portfolio-list', '#portfolio-card', renderPortfolio, `per_page=6&page=${currentPage}&tag_slug=${currentCategory}`);
  }
}

document.addEventListener('DOMContentLoaded', () => {
  fetchAndRender('categories', '.portfolio_filter-list', '#category-card', renderCategory);

  fetchAndRender('portfolio', '.portfolio-list', '#portfolio-card', renderPortfolio, `per_page=6&page=${currentPage}`);

  loadMoreButton.addEventListener('click', updatePage)

  const filterList = document.querySelector('#portfolio-list');

  const observer = new MutationObserver((mutations) => {
    mutations.forEach((mutation) => {
      if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
        const target = mutation.target;
        if (target.classList.contains('select-cat')) {
          const portfolio = document.querySelector('.portfolio-list');

          if(currentCategory !== target.getAttribute('data-filter')) {
            currentCategory = target.getAttribute('data-filter');
            currentPage = 1;
            portfolio.innerHTML = '';
          }

          if(currentCategory === 'all') {
            fetchAndRender('portfolio', '.portfolio-list', '#portfolio-card', renderPortfolio, `per_page=6&page=${currentPage}`);
          } else {
            fetchAndRender('portfolio', '.portfolio-list', '#portfolio-card', renderPortfolio, `per_page=6&page=${currentPage}&tag_slug=${currentCategory}`);
          }
        }
      }
    });
  })

  observer.observe(filterList,
    {
      subtree: true,
      attributes: true,
      attributeFilter: ['class']
    }
  );
})


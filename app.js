(() => {
  const products = window.TOO_GRAPHIC_PRODUCTS || [];
  const grid = document.querySelector("#product-grid");
  const empty = document.querySelector("#empty-store");
  const tabs = [...document.querySelectorAll(".mood-tab")];
  const bagPanel = document.querySelector(".bag-panel");
  const scrim = document.querySelector(".bag-scrim");
  const bagContent = document.querySelector(".bag-content");
  const bagCount = document.querySelector(".bag-count");
  let bag = [];
  try { bag = JSON.parse(localStorage.getItem("tg4u-bag") || "[]"); } catch {}

  const money = amount => new Intl.NumberFormat("en-US", { style:"currency", currency:"USD" }).format(amount);
  function renderProducts(filter = "all") {
    const shown = products.filter(item => filter === "all" || item.category === filter);
    empty.hidden = products.length > 0;
    grid.innerHTML = shown.map(item => `
      <article class="product-card">
        <a class="product-image" href="${item.checkoutUrl || "#shop"}" aria-label="View ${item.name}">
          ${item.image ? `<img src="${item.image}" alt="${item.alt || item.name}" loading="lazy">` : `<span class="product-art">${item.art || item.name}</span>`}
          ${item.tag ? `<span class="product-tag">${item.tag}</span>` : ""}
        </a>
        <div class="product-meta"><div><p>${item.name}</p><p class="product-type">${item.type || "Graphic tee"}</p></div><span>${money(item.price)}</span></div>
        <button class="product-buy" data-add="${item.id}" type="button">Add to bag +</button>
      </article>`).join("");
    grid.querySelectorAll("[data-add]").forEach(button => button.addEventListener("click", () => addToBag(button.dataset.add)));
  }
  function updateBag() {
    bagCount.textContent = bag.reduce((total, item) => total + item.quantity, 0);
    localStorage.setItem("tg4u-bag", JSON.stringify(bag));
    if (!bag.length) {
      bagContent.innerHTML = "<p>Your bag is taking a little breather.</p><a class='button button-dark' href='#shop'>Keep browsing <span aria-hidden='true'>↘</span></a>";
      return;
    }
    bagContent.innerHTML = bag.map(line => {
      const product = products.find(item => item.id === line.id);
      if (!product) return "";
      const checkout = product.checkoutUrl
        ? `<a class="button button-dark" href="${product.checkoutUrl}" target="_blank" rel="noopener noreferrer">Buy this item <span aria-hidden="true">↗</span></a>`
        : "<p>Checkout link coming soon for this item.</p>";
      return `<div class="bag-line"><p><strong>${product.name}</strong> × ${line.quantity}<br>${money(product.price * line.quantity)}</p>${checkout}</div>`;
    }).join("");
  }
  function addToBag(id) {
    const line = bag.find(item => item.id === id);
    line ? line.quantity++ : bag.push({ id, quantity:1 });
    updateBag();
    openBag();
  }
  function openBag() {
    bagPanel.classList.add("is-open");
    bagPanel.setAttribute("aria-hidden", "false");
    scrim.hidden = false;
    document.body.style.overflow = "hidden";
    document.querySelector(".bag-close").focus();
  }
  function closeBag() {
    bagPanel.classList.remove("is-open");
    bagPanel.setAttribute("aria-hidden", "true");
    scrim.hidden = true;
    document.body.style.overflow = "";
    document.querySelector(".bag-button").focus();
  }
  tabs.forEach(tab => tab.addEventListener("click", () => {
    tabs.forEach(item => { item.classList.toggle("is-active", item === tab); item.setAttribute("aria-pressed", item === tab ? "true" : "false"); });
    renderProducts(tab.dataset.filter);
  }));
  document.querySelector(".bag-button").addEventListener("click", openBag);
  document.querySelector(".bag-close").addEventListener("click", closeBag);
  scrim.addEventListener("click", closeBag);
  document.addEventListener("keydown", event => { if (event.key === "Escape" && bagPanel.classList.contains("is-open")) closeBag(); });
  const menuButton = document.querySelector(".menu-toggle");
  const nav = document.querySelector(".primary-nav");
  menuButton.addEventListener("click", () => {
    const open = menuButton.getAttribute("aria-expanded") !== "true";
    menuButton.setAttribute("aria-expanded", String(open));
    menuButton.setAttribute("aria-label", open ? "Close menu" : "Open menu");
    nav.classList.toggle("is-open", open);
  });
  nav.querySelectorAll("a").forEach(link => link.addEventListener("click", () => {
    nav.classList.remove("is-open");
    menuButton.setAttribute("aria-expanded", "false");
    menuButton.setAttribute("aria-label", "Open menu");
  }));
  document.querySelector("#year").textContent = new Date().getFullYear();
  renderProducts();
  updateBag();
})();
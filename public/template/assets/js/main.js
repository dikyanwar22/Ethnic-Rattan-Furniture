/* ==========================================================================
   Ethnic Rattan Furniture — Main Script
   ========================================================================== */

(function () {
  "use strict";

  /* ------------------------------------------------------------------------
     Data produk
     ------------------------------------------------------------------------ */
  const PRODUCTS = window.ETHNIC_PRODUCTS || [];

  const WA_NUMBER = window.ETHNIC_WA || "6289514760700";
  const PER_PAGE = 6;
  const VALID_CATEGORIES = window.ETHNIC_CATEGORIES || ["kursi", "meja", "lemari", "lainnya"];

  const waLink = (message) =>
    `https://wa.me/${WA_NUMBER}?text=${encodeURIComponent(message)}`;

  const normalize = (value) =>
    value
      .toLowerCase()
      .normalize("NFD")
      .replace(/[\u0300-\u036f]/g, "");

  /* ------------------------------------------------------------------------
     Katalog (hanya aktif di katalog.html)
     ------------------------------------------------------------------------ */
  const initCatalog = () => {
    const grid = document.getElementById("productGrid");
    if (!grid) return;

    const resultCount = document.getElementById("resultCount");
    const emptyState = document.getElementById("catalogEmpty");
    const pagination = document.getElementById("pagination");
    const paginationNav = document.querySelector(".catalog-pagination");
    const searchInput = document.getElementById("productSearch");
    const clearSearch = document.getElementById("clearSearch");
    const filters = document.getElementById("categoryFilters");
    const resetFilters = document.getElementById("resetFilters");

    if (
      !resultCount ||
      !emptyState ||
      !pagination ||
      !paginationNav ||
      !searchInput ||
      !clearSearch ||
      !filters ||
      !resetFilters
    ) {
      return;
    }

    const categoryButtons = Array.from(filters.querySelectorAll(".filter-chip"));

    const state = {
      query: "",
      category: "all",
      page: 1
    };

    // Dukung tautan seperti katalog.html?kategori=kursi
    const params = new URLSearchParams(window.location.search);
    const requestedCategory = (params.get("kategori") || "").toLowerCase();
    if (VALID_CATEGORIES.includes(requestedCategory)) {
      state.category = requestedCategory;
    }

    const requestedQuery = params.get("q");
    if (requestedQuery) {
      state.query = requestedQuery;
      searchInput.value = requestedQuery;
      clearSearch.hidden = false;
    }

    categoryButtons.forEach((button) => {
      const isActive = button.dataset.category === state.category;
      button.classList.toggle("active", isActive);
      button.setAttribute("aria-pressed", String(isActive));
    });

    const getFilteredProducts = () => {
      const query = normalize(state.query.trim());

      return PRODUCTS.filter((product) => {
        const inCategory =
          state.category === "all" || product.category === state.category;
        if (!inCategory) return false;
        if (!query) return true;

        const haystack = normalize(
          `${product.name} ${product.desc} ${product.categoryLabel} ${product.keywords}`
        );
        return query.split(/\s+/).every((word) => haystack.includes(word));
      });
    };

    const productCard = (product) => `
      <div class="col-sm-6 col-lg-4">
        <article class="product-card">
          <div class="product-media">
            <img src="${product.image}" alt="${product.alt}" width="1200" height="900" loading="lazy">
            <span class="product-badge">${product.categoryLabel}</span>
            <button type="button" class="product-quick" data-product="${product.id}" aria-label="Lihat detail ${product.name}">
              <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
            </button>
          </div>
          <div class="product-body">
            <p class="product-cat">${product.categoryLabel}</p>
            <h3 class="mb-0">
              <button type="button" class="product-name" data-product="${product.id}">${product.name}</button>
            </h3>
            <p class="product-desc">${product.desc}</p>
            <div class="product-footer">
              <span class="product-made"><i class="bi bi-hand-thumbs-up me-1" aria-hidden="true"></i>Handmade</span>
              <button type="button" class="product-detail" data-product="${product.id}">
                Detail <i class="bi bi-arrow-right" aria-hidden="true"></i>
              </button>
            </div>
          </div>
        </article>
      </div>
    `;

    const renderPagination = (totalPages) => {
      if (totalPages <= 1) {
        paginationNav.classList.add("d-none");
        pagination.innerHTML = "";
        return;
      }

      paginationNav.classList.remove("d-none");

      const pages = [];
      for (let page = 1; page <= totalPages; page += 1) {
        pages.push(`
          <li class="page-item ${page === state.page ? "active" : ""}">
            <button type="button" class="page-link" data-page="${page}" ${page === state.page ? 'aria-current="page"' : ""} aria-label="Halaman ${page}">
              ${page}
            </button>
          </li>
        `);
      }

      pagination.innerHTML = `
        <li class="page-item ${state.page === 1 ? "disabled" : ""}">
          <button type="button" class="page-link page-arrow" data-page="${state.page - 1}" aria-label="Halaman sebelumnya">
            <i class="bi bi-chevron-left" aria-hidden="true"></i>
          </button>
        </li>
        ${pages.join("")}
        <li class="page-item ${state.page === totalPages ? "disabled" : ""}">
          <button type="button" class="page-link page-arrow" data-page="${state.page + 1}" aria-label="Halaman berikutnya">
            <i class="bi bi-chevron-right" aria-hidden="true"></i>
          </button>
        </li>
      `;
    };

    const renderProducts = () => {
      const products = getFilteredProducts();
      const total = products.length;
      const totalPages = Math.max(1, Math.ceil(total / PER_PAGE));

      if (state.page > totalPages) state.page = totalPages;

      const start = (state.page - 1) * PER_PAGE;
      const visible = products.slice(start, start + PER_PAGE);

      grid.innerHTML = visible.map(productCard).join("");
      grid.classList.toggle("d-none", total === 0);
      emptyState.classList.toggle("d-none", total !== 0);

      if (total === 0) {
        resultCount.textContent = "Tidak ada produk yang cocok dengan pencarian.";
      } else {
        resultCount.textContent = `Menampilkan ${start + 1}–${start + visible.length} dari ${total} produk`;
      }

      renderPagination(totalPages);
    };

    const setCategory = (category) => {
      state.category = category;
      state.page = 1;

      categoryButtons.forEach((button) => {
        const isActive = button.dataset.category === category;
        button.classList.toggle("active", isActive);
        button.setAttribute("aria-pressed", String(isActive));
      });

      renderProducts();
    };

    const scrollToCatalog = () => {
      const catalog = document.getElementById("katalog");
      if (catalog) {
        catalog.scrollIntoView({ behavior: "smooth", block: "start" });
      }
    };

    // Modal produk
    const modalElement = document.getElementById("productModal");
    const productModal = modalElement ? new bootstrap.Modal(modalElement) : null;

    const openProduct = (id) => {
      const product = PRODUCTS.find((item) => item.id === Number(id));
      if (!product || !productModal) return;

      document.getElementById("modalImage").src = product.image;
      document.getElementById("modalImage").alt = product.alt;
      document.getElementById("modalCategory").textContent = product.categoryLabel;
      document.getElementById("productModalTitle").textContent = product.name;
      document.getElementById("modalDesc").textContent = product.desc;

      document.getElementById("modalSpecs").innerHTML = Object.entries(product.specs)
        .map(
          ([label, value]) =>
            `<li><strong>${label}</strong><span>${value}</span></li>`
        )
        .join("");

      document.getElementById("modalWa").href = waLink(
        `Halo Ethnic Rattan Furniture, saya tertarik dengan ${product.name} (kategori: ${product.categoryLabel}). Boleh minta informasi harga, ukuran, dan estimasi pengerjaannya? Terima kasih.`
      );

      productModal.show();
    };

    // Event katalog
    searchInput.addEventListener("input", (event) => {
      state.query = event.target.value;
      state.page = 1;
      clearSearch.hidden = state.query.length === 0;
      renderProducts();
    });

    clearSearch.addEventListener("click", () => {
      state.query = "";
      searchInput.value = "";
      clearSearch.hidden = true;
      state.page = 1;
      renderProducts();
      searchInput.focus();
    });

    filters.addEventListener("click", (event) => {
      const button = event.target.closest("[data-category]");
      if (!button) return;
      setCategory(button.dataset.category);
    });

    pagination.addEventListener("click", (event) => {
      const button = event.target.closest("[data-page]");
      if (!button) return;

      const pageItem = button.closest(".page-item");
      if (!pageItem || pageItem.classList.contains("disabled")) return;

      const page = Number(button.dataset.page);
      if (Number.isNaN(page) || page < 1) return;

      state.page = page;
      renderProducts();
      scrollToCatalog();
    });

    resetFilters.addEventListener("click", () => {
      state.query = "";
      state.page = 1;
      searchInput.value = "";
      clearSearch.hidden = true;
      setCategory("all");
      searchInput.focus();
    });

    grid.addEventListener("click", (event) => {
      const trigger = event.target.closest("[data-product]");
      if (!trigger) return;
      openProduct(trigger.dataset.product);
    });

    renderProducts();
  };

  /* ------------------------------------------------------------------------
     Navigasi & tombol kembali ke atas
     ------------------------------------------------------------------------ */
  const initNavigation = () => {
    const navbar = document.getElementById("mainNav");
    const backToTop = document.getElementById("backToTop");
    const navMenu = document.getElementById("navMenu");

    const updateScrollUi = () => {
      const scrollY = window.scrollY;
      if (navbar) navbar.classList.toggle("scrolled", scrollY > 8);
      if (backToTop) backToTop.classList.toggle("show", scrollY > 480);
    };

    let ticking = false;
    window.addEventListener(
      "scroll",
      () => {
        if (ticking) return;
        ticking = true;
        window.requestAnimationFrame(() => {
          updateScrollUi();
          ticking = false;
        });
      },
      { passive: true }
    );

    updateScrollUi();

    if (backToTop) {
      backToTop.addEventListener("click", () => {
        window.scrollTo({ top: 0, behavior: "smooth" });
      });
    }

    // Tutup menu mobile setelah memilih tautan
    if (navMenu) {
      navMenu.querySelectorAll(".nav-link").forEach((link) => {
        link.addEventListener("click", () => {
          if (navMenu.classList.contains("show")) {
            bootstrap.Collapse.getOrCreateInstance(navMenu).hide();
          }
        });
      });
    }
  };

  /* ------------------------------------------------------------------------
     Reveal on scroll
     ------------------------------------------------------------------------ */
  const initReveal = () => {
    const revealItems = document.querySelectorAll(".reveal");
    if (!revealItems.length) return;

    if ("IntersectionObserver" in window) {
      const revealObserver = new IntersectionObserver(
        (entries, observer) => {
          entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add("is-visible");
            observer.unobserve(entry.target);
          });
        },
        { threshold: 0.12, rootMargin: "0px 0px -40px 0px" }
      );

      revealItems.forEach((item) => revealObserver.observe(item));
    } else {
      revealItems.forEach((item) => item.classList.add("is-visible"));
    }
  };

  /* ------------------------------------------------------------------------
     Form pertanyaan → WhatsApp (halaman alamat)
     ------------------------------------------------------------------------ */
  const initInquiryForm = () => {
    const form = document.getElementById("inquiryForm");
    const feedback = document.getElementById("formFeedback");
    if (!form) return;

    form.addEventListener("submit", (event) => {
      event.preventDefault();
      event.stopPropagation();
      form.classList.add("was-validated");

      if (!form.checkValidity()) {
        const firstInvalid = form.querySelector(":invalid");
        if (firstInvalid) firstInvalid.focus();
        return;
      }

      const data = new FormData(form);
      const name = String(data.get("nama") || "").trim();
      const phone = String(data.get("whatsapp") || "").trim();
      const category = String(data.get("kategori") || "").trim();
      const message = String(data.get("pesan") || "").trim();

      const text = [
        "Halo Ethnic Rattan Furniture,",
        "",
        `Nama: ${name}`,
        `No. WhatsApp: ${phone}`,
        `Kategori: ${category}`,
        `Pertanyaan: ${message}`,
        "",
        "Mohon dibantu ya. Terima kasih."
      ].join("\n");

      const link = waLink(text);

      if (feedback) {
        feedback.innerHTML = `
          <div class="alert alert-success">
            <i class="bi bi-check-circle me-1"></i>
            Pesan Anda sudah disiapkan. Jika WhatsApp tidak terbuka otomatis,
            <a href="${link}" target="_blank" rel="noopener" class="alert-link">klik di sini</a>.
          </div>
        `;
      }

      window.open(link, "_blank", "noopener");

      form.reset();
      form.classList.remove("was-validated");
      form.querySelectorAll(".form-control, .form-select").forEach((field) => {
        field.classList.remove("is-invalid");
      });

      window.setTimeout(() => {
        if (feedback) feedback.innerHTML = "";
      }, 10000);
    });
  };

  /* ------------------------------------------------------------------------
     Tahun berjalan
     ------------------------------------------------------------------------ */
  const initYear = () => {
    const year = document.getElementById("year");
    if (year) year.textContent = String(new Date().getFullYear());
  };

  /* ------------------------------------------------------------------------
     Jalankan
     ------------------------------------------------------------------------ */
  initCatalog();
  initNavigation();
  initReveal();
  initInquiryForm();
  initYear();
})();


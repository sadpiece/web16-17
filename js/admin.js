function openAdminTab(tabId, clickedButton) {
  const targetPanel = document.getElementById(tabId);
  if (!targetPanel) return;

  const panels = document.getElementsByClassName("admin-panel");
  const buttons = document.getElementsByClassName("tab-btn");

  for (let i = 0; i < panels.length; i++) {
    panels[i].classList.remove("active");
  }

  for (let i = 0; i < buttons.length; i++) {
    buttons[i].classList.remove("active");
  }

  targetPanel.classList.add("active");

  const activeBtn = clickedButton || document.querySelector(`.tab-btn[data-tab="${tabId}"]`);
  if (activeBtn) {
    activeBtn.classList.add("active");
  }
}

function activateTabFromHash() {
  let tabId = window.location.hash.replace("#", "").trim();
  if (!tabId) return;

  if (!tabId.startsWith("tab-")) {
    tabId = "tab-" + tabId;
  }

  openAdminTab(tabId);
}

document.addEventListener("DOMContentLoaded", activateTabFromHash);
window.addEventListener("hashchange", activateTabFromHash);

function validateCategoryForm() {
  const categoryNameInput = document.getElementById("categoryName");
  const categoryNameError = document.getElementById("categoryNameError");

  if (!categoryNameInput || !categoryNameError) {
    return true;
  }

  categoryNameError.textContent = "";

  if (categoryNameInput.value.trim().length < 2) {
    categoryNameError.textContent = "Введіть назву категорії (мінімум 2 символи).";
    return false;
  }

  return true;
}

function validateProductForm(isEdit = false) {
  const errorIds = [
    "productNameError",
    "productBrandError",
    "productCategoryIdError",
    "productPriceError",
    "productDescError",
    "productImageError"
  ];

  for (let i = 0; i < errorIds.length; i++) {
    const errorEl = document.getElementById(errorIds[i]);
    if (errorEl) {
      errorEl.textContent = "";
    }
  }

  const name = document.getElementById("productName").value.trim();
  const brand = document.getElementById("productBrand").value.trim();
  const categoryId = document.getElementById("productCategoryId").value;
  const priceText = document.getElementById("productPrice").value.trim();
  const priceNum = Number(priceText);
  const desc = document.getElementById("productDesc").value.trim();
  const imageInput = document.getElementById("productImage");

  let isValid = true;

  if (name.length < 2) {
    document.getElementById("productNameError").textContent = "Введіть назву товару (мінімум 2 символи).";
    isValid = false;
  }

  if (brand.length < 2) {
    document.getElementById("productBrandError").textContent = "Введіть виробника (мінімум 2 символи).";
    isValid = false;
  }

  if (categoryId === "") {
    document.getElementById("productCategoryIdError").textContent = "Оберіть категорію зі списку.";
    isValid = false;
  }

  if (priceText === "" || Number.isNaN(priceNum) || priceNum <= 0) {
    document.getElementById("productPriceError").textContent = "Введіть коректну ціну (більше 0).";
    isValid = false;
  }

  if (desc.length < 5) {
    document.getElementById("productDescError").textContent = "Додайте короткий опис (мінімум 5 символів).";
    isValid = false;
  }

  if (imageInput) {
    const maxBytes = 5 * 1024 * 1024;

    if (!isEdit && imageInput.files.length === 0) {
      document.getElementById("productImageError").textContent = "Оберіть фото товару.";
      isValid = false;
    } else if (imageInput.files.length > 0) {
      const file = imageInput.files[0];

      if (!file.type.startsWith("image/")) {
        document.getElementById("productImageError").textContent = "Можна завантажувати лише зображення.";
        isValid = false;
      } else if (file.size > maxBytes) {
        document.getElementById("productImageError").textContent = "Розмір зображення не повинен перевищувати 5 Мбайт.";
        isValid = false;
      }
    }
  }

  return isValid;
}

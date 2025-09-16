document.addEventListener("DOMContentLoaded", () => {
    const cartIcon = document.getElementById("cart-icon");
    const miniCart = document.getElementById("mini-cart");

    // Nếu không tìm thấy phần tử thì không làm gì cả
    if (!cartIcon || !miniCart) return;

    // Toggle mini-cart khi click icon
    cartIcon.addEventListener("click", () => {
        miniCart.classList.toggle("hidden");
    });

    // Ẩn mini-cart nếu click ra ngoài
    document.addEventListener("click", /** @param {MouseEvent} e */ function (e) {
        const target = /** @type {HTMLElement} */ (e.target);
        if (!cartIcon.contains(target) && !miniCart.contains(target)) {
            miniCart.classList.add("hidden");
        }
    });
});


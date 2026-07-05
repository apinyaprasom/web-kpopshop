// script.ts
// ---------- types ----------
type Category = "KPOP" | "TPOP";
type Product = {
    id: number;
    name: string;
    price: number;
    category: Category;
    img?: string; // optional, ถ้าไม่มีจะใช้ placeholder
};
type CartItem = {
    productId: number;
    qty: number;
};

// ---------- mock product list (20 items) ----------
const products: Product[] = [
    // KPOP 10
    { id: 1, name: "BTS - Proof", price: 1200, category: "KPOP", img: "images/1.jpg" },
    { id: 2, name: "BLACKPINK - Born Pink", price: 1100, category: "KPOP", img: "images/2.jpg" },
    { id: 3, name: "EXO - EXIST", price: 1050, category: "KPOP", img: "images/3.jpg" },
    { id: 4, name: "SEVENTEEN - Face The Sun", price: 1150, category: "KPOP", img: "images/4.jpg" },
    { id: 5, name: "NCT 127 - Sticker", price: 1090, category: "KPOP", img: "images/5.jpg" },
    { id: 6, name: "NCT DREAM - Glitch Mode", price: 1020, category: "KPOP", img: "images/6.jpg" },
    { id: 7, name: "Stray Kids - MAXIDENT", price: 1120, category: "KPOP", img: "images/7.jpg" },
    { id: 8, name: "TXT - The Name Chapter", price: 1080, category: "KPOP", img: "images/8.jpg" },
    { id: 9, name: "ATEEZ - The World EP", price: 990, category: "KPOP", img: "images/9.jpg" },
    { id: 10, name: "TWICE - Ready To Be", price: 980, category: "KPOP", img: "images/10.jpg" },

    // TPOP 10
    { id: 11, name: "4EVE - Love Myself", price: 850, category: "TPOP", img: "images/11.jpg" },
    { id: 12, name: "TRINITY - 555", price: 890, category: "TPOP", img: "images/12.jpg" },
    { id: 13, name: "PiXXiE - Butterfly", price: 750, category: "TPOP", img: "images/13.jpg" },
    { id: 14, name: "Pretzelle - Ready Or Not", price: 720, category: "TPOP", img: "images/14.jpg" },
    { id: 15, name: "SIZZY - Classy", price: 770, category: "TPOP", img: "images/15.jpg" },
    { id: 16, name: "PERSES - My Time", price: 810, category: "TPOP", img: "images/16.jpg" },
    { id: 17, name: "bamm - First Album", price: 690, category: "TPOP", img: "images/17.jpg" },
    { id: 18, name: "ATLAS - Your Planet", price: 790, category: "TPOP", img: "images/18.jpg" },
    { id: 19, name: "LYKN - Like You", price: 730, category: "TPOP", img: "images/19.jpg" },
    { id: 20, name: "DVI - Debut", price: 700, category: "TPOP", img: "images/20.jpg" }
];

// ---------- state ----------
let cart: CartItem[] = [];

// ---------- helper ----------
function formatPrice(n: number): string {
    return n.toLocaleString("th-TH");
}
function getProductById(id: number): Product | undefined {
    return products.find(p => p.id === id);
}
function getImageUrl(p: Product): string {
    // ถ้ามีไฟล์รูปในโฟลเดอร์ images ให้ใช้ ถ้าไม่มีก็ใช้ placeholder online
    if (p.img && p.img.trim()) {
        return p.img;
    }
    return `https://via.placeholder.com/400x300?text=${encodeURIComponent(p.name)}`;
}

// ---------- render products ----------
function renderProducts(list: Product[] = products) {
    const container = document.getElementById("product-list")!;
    container.innerHTML = "";
    list.forEach(p => {
        const card = document.createElement("div");
        card.className = "card";
        card.innerHTML = `
      <div class="imgwrap"><img src="${getImageUrl(p)}" alt="${p.name}" onerror="this.src='https://via.placeholder.com/400x300?text=No+Image'"></div>
      <div class="body">
        <h4>${p.name}</h4>
        <div class="price">฿${formatPrice(p.price)}</div>
        <div class="actions">
          <button class="btn detail" data-id="${p.id}">ดูสินค้า</button>
          <button class="btn add" data-id="${p.id}">เพิ่มลงตะกร้า</button>
        </div>
      </div>
    `;
        container.appendChild(card);
    });

    // attach listeners (event delegation would be another option)
    container.querySelectorAll(".btn.add").forEach(btn => {
        btn.addEventListener("click", (ev) => {
            const id = Number((ev.currentTarget as HTMLElement).getAttribute("data-id"));
            addToCartById(id);
        });
    });

    container.querySelectorAll(".btn.detail").forEach(btn => {
        btn.addEventListener("click", (ev) => {
            const id = Number((ev.currentTarget as HTMLElement).getAttribute("data-id"));
            showProductDetail(id);
        });
    });
}

// ---------- search & filter ----------
function applySearch(q: string) {
    const keyword = q.trim().toLowerCase();
    if (!keyword) {
        renderProducts(products);
        return;
    }
    const filtered = products.filter(p => p.name.toLowerCase().includes(keyword));
    renderProducts(filtered);
}
function filterCategory(cat: string) {
    if (cat === "ALL") {
        renderProducts(products);
    } else {
        renderProducts(products.filter(p => p.category === (cat as Category)));
    }
}

// ---------- cart ----------
function addToCartById(id: number) {
    const item = cart.find(ci => ci.productId === id);
    if (item) item.qty++;
    else cart.push({ productId: id, qty: 1 });
    updateCartCount();
    renderCartItems();
}
function removeFromCart(id: number) {
    cart = cart.filter(ci => ci.productId !== id);
    updateCartCount();
    renderCartItems();
}
function changeQty(id: number, delta: number) {
    const it = cart.find(ci => ci.productId === id);
    if (!it) return;
    it.qty = Math.max(1, it.qty + delta);
    updateCartCount();
    renderCartItems();
}
function updateCartCount() {
    const el = document.getElementById("cart-count")!;
    const total = cart.reduce((s, c) => s + c.qty, 0);
    el.textContent = String(total);
}
function getCartTotal(): number {
    return cart.reduce((sum, ci) => {
        const p = getProductById(ci.productId);
        return sum + (p ? p.price * ci.qty : 0);
    }, 0);
}
function renderCartItems() {
    const wrap = document.getElementById("cartItems")!;
    wrap.innerHTML = "";
    if (cart.length === 0) {
        wrap.innerHTML = "<p>ยังไม่มีสินค้าในตะกร้า</p>";
    } else {
        cart.forEach(ci => {
            const p = getProductById(ci.productId)!;
            const row = document.createElement("div");
            row.className = "cart-item";
            row.innerHTML = `
        <img src="${getImageUrl(p)}" alt="${p.name}" onerror="this.src='https://via.placeholder.com/80x80?text=No+Image'">
        <div style="flex:1;">
          <div style="font-weight:600">${p.name}</div>
          <div>฿${formatPrice(p.price)} x ${ci.qty} = ฿${formatPrice(p.price * ci.qty)}</div>
          <div class="qty-controls">
            <button class="small" data-act="dec" data-id="${p.id}">-</button>
            <button class="small" data-act="inc" data-id="${p.id}">+</button>
            <button class="small" data-act="del" data-id="${p.id}">ลบ</button>
          </div>
        </div>
      `;
            wrap.appendChild(row);
        });

        // attach qty listeners
        wrap.querySelectorAll(".small").forEach(b => {
            b.addEventListener("click", (ev) => {
                const btn = ev.currentTarget as HTMLElement;
                const act = btn.getAttribute("data-act");
                const id = Number(btn.getAttribute("data-id"));
                if (act === "dec") changeQty(id, -1);
                if (act === "inc") changeQty(id, +1);
                if (act === "del") removeFromCart(id);
            });
        });
    }

    (document.getElementById("cart-total") as HTMLElement).textContent = formatPrice(getCartTotal());
}

// ---------- product detail (simple) ----------
function showProductDetail(id: number) {
    const p = getProductById(id);
    if (!p) return alert("ไม่พบสินค้า");
    alert(`${p.name}\nราคา: ฿${formatPrice(p.price)}\nหมวด: ${p.category}`);
}

// ---------- init ----------
document.addEventListener("DOMContentLoaded", () => {
    renderProducts();
    updateCartCount();

    // search
    const searchInput = document.getElementById("searchInput") as HTMLInputElement;
    searchInput.addEventListener("input", () => applySearch(searchInput.value));
    document.getElementById("searchBtn")!.addEventListener("click", () => applySearch(searchInput.value));

    // categories
    document.querySelectorAll(".cat-btn").forEach(b => {
        b.addEventListener("click", (ev) => {
            const cat = (ev.currentTarget as HTMLElement).getAttribute("data-cat")!;
            filterCategory(cat);
        });
    });

    // cart toggle
    const cartToggle = document.getElementById("cartToggle")!;
    const cartPanel = document.getElementById("cartPanel")!;
    const closeCart = document.getElementById("closeCart")!;
    cartToggle.addEventListener("click", () => {
        cartPanel.classList.toggle("hidden");
        renderCartItems();
    });
    closeCart.addEventListener("click", () => cartPanel.classList.add("hidden"));

    // checkout mock
    document.getElementById("checkoutBtn")!.addEventListener("click", () => {
        if (cart.length === 0) return alert("ตะกร้าว่าง");
        const total = getCartTotal();
        alert(`ชำระเงินจำลองเรียบร้อย ยอดรวม ฿${formatPrice(total)} (ระบบยังเป็น mock)`);
        cart = [];
        renderCartItems();
        updateCartCount();
        cartPanel.classList.add("hidden");
    });
});

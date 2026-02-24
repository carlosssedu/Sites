// Simple cart implementation using localStorage
const CART_KEY = 'wishmagic_cart_v1';

function getCart(){
    try{ return JSON.parse(localStorage.getItem(CART_KEY) || '[]'); }catch(e){ return []; }
}

function saveCart(cart){ localStorage.setItem(CART_KEY, JSON.stringify(cart)); updateCartCount(); }

function addToCart(item){
    const cart = getCart();
    // try to merge same product + size
    const idx = cart.findIndex(i => i.id===item.id && i.tamanho===item.tamanho);
    if(idx >= 0){ cart[idx].quantidade = (Number(cart[idx].quantidade) || 0) + Number(item.quantidade || 1); }
    else cart.push(item);
    saveCart(cart);
}

function removeFromCart(index){
    const cart = getCart();
    cart.splice(index,1);
    saveCart(cart);
    renderCart();
}

function clearCart(){ localStorage.removeItem(CART_KEY); renderCart(); }

function updateCartCount(){
    const el = document.getElementById('cart-count');
    if(!el) return;
    const cart = getCart();
    const total = cart.reduce((s,i)=> s + Number(i.quantidade || 0), 0);
    el.textContent = total;
}

function renderCart(){
    const root = document.getElementById('cart-root');
    if(!root) { updateCartCount(); return; }
    const cart = getCart();
    root.innerHTML = '';
    if(cart.length===0){ root.innerHTML = '<p>Seu carrinho está vazio.</p>'; updateCartCount(); return; }

    const ul = document.createElement('ul');
    ul.className = 'cart-list';
    let subtotal = 0;
    cart.forEach((it, i) => {
        const li = document.createElement('li');
        li.innerHTML = `
            <img src="${it.image}" alt="">
            <div class="cart-item-info">
                <strong>${it.name}</strong>
                <div>Tamanho: ${it.tamanho || '-'}</div>
                <div>Quantidade: ${it.quantidade}</div>
                <div>R$ ${Number(it.price).toFixed(2)}</div>
            </div>
            <div class="cart-item-actions">
                <button data-idx="${i}" class="remove">Remover</button>
            </div>`;
        ul.appendChild(li);
        subtotal += Number(it.price) * Number(it.quantidade || 1);
    });
    root.appendChild(ul);

    const totalDiv = document.createElement('div');
    totalDiv.className = 'cart-total';
    totalDiv.innerHTML = `<strong>Total: R$ ${subtotal.toFixed(2)}</strong>`;
    root.appendChild(totalDiv);

    // wire remove buttons
    root.querySelectorAll('button.remove').forEach(btn => {
        btn.addEventListener('click', e => {
            const idx = Number(e.target.dataset.idx);
            removeFromCart(idx);
        });
    });

    updateCartCount();
}

document.addEventListener('DOMContentLoaded', ()=>{
    updateCartCount();
    renderCart();
    const clearBtn = document.getElementById('clear-cart');
    if(clearBtn) clearBtn.addEventListener('click', ()=>{ clearCart(); });
    const checkout = document.getElementById('checkout');
    if(checkout) checkout.addEventListener('click', ()=>{ alert('Fluxo de checkout simulado. Obrigado pela compra!'); clearCart(); });
});

// expose addToCart to product pages
window.addToCart = addToCart;

// Ngarkimi i shportes nga memorja lokale (localStorage)
const shporta = JSON.parse(localStorage.getItem('nexus_cart')) || [];

/**
 * Funksion per te shfaqur artikujt e shportes ne faqen e pageses
 * dhe per te llogaritur nentotalin, taksen dhe totalin.
 */
function shfaqPagesen() {
    const lista = document.getElementById('checkout-items-list');
    const nentotaliEl = document.getElementById('checkout-subtotal');
    const taksaEl = document.getElementById('checkout-tax');
    const totaliEl = document.getElementById('checkout-total');

    // Kontrolli nese shporta eshte bosh
    if (shporta.length === 0) {
        lista.innerHTML = "<p>Your cart is empty.</p>";
        return;
    }

    // Shfaqja e artikujve ne HTML
    lista.innerHTML = shporta.map(artikulli => `
                <div style="display:flex; justify-content:space-between; margin-bottom:1rem; align-items:center;">
                    <div style="display:flex; gap:1rem; align-items:center;">
                        <img src="${artikulli.image}" style="width:50px; height:50px; border-radius:4px; object-fit:cover;">
                        <div>
                            <div style="font-weight:600; font-size:0.9rem;">${artikulli.name}</div>
                            <div style="font-size:0.8rem; color:#64748b;">Qty: ${artikulli.qty}</div>
                        </div>
                    </div>
                    <div style="font-weight:600;">$${(artikulli.price * artikulli.qty).toFixed(2)}</div>
                </div>
            `).join('');

    // Llogaritja e vlerave monetare
    const nentotali = shporta.reduce((shuma, artikulli) => shuma + (artikulli.price * artikulli.qty), 0);
    const taksa = nentotali * 0.08;
    const totali = nentotali + taksa;

    // Vendosja e vlerave ne elementet perkatese
    nentotaliEl.textContent = '$' + nentotali.toFixed(2);
    taksaEl.textContent = '$' + taksa.toFixed(2);
    totaliEl.textContent = '$' + totali.toFixed(2);
}

/**
 * Funksion per te derguar porosine ne server
 * @param {Event} e - Ngjarja e dergimit te formes
 */
async function kryejPorosine(e) {
    e.preventDefault(); // Parandalon rifreskimin e faqes nga forma

    // Kontrolli i fundit nese shporta ka artikuj
    if (shporta.length === 0) {
        alert("Your cart is empty!");
        return;
    }

    const butoniPageses = document.getElementById('pay-btn');
    butoniPageses.disabled = true; // Caktivizon butonin per te parandaluar klikimet e shumefishta
    butoniPageses.textContent = 'Processing...';

    try {
        // Dergimi i te dhenave te shportes ne server duke perdorur fetch
        const pergjigjja = await fetch('perpunim_porosie.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            // Ruajme emrat e celesave 'cart', 'id', 'qty' per ngjashmerine me backend-in
            body: JSON.stringify({ cart: shporta })
        });

        const rezultati = await pergjigjja.json();

        if (rezultati.success) {
            // Pastrimi i shportes ne memorjen lokale pas porosise me sukses
            localStorage.removeItem('nexus_cart');
            // Shfaqja e modalit te suksesit
            document.getElementById('success-modal').style.display = 'flex';
        } else {
            // Shfaqja e mesazhit te gabimit nga serveri (p.sh. mungesa e stokut)
            alert("Order Error: " + rezultati.message);
            butoniPageses.disabled = false;
            butoniPageses.textContent = 'Pay & Place Order';
        }
    } catch (gabimi) {
        console.error(gabimi);
        alert("Order processing failed. Please try again.");
        butoniPageses.disabled = false;
        butoniPageses.textContent = 'Pay & Place Order';
    }
}

// Thirrja e funksionit per te shfaqur te dhenat ne ngarkim te faqes
shfaqPagesen();

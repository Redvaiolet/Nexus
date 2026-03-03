// Variabli global 'teDhenatProdukteve' pritet te jete i definuar ne home.php
// Ky variabel mban te gjitha te dhenat e produkteve te marra nga databaza.

/**
 * Objekti kryesor i aplikacionit qe menaxhon logjiken e dyqanit.
 */
const aplikacioni = {
    // Ngarkimi i shportes nga memorja lokale (localStorage)
    shporta: JSON.parse(localStorage.getItem('nexus_cart')) || [],
    // Kategoria qe eshte aktive/e zgjedhur ne fillim
    kategoriaAktive: 'All',

    /**
     * Funksioni nises i aplikacionit
     */
    inicializo: function () {
        this.shfaqKategorite();
        this.filtroProduktet();
        this.perditesoPamjenEShportes();
    },

    /**
     * Funksioni per te gjeneruar dhe shfaqur listat e kategorive ne sidebar
     */
    shfaqKategorite: function () {
        // Marrja e kategorive unike nga produktet
        const kategoriteUnike = [...new Set(teDhenatProdukteve.map(p => p.category))].sort();
        const kategorite = ['All', ...kategoriteUnike];
        const lista = document.getElementById('category-list');

        // Gjenerimi i HTML per secilen kategori
        lista.innerHTML = kategorite.map(kat => {
            const numri = kat === 'All' ? teDhenatProdukteve.length : teDhenatProdukteve.filter(p => p.category === kat).length;
            return `
                    <li class="cat-item ${this.kategoriaAktive === kat ? 'active' : ''}" 
                        onclick="aplikacioni.vendosKategorine('${kat}')">
                        <span>${kat}</span>
                        <span class="cat-count">${numri}</span>
                    </li>
                    `;
        }).join('');
    },

    /**
     * Ndryshon kategorine aktive dhe rifreskon listen e produkteve
     * @param {string} kat - Emri i kategorise
     */
    vendosKategorine: function (kat) {
        this.kategoriaAktive = kat;
        this.shfaqKategorite();
        this.filtroProduktet();
    },

    /**
     * Filtrimi i produkteve sipas fjales kyce te kerkimit dhe kategorise
     */
    filtroProduktet: function () {
        const fjalaKyce = document.getElementById('search-input').value.toLowerCase();

        const teFiltruara = teDhenatProdukteve.filter(p => {
            const perputhetKerkimi = p.name.toLowerCase().includes(fjalaKyce) || p.category.toLowerCase().includes(fjalaKyce);
            const perputhetKategoria = this.kategoriaAktive === 'All' || p.category === this.kategoriaAktive;
            return perputhetKerkimi && perputhetKategoria;
        }).sort((a, b) => a.name.localeCompare(b.name));

        this.shfaqProduktet(teFiltruara);
    },

    /**
     * Gjeneron dhe shfaq kartat e produkteve ne rrjet (grid)
     * @param {Array} produktet - Lista e produkteve te filtruara
     */
    shfaqProduktet: function (produktet) {
        const rrjeti = document.getElementById('product-grid');
        if (produktet.length === 0) {
            rrjeti.innerHTML = '<p>No products found.</p>';
            return;
        }

        rrjeti.innerHTML = produktet.map(p => {
            const mbaruarStoku = p.stock <= 0; // kontrolli nese produkti eshte bosh dhe nese pp,nuk lejojme shtimin e saj ne shporte
            return `
                    <div class="product-card" style="${mbaruarStoku ? 'opacity: 0.8;' : ''}">
                        <div class="card-img-wrap">
                            <img src="${p.image}" class="card-img" alt="${p.name}">
                            ${mbaruarStoku ? '<div style="position:absolute; top:10px; right:10px; background:var(--danger); color:white; padding:4px 8px; border-radius:4px; font-size:0.7rem; font-weight:700;">SOLD OUT</div>' : ''}
                        </div>
                        <div class="card-body">
                            <div class="category-tag">${p.category}</div>
                            <h3 class="product-title">${p.name}</h3>
                            <div class="rating">
                                <span>★</span> ${p.rating} (${p.stock} in stock)
                            </div>
                            <div class="price-row">
                                <div class="price">$${p.price}</div>
                                <button class="btn ${mbaruarStoku ? 'btn-outline' : 'btn-primary'}" 
                                    ${mbaruarStoku ? 'disabled' : ''} 
                                    onclick="aplikacioni.shtoNeShporte(${p.id})"
                                    style="${mbaruarStoku ? 'cursor: not-allowed; opacity: 0.6;' : ''}">
                                    ${mbaruarStoku ? 'Sold Out' : 'Add to Cart'}
                                </button>
                            </div>
                        </div>
                    </div>
                `}).join('');
    },

    /**
     * Shton nje produkt ne shporte ose rrit sasine nese ekziston
     * @param {number} id - ID e produktit
     */
    shtoNeShporte: function (id) {
        const produkti = teDhenatProdukteve.find(p => p.id == id);
        if (!produkti || produkti.stock <= 0) {
            this.shfaqNjoftimin("Product is out of stock!");
            return;
        }

        const ekziston = this.shporta.find(artikulli => artikulli.id == id);

        if (ekziston) {
            if (ekziston.qty >= produkti.stock) {
                this.shfaqNjoftimin("Cannot add more than available stock!");
                return;
            }
            ekziston.qty++;
        } else {
            // Shtojme produktin si artikull te ri ne shporte
            this.shporta.push({ ...produkti, qty: 1 });
        }

        this.ruajShporten();
        this.perditesoPamjenEShportes();
        this.shfaqNjoftimin(`Added ${produkti.name} to cart`);
    },

    /**
     * Heq nje produkt teresisht nga shporta
     * @param {number} id - ID e produktit
     */
    hiqNgaShporta: function (id) {
        this.shporta = this.shporta.filter(artikulli => artikulli.id != id); //heqim nje produkt nga shporta ne baze te id dhe perditesojme pamjen e shportes me -1 ne sasi 
        this.ruajShporten(); //ruajm ndryshimin
        this.perditesoPamjenEShportes(); //perditesojme pamjen e shportes
    },

    /**
     * Perditeson sasine e nje artikulli ne shporte (+1 ose -1)
     * @param {number} id - ID e produktit
     * @param {number} ndryshimi - Vlera e shtimit/zbritjes
     */
    perditesoSasine: function (id, ndryshimi) {
        const artikulli = this.shporta.find(i => i.id == id);
        if (artikulli) {
            const produkti = teDhenatProdukteve.find(p => p.id == id);
            const sasiaERe = artikulli.qty + ndryshimi;

            if (ndryshimi > 0 && sasiaERe > produkti.stock) {
                this.shfaqNjoftimin("Cannot add more than available stock!");
                return;
            }

            artikulli.qty = sasiaERe;
            if (artikulli.qty < 1) this.hiqNgaShporta(id);
            else {
                this.ruajShporten();
                this.perditesoPamjenEShportes();
            }
        }
    },

    /**
     * Perditeson elementet HTML te shportes (ikonen, listen e artikujve, nentotalin)
     */
    perditesoPamjenEShportes: function () {
        const listaShportes = document.getElementById('cart-items');
        const badgeNumrit = document.getElementById('cart-count');
        const nentotaliEl = document.getElementById('cart-subtotal');

        // Perditesimi i numrit te artikujve ne ikone
        const sasiaTotale = this.shporta.reduce((shuma, artikulli) => shuma + artikulli.qty, 0);
        badgeNumrit.textContent = sasiaTotale;
        if (sasiaTotale > 0) {
            badgeNumrit.style.display = 'flex';
        } else {
            badgeNumrit.style.display = 'none';
        }

        // Llogaritja e nentotalit
        const nentotali = this.shporta.reduce((shuma, artikulli) => shuma + (artikulli.price * artikulli.qty), 0);
        nentotaliEl.textContent = '$' + nentotali.toFixed(2);

        // Gjenerimi i listes se artikujve ne sidebar-in e shportes
        if (this.shporta.length === 0) { //nese shporta eshte bosh
            listaShportes.innerHTML = '<p style="text-align:center; color:var(--text-gray);">Your cart is empty.</p>';
            return;
        }
        //gjenerojme listen e artikujve ne sidebar-in e shportes
        listaShportes.innerHTML = this.shporta.map(artikulli => `
                    <div class="cart-item">
                        <img src="${artikulli.image}" alt="${artikulli.name}">
                        <div class="cart-item-details">
                            <div>
                                <div class="cart-item-title">${artikulli.name}</div>
                                <div class="cart-item-price">$${artikulli.price}</div>
                            </div>
                            <div class="cart-controls">
                                <div class="qty-wrapper">
                                    <button class="qty-btn" onclick="aplikacioni.perditesoSasine(${artikulli.id}, -1)">-</button>
                                    <span style="font-size:0.9rem; min-width:20px; text-align:center;">${artikulli.qty}</span>
                                    <button class="qty-btn" onclick="aplikacioni.perditesoSasine(${artikulli.id}, 1)">+</button>
                                </div>
                                <button class="remove-btn" onclick="aplikacioni.hiqNgaShporta(${artikulli.id})">Remove</button>
                            </div>
                        </div>
                    </div>
                `).join('');
    },

    /**
     * Ruaj gjendjen e shportes kur perdoruesi shton/heq nje produkt dhe kur te beje logout/login infot e shportes ruhen ne localStorage (faqes web )
     */
    ruajShporten: function () {
        localStorage.setItem('nexus_cart', JSON.stringify(this.shporta));
    },

    /**
     * Shfaq ose fsheh sidebar-in e shportes
     */
    shfaqFshihShporten: function () {
        document.body.classList.toggle('cart-open');
    },

    /**
     * Shfaq nje njoftim te vogel (toast) ne fund te faqes qe tregon qe produkti eshte shtuar ne shporte
     * @param {string} mesazhi - Teksti qe do te shfaqet
     */
    shfaqNjoftimin: function (mesazhi) {
        const njoftimi = document.getElementById('toast');
        if (njoftimi) {
            document.getElementById('toast-msg').textContent = mesazhi;
            njoftimi.classList.add('show');
            setTimeout(() => njoftimi.classList.remove('show'), 3000);
        }
    }
};

// Fillimi i punes se aplikacionit kur ngarkohet skedari
aplikacioni.inicializo();

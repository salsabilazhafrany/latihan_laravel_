<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Form Produk Kecantikan — Checkout Popup (Glassmorphism)</title>
  <style>
    :root{
      --pink-100:#fff3f8;
      --pink-200:#ffe9f2;
      --accent:#ff6fa6;
      --accent-2:#ff9ec7;
      --muted:#8a1453;
      --glass-bg: rgba(255,255,255,0.55);
      --glass-border: rgba(255,255,255,0.35);
      --card-shadow: 0 8px 24px rgba(0,0,0,0.08);
      --radius:14px;
      --maxw:760px;
    }
    *{box-sizing:border-box}
    body{
      font-family: Inter, "Segoe UI", Arial, sans-serif;
      background: linear-gradient(180deg,#fff7fc 0%, #fff0f8 100%);
      margin:0;
      min-height:100vh;
      display:flex;
      align-items:flex-start;
      justify-content:center;
      padding:36px 18px;
      color:#333;
    }

    /* wrapper */
    .wrap{
      width:100%;
      max-width:var(--maxw);
      display:grid;
      grid-template-columns: 1fr 420px;
      gap:22px;
      align-items:start;
    }

    /* Form container (left) */
    .form-card{
      background: white;
      border-radius: var(--radius);
      padding:22px;
      box-shadow: var(--card-shadow);
      border-top:6px solid var(--accent-2);
    }
    .form-card h2{margin:0 0 12px;color:#d63384}
    label{display:block;margin-bottom:6px;font-weight:600;color:var(--muted)}
    select,input{width:100%;padding:10px;border-radius:10px;border:1px solid #f5cfe0;background:#fff5fa;margin-bottom:12px}
    select:focus,input:focus{outline:none;box-shadow:0 0 8px rgba(255,143,185,0.18);border-color: #ff8fb9}
    .row{display:flex;gap:10px}
    .small{font-size:13px;color:#6b3750;margin-bottom:8px}

    .btn-primary{
      display:inline-block;
      width:100%;
      background:var(--accent);
      color:#fff;
      border:none;padding:12px;border-radius:10px;cursor:pointer;font-weight:700;
      transition:all .18s ease;
    }
    .btn-primary:hover{transform:translateY(-2px);box-shadow:0 8px 18px rgba(255,111,162,0.15)}

    /* Right side preview card (initially hidden) */
    .preview-card{
      background: linear-gradient(180deg,#ffffff, #fff9fb);
      border-radius:16px;
      padding:18px;
      box-shadow: var(--card-shadow);
      text-align:center;
      display:flex;
      flex-direction:column;
      gap:12px;
      align-items:center;
    }
    .preview-card .img{
      width:100%;
      max-width:300px;
      border-radius:12px;
      overflow:hidden;
      box-shadow: 0 6px 14px rgba(0,0,0,0.06);
    }
    .preview-card img{width:100%;display:block}
    .title{font-size:20px;font-weight:700;color:#444;margin-top:6px}
    .desc{font-size:13px;color:#8a6b84;margin-bottom:6px}
    .price-row{display:flex;align-items:center;gap:10px;justify-content:center}
    .old-price{color:#aaa;text-decoration:line-through;font-size:14px}
    .new-price{font-size:22px;font-weight:800;color:var(--accent)}
    .discount-badge{background:#ffe4f2;color:#ff4891;padding:6px 10px;border-radius:999px;font-size:12px}

    /* Full-page card view (when form hidden and page switched) */
    .full-card{
      display:none;
      width:100%;
      max-width:520px;
      background: linear-gradient(180deg,#fff,#fffdfc);
      border-radius:18px;
      padding:22px;
      box-shadow: var(--card-shadow);
      text-align:left;
      margin:auto;
    }
    .full-card .head{display:flex;gap:14px;align-items:center}
    .full-card .head img{width:120px;border-radius:12px;object-fit:cover}
    .meta-row{display:flex;justify-content:space-between;align-items:center;margin-top:8px}
    .kv{font-size:13px;color:#6b3750}
    .total{font-size:18px;font-weight:800;color:var(--accent);margin-top:12px}

    /* glassmorphism popup (center) */
    .overlay{
      position:fixed;inset:0;display:none;align-items:center;justify-content:center;background:rgba(0,0,0,0.25);z-index:80;
    }
    .modal{
      width:90%;max-width:520px;border-radius:16px;padding:20px;background:linear-gradient(180deg, rgba(255,255,255,0.55), rgba(255,255,255,0.45));
      backdrop-filter: blur(8px) saturate(120%);
      -webkit-backdrop-filter: blur(8px) saturate(120%);
      border:1px solid var(--glass-border);
      box-shadow: 0 12px 34px rgba(0,0,0,0.12);
      text-align:center;color:#3b2a36;
    }
    .modal h3{margin:0 0 8px;font-size:20px;color:#47293a}
    .modal p{margin:0 0 12px;color:#6b3750}
    .modal .confirm{background:var(--accent);color:white;border:none;padding:10px 14px;border-radius:10px;cursor:pointer;font-weight:700;margin-right:8px}
    .modal .cancel{background:transparent;border:1px solid #f3c7dd;padding:10px 12px;border-radius:10px;color:#b34a7c;cursor:pointer}

    /* center toast (cute) */
    .toast{
      position:fixed;left:50%;top:50%;transform:translate(-50%,-50%) scale(0.8);background:linear-gradient(180deg,#fff,#fff7fb);padding:14px 18px;border-radius:14px;box-shadow:0 18px 40px rgba(0,0,0,0.12);z-index:90;display:none;opacity:0;
      text-align:center;border:1px solid rgba(255,255,255,0.5);
    }
    .toast.show{display:block;opacity:1;animation:pop 520ms cubic-bezier(.2,.9,.3,1);}
    @keyframes pop{
      0%{transform:translate(-50%,-50%) scale(.6);opacity:0}
      50%{transform:translate(-50%,-50%) scale(1.06);opacity:1}
      100%{transform:translate(-50%,-50%) scale(1);opacity:1}
    }

    /* responsive: stack */
    @media (max-width:920px){
      .wrap{grid-template-columns:1fr}
      .preview-card{order:2}
    }
  </style>
</head>
<body>
  <div class="wrap">

    <!-- LEFT: FORM -->
    <div class="form-card" id="formSection">
      <h2>Input Produk Kecantikan</h2>

      <!-- Laravel-ready form (can be used as Blade) -->
      <form id="productForm" action="/kirim-produk" method="POST">
        <!-- untuk Laravel -->
        <!-- @csrf -->
        <input type="hidden" name="_token" value="{{ csrf_token() }}">

        <label>Nama Produk:</label>
        <select name="nama" id="namaProduk">
          <option value="">-- Pilih Produk --</option>
          <option value="Lip Tint" data-harga="25000" data-img="https://i.imgur.com/4AiXzf8.jpg">Lip Tint</option>
          <option value="Serum Wajah" data-harga="55000" data-img="https://i.imgur.com/PYF4b3K.jpg">Serum Wajah</option>
          <option value="Face Mist" data-harga="30000" data-img="https://i.imgur.com/Z6aJH6f.jpg">Face Mist</option>
          <option value="Parfum Mini" data-harga="45000" data-img="https://i.imgur.com/8Km9tLL.jpg">Parfum Mini</option>
        </select>

        <label>Harga Produk:</label>
        <input type="number" id="hargaProduk" name="harga" readonly placeholder="otomatis terisi">

        <label>Kategori:</label>
        <select name="kategori" id="kategori">
          <option value="Skincare">Skincare</option>
          <option value="Makeup">Makeup</option>
          <option value="Parfum">Parfum</option>
          <option value="Body Care">Body Care</option>
          <option value="Hair Care">Hair Care</option>
        </select>

        <label>Pembelian:</label>
        <select name="tipe_pembelian" id="tipe_pembelian">
          <option value="offline">Offline (Bayar di Toko)</option>
          <option value="online">Online (Pembayaran Digital)</option>
        </select>

        <div id="metodePembayaran" style="display:none">
          <label>Metode Pembayaran (Online):</label>
          <select name="metode_pembayaran" id="metode_pembayaran">
            <option value="e-wallet">E-Wallet (DANA/OVO/GoPay)</option>
            <option value="bank">Transfer Bank</option>
            <option value="cod">COD (Bayar di Tempat)</option>
          </select>
        </div>

        <label>Jumlah:</label>
        <input type="number" name="jumlah" id="jumlah" min="1" value="1">

        <button type="button" id="addToCartBtn" class="btn-primary">Tambah ke Keranjang</button>
      </form>

      <p class="small">Preview live akan muncul di halaman konfirmasi. Setelah menekan <b>Tambah ke Keranjang</b>, halaman akan beralih ke kartu konfirmasi (checkout).</p>
    </div>

    <!-- RIGHT: Live preview card (keystroke live update) -->
    <div class="preview-card" id="livePreview">
      <div class="img"><img id="previewImg" src="https://via.placeholder.com/300x200.png?text=Produk" alt="produk"></div>
      <div class="title" id="previewTitle">Pilih produk untuk melihat preview</div>
      <div class="desc" id="previewCat">Kategori</div>

      <div class="price-row" id="priceRow" style="display:none">
        <div class="old-price" id="previewOld">Rp 0</div>
        <div class="new-price" id="previewNew">Rp 0</div>
        <div class="discount-badge" id="previewDiscount">-0%</div>
      </div>

      <div style="width:100%;margin-top:6px">
        <div class="small" id="previewQty">Jumlah: -</div>
        <div class="small" id="previewTotal">Total sementara: -</div>
      </div>

      <button class="btn-primary" id="goToCardBtn" style="width:80%;margin-top:6px">Lihat Detail & Checkout</button>
    </div>

  </div>

  <!-- Full-page card (will show after 'Tambah ke Keranjang' clicked) -->
  <div class="full-card" id="fullCard" style="display:none">
    <div style="display:flex;justify-content:space-between;align-items:center">
      <h3 style="margin:0;color:#4b2940">Konfirmasi Pesanan</h3>
      <button id="backBtn" style="background:transparent;border:1px solid #ffd7ea;padding:6px 10px;border-radius:10px;color:#b34a7c;cursor:pointer">Kembali</button>
    </div>

    <div class="head" style="margin-top:14px">
      <img id="cardImg" src="https://via.placeholder.com/300x200.png?text=Produk" alt="produk">
      <div style="flex:1;margin-left:12px">
        <div class="title" id="cardTitle">Nama Produk</div>
        <div class="desc" id="cardCat">Kategori</div>
        <div style="margin-top:8px" class="kv">Harga awal: <span id="cardOld">Rp 0</span></div>
        <div class="kv">Diskon: <span id="cardDiscPct">0%</span></div>
        <div class="kv">Harga setelah diskon: <b id="cardNew">Rp 0</b></div>
        <div class="kv">Jumlah: <span id="cardQty">1</span></div>
        <div class="total">Total akhir: <span id="cardTotal">Rp 0</span></div>
        <div style="margin-top:8px" class="kv">Hemat: <span id="cardSave">Rp 0</span></div>
      </div>
    </div>

    <div style="margin-top:12px" class="meta-row">
      <div>
        <div class="kv">Pembelian: <b id="cardTipe">-</b></div>
        <div class="kv">Metode Pembayaran: <b id="cardMetode">-</b></div>
      </div>
      <div>
        <button id="buyBtn" class="btn-primary" style="padding:10px 16px">Beli Sekarang ✨</button>
      </div>
    </div>
  </div>

  <!-- Glassmorphism modal (center) -->
  <div class="overlay" id="overlay">
    <div class="modal" role="dialog" aria-modal="true">
      <h3>Konfirmasi Pembayaran</h3>
      <p id="modalText">Periksa detail pembayaran, lalu konfirmasi untuk menyelesaikan pesanan.</p>
      <div style="display:flex;justify-content:center;gap:10px;margin-top:12px">
        <button class="confirm" id="confirmPurchase">Konfirmasi & Bayar</button>
        <button class="cancel" id="cancelPurchase">Batal</button>
      </div>
    </div>
  </div>

  <!-- Center toast -->
  <div class="toast" id="toast">
    <div id="toastText" style="font-weight:700;color:#5a2a3c">🌸 Pesanan berhasil!</div>
    <div id="toastSub" style="font-size:13px;color:#7f4864;margin-top:6px">Terima kasih, pesananmu telah diterima 💕</div>
  </div>

<script>
  // --- CONFIG: product discounts (per product) ---
  const productConfig = {
    "Lip Tint": { price:25000, discountPct:20, img:"https://i.imgur.com/4AiXzf8.jpg" },
    "Serum Wajah": { price:55000, discountPct:30, img:"https://i.imgur.com/PYF4b3K.jpg" },
    "Face Mist": { price:30000, discountPct:15, img:"https://i.imgur.com/Z6aJH6f.jpg" },
    "Parfum Mini": { price:45000, discountPct:25, img:"https://i.imgur.com/8Km9tLL.jpg" }
  };

  // helpers
  const fmt = n => Number(n).toLocaleString('id-ID');

  // DOM elements
  const namaEl = document.getElementById('namaProduk');
  const hargaEl = document.getElementById('hargaProduk');
  const qtyEl = document.getElementById('jumlah');
  const tipeEl = document.getElementById('tipe_pembelian');
  const metodeWrapper = document.getElementById('metodePembayaran');
  const metodeEl = document.getElementById('metode_pembayaran');

  const previewImg = document.getElementById('previewImg');
  const previewTitle = document.getElementById('previewTitle');
  const previewCat = document.getElementById('previewCat');
  const previewOld = document.getElementById('previewOld');
  const previewNew = document.getElementById('previewNew');
  const previewDiscount = document.getElementById('previewDiscount');
  const priceRow = document.getElementById('priceRow');
  const previewQty = document.getElementById('previewQty');
  const previewTotal = document.getElementById('previewTotal');

  const goToCardBtn = document.getElementById('goToCardBtn');
  const addToCartBtn = document.getElementById('addToCartBtn');

  const fullCard = document.getElementById('fullCard');
  const formSection = document.getElementById('formSection');
  const backBtn = document.getElementById('backBtn');

  const cardImg = document.getElementById('cardImg');
  const cardTitle = document.getElementById('cardTitle');
  const cardCat = document.getElementById('cardCat');
  const cardOld = document.getElementById('cardOld');
  const cardDiscPct = document.getElementById('cardDiscPct');
  const cardNew = document.getElementById('cardNew');
  const cardQty = document.getElementById('cardQty');
  const cardTotal = document.getElementById('cardTotal');
  const cardSave = document.getElementById('cardSave');
  const cardTipe = document.getElementById('cardTipe');
  const cardMetode = document.getElementById('cardMetode');
  const buyBtn = document.getElementById('buyBtn');

  const overlay = document.getElementById('overlay');
  const confirmPurchase = document.getElementById('confirmPurchase');
  const cancelPurchase = document.getElementById('cancelPurchase');

  const toast = document.getElementById('toast');
  const toastText = document.getElementById('toastText');
  const toastSub = document.getElementById('toastSub');

  // update metode pembayaran visibility
  tipeEl.addEventListener('change', () => {
    metodeWrapper.style.display = tipeEl.value === 'online' ? 'block' : 'none';
  });

  // update harga when product selected (live)
  function updateLivePreview(){
    const name = namaEl.value;
    const qty = parseInt(qtyEl.value) || 1;
    if(!name || !productConfig[name]) {
      previewTitle.textContent = 'Pilih produk untuk melihat preview';
      previewCat.textContent = '';
      priceRow.style.display = 'none';
      previewQty.textContent = 'Jumlah: -';
      previewTotal.textContent = 'Total sementara: -';
      previewImg.src = 'https://via.placeholder.com/300x200.png?text=Produk';
      return;
    }
    const cfg = productConfig[name];
    const price = Number(cfg.price);
    const discPct = Number(cfg.discountPct);
    const priceAfter = Math.round(price * (1 - discPct/100));
    const subtotal = priceAfter * qty;
    const saved = (price - priceAfter) * qty;

    previewImg.src = cfg.img;
    previewTitle.textContent = name;
    previewCat.textContent = document.getElementById('kategori').value || '';
    previewOld.textContent = 'Rp ' + fmt(price);
    previewNew.textContent = 'Rp ' + fmt(priceAfter);
    previewDiscount.textContent = `-${discPct}%`;
    priceRow.style.display = 'flex';
    previewQty.textContent = 'Jumlah: ' + qty + ' pcs';
    previewTotal.textContent = 'Total sementara: Rp ' + fmt(subtotal);

    // show toast discount if discount > 0 (cute pop)
    // This toast is small & quick and only shows once per change (we'll throttle)
  }

  // throttle for discount toast (only show if discount changed or qty >=3)
  let lastToastKey = null;
  function maybeShowDiscountToast(name, qty){
    if(!name || !productConfig[name]) return;
    const cfg = productConfig[name];
    const disc = cfg.discountPct;
    // show only if discount exists
    if(!disc) return;
    // show if qty >=1 (we can show always), but avoid repeating
    const key = name + '|' + disc + '|' + (qty >= 3 ? 'bulk' : 'n');
    if(key === lastToastKey) return;
    lastToastKey = key;
    // show toast announcing discount (cute)
    showToast(`🎉 Yeay! Diskon ${disc}% untuk ${name} aktif 💕`, `Jumlah: ${qty} pcs`);
    // hide after 1.6s automatically
  }

  // show toast helper
  function showToast(title, sub){
    toastText.textContent = title;
    toastSub.textContent = sub;
    toast.classList.add('show');
    // auto hide after 1.8s
    clearTimeout(toast._t);
    toast._t = setTimeout(()=>{ toast.classList.remove('show'); }, 1800);
  }

  // wire up inputs for live preview
  namaEl.addEventListener('change', ()=>{ updateLivePreview(); maybeShowDiscountToast(namaEl.value, parseInt(qtyEl.value||1)); });
  qtyEl.addEventListener('input', ()=>{ updateLivePreview(); maybeShowDiscountToast(namaEl.value, parseInt(qtyEl.value||1)); });
  document.getElementById('kategori').addEventListener('change', updateLivePreview);

  // initial preview
  updateLivePreview();

  // "Lihat Detail & Checkout" on preview right side
  goToCardBtn.addEventListener('click', ()=> {
    // scroll to card (makes UX better on narrow screens)
    window.scrollTo({top: document.body.scrollHeight, behavior:'smooth'});
    // just open the same fullCard as addToCart (we keep consistency)
    // but do not hide form here - user wanted page switch on addToCart, while this is preview-only
    // we'll simulate by showing the full card section below (without hiding form)
    // For clarity, show fullCard and fill values
    populateCard();
    fullCard.style.display = 'block';
    fullCard.scrollIntoView({behavior:'smooth'});
  });

  // Add to cart button -> follow chosen flow: hide form, show full-card (checkout page)
  addToCartBtn.addEventListener('click', ()=> {
    if(!namaEl.value){ alert('Pilih produk terlebih dahulu'); return; }
    // populate card with latest values
    populateCard();
    // hide form + preview, show full card
    formSection.style.display = 'none';
    document.getElementById('livePreview').style.display = 'none';
    fullCard.style.display = 'block';
    window.scrollTo({top:0,behavior:'smooth'});
  });

  // Back button (kembali ke form)
  backBtn.addEventListener('click', ()=>{
    fullCard.style.display = 'none';
    formSection.style.display = 'block';
    document.getElementById('livePreview').style.display = 'flex';
    window.scrollTo({top:0,behavior:'smooth'});
  });

  // populate card with calculated numbers
  function populateCard(){
    const name = namaEl.value;
    const qty = parseInt(qtyEl.value)||1;
    const tipe = tipeEl.value;
    const metode = metodeEl.value || (tipe === 'offline' ? 'Tunai / di tempat' : 'Pilih metode online');

    if(!productConfig[name]) return;
    const cfg = productConfig[name];
    const price = Number(cfg.price);
    const discPct = Number(cfg.discountPct);
    const priceAfter = Math.round(price * (1 - discPct/100));
    const subtotal = price * qty;
    const afterAll = priceAfter * qty;
    const saved = subtotal - afterAll;

    cardImg.src = cfg.img;
    cardTitle.textContent = name;
    cardCat.textContent = document.getElementById('kategori').value || '';
    cardOld.textContent = 'Rp ' + fmt(price);
    cardDiscPct.textContent = discPct + '%';
    cardNew.textContent = 'Rp ' + fmt(priceAfter);
    cardQty.textContent = qty;
    cardTotal.textContent = 'Rp ' + fmt(afterAll);
    cardSave.textContent = 'Rp ' + fmt(saved);
    cardTipe.textContent = tipe === 'online' ? 'Online' : 'Offline';
    cardMetode.textContent = tipe === 'online' ? (metodeEl.value || 'E-Wallet / Bank') : 'Tunai / COD';

    // show a cute note in full card if qty >= 3 (extra cheer)
    if(qty >= 3){
      // show small celebratory toast for bulk (pop kawaii)
      showToast('🎉 Yeay! Kamu dapat diskon karena beli beberapa item 💕', `Diskon ${discPct}% sudah diterapkan`);
    }
  }

  // Clicking Beli Sekarang opens glassmorphism modal
  buyBtn.addEventListener('click', ()=>{
    overlay.style.display = 'flex';
    // set modal text summary
    const name = namaEl.value;
    const qty = parseInt(qtyEl.value) || 1;
    const cfg = productConfig[name];
    const price = cfg ? cfg.price : 0;
    const disc = cfg ? cfg.discountPct : 0;
    const priceAfter = Math.round(price * (1 - disc/100));
    const total = priceAfter * qty;
    document.getElementById('modalText').innerHTML = `
      Konfirmasi pembayaran untuk <b>${name}</b> — <br>
      Jumlah: ${qty} pcs · Total: <b>Rp ${fmt(total)}</b><br>
      Metode: <b>${tipeEl.value === 'online' ? (metodeEl.value || 'E-Wallet') : 'Offline - Tunai'}</b>
    `;
  });

  cancelPurchase.addEventListener('click', ()=>{ overlay.style.display = 'none'; });

  // Final confirm -> show success toast and (simulated) redirect or reset
  confirmPurchase.addEventListener('click', ()=>{
    overlay.style.display = 'none';
    showToast('🌸 Pesanan berhasil dikonfirmasi!', 'Terima kasih—kami segera memproses pesananmu 💕');
    // After short delay, reset to form or go to a "thank you" page
    setTimeout(()=>{
      // reset form & show form again
      document.getElementById('productForm').reset();
      updateLivePreview();
      fullCard.style.display = 'none';
      formSection.style.display = 'block';
      document.getElementById('livePreview').style.display = 'flex';
      window.scrollTo({top:0,behavior:'smooth'});
    }, 1400);
  });

  // ensure populate card if user navigates via preview btn
  document.getElementById('goToCardBtn').addEventListener('click', populateCard);

  // initial hookup: when page loads, auto-fill hargaProduk according to config (if any)
  namaEl.addEventListener('change', function(){
    const nm = this.value;
    if(productConfig[nm]) {
      hargaEl.value = productConfig[nm].price;
    } else { hargaEl.value = ''; }
  });

</script>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Rahel Meubel & Elektronik</title>

    <!-- Font & Icons -->
    <link
      href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Open+Sans&display=swap"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
    />

    <!-- CSS Bawaan Anda -->
    <style>
      body {
        margin: 0;
        font-family: "Open Sans", sans-serif;
        background-color: #efe8dc;
        color: #3b2b22;
        line-height: 1.6;
      }
      header {
        background-color: #6b3e26;
        color: white;
        text-align: center;
        padding: 60px 20px;
      }
      header h1 {
        font-family: "Playfair Display", serif;
        font-size: 2.5em;
        margin-bottom: 10px;
      }
      header p {
        font-size: 1.2em;
      }
      nav {
        background-color: #a47148;
        color: white;
        padding: 10px 20px;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;

        position: sticky;
        top: 0;
        z-index: 100;
        width: 100%;
        box-sizing: border-box;
      }
      nav a {
        color: white;
        margin: 5px 15px;
        text-decoration: none;
        font-weight: bold;
        transition: 0.3s;
      }
      nav a:hover {
        color: #ffe9c7;
      }
      /* Style untuk link auth */
      .auth-links {
        margin-left: auto;
        display: flex;
      }
      @media (max-width: 768px) {
        nav {
            flex-direction: column;
        }
        .auth-links {
            margin-left: 0;
            margin-top: 10px;
        }
      }

      section {
        padding: 60px 20px;
        text-align: center;
        max-width: 1000px;
        margin: auto;
      }
      /* Kategori */
      .katalog-category {
        display: flex;
        justify-content: center;
        gap: 20px;
        flex-wrap: wrap;
      }
      .category-card {
        background-color: #fff;
        border-radius: 10px;
        width: 200px;
        padding: 20px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        cursor: pointer;
        transition: all 0.3s;
        font-size: 1.2em;
        font-weight: 600;
      }
      .category-card:hover {
        transform: translateY(-5px);
        background-color: #f5f0e6;
      }
      /* Produk */
      .produk-list {
        display: none; /* Sembunyi by default */
        margin-top: 40px;
      }
      .produk-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 20px;
        text-align: left;
      }
      .produk-item {
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s;
        display: flex;
        flex-direction: column;
      }
      .produk-item:hover {
        transform: scale(1.02);
      }
      .produk-item img {
        width: 100%;
        height: 250px;
        object-fit: cover;
        display: block;
        background-color: #f0f0f0;
      }
      .produk-item-content {
        padding: 15px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
      }
      .produk-item h4 {
        margin: 0 0 5px;
        color: #6b3e26;
      }
      .produk-item p {
        font-size: 0.95em;
        color: #5b4632;
        margin-bottom: 10px;
        flex-grow: 1;
      }
      .produk-item .price-stock {
        font-size: 1em;
        font-weight: bold;
        color: #3b2b22;
        margin-bottom: 15px;
      }
      .btn-wa {
        display: inline-block;
        background: #25d366;
        color: white;
        padding: 8px 15px;
        border-radius: 20px;
        text-decoration: none;
        margin-top: auto;
        text-align: center;
        transition: 0.3s;
      }
      .btn-wa:hover {
        background: #1ebe5d;
        transform: scale(1.05);
      }
      /* Kontak */
      iframe {
        width: 100%;
        max-width: 600px;
        border-radius: 10px;
        margin-top: 20px;
      }
      .social-links {
        margin-top: 20px;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: center;
      }
      .social-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        padding: 10px 15px;
        border-radius: 8px;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
        flex: 1 1 200px;
        min-width: 180px;
        max-width: 250px;
        text-align: center;
      }
      .social-btn img {
        width: 22px;
        height: 22px;
      }
      .whatsapp-btn {
        background-color: #25d366;
      }
      .whatsapp-btn:hover {
        background-color: #1ebe57;
        transform: translateY(-3px);
      }
      .facebook-btn {
        background-color: #1877f2;
      }
      .facebook-btn:hover {
        background-color: #0d65d9;
        transform: translateY(-3px);
      }
      .tiktok-btn {
        background-color: #000000;
      }
      .tiktok-btn:hover {
        background-color: #1a1a1a;
        transform: translateY(-3px);
      }
      @media (max-width: 600px) {
        .social-btn {
          flex: 1 1 100%;
          font-size: 14px;
          padding: 12px;
        }
        .social-links {
          flex-direction: column;
          align-items: stretch;
        }
        .social-btn img {
          width: 20px;
          height: 20px;
        }
      }
      /* Footer */
      footer {
        background-color: #6b3e26;
        color: #fff;
        text-align: center;
        padding: 20px;
        margin-top: 60px;
      }
    </style>
  </head>

  <body>
    <nav>
      <a href="#tentang">Tentang Kami</a>
      <a href="#katalog">Katalog</a>
      <a href="#kontak">Kontak Kami</a>

      <div class="auth-links">
        @if (Route::has('login'))
            @auth
                <a href="{{ url('/dashboard') }}">Dashboard</a>
            @else
                <a href="{{ route('login') }}">Log in</a>

                {{-- @if (Route::has('register'))
                    <a href="{{ route('register') }}">Register</a>
                @endif --}}
            @endauth
        @endif
      </div>
    </nav>

    <header>
      <h1>Rahel Meubel & Elektronik</h1>
      <p>Furnitur Hangat, Klasik, dan Elegan untuk Rumah Anda</p>
    </header>

    <!-- Tentang -->
    <section id="tentang">
      <h2>Tentang Kami</h2>
      <p>
        Meubel Rachel menghadirkan furnitur kayu berkualitas tinggi yang
        memadukan desain klasik dan modern, memberikan nuansa hangat dan elegan
        di setiap rumah.
      </p>
    </section>

    <!-- ======================================= -->
    <!-- KATALOG DINAMIS DARI DATABASE -->
    <!-- ======================================= -->
    <section id="katalog">
      <h2>Katalog Produk</h2>

      <!-- === PERUBAHAN: Kategori Dinamis === -->
      <div class="katalog-category">
        @if(isset($groupedProducts) && $groupedProducts->count() > 0)
            @foreach ($groupedProducts as $category => $products)
                <div class="category-card" onclick="showProduk('{{ $category }}')">
                    {{-- Ganti 'rak_dapur' menjadi 'Rak Dapur' --}}
                    {{ ucfirst(str_replace('_', ' ', $category)) }}
                </div>
            @endforeach
        @endif
      </div>
      <!-- === AKHIR PERUBAHAN === -->


      <!-- Looping Produk Dinamis -->
      @if(isset($groupedProducts) && $groupedProducts->count() > 0)
        @foreach ($groupedProducts as $category => $products)
            <!-- ID di sini harus cocok dengan $category dari tombol di atas -->
            <div id="{{ $category }}" class="produk-list">
                <h3>Koleksi {{ ucfirst(str_replace('_', ' ', $category)) }}</h3>
                <div class="produk-grid">

                    @forelse ($products as $product)
                        <div class="produk-item">

                            <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://placehold.co/400x450/efe8dc/3b2b22?text=' . urlencode($product->name) }}" alt="{{ $product->name }}" />

                            <div class="produk-item-content">
                                <h4>{{ $product->name }}</h4>
                                <p>{{ $product->description ?? 'Deskripsi produk tidak tersedia.' }}</p>

                                <p class="price-stock">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                    <span style="color: #888; font-weight: normal;">| Stok: {{ $product->stock }}</span>
                                </p>

                                @php
                                    $wa_message  = "Halo Meubel Rachel, saya ingin bertanya tentang produk berikut:\n\n";
                                    $wa_message .= "Nama: " . $product->name . "\n";
                                    $wa_message .= "Kategori: " . ucfirst(str_replace('_', ' ', $product->category)) . "\n"; // Juga perbaiki di sini
                                    $wa_message .= "Harga: Rp " . number_format($product->price, 0, ',', '.') . "\n\n";

                                    if ($product->image) {
                                        $wa_message .= "Lihat Gambar: " . asset('storage/' . $product->image) . "\n\n";
                                    }

                                    $wa_message .= "Apakah stoknya masih tersedia?";
                                @endphp

                                <a
                                  class="btn-wa"
                                  href="https://wa.me/6281909099777?text={{ urlencode($wa_message) }}"
                                  target="_blank"
                                >
                                  Tanya via WhatsApp
                                </a>
                            </div>
                        </div>
                    @empty
                        <p>Belum ada produk di kategori ini.</p>
                    @endforelse

                </div>
            </div>
        @endforeach
      @else
        <p style="margin-top: 30px;">Belum ada produk di katalog.</p>
      @endif

    </section>
    <!-- ======================================= -->
    <!-- AKHIR BAGIAN DINAMIS -->
    <!-- ======================================= -->


    <!-- Kontak -->
    <section id="kontak">
      <h2>Hubungi Kami</h2>
      <p>📍 Montong Gamang, Lombok Tengah</p>

      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!m12!1m3!1d15778.40602799565!2d116.35744571685788!3d-8.634199077189184!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dcdb04d781e49e1%3A0x5a8ed7a9314901a9!2sMeubel%20Rahel!5e0!3m2!1sid!2sid!4v1762139136006!5m2!1sid!2sid"
        height="450"
        style="border: 0"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
      ></iframe>

      <div class="social-links">
        <!-- WhatsApp -->
        <a
          href="https://wa.me/6281909099777"
          target="_blank"
          class="social-btn whatsapp-btn"
        >
          <img
            src="https://cdn-icons-png.flaticon.com/512/733/733585.png"
            alt="WhatsApp"
          />
          +62 819-0909-9777
        </a>

        <!-- Facebook -->
        <a
          href="https://www.facebook.com/share/1AKL3HKBRq/"
          target="_blank"
          class="social-btn facebook-btn"
        >
          <img
            src="https://cdn-icons-png.flaticon.com/512/733/733547.png"
            alt="Facebook"
          />
          Meubel Rahel
        </a>

        <!-- TikTok -->
        <a
          href="https://www.tiktok.com/@rahelperabotan?_r=1&_t=ZS-915HCQrWo33"
          target="_blank"
          class="social-btn tiktok-btn"
        >
          <img
            src="https://cdn-icons-png.flaticon.com/512/3046/3046121.png"
            alt="TikTok"
          />
          @rahelperabotan
        </a>
      </div>
    </section>

    <footer>
      <p>© 2025 Meubel Rachel | Dibuat dengan ❤️ dari kayu pilihan</p>
    </footer>

    <!-- JS Bawaan Anda -->
    <script>
      function showProduk(id) {
        const sections = document.querySelectorAll(".produk-list");
        sections.forEach((sec) => (sec.style.display = "none"));

        const targetSection = document.getElementById(id);
        if (targetSection) {
            targetSection.style.display = "block";
            // Scroll ke bagian yang ditampilkan
            window.scrollTo({
              top: targetSection.offsetTop - 80, // 80px offset untuk nav
              behavior: "smooth",
            });
        }
      }
    </script>
  </body>
</html>


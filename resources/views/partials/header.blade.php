<header class="topbar" id="home">
      <div class="topbar-inner wrap">
       <a class="brand" href="{{ url('/') }}" aria-label="PT Semen Indogreen Sentosa — beranda">
          <img src="{{ asset('images/hksis-header-logo.png') }}" alt="HK SIS – Member of Hutama Karya Group">
        </a>

        <button
          class="nav-toggle"
          id="nav-toggle"
          type="button"
          aria-controls="site-nav"
          aria-expanded="false"
          aria-label="Buka menu navigasi"
        >
          <span></span><span></span><span></span>
        </button>

        <nav class="site-nav" id="site-nav" aria-label="Navigasi utama">
          <ul class="nav-list">
            <li class="nav-item has-menu">
              <button class="nav-trigger" type="button" aria-controls="about-menu" aria-expanded="false">
                Tentang Kami <span class="chevron" aria-hidden="true"></span>
              </button>
              <ul class="submenu" id="about-menu">
                <li><a href="https://semenindogreen.co.id/about/advisor" target="_blank" rel="noopener noreferrer">Dewan Komisaris &amp; Direksi</a></li>
                <li><a href="https://semenindogreen.co.id/about/visimisi" target="_blank" rel="noopener noreferrer">Visi &amp; Misi Perusahaan</a></li>
                <li><a href="https://semenindogreen.co.id/about/structure" target="_blank" rel="noopener noreferrer">Struktur Organisasi</a></li>
                <li><a href="https://semenindogreen.co.id/about/history" target="_blank" rel="noopener noreferrer">Sejarah Perusahaan</a></li>
                <li><a href="https://semenindogreen.co.id/about/certifications" target="_blank" rel="noopener noreferrer">Standar Internasional</a></li>
              </ul>
            </li>

            <li class="nav-item has-menu">
              <button class="nav-trigger" type="button" aria-controls="gcg-menu" aria-expanded="false">
                GCG <span class="chevron" aria-hidden="true"></span>
              </button>
              <ul class="submenu" id="gcg-menu">
                <li><a href="https://semenindogreen.co.id/gcg/video-pedoman-smap" target="_blank" rel="noopener noreferrer">Video Pedoman SMAP</a></li>
                <li><a href="https://semenindogreen.co.id/gcg/ikhtisar-gcg" target="_blank" rel="noopener noreferrer">Ikhtisar GCG</a></li>
                <li><a href="https://semenindogreen.co.id/gcg/pedoman-gcg" target="_blank" rel="noopener noreferrer">Pedoman GCG</a></li>
              </ul>
            </li>

            <li class="nav-item has-menu">
              <button class="nav-trigger" type="button" aria-controls="investor-menu" aria-expanded="false">
                Hubungan Investor <span class="chevron" aria-hidden="true"></span>
              </button>
              <ul class="submenu" id="investor-menu">
                <li><a href="https://semenindogreen.co.id/laporan-tahunan" target="_blank" rel="noopener noreferrer">Laporan Tahunan</a></li>
              </ul>
            </li>

            <li class="nav-item"><a class="nav-link" href="https://semenindogreen.co.id/contactus" target="_blank" rel="noopener noreferrer">Kontak Kami</a></li>
            <li class="nav-item"><a class="nav-link" href="https://semenindogreen.co.id/portfolio" target="_blank" rel="noopener noreferrer">Portfolio</a></li>
            <li class="nav-item"><a class="nav-link" href="https://semenindogreen.co.id/blog" target="_blank" rel="noopener noreferrer">Media Center</a></li>

            <li class="nav-item has-menu">
              <button class="nav-trigger" type="button" aria-controls="product-menu" aria-expanded="false">
                Produk <span class="chevron" aria-hidden="true"></span>
              </button>
              <ul class="submenu" id="product-menu">
                <li><a href="{{ url('/readymix') }}">Ready Mix</a></li>
                <li><a href="{{ url('/precast') }}">Precast</a></li>
              </ul>
            </li>

            <li class="nav-item has-menu">
              <button class="nav-trigger" type="button" aria-controls="vendor-menu" aria-expanded="false">
                Vendor Portal <span class="chevron" aria-hidden="true"></span>
              </button>
              <ul class="submenu" id="vendor-menu">
                <li><a href="https://apps.hksis.co.id/" target="_blank" rel="noopener noreferrer">Vendor Portal</a></li>
                <li><a href="https://forms.office.com/pages/responsepage.aspx?id=YdcKxGKtAkmtXiEqqw_eXtS02uX1Sl1JlKZ2Cs0jGMVUNzhKUEE5SUhSQlY2OFpWUFhFNk1GM0c1SS4u&amp;route=shorturl" target="_blank" rel="noopener noreferrer">Opini Rekanan</a></li>
              </ul>
            </li>

            <li class="nav-item has-menu">
              <button class="nav-trigger order-trigger" type="button" aria-controls="order-menu" aria-expanded="false">
                ORDER <span class="chevron" aria-hidden="true"></span>
              </button>
              <ul class="submenu submenu-right" id="order-menu">
                <li><a href="https://www.tokopedia.com/semenindogreensentosa" target="_blank" rel="noopener noreferrer">Tokopedia</a></li>
                <li><a href="https://shopee.co.id/semenindogreensentosa?categoryId=100636&amp;entryPoint=ShopByPDP&amp;itemId=25225600547" target="_blank" rel="noopener noreferrer">Shopee</a></li>
                <li><a href="https://wa.me/+6281541314515" target="_blank" rel="noopener noreferrer">Contact Person</a></li>
                <li><a href="https://drive.google.com/file/d/1FcEhhCbO1OE1wzPxVSlkPDAMrEbm2SAZ/view" target="_blank" rel="noopener noreferrer">Company Profile</a></li>
                <li><a href="https://drive.google.com/file/d/1Lr_Jl2XM499Fofz4VbFaVCrCVvnZexN6/view?usp=drive_link" target="_blank" rel="noopener noreferrer">Brosur Produk</a></li>
              </ul>
            </li>
          </ul>
        </nav>
      </div>
    </header>
<?php 
$page_id = null;
$comp_model = new SharedController;
$current_page = $this->set_current_page_link();
?>
<div>
    <div  class="bg-light p-3 mb-3">
        <div class="container">
            <div class="row ">
                <div class="col-md-12 comp-grid">
                    <h4 >The Dashboard</h4>
                </div>
                <div class="col-md-12 comp-grid">
                    <div class="">
                        <div class="orchid-dashboard">
                            <!-- HEADER -->
                            <div class="orchid-welcome">
                                <div>
                                    <h2>🌸 DD Orchid Nursery</h2>
                                    <p>Selamat datang di sistem informasi DD Orchid Nursery</p>
                                </div>
                                <div class="orchid-admin">
                                    <span>👤</span> Administrator
                                </div>
                            </div>
                            <!-- STATISTIK -->
                            <div class="orchid-stats">
                                <div class="orchid-stat purple">
                                    <span>🌺</span>
                                    <h3>--</h3>
                                    <p>Total Jenis Anggrek</p>
                                </div>
                                <div class="orchid-stat green">
                                    <span>📦</span>
                                    <h3>--</h3>
                                    <p>Total Stok</p>
                                </div>
                                <div class="orchid-stat pink">
                                    <span>🛒</span>
                                    <h3>--</h3>
                                    <p>Total Penjualan</p>
                                </div>
                                <div class="orchid-stat cream">
                                    <span>👥</span>
                                    <h3>--</h3>
                                    <p>Total Pelanggan</p>
                                </div>
                            </div>
                            <!-- PRODUK -->
                            <div class="orchid-title">
                                <div>
                                    <h3>🌸 Koleksi Anggrek</h3>
                                    <p>Berbagai jenis anggrek DD Orchid Nursery</p>
                                </div>
                                <a href="/dd_orchid/produk/list">Lihat Semua Produk →</a>
                            </div>
                            <div class="orchid-products">
                                <div class="orchid-product">
                                    <img src="/dd_orchid/assets/images/anggrek-phalaenopsis.jpg"
                                        alt="Phalaenopsis">
                                        <div class="orchid-product-info">
                                            <h4>Anggrek Phalaenopsis</h4>
                                            <p>Anggrek bulan dengan bunga yang indah.</p>
                                            <a href="/dd_orchid/produk/list">Lihat Detail</a>
                                        </div>
                                    </div>
                                    <div class="orchid-product">
                                        <img src="/dd_orchid/assets/images/anggrek-dendrobium.jpg"
                                            alt="Dendrobium">
                                            <div class="orchid-product-info">
                                                <h4>Anggrek Dendrobium</h4>
                                                <p>Memiliki variasi warna bunga menarik.</p>
                                                <a href="/dd_orchid/produk/list">Lihat Detail</a>
                                            </div>
                                        </div>
                                        <div class="orchid-product">
                                            <img src="/dd_orchid/assets/images/anggrek-cattleya.jpg"
                                                alt="Cattleya">
                                                <div class="orchid-product-info">
                                                    <h4>Anggrek Cattleya</h4>
                                                    <p>Dikenal dengan bunga yang besar.</p>
                                                    <a href="/dd_orchid/produk/list">Lihat Detail</a>
                                                </div>
                                            </div>
                                            <div class="orchid-product">
                                                <img src="/dd_orchid/assets/images/anggrek-vanda.jpg"
                                                    alt="Vanda">
                                                    <div class="orchid-product-info">
                                                        <h4>Anggrek Vanda</h4>
                                                        <p>Anggrek dengan warna yang khas.</p>
                                                        <a href="/dd_orchid/produk/list">Lihat Detail</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- INFORMASI -->
                                            <div class="orchid-information">
                                                <h3>🌿 Informasi DD Orchid Nursery</h3>
                                                <p>
                                                    DD Orchid Nursery merupakan usaha budidaya,
                                                    pembibitan, perawatan, dan penjualan berbagai
                                                    jenis tanaman anggrek.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

<?php $menuConfig = loadMenuConfig(); ?>

<aside class="sidebar sidebar-dark" id="sidebar">
  <div class="sidebar-header">
    <a href="<?= base_url('index.php') ?>" class="sidebar-logo">
      <i class="bi bi-grid-3x3-gap-fill"></i>
      <span>KasirMart</span>
    </a>
    <button class="sidebar-toggle" id="sidebarToggle">
      <i class="bi bi-list"></i>
    </button>
  </div>

  <nav class="sidebar-menu">

    <!-- DASHBOARD -->
    <div class="sidebar-item">
      <a href="<?= base_url('index.php') ?>" class="sidebar-link <?= isActive('index.php') ?>">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
      </a>
    </div>

    <!-- USERS -->
    <div class="sidebar-item">
      <a href="<?= base_url('users/index.php') ?>" class="sidebar-link <?= isActive('users') ?>">
        <i class="bi bi-people"></i>
        <span>Users</span>
      </a>
    </div>

    <!-- MASTER DATA -->
    <div class="sidebar-section">
      <span class="sidebar-section-title">MASTER DATA</span>
    </div>

    <div class="sidebar-item">
      <a href="<?= base_url('barang/index.php') ?>" class="sidebar-link <?= isActive('barang') ?>">
        <i class="bi bi-box-seam"></i>
        <span>Barang</span>
      </a>
    </div>

    <div class="sidebar-item">
      <a href="<?= base_url('supplier/index.php') ?>" class="sidebar-link <?= isActive('supplier') ?>">
        <i class="bi bi-truck"></i>
        <span>Supplier</span>
      </a>
    </div>

    <div class="sidebar-item">
      <a href="<?= base_url('pelanggan/index.php') ?>" class="sidebar-link <?= isActive('pelanggan') ?>">
        <i class="bi bi-person-badge"></i>
        <span>Pelanggan</span>
      </a>
    </div>

    <div class="sidebar-item">
      <a href="<?= base_url('kategori/index.php') ?>" class="sidebar-link <?= isActive('kategori') ?>">
        <i class="bi bi-tags"></i>
        <span>Kategori</span>
      </a>
    </div>

    <div class="sidebar-item">
      <a href="<?= base_url('metode_pembayaran/index.php') ?>" class="sidebar-link <?= isActive('metode_pembayaran') ?>">
        <i class="bi bi-credit-card"></i>
        <span>Metode Pembayaran</span>
      </a>
    </div>

    <!-- TRANSAKSI -->
    <div class="sidebar-section">
      <span class="sidebar-section-title">TRANSAKSI</span>
    </div>

    <div class="sidebar-item">
      <a href="<?= base_url('penjualan/index.php') ?>" class="sidebar-link <?= isActive('penjualan') ?>">
        <i class="bi bi-receipt"></i>
        <span>Penjualan</span>
      </a>
    </div>

    <div class="sidebar-item">
      <a href="<?= base_url('penjualan_detail/index.php') ?>" class="sidebar-link <?= isActive('penjualan_detail') ?>">
        <i class="bi bi-list-check"></i>
        <span>Detail Penjualan</span>
      </a>
    </div>

    <!-- KASIR -->
    <div class="sidebar-section">
      <span class="sidebar-section-title">KASIR</span>
    </div>

    <div class="sidebar-item">
      <a href="<?= base_url('kasir/index.php') ?>" class="sidebar-link <?= isActive('kasir/index.php') ?>">
        <i class="bi bi-cash-stack"></i>
        <span>Transaksi Kasir</span>
      </a>
    </div>

    <div class="sidebar-item">
      <a href="<?= base_url('kasir/riwayat.php') ?>" class="sidebar-link <?= isActive('kasir/riwayat.php') ?>">
        <i class="bi bi-clock-history"></i>
        <span>Riwayat Kasir</span>
      </a>
    </div>

    <!-- LAINNYA -->
    <div class="sidebar-section">
      <span class="sidebar-section-title">LAINNYA</span>
    </div>

    <div class="sidebar-item">
      <a href="#" class="sidebar-link">
        <i class="bi bi-file-earmark-bar-graph"></i>
        <span>Reports</span>
      </a>
    </div>

    <div class="sidebar-item">
      <a href="#" class="sidebar-link">
        <i class="bi bi-gear"></i>
        <span>Settings</span>
      </a>
    </div>

    <div class="sidebar-item">
      <a href="<?= base_url('logout.php') ?>" class="sidebar-link logout">
        <i class="bi bi-box-arrow-right"></i>
        <span>Logout</span>
      </a>
    </div>

  </nav>
</aside>

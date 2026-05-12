<?php $menuConfig = loadMenuConfig(); ?>

<aside class="sidebar" id="sidebar">
  <!-- HEADER -->
  <div class="sidebar-header">
    <a href="<?= base_url('index.php') ?>" class="sidebar-logo">
      <i class="bi bi-grid-3x3-gap-fill"></i>
      <span>AdminPanel</span>
    </a>
    <button class="sidebar-toggle" id="sidebarToggle">
      <i class="bi bi-chevron-left"></i>
    </button>
  </div>

  <!-- MENU -->
  <nav class="sidebar-menu">

    <!-- DASHBOARD -->
    <div class="sidebar-item">
      <a href="<?= base_url('index.php') ?>" class="sidebar-link">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
      </a>
    </div>

    <!-- SECTION: MASTER DATA -->
    <div class="sidebar-section">
      <span class="sidebar-section-title">Master Data</span>
    </div>

    <div class="sidebar-item">
      <a href="<?= base_url('barang/index.php') ?>" class="sidebar-link">
        <i class="bi bi-box-seam"></i>
        <span>Barang</span>
      </a>
    </div>

    <div class="sidebar-item">
      <a href="<?= base_url('supplier/index.php') ?>" class="sidebar-link">
        <i class="bi bi-truck"></i>
        <span>Supplier</span>
      </a>
    </div>

    <div class="sidebar-item">
      <a href="<?= base_url('pelanggan/index.php') ?>" class="sidebar-link">
        <i class="bi bi-person-badge"></i>
        <span>Pelanggan</span>
      </a>
    </div>

    <div class="sidebar-item">
      <a href="<?= base_url('kategori/index.php') ?>" class="sidebar-link">
        <i class="bi bi-tags"></i>
        <span>Kategori</span>
      </a>
    </div>

    <div class="sidebar-item">
      <a href="<?= base_url('metode_pembayaran/index.php') ?>" class="sidebar-link">
        <i class="bi bi-credit-card"></i>
        <span>Metode Pembayaran</span>
      </a>
    </div>

    <!-- SECTION: TRANSAKSI -->
    <div class="sidebar-section">
      <span class="sidebar-section-title">Transaksi</span>
    </div>

    <div class="sidebar-item">
      <a href="<?= base_url('penjualan/index.php') ?>" class="sidebar-link">
        <i class="bi bi-receipt"></i>
        <span>Penjualan</span>
      </a>
    </div>

    <div class="sidebar-item">
      <a href="<?= base_url('penjualan_detail/index.php') ?>" class="sidebar-link">
        <i class="bi bi-list-check"></i>
        <span>Detail Penjualan</span>
      </a>
    </div>

    <!-- SECTION: SISTEM -->
    <div class="sidebar-section">
      <span class="sidebar-section-title">Sistem</span>
    </div>

    <div class="sidebar-item">
      <a href="<?= base_url('users/index.php') ?>" class="sidebar-link">
        <i class="bi bi-people"></i>
        <span>Users</span>
      </a>
    </div>

    <div class="sidebar-item">
      <a href="<?= base_url('logout.php') ?>" class="sidebar-link text-danger">
        <i class="bi bi-box-arrow-right"></i>
        <span>Logout</span>
      </a>
    </div>

  </nav>
</aside>

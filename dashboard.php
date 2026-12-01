    <div class="row g-4">

        <!-- TOP AREA: Quick Info Stat Cards Row (Full Width) -->
        <div class="col-12">
            <div class="row g-4">
                <!-- Stat Card 1: Green Alert Banner -->
                <div class="col-md-4">
                    <div class="card alert-green-card">
                        <div class="position-relative z-index-2">
                            <span class="alert-green-badge">Buku Dipinjam</span>
                            <div class="alert-green-date">dd-mm-yy</div>
                            <div class="alert-green-text">2</div>
                        </div>
                        <a href="#" class="alert-green-link z-index-2" id="alert-link-statistics">
                            <span>Detail</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>

                        <!-- Inline SVG geometric decoration (Lime green 6-pointed star/asterisk with rounded caps) -->
                        <svg class="alert-green-bg-shape" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g transform="translate(50,50)">
                                <rect x="-6" y="-45" width="12" height="90" rx="6" ry="6" fill="#B4F105" />
                                <rect x="-6" y="-45" width="12" height="90" rx="6" ry="6" fill="#B4F105" transform="rotate(60)" />
                                <rect x="-6" y="-45" width="12" height="90" rx="6" ry="6" fill="#B4F105" transform="rotate(120)" />
                            </g>
                        </svg>
                    </div>
                </div>

                <!-- Stat Card 2: Net Income -->
                <div class="col-md-4">
                    <div class="card card-stat d-flex flex-column justify-content-between">
                        <div>
                            <div class="card-header">
                                <span class="stat-label">Data Buku</span>
                            </div>
                            <div class="stat-value">6</div>
                            <div class="trend-badge">
                                <span>35 buku baru bulan ini</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stat Card 3: Total Return -->
                <div class="col-md-4">
                    <div class="card card-stat d-flex flex-column justify-content-between">
                        <div>
                            <div class="card-header">
                                <span class="stat-label">Data User</span>
                            </div>
                            <div class="stat-value">10</div>
                            <div class="trend-badge">
                                <span>12 user baru bulan ini</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- END: TOP AREA -->

        <!-- LEFT AREA: Primary Dashboard Stats & Tables -->
        <div class="row g-4">
            <!-- Column: Revenue Chart (Full Width / Wider) -->
            <div class="col-6">
                <div class="card mb-0">
                    <div class="card-header mb-2">
                        <h2 class="card-title">Rekap</h2>
                        <!-- Custom Static Legends -->
                        <div class="d-flex gap-3 align-items-center">
                            <div class="chart-legend-item">
                                <span class="legend-dot bg-forest-medium"></span>
                                <span class="chart-legend-label">Dipinjam</span>
                            </div>
                            <div class="chart-legend-item">
                                <span class="legend-dot bg-lime-accent"></span>
                                <span class="chart-legend-label">Dikembalikan</span>
                            </div>
                        </div>
                    </div>
                    <div id="revenue-chart"></div>
                </div>
            </div>
            <div class="col-6 d-flex flex-column">
                <div class="card h-100 flex-grow-1">
                    <div class="card-header">
                        <h2 class="card-title">List Dipinjam</h2>
                        <div class="dropdown">
                            <button class="card-more-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false"
                                aria-label="More Options" id="btn-more-transaction">
                                <i class="bi bi-three-dots"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-custom">
                                <li><a class="dropdown-item" href="#"><i class="bi bi-funnel"></i> Filter Status</a></li>
                                <li><a class="dropdown-item" href="#"><i class="bi bi-file-earmark-arrow-down"></i> Export CSV</a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Transaction Items List -->
                    <div class="transaction-list">
                        <div class="transaction-item">
                            <div class="transaction-icon bg-forest-light text-lime">
                                <i class="bi bi-book"></i>
                            </div>
                            <div class="transaction-info">
                                <div class="transaction-name">Modul Tugas Akhir</div>
                                <div class="transaction-user">Adit - TA 26</div>
                                <div class="transaction-date">Feb 14, 2026 • 12:40 PM</div>
                            </div>
                        </div>
                        <div class="transaction-item">
                            <div class="transaction-icon bg-forest-light text-lime">
                                <i class="bi bi-book"></i>
                            </div>
                            <div class="transaction-info">
                                <div class="transaction-name">Modul Tugas Akhir</div>
                                <div class="transaction-user">Adit - TA 26</div>
                                <div class="transaction-date">Feb 14, 2026 • 12:40 PM</div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- Column: Transaction List -->

    </div>
    <!-- END: Details Area -->

    </div>

    </div>
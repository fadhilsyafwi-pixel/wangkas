<x-layouts.homepage title="Biodata Sekolah">

    <style>
        /* Efek hover card */
        .bio-card {
            transition: all 0.3s ease;
            border-radius: 14px;
        }

        .bio-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
    </style>

    <div class="container py-2">
        <h2 class="text-center mb-4 fw-bold text-white">Biodata Sekolah</h2>

        <div class="row g-4">

            {{-- Nama Sekolah --}}
            <div class="col-md-6 col-lg-4">
                <div class="card shadow bio-card p-3">
                    <h5 class="fw-semibold">Nama Sekolah</h5>
                    <p class="mb-0">SMA Sejahtera 1 Depok </p>
                </div>
            </div>

            {{-- Alamat --}}
            <div class="col-md-6 col-lg-4">
                <div class="card shadow bio-card p-3">
                    <h5 class="fw-semibold">Alamat</h5>
                    <p class="mb-0"> Jl. Anyelir Raya No. 68, Depok Jaya, Pancoran Mas, Kota Depok</p>
                </div>
            </div>

            {{-- Akreditasi --}}
            <div class="col-md-6 col-lg-4">
                <div class="card shadow bio-card p-3">
                    <h5 class="fw-semibold">NPSN</h5>
                    <p class="mb-0">20229175</p>
                </div>
            </div>

            {{-- Kepala Sekolah --}}
            <div class="col-md-6 col-lg-4">
                <div class="card shadow bio-card p-3">
                    <h5 class="fw-semibold">Kepala Sekolah</h5>
                    <p class="mb-0">Handoko Budi Setiawan</p>
                </div>
            </div>

            {{-- Gedung Sekolah --}}
            <div class="col-md-6 col-lg-4">
                <div class="card shadow bio-card p-3">
                    <h5 class="fw-semibold">Tahun Berdiri</h5>
                    <p class="mb-0">
                        1981 
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card shadow bio-card p-3">
                    <h5 class="fw-semibold">Gedung Sekolah 2</h5>
                    <p class="mb-0">
                        Gedung Kartini, berlokasi di Jalan Kartini No. 1.
                    </p>
                </div>
            </div>


        </div>

    </div>

</x-layouts.homepage>

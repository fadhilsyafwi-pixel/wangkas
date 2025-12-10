<x-layouts.homepage title="Fasilitas Sekolah">

    <style>
        .history-card {
            border-radius: 16px;
            padding: 30px;
            background: white;
            transition: all 0.3s ease;
        }

        .history-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        /* Title Responsive */
        .title-card {
            font-weight: 700;
            text-align: center;
            font-size: clamp(1.8rem, 4vw, 2.6rem);
        }

        /* Fasilitas */
        .facility-card {
            border-radius: 16px;
            overflow: hidden;
            background: #fff;
            transition: 0.3s;
            cursor: pointer;
        }
        .facility-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            transition: 0.5s;
        }
        .facility-card:hover img {
            transform: scale(1.1);
        }
        .facility-card:hover {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        .facility-name {
            padding: 15px;
            font-size: 1.15rem;
            font-weight: 600;
            text-align: center;
        }
    </style>

    <div class="container py-5">

        {{-- Header Card --}}
        <div class="row justify-content-center mb-5">
            <div class="col-lg-10">
                <div class="card shadow history-card">
                    <h2 class="title-card">Fasilitas SMA Sejahtera 1 Depok</h2>
                </div>
            </div>
        </div>

        {{-- Gallery Fasilitas Sekolah --}}
        <div class="row g-4">

            <div class="col-md-4">
                <div class="facility-card">
                   
                    <div class="facility-name">Lab Komputer</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="facility-card">
                   
                    <div class="facility-name">Perpustakaan</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="facility-card">
                    
                    <div class="facility-name">Lapangan Olahraga</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="facility-card">
                   
                    <div class="facility-name">Ruang Kelas</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="facility-card">
                  
                    <div class="facility-name">Aula</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="facility-card">
                                        <div class="facility-name">Laboratorium IPA</div>
                </div>
            </div>

        </div>

    </div>

</x-layouts.homepage>

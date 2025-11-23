@extends('layouts.main')
@section('title', 'Dashboard')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Dashboard</h1>
    </div>

    <div class="section-body">
        <div class="row">
            <!-- Kartu Statistik -->
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <a href="{{ route('siswa.index') }}" style="text-decoration: none; color: inherit;">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-primary">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Jumlah Siswa</h4>
                            </div>
                            <div class="card-body">{{ $siswa }}</div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <a href="{{ route('mapel.index') }}" style="text-decoration: none; color: inherit;">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-success">
                            <i class="fas fa-book"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Jumlah Mata Pelajaran</h4>
                            </div>
                            <div class="card-body">{{ $mapel }}</div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <a href="{{ route('guru.index') }}" style="text-decoration: none; color: inherit;">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-warning">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Jumlah Guru</h4>
                            </div>
                            <div class="card-body">{{ $guru }}</div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <a href="{{ route('kelas.index') }}" style="text-decoration: none; color: inherit;">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-danger">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Jumlah Kelas</h4>
                            </div>
                            <div class="card-body">{{ $kelas }}</div>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Grafik -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Grafik Jumlah Siswa dan Guru</h4>
                    </div>
                    <div class="card-body">
                        <canvas id="chartSiswaGuru" height="100"></canvas>

                        <!-- Tombol Export -->
                        <button id="exportExcel" class="btn btn-success mt-3 ml-2">Export Grafik ke Excel</button>
                        <button id="exportDataExcel" class="btn btn-info mt-3 ml-2">Export Data ke Excel</button>
                        <button id="exportPDF" class="btn btn-danger mt-3 ml-2">Export Grafik ke PDF</button>
                        <button id="exportDataPDF" class="btn btn-warning mt-3 ml-2">Export Data ke PDF</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.3/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>

<script>
    const ctx = document.getElementById('chartSiswaGuru').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Siswa', 'Guru'],
            datasets: [{
                label: '',
                data: [{{ $siswa }}, {{ $guru }}],
                backgroundColor: ['#6777ef', '#ffa426'],
                borderWidth: 1,
                maxBarThickness: 40
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                        stepSize: 1
                    }
                }
            }
        }
    });

    // Export Grafik ke Excel
    document.getElementById('exportExcel').addEventListener('click', function () {
        const data = [
            ['Kategori', 'Jumlah'],
            ['Siswa', {{ $siswa }}],
            ['Guru', {{ $guru }}]
        ];
        const worksheet = XLSX.utils.aoa_to_sheet(data);
        const workbook = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(workbook, worksheet, 'Grafik');
        XLSX.writeFile(workbook, 'grafik-siswa-guru.xlsx');
    });

    // Export Data ke Excel
    document.getElementById('exportDataExcel').addEventListener('click', function () {
        const wb = XLSX.utils.book_new();

        const siswaData = [['Nama', 'Kelas', 'NIS']];
        @foreach ($dataSiswa as $s)
            siswaData.push(['{{ $s->nama }}', '{{ optional($s->kelas)->nama_kelas ?? '-' }}', '{{ $s->nis }}']);
        @endforeach
        const wsSiswa = XLSX.utils.aoa_to_sheet(siswaData);
        XLSX.utils.book_append_sheet(wb, wsSiswa, 'Data Siswa');

        const guruData = [['Nama', 'Mapel', 'NIP']];
        @foreach ($dataGuru as $g)
            guruData.push(['{{ $g->nama }}', '{{ optional($g->mapel)->nama_mapel ?? '-' }}', '{{ $g->nip }}']);
        @endforeach
        const wsGuru = XLSX.utils.aoa_to_sheet(guruData);
        XLSX.utils.book_append_sheet(wb, wsGuru, 'Data Guru');

        XLSX.writeFile(wb, 'data-siswa-guru.xlsx');
    });

    // Export Grafik ke PDF (Perbaikan)
    document.getElementById('exportPDF').addEventListener('click', function () {
        const chartCanvas = document.getElementById('chartSiswaGuru');

        html2canvas(chartCanvas).then(canvas => {
            const imgData = canvas.toDataURL('image/png');
            const { jsPDF } = window.jspdf;
            const pdf = new jsPDF('landscape', 'mm', 'a4');
            const pdfWidth = pdf.internal.pageSize.getWidth();
            const pdfHeight = pdf.internal.pageSize.getHeight();

            // Menghitung ukuran gambar agar proporsional dengan PDF
            const imgProps = pdf.getImageProperties(imgData);
            const imgWidth = pdfWidth - 20; // margin 10mm kiri dan kanan
            const imgHeight = (imgProps.height * imgWidth) / imgProps.width;

            pdf.addImage(imgData, 'PNG', 10, 20, imgWidth, imgHeight);
            pdf.save('grafik-siswa-guru.pdf');
        }).catch(err => {
            console.error("Gagal export grafik ke PDF:", err);
            alert("Gagal export grafik ke PDF. Silakan cek console browser.");
        });
    });

    // Export Data ke PDF
    document.getElementById('exportDataPDF').addEventListener('click', function () {
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF('portrait', 'mm', 'a4');

        pdf.text('Data Siswa', 10, 10);

        const siswaData = [
            ['Nama', 'Kelas', 'NIS'],
            @foreach ($dataSiswa as $s)
                ['{{ $s->nama }}', '{{ optional($s->kelas)->nama_kelas ?? '-' }}', '{{ $s->nis }}'],
            @endforeach
        ];

        pdf.autoTable({
            startY: 15,
            head: [siswaData[0]],
            body: siswaData.slice(1)
        });

        const startY = pdf.lastAutoTable.finalY + 10;

        pdf.text('Data Guru', 10, startY);

        const guruData = [
            ['Nama', 'Mapel', 'NIP'],
            @foreach ($dataGuru as $g)
                ['{{ $g->nama }}', '{{ optional($g->mapel)->nama_mapel ?? '-' }}', '{{ $g->nip }}'],
            @endforeach
        ];

        pdf.autoTable({
            startY: startY + 5,
            head: [guruData[0]],
            body: guruData.slice(1)
        });

        pdf.save('data-siswa-guru.pdf');
    });
</script>
@endsection

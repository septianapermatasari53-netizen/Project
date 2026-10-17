@extends('layouts.app')

@section('content')
<div class="p-4 mb-4 bg-white rounded-3 shadow-sm border-red-custom">
    <h2 class="display-6 fw-bold text-red-custom">Kontak IT Business Partner</h2>
    <p class="text-muted">Hubungi tim ITBP PT Nusantara Tech untuk konsultasi dan pengajuan inisiatif proyek</p>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card border-0 shadow-sm p-4 bg-white h-100">
            <h4 class="fw-bold text-dark mb-3">Informasi Kantor</h4>
            <p class="text-muted mb-2"><strong>Kantor Pusat:</strong> Gedung Nusantara Tech Lt. 15, Jl. Jend. Sudirman Kav. 45-46, Jakarta Selatan</p>
            <p class="text-muted mb-2"><strong>Email:</strong> it-businesspartner@nusantaratech.co.id</p>
            <p class="text-muted mb-2"><strong>Telepon:</strong> (021) 555-0199</p>
            <p class="text-muted"><strong>Jam Operasional:</strong> Senin - Jumat (08.00 - 17.00 WIB)</p>
        </div>
    </div>
    
    <div class="col-md-6 mb-3">
        <div class="card border-0 shadow-sm p-4 bg-white h-100">
            <h4 class="fw-bold text-dark mb-3">Kirim Pesan Konsultasi</h4>
            <form>
                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold">Nama Lengkap / Perwakilan Divisi</label>
                    <input type="text" class="form-control" placeholder="Masukkan nama Anda">
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold">Subjek Inisiatif Proyek</label>
                    <input type="text" class="form-control" placeholder="Contoh: Pengajuan Sistem Baru">
                </div>
                <button type="button" class="btn btn-danger w-100 fw-semibold" onclick="alert('Pesan konsultasi berhasil disimulasikan terkirim ke tim ITBP!')">Kirim Pesan</button>
            </form>
        </div>
    </div>
</div>
@endsection
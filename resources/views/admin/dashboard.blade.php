@extends('layouts.main')

@section('content')
<style>
    .admin-hero{
        background: linear-gradient(135deg, #0ea5e9 0%, #6366f1 100%);
        border-radius: 18px; padding: 22px 20px; color:#fff; position:relative; overflow:hidden; margin-top:8px;
    }
    .admin-hero::after{ content:''; position:absolute; right:-60px; top:-60px; width:180px; height:180px;
        background:rgba(255,255,255,0.15); filter:blur(8px); border-radius:50%; }
    .card{ border:1px solid #eef0f4; border-radius:16px; box-shadow:0 6px 14px rgba(20,37,63,.06); height:100%; }
    .stat-title{ color:#64748b; font-weight:700; font-size:13px; }
    .stat-value{ font-size:28px; font-weight:800; color:#0f172a; }
    .btn-soft{ border-radius:10px; border:1px solid #e8ecf2; background:#f8fafc; color:#0f172a; font-weight:600; }
    .btn-soft:hover{ background:#eef3f9; }
</style>

<section class="dashboard">
    <div class="top d-flex align-items-center justify-content-between mb-3">
        <div class="search-box d-flex align-items-center gap-2">
            <i class="uil uil-search"></i>
            <input type="text" class="form-control form-control-sm" placeholder="Cari...">
        </div>
        <img src="/images/profil.png" alt="" style="height:36px;width:36px;object-fit:cover;border-radius:50%;">
    </div>

    <div class="dash-content">
        {{-- HERO --}}
        <div class="admin-hero mb-4">
            <div class="row align-items-center g-3">
                <div class="col">
                    <div class="h5 mb-1">Dashboard Admin</div>
                    <div class="small">Ringkasan Data Nasabah & Pengingat Jatuh Tempo.</div>
                </div>
                <div class="col-12 col-md-auto text-md-end">
                    <a href="{{ route('admin.nasabah.index') }}" class="btn btn-light me-2">
                        <i class="uil uil-user-check"></i> Kelola Nasabah
                    </a>
                </div>
            </div>
        </div>

        {{-- STAT CARDS --}}
        <div class="row g-3">
            <div class="col-6 col-lg-4">
                <div class="card p-3 d-flex flex-row gap-3 align-items-center">
                    <div class="icon-wrapper bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                        <i class="uil uil-users-alt fs-3"></i>
                    </div>
                    <div>
                        <div class="stat-title">Total Nasabah</div>
                        <div class="stat-value">{{ $totalNasabah }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-4">
                <div class="card p-3 d-flex flex-row gap-3 align-items-center">
                    <div class="icon-wrapper bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                        <i class="uil uil-schedule fs-3"></i>
                    </div>
                    <div>
                        <div class="stat-title">Jatuh Tempo ≤ 7 Hari</div>
                        <div class="stat-value">{{ $dueSoon }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-4">
                <div class="card p-3 d-flex flex-row gap-3 align-items-center">
                    <div class="icon-wrapper bg-success bg-opacity-10 text-success rounded-3 p-3">
                        <i class="uil uil-envelope-check fs-3"></i>
                    </div>
                    <div>
                        <div class="stat-title">Reminder Terkirim</div>
                        <div class="stat-value">{{ $remindersSent }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- NASABAH TERBARU --}}
        <div class="mt-4">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="h6 mb-0">Nasabah Terbaru</div>
                <a href="{{ route('admin.nasabah.index') }}" class="btn btn-sm btn-primary">
                    <i class="uil uil-list-ul"></i> Lihat Semua
                </a>
            </div>
            <div class="card p-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>No SBG</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Jatuh Tempo</th>
                                <th>Reminder</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestNasabah as $n)
                                <tr>
                                    <td class="fw-semibold">{{ $n->no_sbg }}</td>
                                    <td>{{ $n->nama }}</td>
                                    <td>{{ $n->email ?? '-' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($n->tanggal_jatuh_tempo)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td>
                                    <td>
                                        @if($n->reminder_sent_at)
                                            <span class="badge bg-success">Terkirim</span>
                                        @else
                                            <span class="badge bg-secondary">Belum</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted">Belum ada data.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection

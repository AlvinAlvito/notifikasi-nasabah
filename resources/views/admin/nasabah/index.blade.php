@extends('layouts.main')

@section('content')
    <style>
        .card {
            border: 1px solid #eef0f4;
            border-radius: 16px;
            box-shadow: 0 6px 14px rgba(20, 37, 63, .06);
        }

        .badge {
            font-weight: 700;
            letter-spacing: .2px;
        }

        .admin-hero {
            background: linear-gradient(135deg, #0ea5e9 0%, #6366f1 100%);
            border-radius: 18px;
            padding: 22px 20px;
            color: #fff;
            position: relative;
            overflow: hidden;
            margin-top: 8px;
        }

        .admin-hero::after {
            content: '';
            position: absolute;
            right: -60px;
            top: -60px;
            width: 180px;
            height: 180px;
            background: rgba(255, 255, 255, 0.15);
            filter: blur(8px);
            border-radius: 50%;
        }

        .btn-soft {
            border-radius: 10px;
            border: 1px solid #e8ecf2;
            background: #f8fafc;
            color: #0f172a;
            font-weight: 600;
        }

        .btn-soft:hover {
            background: #eef3f9;
        }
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
                        <div class="h5 mb-1">Data Nasabah</div>
                        <div class="small">Kelola data dan kirim pengingat jatuh tempo (H-3).</div>
                    </div>
                    <div class="col-12 col-md-auto text-md-end">
                        <button class="btn btn-light me-2" data-bs-toggle="modal" data-bs-target="#createModal">
                            <i class="uil uil-plus"></i> Tambah Nasabah
                        </button>
                        <a href="{{ route('admin.index') }}" class="btn btn-outline-light">
                            <i class="uil uil-estate"></i> Kembali ke Dashboard
                        </a>
                    </div>
                </div>
            </div>

            @if (session('ok'))
                <div class="alert alert-success">{{ session('ok') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <div class="card p-3">
                <form class="row g-2 mb-3" method="get">
                    <div class="col-md-4">
                        <input type="text" name="q" class="form-control"
                            placeholder="Cari nama / email / no SBG / no WA" value="{{ $q }}">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-outline-primary w-100"><i class="uil uil-search"></i> Cari</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>No SBG</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>No WA</th>
                                <th>Kredit</th>
                                <th>Jatuh Tempo</th>
                                <th>Reminder H-3</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($nasabah as $n)
                                <tr>
                                    <td class="fw-semibold">{{ $n->no_sbg }}</td>
                                    <td>{{ $n->nama }}</td>
                                    <td>{{ $n->email ?? '-' }}</td>
                                    <td>{{ $n->no_wa ?? '-' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($n->tanggal_kredit)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($n->tanggal_jatuh_tempo)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}
                                    </td>
                                    <td>
                                        <div class="small text-muted">
                                            Jadwal:
                                            {{ $n->reminder_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') ?? '-' }}
                                        </div>
                                        @if ($n->reminder_sent_at)
                                            <span class="badge bg-success">Terkirim</span>
                                        @else
                                            <span class="badge bg-secondary">Belum</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group">
                                            {{-- EDIT -> buka modal dan isi otomatis --}}
                                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                                data-bs-target="#editModal" data-id="{{ $n->id }}"
                                                data-no_sbg="{{ $n->no_sbg }}" data-nama="{{ $n->nama }}"
                                                data-email="{{ $n->email }}" data-no_wa="{{ $n->no_wa }}"
                                                data-tanggal_kredit="{{ $n->tanggal_kredit?->timezone('Asia/Jakarta')->format('Y-m-d H:i:s') }}"
                                                data-tanggal_jatuh_tempo="{{ $n->tanggal_jatuh_tempo?->timezone('Asia/Jakarta')->format('Y-m-d H:i:s') }}">
                                                <i class="uil uil-edit"></i> Edit
                                            </button>

                                            {{-- HAPUS -> modal konfirmasi --}}
                                            <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                                data-bs-target="#deleteModal" data-id="{{ $n->id }}"
                                                data-name="{{ $n->nama }}">
                                                <i class="uil uil-trash-alt"></i> Hapus
                                            </button>

                                            {{-- KIRIM PERINGATAN manual --}}
                                            <form action="{{ route('admin.nasabah.reminder', $n->id) }}" method="post"
                                                onsubmit="return confirm('Kirim peringatan ke email nasabah ini sekarang?')">
                                                @csrf
                                                <button class="btn btn-sm btn-primary" {{ $n->email ? '' : 'disabled' }}>
                                                    <i class="uil uil-envelope-add"></i> Kirim Peringatan
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted">Belum ada data.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $nasabah->links() }}
                </div>
            </div>
        </div>
    </section>

    {{-- ======================= MODAL: CREATE ======================= --}}
    <div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow-lg">
                <div class="modal-header bg-primary text-white rounded-top-4">
                    <h5 class="modal-title fw-bold">
                        <i class="uil uil-user-plus me-2"></i>Tambah Nasabah
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <form action="{{ route('admin.nasabah.store') }}" method="post">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">No SBG</label>
                                <input type="text" name="no_sbg" class="form-control"
                                    value="{{ 'SBG-' . now()->format('YmdHis') }}" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Nama</label>
                                <input type="text" name="nama" class="form-control" value="Paris Alvito" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control"
                                    value="alvinalvito46@gmail.com" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">No WhatsApp</label>
                                <input type="text" name="no_wa" class="form-control" value="081234567890">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Tanggal Kredit</label>
                                <input type="datetime-local" name="tanggal_kredit" class="form-control"
                                    value="{{ now()->format('Y-m-d\TH:i') }}" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Tanggal Jatuh Tempo</label>
                                <input type="datetime-local" name="tanggal_jatuh_tempo" class="form-control"
                                    value="{{ now()->addDays(7)->format('Y-m-d\TH:i') }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-0">
                        <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    {{-- ======================= MODAL: EDIT ======================= --}}
    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow-lg">
                <div class="modal-header bg-warning text-dark rounded-top-4">
                    <h5 class="modal-title fw-bold"><i class="uil uil-edit me-2"></i>Edit Nasabah</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editForm" method="post">
                    @csrf @method('PUT')
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">No SBG</label>
                                <input type="text" name="no_sbg" id="edit_no_sbg" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Nama</label>
                                <input type="text" name="nama" id="edit_nama" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" name="email" id="edit_email" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">No WhatsApp</label>
                                <input type="text" name="no_wa" id="edit_no_wa" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Tanggal Kredit</label>
                                <input type="datetime-local" name="tanggal_kredit" id="edit_tanggal_kredit"
                                    class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Tanggal Jatuh Tempo</label>
                                <input type="datetime-local" name="tanggal_jatuh_tempo" id="edit_tanggal_jatuh_tempo"
                                    class="form-control" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Reminder H-3 (auto)</label>
                                <input type="text" id="edit_reminder_at_view" class="form-control" disabled>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Status Reminder</label>
                                <input type="text" id="edit_reminder_status" class="form-control" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button class="btn btn-warning">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ======================= MODAL: DELETE ======================= --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow-lg">
                <div class="modal-header bg-danger text-white rounded-top-4">
                    <h5 class="modal-title fw-bold"><i class="uil uil-trash-alt me-2"></i>Hapus Nasabah</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="deleteForm" method="post">
                    @csrf @method('DELETE')
                    <div class="modal-body p-4">
                        <p class="mb-0">Apakah Anda yakin ingin menghapus data nasabah <b id="del_name"></b>?</p>
                    </div>
                    <div class="modal-footer border-0">
                        <button class="btn btn-outline-light" data-bs-dismiss="modal">Batal</button>
                        <button class="btn btn-light text-danger border-danger">Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ======================= SCRIPT: Isi Edit & Delete Modal ======================= --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Helper: format "YYYY-mm-dd HH:ii:ss" -> "YYYY-mm-ddTHH:ii"
            function toDatetimeLocal(value) {
                if (!value) return '';
                // value in "YYYY-mm-dd HH:ii:ss"
                const [date, time] = value.split(' ');
                return date + 'T' + time.substring(0, 5);
            }

            const editModal = document.getElementById('editModal');
            editModal.addEventListener('show.bs.modal', function(event) {
                const btn = event.relatedTarget;
                const id = btn.getAttribute('data-id');
                const no_sbg = btn.getAttribute('data-no_sbg') || '';
                const nama = btn.getAttribute('data-nama') || '';
                const email = btn.getAttribute('data-email') || '';
                const no_wa = btn.getAttribute('data-no_wa') || '';
                const tglKredit = btn.getAttribute('data-tanggal_kredit') || '';
                const tglJatuh = btn.getAttribute('data-tanggal_jatuh_tempo') || '';

                // Set form action
                const form = document.getElementById('editForm');
                form.setAttribute('action', `{{ url('/admin/nasabah') }}/${id}`);

                // Set values
                document.getElementById('edit_no_sbg').value = no_sbg;
                document.getElementById('edit_nama').value = nama;
                document.getElementById('edit_email').value = email;
                document.getElementById('edit_no_wa').value = no_wa;
                document.getElementById('edit_tanggal_kredit').value = toDatetimeLocal(tglKredit);
                document.getElementById('edit_tanggal_jatuh_tempo').value = toDatetimeLocal(tglJatuh);

                // Info reminder (view only) – dihitung di server; di sini biarkan placeholder
                document.getElementById('edit_reminder_at_view').value = 'Akan dihitung otomatis (H-3)';
                document.getElementById('edit_reminder_status').value = 'Lihat di tabel';
            });

            const deleteModal = document.getElementById('deleteModal');
            deleteModal.addEventListener('show.bs.modal', function(event) {
                const btn = event.relatedTarget;
                const id = btn.getAttribute('data-id');
                const name = btn.getAttribute('data-name') || '-';

                document.getElementById('del_name').innerText = name;
                const form = document.getElementById('deleteForm');
                form.setAttribute('action', `{{ url('/admin/nasabah') }}/${id}`);
            });
        });
    </script>
@endsection

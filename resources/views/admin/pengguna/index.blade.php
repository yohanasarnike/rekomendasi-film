
@extends('admin.layouts.app')

@section('title', 'Kelola Data Pelanggan')

@section('heading', 'Kelola Data Pelanggan')

@section('subheading', 'Lihat dan kelola data pelanggan CineHybrid.')

@section('content')

<style>
    .customer-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .customer-total {
        color: var(--muted);
        font-size: 13px;
    }

    .customer-total strong {
        color: #fff;
        font-size: 18px;
        margin-right: 5px;
    }

    .search-box {
        display: flex;
        gap: 9px;
        width: 100%;
        max-width: 390px;
    }

    .search-box .form-control {
        min-width: 0;
    }

    .customer-table-wrapper {
        overflow-x: auto;
        border-radius: 16px;
    }

    .customer-table {
        min-width: 650px;
    }

    .customer-avatar {
        width: 39px;
        height: 39px;
        border-radius: 11px;
        background: var(--brand-soft);
        color: var(--brand-text);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 15px;
        flex-shrink: 0;
    }

    .customer-name {
        color: #fff;
        font-size: 13px;
        font-weight: 600;
    }

    .customer-email {
        color: var(--muted);
        font-size: 11px;
        margin-top: 3px;
    }

    .customer-role {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        background: rgba(34, 197, 94, .12);
        color: #4ade80;
        font-size: 11px;
        font-weight: 600;
    }

    .customer-action-btn {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #393943;
        border-radius: 9px;
        background: transparent;
        color: #ff666d;
        transition: .2s;
    }

    .customer-action-btn:hover {
        background: var(--brand-soft);
        border-color: var(--brand);
        color: #ff777e;
    }

    .empty-state {
        text-align: center;
        padding: 55px 20px !important;
        color: var(--muted);
    }

    .empty-state i {
        font-size: 35px;
        margin-bottom: 14px;
        color: #555560;
    }

    .empty-state h6 {
        color: #ddd;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .modal-content {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 16px;
        color: #fff;
    }

    .modal-header,
    .modal-footer {
        border-color: var(--line);
    }

    .modal-body {
        color: #c9c9d3;
        font-size: 13px;
    }

    .btn-delete-confirm {
        background: var(--brand);
        color: #fff;
        border: none;
        border-radius: 9px;
        padding: 9px 18px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-delete-confirm:hover {
        background: var(--brand-hover);
        color: #fff;
    }

    .btn-cancel {
        background: transparent;
        color: #ccc;
        border: 1px solid #393943;
        border-radius: 9px;
        padding: 9px 18px;
        font-size: 13px;
    }

    .btn-cancel:hover {
        background: var(--surface-2);
        color: #fff;
    }

    @media (max-width: 600px) {
        .customer-header {
            align-items: stretch;
        }

        .search-box {
            max-width: 100%;
        }
    }
</style>

<div class="customer-header">

    <div class="customer-total">
        <strong>{{ $totalPelanggan }}</strong>
        Total pelanggan terdaftar
    </div>

    <form action="{{ route('admin.pengguna.index') }}" method="GET" class="search-box">
        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Cari nama atau email pelanggan..."
            value="{{ request('search') }}"
        >

        <button type="submit" class="btn-red">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>

        @if(request('search'))
            <a href="{{ route('admin.pengguna.index') }}" class="btn-ghost">
                <i class="fa-solid fa-rotate-left"></i>
            </a>
        @endif
    </form>

</div>

<div class="panel">

    <div class="customer-table-wrapper">

        <table class="table customer-table">

            <thead>
                <tr>
                    <th width="65">NO</th>
                    <th>PELANGGAN</th>
                    <th>EMAIL</th>
                    <th>ROLE</th>
                    <th width="100" class="text-center">AKSI</th>
                </tr>
            </thead>

            <tbody>

                @forelse($pelanggan as $item)

                    <tr>
                        <td class="muted">
                            {{ $pelanggan->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="customer-avatar">
                                    {{ mb_strtoupper(mb_substr($item->nama, 0, 1)) }}
                                </div>

                                <div>
                                    <div class="customer-name">
                                        {{ $item->nama }}
                                    </div>
                                    <div class="customer-email">
                                        ID: {{ $item->id_pengguna }}
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td>
                            <span class="muted">{{ $item->email }}</span>
                        </td>

                        <td>
                            <span class="customer-role">
                                Pelanggan
                            </span>
                        </td>

                        <td class="text-center">
                            <button
                                type="button"
                                class="customer-action-btn"
                                title="Hapus pelanggan"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteModal"
                                data-id="{{ $item->id_pengguna }}"
                                data-nama="{{ $item->nama }}"
                            >
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="empty-state">
                            <i class="fa-solid fa-users d-block"></i>

                            <h6>Data pelanggan tidak ditemukan</h6>

                            <span>
                                @if(request('search'))
                                    Coba gunakan kata kunci pencarian lainnya.
                                @else
                                    Belum ada pelanggan yang terdaftar.
                                @endif
                            </span>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    @if($pelanggan->hasPages())
        <div class="d-flex justify-content-end">
            {{ $pelanggan->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    @endif

</div>


<!-- MODAL KONFIRMASI HAPUS -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">
                <h6 class="modal-title fw-bold">
                    <i class="fa-solid fa-triangle-exclamation me-2"
                       style="color: var(--brand-text)"></i>
                    Hapus Data Pelanggan
                </h6>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close">
                </button>
            </div>

            <div class="modal-body">
                Apakah kamu yakin ingin menghapus pelanggan
                <strong id="customerName" class="text-white"></strong>?

                <div class="mt-2 muted">
                    Data pelanggan yang dihapus tidak dapat dikembalikan.
                </div>
            </div>

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn-cancel"
                    data-bs-dismiss="modal">
                    Batal
                </button>

                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn-delete-confirm">
                        <i class="fa-solid fa-trash me-1"></i>
                        Ya, Hapus
                    </button>
                </form>

            </div>

        </div>

    </div>

</div>

<script>
    const deleteModal = document.getElementById('deleteModal');

    deleteModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;

        const id = button.getAttribute('data-id');
        const nama = button.getAttribute('data-nama');

        document.getElementById('customerName').textContent = nama;

        document.getElementById('deleteForm').action =
            "{{ url('/admin/pengguna') }}/" + encodeURIComponent(id);
    });
</script>

@endsection

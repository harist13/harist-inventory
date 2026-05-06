@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h5>Daftar Pesanan</h5>
    <a href="/pesanan/create" class="btn btn-primary btn-sm">+ Buat Pesanan</a>
</div>

<div class="card">
    <table class="table table-hover mb-0">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>No. Pesanan</th>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Tipe</th>
                <th>Keterangan</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse($pesanan as $i => $p)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td><code>{{ $p->nomor_pesanan }}</code></td>
                <td>{{ $p->produk->nama_produk ?? '-' }}</td>
                <td>{{ $p->jumlah_pesan }}</td>
                <td>
                    <span class="badge {{ $p->tipe === 'masuk' ? 'bg-success' : 'bg-danger' }}">
                        {{ strtoupper($p->tipe) }}
                    </span>
                </td>
                <td>{{ $p->keterangan ?? '-' }}</td>
                <td>{{ $p->created_at->format('d/m/Y') }}</td>
                <td class="d-flex gap-1">
                    {{-- Tombol Edit --}}
                    <button class="btn btn-warning btn-sm" onclick="bukaModal(
                        {{ $p->id }},
                        {{ $p->produk_id }},
                        {{ $p->jumlah_pesan }},
                        '{{ $p->tipe }}',
                        '{{ addslashes($p->keterangan) }}',
                        '{{ $p->nomor_pesanan }}'
                    )">Edit</button>

                    {{-- Tombol Hapus --}}
                    <form method="POST" action="/pesanan/{{ $p->id }}"
                          onsubmit="return confirm('Hapus pesanan {{ $p->nomor_pesanan }}?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="text-center text-muted">Belum ada pesanan.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">{{ $pesanan->links() }}</div>


<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h6 class="modal-title">Edit Pesanan — <code id="modalNomor"></code></h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="formEdit" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Produk</label>
                        <select name="produk_id" id="modalProduk" class="form-select" required>
                            @foreach($produk as $pr)
                                <option value="{{ $pr->id }}">
                                    {{ $pr->nama_produk }} (Stok: {{ $pr->jumlah_stok }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="jumlah_pesan" id="modalJumlah"
                               class="form-control" min="1" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tipe</label>
                        <select name="tipe" id="modalTipe" class="form-select" required>
                            <option value="masuk">Stok Masuk</option>
                            <option value="keluar">Stok Keluar</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keterangan (opsional)</label>
                        <textarea name="keterangan" id="modalKeterangan"
                                  class="form-control" rows="2"></textarea>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
function bukaModal(id, produkId, jumlah, tipe, keterangan, nomor) {
    document.getElementById('formEdit').action        = '/pesanan/' + id;
    document.getElementById('modalNomor').textContent = nomor;
    document.getElementById('modalJumlah').value      = jumlah;
    document.getElementById('modalKeterangan').value  = keterangan ?? '';
    document.getElementById('modalProduk').value      = produkId;
    document.getElementById('modalTipe').value        = tipe;

    new bootstrap.Modal(document.getElementById('modalEdit')).show();
}
</script>

@endsection
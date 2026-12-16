@extends('layouts.app')
@section('title', $listing->exists ? 'Edit Listing' : 'Pasang Listing Baru')
@section('content')
    @php
        use App\Support\Fmt;
        $tipe = old('tipe_layanan', $listing->tipe_layanan);
        $edit = $listing->exists;
        $pilihKat = old('category_id', $listing->category_id);
        $teksKat = old('kategori_lainnya');
        $pilihZone = old('safezone_id', $listing->safezone_id ?? ($listing->titik_cod_lainnya ? '__lainnya__' : ''));
        $teksCod = old('titik_cod_lainnya', $listing->titik_cod_lainnya);
    @endphp
    <div class="container">
        @include('layouts.partials.page-title', ['title' => $edit ? 'Edit Listing' : 'Pasang Listing Baru', 'sub' => 'Isi data barang sesuai kondisi sebenarnya agar pembeli percaya.'])
        <form action="{{ $edit ? route('listing.update', $listing->listing_id) : route('listing.store') }}" method="POST" enctype="multipart/form-data" class="card"><div class="card-body">
            @csrf @if ($edit) @method('PUT') @endif
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Mode transaksi</label>
                    <div class="btn-group w-100" role="group">
                        @foreach (['PRELOVED', 'SEWA', 'TUKAR_TAMBAH'] as $t)
                            <input type="radio" class="btn-check" name="tipe_layanan" id="t{{ $t }}" value="{{ $t }}" @checked($tipe === $t) @disabled($edit) onchange="ubahTipe(this.value)">
                            <label class="btn btn-outline-primary" for="t{{ $t }}">{{ Fmt::tipe($t) }}</label>
                        @endforeach
                    </div>
                </div>
                <div class="col-12 col-md-8"><label class="form-label">Judul & seri barang</label><input name="judul" value="{{ old('judul', $listing->judul) }}" class="form-control" required></div>
                <div class="col-12 col-md-4"><label class="form-label">Merek</label><input name="merek" value="{{ old('merek', $listing->merek) }}" class="form-control"></div>
                                <div class="col-12 col-md-4"><label class="form-label">Kategori sirkular</label>
                    <select name="category_id" id="selKategori" class="form-select" required>
                        @foreach ($kategori as $k)<option value="{{ $k->category_id }}" @selected((string) $pilihKat === (string) $k->category_id)>{{ $k->nama_kategori }}</option>@endforeach
                        <option value="__lainnya__" @selected($pilihKat === '__lainnya__')>+ Lainnya (tulis sendiri)</option>
                    </select>
                    <input type="hidden" name="kategori_lainnya" id="valKategori" value="{{ $teksKat }}">
                    <div class="text-small text-primary mt-1 d-none" id="noteKategori"></div></div>
                <div class="col-6 col-md-4"><label class="form-label">Kondisi</label>
                    <select name="kondisi" class="form-select">@foreach (['SEPERTI_BARU', 'BAIK', 'CUKUP', 'PERLU_PERBAIKAN'] as $k)<option value="{{ $k }}" @selected(old('kondisi', $listing->kondisi) === $k)>{{ Fmt::label($k) }}</option>@endforeach</select></div>
                <div class="col-6 col-md-4"><label class="form-label">Stok / unit</label><input type="number" name="stok" min="1" value="{{ old('stok', $listing->stok ?? 1) }}" class="form-control" required></div>

                <div class="col-12 col-md-4 f-harga"><label class="form-label">Harga produk (Rp)</label><input type="number" name="harga" min="1000" value="{{ old('harga', $listing->harga ?: '') }}" class="form-control"></div>
                <div class="col-12 col-md-4 f-sewa"><label class="form-label">Tarif sewa / hari (Rp)</label><input type="number" name="harga_sewa_per_hari" min="1000" value="{{ old('harga_sewa_per_hari', $listing->harga_sewa_per_hari) }}" class="form-control"></div>
                <div class="col-6 col-md-4 f-sewa"><label class="form-label">Deposit (Rp)</label><input type="number" name="deposit_sewa" min="0" value="{{ old('deposit_sewa', $listing->deposit_sewa) }}" class="form-control"></div>
                <div class="col-6 col-md-2 f-sewa"><label class="form-label">Min. hari</label><input type="number" name="min_durasi_hari" min="1" value="{{ old('min_durasi_hari', $listing->min_durasi_hari) }}" class="form-control"></div>
                <div class="col-6 col-md-2 f-sewa"><label class="form-label">Maks. hari</label><input type="number" name="max_durasi_hari" min="1" value="{{ old('max_durasi_hari', $listing->max_durasi_hari) }}" class="form-control"></div>
                <div class="col-12 f-preloved"><div class="form-check"><input type="checkbox" class="form-check-input" name="terima_tukar_tambah" value="1" id="ttt" @checked(old('terima_tukar_tambah', $listing->terima_tukar_tambah))><label for="ttt" class="form-check-label">Terima tukar tambah untuk barang ini</label></div></div>

                <div class="col-12 col-md-6"><label class="form-label">SafeZone serah terima</label>
                    <select name="safezone_id" id="selSafezone" class="form-select">
                        <option value="">— pilih saat pesanan diterima —</option>
                        @foreach ($safezones as $z)<option value="{{ $z->safezone_id }}" @selected((string) $pilihZone === (string) $z->safezone_id)>{{ $z->nama_lokasi }}</option>@endforeach
                        <option value="__lainnya__" @selected($pilihZone === '__lainnya__')>+ Lainnya (tulis sendiri)</option>
                                      </select>
                    <input type="hidden" name="titik_cod_lainnya" id="valCod" value="{{ $teksCod }}">
                    <div class="text-small text-primary mt-1 d-none" id="noteCod"></div></div>
                <div class="col-12 col-md-6"><label class="form-label">Setelah disimpan</label>{{-- BARIS BARU --}}
                    <select name="aksi_simpan" class="form-select"><option value="AJUKAN" @selected(old('aksi_simpan') === 'AJUKAN')>Ajukan ke admin untuk ditinjau</option><option value="DRAFT" @selected(old('aksi_simpan', 'DRAFT') === 'DRAFT')>Simpan sebagai draft</option></select>
                    <div class="text-small text-muted mt-1">Listing tayang di katalog setelah disetujui admin. Status saat ini: {{ $edit ? $listing->status : 'baru' }}</div></div>
                <div class="col-12"><label class="form-label">Kelengkapan & catatan khusus</label><textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $listing->deskripsi) }}</textarea></div>
                <div class="col-12"><label class="form-label">Spesifikasi (satu baris satu item, format <code>Nama: nilai</code>)</label><textarea name="spesifikasi_teks" rows="3" class="form-control" placeholder="Battery Health: 89%&#10;Kelengkapan: Fullset">{{ old('spesifikasi_teks', $spesifikasiTeks) }}</textarea></div>
                <div class="col-12"><label class="form-label">Foto barang asli (maks. 5, jpg/png/webp)</label><input type="file" name="foto[]" multiple accept="image/*" class="form-control">
                    @if ($gambar->count())<div class="d-flex gap-2 mt-2">@foreach ($gambar as $g)<img src="{{ Fmt::gambar($g->url_gambar) }}" style="width: 64px; height: 64px; object-fit: cover;" class="rounded" alt="">@endforeach</div>@endif</div>
            </div>
            <div class="mt-4 d-flex gap-2"><button class="btn btn-primary">Simpan Listing</button><a href="{{ route('listing.index', ['tab' => $tipe]) }}" class="btn btn-outline-secondary">Batal</a></div>
        </div></form>
    </div>
@endsection

@push('modals')
<div class="modal fade" id="modalLainnya" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mlJudul"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <label class="form-label" id="mlLabel"></label>
                <input type="text" class="form-control" id="mlInput" maxlength="150" autocomplete="off">
                <div class="text-small text-muted mt-2" id="mlHint"></div>
                <div class="text-danger text-small mt-1 d-none" id="mlError">Minimal 3 karakter.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="mlSimpan">Simpan</button>
            </div>
        </div>
    </div>
</div>
@endpush

@push('scripts')
<script>
    function ubahTipe(t) {
        document.querySelectorAll('.f-sewa').forEach(e => e.style.display = t === 'SEWA' ? '' : 'none');
        document.querySelectorAll('.f-harga').forEach(e => e.style.display = t === 'SEWA' ? 'none' : '');
        document.querySelectorAll('.f-preloved').forEach(e => e.style.display = t === 'PRELOVED' ? '' : 'none');
    }
    ubahTipe(@json($tipe));
     document.addEventListener('DOMContentLoaded', function () {
        const LAIN = '__lainnya__';
        const modalEl = document.getElementById('modalLainnya');
        const modal = new bootstrap.Modal(modalEl);
        const input = document.getElementById('mlInput');
        const err = document.getElementById('mlError');
        let aktif = null;

        const cfg = {
            kategori: {
                sel: document.getElementById('selKategori'), val: document.getElementById('valKategori'), note: document.getElementById('noteKategori'),
                judul: 'Jenis barang lainnya', label: 'Tulis jenis / kategori barangmu', max: 100,
                hint: 'Contoh: Alat Fotografi. Kategori ini ditambahkan ke daftar dan bisa dirapikan admin.',
                tampil: t => 'Kategori baru: ' + t
            },
            cod: {
                sel: document.getElementById('selSafezone'), val: document.getElementById('valCod'), note: document.getElementById('noteCod'),
                judul: 'Titik COD lainnya', label: 'Tulis lokasi COD yang kamu usulkan', max: 150,
                hint: 'Contoh: Kantin Fakultas Hukum. Lokasi ini bukan SafeZone Verified.',
                tampil: t => 'Usulan titik COD: ' + t + ' (belum SafeZone Verified)'
            }
        };

        function buka(k) {
            aktif = k;
            const c = cfg[k];
            document.getElementById('mlJudul').textContent = c.judul;
            document.getElementById('mlLabel').textContent = c.label;
            document.getElementById('mlHint').textContent = c.hint;
            input.maxLength = c.max;
            input.value = c.val.value;
            err.classList.add('d-none');
            modal.show();
        }

        function render(c, k) {
            const t = c.val.value.trim();
            if (c.sel.value === LAIN && t) {
                c.note.textContent = c.tampil(t) + ' · ';
                const a = document.createElement('a');
                a.href = '#'; a.textContent = 'ubah';
                a.addEventListener('click', e => { e.preventDefault(); buka(k); });
                c.note.appendChild(a);
                c.note.classList.remove('d-none');
            } else {
                c.note.classList.add('d-none');
            }
        }

        Object.entries(cfg).forEach(([k, c]) => {
            c.prev = c.sel.value === LAIN ? c.sel.options[0].value : c.sel.value;
            c.sel.addEventListener('change', () => {
                if (c.sel.value === LAIN) { buka(k); }
                else { c.prev = c.sel.value; c.val.value = ''; render(c, k); }
            });
            render(c, k);
        });

        modalEl.addEventListener('shown.bs.modal', () => input.focus());
        modalEl.addEventListener('hidden.bs.modal', () => {
            const k = aktif; if (!k) return;
            const c = cfg[k];
            if (!c.val.value.trim()) c.sel.value = c.prev;   // batal tanpa isi: kembalikan pilihan semula
            render(c, k);
            aktif = null;
        });

        function simpan() {
            const t = input.value.trim().replace(/\s+/g, ' ');
            if (t.length < 3) { err.classList.remove('d-none'); return; }
            const c = cfg[aktif];
            c.val.value = t; c.sel.value = LAIN;
            render(c, aktif);
            modal.hide();
        }
        document.getElementById('mlSimpan').addEventListener('click', simpan);
        input.addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); simpan(); } });
    });
</script>
@endpush

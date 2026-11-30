<input type="hidden" id="subtotalDetail" value="{{ $subtotal }}">

<div class="table-responsive">
    <table class="table table-sm table-bordered table-striped" id="tabelKeranjang">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th style="width:90px">Qty</th>
                <th>Satuan</th>
                <th>Batch</th>
                <th>Exp</th>
                <th>Harga</th>
                <th>Disc%</th>
                <th>Total</th>
                <th style="width:100px">Resep</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $i => $row)
                <tr data-id="{{ $row->id_dtrkasir }}">
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $row->nmbrg_dtrkasir }}@if ($row->kd_bundle)
                            <span class="badge bg-secondary">Bundle: {{ $row->nm_bundle }}</span>
                        @endif
                    </td>
                    <td><input type="number" min="0.01" step="any" class="form-control form-control-sm inline-qty" value="{{ $row->qty_dtrkasir }}"></td>
                    <td>{{ $row->sat_dtrkasir }}</td>
                    <td>{{ $row->no_batch }}</td>
                    <td>{{ $row->exp_date?->format('Y-m-d') }}</td>
                    <td class="text-end">{{ number_format($row->hrgjual_dtrkasir, 0, ',', '.') }}</td>
                    <td class="text-end">{{ $row->disc }}</td>
                    <td class="text-end total-cell">{{ number_format($row->hrgttl_dtrkasir, 0, ',', '.') }}</td>
                    <td>
                        <select class="form-select form-select-sm inline-resep">
                            <option value="TIDAK" @selected($row->resep === 'TIDAK')>TIDAK</option>
                            <option value="YA" @selected($row->resep === 'YA')>YA</option>
                        </select>
                    </td>
                    <td><button type="button" class="btn btn-danger btn-xs btn-hapus-detail">Hapus</button></td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="text-center">Belum ada item</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="row justify-content-end">
    <div class="col-lg-6">
        <div class="row align-items-center mb-2">
            <div class="col-5 text-end fw-bold">SUB TOTAL</div>
            <div class="col-7">
                <input type="text" class="form-control bg-dark text-white fw-bold text-end" id="totalAkhirDisplay" readonly>
            </div>
        </div>
        <div class="row align-items-center mb-2">
            <div class="col-5 text-end fw-bold">DISKON (% &amp; Nominal)</div>
            <div class="col-7">
                <div class="row g-1">
                    <div class="col-4">
                        <input type="number" class="form-control text-center" id="diskon1" value="0" min="0" max="100">
                    </div>
                    <div class="col-8">
                        <input type="text" class="form-control text-end" id="diskon2" value="0">
                    </div>
                </div>
            </div>
        </div>
        <div class="row align-items-center mb-2">
            <div class="col-5 text-end fw-bold">JUMLAH BAYAR</div>
            <div class="col-7">
                <div class="row g-1">
                    <div class="col-8">
                        <input type="text" class="form-control text-end" id="dp_bayar" value="0">
                    </div>
                    <div class="col-4 d-grid">
                        <button type="button" class="btn btn-primary" id="btnEnterJumlahBayar">Enter</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="row align-items-center mb-2">
            <div class="col-5 text-end fw-bold">JENIS BAYAR</div>
            <div class="col-7">
                <select class="form-control" id="id_carabayar">
                    @foreach ($carabayarList as $cb)
                        <option value="{{ $cb->id_carabayar }}">{{ $cb->nm_carabayar }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="row align-items-center mb-2">
            <div class="col-5 text-end fw-bold">KEMBALIAN</div>
            <div class="col-7">
                <input type="text" class="form-control bg-dark text-white fw-bold text-end" id="kembalianDisplay" readonly>
            </div>
        </div>
    </div>
</div>

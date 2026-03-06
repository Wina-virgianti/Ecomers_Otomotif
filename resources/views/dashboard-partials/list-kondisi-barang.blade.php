<div class="card-body">
    @if(isset($kondisiBaik))
        @php
            $kondisis = [
                [
                    'judul'  => 'Baik',
                    'jumlah' => $jumlahBarang,
                    'kondisi'=> $kondisiBaik,
                    'color'  => 'success',
                ],
                [
                    'judul'  => 'Rusak Ringan',
                    'jumlah' => $jumlahBarang,
                    'kondisi'=> $kondisiRusakRingan,
                    'color'  => 'warning',
                ],
                [
                    'judul'  => 'Rusak Berat',
                    'jumlah' => $jumlahBarang,
                    'kondisi'=> $kondisiRusakBerat,
                    'color'  => 'danger',
                ],
            ];
        @endphp

        @foreach ($kondisis as $kondisi)
            @php
                extract($kondisi);
            @endphp

            <x-progress-kondisi :judul="$judul" :jumlah="$jumlah" :kondisi="$kondisi" :color="$color" />
        @endforeach
    @else
        <div class="text-muted">Ringkasan kondisi barang tidak tersedia (kolom 'kondisi' telah dihapus).</div>
    @endif
</div>

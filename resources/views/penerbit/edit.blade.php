@include('layout.header')
    <h3>Buat Penerbit</h3>
    <form action="{{ route('penerbit.update', $penerbit->id) }}" method="POST">
        @csrf
        @method('PUT')
        <table>
            <tr>
                <td>Nama Penerbit</td>
                <td><input type="text" name="nama_penerbit" value="{{ $penerbit->nama_penerbit }}"></td>
            </tr>
            <tr>
                <td colspan="2">
                    <button type="submit" class="tombol">Simpan</button>
                </td>
            </tr>
        </table>
@include('layout.footer')
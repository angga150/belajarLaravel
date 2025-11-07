@include('layout.header')
    <h3>Buat Kategori</h3>
    <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
        @csrf
        @method('PUT')
        <table>
            <tr>
                <td>Nama Kategori</td>
                <td><input type="text" name="nama_kategori" value="{{ $kategori->nama_kategori }}"></td>
            </tr>
            <tr>
                <td colspan="2">
                    <button type="submit" class="tombol">Simpan</button>
                </td>
            </tr>
        </table>
@include('layout.footer')
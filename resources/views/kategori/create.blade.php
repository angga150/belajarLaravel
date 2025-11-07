@include('layout.header')
    <h3>Buat Kategori</h3>
    <form action="{{ route('kategori.store') }}" method="POST">
        @csrf
        <table>
            <tr>
                <td>Nama Kategori</td>
                <td><input type="text" name="nama_kategori" placeholder="masukan nama kategori" required></td>
            </tr>
            <tr>
                <td colspan="2">
                    <button type="submit" class="tombol">Simpan</button>
                </td>
            </tr>
        </table>
@include('layout.footer')
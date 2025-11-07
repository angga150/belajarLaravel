@include('layout.header')
    <h3>Buat Penerbit</h3>
    <form action="{{ route('penerbit.store') }}" method="POST">
        @csrf
        <table>
            <tr>
                <td>Nama Penerbit</td>
                <td><input type="text" name="nama_penerbit" placeholder="masukan nama penerbit" required></td>
            </tr>
            <tr>
                <td colspan="2">
                    <button type="submit" class="tombol">Simpan</button>
                </td>
            </tr>
        </table>
@include('layout.footer')
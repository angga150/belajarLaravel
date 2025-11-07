@include('layout.header')
    <h3>Detail Buku</h3>
    <table>
        <tbody>
            <tr>
                <td>judul buku</td>
                <td>{{ $buku->judul }}</td>
            </tr>
            <tr>
                <td>Pengarang</td>
                <td>{{ $buku->pengarang }}</td>
            </tr>
            <tr>
                <td>Tahun Terbit</td>
                <td>{{ $buku->tahun_terbit }}</td>
            </tr>
            <tr>
                <td>Penerbit</td>
                <td>{{ $buku->penerbit->nama_penerbit }}</td>
            </tr>
            <tr>
                <td>Kategori</td>
                <td>{{ $buku->kategori->nama_kategori }}</td>
            </tr>
        </tbody>
    </table>
@include('layout.footer')
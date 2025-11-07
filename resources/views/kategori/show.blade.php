@include('layout.header')
    <h3>Detail Kategori</h3>
    <table>
        <tbody>
            <tr>
                <td>Nama Kategori</td>
                <td>{{ $kategori->nama_kategori }}</td>
            </tr>
        </tbody>
    </table>
@include('layout.footer')
@include('layout.header')
    <h3>Detail Penerbit</h3>
    <table>
        <tbody>
            <tr>
                <td>Nama Penerbit</td>
                <td>{{ $penerbit->nama_penerbit }}</td>
            </tr>
        </tbody>
    </table>
@include('layout.footer')
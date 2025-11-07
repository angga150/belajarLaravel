@include('layout.header')
    <h3>Buat Buku</h3>
    <form action="{{ route('buku.store') }}" method="POST">
        @csrf
        <table>
            <tr>
                <td>Judul Buku</td>
                <td><input type="text" name="judul" placeholder="masukan nama buku" required></td>
            </tr>
            <tr>
                <td>Pengarang</td>
                <td><input type="text" name="pengarang" placeholder="masukan nama pengarang" required></td>
            <tr>
                <td>Tahun Terbit</td>
                <td><input type="number" name="tahun_terbit" placeholder="masukan tahun terbit" required></td>
            </tr>
            <tr>
                <td>Penerbit</td>
                <td>
                    <select name="penerbit_id" required>
                        <option value="" disabled selected>Pilih Penerbit</option>
                        @foreach($penerbit as $p)
                            <option value="{{ $p->id }}">{{ $p->nama_penerbit }}</option>
                        @endforeach
                    </select>
                </td>
            </tr>
            <tr>
                <td>Kategori</td>
                <td>    
                    <select name="kategori_id" required>
                        <option value="" disabled selected>Pilih Kategori</option>
                        @foreach($kategori as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                        @endforeach
                    </select>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <button type="submit" class="tombol">Simpan</button>
                </td>
            </tr>
        </table>
    </form>
@include('layout.footer')
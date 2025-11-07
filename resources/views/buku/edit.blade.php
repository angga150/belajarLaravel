@include('layout.header')
    <h3>Edit Buku</h3>
    <form action="{{ route('buku.update', $buku->id) }}" method="POST">
        @csrf
        @method('PUT')
        <table>
            <tr>
                <td>Judul Buku</td>
                <td><input type="text" name="judul" value="{{ $buku->judul }}" required></td>
            </tr>
            <tr>
                <td>Pengarang</td>
                <td><input type="text" name="pengarang" value="{{ $buku->pengarang }}" required></td>   
            <tr>
                <td>Tahun Terbit</td>
                <td><input type="number" name="tahun_terbit" value="{{ $buku->tahun_terbit }}" required></td>
            </tr>
            <tr>
                <td>Penerbit</td>   
                <td>
                    <select name="penerbit_id" required>
                        <option value="" disabled selected>Pilih Penerbit</option>
                        @foreach($penerbit as $p)
                            <option value="{{ $p->id }}" {{ $buku->penerbit_id == $p->id ? 'selected' : '' }}>{{ $p->nama_penerbit }}</option>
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
                            <option value="{{ $k->id }}" {{ $buku->kategori_id == $k->id ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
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
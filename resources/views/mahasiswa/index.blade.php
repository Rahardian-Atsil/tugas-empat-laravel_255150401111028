<hr>
    Nama: Mohammad Rahardian Atsil Qushoyyi <br>
    NIM : 255150401111028
<hr>
<h1>Data Mahasiswa</h1>

<table border="1" cellpadding = "10">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>NIM</th>
        <th>Jurusan</th>
    </tr>

    @foreach($data as $m)
    <tr>
        <td>{{ $m->ID}}</td>
        <td>{{ $m->NAMA }}</td>
        <td>{{ $m->NIM }}</td>
        <td>{{ $m->JURUSAN}}</td>
    </tr>
    @endforeach
</table>
<hr>
<h2>Insert Data Mahasiswa</h2>
<form action="/mahasiswa/store" method="POST">
    @csrf

    Nama: <br> 
    <input type="text" name="NAMA"><br><br>
    NIM: <br>
    <input type="text" name="NIM"><br><br>
    Jurusan: <br>
    <input type="text" name="JURUSAN"><br><br>

    <button type="submit">Simpan</button>
</form>
<hr>

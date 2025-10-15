<!-- 
Nama : Muhamad Hilman Nur Hakim
NIM : 220102050 
-->

<!DOCTYPE html>
<html>
<head>
    <title>Biodata</title>
</head>
<body bgcolor="blue" text="yellow">
    <center>
        <h1>BIODATA</h1>
        <form action="">
            <table>
                <tr>
                    <td>NIM</td>
                    <td>:</td>
                    <td><input id="nim" type="text" style="width:100px;"/></td>
                    <td rowspan="6">
                        <img src="gambar2.png" height="120" width="100" border="1"/>
                    </td>
                </tr>
                <tr>
                    <td>Nama</td>
                    <td>:</td>
                    <td><input id="nama" type="text"/></td>
                </tr>
                <tr>
                    <td>Tempat Lahir</td>
                    <td>:</td>
                    <td><input id="tempat_lahir" type="text"/></td>
                </tr>
                <tr>
                    <td>Tanggal Lahir</td>
                    <td>:</td>
                    <td><input id="tanggal_lahir" type="date"/></td>
                </tr>
                <tr>
                    <td>Jenis Kelamin</td>
                    <td>:</td>
                    <td>
                        <input type="radio" name="jk" value="Laki-laki"/>Laki-laki
                        <input type="radio" name="jk" value="Perempuan"/>Perempuan
                    </td>
                </tr>
                <tr>
                    <td>Hobi</td>
                    <td>:</td>
                    <td>
                        <input type="checkbox" id="hobi1" value="Mengarang"/>Mengarang<br>
                        <input type="checkbox" id="hobi2" value="Catur"/>Catur<br>
                        <input type="checkbox" id="hobi3" value="Memprogram"/>Memprogram<br>
                    </td>
                </tr>
                <tr>
                    <td>Agama</td>
                    <td>:</td>
                    <td>
                        <select id="agama">
                            <option>Islam</option>
                            <option>Kristen</option>
                            <option>Hindu</option>
                            <option>Buddha</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Keterangan</td>
                    <td>:</td>
                    <td><textarea id="keterangan"></textarea></td>
                </tr>
                <tr>
                    <td colspan="4" align="right">
                        <input type="button" onclick="pesan()" value="SIMPAN"/>
                    </td>
                </tr>
            </table>
        </form>
    </center>
</body>
</html>

<script>
    function pesan() {
        var nim = document.getElementById("nim").value;
        var nama = document.getElementById("nama").value;
        var tempat_lahir = document.getElementById("tempat_lahir").value;
        var tanggal_lahir = document.getElementById("tanggal_lahir").value;
        var jenis_kelamin = document.querySelector('input[name="jk"]:checked')?.value || "";
        var hobi = [];
        if (document.getElementById("hobi1").checked) hobi.push("Mengarang");
        if (document.getElementById("hobi2").checked) hobi.push("Catur");
        if (document.getElementById("hobi3").checked) hobi.push("Memprogram");
        var agama = document.getElementById("agama").value;
        var keterangan = document.getElementById("keterangan").value;

        alert(
            "NIM: " + nim + "\n" +
            "Nama: " + nama + "\n" +
            "Tempat Lahir: " + tempat_lahir + "\n" +
            "Tanggal Lahir: " + tanggal_lahir + "\n" +
            "Jenis Kelamin: " + jenis_kelamin + "\n" +
            "Hobi: " + hobi.join(", ") + "\n" +
            "Agama: " + agama + "\n" +
            "Keterangan: " + keterangan
        );
    }
</script>

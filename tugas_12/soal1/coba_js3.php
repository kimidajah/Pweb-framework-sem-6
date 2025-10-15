<center>
<table>
	<tr>
		<td>NIM</td><td>:</td><td><input id="nim" type='text'/></td>
	</tr>
	<tr>
		<td>Nama</td><td>:</td><td><input id="nama" type='text'/></td>
	</tr>
	<tr>
		<td>Asal</td><td>:</td><td><input id="asal" type='text'/></td>
		<td><button onclick="test()">Add Row</button></td>
	</tr>
</table>

<hr/>
<table id="myTable" border='1'>
	<tr>
		<th>NIM</th>
		<th>Nama</th>
		<th>Asal</th>
	</tr>
	<tr>
		<td>123456789</td>
		<td>Agus Budiman</td>
		<td>Surabaya</td>
	</tr>
</table>
</center>
<script>
	function test() {
		var table = document.getElementById("myTable");
		var row = table.insertRow(-1);
		var cell1 = row.insertCell(0);
		var cell2 = row.insertCell(1);
		var cell3 = row.insertCell(2);
		cell1.innerHTML = document.getElementById("nim").value;
		cell2.innerHTML = document.getElementById("nama").value;		
		cell3.innerHTML = document.getElementById("asal").value;		
	}
</script>
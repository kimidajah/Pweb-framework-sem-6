<!DOCTYPE html>
<html>
	<script>
		function tesHide() {
			var table = document.getElementById("myTable");
			table.style.visibility = "hidden"; 
		}
		function tesShow() {
			var table = document.getElementById("myTable");
			table.style.visibility = "visible"; 
		}
		function test() {
			var table = document.getElementById("myTable");
			var row = table.insertRow(-1);
			var cell1 = row.insertCell(0);
			var cell2 = row.insertCell(1);
			var cell3 = row.insertCell(2);
			cell1.innerHTML = "X";
			cell2.innerHTML = "Y";		
			cell3.innerHTML = "Z";		
		}
	</script>
	<body>		
		<button onClick="test()">Add Row</button>
		<table id="myTable" border=1>
			<tr><td>A</td><td>B</td><td>B</td></tr>
			<tr><td>D</td><td>E</td><td>B</td></tr>
		</table>
		<button onClick="alert('test')">Test Alert</button>
		<button onClick="tesHide()">Test Hide</button>
		<button onClick="tesShow()">Test Show</button>
	</body>
</html>
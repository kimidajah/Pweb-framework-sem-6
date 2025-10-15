<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator</title>
    <style>
        td { width: 60px; height: 60px; text-align: center; }
        table { border-collapse: collapse; }
        button { width: 60px; height: 60px; font-size: 18px; }
        .nol { width: 125px; }
        #layar {
            width: 245px;
            height: 40px;
            font-size: 20px;
            text-align: right;
            margin-bottom: 10px;
        }
    </style>
    <script>
        let ekspresi = '';

        function hitung(par) {
            const tx = document.getElementById("layar");

            if (par === 'C') {
                ekspresi = '';
                tx.value = '0';
            } else if (par === '=') {
                try {
                    ekspresi = ekspresi.replace(/[^0-9+\-*/.]/g, '');
                    const hasil = eval(ekspresi);
                    tx.value = hasil;
                    ekspresi = hasil.toString(); // simpan hasil untuk operasi berikutnya
                } catch {
                    tx.value = 'Err';
                    ekspresi = '';
                }
            } else {
                ekspresi += par;
                tx.value = ekspresi;
            }
        }

        // Event listener untuk keyboard
        document.addEventListener('keydown', function(e) {
            const key = e.key;

            if (!isNaN(key)) {
                hitung(key); // angka 0-9
            } else if (['+', '-', '*', '/'].includes(key)) {
                hitung(key);
            } else if (key === '.' || key === ',') {
                hitung('.');
            } else if (key === 'Enter') {
                hitung('=');
            } else if (key === 'Backspace') {
                ekspresi = ekspresi.slice(0, -1);
                document.getElementById("layar").value = ekspresi || '0';
            } else if (key === 'Escape') {
                hitung('C');
            }
        });
    </script>
</head>
<body>
    <table border="1">
        <tr>
            <td colspan="4"><input type="text" id="layar" value="0" readonly /></td>
        </tr>
        <tr>
            <td><button onClick="hitung('7')">7</button></td>
            <td><button onClick="hitung('8')">8</button></td>
            <td><button onClick="hitung('9')">9</button></td>
            <td><button onClick="hitung('/')">/</button></td>
        </tr>
        <tr>
            <td><button onClick="hitung('4')">4</button></td>
            <td><button onClick="hitung('5')">5</button></td>
            <td><button onClick="hitung('6')">6</button></td>
            <td><button onClick="hitung('*')">*</button></td>
        </tr>
        <tr>
            <td><button onClick="hitung('1')">1</button></td>
            <td><button onClick="hitung('2')">2</button></td>
            <td><button onClick="hitung('3')">3</button></td>
            <td><button onClick="hitung('-')">-</button></td>
        </tr>
        <tr>
            <td colspan="2"><button class="nol" onClick="hitung('0')">0</button></td>
            <td><button onClick="hitung('.')">.</button></td>
            <td><button onClick="hitung('+')">+</button></td>
        </tr>
        <tr>
            <td colspan="2"><button class="nol" onClick="hitung('C')">C</button></td>
            <td colspan="2"><button style="width:125px" onClick="hitung('=')">=</button></td>
        </tr>
    </table>
</body>
</html>

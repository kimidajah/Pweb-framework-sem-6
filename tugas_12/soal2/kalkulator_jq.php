<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator</title>
    <style>
        td { width: 50px; height: 50px; text-align: center; }
        table { border-collapse: collapse; }
        button { width: 60px; height: 60px; font-size: 18px; }
        .nol { width: 135px; }
        #layar {
            width: 280px;
            height: 40px;
            text-align: right;
            font-size: 20px;
        }
    </style>
    <script src="jquery-3.2.1.min.js"></script>
    <script>
    $(document).ready(function () {
        let ekspresi = '';

        function updateLayar() {
            $("#layar").val(ekspresi === '' ? '0' : ekspresi);
        }

        function hitung(isi) {
            if (isi === 'C') {
                ekspresi = '';
            } else if (isi === '=') {
                try {
                    const hasil = eval(ekspresi); // ekspresi sudah aman
                    ekspresi = hasil.toString();
                } catch {
                    ekspresi = 'Err';
                }
            } else if (isi === '⌫') {
                ekspresi = ekspresi.slice(0, -1);
            } else {
                // Ubah simbol X menjadi * langsung saat input dari tombol
                if (isi === 'X') isi = '*';
                ekspresi += isi;
            }
            updateLayar();
        }

        // Klik tombol
        $("button").click(function () {
            let isi = $(this).text();
            hitung(isi);
        });

        // Input dari keyboard
        $(document).keydown(function (e) {
            const key = e.key;
            if (!isNaN(key)) {
                hitung(key);
            } else if (['+', '-', '*', '/', '.', '(', ')'].includes(key)) {
                hitung(key);
            } else if (key === 'Enter') {
                e.preventDefault();
                hitung('=');
            } else if (key === 'Backspace') {
                e.preventDefault();
                hitung('⌫');
            } else if (key === 'Escape') {
                e.preventDefault();
                hitung('C');
            }
        });

        updateLayar(); // Inisialisasi awal
    });
    </script>
</head>
<body>
    <table border="1">
        <tr>
            <td colspan="4">
                <input type="text" id="layar" value="0" readonly />
            </td>
        </tr>
        <tr>
            <td><button>7</button></td>
            <td><button>8</button></td>
            <td><button>9</button></td>
            <td><button>-</button></td>
        </tr>
        <tr>
            <td><button>4</button></td>
            <td><button>5</button></td>
            <td><button>6</button></td>
            <td><button>X</button></td>
        </tr>
        <tr>
            <td><button>1</button></td>
            <td><button>2</button></td>
            <td><button>3</button></td>
            <td><button>/</button></td>
        </tr>
        <tr>
            <td colspan="2"><button class="nol">0</button></td>
            <td><button>=</button></td>
            <td><button>+</button></td>
        </tr>
        <tr>
            <td colspan="2"><button class="nol" style="background-color:lightcoral;">C</button></td>
            <td colspan="2"><button style="width:135px">⌫</button></td>
        </tr>
    </table>
</body>
</html>

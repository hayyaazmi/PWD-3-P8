<?php
require_once "musik.php";
$msk = new Musik();
$table = "musik";
$row = $msk->tampilData($table);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Musik</title>
    <style>
        *{
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body{
            font-family: "Segoe UI", system-ui, -apple-system, Arial, sans-serif;
            background-color: #f3f4f6;
            color: #1f2937;
            line-height: 1.5;
        }

        header{
            background-color: #374151;
            color: #ffffff;
            text-align: center;
            padding: 56px 20px 80px;
        }

        header h1{
            font-size: 32px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        header p{
            margin-top: 8px;
            color: #d1d5db;
            font-size: 15px;
        }

        main{
            max-width: 960px;
            margin: -48px auto 40px;
            padding: 0 20px;
        }

        .kartu{
            background-color: #ffffff;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(31, 41, 55, 0.12);
            overflow: hidden;
        }

        .kartu-atas{
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 24px;
            border-bottom: 1px solid #e5e7eb;
        }

        .kartu-atas h2{
            font-size: 17px;
            color: #374151;
        }

        .jumlah{
            background-color: #f3f4f6;
            color: #6b7280;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 13px;
        }

        .tabel-bungkus{
            overflow-x: auto;
        }

        table{
            width: 100%;
            border: none;
            border-collapse: collapse;
        }

        th, td{
            border: none;
            padding: 14px 24px;
            text-align: left;
        }

        th{
            background-color: #f9fafb;
            color: #6b7280;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 1px solid #e5e7eb;
        }

        td{
            border-bottom: 1px solid #e5e7eb;
            font-size: 15px;
        }

        tbody tr:last-child td{
            border-bottom: none;
        }

        tbody tr:hover{
            background-color: #f9fafb;
        }

        td.judul{
            font-weight: 600;
            color: #1f2937;
        }

        td.genre{
            color: #6b7280;
        }

        td.tahun{
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        footer{
            text-align: center;
            padding: 0 20px 30px;
            color: #6b7280;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <header>
        <h1>Tabel Musik Favorit Saya</h1>
        <p>Daftar lagu yang selalu saya dengar :]</p>
    </header>

    <main>
        <div class="kartu">
            <div class="kartu-atas">
                <h2>Daftar Lagu</h2>
                <span class="jumlah"><?= count($row); ?> lagu</span>
            </div>

            <div class="tabel-bungkus">
                <table border="1">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Artis</th>
                            <th>Genre</th>
                            <th>Tahun Rilis</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach($row as $data){
                        ?>
                        <tr>
                            <td class="judul"><?=$data['judul'];?></td>
                            <td><?=$data['artis'];?></td>
                            <td class="genre"><?=$data['genre'];?></td>
                            <td class="tahun"><?=$data['tahun'];?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
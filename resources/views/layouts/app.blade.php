<!DOCTYPE html>
<html>
<head>
    <title>Aplikasi Produk</title>

    <style>
        body {
            font-family: Arial;
            margin: 0;
            background: #f4f4f4;
        }

        .navbar {
            background: #2c3e50;
            color: white;
            padding: 15px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-right: 15px;
        }

        .container {
            padding: 20px;
        }

        .btn {
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 4px;
            color: white;
        }

        .btn-add { background: #27ae60; }
        .btn-edit { background: #2980b9; }
        .btn-delete { background: #c0392b; }
        .btn-logout { background: #7f8c8d; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            background: white;
        }

        table, th, td {
            border: 1px solid #ccc;
        }

        th {
            background: #34495e;
            color: white;
        }

        th, td {
            padding: 10px;
            text-align: center;
        }

        .alert {
            background: #2ecc71;
            color: white;
            padding: 10px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <b>Aplikasi Manajemen Produk</b> |

        <a href="/products">Produk</a>

        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button class="btn btn-logout">Logout</button>
        </form>
    </div>

    <div class="container">
        {{ $slot }}
    </div>

</body>
</html>
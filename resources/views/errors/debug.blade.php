<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Debug Error</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            padding: 30px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        .card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 3px 15px rgba(0,0,0,.08);
            margin-bottom: 20px;
        }

        .title {
            color: #dc3545;
            margin-bottom: 20px;
        }

        .label {
            font-weight: bold;
            margin-bottom: 8px;
        }

        .error {
            background: #fff3f3;
            border: 1px solid #f5c2c7;
            color: #842029;
            padding: 15px;
            border-radius: 6px;
            white-space: pre-wrap;
            word-break: break-word;
        }

        .code {
            background: #212529;
            color: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
            overflow-x: auto;
            white-space: pre-wrap;
            word-break: break-word;
            font-family: Consolas, monospace;
            font-size: 13px;
        }

        .btn {
            display: inline-block;
            padding: 10px 18px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <h2 class="title">
            ⚠️ Terjadi Error
        </h2>

        <div class="label">
            Pesan Error
        </div>

        <div class="error">
            {{ $message }}
        </div>

    </div>


    <div class="card">

        <div class="label">
            File
        </div>

        <div class="code">
            {{ $file }}
        </div>

        <br>

        <div class="label">
            Line
        </div>

        <div class="code">
            {{ $line }}
        </div>

    </div>


    <div class="card">

        <div class="label">
            Trace
        </div>

        <div class="code">
            {{ $trace }}
        </div>

    </div>


    <a href="{{ url()->previous() }}" class="btn">
        ← Kembali
    </a>

</div>

</body>
</html>


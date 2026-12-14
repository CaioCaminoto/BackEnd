<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulo ?? 'SENAI Supply MVC') ?></title>
    <style>
        body { font-family: Arial, sans-serif; background: #0f172a; margin: 0; color: #f8fafc; }
        header { background: #1e293b; padding: 14px 28px; border-bottom: 1px solid #334155; }
        header a { color: #38bdf8; text-decoration: none; font-weight: bold; }
        .container { max-width: 1000px; margin: 30px auto; padding: 0 20px; }
        .card { background: #1e293b; border-radius: 8px; padding: 25px; border: 1px solid #334155; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 0.9rem; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #334155; }
        th { color: #94a3b8; background: #0f172a; }
        a { color: #38bdf8; }
        .btn { background: #0284c7; color: white; padding: 6px 12px; border-radius: 5px; border: none; cursor: pointer; }
        .btn-danger { background: #dc2626; }
        .aviso { background: #0f172a; padding: 10px; border-left: 4px solid #fbbf24; margin-bottom: 15px; }
    </style>
</head>
<body>
<header><a href="/produtos">📦 SENAI Supply MVC</a></header>
<div class="container">

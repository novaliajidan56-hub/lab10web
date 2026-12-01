<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Modular PHP OOP</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f8; }
        header, footer { background: #1e293b; color: #fff; padding: 15px 20px; }
        .layout { display: flex; min-height: 80vh; }
        nav { width: 220px; background: #334155; padding: 20px; display: flex; flex-direction: column; gap: 10px; }
        nav a { color: #fff; text-decoration: none; padding: 8px; border-radius: 4px; }
        nav a:hover { background: #475569; }
        main { flex: 1; padding: 20px; background: #fff; margin: 20px; border-radius: 8px; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
        th { background: #f1f5f9; }
        button { padding: 8px 14px; background: #2563eb; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #1d4ed8; }
    </style>
</head>
<body>
<header><h1>Aplikasi Modular PHP OOP</h1></header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>

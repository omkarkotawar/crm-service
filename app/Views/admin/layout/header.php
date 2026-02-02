<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <meta charset="UTF-8">
</head>
<body>

<!-- ADMIN LAYOUT WRAPPER -->
<div style="display:flex; min-height:100vh;">

    <!-- SIDEBAR -->
    <div style="width:200px; border-right:1px solid #000; padding:10px;">
        <?= view('admin/layout/sidebar') ?>
    </div>

    <!-- MAIN CONTENT -->
    <div style="flex:1; padding:20px;">

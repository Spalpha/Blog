<!DOCTYPE html>
<html lang="so">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SP_XMO Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; display: flex; flex-direction: column; min-height: 100vh; }
        .main-wrapper { flex: 1; }
        .blog-header { background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white; padding: 40px 0; }
        .card { border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        footer { background-color: #212529; color: #ced4da; padding: 30px 0; margin-top: auto; }
    </style>
</head>
<body>
<div class="main-wrapper">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center text-warning" href="index.php">
                <img src="sp.logo.png" alt="Logo" width="40" height="40" class="d-inline-block align-top me-2 rounded-circle" style="object-fit: cover;">
                SP_XMO
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php"><i class="fas fa-home me-1"></i>Hoyga</a></li>
                    <li class="nav-item"><a class="nav-link" href="create-post.php"><i class="fas fa-pen me-1"></i>Qor Maqaal</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php"><i class="fas fa-info-circle me-1"></i>Nagu Saabsan</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php"><i class="fas fa-envelope me-1"></i>Nala Xiriir</a></li>
                </ul>
            </div>
        </div>
    </nav>
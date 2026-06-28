<?php 
include 'db.php'; 

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);
    
    if(!empty($title) && !empty($content)) {
        $sql = "INSERT INTO posts (title, content) VALUES ('$title', '$content')";
        if($conn->query($sql)) {
            $message = "<div class='alert alert-success'>Maqaalka waa la daabacay si guul leh! <a href='index.php'>Eeg Bogga Hore</a></div>";
        } else {
            $message = "<div class='alert alert-danger'>Khalad ayaa dhacay: " . $conn->error . "</div>";
        }
    } else {
        $message = "<div class='alert alert-warning'>Fadlan buuxi meelaha bannaan oo dhan!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="so">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Qor Maqaal Cusub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold text-warning" href="index.php">MyBlog</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php">Ku laabo Hoyga</a>
            </div>
        </div>
    </nav>

    <div class="container my-5" style="max-width: 700px;">
        <div class="card p-4 shadow-sm">
            <h2 class="fw-bold mb-4 text-center">Qor Maqaal Cusub</h2>
            
            <?php echo $message; ?>

            <form action="create-post.php" method="POST">
                <div class="mb-3">
                    <label for="title" class="form-label fw-bold">Cinwaanka Maqaalka</label>
                    <input type="text" class="form-control" id="title" name="title" required placeholder="Geli cinwaan soo jiidasho leh">
                </div>
                <div class="mb-3">
                    <label for="content" class="form-label fw-bold">Muxuubka/Qoraalka</label>
                    <textarea class="form-control" id="content" name="content" rows="6" required placeholder="Halkan ku qor maqaalkaaga oo dhammaystiran..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-bold">Daabac Maqaalka</button>
            </form>
        </div>
    </div>

</body>
</html>
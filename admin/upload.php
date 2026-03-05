<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require 'config.php';

$currentPage = basename($_SERVER['PHP_SELF']);

/* =====================================================
   SITE SECTION IMAGE / VIDEO UPLOAD
===================================================== */
if(isset($_POST['upload_section'])){

    $section = $_POST['section_key'];
    $title   = trim($_POST['title']);
    $subtitle= trim($_POST['subtitle']);

    $file = $_FILES['section_media'];
    $fileName = time().'_'.$file['name'];
    $tmp  = $file['tmp_name'];
    $size = $file['size'];

    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    // image & video formats
    $imageExt = ['jpg','jpeg','png','webp'];
    $videoExt = ['mp4','webm','ogg'];

    if(in_array($ext,$imageExt)){
        $mediaType = 'image';
        $folder = "../uploads/sections/images/";
    }
    elseif(in_array($ext,$videoExt)){
        $mediaType = 'video';
        $folder = "../uploads/sections/videos/";
    }
    else{
        echo "<script>alert('Invalid file type');</script>";
        return;
    }

    if($size > 5*1024*1024){
        echo "<script>alert('File must be under 5MB');</script>";
        return;
    }

    if(!is_dir($folder)){
        mkdir($folder,0755,true);
    }

    if(move_uploaded_file($tmp, $folder.$fileName)){

        $stmt = $conn->prepare("
            INSERT INTO site_sections 
            (section_key, media_type, file_name, title, subtitle)
            VALUES (?,?,?,?,?)
        ");

        $stmt->execute([
            $section,
            $mediaType,
            $fileName,
            $title,
            $subtitle
        ]);

        echo "<script>alert('Section media uploaded successfully');</script>";
    }
    else{
        echo "<script>alert('Upload failed');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<title>Media Management</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="style.css">
<link rel="stylesheet"
 href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<!-- ================= TOPBAR ================= -->
<div class="topbar">
    <button class="menu-btn" onclick="toggleSidebar()">
        <i class="fa-solid fa-bars"></i>
    </button>
    <span>Media Management</span>
</div>

<!-- ================= SIDEBAR ================= -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h2>RC Rana</h2>
        <button class="close-btn" onclick="toggleSidebar()">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <a href="dashboard.php" class="<?= ($currentPage=='dashboard.php')?'active':'' ?>">
        <i class="fa-solid fa-chart-line"></i> Dashboard
    </a>

    <a href="upload.php" class="<?= ($currentPage=='upload.php')?'active':'' ?>">
        <i class="fa-solid fa-photo-film"></i> Media Management
    </a>

    <a href="logout.php">
        <i class="fa-solid fa-right-from-bracket"></i> Logout
    </a>
</div>

<!-- ================= MAIN ================= -->
<div class="main">

<h1><i class="fa-solid fa-folder-open"></i> Media Management</h1>
<p class="page-subtitle">Upload & manage projects and media</p>

<h2><i class="fa-solid fa-image"></i> Upload Site Section Media</h2>

<form method="POST" enctype="multipart/form-data" class="upload-form">

    <div class="form-group">
        <label>Select Section</label>
        <select name="section_key" required>
            <option value="">-- Select Section --</option>
            <option value="hero">Hero Section</option>
            <option value="about">About / Why Choose</option>
            <option value="services">Services</option>
            <option value="equipment">Equipment</option>
            <option value="projects">Projects</option>
            <option value="testimonials">Testimonials</option>
        </select>
    </div>

    <div class="form-group">
        <label>Title (optional)</label>
        <input type="text" name="title">
    </div>

    <div class="form-group">
        <label>Subtitle (optional)</label>
        <input type="text" name="subtitle">
    </div>

    <div class="form-group">
        <label>Upload Image / Video</label>
        <input type="file" name="section_media" required>
        <small>Allowed: JPG, PNG, WEBP, MP4</small>
    </div>

    <button name="upload_section" class="btn-gold">
        <i class="fa-solid fa-upload"></i> Upload
    </button>

</form>



<!-- ===== UPLOAD PROJECT ===== -->
<div class="quick-card">
<h2><i class="fa-solid fa-cloud-arrow-up"></i> Upload New Project</h2>

<form method="POST" enctype="multipart/form-data" class="upload-form">

    <div class="form-group">
        <label>Project Title</label>
        <input type="text" name="title" required>
    </div>

    <div class="form-group">
        <label>Category</label>
        <input type="text" name="category" required>
    </div>

    <div class="form-group">
        <label>Location</label>
        <input type="text" name="location" required>
    </div>

    <div class="form-group">
        <label>Project Image</label>
        <input type="file" name="image" required>
    </div>

    <button name="save" class="btn-gold">
        <i class="fa-solid fa-cloud-arrow-up"></i> Save Project
    </button>

</form>
</div>

<!-- ===== PROJECT LIST ===== -->
<h2 style="margin-top:40px;">
<i class="fa-solid fa-building"></i> Uploaded Projects
</h2>

<div class="media-grid">
<?php
$projStmt = $conn->query("SELECT * FROM projects ORDER BY id DESC");
while($p = $projStmt->fetch(PDO::FETCH_ASSOC)){
$img = "../uploads/projects/".$p['image'];
?>
<div class="media-card">

    <div class="media-preview">
        <img src="<?= $img ?>">
    </div>

    <div class="media-info">
        <span class="badge"><?= htmlspecialchars($p['category']) ?></span>
        <p class="file-name"><?= htmlspecialchars($p['title']) ?></p>
        <small><?= htmlspecialchars($p['location']) ?></small>
    </div>

    <div class="media-actions">
        <button class="btn-preview" onclick="openPreview('<?= $img ?>','images')">
            <i class="fa-solid fa-eye"></i> Preview
        </button>

        <a href="project_edit.php?id=<?= $p['id'] ?>" class="edit-btn">
            <i class="fa-solid fa-pen"></i> Edit
        </a>

        <a href="project_delete.php?id=<?= $p['id'] ?>" class="delete-btn"
           onclick="return confirm('Delete this project?')">
            <i class="fa-solid fa-trash"></i> Delete
        </a>
    </div>

</div>
<?php } ?>
</div>

<!-- ===== MEDIA LIST ===== -->
<h2 style="margin-top:40px;">
<i class="fa-solid fa-photo-film"></i> Uploaded Media
</h2>

<div class="media-grid">
<?php
$stmt = $conn->query("SELECT * FROM media ORDER BY id DESC");
while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
$filePath = "../uploads/".$row['type']."/".$row['category']."/".$row['file_name'];
?>
<div class="media-card">

    <div class="media-preview">
        <?php if($row['type']=="images"){ ?>
            <img src="<?= $filePath ?>">
        <?php } else { ?>
            <video src="<?= $filePath ?>"></video>
        <?php } ?>
    </div>

    <div class="media-info">
        <span class="badge"><?= ucfirst($row['category']) ?></span>
        <p class="file-name"><?= $row['file_name'] ?></p>
    </div>

    <div class="media-actions">
        <button class="btn-preview"
        onclick="openPreview('<?= $filePath ?>','<?= $row['type'] ?>')">
        <i class="fa-solid fa-eye"></i> Preview
        </button>

        <a href="edit.php?id=<?= $row['id'] ?>" class="edit-btn">
            <i class="fa-solid fa-pen"></i> Edit
        </a>

        <a href="delete.php?id=<?= $row['id'] ?>" class="delete-btn"
        onclick="return confirm('Delete this media?')">
            <i class="fa-solid fa-trash"></i> Delete
        </a>
    </div>

</div>
<?php } ?>
</div>

</div>

<!-- ===== PREVIEW MODAL ===== -->
<div id="previewModal" class="preview-modal">
<div class="preview-content">
<span class="close-preview" onclick="closePreview()">&times;</span>
<div id="previewBody"></div>
</div>
</div>

<script>
function toggleSidebar(){
document.getElementById("sidebar").classList.toggle("open");
}
function openPreview(src,type){
let body=document.getElementById("previewBody");
body.innerHTML=type==="images"
? `<img src="${src}">`
: `<video src="${src}" controls autoplay></video>`;
document.getElementById("previewModal").style.display="flex";
}
function closePreview(){
document.getElementById("previewModal").style.display="none";
document.getElementById("previewBody").innerHTML="";
}
</script>

</body>
</html>

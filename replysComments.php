<?php 
session_start();
if (!isset($_SESSION['admin'])) {
    header("location: login.php");
    exit;
}
include "connect.php"; 
if (isset($_GET["id"])) { 
    $comment_id=$_GET['id'];
    $query="SELECT * from replys where comment_id='$comment_id' ORDER BY id DESC";
    $result=mysqli_query($con,$query) or die ("erreur de connect");
    $commentreplys=mysqli_fetch_all($result,MYSQLI_ASSOC);
    
    $query2 = "SELECT new_id FROM comments WHERE id='$comment_id'";
    $result2 = mysqli_query($con, $query2);
    $row = mysqli_fetch_assoc($result2);
    if ($row) {
        $new_id = $row['new_id']; 
    }

}

if (isset($_GET["delete_id"])) {
    $delete_id = $_GET['delete_id'];
    $comment_id = $_GET['id'];

    $query = "DELETE FROM replys WHERE id='$delete_id'";
    mysqli_query($con, $query) or die("Erreur de suppression");
    header("Location: comments.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="icon" type="image/png" href="assets/images/favicon.png" sizes="16x16">
    <link rel="stylesheet" href="assets2/css/remixicon.css">
    <link rel="stylesheet" href="assets2/css/lib/bootstrap.min.css">
    <link rel="stylesheet" href="assets2/css/lib/apexcharts.css">
    <link rel="stylesheet" href="assets2/css/lib/dataTables.min.css">
    <link rel="stylesheet" href="assets2/css/lib/editor-katex.min.css">
    <link rel="stylesheet" href="assets2/css/lib/editor.atom-one-dark.min.css">
    <link rel="stylesheet" href="assets2/css/lib/editor.quill.snow.css">
    <link rel="stylesheet" href="assets2/css/lib/flatpickr.min.css">
    <link rel="stylesheet" href="assets2/css/lib/full-calendar.css">
    <link rel="stylesheet" href="assets2/css/lib/jquery-jvectormap-2.0.5.css">
    <link rel="stylesheet" href="assets2/css/lib/magnific-popup.css">
    <link rel="stylesheet" href="assets2/css/lib/slick.css">
    <link rel="stylesheet" href="assets2/css/lib/prism.css">
    <link rel="stylesheet" href="assets2/css/lib/file-upload.css">
    <link rel="stylesheet" href="assets2/css/lib/audioplayer.css">
    <link rel="stylesheet" href="assets2/css/style.css">
    <link rel="stylesheet" href="create.css">
            <style>
                body {
                    margin: 0;
                    padding: 0;
                    overflow: hidden; /* prevent scroll behind modal */
                }
                #news-bg {
                    position: fixed;
                    inset: 0;
                    width: 100%;
                    height: 100%;
                    border: none;
                    z-index: 0;
                }

                #overlay {
                    position: fixed;
                    inset: 0;
                    background: rgba(0,0,0,0.6); 
                    backdrop-filter: blur(3px);  
                    z-index: 1;
                }

                .modal.show {
                    z-index: 2; 
                }

    </style>
    </head>
<body>
    <iframe id="news-bg" src="comments.php?id=<?php echo $new_id; ?>" title="News Page"></iframe>
<div id="overlay"></div>
    <div class="modal fade show" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-modal="true" style="display: block;">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title">Replys comments</h5>
        <a href="comments.php?id=<?php echo $new_id; ?>" class="btn-close"></a>
    </div>

<div class="modal-body">
<div class="row gy-4">
    <?php foreach ($commentreplys as $commentreply): ?>

        <div class="col-xxl-4 col-md-6 col-sm-12">
            <div class="card rounded-3 overflow-hidden h-100 shadow-sm">
                <div class="card-body p-24">
            <div class="d-flex align-items-start justify-content-between gap-2">
                <div class="d-flex align-items-center gap-12 flex-wrap">
                    <div class="d-flex flex-column flex-grow-1">
                        <div class="d-flex align-items-center gap-2">
                            <h6 class="text-xl mb-0"><?php echo $commentreply['nom']; ?></h6>
                        </div>
                        <span class="text-neutral-500"><?php echo $commentreply['email']; ?></span>
                    </div>
                </div>
            </div>



                    <p class="mt-24 text-neutral-500 text-lg mb-3">
                        <?php echo $commentreply['comment']; ?>
                    </p>
                    <!-- Buttons -->
                    <div class="d-flex gap-2">
                        <a href="replysComments.php?id=<?php echo $commentreply['comment_id']; ?>&delete_id=<?php echo $commentreply['id']; ?>" class="w-90-px h-35-px bg-danger-focus text-danger-main d-inline-flex align-items-center justify-content-center">
                            <i class="bi bi-trash"></i> Delete
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
</div>
</div>
</div>
</div>
</body>
</html>
<?php 
    use Verot\Upload\Upload;

    include "libs/class.upload/src/class.upload.php" ;
    include "database/configdatabase.php";


    // 📌 Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $content = $_POST["content"];
    $filePath = null;
    $fileType = null;

    if (!empty($_FILES["file"]["name"])) {
        $handle = new Upload($_FILES["file"]);
        if ($handle->uploaded) {
            // dossier où stocker les fichiers
            $handle->file_new_name_body = uniqid("post_");
            $handle->process("uploads/");

            if ($handle->processed) {
                $filePath = "uploads/" . $handle->file_dst_name;

                // détection du type
                if (strpos($handle->file_src_mime, "image") !== false) {
                    $fileType = "image";
                } elseif (strpos($handle->file_src_mime, "video") !== false) {
                    $fileType = "video";
                } else {
                    $fileType = "file";
                }

                $handle->clean();
            } else {
                echo "Erreur upload : " . $handle->error;
            }
        }
    }

    // enregistrement en BDD
    $stmt = $pdo->prepare("INSERT INTO posts (content, file_path, file_type) VALUES (?, ?, ?)");
    $stmt->execute([$content, $filePath, $fileType]);

    header("Location: index.php");
    exit;
}
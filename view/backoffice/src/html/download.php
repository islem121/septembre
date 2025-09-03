<?php
$uploadDirFs = __DIR__ . '/uploads/'; // filesystem directory
$uploadDirWeb = 'uploads/'; // relative URL path

$filename = time() . '_' . basename($_FILES['document']['name']);
$targetFs = $uploadDirFs . $filename; // where it’s stored physically
$targetWeb = $uploadDirWeb . $filename; // what you put in DB (for display)

if (move_uploaded_file($_FILES['document']['tmp_name'], $targetFs)) {
    $documentC->addDocument($targetWeb, $sujet_id, $user_id);
}

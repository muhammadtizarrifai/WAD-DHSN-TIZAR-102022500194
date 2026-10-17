<?php
require_once 'config.php';

// PROSES TAMBAH & UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $name = trim($_POST['name']);
    $institution = trim($_POST['institution']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $event_name = trim($_POST['event_name']);

    if (!empty($name) && !empty($institution) && !empty($email) && !empty($phone) && !empty($event_name)) {
        if ($id > 0) {
            // UPDATE DATA
            $stmt = $conn->prepare("UPDATE participants SET name=?, institution=?, email=?, phone=?, event_name=? WHERE id=?");
            $stmt->bind_param("sssssi", $name, $institution, $email, $phone, $event_name, $id);
            $message = "Data peserta berhasil diperbarui!";
        } else {
            // INSERT DATA BARU
            $stmt = $conn->prepare("INSERT INTO participants (name, institution, email, phone, event_name) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $name, $institution, $email, $phone, $event_name);
            $message = "Data peserta berhasil disimpan!";
        }

        if ($stmt->execute()) {
            header("Location: index.php?status=success&msg=" . urlencode($message));
            exit();
        } else {
            header("Location: index.php?status=error&msg=" . urlencode("Gagal memproses data."));
            exit();
        }
    }
}

// PROSES HAPUS
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $id = intval($_GET['id']);
    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM participants WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            header("Location: index.php?status=success&msg=" . urlencode("Data peserta berhasil dihapus!"));
            exit();
        }
    }
}
?>
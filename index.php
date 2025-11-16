<?php
session_start();

// Initialize contacts if not exist
if (!isset($_SESSION['contacts'])) {
    $_SESSION['contacts'] = [];
}

$contacts = &$_SESSION['contacts'];
$errors = [];
$edit_contact = null;

// Validation function
function validate($data) {
    global $errors;
    $errors = [];

    if (empty($data['name'])) {
        $errors['name'] = 'Nama wajib diisi.';
    } elseif (!preg_match("/^[a-zA-Z ]*$/", $data['name'])) {
        $errors['name'] = 'Nama hanya boleh mengandung huruf dan spasi.';
    }

    if (empty($data['email'])) {
        $errors['email'] = 'Email wajib diisi.';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Format email tidak valid.';
    }

    if (empty($data['phone'])) {
        $errors['phone'] = 'Nomor telepon wajib diisi.';
    } elseif (!preg_match("/^[0-9+ ]*$/", $data['phone'])) {
        $errors['phone'] = 'Nomor telepon hanya boleh mengandung angka, +, dan spasi.';
    }

    return count($errors) === 0;
}

// Handle Add Contact
if (isset($_POST['add'])) {
    if (validate($_POST)) {
        $contacts[] = [
            'name' => $_POST['name'],
            'email' => $_POST['email'],
            'phone' => $_POST['phone']
        ];
    }
}

// Handle Edit Preparation
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    if (isset($contacts[$id])) {
        $edit_contact = $contacts[$id];
    }
}

// Handle Update Contact
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    if (validate($_POST)) {
        $contacts[$id] = [
            'name' => $_POST['name'],
            'email' => $_POST['email'],
            'phone' => $_POST['phone']
        ];
        $edit_contact = null;
    }
}

// Handle Delete Contact
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    unset($contacts[$id]);
    $contacts = array_values($contacts); // Reindex
}

// Handle Clear All
if (isset($_POST['clear_all'])) {
    $_SESSION['contacts'] = [];
    $contacts = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact Manager</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-black text-green-400 min-h-screen py-10">

<h1 class="text-4xl text-center font-bold mb-10">Contact Manager</h1>

<div class="max-w-xl mx-auto bg-zinc-900 p-6 rounded-xl border border-green-500 shadow-lg">
    <h2 class="text-2xl mb-4 font-bold text-green-300">
        <?php echo $edit_contact ? 'Edit Kontak' : 'Tambah Kontak'; ?>
    </h2>

    <form method="POST" class="space-y-4">
        <?php if ($edit_contact): ?>
            <input type="hidden" name="id" value="<?php echo $_GET['edit']; ?>">
        <?php endif; ?>

        <div>
            <label>Nama</label>
            <input type="text" name="name" class="w-full p-2 bg-black border border-green-600 rounded" value="<?php echo $edit_contact['name'] ?? ''; ?>">
            <p class="text-red-400 text-sm"><?php echo $errors['name'] ?? ''; ?></p>
        </div>

        <div>
            <label>Email</label>
            <input type="text" name="email" class="w-full p-2 bg-black border border-green-600 rounded" value="<?php echo $edit_contact['email'] ?? ''; ?>">
            <p class="text-red-400 text-sm"><?php echo $errors['email'] ?? ''; ?></p>
        </div>

        <div>
            <label>Nomor Telepon</label>
            <input type="text" name="phone" class="w-full p-2 bg-black border border-green-600 rounded" value="<?php echo $edit_contact['phone'] ?? ''; ?>">
            <p class="text-red-400 text-sm"><?php echo $errors['phone'] ?? ''; ?></p>
        </div>

        <button type="submit" name="<?php echo $edit_contact ? 'update' : 'add'; ?>" class="w-full py-2 bg-green-700 hover:bg-green-800 text-black font-bold rounded">
            <?php echo $edit_contact ? 'Update Kontak' : 'Tambah Kontak'; ?>
        </button>
    </form>
</div>

<div class="max-w-3xl mx-auto mt-10">
    <h2 class="text-3xl font-bold mb-4 text-green-300">Daftar Kontak</h2>

    <form method="POST" class="mb-4">
        <button name="clear_all" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded">Hapus Semua</button>
    </form>

    <table class="w-full border border-green-500 text-green-300">
        <thead class="bg-green-900 text-green-200">
            <tr>
                <th class="p-2 border border-green-600">Nama</th>
                <th class="p-2 border border-green-600">Email</th>
                <th class="p-2 border border-green-600">Telepon</th>
                <th class="p-2 border border-green-600">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($contacts as $index => $c): ?>
                <tr class="border border-green-700 hover:bg-green-950">
                    <td class="p-2 border border-green-700"><?php echo $c['name']; ?></td>
                    <td class="p-2 border border-green-700"><?php echo $c['email']; ?></td>
                    <td class="p-2 border border-green-700"><?php echo $c['phone']; ?></td>
                    <td class="p-2 border border-green-700 flex gap-2">
                        <a href="?edit=<?php echo $index; ?>" class="px-3 py-1 bg-blue-600 text-white rounded">Edit</a>
                        <a href="?delete=<?php echo $index; ?>" class="px-3 py-1 bg-red-600 text-white rounded" onclick="return confirm('Yakin ingin menghapus?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
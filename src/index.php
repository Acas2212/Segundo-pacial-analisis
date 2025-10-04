<?php
$host = 'db';
$db = 'detallesymas';
$user = 'user';
$pass = 'userpassword';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$error = '';
$edit = false;
$editData = null;

// Eliminar libro
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM books WHERE id=$id");
    header("Location: index.php");
    exit;
}

// Mostrar datos para editar
if (isset($_GET['edit'])) {
    $edit = true;
    $id = intval($_GET['edit']);
    $res = $conn->query("SELECT * FROM books WHERE id=$id");
    $editData = $res->fetch_assoc();
}

// Guardar edición
if (isset($_POST['edit_id'])) {
    $id = intval($_POST['edit_id']);
    $isbn = trim($_POST['isbn']);
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $price = trim($_POST['price']);
    $stock = trim($_POST['stock']);

    if (empty($isbn) || empty($title) || empty($author) || empty($price) || empty($stock)) {
        $error = "Todos los campos son obligatorios.";
    } elseif (!is_numeric($price) || !is_numeric($stock)) {
        $error = "Precio y stock deben ser numéricos.";
    } else {
        $stmt = $conn->prepare("UPDATE books SET isbn=?, title=?, author=?, price=?, stock=? WHERE id=?");
        $stmt->bind_param("sssdis", $isbn, $title, $author, $price, $stock, $id);
        $stmt->execute();
        $stmt->close();
        header("Location: index.php");
        exit;
    }
}

// Registrar libro nuevo
if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST['edit_id'])) {
    $isbn = trim($_POST['isbn']);
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $price = trim($_POST['price']);
    $stock = trim($_POST['stock']);

    if (empty($isbn) || empty($title) || empty($author) || empty($price) || empty($stock)) {
        $error = "Todos los campos son obligatorios.";
    } elseif (!is_numeric($price) || !is_numeric($stock)) {
        $error = "Precio y stock deben ser numéricos.";
    } else {
        $stmt = $conn->prepare("INSERT INTO books (isbn, title, author, price, stock) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssdi", $isbn, $title, $author, $price, $stock);
        $stmt->execute();
        $stmt->close();
    }
}

$result = $conn->query("SELECT * FROM books ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Libros - Detalles y Más</title>
</head>
<body>
    <h1>Registro de Libros</h1>
    <?php if ($error): ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php endif; ?>

    <?php if ($edit && $editData): ?>
    <h2>Editar Libro</h2>
    <form method="POST" action="">
        <input type="hidden" name="edit_id" value="<?php echo $editData['id']; ?>">
        <label for="isbn">ISBN:</label>
        <input type="text" name="isbn" value="<?php echo htmlspecialchars($editData['isbn']); ?>" required>
        <br>
        <label for="title">Título:</label>
        <input type="text" name="title" value="<?php echo htmlspecialchars($editData['title']); ?>" required>
        <br>
        <label for="author">Autor:</label>
        <input type="text" name="author" value="<?php echo htmlspecialchars($editData['author']); ?>" required>
        <br>
        <label for="price">Precio:</label>
        <input type="number" step="0.01" name="price" value="<?php echo $editData['price']; ?>" required>
        <br>
        <label for="stock">Stock:</label>
        <input type="number" name="stock" value="<?php echo $editData['stock']; ?>" required>
        <br>
        <input type="submit" value="Guardar cambios">
        <a href="index.php">Cancelar</a>
    </form>
    <?php else: ?>
    <form method="POST" action="">
        <label for="isbn">ISBN:</label>
        <input type="text" name="isbn" required>
        <br>
        <label for="title">Título:</label>
        <input type="text" name="title" required>
        <br>
        <label for="author">Autor:</label>
        <input type="text" name="author" required>
        <br>
        <label for="price">Precio:</label>
        <input type="number" step="0.01" name="price" required>
        <br>
        <label for="stock">Stock:</label>
        <input type="number" name="stock" required>
        <br>
        <input type="submit" value="Registrar libro">
    </form>
    <?php endif; ?>

    <h2>Listado de Libros</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>ISBN</th>
            <th>Título</th>
            <th>Autor</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Fecha de registro</th>
            <th>Acciones</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['isbn']); ?></td>
            <td><?php echo htmlspecialchars($row['title']); ?></td>
            <td><?php echo htmlspecialchars($row['author']); ?></td>
            <td><?php echo $row['price']; ?></td>
            <td><?php echo $row['stock']; ?></td>
            <td><?php echo $row['created_at']; ?></td>
            <td>
                <a href="?edit=<?php echo $row['id']; ?>">Editar</a>
                <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('¿Seguro que deseas eliminar este libro?');">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <?php $conn->close(); ?>
</body>
</html>
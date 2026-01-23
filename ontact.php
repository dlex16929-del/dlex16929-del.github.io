<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kontak</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Let's Connect With Me!</h1>
  <form action="contact.php" method="POST">
    <label for="name">Nama:</label>
    <input type="text" id="name" name="name" required>
    <br>
    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required>
    <br>
    <label for="message">Pesan:</label>
    <textarea id="message" name="message" required></textarea>
    <br>
    <button type="submit" name="submit">Kirim</button>
  </form>
</body>
</html>
/* ----------------------------- */
/* GAYA UNTUK HALAMAN KONTAK (contact.php) */
/* ----------------------------- */

/* Formulir kontak */
form {
  max-width: 500px;
  margin: 50px auto;
  padding: 20px;
  background-color: white;
  border-radius: 10px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); /* Efek bayangan */
}

/* Label */
form label {
  display: block;
  text-align: left;
  margin-bottom: 5px;
  font-weight: bold;
  color: #00e00bff; /* Warna hijau tua */
}

/* Input dan textarea */
form input,
form textarea {
  width: 100%; /* Lebar penuh */
  padding: 10px;
  margin-bottom: 15px;
  border: 1px solid #ccc;
  border-radius: 5px;
  box-sizing: border-box;
  font-size: 1rem;
}

form textarea {
  height: 120px;
  resize: none; /* Nonaktifkan resize */
}

/* Tombol kirim */
form button {
  width: 100%; /* Tombol selebar form */
  font-size: 1.1rem;
}

form button:hover {
  background-color: #2e7d32; /* Hijau lebih gelap saat hover */
}

/* Pesan konfirmasi */
form p {
  margin-top: 15px;
  font-size: 1rem;
  color: #2e7d32; /* Warna hijau tua */
}
<!DOCTYPE html>
<html lang="gu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - PHP & Database Project</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background-color: #28a745; color: white; border: none; border-radius: 4px; font-size: 16px; cursor: pointer; }
        button:hover { background-color: #218838; }
        .message { text-align: center; font-weight: bold; margin-top: 15px; }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Contact Us</h2>
    
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $msg = $_POST['message'];

        // લોકલ ડેટાબેઝ સાથે કનેક્શન (XAMPP)
        $conn = new mysqli("localhost", "root", "", "test");

        if ($conn->connect_error) {
            echo "<p class='message error'>Database Connection Failed!</p>";
        } else {
            // ડેટાબેઝમાં ટેબલ ન હોય તો ઓટોમેટિક બનાવવા માટેનો કોડ
            $table_sql = "CREATE TABLE IF NOT EXISTS messages (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100),
                email VARCHAR(100),
                message TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )";
            $conn->query($table_sql);

            // ડેટા સેવ કરવા માટેનો કોડ
            $sql = "INSERT INTO messages (name, email, message) VALUES ('$name', '$email', '$msg')";

            if ($conn->query($sql) === TRUE) {
                echo "<p class='message success'>ખૂબ સરસ! તમારો ડેટા સેવ થઈ ગયો છે.</p>";
            } else {
                echo "<p class='message error'>ભૂલ આવી: " . $conn->error . "</p>";
            }
            $conn->close();
        }
    }
    ?>

    <form action="contact.php" method="POST">
        <input type="text" name="name" placeholder="તમારું નામ" required>
        <input type="email" name="email" placeholder="તમારું ઇમેઇલ" required>
        <textarea name="message" rows="4" placeholder="તમારો મેસેજ લખો..." required></textarea>
        <button type="submit">ડેટા સેવ કરો</button>
    </form>
</div>

</body>
</html>

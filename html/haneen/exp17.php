
<!DOCTYPE html>
<html>
<head>
    <title>Babu's Library</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #e9ddc7;
            color: #493729;
            padding: 40px 20px;
        }

        .container {
            max-width: 850px;
            margin: auto;
        }

        .header {
            text-align: center;
            margin-bottom: 35px;
        }

        .header span {
            background: #a45d43;
            color: #fff8e9;
            padding: 7px 18px;
            border-radius: 30px;
            font-size: 11px;
            letter-spacing: 2px;
        }

        h1 {
            font-family: 'DM Serif Display', serif;
            font-size: 43px;
            margin-top: 18px;
            color: #493729;
        }

        .header p {
            color: #896e54;
            font-size: 13px;
            margin-top: 8px;
        }

        .card {
            background: #fff8e9;
            padding: 35px;
            border-radius: 12px;
            border: 1px solid #d4bea0;
            box-shadow: 6px 6px 0 #bda68a;
            margin-bottom: 35px;
        }

        h2 {
            font-family: 'DM Serif Display', serif;
            font-size: 27px;
            color: #704936;
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        input[type="number"],
        input[type="text"] {
            width: 100%;
            padding: 13px;
            border: 1px solid #d5c1a5;
            border-radius: 7px;
            background: #fdf5e6;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            outline: none;
            color: #493729;
        }

        input:focus {
            border-color: #a45d43;
            box-shadow: 0 0 5px #a45d4350;
        }

        input[type="submit"] {
            background: #a45d43;
            color: white;
            border: none;
            padding: 13px 30px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            font-family: 'Poppins', sans-serif;
        }

        input[type="submit"]:hover {
            background: #704936;
            transform: translateY(-2px);
        }

        .message {
            margin-top: 20px;
            padding: 12px;
            background: #e4eddb;
            color: #49613c;
            border-radius: 6px;
            font-size: 13px;
        }

        .error {
            background: #f6e1d8;
            color: #913f2f;
        }

        .table-card {
            background: #fff8e9;
            padding: 30px;
            border-radius: 12px;
            border: 1px solid #d4bea0;
            box-shadow: 6px 6px 0 #bda68a;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th {
            background: #704936;
            color: #fff8e9;
            padding: 14px;
            font-size: 12px;
            letter-spacing: 1px;
            text-align: left;
        }

        td {
            padding: 14px;
            font-size: 13px;
            border-bottom: 1px solid #e5d5bd;
        }

        tr:nth-child(even) {
            background: #f7eddb;
        }

        tbody tr:hover {
            background: #eee0c8;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #896e54;
            letter-spacing: 2px;
        }

        @media(max-width: 600px) {
            h1 {
                font-size: 34px;
            }

            .card, .table-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <span>THE BOOK ARCHIVE</span>
        <h1>Babu's Library</h1>
        <p>Every book has a story worth remembering.</p>
    </div>

    <div class="card">

        <h2>✦ Enter Book Details</h2>

        <form method="POST" action="">

            <div class="form-group">
                <label>Book Number</label>
                <input type="number" name="bookno" placeholder="Enter book number" required>
            </div>

            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" placeholder="Enter book title" required>
            </div>

            <div class="form-group">
                <label>Edition</label>
                <input type="text" name="edition" placeholder="Enter edition" required>
            </div>

            <div class="form-group">
                <label>Publisher</label>
                <input type="text" name="publisher" placeholder="Enter publisher" required>
            </div>

            <input type="submit" name="submit" value="ADD BOOK →">

        </form>

        <?php

        $conn = mysqli_connect("localhost", "root", "", "library");

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        if (isset($_POST['submit'])) {

            $bookno = $_POST['bookno'];
            $title = $_POST['title'];
            $edition = $_POST['edition'];
            $publisher = $_POST['publisher'];

            $sql = "INSERT INTO bookdetails
            VALUES ('$bookno', '$title', '$edition', '$publisher')";

            if (mysqli_query($conn, $sql)) {
                echo "<div class='message'>✓ Book details inserted successfully!</div>";
            } else {
                echo "<div class='message error'>Error: " . htmlspecialchars(mysqli_error($conn)) . "</div>";
            }
        }

        ?>

    </div>

    <div class="table-card">

        <h2>✦ Book Collection</h2>

        <table>
            <tr>
                <th>Book Number</th>
                <th>Title</th>
                <th>Edition</th>
                <th>Publisher</th>
            </tr>

            <?php

            $result = mysqli_query($conn, "SELECT * FROM bookdetails");

            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['bookno']) . "</td>";
                echo "<td>" . htmlspecialchars($row['title']) . "</td>";
                echo "<td>" . htmlspecialchars($row['edition']) . "</td>";
                echo "<td>" . htmlspecialchars($row['publisher']) . "</td>";
                echo "</tr>";
            }

            mysqli_close($conn);

            ?>

        </table>

    </div>

    <div class="footer">
        ✦ EVERY BOOK HAS A STORY ✦
    </div>

</div>

</body>
</html>

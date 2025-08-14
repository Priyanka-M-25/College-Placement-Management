<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Notes</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            color: #333;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        header {
            background-color: #007bff;
            color: #fff;
            padding: 10px;
            width: 100%;
        }

        h1 {
            margin: 0;
            font-size: 1.5rem;
        }

        .container {
            display: flex;
        }

        .sidebar {
            width: 200px;
            background-color:#243b55;
            color: #fff;
            padding: 20px;
            box-sizing: border-box;
            height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .main-content {
            flex-grow: 1;
            padding: 20px;
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            width: 80%;
            max-width: 600px;
        }

        canvas {
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-bottom: 10px;
        }

        .tools button {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 8px 15px;
            cursor: pointer;
            border-radius: 4px;
            transition: background-color 0.3s ease;
            margin-bottom: 10px;
        }

        .tools button:hover {
            background-color: #0056b3;
        }

        footer {
            background-color: #333;
            color: #fff;
            text-align: center;
            padding: 10px;
            width: 100%;
            margin-top: auto;
        }
    </style>
</head>

<body>

    <!-- Header -->
    <header>
        <h1>Notes Module</h1>
    </header>

    <!-- Main Content -->
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="tools">
                <button onclick="createList()">Create List</button>
                <button onclick="recordVoiceMemo()">Voice Memo</button>
                <button onclick="openDoodlePage()">Doodle</button>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="main-content">
            <h2>My Notes</h2>
            <p>Use this section to jot down your thoughts, ideas, or important notes.</p>
            <textarea id="userNotes" placeholder="Write your notes here..."></textarea>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 College Placement. All rights reserved.</p>
    </footer>

    <script>
        function createList() {
            const notesTextarea = document.getElementById('userNotes');
            const currentText = notesTextarea.value;
            notesTextarea.value = `${currentText}\n- New List Item`;
        }

        function recordVoiceMemo() {
            // Implement voice memo functionality (if supported)
            alert("Voice Memo feature coming soon!");
        }

        function openDoodlePage() {
            window.open('doodles.php', '_blank');
        }
    </script>

</body>

</html>
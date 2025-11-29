<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Admin Dashboard</h1>

    <section>
        <h2>Send Message</h2>
        <form id="messageForm">
            <label>Recipient (Student ID or Group ID):</label>
            <input type="text" id="recipient" name="recipient" required>
            <label>Message:</label>
            <textarea id="message" name="message" required></textarea>
            <button type="submit">Send Message</button>
        </form>
        <div id="messageStatus"></div>
    </section>

    <section>
        <h2>Task Statistics</h2>
        <button id="viewStats">View Stats</button>
        <div id="taskStats"></div>
    </section>

    <script src="admin.js"></script>
</body>
</html>
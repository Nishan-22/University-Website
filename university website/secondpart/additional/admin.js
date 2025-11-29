document.getElementById('messageForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const recipient = document.getElementById('recipient').value;
    const message = document.getElementById('message').value;

    fetch('send_message.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ recipient, message }),
    })
        .then(response => response.json())
        .then(data => {
            document.getElementById('messageStatus').textContent = data.message;
        });
});

document.getElementById('viewStats').addEventListener('click', function() {
    fetch('view_stats.php')
        .then(response => response.json())
        .then(data => {
            const statsDiv = document.getElementById('taskStats');
            statsDiv.innerHTML = JSON.stringify(data, null, 2);
        });
});
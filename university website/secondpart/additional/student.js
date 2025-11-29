function fetchMessages() {
    fetch('fetch_messages.php')
        .then(response => response.json())
        .then(data => {
            const messagesDiv = document.getElementById('messages');
            messagesDiv.innerHTML = data.map(msg => `<p>${msg.message}</p>`).join('');
        });
}

function fetchTasks() {
    fetch('fetch_tasks.php')
        .then(response => response.json())
        .then(data => {
            const tasksDiv = document.getElementById('tasks');
            tasksDiv.innerHTML = data.map(task => `
                <p>${task.task_name} - 
                <button onclick="markDone(${task.id})">Mark Done</button></p>`).join('');
        });
}

function markDone(taskId) {
    fetch('mark_task_done.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ taskId }),
    }).then(fetchTasks);
}

fetchMessages();
fetchTasks();
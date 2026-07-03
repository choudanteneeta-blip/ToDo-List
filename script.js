document.addEventListener("DOMContentLoaded", () => {

    window.editTask = (taskId) => {

        const taskItem = document.querySelector(`tr[data-id='${taskId}']`);

        const taskDetail = taskItem.querySelector(".task-detail").textContent;
        const taskTime = taskItem.querySelector(".task-time").textContent;
        const taskFrequency = taskItem.querySelector(".task-frequency").textContent;

        const newTaskDetail = prompt("Edit task", taskDetail);
        const newTaskTime = prompt("Edit time (Example: 07:30 AM)", taskTime);
        const newTaskFrequency = prompt("Edit frequency", taskFrequency);

        if (
            newTaskDetail !== null &&
            newTaskTime !== null &&
            newTaskFrequency !== null
        ) {

            const formData = new FormData();
            formData.append("id", taskId);
            formData.append("task", newTaskDetail.trim());
            formData.append("time", newTaskTime.trim());
            formData.append("frequency", newTaskFrequency.trim());

            fetch("edit_task.php", {
                method: "POST",
                body: formData
            })
            .then(response => response.text())
            .then(data => {

                console.log("Task Edited");
                console.log({
                    id: taskId,
                    task: newTaskDetail.trim(),
                    time: newTaskTime.trim(),
                    frequency: newTaskFrequency.trim()
                });

                if (data.trim() === "Task updated successfully") {
                    alert("Task updated successfully!");
                    location.reload();
                } else {
                    alert(data);
                }

            })
            .catch(error => {
                alert("Error: " + error);
            });

        }
    };

    window.deleteTask = (taskId) => {

        if (confirm("Are you sure you want to delete this task?")) {

            const formData = new FormData();
            formData.append("id", taskId);

            fetch("delete_task.php", {
                method: "POST",
                body: formData
            })
            .then(response => response.text())
            .then(data => {

                console.log("Task Deleted");
                console.log({
                    id: taskId,
                    response: data
                });

                if (data.toLowerCase().includes("deleted successfully")) {
                    alert(data);
                    location.reload();
                } else {
                    alert(data);
                }

            })
            .catch(error => {
                alert("Error: " + error);
            });

        }

    };

});
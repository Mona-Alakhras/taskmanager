
document.addEventListener("DOMContentLoaded", () => {

    const totalTasksEl = document.getElementById("totalTasks");
    const inProgressEl = document.getElementById("inProgress");
    const completedEl = document.getElementById("completed");
    const pendingEl = document.getElementById("pending");
    const taskTable = document.getElementById("taskTable");

    //for form 
    const openBtn = document.getElementById('openTaskForm'); // زر + Add New Task
    const cancelBtn = document.querySelector('cancelBtn'); // زر Cancel
    const formModal = document.getElementById('taskForm');

    // ----- Fetch المهام من get_tasks.php -----
    fetch('../get_tasks.php')
    .then(response => response.json())
    .then(tasks => {
        // ---- التحقق من الخطأ ----
        if(tasks.error){
            console.error(tasks.error);
            return;
        }

        // ----- تحديث الإحصائيات -----
        const totalTasks = tasks.length;
        const inProgressTasks = tasks.filter(task => task.status === "In Progress").length;
        const completedTasks = tasks.filter(task => task.status === "Completed").length;
        const pendingTasks = tasks.filter(task => task.status === "Pending").length;

        totalTasksEl.textContent = totalTasks;
        inProgressEl.textContent = inProgressTasks;
        completedEl.textContent = completedTasks;
        pendingEl.textContent = pendingTasks;

        // ----- عرض المهام في الجدول -----
        tasks.forEach(task => {
            const tr = document.createElement("tr");
            tr.classList.add("bg-white");
            tr.innerHTML = `
                <td class="p-3">${task.title}</td>
                <td class="p-3">${task.assigned_to}</td>
                <td class="p-3">${task.status}</td>
                <td class="p-3">${task.priority}</td>
                <td class="p-3">${task.due_date}</td>
                <td class="p-3">
                    <button class="text-blue-500 hover:underline mr-2">Edit</button>
                    <button class="text-red-500 hover:underline">Delete</button>
                </td>
            `;
            taskTable.appendChild(tr);
        });

    })
    .catch(err => console.error(err));

    if(openBtn && formModal){
        openBtn.addEventListener("click", () => formModal.classList.remove("hidden"));
    }
    if(cancelBtn && formModal){
        cancelBtn.addEventListener("click", () => formModal.classList.add("hidden"));
    }


    // ----- فتح نافذة إضافة مهمة -----
    /*if(addTaskBtn && addTaskForm){
        addTaskBtn.addEventListener("click", () => {
            addTaskForm.classList.remove("hidden");
        });
    }
        */

});



/*
*/

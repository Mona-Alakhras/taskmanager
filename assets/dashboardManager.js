const tasks = [
    {
        id: 1,
        title: "Design Homepage Layout",
        description: "Create wireframes and mockups",
        assignedTo: "john.doe@team.com",
        status: "In Progress",
        priority: "High",
        dueDate: "2024-01-25",
        overdue: true,
    },
    {
        id: 2,
        title: "Setup Database Schema",
        description: "Design and implement DB structure",
        assignedTo: "jane.smith@team.com",
        status: "Completed",
        priority: "Medium",
        dueDate: "2024-01-20",
        overdue: false,
    },
    {
        id: 3,
        title: "Write API Documentation",
        description: "Document REST API endpoints",
        assignedTo: "mike.johnson@team.com",
        status: "Pending",
        priority: "Medium",
        dueDate: "2024-01-30",
        overdue: true,
    },
    {
        id: 4,
        title: "Write API Documentation ..",
        description: "Document REST API endpoints ..",
        assignedTo: "mike44.johnson@team.com",
        status: "Pending",
        priority: "Medium",
        dueDate: "2024-01-30",
        overdue: false,
    },
];

function updateStats() {
    //update stats
    document.getElementById("totalTasks").textContent = tasks.length;
    document.getElementById("inProgress").textContent = tasks.filter((t) => t.status === "In Progress").length;
    document.getElementById("completed").textContent = tasks.filter((t) => t.status === "Completed").length;
    document.getElementById("pending").textContent = tasks.filter((t) => t.status === "Pending").length;
}

// ______________________________________Add New Task__________________________________________
const btnAddTask = document.getElementById("btnAddTask");
const windowAddTask = document.getElementById("windowAddTask");
const closeWindowAddTask = document.getElementById("closeWindowAddTask");
const cancelBtn = document.getElementById("cancelBtn");
const overlay = document.getElementById("overlay");

// overlay.addEventListener("click", () => {
//     addTaskWindow.classList.add("hidden");
//     overlay.classList.add("hidden");
// });

cancelBtn.addEventListener("click", () => {
    windowAddTask.classList.add("hidden");
    overlay.classList.add("hidden");
});

btnAddTask.addEventListener("click", () => {
    windowAddTask.classList.remove("hidden");
    overlay.classList.remove("hidden");
});
closeWindowAddTask.addEventListener("click", () => {
    windowAddTask.classList.add("hidden");
    overlay.classList.add("hidden");
});

const taskTable = document.getElementById("taskTable");

function renderTasks() {
    //display task
    taskTable.innerHTML = "";

    tasks.forEach((task) => {
        const row = `
      <tr>
        <td class="p-4">
          <p class="font-medium">${task.title}</p>
          <p class="text-gray-500 text-xs">${task.description}</p>
        </td>
        <td class="p-4 flex items-center gap-2 ">
         <div class="bg-blue-200 text-blue-600 p-2 rounded-full">
                <svg stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round"
                    stroke-linejoin="round" height="20px" width="20px" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"></path>
                    <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"></path>
                </svg>
            </div>
        ${task.assignedTo}</td>
        <td class="p-4">
          <span class="
            px-2 py-1 rounded text-xs font-medium
            ${task.status === "Completed" ? "bg-green-100 text-green-600" : ""}
            ${task.status === "In Progress" ? "bg-yellow-100 text-yellow-600" : ""}
            ${task.status === "Pending" ? "bg-red-100 text-red-600" : ""}
          ">
            ${task.status}
          </span>
        </td>
        <td class="p-4">${task.priority}</td>
        <td class="p-4">
          ${task.dueDate} ${task.overdue ? "<span class='text-red-500 text-xs'>Overdue</span>" : ""}
        </td>
        <td class="p-3 flex gap-4">
          <button class="editTask text-blue-500" data-id="${task.id}">
            <svg stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="20px" width="20px" xmlns="http://www.w3.org/2000/svg">
             <path d="M12 20h9"></path>
             <path d="M16.376 3.622a1 1 0 0 1 3.002 3.002L7.368 18.635a2 2 0 0 1-.855.506l-2.872.838a.5.5 0 0 1-.62-.62l.838-2.872a2 2 0 0 1 .506-.854z">
             </path>
             </svg>
          </button>
          <button class="deleteTask text-red-500" data-id="${task.id}">
            <svg data-id="${task.id}" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="20px" width="20px"
           xmlns="http://www.w3.org/2000/svg">
            <path d="M17 6H22V8H20V21C20 21.5523 19.5523 22 19 22H5C4.44772 22 4 21.5523 4 21V8H2V6H7V3C7 2.44772 7.44772 2 8 2H16C16.5523 2 17 2.44772 17 3V6ZM18 8H6V20H18V8ZM9 11H11V17H9V11ZM13 11H15V17H13V11ZM9 4V6H15V4H9Z">
           </path>
           </svg>
          </button>
        </td>
      </tr>
    `;
        taskTable.innerHTML += row;
        updateStats();
    });
}
renderTasks();

//_______________________add task in form______________________

document.getElementById("addTaskBtn").addEventListener("click", () => {
    const fields = [
        document.getElementById("taskTitle"),
        document.getElementById("taskDescription"),
        document.getElementById("taskAssigned"),
        document.getElementById("taskStatus"),
        document.getElementById("taskPriority"),
        document.getElementById("taskDueDate"),
    ];

    let isValid = true;

    fields.forEach((field) => {
        if (!field.value.trim()) {
            field.classList.add("border", "border-red-500");
            isValid = false;
        } else {
            field.classList.remove("border", "border-red-500");
        }
    });

    if (!isValid) {
        alert("⚠️ Please fill in all required fields.");
        return;
    }

    const newTask = {
        id: tasks.length + 1, // auto id
        title: fields[0].value.trim(),
        description: fields[1].value.trim(),
        assignedTo: fields[2].value.trim(),
        status: fields[3].value.trim(),
        priority: fields[4].value.trim(),
        dueDate: fields[5].value,
        overdue: new Date(fields[5].value) < new Date(),
    };

    tasks.push(newTask);
    renderTasks();

    windowAddTask.classList.add("hidden");
    overlay.classList.add("hidden");

    fields.forEach((field) => (field.value = ""));
});

// __________________________________remove task_____________________________________
taskTable.addEventListener("click", (e) => {
    const btn = e.target.closest(".deleteTask");
    if (!btn) return;

    const id = Number(btn.dataset.id);

    const index = tasks.findIndex((t) => t.id === id);
    if (index !== -1) {
        tasks.splice(index, 1);
    }
    console.log(tasks);
    renderTasks();
});

// _________________________________________Edit Task ______________________________________

let editingTaskId = null;

//form info
const windowEditTask = document.getElementById("windowEditTask");
const closeWindowEditTask = document.getElementById("closeWindowEdirTask");
const saveEditBtn = document.getElementById("saveEditBtn");

const editTitle = document.getElementById("editTitle");
const editDescription = document.getElementById("editDescription");
const editAssignedTo = document.getElementById("editAssignedTo");
const editPriority = document.getElementById("editPriority");
const editStatus = document.getElementById("editStatus");
const editDueDate = document.getElementById("editDueDate");

// canclen update btn
document.getElementById("cancelEditBtn").addEventListener("click", () => {
    windowEditTask.classList.add("hidden");
    overlay.classList.add("hidden");
});

taskTable.addEventListener("click", (e) => {
    const editBtn = e.target.closest(".editTask");
    if (editBtn) {
        const id = Number(editBtn.dataset.id);
        const task = tasks.find((t) => t.id === id);

        if (task) {
            editingTaskId = id;
            editTitle.value = task.title;
            editDescription.value = task.description;
            editAssignedTo.value = task.assignedTo;
            editPriority.value = task.priority;
            editStatus.value = task.status;
            editDueDate.value = task.dueDate;

            windowEditTask.classList.remove("hidden");
            overlay.classList.remove("hidden");
        }
    }
});
// close btn
closeWindowEditTask.addEventListener("click", () => {
    windowEditTask.classList.add("hidden");
    overlay.classList.add("hidden");
});
// save update btn
saveEditBtn.addEventListener("click", () => {
    if (editingTaskId !== null) {
        const task = tasks.find((t) => t.id === editingTaskId);

        if (task) {
            task.title = editTitle.value;
            task.description = editDescription.value;
            task.assignedTo = editAssignedTo.value;
            task.priority = editPriority.value;
            task.status = editStatus.value;
            task.dueDate = editDueDate.value;
        }
        windowEditTask.classList.add("hidden");
        overlay.classList.add("hidden");
        editingTaskId = null;
        renderTasks();
    }
});

//counter
const taskDescription = document.getElementById("taskDescription");
const descCounter = document.getElementById("descCounter");

taskDescription.addEventListener("input", () => {
    const length = taskDescription.value.length;
    descCounter.textContent = `${length} / 500`;

    if (length >= 500) {
        descCounter.classList.add("text-red-500");
    } else {
        descCounter.classList.remove("text-red-500");
    }
});

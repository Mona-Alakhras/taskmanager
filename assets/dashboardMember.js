//fake api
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
        title: "Design Homepage Layout",
        description: "Create wireframes and mockups",
        assignedTo: "john.doe@team.com",
        status: "Pending",
        priority: "High",
        dueDate: "2024-01-25",
        overdue: true,
    },
    {
        id: 4,
        title: "Design Homepage Layout",
        description: "Create wireframes and mockups",
        assignedTo: "john.doe@team.com",
        status: "Pending",
        priority: "High",
        dueDate: "2024-01-25",
        overdue: true,
    },
];
let currentFilter = "All Task";

function updateStats() {
    //update stats
    document.getElementById("totalTasks").textContent = tasks.length;
    document.getElementById("inProgress").textContent = tasks.filter((t) => t.status === "In Progress").length;
    document.getElementById("completed").textContent = tasks.filter((t) => t.status === "Completed").length;
    document.getElementById("pending").textContent = tasks.filter((t) => t.status === "Pending").length;
}
function counterStatus(status) {
    return tasks.filter((t) => t.status === status).length;
}
const priorityIcons = {
    High: '<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 16 16" height="15px" width="15px" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M8 12a.5.5 0 0 0 .5-.5V5.707l2.146 2.147a.5.5 0 0 0 .708-.708l-3-3a.5.5 0 0 0-.708 0l-3 3a.5.5 0 1 0 .708.708L7.5 5.707V11.5a.5.5 0 0 0 .5.5"></path></svg>',
    Medium: '<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="15px" width="15px" xmlns="http://www.w3.org/2000/svg"><path d="M4.5 12.75a.75.75 0 0 1 .75-.75h13.5a.75.75 0 0 1 0 1.5H5.25a.75.75 0 0 1-.75-.75Z"></path></svg>',
    Low: '<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 16 16" height="15px" width="15px" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M8 4a.5.5 0 0 1 .5.5v5.793l2.146-2.147a.5.5 0 0 1 .708.708l-3 3a.5.5 0 0 1-.708 0l-3-3a.5.5 0 1 1 .708-.708L7.5 10.293V4.5A.5.5 0 0 1 8 4"></path></svg>',
};

//display task
const TaskItem = document.getElementById("TaskItem");
function displayTaskeMember(filteredTasks = tasks) {
    TaskItem.innerHTML = "";

    filteredTasks.forEach((task) => {
        const row = `
          <div class="border rounded-lg p-4 m-2">
            <div class="flex justify-between items-center">
              <h4 class="font-semibold">${task.title}</h4>
              
              <span class="${
                  task.priority === "High"
                      ? "p-1 rounded-lg text-red-600 bg-red-100"
                      : task.priority === "Medium"
                      ? "p-1 rounded-lg text-yellow-600 bg-yellow-100"
                      : "p-1 rounded-lg text-green-600 bg-green-100"
              } flex items-center gap-1">
              <span>${priorityIcons[task.priority] || ""}</span>
              <span>${task.priority}</span>
              </span>

            </div>
            <p class="text-gray-600 text-sm mt-1">${task.description}</p>
            <p class="text-sm text-gray-500 mt-2">
              Due: <span class="text-red-500">${task.dueDate} ${task.overdue ? "(Overdue)" : ""}</span>
            </p>
            <div class="flex justify-between items-center mt-3">
            <div class="flex ">
            <p class="text-black  px-2 py-1  text-sm font-medium" >Status:</p>
            <span class="  ${task.status === "Completed" ? "bg-green-100 text-green-600" : task.status === "In Progress" ? "bg-yellow-100 text-yellow-600" : "bg-gray-200 text-black"}}
                px-2 py-1 rounded text-sm font-medium">${task.status}
                </span>
             </div>

            <div class="space-x-2" data-id="${task.status}" >
                <button onclick="updateStatus(${task.id}, '${
            task.status === "In Progress" ? "Completed" : task.status === "Completed" ? "Pending" : "In Progress"
        }')"  class="px-3 py-1 border rounded text-sm text-gray-600 hover:bg-gray-100"  >${
            task.status === "Pending" ? "In Progress" : task.status === "In Progress" ? "Completed" : "Pending"
        } </button >
                <button onclick="updateStatus(${task.id}, '${task.status === "In Progress" ? "Pending" : task.status === "Completed" ? "In Progress" : "Completed"}')"
         class="px-3 py-1 bg-green-500 text-white rounded text-sm hover:bg-green-600">${task.status === "Pending" ? "Completed" : task.status === "In Progress" ? "Pending" : "In Progress"} </button>
              </div>
            </div>
          </div>
        `;
        TaskItem.innerHTML += row;
    });
    updateStats();
}

// filtter taske display status
const taskFilterBtn = document.getElementById("taskFilter");
const statuses = ["All Task", ...new Set(tasks.map((task) => task.status))];

function displayStatus() {
    taskFilterBtn.innerHTML = "";
    statuses.forEach((status) => {
        const isActive = status === currentFilter;
        const row = `
       <button 
        class="filter-btn w-1/4 px-4 py-2 rounded-lg border
        ${isActive ? "bg-white text-blue-500" : "text-black"}" 
        data-id="${status}" >
        ${status} <span>(${status === "All Task" ? tasks.length : counterStatus(status)})</span>
      </button>
    `;
        taskFilterBtn.innerHTML += row;
    });
    attachFilterEvents();
}

function attachFilterEvents() {
    document.querySelectorAll(".filter-btn").forEach((btn) => {
        btn.addEventListener("click", () => {
            const status = btn.getAttribute("data-id");
            currentFilter = status;
            document.querySelectorAll(".filter-btn").forEach((b) => {
                b.classList.remove("bg-white", "text-blue-500");
                b.classList.add("text-black");
            });

            btn.classList.remove("text-black");
            btn.classList.add("text-blue-500", "bg-white");

            if (status === "All Task") {
                displayTaskeMember(tasks);
            } else {
                displayTaskeMember(tasks.filter((t) => t.status === status));
            }
        });
    });
}
// update status
function updateStatus(id, newStatus) {
    const task = tasks.find((t) => t.id === id);
    if (task) {
        task.status = newStatus;
    }
    if (currentFilter === "All Task") {
        displayTaskeMember(tasks);
    } else {
        displayTaskeMember(tasks.filter((t) => t.status === currentFilter));
    }

    displayStatus(); // ✅ تحديث الأزرار + العدادات
}

displayStatus();
displayTaskeMember(tasks);

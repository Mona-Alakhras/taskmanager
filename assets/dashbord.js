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

document.getElementById("totalTasks").textContent = tasks.length;
document.getElementById("inProgress").textContent = tasks.filter((t) => t.status === "In Progress").length;
document.getElementById("completed").textContent = tasks.filter((t) => t.status === "Completed").length;
document.getElementById("pending").textContent = tasks.filter((t) => t.status === "Pending").length;

const taskTable = document.getElementById("taskTable");
tasks.forEach((task) => {
    const row = `
        <tr>
          <td class="p-4">
            <p class="font-medium">${task.title}</p>
            <p class="text-gray-500 text-xs">${task.description}</p>
          </td>
          <td class="p-4">${task.assignedTo}</td>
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
          <button id="editTaske" class="text-blue-500">
          <svg stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="20px" width="20px" xmlns="http://www.w3.org/2000/svg">
          <path d="M12 20h9"></path>
          <path d="M16.376 3.622a1 1 0 0 1 3.002 3.002L7.368 18.635a2 2 0 0 1-.855.506l-2.872.838a.5.5 0 0 1-.62-.62l.838-2.872a2 2 0 0 1 .506-.854z">
          </path>
          </svg>
          </button>
          <button id="deleteTask" class="text-red-500">
          <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="20px" width="20px"
         xmlns="http://www.w3.org/2000/svg">
         <path d="M17 6H22V8H20V21C20 21.5523 19.5523 22 19 22H5C4.44772 22 4 21.5523 4 21V8H2V6H7V3C7 2.44772 7.44772 2 8 2H16C16.5523 2 17 2.44772 17 3V6ZM18 8H6V20H18V8ZM9 11H11V17H9V11ZM13 11H15V17H13V11ZM9 4V6H15V4H9Z">
         </path>
         </svg>
         </button>
         </td>
        </tr>
      `;
    taskTable.innerHTML += row;
});

const editTaske = document.getElementById("editTaske");
console.log(editTaske);
const deleteTask = document.getElementById("deleteTask");
console.log(deleteTask);

editTaske.addEventListener("click", () => {
    console.log("edit task");
});
deleteTask.addEventListener("click", () => {
    tasks.filter((t) => t.status === "In Progress").length;
});

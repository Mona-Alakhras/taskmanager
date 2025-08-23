<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Task Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<!-- Dashboard (Task Manager) -->
<body class="bg-gray-100">

    <!-- Navbar -->
    <div class="flex items-center justify-between bg-white shadow px-6 py-4">
        <div class="text-lg  flex items-center gap-2">
            <div class="bg-blue-500 text-white p-2 rounded-lg">
                <svg stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round"
                    stroke-linejoin="round" height="20px" width="20px" xmlns="http://www.w3.org/2000/svg">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
            </div>
            <div class="flex flex-col">
                <h1 class="text-black font-semibold"> Task Manager</h1>
                <span class="text-sm text-gray-500">Manager Dashboard</span>
            </div>

        </div>
        <div class="flex items-center gap-4">
           <div class="flex items-center gap-2">
            <div class="bg-blue-200 text-blue-600 p-2 rounded-full">
                <svg stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round"
                    stroke-linejoin="round" height="20px" width="20px" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"></path>
                    <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"></path>
                </svg>
            </div>
           <div class="flex flex-col text-lg">
            <span class="text-sm">Team Manager</span>
            <span class="text-sm text-gray-500">Manager</span>
           </div>
           </div>
            <div>
               <div class="flex items-center gap-2">
                <div >
                    <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="20px" width="20px"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M4 18H6V20H18V4H6V6H4V3C4 2.44772 4.44772 2 5 2H19C19.5523 2 20 2.44772 20 3V21C20 21.5523 19.5523 22 19 22H5C4.44772 22 4 21.5523 4 21V18ZM6 11H13V13H6V16L1 12L6 8V11Z">
                        </path>
                    </svg>
                </div>
                <button  class="text-black hover:underline"> <a href="index.html"> Logout</a> </button>
               </div>
            </div>
        </div>
    </div>
    <!-- overlay -->
    <div id="overlay" class="hidden fixed inset-0 bg-black bg-opacity-40 backdrop-blur-sm z-10"> </div>

    <!-- Stats -->
    <div id="StatusManeger" class="max-w-6xl mx-auto mt-6 grid grid-cols-1 md:grid-cols-4 gap-4 px-4">
        <div class="bg-white shadow rounded-lg p-4 flex items-center gap-3">
            <div class="bg-blue-100 text-blue-600 p-2 rounded-lg">
                <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="20px" width="20px"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill="none" d="M0 0h24v24H0z"></path>
                    <path
                        d="M22 5.18 10.59 16.6l-4.24-4.24 1.41-1.41 2.83 2.83 10-10L22 5.18zm-2.21 5.04c.13.57.21 1.17.21 1.78 0 4.42-3.58 8-8 8s-8-3.58-8-8 3.58-8 8-8c1.58 0 3.04.46 4.28 1.25l1.44-1.44A9.9 9.9 0 0 0 12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10c0-1.19-.22-2.33-.6-3.39l-1.61 1.61z">
                    </path>
                </svg>
            </div>
            <div>
                <p  class="text-sm text-gray-500">Total Tasks</p>
                <p id="totalTasks" class="text-xl font-bold">0</p>
            </div>
        </div>

        <div class="bg-white shadow rounded-lg p-4 flex items-center gap-3">
            <div class="bg-yellow-100 text-yellow-600 p-2 rounded-lg">
                <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="20px" width="20px"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12ZM20 12C20 16.4183 16.4183 20 12 20C7.58172 20 4 16.4183 4 12C4 7.58172 7.58172 4 12 4C16.4183 4 20 7.58172 20 12ZM12 12V6C15.3137 6 18 8.68629 18 12H12Z">
                    </path>
                </svg>
            </div>
            <div>
                <p  class="text-sm text-gray-500">In Progress</p>
                <p id="inProgress" class="text-xl font-bold">0</p>
            </div>
        </div>

        <div class="bg-white shadow rounded-lg p-4 flex items-center gap-3">
            <div class="bg-green-100 text-green-600 p-2 rounded-lg">
                <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="20px" width="20px"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill="none" d="M0 0h24v24H0z"></path>
                    <path d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4L9 16.2z"></path>
                </svg>
            </div>
            <div>
                <p  class="text-sm text-gray-500">Completed</p>
                <p id="completed" class="text-xl font-bold">0</p>
            </div>
        </div>

        <div class="bg-white shadow rounded-lg p-4 flex items-center gap-3">
            <div class="bg-red-100 text-red-600 p-2 rounded-lg">
                <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" height="20px" width="20px"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="32"
                        d="M85.57 446.25h340.86a32 32 0 0 0 28.17-47.17L284.18 82.58c-12.09-22.44-44.27-22.44-56.36 0L57.4 399.08a32 32 0 0 0 28.17 47.17z">
                    </path>
                    <path fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="32"
                        d="m250.26 195.39 5.74 122 5.73-121.95a5.74 5.74 0 0 0-5.79-6h0a5.74 5.74 0 0 0-5.68 5.95z"></path>
                    <path d="M256 397.25a20 20 0 1 1 20-20 20 20 0 0 1-20 20z"></path>
                </svg>
            </div>
            <div>
                <p  class="text-sm text-gray-500">Pending</p>
                <p id="pending" class="text-xl font-bold">0</p>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="max-w-6xl mx-auto mt-6 bg-white shadow rounded-lg p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold">Team Tasks</h2>
            <button type="submit" id="btnAddTask" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">+ Add New Task</button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-100 text-left text-sm text-gray-600">
                        <th class="p-3">Task</th>
                        <th class="p-3">Assigned To</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Priority</th>
                        <th class="p-3">Due Date</th>
                        <th class="p-3">Actions</th>
                    </tr>
                </thead>
                <tbody id="taskTable" class="divide-y divide-gray-200 text-sm"></tbody>
            </table>
        </div>
    </div>
   
    <!-- Add new task -->

    <div id="windowAddTask" class="bg-white z-50 shadow-lg rounded-xl p-5 w-full max-w-md absolute top-[50%] left-1/2 transform -translate-x-1/2 -translate-y-1/2 hidden ">
    
        <div class="flex justify-between m-2 ">
            <button type="submit" class="text-2xl font-semibold mb-1">Create New Task</button>
            <svg id="closeWindowAddTask" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512" height="20px" width="20px"
                xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M405 136.798L375.202 107 256 226.202 136.798 107 107 136.798 226.202 256 107 375.202 136.798 405 256 285.798 375.202 405 405 375.202 285.798 256z">
                </path>
            </svg>
        </div>
        <div id="" >
            <form  id="addtaskForm" action="#" method="POST" class="space-y-4">
                <div>
                    <label for="input" class="block text-sm font-medium text-gray-700">Task Title *</label>
                    <input type="text" id="taskTitle" name="" placeholder="Enter Task Title" required
                        class="mt-1 w-full rounded-lg border border-gray-300 px-2 py-1 shadow-sm focus:outline-none focus:border-blue-500  " />
                </div>
    
                <div>
                    <label for="text" class="block text-sm font-medium text-gray-700 mb-1">Discription</label>
                    <textarea required name="" id="taskDescription" placeholder="Enter task discription" class="mt-1 w-full rounded-lg border border-gray-300 px-2 py-1 shadow-sm focus:outline-none focus:border-blue-500 "></textarea>
                    <br>
                    <span id="descCounter" class="text-sm text-gray-500">0/500 characters</span>
                </div>

               <div>
                <label for="select" class="block text-sm font-medium text-gray-700 py-1">Assig To *</label>
                <select id="taskAssigned"
                    class="w-full rounded-lg border border-gray-300 bg-white px-2 py-1 text-gray-700 shadow-sm focus:border-blue-500  focus:outline-none">
                    <option class="font-bold">data in api</option>
                </select>
               </div>
            <div class="flex flex-col">
                <div class="flex ">
                    <label for="select" class=" w-1/2 block text-sm font-medium text-gray-700 p-1">Proirity</label>
                    <label for="select" class="w-1/2 block text-sm font-medium text-gray-700 p-1">Status</label>
                </div>

               <div class="flex gap-2">
                <select id="taskPriority"
                    class=" w-1/2  rounded-lg border border-gray-300 bg-white px-2 py-2 text-gray-700 shadow-sm focus:border-blue-500  focus:outline-none">
                    <option class="font-bold">Low</option>
                    <option class="font-bold">Medium</option>
                    <option class="font-bold">High</option>
                </select>
                <select id="taskStatus"
                    class=" w-1/2 rounded-lg border border-gray-300 bg-white px-2 py-2 text-gray-700 shadow-sm focus:border-blue-500  focus:outline-none">
                    <option class="font-bold">Pending</option>
                    <option class="font-bold">In Progress</option>
                    <option class="font-bold">Completed</option>
                </select>
               </div>
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 p-2">Due Date *</label>
                <input type="date" name="" id="taskDueDate" required class="w-full rounded-lg border border-gray-300 bg-white px-2 py-1 text-gray-700 shadow-sm focus:border-blue-500  focus:outline-none">
            </div>
            <div class="flex gap-3 ">
                <button id="cancelBtn" type="button" class=" w-1/2 bg-blue-600 text-white px-2 py-1 rounded-lg hover:bg-blue-700">Cancel</button>

                <button type="button" id="addTaskBtn" class="w-1/2  bg-blue-600 text-white px-2 py-1 rounded-lg hover:bg-blue-700">Create Task</button>
            </div>
            </form>
    
        </div>
    </div>
    
    <!-- edit task -->
    <div id="windowEditTask"
        class="bg-white z-50  shadow-lg rounded-xl p-5 w-full max-w-md absolute top-[50%] left-1/2 transform -translate-x-1/2 -translate-y-1/2  hidden">
    
       <div class="flex justify-between m-2 ">
        <h1 class="text-2xl font-semibold mb-1">Edit Task</h1>
        <svg id="closeWindowEdirTask" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512"
            height="20px" width="20px" xmlns="http://www.w3.org/2000/svg">
            <path
                d="M405 136.798L375.202 107 256 226.202 136.798 107 107 136.798 226.202 256 107 375.202 136.798 405 256 285.798 375.202 405 405 375.202 285.798 256z">
            </path>
        </svg>
       </div>
    
            <div id="">
                <form action="#" method="POST" class="space-y-4">
                    <div>
                        <label  for="input" class="block text-sm font-medium text-gray-700">Task Title *</label>
                        <input id="editTitle" type="text" id="" name="" placeholder="Enter Task Title"
                            class="mt-1 w-full rounded-lg border border-gray-300 px-2 py-1 shadow-sm focus:outline-none focus:border-blue-500  " />
                    </div>
    
                    <div>
                        <label for="text" class="block text-sm font-medium text-gray-700 mb-1">Discription</label>
                        <textarea id="editDescription" name="" id="" placeholder="Enter task discription"
                            class="mt-1 w-full rounded-lg border border-gray-300 px-2 py-1 shadow-sm focus:outline-none focus:border-blue-500 "></textarea>
                        <br>
                        <span class="text-sm text-gray-500">0/500 characters</span>
                    </div>
    
                    <div>
                        <label for="select" class="block text-sm font-medium text-gray-700 py-1">Assig To *</label>
                        <select id="editAssignedTo"
                            class="w-full rounded-lg border border-gray-300 bg-white px-2 py-1 text-gray-700 shadow-sm focus:border-blue-500  focus:outline-none">
                            <option class="font-bold">data in api</option>
                        </select>
                    </div>
                    <div class="flex flex-col">
                        <div class="flex ">
                            <label for="select" class=" w-1/2 block text-sm font-medium text-gray-700 p-1">Proirity</label>
                            <label for="select" class="w-1/2 block text-sm font-medium text-gray-700 p-1">Status</label>
                        </div>
    
                        <div class="flex gap-2">
                            <select id="editPriority"
                                class=" w-1/2  rounded-lg border border-gray-300 bg-white px-2 py-2 text-gray-700 shadow-sm focus:border-blue-500  focus:outline-none">
                                <option class="font-bold">Low</option>
                                <option class="font-bold">Medium</option>
                                <option class="font-bold">High</option>
                            </select>
                            <select id="editStatus"
                                class=" w-1/2 rounded-lg border border-gray-300 bg-white px-2 py-2 text-gray-700 shadow-sm focus:border-blue-500  focus:outline-none">
                                <option class="font-bold">Pending</option>
                                <option class="font-bold">In Progress</option>
                                <option class="font-bold">Completed</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 p-2">Due Date *</label>
                        <input type="date" name="" id="editDueDate"
                            class="w-full rounded-lg border border-gray-300 bg-white px-2 py-1 text-gray-700 shadow-sm focus:border-blue-500  focus:outline-none">
                    </div>
                    <div class="flex gap-3 ">
                        <button type="button" id="cancelEditBtn" class=" w-1/2 bg-blue-600 text-white px-2 py-1 rounded-lg hover:bg-blue-700">Cancel</button>
    
                        <button id="saveEditBtn" type="button" class="w-1/2  bg-blue-600 text-white px-2 py-1 rounded-lg hover:bg-blue-700">Update
                            Task</button>
                    </div>
                </form>
    
            </div>
    </div>
   

  

    <script src="js/dashboard.js"></script>
</body>

</html>